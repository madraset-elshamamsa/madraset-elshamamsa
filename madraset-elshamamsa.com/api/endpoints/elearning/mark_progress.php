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

    // Only published lessons can accept learner progress.
    $check = $db->prepare('SELECT id FROM el_lessons WHERE id = :id AND to_publish = 1');
    $check->execute([':id' => $lessonId]);
    if (!$check->fetch()) {
        http_response_code(404);
        echo json_encode(['error' => 'Lesson not found']);
        exit;
    }

    $now = new DateTimeImmutable('now', new DateTimeZone('Africa/Cairo'));
    $completedAt = ($status === 'completed') ? $now->format('Y-m-d H:i:s') : null;

    // Upsert: insert new record or upgrade in_progress -> completed
    // Note: we never downgrade a 'completed' lesson back to 'in_progress'
    $stmt = $db->prepare(
        'INSERT INTO el_user_progress (user_id, lesson_id, status, completed_at)
         VALUES (:uid, :lid, :status, :completed_at)
         ON DUPLICATE KEY UPDATE
             completed_at = CASE
                 WHEN status = "completed"
                 THEN COALESCE(completed_at, updated_at)
                 ELSE VALUES(completed_at)
             END,
             status = IF(status = "completed", "completed", VALUES(status))'
    );
    $stmt->execute([
        ':uid'          => $userId,
        ':lid'          => $lessonId,
        ':status'       => $status,
        ':completed_at' => $completedAt,
    ]);

    // Re-read the canonical timestamp after the upsert. Concurrent replays then
    // resolve to the same learning date, including at the Cairo midnight boundary.
    $canonicalStatement = $db->prepare(
        'SELECT status, completed_at FROM el_user_progress
         WHERE user_id = :user_id AND lesson_id = :lesson_id'
    );
    $canonicalStatement->execute([
        ':user_id' => $userId,
        ':lesson_id' => $lessonId,
    ]);
    $canonicalProgress = $canonicalStatement->fetch(PDO::FETCH_ASSOC);

    $gamification = null;
    $newBadges = [];
    if (
        $canonicalProgress
        && $canonicalProgress['status'] === 'completed'
        && $canonicalProgress['completed_at'] !== null
    ) {
        try {
            $service = new GamificationService(new PdoGamificationRepository($db));
            $completionTime = new DateTimeImmutable(
                $canonicalProgress['completed_at'],
                new DateTimeZone('Africa/Cairo')
            );
            $result = $service->recordLessonCompletion(
                $userId,
                $lessonId,
                $completionTime,
                $now
            );
            $gamification = $result['gamification'];
            $newBadges = $result['new_badges'];
        } catch (Throwable $error) {
            error_log('E-learning gamification evaluation failed: ' . $error->getMessage());
        }
    }

    // Canonical completion already succeeded. Journey reconciliation cannot fail it.
    $stageAchievements = [];
    if (($canonicalProgress['status'] ?? '') === 'completed') {
        try {
            require_once $_SERVER['DOCUMENT_ROOT'] . '/php/elearning/LearningJourneyService.php';
            require_once $_SERVER['DOCUMENT_ROOT'] . '/php/elearning/PdoLearningJourneyRepository.php';
            $journey = (new LearningJourneyService(new PdoLearningJourneyRepository($db)))->home($userId);
            $stageAchievements = $journey['new_stage_achievements'];
        } catch (Throwable $error) {
            error_log('E-learning stage reconciliation failed: ' . $error->getMessage());
        }
    }
    echo json_encode([
        'success' => true,
        'new_stage_achievements' => $stageAchievements,
        'status' => $canonicalProgress['status'] ?? $status,
        'gamification' => $gamification,
        'new_badges' => $newBadges,
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Internal Server Error', 'details' => $e->getMessage()]);
}
