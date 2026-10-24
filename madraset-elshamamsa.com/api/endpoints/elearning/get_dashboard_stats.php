<?php
/**
 * GET /api/endpoints/elearning/get_dashboard_stats.php
 *
 * Returns aggregated data for the LMS Dashboard, including:
 *   - User's first name for personalised greeting
 *   - Micro-progress summary (total completed lessons, courses in progress)
 *   - Smart "Continue Learning" block (most recently active unfinished lesson)
 *   - Per-school and per-course completion percentages
 *
 * Response JSON:
 * {
 *   "user_first_name": "Emad",
 *   "total_completed_lessons": 12,
 *   "courses_in_progress": 2,
 *   "resume_lesson": {
 *     "lesson_id": 16,
 *     "lesson_name": "...",
 *     "lesson_url": "...",
 *     "course_name": "...",
 *     "school_name": "...",
 *     "image_url": "..."
 *   } | null,
 *   "progress": {
 *     "schools": { "1": 45, "2": 10 },
 *     "courses": { "3": 100, "5": 20 }
 *   }
 * }
 */

include_once $_SERVER['DOCUMENT_ROOT'] . '/api/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/elearning/GamificationService.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/elearning/PdoGamificationRepository.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/elearning/PdoQuizRepository.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/elearning/QuizHistoryService.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/elearning/LearningJourneyService.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/elearning/PdoLearningJourneyRepository.php';

header('Content-Type: application/json');
header('Cache-Control: private, no-store');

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

$userId = (int) $session['user_id'];

try {
    $db = connect();

    // --- 1. Get user's first name ---
    $userStmt = $db->prepare('SELECT FirstName FROM BasicInfo WHERE UserID = :uid');
    $userStmt->execute([':uid' => $userId]);
    $userRow = $userStmt->fetch(PDO::FETCH_ASSOC);
    $firstName = $userRow ? $userRow['FirstName'] : '';

    // --- 2. Micro-progress summary ---
    $summaryStmt = $db->prepare(
        "SELECT
            SUM(status = 'completed')   AS total_completed,
            COUNT(DISTINCT
                CASE WHEN status != 'completed'
                THEN (SELECT course_id FROM el_lessons WHERE id = p.lesson_id)
                END
            ) AS courses_in_progress
         FROM el_user_progress p
         WHERE user_id = :uid"
    );
    $summaryStmt->execute([':uid' => $userId]);
    $summary = $summaryStmt->fetch(PDO::FETCH_ASSOC);
    $totalCompleted    = (int) ($summary['total_completed'] ?? 0);
    $coursesInProgress = (int) ($summary['courses_in_progress'] ?? 0);

    // --- 3. Smart "Continue Learning": most recent unfinished lesson ---
    $resumeStmt = $db->prepare(
        "SELECT
            l.id         AS lesson_id,
            l.name       AS lesson_name,
            l.url        AS lesson_url,
            l.image_url,
            c.name       AS course_name,
            s.name       AS school_name
         FROM el_user_progress p
         JOIN el_lessons l ON l.id = p.lesson_id
         LEFT JOIN el_courses c ON c.id = l.course_id
         LEFT JOIN el_schools s ON s.id = c.school_id
         WHERE p.user_id = :uid AND p.status != 'completed'
         ORDER BY p.updated_at DESC
         LIMIT 1"
    );
    $resumeStmt->execute([':uid' => $userId]);
    $resumeLesson = $resumeStmt->fetch(PDO::FETCH_ASSOC) ?: null;

    if ($resumeLesson) {
        $resumeLesson['lesson_url'] = '/elearning/Lessons/reader.php?id=' . (int) $resumeLesson['lesson_id'];
    }

    // --- 4. Per-school completion percentages ---
    // For each school: (completed lessons / total published lessons) * 100
    $schoolProgressStmt = $db->prepare(
        "SELECT
            s.id                                            AS school_id,
            COUNT(l.id)                                     AS total,
            SUM(p.status = 'completed' AND p.user_id = :uid) AS done
         FROM el_schools s
         JOIN el_courses c ON c.school_id = s.id
         JOIN el_lessons l ON l.course_id = c.id AND l.to_publish = 1
         LEFT JOIN el_user_progress p ON p.lesson_id = l.id AND p.user_id = :uid
         GROUP BY s.id"
    );
    $schoolProgressStmt->execute([':uid' => $userId]);
    $schoolRows = $schoolProgressStmt->fetchAll(PDO::FETCH_ASSOC);

    $schoolProgress = [];
    foreach ($schoolRows as $row) {
        $pct = $row['total'] > 0
            ? round(($row['done'] / $row['total']) * 100)
            : 0;
        $schoolProgress[(string) $row['school_id']] = $pct;
    }

    // --- 5. Per-course completion percentages ---
    $courseProgressStmt = $db->prepare(
        "SELECT
            c.id                                             AS course_id,
            COUNT(l.id)                                      AS total,
            SUM(p.status = 'completed' AND p.user_id = :uid) AS done
         FROM el_courses c
         JOIN el_lessons l ON l.course_id = c.id AND l.to_publish = 1
         LEFT JOIN el_user_progress p ON p.lesson_id = l.id AND p.user_id = :uid
         GROUP BY c.id"
    );
    $courseProgressStmt->execute([':uid' => $userId]);
    $courseRows = $courseProgressStmt->fetchAll(PDO::FETCH_ASSOC);

    $courseProgress = [];
    foreach ($courseRows as $row) {
        $pct = $row['total'] > 0
            ? round(($row['done'] / $row['total']) * 100)
            : 0;
        $courseProgress[(string) $row['course_id']] = $pct;
    }

    $gamification = null;
    try {
        $service = new GamificationService(new PdoGamificationRepository($db));
        $gamificationResult = $service->getSummary($userId);
        $gamification = $gamificationResult['gamification'];
    } catch (Throwable $error) {
        error_log('E-learning dashboard gamification reconciliation failed: ' . $error->getMessage());
    }

    $quizSummary = null;
    try {
        $quizSummary = (new QuizHistoryService(new PdoQuizRepository($db)))->summary($userId);
    } catch (Throwable $error) {
        error_log('E-learning dashboard quiz summary unavailable: ' . $error->getMessage());
    }

    // --- Build and return response ---
    $journey = null;
    try {
        $journey = (new LearningJourneyService(new PdoLearningJourneyRepository($db)))->home($userId);
    } catch (Throwable $error) {
        error_log('E-learning journey summary unavailable: ' . $error->getMessage());
    }
    echo json_encode([
        'journey'                  => $journey,
        'user_first_name'          => $firstName,
        'total_completed_lessons'  => $totalCompleted,
        'courses_in_progress'      => $coursesInProgress,
        'resume_lesson'            => $resumeLesson,
        'progress'                 => [
            'schools' => $schoolProgress,
            'courses' => $courseProgress,
        ],
        'gamification'             => $gamification,
        'quiz_summary'             => $quizSummary,
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Internal Server Error', 'details' => $e->getMessage()]);
}
