<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/api/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/csrf.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/elearning/QuizService.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/elearning/PdoQuizRepository.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/elearning/GamificationService.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/elearning/PdoGamificationRepository.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: private, no-store');
header('Vary: Cookie');
try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') throw new QuizException('Method Not Allowed', 405);
    $session = SessionManager::validateSession();
    if (!$session || !isset($session['user_id'])) throw new QuizException('Unauthorized', 401);
    if (!csrf_validate('elearning-progress', false)) throw new QuizException('CSRF validation failed', 403);
    $raw = file_get_contents('php://input', false, null, 0, 65537);
    if ($raw === false || strlen($raw) > 65536) throw new QuizException('Submission too large', 400);
    try { $input = json_decode($raw, true, 32, JSON_THROW_ON_ERROR); }
    catch (JsonException $e) { throw new QuizException('Invalid JSON', 400); }
    if (!is_array($input) || !is_int($input['quiz_id'] ?? null)
        || !is_int($input['user_id'] ?? null) || !is_string($input['submission_id'] ?? null) || !is_array($input['answers'] ?? null)) {
        throw new QuizException('Invalid submission', 400);
    }
    if ($input['user_id'] !== (int) $session['user_id']) throw new QuizException('Learner account changed; reload the lesson', 409);
    if (isset($input['quiz_version']) && (!is_int($input['quiz_version']) || $input['quiz_version']<1)) throw new QuizException('Invalid quiz version',400);
    $db = connect();
    $result = (new QuizService(new PdoQuizRepository($db, (int) $session['user_id'])))->submit(
        (int) $session['user_id'], $input['quiz_id'], $input['submission_id'], $input['answers'], $input['quiz_version'] ?? null
    );
    $result['gamification'] = null; $result['new_badges'] = [];
    // The canonical attempt is committed before derived rewards are evaluated.
    // Both paths reconcile original attempt dates; a retry on another day is not
    // another active day. Dashboard evaluation also repairs a failed reward write.
    try {
        $service = new GamificationService(new PdoGamificationRepository($db));
        if ($result['replayed']) {
            $result['gamification'] = $service->getSummary((int) $session['user_id']);
        } else {
            $reward = $service->recordQuizResult((int) $session['user_id'], $input['quiz_id']);
            $result['gamification'] = $reward['gamification'];
            $result['new_badges'] = $reward['new_badges'];
        }
    } catch (Throwable $e) { error_log('Quiz gamification evaluation failed: ' . $e->getMessage()); }
    header('Cache-Control: private, no-store');
    header('Vary: Cookie');
    echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
} catch (CourseEnrollmentException $e) {
    header('Cache-Control: private, no-store');
    header('Vary: Cookie');
    error_log('Quiz enrollment setup unavailable: ' . $e->getMessage());
    http_response_code(503);
    echo json_encode(['error'=>'Course enrollment unavailable; setup required', 'enrollment_available'=>false]);
} catch (QuizException $e) {
    header('Cache-Control: private, no-store');
    header('Vary: Cookie');
    http_response_code($e->getCode());
    echo json_encode(['error'=>$e->getCode() === 503 ? 'Quiz temporarily unavailable' : $e->getMessage()]);
} catch (Throwable $e) {
    header('Cache-Control: private, no-store');
    header('Vary: Cookie');
    error_log('Quiz submission failed: ' . $e->getMessage());
    http_response_code(503); echo json_encode(['error'=>'Quiz temporarily unavailable; retry the same submission']);
}
