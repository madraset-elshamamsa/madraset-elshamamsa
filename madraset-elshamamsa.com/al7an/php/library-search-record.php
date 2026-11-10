<?php

require_once __DIR__ . '/../../elearning/legacy-coptic-converter.php';

function hymnLibrarySearchRecord(array $rowEntry): array
{
    $plainLyric = static fn ($line) => trim(strip_tags(elearning_normalize_source_breaks(
        html_entity_decode($line, ENT_QUOTES | ENT_HTML5, 'UTF-8')
    )));
    $hymnText = json_decode($rowEntry['la7nText'] ?? '');
    $arabicVerses = array_values(array_filter(array_map(
        $plainLyric,
        array_filter((array) ($hymnText->la7nArabic ?? []), 'is_string')
    ), static fn ($line) => $line !== ''));
    $copticVerses = array_filter((array) ($hymnText->la7nCoptic ?? []), 'is_string');
    $unicodeVerses = array_map('elearning_convert_avva_shenouda', $copticVerses);
    $searchableVerses = array_merge(
        $unicodeVerses,
        $copticVerses,
        (array) ($hymnText->la7nMo3arrab ?? []),
        (array) ($hymnText->OtherLanguage->OtherLanguageText ?? []),
        (array) ($hymnText->OtherLanguage->OtherLanguageMo3arrabText ?? [])
    );
    $searchableVerses = array_values(array_unique(array_merge($arabicVerses, array_map(
        $plainLyric,
        array_filter($searchableVerses, 'is_string')
    ))));
    return [
        'id' => (string) $rowEntry['La7nID'],
        'title' => html_entity_decode(strip_tags($rowEntry['La7nTitle']), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
        'url' => $rowEntry['URL'],
        'metadata' => $rowEntry['Monasba'],
        'occasion' => $rowEntry['Monasba'],
        'difficulty' => (string) $rowEntry['DifficultyLevel'],
        'keywords' => $rowEntry['Keywords'],
        'preview' => $arabicVerses[0] ?? '',
        'body' => $searchableVerses,
    ];
}
