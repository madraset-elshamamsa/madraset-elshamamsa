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
    $query = $_GET['q'] ?? '';
    $school = $_GET['school'] ?? '';
    $stage = ($_GET['level'] ?? '') === '' ? null : $_GET['level'];
    if (!is_string($query) || !preg_match('//u', $query) || preg_match_all('/./us', $query) > 100
        || !is_string($school) || ($stage !== null && !is_string($stage))) {
        throw new LessonSocialException('Invalid filters', 400);
    }
    LessonCatalog::filterRows([], $school, $stage);
    $service = new LessonSocialService(new PdoLessonSocialRepository(db()->getConnection()));
    echo json_encode($service->savedLessons((int) $session['user_id'], $page, $query, $school, $stage), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
} catch (LessonSocialException | InvalidArgumentException $error) {
    http_response_code($error->getCode());
    echo json_encode(['error'=>$error->getMessage()]);
} catch (Throwable $error) {
    error_log('Saved lessons failed: ' . $error->getMessage());
    http_response_code(503);
    echo json_encode(['error'=>'Saved lessons temporarily unavailable']);
}
