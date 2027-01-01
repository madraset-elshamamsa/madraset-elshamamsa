<?php
/**
 * Suggested pages for one library, unread ones first.
 *
 * The page prints the first few cards and keeps the rest in inert <template>
 * elements, so it stays the same for every visitor and can be cached. The
 * visitor's reading history lives only in their browser, so
 * /js/unread-suggestions.js swaps the cards they already opened.
 */

const UNREAD_LIBRARIES = [
    'al7an' => [
        'table' => 'Al7an', 'id' => 'La7nID', 'group' => 'Monasba', 'card' => 'la7n-nav-entry',
        'published' => 'toPublish', 'counters' => 'la7nSocial', 'date' => 'publishDate', 'sort' => 'SubCategory, OrderInSubCategory',
        // The card shows only the first Arabic line of the text.
        'columns' => "La7nTitle, URL, imageURL, JSON_OBJECT('la7nArabic', JSON_ARRAY(JSON_UNQUOTE(JSON_EXTRACT(IF(JSON_VALID(la7nText), la7nText, '{}'), '$.la7nArabic[0]')))) AS la7nText",
    ],
    'verses' => [
        'table' => 'VerseWithExplanation', 'id' => 'ID', 'group' => 'Category', 'card' => 'verse-nav-entry',
        'counters' => 'Social', 'date' => 'publishDate',
        'columns' => 'Shahed, Aya, Sora',
    ],
    'ta2amol' => [
        'table' => 'Ta2amolatAl7an', 'id' => 'Ta2amolID', 'group' => 'Category', 'card' => 'ta2amol-nav-entry',
        'published' => 'toPublish', 'counters' => 'ta2amolCounters', 'date' => 'publishDate', 'recommended' => 'isRecommended',
        'columns' => 'Ta2amolTitle, URL, Summary, imageURL',
    ],
    'taqs' => [
        'table' => 'TaqsArticles', 'id' => 'ID', 'group' => 'Category', 'card' => 'taqs-nav-entry',
        'published' => 'ToPublish', 'counters' => 'Counters', 'date' => 'PublishDate', 'order' => 'categoryOrder',
        'columns' => 'Title, URL, Summary, ImageURL',
    ],
    'coptic' => [
        'table' => 'CopticLessons', 'id' => 'DarsID', 'card' => 'copticEntry',
        'published' => 'toPublish', 'counters' => 'darsCounters', 'date' => 'publishDate', 'order' => 'DarsOrder',
        'columns' => 'DarsTitle, DarsHeadline, DifficultyLevel, URL, imageURL, SocialCounters',
    ],
    'tari5' => [
        'table' => 'Tari5Kenisa', 'id' => 'ID', 'group' => 'Category', 'card' => 'tari5-nav-entry',
        'published' => 'ToPublish', 'counters' => 'Counters', 'date' => 'PublishDate', 'recommended' => 'isRecommended',
        'columns' => 'Title, URL, Summary, ImageURL',
    ],
    'bible' => [
        'table' => 'BibleSummary', 'id' => 'ID', 'group' => 'Category', 'card' => 'Bible-nav-entry',
        'published' => 'toPublish', 'counters' => 'Counters', 'date' => 'publishDate', 'order' => 'bibleOrder',
        'columns' => 'Title, URL, Summary, sefrCard, thumbnailURL',
    ],
    'cartoon' => [
        'table' => 'BibleCartoon', 'id' => 'CartoonID', 'card' => 'cartoon-nav-entry',
        'published' => 'toPublish', 'counters' => 'cartoonCounters', 'date' => 'publishDate', 'order' => 'bibleOrder',
        'columns' => 'CartoonTitle, URL, CartoonSummary, Shahed, posterURL, gifVideoURL',
    ],
    'wa3zat' => [
        'table' => 'Wa3zat', 'id' => 'Wa3zaID', 'group' => 'Category', 'card' => 'wa3za-nav-entry',
        'published' => 'toPublish', 'counters' => 'wa3zaCounters', 'date' => 'publishDate', 'recommended' => 'isRecommended',
        'columns' => 'Wa3zaTitle, Wa3ez, URL, Summary, imageURL',
    ],
    'kotob' => [
        'table' => 'KotobWTa2amolat', 'id' => 'KetabID', 'group' => 'Category', 'card' => 'mola5as-nav-entry',
        'published' => 'toPublish', 'counters' => 'ketabCounters', 'date' => 'publishDate', 'recommended' => 'isRecommended',
        'columns' => 'KetabTitle, KetabAuthor, URL, Summary, imageURL',
    ],
    'general' => [
        'table' => 'Ma3lomat3amma', 'id' => 'Ma3lomaID', 'group' => 'Category', 'card' => 'general-nav-entry',
        'published' => 'toPublish', 'counters' => 'ma3lomaCounters', 'date' => 'publishDate', 'recommended' => 'isRecommended',
        'columns' => 'Ma3lomaTitle, URL, Summary, imageURL',
    ],
    'quotes' => [
        'table' => 'AqwalAba2', 'id' => 'QuoteID', 'group' => 'Category', 'card' => 'quote-nav-entry',
        'published' => 'toPublish', 'counters' => 'Counters', 'date' => 'publishDate', 'recommended' => 'isRecommended',
        'columns' => 'Author, QuoteText, URL, Sora',
    ],
];

