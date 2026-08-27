<?php

require_once __DIR__ . '/../php/elearning/GamificationService.php';

function service_expect_same($expected, $actual, string $message): void
{
    if ($expected !== $actual) {
        fwrite(STDERR, $message . PHP_EOL);
        fwrite(STDERR, 'Expected: ' . var_export($expected, true) . PHP_EOL);
        fwrite(STDERR, 'Actual:   ' . var_export($actual, true) . PHP_EOL);
        exit(1);
    }
}

final class InMemoryGamificationRepository
{
    public array $preferences = [];
    public array $learningDays = [];
    public array $weeks = [];
    public array $lessonIds = [];
    public array $awards = [];
    public array $reconciliationCalls = [];
    public array $stats = [
        'quiz_passes' => 0,
        'perfect_quizzes' => 0,
        'completed_courses' => 0,
    ];

    private const BADGES = [
        'first_lesson' => ['name_ar' => 'أول خطوة'],
        'five_lessons' => ['name_ar' => 'بداية قوية'],
        'weekly_goal' => ['name_ar' => 'أسبوع ناجح'],
        'four_week_streak' => ['name_ar' => 'ثابت في التعلّم'],
        'first_quiz_pass' => ['name_ar' => 'مستكشف المعرفة'],
        'perfect_quiz' => ['name_ar' => 'إجابة كاملة'],
        'first_course' => ['name_ar' => 'أكملت الكورس'],
    ];

    public function transaction(callable $callback)
    {
        return $callback();
    }

    public function getOrCreatePreferences(int $userId): array
    {
        return $this->preferences[$userId] ??= [
            'current_target_days' => 3,
            'pending_target_days' => null,
            'pending_effective_on' => null,
        ];
    }

    public function activatePendingTarget(int $userId, string $today): array
    {
        $preferences = $this->getOrCreatePreferences($userId);
        if (
            $preferences['pending_effective_on'] !== null
            && $preferences['pending_effective_on'] <= $today
        ) {
            $preferences['current_target_days'] = $preferences['pending_target_days'];
            $preferences['pending_target_days'] = null;
            $preferences['pending_effective_on'] = null;
            $this->preferences[$userId] = $preferences;
        }
        return $preferences;
    }

    public function scheduleTarget(
        int $userId,
        int $targetDays,
        string $effectiveOn
    ): void {
        $preferences = $this->getOrCreatePreferences($userId);
        $preferences['pending_target_days'] = $targetDays;
        $preferences['pending_effective_on'] = $effectiveOn;
        $this->preferences[$userId] = $preferences;
    }

    public function reconcileLearningDays(int $userId): void
    {
    }

    public function reconcileWeeklyProgress(
        int $userId,
        int $currentTargetDays,
        ?int $pendingTargetDays,
        ?string $pendingEffectiveOn,
        string $achievedAt
    ): void {
        $this->reconciliationCalls[] = [
            'current_target_days' => $currentTargetDays,
            'pending_target_days' => $pendingTargetDays,
            'pending_effective_on' => $pendingEffectiveOn,
        ];
    }

    public function recordLearningDay(int $userId, string $date, int $lessonId): void
    {
        $this->learningDays[$userId][$date] ??= $lessonId;
        $this->lessonIds[$userId][$lessonId] = true;
    }

    public function ensureWeeklyProgress(
        int $userId,
        string $weekStart,
        int $targetDays
    ): void {
        $this->weeks[$userId][$weekStart] ??= [
            'target_days' => $targetDays,
            'active_days' => 0,
            'achieved_at' => null,
        ];
    }

    public function refreshWeeklyProgress(
        int $userId,
        string $weekStart,
        string $weekEnd,
        string $achievedAt
    ): array {
        $week = $this->weeks[$userId][$weekStart];
        $dates = array_keys($this->learningDays[$userId] ?? []);
        $week['active_days'] = count(array_filter(
            $dates,
            static fn(string $date): bool => $date >= $weekStart && $date <= $weekEnd
        ));
        if ($week['active_days'] >= $week['target_days'] && $week['achieved_at'] === null) {
            $week['achieved_at'] = $achievedAt;
        }
        $this->weeks[$userId][$weekStart] = $week;
        return $week;
    }

    public function getMetWeekStarts(int $userId): array
    {
        return array_keys(array_filter(
            $this->weeks[$userId] ?? [],
            static fn(array $week): bool => $week['achieved_at'] !== null
        ));
    }

    public function getBadgeStats(int $userId): array
    {
        return [
            'completed_lessons' => count($this->lessonIds[$userId] ?? []),
            'met_weekly_goals' => count($this->getMetWeekStarts($userId)),
            'quiz_passes' => $this->stats['quiz_passes'],
            'perfect_quizzes' => $this->stats['perfect_quizzes'],
            'completed_courses' => $this->stats['completed_courses'],
        ];
    }

