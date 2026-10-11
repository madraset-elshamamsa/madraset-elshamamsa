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

switch ($elearning_endpoint) {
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