/** Reads the published items of a library, on the legacy mysqli connection or on PDO. */
function unread_library_rows($db, string $library): array
{
    $config = UNREAD_LIBRARIES[$library];
    $columns = array_filter([$config['id'], $config['group'] ?? '', $config['published'] ?? '', $config['counters'],
        $config['date'], $config['order'] ?? '', $config['recommended'] ?? '', $config['columns']]);
    $sql = 'SELECT ' . implode(', ', $columns) . ' FROM ' . $config['table']
        . (isset($config['published']) ? ' WHERE ' . $config['published'] . ' = 1' : '')
        . (isset($config['sort']) ? ' ORDER BY ' . $config['sort'] : '');
    $result = $db->query($sql);
    if ($result === false) {
        return [];
    }
    $rows = $db instanceof PDO ? $result->fetchAll(PDO::FETCH_ASSOC) : $result->fetch_all(MYSQLI_ASSOC);
    foreach ($rows as $index => &$row) {
        $counters = json_decode($row[$config['counters']] ?? '', true) ?: [];
        // Hymns and verses count no views, only likes, shares and downloads.
        $row['unreadViews'] = (int) ($counters['nbViews'] ?? array_sum($counters));
        $row['unreadOrder'] = $index;
    }
    return $rows;
}

/** For a library home page: hand-picked items first, then the most viewed. */
function unread_for_library($db, string $library): array
{
    $recommended = UNREAD_LIBRARIES[$library]['recommended'] ?? null;
    $rows = unread_library_rows($db, $library);
    usort($rows, static fn(array $a, array $b): int =>
        ($recommended ? $b[$recommended] <=> $a[$recommended] : 0) ?: $b['unreadViews'] <=> $a['unreadViews']);
    return ['card' => UNREAD_LIBRARIES[$library]['card'], 'near' => $rows, 'other' => []];
}

/**
 * For an article page: 'near' holds the same group (the next in a series comes
 * first) and 'other' the rest of the library, most viewed first.
 *
 * @param callable|null $isNear decides the group when it is not the category column
 * @param callable|null $isFirst rows to put at the front of the group, such as parts of the same book
 */
