<?php
declare(strict_types=1);
include_once $_SERVER['DOCUMENT_ROOT'] . '/api/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/csrf.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/elearning/CourseEnrollmentService.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/elearning/PdoCourseEnrollmentRepository.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: private, no-store');
header('Vary: Cookie');
try {
    $method = $_SERVER['REQUEST_METHOD'];
    if (!in_array($method, ['GET','POST'], true)) {
        header('Allow: GET, POST');
        throw new CourseEnrollmentException('Method Not Allowed', 405);
    }
    $session = SessionManager::validateSession();
    $userId = (int) ($session['user_id'] ?? 0);
    if ($userId < 1) throw new CourseEnrollmentException('Unauthorized', 401);
    if ($method === 'POST') {
        if (!csrf_validate('elearning-progress', false)) throw new CourseEnrollmentException('CSRF validation failed', 403);
        $raw = file_get_contents('php://input', false, null, 0, 4097);
        if ($raw === false || strlen($raw) > 4096) throw new CourseEnrollmentException('Invalid request', 400);
        try { $input = json_decode($raw, true, 16, JSON_THROW_ON_ERROR); }
        catch (JsonException $e) { throw new CourseEnrollmentException('Invalid JSON', 400); }
        if (!is_array($input) || !is_int($input['course_id'] ?? null) || !is_string($input['action'] ?? null)) {
            throw new CourseEnrollmentException('course_id and action are required', 400);
        }
        $courseId = $input['course_id'];
    } else {
        $courseId = null;
        if (array_key_exists('course_id', $_GET)) {
            $courseId = filter_var($_GET['course_id'], FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
            if ($courseId === false) throw new CourseEnrollmentException('Invalid course_id', 400);
        }
    }
    $service = new CourseEnrollmentService(new PdoCourseEnrollmentRepository(connect()));
    $result = $method === 'POST' ? $service->change($userId, $courseId, $input['action']) : $service->memberships($userId, $courseId);
    header('Cache-Control: private, no-store');
    header('Vary: Cookie');
    echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
} catch (Throwable $e) {
    $code = $e instanceof CourseEnrollmentException ? (int) $e->getCode() : 503;
    if ($code === 503) error_log('Course enrollment unavailable: ' . $e->getMessage());
    http_response_code($code);
    header('Cache-Control: private, no-store');
    header('Vary: Cookie');
    echo json_encode(['available'=>false, 'error'=>$code === 503 ? 'Course enrollment unavailable; setup required' : $e->getMessage(),
        'enrollment_available'=>false]);
}
