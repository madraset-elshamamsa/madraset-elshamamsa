<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/csrf.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/elearning/LessonSocialService.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/elearning/PdoLessonSocialRepository.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: private, no-store');
header('Vary: Cookie');
// Keep the explicit private policy when CSRF starts a native PHP session.
if (session_status() === PHP_SESSION_NONE) session_cache_limiter('');

try {
    $method = $_SERVER['REQUEST_METHOD'];
    if (!in_array($method, ['GET', 'POST'], true)) {
        header('Allow: GET, POST');
        throw new LessonSocialException('Method Not Allowed', 405);
    }
    $input = $_GET;
    if ($method === 'POST') {
        if (stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== 0) throw new LessonSocialException('JSON required', 400);
        $raw = file_get_contents('php://input', false, null, 0, 4097);
        if ($raw === false || strlen($raw) > 4096) throw new LessonSocialException('Invalid request', 400);
        $input = json_decode($raw, true);
        if (!is_array($input)) throw new LessonSocialException('Invalid JSON', 400);
    }
    $lessonId = filter_var($input['lesson_id'] ?? null, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
    if ($lessonId === false || $lessonId === null) throw new LessonSocialException('Invalid lesson_id', 400);
    $session = SessionManager::validateSession();
    $userId = $session && isset($session['user_id']) ? (int) $session['user_id'] : null;
    if ($method === 'POST') {
        $action = $input['action'] ?? null;
        if (!in_array($action, ['like', 'share'], true)) throw new LessonSocialException('Invalid action', 400);
        if ($action === 'like' && (!$userId || $userId < 1 || empty($session['session_id']))) throw new LessonSocialException('Unauthorized', 401);
        if ($action === 'like' && !is_bool($input['liked'] ?? null)) throw new LessonSocialException('liked must be boolean', 400);
        if ($action === 'share' && !in_array($input['channel'] ?? null, LessonSocialService::CHANNELS, true)) throw new LessonSocialException('Invalid share channel', 400);
        $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (!is_string($token) || $token === '' || !CSRF::validateToken($token, 'elearning-social', false)) {
            throw new LessonSocialException('CSRF validation failed', 403);
        }
    }
    $service = new LessonSocialService(new PdoLessonSocialRepository(db()->getConnection()));
    if ($method === 'GET') {
        $stats = $service->stats($lessonId, $userId);
        CSRF::init();
        $token = CSRF::getToken('elearning-social');
        if (!$token || !CSRF::validateToken($token, 'elearning-social', false)) $token = CSRF::generateToken('elearning-social');
        $result = ['stats'=>$stats, 'authenticated'=>$userId !== null, 'csrf_token'=>$token];
    } elseif ($action === 'like') {
        $result = ['stats'=>$service->setLiked($lessonId, $userId, $input['liked'], $session['session_id'])];
    } else {
        // Soft duplicate prevention, matching article shares: per browser,
        // lesson and channel for 24 hours. These are activations, not deliveries.
        $cookie = 'el_share_' . $lessonId . '_' . $input['channel'];
        $limited = isset($_COOKIE[$cookie]);
        $stats = $limited ? $service->stats($lessonId, $userId) : $service->share($lessonId, $input['channel'], $userId);
        if (!$limited) {
            setcookie($cookie, '1', [
                'expires'=>time() + 86400, 'path'=>'/', 'httponly'=>true, 'samesite'=>'Lax',
                'secure'=>(!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https',
            ]);
        }
        $result = ['stats'=>$stats, 'rate_limited'=>$limited];
    }
    echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
} catch (LessonSocialException $error) {
    http_response_code($error->getCode());
    echo json_encode(['error'=>$error->getMessage()]);
} catch (Throwable $error) {
    error_log('Lesson social action failed: ' . $error->getMessage());
    http_response_code(503);
    echo json_encode(['error'=>'Lesson social actions temporarily unavailable']);
}
