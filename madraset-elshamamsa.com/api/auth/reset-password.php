<?php
/**
 * Reset Password Endpoint
 * Handles secure password reset using token
 */

// Load helpers
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/security.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';

header('Content-Type: application/json');
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/csrf.php';

// CSRF Protection
CSRF::protectRoute('reset_password', false);

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['message' => 'Method not allowed', 'code' => 0]);
    exit();
}

// Get input
$data = json_decode(file_get_contents('php://input'), true);
if (empty($data)) {
    $data = $_POST;
}

$token = is_string($data['token'] ?? null) ? trim($data['token']) : '';
$newPassword = isset($data['password']) ? $data['password'] : '';

// Validate inputs
if ($token === '' || !is_string($newPassword) || $newPassword === '') {
    echo json_encode(['message' => 'من فضلك دخّل كل البيانات المطلوبة', 'code' => 0]);
    exit();
}

if (strlen($newPassword) < 2) {
    echo json_encode(['message' => 'ال password لازم تكون على الأقل حرفين', 'code' => 0]);
    exit();
}

try {
    $db = db();

    $tokenHash = hash('sha256', $token);
    $user = $db->selectOne(
        "SELECT UserID FROM BasicInfo WHERE password_reset_token = ?",
        [$tokenHash]
    );
    $updated = false;
    if ($user) {
        $userId = $user['UserID'];
        $updated = SessionManager::withPasswordLock($userId, function ($db) use ($userId, $tokenHash, $newPassword) {
            $current = $db->selectOne(
                "SELECT password_reset_expires_at FROM BasicInfo WHERE UserID = ? AND password_reset_token = ?",
                [$userId, $tokenHash]
            );
            if (empty($current['password_reset_expires_at']) || strtotime($current['password_reset_expires_at']) < time()) {
                return false;
            }

            $passwordHash = Security::hashPassword($newPassword);
            // Revoke first so a failure leaves the password and link usable on MyISAM.
            $db->update("UPDATE sessions SET revoked = 1 WHERE user_id = ? AND revoked = 0", [$userId]);
            return $db->update(
                "UPDATE BasicInfo SET password_hash = ?, password_algo = 'bcrypt', Password = NULL,
                 password_reset_token = NULL, password_reset_expires_at = NULL
                 WHERE UserID = ? AND password_reset_token = ?",
                [$passwordHash, $userId, $tokenHash]
            ) === 1;
        });
    }

    if (!$updated) {
        echo json_encode(['message' => 'الرابط مش صحيح أو انتهت صلاحيته. اطلب رابط جديد من صفحة نسيت كلمة المرور.', 'code' => 0]);
        exit();
    }

    CSRF::deleteToken('reset_password');
    echo json_encode(['message' => 'تمام! اتغيرت ال password بنجاح 🎉', 'code' => 1]);

} catch (Throwable $e) {
    error_log("Reset password error: " . $e->getMessage());
    
    // Return user-friendly error
    echo json_encode([
        'message' => 'معلش حصلت مشكلة في تغيير ال password، حاول تاني أو اتصل بينا', 
        'code' => 0
    ]);
}
?>
