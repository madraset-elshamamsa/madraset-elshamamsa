<?php
// Titles for the suggestions in the top bar search (js/site-search.js):
// every published library page and eLearning lesson as [title, path, library, detail, keywords].
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/db.php';

header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    http_response_code(405);
    echo json_encode(['message' => 'Method Not Allowed']);
    return;
}

// [library, table, title, keywords, published flag]. Earlier libraries win ties in the suggestions.
$searchTitleSources = [
    ['مكتبة الألحان', 'Al7an', 'La7nTitle', 'Keywords', 'toPublish'],
    ['طقس', 'TaqsArticles', 'Title', 'Tags', 'ToPublish'],
    ['قبطي', 'CopticLessons', 'DarsTitle', 'Keywords', 'toPublish'],
    ['تأملات في الألحان', 'Ta2amolatAl7an', 'Ta2amolTitle', 'Tags', 'toPublish'],
    ['ملخص الكتاب المقدس', 'BibleSummary', 'Title', 'Tags', 'toPublish'],
    ['كارتون الكتاب المقدس', 'BibleCartoon', 'CartoonTitle', 'Tags', 'toPublish'],
    ['تاريخ كنيسة', 'Tari5Kenisa', 'Title', 'Tags', 'ToPublish'],
    ['معلومات عامة', 'Ma3lomat3amma', 'Ma3lomaTitle', 'Tags', 'toPublish'],
    ['كتب و مقالات', 'KotobWTa2amolat', 'KetabTitle', 'Tags', 'toPublish'],
    ['وعظات', 'Wa3zat', 'Wa3zaTitle', 'Tags', 'toPublish'],
    ['أقوال آباء', 'AqwalAba2', 'Author', 'Keywords', 'toPublish'],
];

function search_titles_text($value): string
{
    return trim(preg_replace('/\s+/u', ' ', strip_tags(html_entity_decode((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8'))));
}

try {
    $db = db()->getConnection();
    $titles = [];
    $add = static function ($title, $url, string $library, $detail = '', $keywords = '') use (&$titles): void {
        $title = search_titles_text($title);
        $path = preg_replace('#^https?://(?:www\.)?madraset-elshamamsa\.com(?=/)#i', '', trim((string) $url));
        if ($title === '' || !preg_match('#^/(?!/)#', $path)) return;
        $titles[] = [$title, $path, $library, search_titles_text($detail), search_titles_text($keywords)];
    };

    foreach ($searchTitleSources as [$library, $table, $title, $keywords, $flag]) {
        $rows = $db->query("SELECT `$title` AS title, URL AS url, `$keywords` AS keywords FROM `$table` WHERE `$flag` = 1");
        foreach ($rows->fetchAll(PDO::FETCH_ASSOC) as $row) $add($row['title'], $row['url'], $library, '', $row['keywords']);
    }

    require_once $_SERVER['DOCUMENT_ROOT'] . '/elearning/lesson-routing.php';
    $rows = $db->query(
        'SELECT l.id, l.name, l.content_path, l.course_id, l.url, c.name AS course
         FROM el_lessons l JOIN el_courses c ON c.id = l.course_id
         WHERE l.to_publish = 1 ORDER BY c.sort_order, l.sort_order, l.id'
    );
    foreach ($rows->fetchAll(PDO::FETCH_ASSOC) as $row) $add($row['name'], elearning_lesson_href($row), 'eLearning', $row['course']);

    foreach ($db->query('SELECT ID, Shahed FROM VerseWithExplanation ORDER BY ID DESC')->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $add($row['Shahed'], '/generateVerse.php?id=' . (int) $row['ID'], 'تأملات على الآيات');
    }
    foreach ($db->query('SELECT ID, DateEbty FROM Seneksar ORDER BY DateMilady')->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $add($row['DateEbty'], '/Seneksar.php?q=' . (int) $row['ID'], 'السنكسار');
    }

    // Cached for five minutes: .htaccess sets the header for this path.
    echo json_encode($titles, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
} catch (Throwable $e) {
    error_log('Search titles failed: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['message' => 'Could not load the titles']);
}
