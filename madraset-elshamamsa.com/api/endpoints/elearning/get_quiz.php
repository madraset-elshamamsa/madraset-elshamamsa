<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/api/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/elearning/QuizService.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/elearning/PdoQuizRepository.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: private, no-store');
try {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') throw new QuizException('Method Not Allowed', 405);
    $session = SessionManager::validateSession();
    if (!$session || !isset($session['user_id'])) throw new QuizException('Unauthorized', 401);
    $lessonId = filter_var($_GET['lesson_id'] ?? null, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
    if (!$lessonId) throw new QuizException('Invalid lesson_id', 400);
    $repository = new PdoQuizRepository(connect());
    $response = $repository->transaction(function () use ($repository, $lessonId, $session) {
        $quiz = $repository->quizForLesson($lessonId);
        if (!$quiz) return ['quiz'=>null];
        $payload = QuizDefinition::learner($quiz);
        $payload['user_id'] = (int) $session['user_id'];
        $summary = $repository->attemptSummary((int) $session['user_id'], $quiz['id']);
        $used = (int) $summary['attempts_used'];
        $payload['best_score'] = $summary['best_score'] === null ? null : (int) $summary['best_score'];
        $payload['first_score'] = $summary['first_score'] === null ? null : (int) $summary['first_score'];
        $payload['max_attempts'] = QuizService::MAX_ATTEMPTS;
        $payload['attempts_used'] = $used;
        $payload['attempts_remaining'] = max(0, QuizService::MAX_ATTEMPTS - $used);
        return ['quiz'=>$payload];
    });
    echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
} catch (QuizException $e) {
    http_response_code($e->getCode());
    echo json_encode(['error'=>$e->getCode() === 503 ? 'Quiz temporarily unavailable' : $e->getMessage()]);
    if ($e->getCode() === 503) error_log('Quiz definition unavailable: ' . $e->getMessage());
} catch (Throwable $e) {
    error_log('Quiz retrieval failed: ' . $e->getMessage());
    http_response_code(503); echo json_encode(['error'=>'Quiz temporarily unavailable']);
}
