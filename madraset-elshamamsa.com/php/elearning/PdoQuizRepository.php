<?php
require_once __DIR__ . '/QuizDefinition.php';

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
        $s->execute([$lessonId]); $id = $s->fetchColumn();
        return $id ? $this->publishedQuiz((int) $id) : null;
    }
    public function lockPublishedQuiz(int $id): bool
    {
        $s = $this->db->prepare('SELECT q.id FROM el_quizzes q JOIN el_lessons l ON l.id = q.lesson_id
            WHERE q.id=? AND q.is_published=1 AND l.to_publish = 1
            AND (l.publish_date IS NULL OR l.publish_date<=NOW()) FOR UPDATE');
        $s->execute([$id]); return $s->fetchColumn() !== false;
    }
    public function publishedQuiz(int $id): ?array
    {
        $s = $this->db->prepare('SELECT q.id,q.title,q.pass_percentage,q.content_version AS version
            FROM el_quizzes q JOIN el_lessons l ON l.id=q.lesson_id
            WHERE q.id=? AND q.is_published=1 AND l.to_publish=1
            AND (l.publish_date IS NULL OR l.publish_date<=NOW())');
        $s->execute([$id]); $quiz = $s->fetch(PDO::FETCH_ASSOC);
        if (!$quiz) return null;
        foreach (['id','pass_percentage','version'] as $field) $quiz[$field] = (int) $quiz[$field];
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
            (user_id,quiz_id,score_percentage,passed,answers_json,submission_key,request_hash,quiz_version,definition_json,feedback_json)
            VALUES (?,?,?,?,?,?,?,?,?,?)');
        $s->execute([$userId,$quizId,$result['score_percentage'],$result['passed']?1:0,
            json_encode($answers,JSON_THROW_ON_ERROR),$key,$hash,$quiz['version'],
            json_encode($quiz,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR),json_encode($result,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR)]);
        return (int) $this->db->lastInsertId();
    }
}
