<?php

require_once __DIR__ . '/../php/elearning/GamificationPolicy.php';

function expect_same($expected, $actual, string $message): void
{
    if ($expected !== $actual) {
        fwrite(
            STDERR,
            $message . PHP_EOL
            . 'Expected: ' . var_export($expected, true) . PHP_EOL
            . 'Actual:   ' . var_export($actual, true) . PHP_EOL
        );
        exit(1);
    }
}

$timezone = new DateTimeZone('Africa/Cairo');

$monday = new DateTimeImmutable('2026-08-24 14:30:00', $timezone);
expect_same(
    ['2026-08-22', '2026-08-28'],
    GamificationPolicy::weekBounds($monday),
    'Saturday-Friday bounds must contain the supplied Cairo date'
);

$saturday = new DateTimeImmutable('2026-08-22 00:01:00', $timezone);
expect_same(
    '2026-08-29',
    GamificationPolicy::nextSaturday($saturday),
    'A target changed on Saturday must wait until the following Saturday'
);

$friday = new DateTimeImmutable('2026-08-28 23:59:00', $timezone);
expect_same(
    '2026-08-29',
    GamificationPolicy::nextSaturday($friday),
    'A Friday target change must take effect the next day'
);

expect_same(
    3,
    GamificationPolicy::currentStreak(
        ['2026-08-08', '2026-08-15'],
        '2026-08-22',
        true
    ),
    'Meeting the current week must extend the consecutive streak'
);

expect_same(
    2,
    GamificationPolicy::currentStreak(
        ['2026-08-08', '2026-08-15'],
        '2026-08-22',
        false
    ),
    'An unfinished current week must preserve the previous streak'
);

expect_same(
    0,
    GamificationPolicy::currentStreak(
        ['2026-08-01', '2026-08-08'],
        '2026-08-22',
        false
    ),
    'A closed missed week must break the current streak'
);

expect_same(
    3,
    GamificationPolicy::bestStreak([
        '2026-07-04',
        '2026-07-11',
        '2026-07-25',
        '2026-08-01',
        '2026-08-08',
    ]),
    'Best streak must find the longest consecutive Saturday sequence'
);

expect_same(
    [
        'first_lesson',
        'five_lessons',
        'weekly_goal',
        'four_week_streak',
        'first_quiz_pass',
        'perfect_quiz',
        'first_course',
    ],
    GamificationPolicy::eligibleBadgeCodes([
        'completed_lessons' => 5,
        'met_weekly_goals' => 4,
        'best_streak' => 4,
        'quiz_passes' => 1,
        'perfect_quizzes' => 1,
        'completed_courses' => 1,
    ]),
    'Badge rules must return every achieved V1 milestone in catalog order'
);

expect_same(
    [],
    GamificationPolicy::eligibleBadgeCodes([
        'completed_lessons' => 0,
        'met_weekly_goals' => 0,
        'best_streak' => 0,
        'quiz_passes' => 0,
        'perfect_quizzes' => 0,
        'completed_courses' => 0,
    ]),
    'A new learner must not receive an achievement'
);

expect_same(
    ['four_week_streak'],
    GamificationPolicy::eligibleBadgeCodes([
        'current_streak' => 0,
        'best_streak' => 4,
    ]),
    'A permanent streak badge must survive a later missed week'
);

echo "e-learning gamification policy tests passed\n";
