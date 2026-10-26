<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/api/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/elearning/PdoQuizRepository.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/elearning/QuizHistoryService.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: private, no-store');
try {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') throw new QuizException('Method Not Allowed',405);
    $session = SessionManager::validateSession();
    if (!$session || !isset($session['user_id'])) throw new QuizException('Unauthorized',401);
    $offset = filter_var($_GET['offset']??0,FILTER_VALIDATE_INT,['options'=>['min_range'=>0,'max_range'=>1000000]]);
    if ($offset===false) throw new QuizException('Invalid offset',400);
    $ids=[];
    foreach (['quiz_id','attempt_id'] as $field) {
        if (isset($_GET[$field])) {
            $ids[$field]=filter_var($_GET[$field],FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>2147483647]]);
            if (!$ids[$field]) throw new QuizException('Invalid '.$field,400);
        }
    }
    if (count($ids)>1) throw new QuizException('Choose quiz_id or attempt_id',400);
    $stage = ($_GET['level'] ?? '') === '' ? null : $_GET['level'];
    $scope = $_GET['scope'] ?? '';
    if (($stage !== null && !is_string($stage)) || !in_array($scope, ['', 'unavailable', 'archive'], true)) throw new QuizException('Invalid filters',400);
    LessonCatalog::filterRows([], '', $stage);
    $service=new QuizHistoryService(new PdoQuizRepository(connect()));
    $userId=(int)$session['user_id'];
    $result=isset($ids['attempt_id'])?['attempt'=>$service->attempt($userId,$ids['attempt_id'])]
        :(isset($ids['quiz_id'])?$service->attempts($userId,$ids['quiz_id'],$offset)
            :(($_GET['view'] ?? '') === 'board' ? $service->board($userId)
                :(($_GET['view'] ?? '') === 'catalog' ? $service->catalog($userId,$offset,$stage,$scope !== '') : $service->quizzes($userId,$offset))));
    echo json_encode($result,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
} catch (QuizException | InvalidArgumentException $e) {
    http_response_code($e->getCode()); echo json_encode(['error'=>$e->getMessage()]);
} catch (Throwable $e) {
    error_log('Quiz history unavailable: '.$e->getMessage());
    http_response_code(503); echo json_encode(['error'=>'Quiz history temporarily unavailable']);
}
