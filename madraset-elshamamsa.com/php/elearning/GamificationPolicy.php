<?php

final class GamificationPolicy
{
    private const BADGE_RULES = [
        'first_lesson' => ['completed_lessons', 1],
        'five_lessons' => ['completed_lessons', 5],
        'weekly_goal' => ['met_weekly_goals', 1],
        'four_week_streak' => ['best_streak', 4],
        'first_quiz_pass' => ['quiz_passes', 1],
        'perfect_quiz' => ['perfect_quizzes', 1],
        'first_course' => ['completed_courses', 1],
    ];

    public static function weekBounds(DateTimeImmutable $date): array
    {
        $daysSinceSaturday = ((int) $date->format('N') + 1) % 7;
        $weekStart = $date
            ->setTime(0, 0)
            ->modify('-' . $daysSinceSaturday . ' days');

        return [
            $weekStart->format('Y-m-d'),
            $weekStart->modify('+6 days')->format('Y-m-d'),
        ];
    }

    public static function nextSaturday(DateTimeImmutable $date): string
    {
        [$weekStart] = self::weekBounds($date);
        $start = new DateTimeImmutable($weekStart, $date->getTimezone());

        return $start->modify('+7 days')->format('Y-m-d');
    }

    public static function currentStreak(
        array $metWeekStarts,
        string $currentWeekStart,
        bool $currentWeekMet
    ): int {
        $metWeeks = array_fill_keys(array_unique($metWeekStarts), true);
        if ($currentWeekMet) {
            $metWeeks[$currentWeekStart] = true;
        }

        $timezone = new DateTimeZone('Africa/Cairo');
        $cursor = new DateTimeImmutable($currentWeekStart, $timezone);
        if (!$currentWeekMet) {
            $cursor = $cursor->modify('-7 days');
        }

        $streak = 0;
        while (isset($metWeeks[$cursor->format('Y-m-d')])) {
            $streak++;
            $cursor = $cursor->modify('-7 days');
        }

        return $streak;
    }

    public static function bestStreak(array $metWeekStarts): int
    {
        $weeks = array_values(array_unique($metWeekStarts));
        sort($weeks);

        $best = 0;
        $current = 0;
        $previous = null;

        foreach ($weeks as $week) {
            $date = new DateTimeImmutable($week, new DateTimeZone('Africa/Cairo'));
            if ($previous && $previous->modify('+7 days')->format('Y-m-d') === $week) {
                $current++;
            } else {
                $current = 1;
            }

            $best = max($best, $current);
            $previous = $date;
        }

        return $best;
    }

    public static function eligibleBadgeCodes(array $stats): array
    {
        $eligible = [];

        foreach (self::BADGE_RULES as $code => [$metric, $threshold]) {
            if ((int) ($stats[$metric] ?? 0) >= $threshold) {
                $eligible[] = $code;
            }
        }

        return $eligible;
    }
}
