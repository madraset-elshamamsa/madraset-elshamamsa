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
        'fifteen_lessons' => ['completed_lessons', 15],
        'thirty_lessons' => ['completed_lessons', 30],
        'three_quiz_passes' => ['quiz_passes', 3],
        'five_quiz_passes' => ['quiz_passes', 5],
        'three_perfect_quizzes' => ['perfect_quizzes', 3],
        'five_perfect_quizzes' => ['perfect_quizzes', 5],
        'eight_week_streak' => ['best_streak', 8],
        'twelve_week_streak' => ['best_streak', 12],
        'first_taqs_course' => ['completed_taqs_courses', 1],
        'first_al7an_course' => ['completed_al7an_courses', 1],
        'first_coptic_course' => ['completed_coptic_courses', 1],
        'three_subject_explorer' => ['explored_subjects', 3],
    ];

    private const FAMILIES = [
        'completed_lessons' => ['lessons', 'التعلّم', ['five_lessons', 'fifteen_lessons', 'thirty_lessons']],
        'quiz_passes' => ['quiz_passes', 'النجاح في الاختبارات', ['first_quiz_pass', 'three_quiz_passes', 'five_quiz_passes']],
        'perfect_quizzes' => ['perfect_quizzes', 'إتقان الاختبارات', ['perfect_quiz', 'three_perfect_quizzes', 'five_perfect_quizzes']],
        'best_streak' => ['weekly_streak', 'الاستمرار', ['four_week_streak', 'eight_week_streak', 'twelve_week_streak']],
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

    /** Add presentation metadata without replacing permanent earned records. */
    public static function withProgress(array $badges, array $stats, array $weeklyGoal): array
    {
        $units = ['completed_lessons'=>'دروس مكتملة', 'met_weekly_goals'=>'أهداف أسبوعية',
            'best_streak'=>'أسابيع متتالية', 'quiz_passes'=>'اختبارات ناجحة',
            'perfect_quizzes'=>'نتائج كاملة', 'completed_courses'=>'كورسات مكتملة',
            'completed_taqs_courses'=>'كورسات طقس مكتملة', 'completed_al7an_courses'=>'كورسات ألحان مكتملة',
            'completed_coptic_courses'=>'كورسات قبطي مكتملة', 'explored_subjects'=>'مواد تعلّمت فيها'];
        $result = [];
        foreach ($badges as $badge) {
            $rule = self::BADGE_RULES[$badge['code']] ?? null;
            $badge['progress'] = null;
            $badge['family_key'] = null;
            $badge['family_label'] = null;
            $badge['tier'] = null;
            $badge['tier_rank'] = 0;
            $badge['available'] = true;
            if ($rule === null) { $result[] = $badge; continue; }
            [$metric, $target] = $rule;
            $family = self::FAMILIES[$metric] ?? null;
            $rank = $family === null ? false : array_search($badge['code'], $family[2], true);
            if ($rank !== false) {
                $badge['family_key'] = $family[0];
                $badge['family_label'] = $family[1];
                $badge['tier'] = ['bronze', 'silver', 'gold'][$rank];
                $badge['tier_rank'] = $rank + 1;
                if ($rank > 0 && in_array($metric, ['quiz_passes', 'perfect_quizzes'], true)) {
                    $badge['available'] = (int) ($stats['available_quizzes'] ?? 0) >= $target;
                    if (!$badge['earned'] && !$badge['available']) continue;
                }
            }
            $current = (int) ($stats[$metric] ?? 0);
            $unit = $units[$metric];
            if ($badge['code'] === 'weekly_goal' && !$badge['earned']) {
                $current = (int) ($weeklyGoal['active_days'] ?? 0);
                $target = max(1, (int) ($weeklyGoal['target_days'] ?? 3));
                $unit = 'أيام هذا الأسبوع';
            }
            $badge['progress'] = ['current'=>$badge['earned'] ? $target : max(0, min($target, $current)), 'target'=>$target, 'unit'=>$unit];
            $result[] = $badge;
        }
        return $result;
    }
}
