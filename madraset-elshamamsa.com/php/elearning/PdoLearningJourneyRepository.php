<?php
declare(strict_types=1);

final class PdoLearningJourneyRepository
{
    private ?bool $ready = null;
    private ?bool $avatarReady = null;
    public function __construct(private PDO $db) {}

    public function storageAvailable(): bool
    {
        if ($this->ready !== null) return $this->ready;
        try {
            $this->db->query('SELECT user_id, stage_key FROM el_journey_preferences WHERE 1=0');
            $this->db->query('SELECT user_id, stage_key, earned_at, lesson_count FROM el_stage_achievements WHERE 1=0');
            // Account deletion and journey writes share a transactional owner lock.
            // Legacy MyISAM accounts cannot provide that guarantee.
            $engines = $this->db->query(
                "SELECT TABLE_NAME, ENGINE FROM information_schema.TABLES
                 WHERE TABLE_SCHEMA=DATABASE()
                 AND TABLE_NAME IN ('BasicInfo','el_journey_preferences','el_stage_achievements')"
            )->fetchAll(PDO::FETCH_ASSOC);
            $transactional = [];
            foreach ($engines as $table) {
                if (strcasecmp((string) $table['ENGINE'], 'InnoDB') === 0) {
                    $transactional[strtolower($table['TABLE_NAME'])] = true;
                }
            }
            foreach (['basicinfo','el_journey_preferences','el_stage_achievements'] as $table) {
                if (!isset($transactional[$table])) return $this->ready = false;
            }
            return $this->ready = true;
        } catch (PDOException $e) {
            if ($e->getCode() !== '42S02') throw $e;
            return $this->ready = false;
        }
    }

    public function catalog(?int $userId): array
    {
        $query = $this->db->prepare(
            'SELECT s.url AS school_slug, c.id AS course_id, c.url AS course_slug, c.name AS course_name,
                    l.id AS lesson_id, l.name AS lesson_name, l.summary, l.content_path, l.section_id,
                    NULLIF(l.image_url,\'\') AS image_url,
                    COALESCE(NULLIF(c.image_url,\'\'),s.image_url) AS fallback_image_url, p.status
             FROM el_schools s JOIN el_courses c ON c.school_id=s.id
             LEFT JOIN el_lessons l ON l.course_id=c.id AND l.to_publish=1
             LEFT JOIN el_user_progress p ON p.lesson_id=l.id AND p.user_id=:uid
             ORDER BY s.sort_order,s.id,c.sort_order,c.id,l.sort_order,l.id'
        );
        $query->execute([':uid'=>$userId ?? 0]);
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function homeStage(int $userId): ?string
    {
        $query = $this->db->prepare('SELECT stage_key FROM el_journey_preferences WHERE user_id=?');
        $query->execute([$userId]);
        return $query->fetchColumn() ?: null;
    }

    public function avatarStorageAvailable(): bool
    {
        if ($this->avatarReady !== null) return $this->avatarReady;
        if (!$this->storageAvailable()) return $this->avatarReady = false;
        try {
            $this->db->query('SELECT user_id, avatar_key FROM el_learner_profiles WHERE 1=0');
            $engine = $this->db->query("SELECT ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='el_learner_profiles'")->fetchColumn();
            return $this->avatarReady = is_string($engine) && strcasecmp($engine, 'InnoDB') === 0;
        } catch (PDOException $e) {
            if ($e->getCode() !== '42S02') throw $e;
            return $this->avatarReady = false;
        }
    }

    public function avatar(int $userId): ?string
    {
        $query = $this->db->prepare('SELECT avatar_key FROM el_learner_profiles WHERE user_id=?');
        $query->execute([$userId]);
        return $query->fetchColumn() ?: null;
    }

    public function savePreferences(int $userId, string $stage, ?string $avatar): void
    {
        $this->db->beginTransaction();
        try {
            $account = $this->db->prepare('SELECT UserID FROM BasicInfo WHERE UserID=? FOR UPDATE');
            $account->execute([$userId]);
            if (!$account->fetchColumn()) throw new RuntimeException('Unauthorized', 401);
            $preference = $this->db->prepare('INSERT INTO el_journey_preferences (user_id,stage_key) VALUES (?,?) ON DUPLICATE KEY UPDATE stage_key=VALUES(stage_key)');
            $preference->execute([$userId, $stage]);
            $profile = $this->db->prepare('INSERT INTO el_learner_profiles (user_id,avatar_key) VALUES (?,?) ON DUPLICATE KEY UPDATE avatar_key=VALUES(avatar_key)');
            $profile->execute([$userId, $avatar]);
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    public function saveStage(int $userId, string $key): void
    {
        $this->db->beginTransaction();
        try {
            $account = $this->db->prepare('SELECT UserID FROM BasicInfo WHERE UserID=? FOR UPDATE');
            $account->execute([$userId]);
            if (!$account->fetchColumn()) throw new RuntimeException('Unauthorized', 401);
            $query = $this->db->prepare('INSERT INTO el_journey_preferences (user_id,stage_key) VALUES (?,?)
                ON DUPLICATE KEY UPDATE stage_key=VALUES(stage_key)');
            $query->execute([$userId, $key]);
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    public function awards(int $userId): array
    {
        $query = $this->db->prepare('SELECT stage_key,earned_at,lesson_count FROM el_stage_achievements WHERE user_id=? ORDER BY earned_at,stage_key');
        $query->execute([$userId]);
        $awards = [];
        foreach ($query->fetchAll(PDO::FETCH_ASSOC) as $row) $awards[$row['stage_key']] = $row;
        return $awards;
    }

    public function awardStage(int $userId, string $key, int $count): bool
    {
        $this->db->beginTransaction();
        try {
            // Account deletion takes this same lock before removing journey rows.
            $account = $this->db->prepare('SELECT UserID FROM BasicInfo WHERE UserID=? FOR UPDATE');
            $account->execute([$userId]);
            if (!$account->fetchColumn()) { $this->db->rollBack(); return false; }
            $now = (new DateTimeImmutable('now', new DateTimeZone('Africa/Cairo')))->format('Y-m-d H:i:s');
            $query = $this->db->prepare('INSERT INTO el_stage_achievements (user_id,stage_key,lesson_count,earned_at) VALUES (?,?,?,?)
                ON DUPLICATE KEY UPDATE stage_key=VALUES(stage_key)');
            $query->execute([$userId, $key, $count, $now]);
            $inserted = $query->rowCount() === 1;
            $this->db->commit();
            return $inserted;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }
}
