<?php
/**
 * E-Learning API Sub-Router
 * Mounted at: /api/elearning/{sub-endpoint}
 *
 * Routes:
 *   GET  /api/elearning/progress   → get_progress.php
 *   POST /api/elearning/mark       → mark_progress.php
 *   GET  /api/elearning/dashboard  → get_dashboard_stats.php
 *   POST /api/elearning/gamification_goal → set_gamification_goal.php
 *
 * $elearning_endpoint is set by api/index.php before requiring this file.
 */

// A preview selector is never silently ignored by student or mutation routes.
if (array_key_exists('view_as_teacher',$_GET)) {
    require_once $_SERVER['DOCUMENT_ROOT'].'/php/elearning/StaffTeacherPreview.php';
    if ($_SERVER['REQUEST_METHOD']!=='GET' || !in_array($elearning_endpoint,StaffTeacherPreview::ROUTES,true)) {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: private, no-store');
        http_response_code(403);
        echo json_encode(['error'=>'Teacher preview is read-only on supported reports']);
        return;
    }
}

switch ($elearning_endpoint) {
    case 'enrollments':
        require __DIR__ . '/course_enrollments.php';
        break;
    case 'staff_enrollments':
        require __DIR__ . '/staff_enrollments.php';
        break;
    case 'lesson_social':
        require __DIR__ . '/lesson_social.php';
        break;
    case 'journey':
        require __DIR__ . '/learning_journey.php';
        break;
    case 'courses':
        require __DIR__ . '/get_courses.php';
        break;
    case 'lessons':
        require __DIR__ . '/get_lessons.php';
        break;
    case 'saved_lessons':
        require __DIR__ . '/get_saved_lessons.php';
        break;
    case 'course_report':
    case 'course_student':
    case 'course_questions':
        require __DIR__ . '/course_reports.php';
        break;
    case 'staff_context':
        require __DIR__ . '/get_staff_context.php';
        break;
    case 'staff_authorization':
        require __DIR__ . '/manage_staff.php';
        break;
    case 'class_years':
        require __DIR__ . '/manage_class_years.php';
        break;
    case 'class_roster':
        require __DIR__ . '/manage_roster.php';
        break;
    case 'class_report':
        require __DIR__ . '/get_class_report.php';
        break;
    case 'class_student':
        require __DIR__ . '/get_class_student.php';
        break;
    case 'class_questions':
        require __DIR__ . '/get_class_questions.php';
        break;
    case 'progress':
        require __DIR__ . '/get_progress.php';
        break;

    case 'mark':
    case 'mark_progress':
        require __DIR__ . '/mark_progress.php';
        break;

    case 'dashboard':
        require __DIR__ . '/get_dashboard_stats.php';
        break;

    case 'session':
        require __DIR__ . '/get_session.php';
        break;

    case 'quiz':
        require __DIR__ . '/get_quiz.php';
        break;

    case 'submit_quiz':
        require __DIR__ . '/submit_quiz.php';
        break;

    case 'quiz_history':
        require __DIR__ . '/get_quiz_history.php';
        break;

    case 'gamification_goal':
        require __DIR__ . '/set_gamification_goal.php';
        break;

    default:
        http_response_code(404);
        echo json_encode(['error' => 'Unknown elearning endpoint: ' . $elearning_endpoint]);
        break;
}
