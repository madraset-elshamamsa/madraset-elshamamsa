<?php
require_once __DIR__ . '/QuizService.php';

/** Personal history uses recorded evidence, never today's answer key. */
final class QuizHistoryService
{
    private object $repository;
    public const PAGE_SIZE = 20;
    public function __construct(object $repository) { $this->repository = $repository; }

    public function summary(int $userId): array
    {
        return array_map('intval', $this->repository->historySummary($userId));
    }
    public function quizzes(int $userId, int $offset): array
    {
        $rows = $this->repository->historyQuizzes($userId,$offset,self::PAGE_SIZE+1);
        $more = count($rows)>self::PAGE_SIZE;
        $items = array_map(static function (array $row): array {
            $available = (bool) $row['available'];
            return ['quiz_id'=>(int)$row['quiz_id'], 'title'=>$available?$row['title']:'اختبار سابق',
                'course_name'=>$available?($row['course_name']??''):'اختبارات سابقة',
                'lesson_name'=>$available?$row['lesson_name']:'هذا الاختبار غير متاح الآن',
                'lesson_url'=>$available?'/elearning/Lessons/reader.php?id='.(int)$row['lesson_id']:null,
                'available'=>$available,'attempts_used'=>(int)$row['attempts_used'],
                'attempts_remaining'=>max(0,QuizService::MAX_ATTEMPTS-(int)$row['attempts_used']),
                'best_score'=>(int)$row['best_score'],'first_score'=>(int)$row['first_score'],
                'last_at'=>self::date($row['last_at'])];
        },array_slice($rows,0,self::PAGE_SIZE));
        return ['items'=>$items,'next_offset'=>$more?$offset+self::PAGE_SIZE:null];
    }
    public function attempts(int $userId, int $quizId, int $offset): array
    {
        $rows = $this->repository->historyAttempts($userId,$quizId,$offset,self::PAGE_SIZE+1);
        return ['items'=>array_map([self::class,'metadata'],array_slice($rows,0,self::PAGE_SIZE)),
            'next_offset'=>count($rows)>self::PAGE_SIZE?$offset+self::PAGE_SIZE:null];
    }
    public function attempt(int $userId, int $id): array
    {
        $row = $this->repository->ownedAttempt($userId,$id);
        if (!$row) throw new QuizException('Attempt not found',404);
        $result = self::metadata($row) + ['feedback_available'=>false,'questions'=>[]];
        // Retraction takes precedence over exposing even saved question content.
        if (!(bool)$row['available'] || !$row['definition_json'] || !$row['feedback_json']) return $result;
        try {
            $definition = json_decode($row['definition_json'],true,64,JSON_THROW_ON_ERROR);
            $saved = json_decode($row['feedback_json'],true,64,JSON_THROW_ON_ERROR);
            $quiz = QuizDefinition::learner($definition);
            if (!is_array($saved['feedback'] ?? null)) return $result;
            $feedback = array_column($saved['feedback'],null,'question_id');
            $questions = [];
            foreach ($quiz['questions'] as $q) {
                $f = $feedback[$q['id']] ?? null;
                $ids = array_column($q['answers'],'id');
                if (!$f || !in_array($f['selected_answer_id']??null,$ids,true)
                    || !in_array($f['correct_answer_id']??null,$ids,true)
                    || !is_string($f['explanation']??null)) return $result;
                $questions[] = $q + ['selected_answer_id'=>$f['selected_answer_id'],
                    'correct_answer_id'=>$f['correct_answer_id'],
                    'correct'=>$f['selected_answer_id']===$f['correct_answer_id'], 'explanation'=>$f['explanation']];
            }
            $result['questions'] = $questions;
            $result['feedback_available'] = true;
        } catch (Throwable $e) {
            error_log('Saved quiz feedback unavailable for attempt '.(int)$row['id']);
        }
        return $result;
    }
    public static function metadata(array $row): array
    {
        return ['attempt_id'=>(int)$row['id'],'quiz_id'=>(int)$row['quiz_id'],
            'score_percentage'=>(int)$row['score_percentage'],'passed'=>(bool)$row['passed'],
            'created_at'=>self::date($row['created_at']),
            'quiz_version'=>$row['quiz_version']===null?null:(int)$row['quiz_version']];
    }
    private static function date(?string $value): ?string
    {
        // New quiz dates and canonical lesson completion dates are Cairo wall time.
        // Legacy DB-default dates require human timezone preflight before rollout.
        return $value===null?null:(new DateTimeImmutable($value,new DateTimeZone('Africa/Cairo')))->format(DATE_ATOM);
    }
}
