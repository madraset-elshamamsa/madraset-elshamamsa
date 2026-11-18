<?php

require_once __DIR__ . '/public-routes.php';

require_once __DIR__ . '/reading-copy.php';
require_once __DIR__ . '/hymn-catalogue.php';

function pwa_missing(string $key): void
{
    http_response_code(404);
    header('X-PWA-Public-Missing: ' . $key);
}

function pwa_public_record_urls(string $key): array
{
    // Legacy rows can still use HTTP for this exact first-party path.
    return [PWA_SITE . $key, 'http://madraset-elshamamsa.com' . $key, $key];
}

function pwa_is_published(string $file, array $query, array $tables, string $key): bool
{
    if (preg_match('~^/al7an/([1-9][0-9]{0,9})\.php$~D', $key, $parts)) {
        return (bool) pwa_hymn_subcategories(null, (int) $parts[1]);
    }
    if (!$tables && !array_intersect_key($query, ['id' => true, 'course_id' => true, 'q' => true])) {
        return true;
    }
    require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/db.php';
    $pdo = db()->getConnection();
    if ($file === 'elearning/Lessons/reader.php') {
        require_once $_SERVER['DOCUMENT_ROOT'] . '/elearning/lesson-routing.php';
        $statement = $pdo->prepare('SELECT content_path FROM el_lessons WHERE id = ? AND to_publish = 1');
        $statement->execute([$query['id']]);
        $lesson = $statement->fetch();
        return $lesson && !elearning_external_content_url($lesson['content_path'] ?? null);
    }
    if ($file === 'generateVerse.php') {
        // The verse library lists every row in this public table.
        $statement = $pdo->prepare('SELECT ID FROM VerseWithExplanation WHERE ID = ?');
        $statement->execute([$query['id']]);
        return (bool) $statement->fetchColumn();
    }
    if ($file === 'elearning/Lessons/index.php') {
        $statement = $pdo->prepare('SELECT 1 FROM el_lessons WHERE course_id = ? AND to_publish = 1 LIMIT 1');
        $statement->execute([$query['course_id']]);
        return (bool) $statement->fetchColumn();
    }
    if ($file === 'Seneksar.php') {
        $statement = $pdo->prepare('SELECT 1 FROM Seneksar WHERE ID = ?');
        $statement->execute([$query['q']]);
        return (bool) $statement->fetchColumn();
    }
    foreach ($tables as $table) {
        // Table names come only from PWA_LIBRARIES. BINARY keeps the match
        // consistent with case-sensitive paths on the release server.
        $statement = $pdo->prepare("SELECT 1 FROM `$table` WHERE toPublish = 1 AND BINARY URL IN (?, ?, ?) LIMIT 1");
        $statement->execute(pwa_public_record_urls($key));
        if ($statement->fetchColumn()) {
            return true;
        }
    }
    return false;
}

function pwa_render_legacy(string $pwaFile, string $pwaKey, array $pwaQuery, array $pwaTables): string
{
    $pwaRoot = realpath(dirname(__DIR__));
    $pwaRenderer = realpath($pwaRoot . '/' . $pwaFile);
    if (!$pwaRenderer || !str_starts_with($pwaRenderer, $pwaRoot . DIRECTORY_SEPARATOR)) {
        throw new RuntimeException('Public renderer missing');
    }
    $skipCookie = true;
    $pwaRenderingPublicCopy = true;
    $_COOKIE = [];
    $_GET = $pwaQuery;
    $_REQUEST = $pwaQuery;
    $_SERVER['REQUEST_URI'] = $pwaKey;
    $_SERVER['QUERY_STRING'] = http_build_query($pwaQuery);
    $_SERVER['PHP_SELF'] = '/' . $pwaFile;
    $_SERVER['SCRIPT_NAME'] = '/' . $pwaFile;
    $_SERVER['SCRIPT_FILENAME'] = $pwaRenderer;
    $pwaPreviousDirectory = getcwd();
    $pwaOutputLevel = ob_get_level();
    ob_start();
    try {
        chdir(dirname($pwaRenderer));
        require $pwaRenderer;
        if ($pwaTables) {
            $record = match (true) {
                str_starts_with($pwaFile, 'al7an/') => $la7nData ?? [],
                default => $cartoonData ?? $sefrData ?? $articleData ?? [],
            };
            $canonical = $record['URL'] ?? null;
            if (!in_array($canonical, pwa_public_record_urls($pwaKey), true) ||
                (int) ($record['toPublish'] ?? $record['ToPublish'] ?? 0) !== 1) {
                throw new RuntimeException('Renderer record differs from its eligible publication');
            }
        }
        return ob_get_contents();
    } finally {
        while (ob_get_level() > $pwaOutputLevel) {
            ob_end_clean();
        }
        chdir($pwaPreviousDirectory);
    }
}

