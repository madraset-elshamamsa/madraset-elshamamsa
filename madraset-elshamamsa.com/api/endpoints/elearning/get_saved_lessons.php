<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/elearning/LessonSocialService.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/elearning/PdoLessonSocialRepository.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: private, no-store');
header('Vary: Cookie');

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        header('Allow: GET');
        throw new LessonSocialException('Method Not Allowed', 405);
    }
    $session = SessionManager::validateSession();
    if (!$session || empty($session['user_id'])) throw new LessonSocialException('Unauthorized', 401);
    $page = filter_var($_GET['page'] ?? '1', FILTER_VALIDATE_INT, ['options'=>['min_range'=>1, 'max_range'=>100000]]);
    if ($page === false) throw new LessonSocialException('Invalid page', 400);
    $service = new LessonSocialService(new PdoLessonSocialRepository(db()->getConnection()));
    echo json_encode($service->savedLessons((int) $session['user_id'], $page), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
} catch (LessonSocialException $error) {
    http_response_code($error->getCode());
    echo json_encode(['error'=>$error->getMessage()]);
} catch (Throwable $error) {
    error_log('Saved lessons failed: ' . $error->getMessage());
    http_response_code(503);
    echo json_encode(['error'=>'Saved lessons temporarily unavailable']);
}
