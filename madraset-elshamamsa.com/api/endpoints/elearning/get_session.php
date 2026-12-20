<?php
/**
 * GET /api/index.php/elearning/session
 *
 * Returns the authenticated LMS session state and a CSRF token for LMS writes.
 * Called once per LMS page load by elearning-api.js before any progress writes.
 *
 * Response (authenticated):
 *   { "authenticated": true, "user_id": 42, "csrf_token": "..." }
 *
 * Response (unauthenticated):
 *   HTTP 401  { "authenticated": false }
 */

include_once $_SERVER['DOCUMENT_ROOT'] . '/api/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/csrf.php';

header('Content-Type: application/json');
header('Cache-Control: private, no-store');
header('Vary: Cookie');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed']);
    exit;
}

$session = SessionManager::validateSession();
if (!$session || !isset($session['user_id'])) {
    http_response_code(401);
    echo json_encode(['authenticated' => false]);
    exit;
}

// One token per login session, shared by every open tab. A new token on every call replaced the
// token that lessons already open in other tabs were using, so their next save failed with 403.
CSRF::init();
$token = CSRF::getToken('elearning-progress') ?: CSRF::generateToken('elearning-progress');
// Count the one-hour lifetime from the latest page load, so an older tab's token stays valid too.
if (isset($_SESSION['csrf_token']['elearning-progress'])) {
    $_SESSION['csrf_token']['elearning-progress']['time'] = time();
}
// Session initialization can replace cache headers; keep identity responses private.
header('Cache-Control: private, no-store');
header('Vary: Cookie');

echo json_encode([
    'authenticated' => true,
    'user_id'       => (int) $session['user_id'],
    'csrf_token'    => $token,
]);
