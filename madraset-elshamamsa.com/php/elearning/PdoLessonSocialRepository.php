<?php

/** Requires the separately reviewed lesson-social schema; never creates tables. */
final class PdoLessonSocialRepository
{
    private PDO $db;

    public function __construct(PDO $db) { $this->db = $db; }

    public function transaction(callable $callback)
    {
        $this->db->beginTransaction();
        try {
            $result = $callback();
            $this->db->commit();
            return $result;
        } catch (Throwable $error) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $error;
        }
    }

    public function lockActiveSession(int $userId, string $sessionId): bool
    {
        // Serialize with account deletion, which deletes session rows before likes.
        $stmt = $this->db->prepare(
            'SELECT session_id FROM sessions
             WHERE session_id = :session_id AND user_id = :user_id
               AND revoked = 0 AND expires_at > NOW() FOR UPDATE'
        );
        $stmt->execute([':session_id'=>$sessionId, ':user_id'=>$userId]);
        return $stmt->fetchColumn() !== false;
    }

    public function lesson(int $id, bool $lock = false): ?array
    {
        // All writes serialize on the same lesson row. Publication changes acquire
        // this lock too, so an unpublished lesson cannot receive an intervening write.
        $stmt = $this->db->prepare(
            'SELECT l.id, l.content_path FROM el_lessons l
             JOIN el_courses c ON c.id = l.course_id
             WHERE l.id = :id AND l.to_publish = 1' . ($lock ? ' FOR UPDATE' : '')
        );
        $stmt->execute([':id'=>$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function stats(int $id, ?int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) AS total, COALESCE(MAX(user_id = :user_id), 0) AS liked
             FROM el_lesson_likes WHERE lesson_id = :lesson_id'
        );
        $stmt->execute([':user_id'=>$userId ?? 0, ':lesson_id'=>$id]);
        $likes = $stmt->fetch(PDO::FETCH_ASSOC);
        $stats = ['nbLikes'=>(int) $likes['total'], 'userLiked'=>(bool) $likes['liked'], 'nbFb'=>0, 'nbTwitter'=>0, 'nbWhatsapp'=>0];
        $stmt = $this->db->prepare('SELECT channel, share_count FROM el_lesson_shares WHERE lesson_id = :id');
        $stmt->execute([':id'=>$id]);
        $keys = ['fb'=>'nbFb', 'twitter'=>'nbTwitter', 'whatsapp'=>'nbWhatsapp'];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            if (isset($keys[$row['channel']])) $stats[$keys[$row['channel']]] = (int) $row['share_count'];
        }
        return $stats;
    }

    public function setLiked(int $id, int $userId, bool $liked): void
    {
        if ($liked) {
            // The unique (user_id, lesson_id) key is part of the storage contract.
            $stmt = $this->db->prepare(
                'INSERT INTO el_lesson_likes (user_id, lesson_id, created_at)
                 VALUES (:user_id, :lesson_id, CURRENT_TIMESTAMP)
                 ON DUPLICATE KEY UPDATE lesson_id = :existing_lesson_id'
            );
            $stmt->execute([':user_id'=>$userId, ':lesson_id'=>$id, ':existing_lesson_id'=>$id]);
        } else {
            $stmt = $this->db->prepare('DELETE FROM el_lesson_likes WHERE user_id = :user_id AND lesson_id = :lesson_id');
            $stmt->execute([':user_id'=>$userId, ':lesson_id'=>$id]);
        }
    }

    public function recordShare(int $id, string $channel): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO el_lesson_shares (lesson_id, channel, share_count) VALUES (:id, :channel, 1)
             ON DUPLICATE KEY UPDATE share_count = share_count + 1'
        );
        $stmt->execute([':id'=>$id, ':channel'=>$channel]);
    }

    public function savedLessons(int $userId, int $offset, int $limit): array
    {
        $stmt = $this->db->prepare(
            'SELECT l.id, l.name, l.summary, l.content_path, l.course_id,
                    c.name AS course_name, s.name AS school_name
             FROM el_lesson_likes liked JOIN el_lessons l ON l.id = liked.lesson_id
             JOIN el_courses c ON c.id = l.course_id
             LEFT JOIN el_schools s ON s.id = c.school_id
             WHERE liked.user_id = :user_id AND l.to_publish = 1
             ORDER BY liked.created_at DESC, l.id DESC LIMIT :row_limit OFFSET :row_offset'
        );
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':row_limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':row_offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function savedLessonMetadata(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT l.id, l.name, l.summary, l.content_path, l.course_id, l.to_publish,
                    c.name AS course_name, c.url AS course_slug,
                    s.name AS school_name, s.url AS school_slug
             FROM el_lesson_likes liked JOIN el_lessons l ON l.id = liked.lesson_id
             JOIN el_courses c ON c.id = l.course_id LEFT JOIN el_schools s ON s.id = c.school_id
             WHERE liked.user_id = :user_id AND l.to_publish = 1
             ORDER BY liked.created_at DESC, l.id DESC'
        );
        $stmt->execute([':user_id'=>$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
