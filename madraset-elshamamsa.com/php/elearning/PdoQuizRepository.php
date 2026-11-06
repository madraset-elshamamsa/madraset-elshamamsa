<?php
require_once __DIR__ . '/QuizDefinition.php';
require_once __DIR__ . '/PdoCourseEnrollmentRepository.php';

final class PdoQuizRepository
{
    private PDO $db;
    public function __construct(PDO $db) { $this->db = $db; }
    public function transaction(callable $fn): array
    {
        $this->db->beginTransaction();
        try { $result = $fn(); $this->db->commit(); return $result; }
        catch (Throwable $e) { if ($this->db->inTransaction()) $this->db->rollBack(); throw $e; }
    }
    public function quizForLesson(int $lessonId): ?array
    {
        $s = $this->db->prepare('SELECT q.id FROM el_quizzes q JOIN el_lessons l ON l.id=q.lesson_id
            WHERE q.lesson_id=? AND q.is_published=1 AND l.to_publish=1
            AND (l.publish_date IS NULL OR l.publish_date<=NOW()) ORDER BY q.id LIMIT 1');
        $s->execute([$lessonId]);
        $id = $s->fetchColumn();
        return $id ? $this->publishedQuiz((int) $id) : null;
    }
    public function lessonCourse(int $lessonId): ?int
    {
        $s = $this->db->prepare('SELECT l.course_id FROM el_lessons l
            JOIN el_courses c ON c.id=l.course_id JOIN el_schools s ON s.id=c.school_id
            WHERE l.id=? AND l.to_publish=1 AND (l.publish_date IS NULL OR l.publish_date<=NOW())');
        $s->execute([$lessonId]); $id = $s->fetchColumn();
        return $id === false ? null : (int) $id;
    }
    public function activelyEnrolled(int $userId, int $courseId, bool $lock = false): bool
    {
        return (new PdoCourseEnrollmentRepository($this->db))->active($userId, $courseId, $lock);
    }
    public function requireActiveEnrollment(int $userId, int $quizId): void
    {
        // Called after the quiz lock and idempotent replay lookup, before any new
        // attempt. Membership writers only lock this row, never the quiz row.
        $s = $this->db->prepare('SELECT l.course_id FROM el_quizzes q JOIN el_lessons l ON l.id=q.lesson_id
            JOIN el_courses c ON c.id=l.course_id JOIN el_schools s ON s.id=c.school_id WHERE q.id=?');
        $s->execute([$quizId]); $courseId = $s->fetchColumn();
        if ($courseId === false) throw new QuizException('Quiz not found', 404);
        if (!$this->activelyEnrolled($userId, (int) $courseId, true)) {
            // Membership changed; the login session remains valid.
            throw new QuizException('Join this course before taking its quiz', 409);
        }
    }
    public function lockPublishedQuiz(int $id): bool
    {
        $s = $this->db->prepare('SELECT q.id FROM el_quizzes q JOIN el_lessons l ON l.id = q.lesson_id
            WHERE q.id=? AND q.is_published=1 AND l.to_publish = 1
            AND (l.publish_date IS NULL OR l.publish_date<=NOW()) FOR UPDATE');
        $s->execute([$id]);
        return $s->fetchColumn() !== false;
    }
    public function publishedQuiz(int $id): ?array
    {
        $s = $this->db->prepare('SELECT q.id,q.lesson_id,q.title,q.pass_percentage,q.content_version AS version,q.content_hash,q.content_key
            FROM el_quizzes q JOIN el_lessons l ON l.id=q.lesson_id
            WHERE q.id=? AND q.is_published=1 AND l.to_publish=1
            AND (l.publish_date IS NULL OR l.publish_date<=NOW())');
        $s->execute([$id]); $quiz = $s->fetch(PDO::FETCH_ASSOC);
        if (!$quiz) return null;
        foreach (['id','lesson_id','pass_percentage','version'] as $field) $quiz[$field] = (int) $quiz[$field];
        if (preg_match('/-crossword-v[1-9][0-9]*$/D', $quiz['content_key'] ?? '') === 1) {
            $key = $this->db->prepare('SELECT answer_key_json FROM el_quiz_answer_keys
                WHERE quiz_id=? AND content_version=?
                AND EXISTS (
                    SELECT 1 FROM information_schema.COLUMNS
                    WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=\'el_quiz_attempts\'
                    AND COLUMN_NAME=\'score_percentage\' AND DATA_TYPE=\'decimal\'
                    AND NUMERIC_SCALE>=1 AND NUMERIC_PRECISION-NUMERIC_SCALE>=3
                )');
            $key->execute([$id, $quiz['version']]);
            $json = $key->fetchColumn();
            if (!is_string($json)) throw new QuizException('Private crossword definition unavailable', 503);
            return CrosswordQuiz::fromStoredDefinition($quiz, $json);
        }
        unset($quiz['content_key']);
        $s = $this->db->prepare('SELECT id,prompt,explanation,media_json FROM el_quiz_questions WHERE quiz_id=? ORDER BY sort_order,id');
        $s->execute([$id]); $quiz['questions'] = [];
        foreach ($s->fetchAll(PDO::FETCH_ASSOC) as $q) {
            $q['id'] = (int) $q['id']; $q['media'] = $this->media($q['media_json']); unset($q['media_json']);
            $a = $this->db->prepare('SELECT id,answer_text,is_correct,media_json FROM el_quiz_answers WHERE question_id=? ORDER BY sort_order,id');
            $a->execute([$q['id']]); $q['answers'] = [];
            foreach ($a->fetchAll(PDO::FETCH_ASSOC) as $option) {
                $option['id'] = (int) $option['id']; $option['is_correct'] = (int) $option['is_correct'];
                $option['media'] = $this->media($option['media_json']); unset($option['media_json']);
                $q['answers'][] = $option;
            }
            $quiz['questions'][] = $q;
        }
        return $quiz;
    }
    private function media(?string $json) { return $json === null ? null : json_decode($json, true, 32, JSON_THROW_ON_ERROR); }
    public function attemptCount(int $userId, int $quizId): int
    {
        $s = $this->db->prepare('SELECT COUNT(*) FROM el_quiz_attempts WHERE user_id=? AND quiz_id=?');
        $s->execute([$userId,$quizId]); return (int) $s->fetchColumn();
    }
    public function attemptSummary(int $userId, int $quizId): array
    {
        // IDs preserve recording order when Cairo's autumn clock repeats an hour.
        // Submission writers already serialize on the quiz row.
        $s = $this->db->prepare('SELECT COUNT(*) AS attempts_used, MAX(score_percentage) AS best_score,
            (SELECT score_percentage FROM el_quiz_attempts WHERE user_id=? AND quiz_id=?
             ORDER BY id LIMIT 1) AS first_score
            FROM el_quiz_attempts WHERE user_id=? AND quiz_id=?');
        $s->execute([$userId,$quizId,$userId,$quizId]);
        return $s->fetch(PDO::FETCH_ASSOC);
    }
    public function historySummary(int $userId): array
    {
        // Referencing is_published also makes missing migration 013 fail closed.
        $s = $this->db->prepare('SELECT COUNT(DISTINCT a.quiz_id) AS quizzes_taken,
            COUNT(*) AS attempts_recorded FROM el_quiz_attempts a
            JOIN el_quizzes q ON q.id=a.quiz_id WHERE a.user_id=? AND q.is_published IN (0,1)');
        $s->execute([$userId]);
        return $s->fetch(PDO::FETCH_ASSOC);
    }
    public function historyQuizzes(int $userId, int $offset, int $limit): array
    {
        $s = $this->db->prepare('SELECT q.id AS quiz_id, q.title, l.id AS lesson_id,
            l.name AS lesson_name, c.name AS course_name,
            (q.is_published=1 AND l.to_publish=1 AND (l.publish_date IS NULL OR l.publish_date<=NOW())) AS available,
            stats.attempts_used, stats.best_score,
            (SELECT a.created_at FROM el_quiz_attempts a WHERE a.id=stats.last_id) AS last_at,
            (SELECT a.score_percentage FROM el_quiz_attempts a WHERE a.user_id=? AND a.quiz_id=q.id
             ORDER BY a.id LIMIT 1) AS first_score
            FROM (SELECT quiz_id,COUNT(*) AS attempts_used,MAX(score_percentage) AS best_score,
                  MAX(id) AS last_id FROM el_quiz_attempts WHERE user_id=? GROUP BY quiz_id) stats
            JOIN el_quizzes q ON q.id=stats.quiz_id JOIN el_lessons l ON l.id=q.lesson_id
            LEFT JOIN el_courses c ON c.id=l.course_id
            ORDER BY stats.last_id DESC,q.id DESC LIMIT ? OFFSET ?');
        $s->bindValue(1,$userId,PDO::PARAM_INT); $s->bindValue(2,$userId,PDO::PARAM_INT);
        $s->bindValue(3,$limit,PDO::PARAM_INT); $s->bindValue(4,$offset,PDO::PARAM_INT);
        $s->execute(); return $s->fetchAll(PDO::FETCH_ASSOC);
    }
    public function catalogQuizzes(int $userId, int $offset, ?int $limit): array
    {
        // The reader opens the first published quiz for a lesson. Keep other
        // attempted quizzes as history, without advertising an unreachable start.
        $available = '(q.is_published=1 AND l.to_publish=1 AND c.id IS NOT NULL AND (l.publish_date IS NULL OR l.publish_date<=NOW())
            AND NOT EXISTS (SELECT 1 FROM el_quizzes earlier WHERE earlier.lesson_id=q.lesson_id AND earlier.is_published=1 AND earlier.id<q.id))';
        $s = $this->db->prepare('SELECT q.id AS quiz_id,q.title,l.id AS lesson_id,l.name AS lesson_name,
            c.name AS course_name,c.url AS course_slug,s.name AS school_name,s.url AS school_slug,
            ' . $available . ' AS available,COALESCE(stats.attempts_used,0) AS attempts_used,stats.best_score,stats.passed,
            (SELECT a.created_at FROM el_quiz_attempts a WHERE a.id=stats.last_id) AS last_at,
            (SELECT a.score_percentage FROM el_quiz_attempts a WHERE a.id=stats.first_id) AS first_score
            FROM el_quizzes q JOIN el_lessons l ON l.id=q.lesson_id
            LEFT JOIN el_courses c ON c.id=l.course_id LEFT JOIN el_schools s ON s.id=c.school_id
            LEFT JOIN (SELECT quiz_id,COUNT(*) AS attempts_used,MAX(score_percentage) AS best_score,MAX(passed) AS passed,
                MIN(id) AS first_id,MAX(id) AS last_id FROM el_quiz_attempts WHERE user_id=? GROUP BY quiz_id) stats ON stats.quiz_id=q.id
            WHERE ' . $available . ' OR stats.attempts_used>0
            ORDER BY available DESC,c.sort_order,c.id,l.sort_order,l.id,q.id' . ($limit === null ? '' : ' LIMIT ? OFFSET ?'));
        $values = $limit === null ? [$userId] : [$userId,$limit,$offset];
        foreach ($values as $i=>$value) $s->bindValue($i+1,$value,PDO::PARAM_INT);
        $s->execute(); return $s->fetchAll(PDO::FETCH_ASSOC);
    }
    public function historyAttempts(int $userId, int $quizId, int $offset, int $limit): array
    {
        $s = $this->db->prepare('SELECT id,quiz_id,score_percentage,passed,created_at,quiz_version
            FROM el_quiz_attempts WHERE user_id=? AND quiz_id=? ORDER BY id LIMIT ? OFFSET ?');
        foreach ([$userId,$quizId,$limit,$offset] as $i=>$value) $s->bindValue($i+1,$value,PDO::PARAM_INT);
        $s->execute(); return $s->fetchAll(PDO::FETCH_ASSOC);
    }
    public function ownedAttempt(int $userId, int $id): ?array
    {
        $s = $this->db->prepare('SELECT a.id,a.quiz_id,a.score_percentage,a.passed,a.created_at,
            a.quiz_version,a.definition_json,a.feedback_json,
            (q.is_published=1 AND l.to_publish=1 AND (l.publish_date IS NULL OR l.publish_date<=NOW())) AS available
            FROM el_quiz_attempts a JOIN el_quizzes q ON q.id=a.quiz_id JOIN el_lessons l ON l.id=q.lesson_id
            WHERE a.user_id=? AND a.id=?');
        $s->execute([$userId,$id]); return $s->fetch(PDO::FETCH_ASSOC) ?: null;
    }
    public function findAttempt(int $userId, int $quizId, string $key): ?array
    {
        $s = $this->db->prepare('SELECT id,request_hash,feedback_json FROM el_quiz_attempts WHERE user_id=? AND quiz_id=? AND submission_key=?');
        $s->execute([$userId,$quizId,$key]); $row = $s->fetch(PDO::FETCH_ASSOC);
        if (!$row) return null;
        $result = json_decode($row['feedback_json'], true, 64, JSON_THROW_ON_ERROR);
        $result['attempt_id'] = (int) $row['id'];
        return ['request_hash' => $row['request_hash'], 'result' => $result];
    }
    public function insertAttempt(int $userId, int $quizId, string $key, string $hash, array $answers, array $quiz, array $result): int
    {
        $s = $this->db->prepare('INSERT INTO el_quiz_attempts
            (user_id,quiz_id,score_percentage,passed,answers_json,submission_key,request_hash,quiz_version,definition_json,feedback_json,created_at)
            VALUES (?,?,?,?,?,?,?,?,?,?,?)');
        $s->execute([$userId,$quizId,$result['score_percentage'],$result['passed']?1:0,
            json_encode($answers,JSON_THROW_ON_ERROR),$key,$hash,$quiz['version'],
            json_encode($quiz,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR),json_encode($result,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR),
            (new DateTimeImmutable('now', new DateTimeZone('Africa/Cairo')))->format('Y-m-d H:i:s')]);
        return (int) $this->db->lastInsertId();
    }
}
