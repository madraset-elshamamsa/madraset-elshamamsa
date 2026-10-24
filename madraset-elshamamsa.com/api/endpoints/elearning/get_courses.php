<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/elearning/CourseCatalog.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
try {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') { header('Allow: GET'); throw new InvalidArgumentException('Method Not Allowed', 405); }
    $query = $_GET['q'] ?? ''; $school = $_GET['school'] ?? ''; $stage = ($_GET['level'] ?? '') === '' ? null : $_GET['level'];
    $page = filter_var($_GET['page'] ?? '1', FILTER_VALIDATE_INT, ['options'=>['min_range'=>1, 'max_range'=>100000]]);
    if (!is_string($query) || !preg_match('//u',$query) || preg_match_all('/./us',$query)>100 || !is_string($school) || ($stage!==null&&!is_string($stage)) || $page===false) throw new InvalidArgumentException('Invalid request',400);
    LessonCatalog::filterRows([], $school, $stage);
    $rows = db()->getConnection()->query(
        'SELECT c.id,c.name,c.description AS summary,c.name AS course_name,c.url AS course_slug,
                s.name AS school_name,s.url AS school_slug,COUNT(l.id) AS published_count
         FROM el_courses c JOIN el_schools s ON s.id=c.school_id
         LEFT JOIN el_lessons l ON l.course_id=c.id AND l.to_publish=1
         GROUP BY c.id,c.name,c.description,c.url,s.name,s.url,c.sort_order,s.sort_order
         ORDER BY s.sort_order,c.sort_order,c.id'
    )->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(CourseCatalog::searchRows($rows,$query,$page,$school,$stage), JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
} catch (InvalidArgumentException $error) {
    http_response_code($error->getCode()); echo json_encode(['error'=>$error->getMessage()]);
} catch (Throwable $error) {
    error_log('Course catalog failed: ' . $error->getMessage()); http_response_code(503); echo json_encode(['error'=>'Course catalog temporarily unavailable']);
}
