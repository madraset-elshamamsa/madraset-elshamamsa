<?php

require_once __DIR__ . '/GamificationPolicy.php';

final class GamificationService
{
    private object $repository;
    private DateTimeZone $timezone;

    public function __construct(object $repository, ?DateTimeZone $timezone = null)
    {
        $this->repository = $repository;
        $this->timezone = $timezone ?? new DateTimeZone('Africa/Cairo');
    }

    public function recordLessonCompletion(
        int $userId,
        int $lessonId,
        ?DateTimeImmutable $activityAt = null,
        ?DateTimeImmutable $now = null
    ): array {
        $activityAt = $this->inCairo($activityAt);
        $now = $this->inCairo($now ?? $activityAt);

        return $this->repository->transaction(function () use (
            $userId,
            $lessonId,
            $activityAt,
            $now
        ): array {
            $this->repository->recordLearningDay(
                $userId,
                $activityAt->format('Y-m-d'),
                $lessonId
            );

            return $this->evaluate($userId, $now, 'lesson', $lessonId);
        });
    }

    public function recordQuizResult(
        int $userId,
        int $quizId,
        ?DateTimeImmutable $now = null
    ): array {
        $now = $this->inCairo($now);

        return $this->repository->transaction(
            fn(): array => $this->evaluate($userId, $now, 'quiz', $quizId)
        );
    }

    public function getSummary(int $userId, ?DateTimeImmutable $now = null): array
    {
        $now = $this->inCairo($now);

        return $this->repository->transaction(
            fn(): array => $this->evaluate($userId, $now, 'reconciliation', null)
        );
    }

    public function scheduleWeeklyTarget(
        int $userId,
        int $targetDays,
        ?DateTimeImmutable $now = null
    ): array {
        if ($targetDays < 1 || $targetDays > 7) {
            throw new InvalidArgumentException('target_days must be between 1 and 7');
        }

        $now = $this->inCairo($now);

        return $this->repository->transaction(function () use ($userId, $targetDays, $now): array {
            $preferences = $this->repository->activatePendingTarget(
                $userId,
                $now->format('Y-m-d')
            );
            $effectiveOn = GamificationPolicy::nextSaturday($now);
            $this->repository->scheduleTarget($userId, $targetDays, $effectiveOn);

            return [
                'current_target_days' => (int) $preferences['current_target_days'],
                'pending_target_days' => $targetDays,
                'pending_effective_on' => $effectiveOn,
            ];
        });
    }

    private function evaluate(
        int $userId,
        DateTimeImmutable $now,
        string $sourceType,
        ?int $sourceId
    ): array {
        $today = $now->format('Y-m-d');
        $preferences = $this->repository->getOrCreatePreferences($userId);
        $this->repository->reconcileLearningDays($userId);
        $this->repository->reconcileWeeklyProgress(
            $userId,
            (int) $preferences['current_target_days'],
            $preferences['pending_target_days'] === null
                ? null
                : (int) $preferences['pending_target_days'],
            $preferences['pending_effective_on'],
            $now->format('Y-m-d H:i:s')
        );
        $preferences = $this->repository->activatePendingTarget($userId, $today);

        [$weekStart, $weekEnd] = GamificationPolicy::weekBounds($now);
        $this->repository->ensureWeeklyProgress(
            $userId,
            $weekStart,
            (int) $preferences['current_target_days']
        );
        $week = $this->repository->refreshWeeklyProgress(
            $userId,
            $weekStart,
            $weekEnd,
            $now->format('Y-m-d H:i:s')
        );

        $metWeekStarts = $this->repository->getMetWeekStarts($userId);
        $currentWeekMet = $week['achieved_at'] !== null;
        $currentStreak = GamificationPolicy::currentStreak(
            $metWeekStarts,
            $weekStart,
            $currentWeekMet
        );
        $bestStreak = GamificationPolicy::bestStreak($metWeekStarts);

        $stats = $this->repository->getBadgeStats($userId);
        $stats['current_streak'] = $currentStreak;
        $stats['best_streak'] = $bestStreak;
        $eligibleCodes = GamificationPolicy::eligibleBadgeCodes($stats);
        $newBadges = $this->repository->awardBadges(
            $userId,
            $eligibleCodes,
            $sourceType,
            $sourceId,
            $now->format('Y-m-d H:i:s')
        );

        return [
            'gamification' => [
                'weekly_goal' => [
                    'target_days' => (int) $week['target_days'],
                    'active_days' => (int) $week['active_days'],
                    'week_start' => $weekStart,
                    'week_end' => $weekEnd,
                    'met' => $currentWeekMet,
                    'pending_target_days' => $preferences['pending_target_days'] === null
                        ? null
                        : (int) $preferences['pending_target_days'],
                    'pending_effective_on' => $preferences['pending_effective_on'],
                ],
                'streak' => [
                    'current_weeks' => $currentStreak,
                    'best_weeks' => $bestStreak,
                ],
                'badges' => GamificationPolicy::withProgress($this->repository->getBadgeCatalog($userId), $stats, [
                    'active_days'=>(int) $week['active_days'], 'target_days'=>(int) $week['target_days'],
                ]),
            ],
            'new_badges' => GamificationPolicy::withProgress(array_map(
                static fn(array $badge): array => $badge + ['earned' => true],
                $newBadges
            ), $stats, []),
        ];
    }

    private function inCairo(?DateTimeImmutable $now): DateTimeImmutable
    {
        if ($now === null) {
            return new DateTimeImmutable('now', $this->timezone);
        }

        return $now->setTimezone($this->timezone);
    }
}
