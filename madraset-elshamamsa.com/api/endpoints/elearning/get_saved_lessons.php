<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/elearning/LessonCatalog.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: private, no-store');
header('Vary: Cookie');

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        header('Allow: GET');
        http_response_code(405);
        echo json_encode(['error'=>'Method Not Allowed']);
        exit;
    }
    $session = SessionManager::validateSession();
    if (!$session || empty($session['user_id'])) {
        http_response_code(401);
        echo json_encode(['error'=>'Unauthorized']);
        exit;
    }
    $page = filter_var($_GET['page'] ?? '1', FILTER_VALIDATE_INT, ['options'=>['min_range'=>1, 'max_range'=>100000]]);
    if ($page === false) {
        http_response_code(400);
        echo json_encode(['error'=>'Invalid page']);
        exit;
    }
    // Saving from the reader is a separately released feature. Do not query its
    // optional tables or promise a reader action that is not shipped yet.
    echo json_encode(['enabled'=>false, 'items'=>[], 'page'=>$page, 'page_size'=>LessonCatalog::PAGE_SIZE, 'has_more'=>false]);
} catch (Throwable $error) {
    error_log('Saved lessons failed: ' . $error->getMessage());
    http_response_code(503);
    echo json_encode(['error'=>'Saved lessons temporarily unavailable']);
}