function pwa_catalog(): string
{
    require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/db.php';
    $courses = db()->getConnection()->query(
        'SELECT c.id, c.name, s.name AS school_name FROM el_courses c JOIN el_schools s ON s.id = c.school_id
         WHERE EXISTS (SELECT 1 FROM el_lessons l WHERE l.course_id = c.id AND l.to_publish = 1)
         ORDER BY s.sort_order, c.sort_order, c.id'
    )->fetchAll();
    $html = '<h1>كل المناهج</h1><p>التقدّم، الاختبارات ومتابعة الفصل تحتاج إلى اتصال بالإنترنت.</p><ul>';
    foreach ($courses as $course) {
        $html .= '<li><a href="/elearning/Lessons/?course_id=' . (int) $course['id'] . '">'
            . pwa_escape($course['name']) . '</a> · ' . pwa_escape($course['school_name']) . '</li>';
    }
    return $html . '</ul>';
}

function pwa_document(string $key, string $file, array $query, string $group, array $tables): array
{
    $assets = [];
    if (preg_match('~^/al7an/([1-9][0-9]{0,9})\.php$~D', $key, $parts)) {
        [$title, $body] = pwa_hymn_subcategory((int) $parts[1], $key, $assets);
    } elseif (array_key_exists($key, PWA_HYMN_CATALOGUES)) {
        [$title, $body] = pwa_hymn_catalogue($key);
        $assets[pwa_lesson_script()] = 'script';
    } elseif ($key === '/elearning/') {
        $title = 'كل المناهج';
        $body = pwa_catalog();
    } else {
        $markup = pwa_render_legacy($file, $key, $query, $tables);
        $unsafeHeaders = preg_grep('/^(?:Set-Cookie|Location):/i', headers_list());
        if (session_status() === PHP_SESSION_ACTIVE || $unsafeHeaders || http_response_code() !== 200) {
            throw new RuntimeException('Public renderer attempted to start a session or redirect');
        }
        [$title, $body] = pwa_project_document($markup, $key, $file, $group, $assets);
    }
    $metadata = pwa_metadata($title, $group, $assets);
    return [$title, $body, $metadata, $assets];
}

ini_set('display_errors', '0');
header('Cache-Control: no-store');
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
    http_response_code(405);
    header('Allow: GET');
    return;
}
$key = $_GET['page'] ?? null;
$route = is_string($key) && strlen($key) <= 512 && count($_GET) === 1 ? pwa_resolve_route($key) : null;
if (!$route) {
    http_response_code(404);
    return;
}
try {
    http_response_code(200);
    [$file, $query, $group] = $route;
    $tables = $route[3] ?? [];
    if (!is_file(dirname(__DIR__) . '/' . $file) || !pwa_is_published($file, $query, $tables, $key)) {
        pwa_missing($key);
        return;
    }
    [$title, $body, $metadata, $assets] = pwa_document($key, $file, $query, $group, $tables);
    if (!pwa_is_published($file, $query, $tables, $key)) {
        header_remove();
        header('Cache-Control: no-store');
        pwa_missing($key);
        return;
    }
    $etag = '"' . hash('sha256', $title . $body . $metadata . hash_file('sha256', __DIR__ . '/reader-template.php')) . '"';
    header_remove();
    header('Cache-Control: public, no-cache, max-age=0, must-revalidate');
    header('X-PWA-Public-Copy: ' . $key);
    header('X-Robots-Tag: noindex');
    header('Content-Type: text/html; charset=utf-8');
    header("Content-Security-Policy: default-src 'none'; script-src 'self' " . PWA_MAP_ROOT . "jsvectormap.min.js " . PWA_MAP_ROOT
        . "maps/world.js; style-src 'self' 'unsafe-inline' " . PWA_MAP_ROOT . "jsvectormap.min.css; img-src 'self' " . PWA_ASSET_HOST
        . " data:; font-src 'self' " . PWA_ASSET_HOST . "; connect-src 'self'; base-uri 'none'; form-action 'none'; frame-ancestors 'none'");
    header('ETag: ' . $etag);
    foreach (explode(',', $_SERVER['HTTP_IF_NONE_MATCH'] ?? '') as $validator) {
        $validator = trim($validator);
        // Apache and the edge can suffix the validator for a compressed
        // representation. The public document is the same after decoding.
        $pattern = '~^(?:W/)?"' . preg_quote(trim($etag, '"'), '~') . '(?:-gzip|-br)?"$~D';
        if ($validator === '*' || preg_match($pattern, $validator)) {
            if ($validator !== '*') {
                header('ETag: ' . $validator);
            }
            http_response_code(304);
            return;
        }
    }
} catch (Throwable $error) {
    error_log('Public reading copy failed: ' . $error->getMessage());
    header_remove();
    header('Cache-Control: no-store');
    http_response_code(503);
    return;
}
require __DIR__ . '/reader-template.php';
