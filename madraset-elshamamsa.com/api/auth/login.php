<?php
/**
 * API Login Endpoint
 * Replaces php/loginCheck.php and implements session management
 */

require_once __DIR__ . '/../../php/security_helpers/db.php';
require_once __DIR__ . '/../../php/security_helpers/security.php';
require_once __DIR__ . '/../../php/security_helpers/SessionManager.php';
require_once __DIR__ . '/../../php/security_helpers/csrf.php';

// Set JSON response header
header('Content-Type: application/json');

// Keep the form token usable after a mistyped password.
CSRF::protectRoute('login', false);

// Input capturing - support both JSON and FormData
$data = [];
$contentType = $_SERVER['CONTENT_TYPE'] ?? '';

if (strpos($contentType, 'application/json') !== false) {
    $data = json_decode(file_get_contents('php://input'), true) ?: [];
}

// Merge with POST data (for FormData or regular form submissions)
$data = array_merge($data, $_POST);

$inputEmail = isset($data['email']) ? trim($data['email']) : (isset($data['mail']) ? trim($data['mail']) : '');
$inputPassword = $data['password'] ?? '';

// Validate inputs
if (empty($inputEmail) || empty($inputPassword)) {
    failLogin("من فضلك ادخل ال email أو ال ID و ال password");
}

/**
 * Find user by email
 */
function findUserByEmail($identifier) {
    try {
        $db = db();
        return $db->selectOne(
            'SELECT UserID, FirstName, Password, password_hash, password_algo FROM BasicInfo WHERE Mail = ?',
            [$identifier]
        );
    } catch (Exception $e) {
        error_log('Database error in findUserByEmail: ' . $e->getMessage());
        return false;
    }
}

/**
 * Log user in - create session and return success
 */
function loginUser($user, $replacementHash = null) {
    $userId = $user['UserID'];
    try {
        $sessionId = SessionManager::withPasswordLock($userId, function ($db) use ($user, $userId, $replacementHash) {
            // A reset can finish while this request is checking the submitted password.
            $current = $db->selectOne(
                'SELECT Password, password_hash, password_algo FROM BasicInfo WHERE UserID = ?',
                [$userId]
            );
            if (!$current || $current['Password'] !== $user['Password'] ||
                $current['password_hash'] !== $user['password_hash'] ||
                $current['password_algo'] !== $user['password_algo']) {
                return false;
            }

            if ($replacementHash !== null) {
                $db->update(
                    "UPDATE BasicInfo SET password_hash = ?, password_algo = 'bcrypt', Password = NULL WHERE UserID = ?",
                    [$replacementHash, $userId]
                );
            }

            return SessionManager::createSession($userId);
        });
    } catch (Exception $e) {
        error_log('Login session error: ' . $e->getMessage());
        $sessionId = false;
    }
    
    if (!$sessionId) {
        failLogin("حدث خطأ أثناء إنشاء الجلسة. من فضلك حاول مرة أخرى");
    }
    
    CSRF::deleteToken('login');

    // Session is now created and session_id cookie is set by SessionManager
    // Legacy UserID cookie is no longer used for security
    
    echo json_encode([
        'message' => 'البيانات سليمة',
        'code' => 1
    ]);
    exit();
}

/**
 * Fail login with message
 */
function failLogin($message = null) {
    if ($message === null) {
        $message = "ال email أو ال ID اللي انت دخلته مش موجود عندنا. اتأكد إنك عملت به حساب على ال site. لو ماعندكش حساب اعمل حساب";
    }
    
    echo json_encode([
        'message' => $message,
        'code' => 0
    ]);
    exit();
}

/**
 * Main login logic
 */
$user = findUserByEmail($inputEmail);

if (!$user) {
    failLogin();
}

/**
 * LEGACY USER - has plaintext password in 'Password' column
 */
if (!empty($user['Password']) && (empty($user['password_algo']) || $user['password_algo'] === 'legacy')) {
    if (Security::timingSafeEquals(
        strtoupper(trim($user['Password'])),
        strtoupper(trim($inputPassword))
    )) {
        // Upgrade to modern hash
        loginUser($user, Security::hashPassword($inputPassword));
    } else {
        // Legacy behavior: provide hint to avoid friction for old users
        $password = trim($user['Password']);
        $message = "ال password اللي دخلتها مش صح. اتأكد إنك مختار اللغة مظبوط";
        if (strlen($password) >= 3) {
            $message .= "... ال password بتاعتك بتبدأ ب " . $password[0] . $password[1] . $password[2];
        }
        $message .= " و طولها " . strlen($password) . " حروف ";
        failLogin($message);
    }
}

/**
 * MODERN USER - has bcrypt hash
 */
else if (!empty($user['password_hash'])) {
    if (Security::verifyPassword($inputPassword, $user['password_hash'])) {
        $replacementHash = Security::needsRehash($user['password_hash']) ? Security::hashPassword($inputPassword) : null;
        loginUser($user, $replacementHash);
    } else {
        failLogin("ال password اللي دخلتها مش صح");
    }
}

else {
    failLogin("معلش حصلت مشكلة، جرّب في وقت تاني و لو المشكلة استمرت ابعت لنا");
}
?>
