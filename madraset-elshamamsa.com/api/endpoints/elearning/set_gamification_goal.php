<?php

include_once $_SERVER['DOCUMENT_ROOT'] . '/api/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/csrf.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/elearning/GamificationService.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/elearning/PdoGamificationRepository.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed']);
    exit;
}

$session = SessionManager::validateSession();
if (!$session || !isset($session['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

if (!csrf_validate('elearning-progress', false)) {
    http_response_code(403);
    echo json_encode(['error' => 'CSRF validation failed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$targetDays = is_array($input) && isset($input['target_days']) && is_int($input['target_days'])
    ? $input['target_days']
    : 0;

if ($targetDays < 1 || $targetDays > 7) {
    http_response_code(400);
    echo json_encode(['error' => 'target_days must be an integer between 1 and 7']);
    exit;
}

try {
    $db = connect();
    $service = new GamificationService(new PdoGamificationRepository($db));
    $goal = $service->scheduleWeeklyTarget((int) $session['user_id'], $targetDays);

    echo json_encode([
        'success' => true,
        'weekly_goal' => $goal,
    ]);
} catch (Throwable $error) {
    error_log('E-learning goal update failed: ' . $error->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Internal Server Error']);
}