    public function awardBadges(
        int $userId,
        array $codes,
        string $sourceType,
        ?int $sourceId,
        string $earnedAt
    ): array {
        $new = [];
        foreach ($codes as $code) {
            if (isset($this->awards[$userId][$code])) {
                continue;
            }
            $this->awards[$userId][$code] = $earnedAt;
            $new[] = ['code' => $code, 'name_ar' => self::BADGES[$code]['name_ar']];
        }
        return $new;
    }

    public function getBadgeCatalog(int $userId): array
    {
        $catalog = [];
        foreach (self::BADGES as $code => $definition) {
            $catalog[] = [
                'code' => $code,
                'name_ar' => $definition['name_ar'],
                'earned' => isset($this->awards[$userId][$code]),
                'earned_at' => $this->awards[$userId][$code] ?? null,
            ];
        }
        return $catalog;
    }
}

$timezone = new DateTimeZone('Africa/Cairo');
$repository = new InMemoryGamificationRepository();
$service = new GamificationService($repository, $timezone);
$userId = 17;

$first = $service->recordLessonCompletion(
    $userId,
    101,
    new DateTimeImmutable('2026-08-22 10:00:00', $timezone)
);
service_expect_same(1, $first['gamification']['weekly_goal']['active_days'], 'First lesson must create one active day');
service_expect_same(['first_lesson'], array_column($first['new_badges'], 'code'), 'First lesson must unlock only the first badge');

$sameDay = $service->recordLessonCompletion(
    $userId,
    102,
    new DateTimeImmutable('2026-08-22 18:00:00', $timezone)
);
service_expect_same(1, $sameDay['gamification']['weekly_goal']['active_days'], 'Two lessons on one date must still count as one day');
service_expect_same([], $sameDay['new_badges'], 'Repeated evaluation must not duplicate awards');

$service->recordLessonCompletion($userId, 103, new DateTimeImmutable('2026-08-23 10:00:00', $timezone));
$goal = $service->recordLessonCompletion($userId, 104, new DateTimeImmutable('2026-08-24 10:00:00', $timezone));
service_expect_same(true, $goal['gamification']['weekly_goal']['met'], 'Three active dates must meet the default target');
service_expect_same(1, $goal['gamification']['streak']['current_weeks'], 'First successful week must start the streak');
service_expect_same(['weekly_goal'], array_column($goal['new_badges'], 'code'), 'Meeting the first target must unlock the weekly badge');

$five = $service->recordLessonCompletion($userId, 105, new DateTimeImmutable('2026-08-24 12:00:00', $timezone));
service_expect_same(['five_lessons'], array_column($five['new_badges'], 'code'), 'Fifth unique lesson must unlock its badge');

$scheduled = $service->scheduleWeeklyTarget(
    $userId,
    5,
    new DateTimeImmutable('2026-08-22 13:00:00', $timezone)
);
service_expect_same(3, $scheduled['current_target_days'], 'Saturday changes must not alter the active week');
service_expect_same(5, $scheduled['pending_target_days'], 'Requested target must be stored as pending');
service_expect_same('2026-08-29', $scheduled['pending_effective_on'], 'Saturday changes must wait seven days');

$service->getSummary(
    $userId,
    new DateTimeImmutable('2026-08-29 00:01:00', $timezone)
);
$activationReconciliation = $repository->reconciliationCalls[array_key_last($repository->reconciliationCalls)];
service_expect_same(
    [
        'current_target_days' => 3,
        'pending_target_days' => 5,
        'pending_effective_on' => '2026-08-29',
    ],
    $activationReconciliation,
    'Reconciliation must retain both targets before activating a pending Saturday change'
);

$repository->stats['quiz_passes'] = 1;
$repository->stats['perfect_quizzes'] = 1;
$quiz = $service->recordQuizResult(
    $userId,
    77,
    new DateTimeImmutable('2026-08-24 15:00:00', $timezone)
);
service_expect_same(
    ['first_quiz_pass', 'perfect_quiz'],
    array_column($quiz['new_badges'], 'code'),
    'A first perfect passing score must unlock both quiz badges'
);

$replayRepository = new InMemoryGamificationRepository();
$replayService = new GamificationService($replayRepository, $timezone);
$replay = $replayService->recordLessonCompletion(
    23,
    501,
    new DateTimeImmutable('2026-08-22 23:59:00', $timezone),
    new DateTimeImmutable('2026-09-05 09:00:00', $timezone)
);
service_expect_same(
    501,
    $replayRepository->learningDays[23]['2026-08-22'],
    'A replay must retain the canonical completion date'
);
service_expect_same(
    '2026-09-05',
    $replay['gamification']['weekly_goal']['week_start'],
    'A replay must return the learner current Cairo week rather than the historical completion week'
);

echo "e-learning gamification service tests passed\n";
