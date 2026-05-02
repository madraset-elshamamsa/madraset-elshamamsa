<?php
/**
 * Reset Password Endpoint
 * Handles secure password reset using token
 */

// Load helpers
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/security.php';

header('Content-Type: application/json');
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/csrf.php';

// CSRF Protection
CSRF::protectRoute('reset_password');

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

$token = isset($data['token']) ? trim($data['token']) : '';
$newPassword = isset($data['password']) ? $data['password'] : '';

// Validate inputs
if (empty($token) || empty($newPassword)) {
    echo json_encode(['message' => 'من فضلك دخّل كل البيانات المطلوبة', 'code' => 0]);
    exit();
}

if (strlen($newPassword) < 2) {
    echo json_encode(['message' => 'ال password لازم تكون على الأقل حرفين', 'code' => 0]);
    exit();
}

try {
    $db = db();

    // Verify token directly on BasicInfo
    $tokenHash = hash('sha256', $token);
    $user = $db->selectOne(
        "SELECT UserID, Mail, password_reset_expires_at FROM BasicInfo WHERE password_reset_token = ?",
        [$tokenHash]
    );

    if (!$user) {
        error_log("Password reset failed: Invalid token");
        echo json_encode(['message' => 'الرابط مش صحيح أو انتهت صلاحيته 😕', 'code' => 0]);
        exit();
    }

    // Check expiration
    if (!$user['password_reset_expires_at'] || strtotime($user['password_reset_expires_at']) < time()) {
        error_log("Password reset failed: Token expired for user " . $user['UserID']);
        
        // Cleanup expired token
        try {
            $db->update(
                "UPDATE BasicInfo SET password_reset_token = NULL, password_reset_expires_at = NULL WHERE UserID = ?", 
                [$user['UserID']]
            );
        } catch (Exception $cleanupError) {
            error_log("Failed to cleanup expired token: " . $cleanupError->getMessage());
        }
        
        echo json_encode(['message' => 'انتهت صلاحية الرابط، حاول تطلب رابط جديد من هنا', 'code' => 0]);
        exit();
    }

    // Hash new password
    $passwordHash = Security::hashPassword($newPassword);

    // Update User:
    // 1. Set new password hash
    // 2. Clear old plaintext Password (for legacy users)
    // 3. Set password_algo to bcrypt
    // 4. Update 'password_changed_at' to invalidate sessions
    // 5. Clear reset token
    $updateResult = $db->update(
        "UPDATE BasicInfo SET password_hash = ?, password_algo = 'bcrypt', Password = NULL, password_reset_token = NULL, password_reset_expires_at = NULL WHERE UserID = ?",
        [$passwordHash, $user['UserID']]
    );

    if ($updateResult === false || $updateResult === 0) {
        error_log("Password reset failed: Update returned no rows for user " . $user['UserID']);
        throw new Exception("Failed to update password in database");
    }

    // Log successful password reset
    error_log("Password reset successful for user: " . $user['UserID'] . " (" . $user['Mail'] . ")");

    echo json_encode([
        'message' => 'تمام! اتغيرت ال password بنجاح 🎉', 
        'code' => 1
    ]);

} catch (Exception $e) {
    // Log detailed error for debugging
    error_log("Reset password error: " . $e->getMessage());
    error_log("Stack trace: " . $e->getTraceAsString());
    
    // Return user-friendly error
    echo json_encode([
        'message' => 'معلش حصلت مشكلة في تغيير ال password، حاول تاني أو اتصل بينا', 
        'code' => 0
    ]);
}
?>
