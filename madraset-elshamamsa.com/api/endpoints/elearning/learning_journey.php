<?php
declare(strict_types=1);
include_once $_SERVER['DOCUMENT_ROOT'] . '/api/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/csrf.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/elearning/LearningJourneyService.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/elearning/PdoLearningJourneyRepository.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: private, no-store');
header('Vary: Cookie');
try {
    $method = $_SERVER['REQUEST_METHOD'];
    if (!in_array($method, ['GET', 'POST'], true)) {
        header('Allow: GET, POST');
        throw new RuntimeException('Method Not Allowed', 405);
    }
    $session = SessionManager::validateSession();
    $userId = $session && isset($session['user_id']) ? (int) $session['user_id'] : null;
    if ($method === 'POST') {
        if ($userId === null) throw new RuntimeException('Unauthorized', 401);
        if (!csrf_validate('elearning-progress', false)) throw new RuntimeException('CSRF validation failed', 403);
        $input = json_decode(file_get_contents('php://input'), true);
        if (!is_array($input) || !is_string($input['stage_key'] ?? null)) {
            throw new InvalidArgumentException('stage_key is required', 400);
        }
        $stage = $input['stage_key'];
        $subject = $input['subject'] ?? 'taqs';
    } else {
        $stage = $_GET['stage'] ?? null;
        $subject = $_GET['subject'] ?? 'taqs';
    }
    if (($stage !== null && !is_string($stage)) || !is_string($subject) || !isset(LearningJourneyService::SUBJECTS[$subject])) {
        throw new InvalidArgumentException('Invalid stage or subject', 400);
    }
    $service = new LearningJourneyService(new PdoLearningJourneyRepository(connect()));
    if ($method === 'POST') {
        if (array_key_exists('avatar_key', $input)) {
            if ($input['avatar_key'] !== null && !is_string($input['avatar_key'])) throw new InvalidArgumentException('Invalid avatar', 400);
            $service->setPreferences($userId, $stage, $input['avatar_key']);
        } else $service->setHomeStage($userId, $stage);
    }
    echo json_encode($service->home($userId, $stage, $subject), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
} catch (Throwable $e) {
    $code = (int) $e->getCode();
    if (!in_array($code, [400, 401, 403, 405, 503], true)) {
        error_log('E-learning journey failed: ' . $e->getMessage());
        $code = 500;
    }
    http_response_code($code);
    echo json_encode(['error'=>$code === 500 ? 'Learning journey unavailable' : $e->getMessage()]);
}
