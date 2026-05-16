<?php
/**
 * POST /api/endpoints/elearning/mark_progress.php
 *
 * Upserts a progress record for the logged-in user.
 * Called by the frontend state machine:
 *   - Scroll past 70%  => status: "in_progress"
 *   - Click CTA        => status: "completed"
 *
 * Request JSON body:
 * {
 *   "lesson_id": 16,
 *   "status": "in_progress" | "completed"
 * }
 *
 * Response JSON:
 * { "success": true, "status": "completed" }
 */

include_once $_SERVER['DOCUMENT_ROOT'] . '/api/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/csrf.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed']);
    exit;
}

$session = SessionManager::validateSession();
if (!$session || !isset($session['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized. Please log in to track progress.']);
    exit;
}

// false = non-consuming token: one token covers both the automatic in_progress
// write and the explicit completed write during the same reader visit.
if (!csrf_validate('elearning-progress', false)) {
    http_response_code(403);
    echo json_encode(['error' => 'CSRF validation failed']);
    exit;
}

$userId = (int) $session['user_id'];
$input  = json_decode(file_get_contents('php://input'), true);

$lessonId = isset($input['lesson_id']) ? (int) $input['lesson_id'] : 0;
$status   = $input['status'] ?? '';

if ($lessonId <= 0 || !in_array($status, ['in_progress', 'completed'], true)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid lesson_id or status. Status must be "in_progress" or "completed"']);
    exit;
}

try {
    $db = connect();

    // Verify the lesson exists
    $check = $db->prepare('SELECT id FROM el_lessons WHERE id = :id');
    $check->execute([':id' => $lessonId]);
    if (!$check->fetch()) {
        http_response_code(404);
        echo json_encode(['error' => 'Lesson not found']);
        exit;
    }

    $completedAt = ($status === 'completed') ? date('Y-m-d H:i:s') : null;

    // Upsert: insert new record or upgrade in_progress -> completed
    // Note: we never downgrade a 'completed' lesson back to 'in_progress'
    $stmt = $db->prepare(
        'INSERT INTO el_user_progress (user_id, lesson_id, status, completed_at)
         VALUES (:uid, :lid, :status, :completed_at)
         ON DUPLICATE KEY UPDATE
             status       = IF(status = "completed", "completed", VALUES(status)),
             completed_at = IF(status = "completed", completed_at, VALUES(completed_at))'
    );
    $stmt->execute([
        ':uid'          => $userId,
        ':lid'          => $lessonId,
        ':status'       => $status,
        ':completed_at' => $completedAt,
    ]);

    echo json_encode(['success' => true, 'status' => $status]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Internal Server Error', 'details' => $e->getMessage()]);
}
