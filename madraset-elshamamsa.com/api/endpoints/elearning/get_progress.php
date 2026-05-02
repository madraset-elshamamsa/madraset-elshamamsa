<?php
/**
 * GET /api/endpoints/elearning/get_progress.php
 *
 * Returns the logged-in user's progress for a given course or school.
 * Used by the Lesson Reader sidebar and Course Listing pages.
 *
 * Query params:
 *   course_id  (int, optional)
 *   school_id  (int, optional)
 *
 * Response JSON:
 * {
 *   "course_progress_percentage": 30,
 *   "completed_lessons": [12, 14, 15],
 *   "in_progress_lessons": [16],
 *   "total_lessons": 10
 * }
 */

include_once $_SERVER['DOCUMENT_ROOT'] . '/api/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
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

$userId   = (int) $session['user_id'];
$courseId = isset($_GET['course_id']) ? (int) $_GET['course_id'] : null;
$schoolId = isset($_GET['school_id']) ? (int) $_GET['school_id'] : null;

if (!$courseId && !$schoolId) {
    http_response_code(400);
    echo json_encode(['error' => 'Provide course_id or school_id']);
    exit;
}

try {
    $db = connect();

    // --- Resolve the set of lesson IDs to scope ---
    if ($courseId) {
        $lessonStmt = $db->prepare(
            'SELECT id FROM el_lessons WHERE course_id = :cid AND to_publish = 1'
        );
        $lessonStmt->execute([':cid' => $courseId]);
    } else {
        // All published lessons under all courses in the school
        $lessonStmt = $db->prepare(
            'SELECT l.id
             FROM el_lessons l
             JOIN el_courses c ON l.course_id = c.id
             WHERE c.school_id = :sid AND l.to_publish = 1'
        );
        $lessonStmt->execute([':sid' => $schoolId]);
    }

    $allLessonIds = $lessonStmt->fetchAll(PDO::FETCH_COLUMN);
    $totalLessons = count($allLessonIds);

    if ($totalLessons === 0) {
        echo json_encode([
            'course_progress_percentage' => 0,
            'completed_lessons'          => [],
            'in_progress_lessons'        => [],
            'total_lessons'              => 0,
        ]);
        exit;
    }

    // --- Fetch user progress for those lessons ---
    $placeholders = implode(',', array_fill(0, $totalLessons, '?'));
    $progressStmt = $db->prepare(
        "SELECT lesson_id, status
         FROM el_user_progress
         WHERE user_id = ? AND lesson_id IN ($placeholders)"
    );
    $progressStmt->execute(array_merge([$userId], $allLessonIds));
    $progressRows = $progressStmt->fetchAll(PDO::FETCH_ASSOC);

    $completedLessons   = [];
    $inProgressLessons  = [];

    foreach ($progressRows as $row) {
        if ($row['status'] === 'completed') {
            $completedLessons[] = (int) $row['lesson_id'];
        } else {
            $inProgressLessons[] = (int) $row['lesson_id'];
        }
    }

    $progressPct = $totalLessons > 0
        ? round((count($completedLessons) / $totalLessons) * 100)
        : 0;

    echo json_encode([
        'course_progress_percentage' => $progressPct,
        'completed_lessons'          => $completedLessons,
        'in_progress_lessons'        => $inProgressLessons,
        'total_lessons'              => $totalLessons,
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Internal Server Error', 'details' => $e->getMessage()]);
}
