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

// CSRF Protection (Skipping standard check for login but can use dedicated form name)
CSRF::protectRoute('login');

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
 * Update user password to modern hash
 */
function updateUserPassword($userId, $hash, $algo) {
    try {
        $db = db();
        $db->update(
            'UPDATE BasicInfo SET password_hash = ?, password_algo = ? WHERE UserID = ?',
            [$hash, $algo, $userId]
        );
    } catch (Exception $e) {
        error_log('Database error in updateUserPassword: ' . $e->getMessage());
    }
}

/**
 * Clear legacy plaintext password
 */
function clearLegacyPassword($userId) {
    try {
        $db = db();
        $db->update(
            'UPDATE BasicInfo SET Password = NULL WHERE UserID = ?',
            [$userId]
        );
    } catch (Exception $e) {
        error_log('Database error in clearLegacyPassword: ' . $e->getMessage());
    }
}

/**
 * Log user in - create session and return success
 */
function loginUser($user) {
    // Create new secure session
    $sessionId = SessionManager::createSession($user['UserID']);
    
    if (!$sessionId) {
        failLogin("حدث خطأ أثناء إنشاء الجلسة. من فضلك حاول مرة أخرى");
    }
    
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
        $hash = Security::hashPassword($inputPassword);
        updateUserPassword($user['UserID'], $hash, 'bcrypt');
        clearLegacyPassword($user['UserID']);

        loginUser($user);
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
        if (Security::needsRehash($user['password_hash'])) {
            $hash = Security::hashPassword($inputPassword);
            updateUserPassword($user['UserID'], $hash, 'bcrypt');
        }
        loginUser($user);
    } else {
        failLogin("ال password اللي دخلتها مش صح");
    }
}

else {
    failLogin("معلش حصلت مشكلة، جرّب في وقت تاني و لو المشكلة استمرت ابعت لنا");
}
?>
