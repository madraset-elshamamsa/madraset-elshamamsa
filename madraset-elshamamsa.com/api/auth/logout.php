<?php
/**
 * API Logout Endpoint
 */

require_once __DIR__ . '/../../php/security_helpers/SessionManager.php';
require_once __DIR__ . '/../../php/security_helpers/csrf.php';

// Initialize session if needed
$session = SessionManager::validateSession();

if ($session) {
    // Revoke session in database and delete cookie
    SessionManager::revokeSession($session['session_id']);
} else {
    // If no valid session, ensure session cookie is deleted anyway
    SessionManager::deleteSessionCookie();
}

// Clear legacy cookies too
setcookie('UserID', '', time() - 3600, '/', 'madraset-elshamamsa.com');
setcookie('FirstName', '', time() - 3600, '/', 'madraset-elshamamsa.com');

// Redirect back to referrer or home
$referrer = $_SERVER['HTTP_REFERER'] ?? 'https://madraset-elshamamsa.com';
if (strpos($referrer, 'madraset-elshamamsa.com') !== false) {
    header("Location: " . $referrer);
} else {
    header("Location: https://madraset-elshamamsa.com");
}
exit();
?>