function unread_for_article($db, string $library, int $currentId, ?callable $isNear = null, ?callable $isFirst = null): array
{
    $config = UNREAD_LIBRARIES[$library];
    $rows = unread_library_rows($db, $library);
    $current = null;
    foreach ($rows as $row) {
        if ((int) $row[$config['id']] === $currentId) {
            $current = $row;
        }
    }
    $group = $config['group'] ?? null;
    $isNear ??= static fn(array $row): bool => $current !== null && ($group === null || $row[$group] === $current[$group]);
    $near = $other = [];
    foreach ($rows as $row) {
        if ((int) $row[$config['id']] === $currentId) {
            continue;
        }
        if ($isNear($row)) {
            $near[] = $row;
        } else {
            $other[] = $row;
        }
    }

    $order = isset($config['sort']) ? 'unreadOrder' : ($config['order'] ?? null);
    $recommended = $config['recommended'] ?? null;
    $position = $order && $current ? (int) $current[$order] : 0;
    $byDate = static fn(array $a, array $b): int => strcmp($b[$config['date']], $a[$config['date']]);
    usort($near, static fn(array $a, array $b): int =>
        ($isFirst ? $isFirst($b) <=> $isFirst($a) : 0)
        ?: ($order ? [(int) $a[$order] < $position, (int) $a[$order]] <=> [(int) $b[$order] < $position, (int) $b[$order]] : 0)
        ?: ($recommended ? $b[$recommended] <=> $a[$recommended] : 0)
        ?: $byDate($a, $b));
    usort($other, static fn(array $a, array $b): int => $b['unreadViews'] <=> $a['unreadViews']);
    return ['card' => $config['card'], 'near' => $near, 'other' => $other];
}

/** The lessons after this one, or all of them, in order. Used where the page promises the next lesson. */
function unread_next_in_series($db, string $library, ?int $currentId = null): array
{
    $config = UNREAD_LIBRARIES[$library];
    $rows = unread_library_rows($db, $library);
    $position = $currentId === null ? PHP_INT_MIN
        : (array_column($rows, $config['order'], $config['id'])[$currentId] ?? PHP_INT_MAX);
    $rows = array_values(array_filter($rows, static fn(array $row): bool => (int) $row[$config['order']] > (int) $position));
    usort($rows, static fn(array $a, array $b): int => (int) $a[$config['order']] <=> (int) $b[$config['order']]);
    return ['card' => $config['card'], 'near' => $rows, 'other' => [], 'series' => true];
}

function unread_print_cards(string $card, array $rows): void
{
    global $learntDorosResult, $userLoggedIn; // copticEntry marks learnt lessons.
    $showLibBadge = false;
    $comingFromArticlesLib = true; // Cards print data-lazysrc, so hidden ones download nothing.
    foreach ($rows as $rowEntry) {
        include $_SERVER['DOCUMENT_ROOT'] . '/cards/' . $card . '.php';
    }
}

/**
 * Prints the first $visible cards and keeps the others for the browser.
 * Returns the printed rows, so a second list on the page can skip them.
 */
function unread_render(array $suggestions, int $visible = 3, string $class = 'row row-cols-1 row-cols-md-3 gx-0 card-group'): array
{
    static $scriptPrinted = false;
    $printCards = static fn(array $rows) => unread_print_cards($suggestions['card'], $rows);
    $shown = array_slice([...$suggestions['near'], ...$suggestions['other']], 0, $visible);
    $nearShown = min($visible, count($suggestions['near']));

    echo '<div class="' . $class . '" data-unread-list="' . $visible . '" data-unread-near="' . $nearShown . '"'
        . (empty($suggestions['series']) ? '' : ' data-unread-series') . '>';
    $printCards($shown);
    echo '<template>';
    $printCards(array_slice($suggestions['near'], $nearShown));
    echo '</template><template data-unread-other>';
    $printCards(array_slice($suggestions['other'], $visible - $nearShown));
    echo '</template></div>';
    if (!$scriptPrinted) {
        $scriptPrinted = true;
        echo '<script src="/js/unread-suggestions.js?v=2" defer></script>';
    }
    return $shown;
}
