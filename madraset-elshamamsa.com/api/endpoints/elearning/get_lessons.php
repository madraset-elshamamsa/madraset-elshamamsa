<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/elearning/LessonCatalog.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        header('Allow: GET');
        throw new InvalidArgumentException('Method Not Allowed', 405);
    }
    $query = $_GET['q'] ?? '';
    $school = $_GET['school'] ?? '';
    $stage = ($_GET['level'] ?? '') === '' ? null : $_GET['level'];
    if (!is_string($school) || ($stage !== null && !is_string($stage))) throw new InvalidArgumentException('Invalid filters', 400);
    LessonCatalog::filterRows([], $school, $stage);
    $page = filter_var($_GET['page'] ?? '1', FILTER_VALIDATE_INT, ['options'=>['min_range'=>1, 'max_range'=>100000]]);
    if (!is_string($query) || !preg_match('//u', $query) || preg_match_all('/./us', $query) > 100 || $page === false) {
        throw new InvalidArgumentException('Invalid query or page', 400);
    }
    $result = LessonCatalog::normalize($query) === ''
        ? LessonCatalog::searchRows([], $query, $page)
        : (new LessonCatalog(db()->getConnection()))->search($query, $page, $school, $stage);
    echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
} catch (InvalidArgumentException $error) {
    http_response_code($error->getCode());
    echo json_encode(['error'=>$error->getMessage()]);
} catch (Throwable $error) {
    error_log('Lesson search failed: ' . $error->getMessage());
    http_response_code(503);
    echo json_encode(['error'=>'Lesson search temporarily unavailable']);
}
