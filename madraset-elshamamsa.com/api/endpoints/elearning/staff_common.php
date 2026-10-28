<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/php/security_helpers/SessionManager.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/php/security_helpers/csrf.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/php/elearning/PdoClassRepository.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/php/elearning/ClassRosterService.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/php/elearning/PdoClassReportRepository.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/php/elearning/ClassReportService.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/php/elearning/CourseReportService.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/php/elearning/PdoCourseReportRepository.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/php/elearning/CourseStaffService.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/php/elearning/StaffTeacherPreview.php';

function staff_api(array $methods,callable $handler): void
{
    header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: private, no-store');
    try {
        if (!in_array($_SERVER['REQUEST_METHOD'],$methods,true)) { header('Allow: '.implode(', ',$methods)); throw new QuizException('Method Not Allowed',405); }
        $session=SessionManager::validateSession();
        if (!$session || !isset($session['user_id']) || (int)$session['user_id']<1) throw new QuizException('Unauthorized',401);
        $actor=(int)$session['user_id'];
        $pdo=db()->getConnection(); // Existing UTF-8 connection throws instead of printing diagnostics.
        $classes=new PdoClassRepository($pdo); $classes->ready();
        (new StaffAuthorization($classes))->role($actor);
        // Reject query selectors on writes before CSRF parsing or any handler runs.
        if (array_key_exists('view_as_teacher',$_GET) && $_SERVER['REQUEST_METHOD']!=='GET') throw new QuizException('Teacher preview is read-only',403);
        $input=[];
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            if (stripos($_SERVER['CONTENT_TYPE']??'','application/json')!==0) throw new QuizException('JSON required',400);
            $raw=file_get_contents('php://input',false,null,0,16385);
            if ($raw===false || strlen($raw)>16384) throw new QuizException('Request too large',400);
            $token=$_SERVER['HTTP_X_CSRF_TOKEN']??null;
            if (!is_string($token) || strlen($token)>128 || !CSRF::validateToken($token,'elearning-staff',false)) throw new QuizException('CSRF validation failed',403);
            try { $input=json_decode($raw,true,16,JSON_THROW_ON_ERROR); } catch (JsonException $e) { throw new QuizException('Invalid JSON',400); }
            if (!is_array($input) || array_is_list($input)) throw new QuizException('JSON object required',400);
        }
        $identity=(new StaffTeacherPreview($classes))->resolve($actor,$_SERVER['REQUEST_METHOD'],$GLOBALS['elearning_endpoint']??'',$_GET,$input);
        $result=$handler($identity['actor'],$classes,new ClassReportService($classes,new PdoClassReportRepository($pdo)),$input,
            new CourseReportService($classes,new PdoCourseReportRepository($pdo)));
        if ($identity['preview']!==null) $result['preview']=$identity['preview'];
        // Starting the CSRF PHP session may replace cache headers.
        header('Cache-Control: private, no-store');
        echo json_encode($result,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
    } catch (QuizException $e) { header('Cache-Control: private, no-store'); http_response_code($e->getCode()); echo json_encode(['error'=>$e->getMessage()]); }
    catch (PDOException $e) {
        header('Cache-Control: private, no-store');
        if (($e->errorInfo[1]??0)===1062) { http_response_code(409); echo json_encode(['error'=>'Duplicate class, year, course or account link; reload']); }
        else { error_log('Staff database unavailable: '.$e->getMessage()); http_response_code(503); echo json_encode(['error'=>'Staff system temporarily unavailable']); }
    } catch (Throwable $e) { header('Cache-Control: private, no-store'); error_log('Staff request unavailable: '.$e->getMessage()); http_response_code(503); echo json_encode(['error'=>'Staff system temporarily unavailable']); }
}
function staff_id(string $field): int
{
    $value=$_GET[$field]??null;
    if (!is_string($value) || !preg_match('/^[1-9][0-9]*$/D',$value) || strlen($value)>10) throw new QuizException('Invalid '.$field,400);
    return ClassRosterService::id((int)$value);
}
function staff_offset(): int
{
    $value=$_GET['offset']??'0';
    if (!is_string($value) || !preg_match('/^(0|[1-9][0-9]*)$/D',$value) || strlen($value)>7 || (int)$value>1000000) throw new QuizException('Invalid offset',400);
    return (int)$value;
}
