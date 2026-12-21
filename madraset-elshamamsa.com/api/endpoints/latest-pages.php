<?php
// Home page "صفحات جديدة": the newest published page of each library plus the newest
// published eLearning lessons, newest first. Pages from the last 30 days are flagged as new.
include_once $_SERVER['DOCUMENT_ROOT'] . '/api/config.php';

header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['message' => 'Method Not Allowed']);
    return;
}

const LATEST_PAGES_LIMIT = 8;
const LATEST_PAGES_NEW_DAYS = 30;

// lib => [table, title, date, published flag, summary, image, social, pill]
$latestPagesSources = [
    'al7an' => ['Al7an', 'La7nTitle', 'publishDate', 'toPublish', 'SubCategory', 'imageURL', 'la7nSocial', 'Monasba'],
    'ta2amolat' => ['Ta2amolatAl7an', 'Ta2amolTitle', 'publishDate', 'toPublish', 'Summary', 'imageURL', 'ta2amolSocial', 'Category'],
    'taqs' => ['TaqsArticles', 'Title', 'PublishDate', 'ToPublish', 'Summary', 'ImageURL', 'Social', 'Category'],
    'coptic' => ['CopticLessons', 'DarsTitle', 'publishDate', 'toPublish', 'DarsHeadline', 'imageURL', 'SocialCounters', null],
    'tari5' => ['Tari5Kenisa', 'Title', 'PublishDate', 'ToPublish', 'Summary', 'ImageURL', 'Social', 'Category'],
    'bible' => ['BibleSummary', 'Title', 'publishDate', 'toPublish', 'Summary', 'thumbnailURL', 'Social', 'Category'],
    'cartoon' => ['BibleCartoon', 'CartoonTitle', 'publishDate', 'toPublish', 'CartoonSummary', 'posterURL', 'SocialCounters', null],
    'wa3zat' => ['Wa3zat', 'Wa3zaTitle', 'publishDate', 'toPublish', 'Summary', 'imageURL', 'wa3zaSocial', 'Category'],
    'kotob' => ['KotobWTa2amolat', 'KetabTitle', 'publishDate', 'toPublish', 'Summary', 'imageURL', 'ketabSocial', 'Category'],
    'general' => ['Ma3lomat3amma', 'Ma3lomaTitle', 'publishDate', 'toPublish', 'Summary', 'imageURL', 'ma3lomaSocial', 'Category'],
];

function latest_pages_social($json): array
{
    $social = is_string($json) ? json_decode($json, true) : null;
    if (!is_array($social)) return [];
    $out = [];
    foreach (['likes' => 'nbLikes', 'whatsapp' => 'nbWhatsapp', 'downloads' => 'nbDownload'] as $key => $field) {
        $value = (int) ($social[$field] ?? 0);
        if ($value > 0) $out[$key] = $value;
    }
    return $out;
}

function latest_pages_text($value, int $max = 140): string
{
    // Some summaries (e.g. BibleSummary) are stored as JSON objects.
    $decoded = is_string($value) && str_starts_with(ltrim($value), '{') ? json_decode($value, true) : null;
    if (is_array($decoded)) $value = $decoded['She3ar'] ?? $decoded['Mola5as'] ?? reset($decoded);
    $text = trim(preg_replace('/\s+/u', ' ', strip_tags(html_entity_decode((string) $value, ENT_QUOTES, 'UTF-8'))));
    return mb_strlen($text) > $max ? mb_substr($text, 0, $max - 1) . '…' : $text;
}

try {
    $db = connect();
    $pages = [];
    foreach ($latestPagesSources as $lib => [$table, $title, $date, $flag, $summary, $image, $social, $pill]) {
        $columns = "`$title` AS title, `$date` AS date, URL AS url, `$summary` AS summary, `$image` AS image, `$social` AS social"
            . ($pill ? ", `$pill` AS pill" : '');
        $stmt = $db->query("SELECT $columns FROM `$table` WHERE `$flag` = 1 AND `$date` IS NOT NULL ORDER BY `$date` DESC LIMIT 1");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) continue;
        $pages[] = [
            'lib' => $lib,
            'title' => latest_pages_text($row['title'], 90),
            'url' => preg_replace('#^http://#', 'https://', (string) $row['url']),
            'summary' => latest_pages_text($row['summary']),
            'image' => (string) ($row['image'] ?? ''),
            'pill' => latest_pages_text($row['pill'] ?? '', 40),
            'date' => (string) $row['date'],
            'social' => latest_pages_social($row['social']),
        ];
    }

    $stmt = $db->query(
        "SELECT l.id, l.name, l.url, l.content_path, l.image_url, l.summary, COALESCE(l.publish_date, l.created_at) AS date, c.name AS course
         FROM el_lessons l LEFT JOIN el_courses c ON c.id = l.course_id
         WHERE l.to_publish = 1
         ORDER BY date DESC, l.id DESC LIMIT 2"
    );
    require_once $_SERVER['DOCUMENT_ROOT'] . '/elearning/lesson-routing.php';
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $pages[] = [
            'lib' => 'elearning',
            'title' => latest_pages_text($row['name'], 90),
            'url' => 'https://madraset-elshamamsa.com' . elearning_lesson_href($row),
            'summary' => latest_pages_text($row['summary'] ?? ''),
            'image' => (string) ($row['image_url'] ?? ''),
            'pill' => latest_pages_text($row['course'] ?? '', 40),
            'date' => (string) $row['date'],
            'social' => [],
        ];
    }

    usort($pages, fn($a, $b) => strcmp($b['date'], $a['date']));
    $pages = array_slice($pages, 0, LATEST_PAGES_LIMIT);
    $now = time();
    foreach ($pages as &$page) {
        $page['isNew'] = ($now - strtotime($page['date'])) <= LATEST_PAGES_NEW_DAYS * 86400;
        $page['date'] = substr($page['date'], 0, 10);
    }
    unset($page);

    header('Cache-Control: public, max-age=600');
    echo json_encode(['pages' => $pages], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['message' => 'Could not load the latest pages']);
}
