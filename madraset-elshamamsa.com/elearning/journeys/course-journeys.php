<?php

/**
 * Return the opt-in presentation configuration for a course journey.
 *
 * The registry contains trusted, local presentation data only. Course and lesson
 * content continue to come from the normal e-learning data flow.
 */
function elearning_course_journey(string $courseSlug): ?array
{
    static $journeys = [
        'coptic-primary-1-2' => [
            'enabled' => true,
            'theme' => 'monastery-garden',
            // Intrinsic artwork size; normalized x is measured from the right.
            'worldGeometry' => ['width' => 1672, 'height' => 941],
            'worlds' => [
                'day' => '/elearning/assets/journeys/coptic-primary-1-2/world-day-v2.webp',
                'night' => '/elearning/assets/journeys/coptic-primary-1-2/world-night-v2.webp',
            ],
            'palette' => [
                'ink' => '#243a51',
                'coptic' => '#880e4f',
                'school' => '#4673a2',
                'gold' => '#f0b429',
                'leaf' => '#477a4b',
            ],
            'soundscape' => [
                'defaultVolume' => 0.32,
                'breeze' => 0.18,
                'birds' => 0.12,
                'bells' => 0.08,
            ],
            // Visual destinations follow the four Coptic units on curriculum pages 26–48.
            // Only published database rows become journey links.
            'curriculum' => [
                [
                    'key' => 'purpose',
                    'label' => 'ليه أتعلم قبطي؟',
                    'matchSlugs' => ['coptic-primary-1-2-why-learn-coptic'],
                    'matchNames' => ['ليه أتعلم قبطي؟', 'ليه أتعلم قبطي'],
                    'point' => ['x' => 23.68, 'y' => 86.29],
                    'landmark' => '/elearning/assets/journeys/coptic-primary-1-2/landmark-why-coptic.webp',
                    'shortLabel' => 'ليه أتعلم قبطي؟',
                ],
                [
                    'key' => 'letters',
                    'label' => 'الحروف',
                    'matchSlugs' => ['coptic-primary-1-2-letters'],
                    'matchNames' => ['الحروف', 'الحروف القبطية'],
                    'point' => ['x' => 40.61, 'y' => 60.68],
                    'landmark' => '/elearning/assets/journeys/coptic-primary-1-2/landmark-letters.webp',
                    'shortLabel' => 'الحروف القبطية',
                ],
                [
                    'key' => 'conversation',
                    'label' => 'كلمات للمحادثة',
                    'matchSlugs' => ['coptic-primary-1-2-conversation-words'],
                    'matchNames' => ['كلمات للمحادثة'],
                    'point' => ['x' => 69.86, 'y' => 37.62],
                    'landmark' => '/elearning/assets/journeys/coptic-primary-1-2/landmark-conversation.webp',
                    'shortLabel' => 'كلمات للمحادثة',
                ],
                [
                    'key' => 'numbers',
                    'label' => 'الأرقام',
                    'matchSlugs' => ['coptic-primary-1-2-numbers'],
                    'matchNames' => ['الأرقام', 'الأرقام بالقبطي'],
                    'point' => ['x' => 85.29, 'y' => 26.89],
                    'landmark' => '/elearning/assets/journeys/coptic-primary-1-2/landmark-numbers.webp',
                    'shortLabel' => 'الأرقام بالقبطي',
                ],
            ],
            'fallback' => [
                'landmark' => '/elearning/assets/journeys/coptic-primary-1-2/landmark-generic.webp',
                'shortLabel' => 'محطة جديدة',
            ],
        ],
    ];

    $journey = $journeys[$courseSlug] ?? null;
    return ($journey['enabled'] ?? false) ? $journey : null;
}

/** Match a published lesson to its reviewed curriculum unit, if one exists. */
function elearning_journey_match_unit(array $journey, array $lesson): ?array
{
    $slug = (string) ($lesson['url'] ?? '');
    $name = trim((string) ($lesson['name'] ?? ''));
    foreach ($journey['curriculum'] ?? [] as $unit) {
        if (in_array($slug, $unit['matchSlugs'] ?? [], true)
            || in_array($name, $unit['matchNames'] ?? [], true)) {
            return $unit;
        }
    }
    return null;
}
