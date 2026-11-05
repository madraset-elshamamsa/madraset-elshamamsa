<?php
require_once __DIR__ . '/QuizAttemptEvidence.php';
require_once __DIR__ . '/LessonCatalog.php';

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
                'best_score'=>(float)$row['best_score'],'first_score'=>(float)$row['first_score'],
                'last_at'=>self::date($row['last_at'])];
        },array_slice($rows,0,self::PAGE_SIZE));
        return ['items'=>$items,'next_offset'=>$more?$offset+self::PAGE_SIZE:null];
    }
    /** One authenticated metadata read primes every level; no questions or keys. */
    public function board(int $userId): array
    {
        $levels = [];
        foreach (require __DIR__ . '/../../elearning/journeys/learning-stages.php' as $stage) $levels[$stage['key']] = [];
        foreach ($this->repository->catalogQuizzes($userId, 0, null) as $row) {
            $key = LessonCatalog::context($row)['stage_key'];
            if ((bool) $row['available'] && $key !== null && isset($levels[$key])) $levels[$key][] = $row;
        }
        foreach ($levels as &$rows) $rows = ['items'=>array_map([self::class, 'catalogItem'], array_slice($rows, 0, self::PAGE_SIZE)), 'next_offset'=>count($rows) > self::PAGE_SIZE ? self::PAGE_SIZE : null];
        unset($rows);
        return ['levels'=>$levels];
    }
    public function attempts(int $userId, int $quizId, int $offset): array
    {
        $rows = $this->repository->historyAttempts($userId,$quizId,$offset,self::PAGE_SIZE+1);
        return ['items'=>array_map([self::class,'metadata'],array_slice($rows,0,self::PAGE_SIZE)),
            'next_offset'=>count($rows)>self::PAGE_SIZE?$offset+self::PAGE_SIZE:null];
    }
    /** Opt-in overview; existing history callers keep their attempted-only response. */
    public function catalog(int $userId, int $offset, ?string $stage = null, bool $archiveOnly = false): array
    {
        LessonCatalog::filterRows([], '', $stage);
        if ($stage !== null || $archiveOnly) {
            // Match the full small metadata catalog before paging into the board.
            $rows = array_values(array_filter($this->repository->catalogQuizzes($userId, 0, null), static function (array $row) use ($stage, $archiveOnly): bool {
                $context = LessonCatalog::context($row);
                if ($archiveOnly) return !(bool) $row['available'] || $context['stage_key'] === null;
                return (bool) $row['available'] && $context['stage_key'] === $stage;
            }));
            $rows = array_slice($rows, $offset, self::PAGE_SIZE + 1);
        } else $rows = $this->repository->catalogQuizzes($userId, $offset, self::PAGE_SIZE + 1);
        $items = array_map([self::class, 'catalogItem'], array_slice($rows, 0, self::PAGE_SIZE));
        return ['items'=>$items, 'next_offset'=>count($rows) > self::PAGE_SIZE ? $offset + self::PAGE_SIZE : null];
    }
    private static function catalogItem(array $row): array
    {
            $available = (bool) $row['available'];
            $used = (int) $row['attempts_used'];
            return array_merge($available ? LessonCatalog::context($row) : ['school_key'=>'', 'stage_key'=>null, 'stage_label'=>''], [
                'quiz_id'=>(int) $row['quiz_id'], 'title'=>$available ? $row['title'] : 'اختبار سابق',
                'lesson_name'=>$available ? $row['lesson_name'] : 'هذا الاختبار غير متاح الآن',
                'course_name'=>$available ? ($row['course_name'] ?? '') : 'اختبارات سابقة',
                'lesson_url'=>$available ? '/elearning/Lessons/reader.php?id=' . (int) $row['lesson_id'] : null,
                'available'=>$available, 'attempted'=>$used > 0, 'attempts_used'=>$used,
                'passed'=>$used > 0 && (bool) ($row['passed'] ?? false),
                'attempts_remaining'=>$available ? max(0, QuizService::MAX_ATTEMPTS - $used) : 0,
                'best_score'=>$used > 0 ? (float) $row['best_score'] : null,
                'first_score'=>$used > 0 ? (float) $row['first_score'] : null,
                'last_at'=>self::date($row['last_at']),
            ]);
    }
    public function attempt(int $userId, int $id): array
    {
        $row = $this->repository->ownedAttempt($userId,$id);
        if (!$row) throw new QuizException('Attempt not found',404);
        return QuizAttemptEvidence::project($row);
    }
    public static function metadata(array $row): array
    {
        return QuizAttemptEvidence::metadata($row);
    }
    private static function date(?string $value): ?string
    {
        // New quiz dates and canonical lesson completion dates are Cairo wall time.
        // Legacy DB-default dates require human timezone preflight before rollout.
        return $value===null?null:(new DateTimeImmutable($value,new DateTimeZone('Africa/Cairo')))->format(DATE_ATOM);
    }
}
