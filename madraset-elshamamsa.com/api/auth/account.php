<?php
/**
 * API Account Management Endpoint
 * Handles account deletion
 */

require_once __DIR__ . '/../../php/security_helpers/db.php';
require_once __DIR__ . '/../../php/security_helpers/security.php';
require_once __DIR__ . '/../../php/security_helpers/SessionManager.php';
require_once __DIR__ . '/../../php/security_helpers/csrf.php';

// Set JSON response header
header('Content-Type: application/json');

// 1. Validate session
$session = SessionManager::validateSession();
if (!$session) {
    http_response_code(401);
    echo json_encode(['message' => 'غير مصرح لك بالقيام بهذا الإجراء', 'code' => 0]);
    exit();
}

$userId = $session['user_id'];

// 2. Capture and validate password confirmation
$data = [];
$contentType = $_SERVER['CONTENT_TYPE'] ?? '';
if (strpos($contentType, 'application/json') !== false) {
    $data = json_decode(file_get_contents('php://input'), true) ?: [];
}
$data = array_merge($data, $_POST);

$password = $data['password'] ?? $data['password_delete'] ?? '';

if (empty($password)) {
    echo json_encode(['message' => 'من فضلك دخّل ال password للتأكيد', 'code' => 0]);
    exit();
}

try {
    $db = db();

    // 3. Verify password
    $user = $db->selectOne("SELECT password_hash FROM BasicInfo WHERE UserID = ?", [$userId]);

    if (!$user || !Security::verifyPassword($password, $user['password_hash'])) {
        echo json_encode(['message' => 'ال password غير صحيحة', 'code' => 0]);
        exit();
    }

    // 4. Perform deletion
    // The sessions table has ON DELETE CASCADE on user_id, so they will be deleted automatically.
    // If not, we do it manually.
    $db->beginTransaction();

    // Manually delete sessions just in case FK is not set yet
    $db->delete("DELETE FROM sessions WHERE user_id = ?", [$userId]);

    // Lesson likes use the validated account ID without a legacy-table foreign key.
    $db->delete("DELETE FROM el_lesson_likes WHERE user_id = ?", [$userId]);

    // Delete user (this will trigger cascades in other tables if set)
    $db->delete("DELETE FROM BasicInfo WHERE UserID = ?", [$userId]);

    $db->commit();

    // 5. Logout
    SessionManager::deleteSessionCookie();
    // Clear legacy cookies
    setcookie('UserID', '', time() - 3600, '/', 'madraset-elshamamsa.com');
    setcookie('FirstName', '', time() - 3600, '/', 'madraset-elshamamsa.com');

    echo json_encode(['message' => 'تم حذف الحساب بنجاح. نهارك سعيد', 'code' => 1]);

} catch (Exception $e) {
    if (isset($db))
        $db->rollback();
    error_log("Account deletion error for user $userId: " . $e->getMessage());
    echo json_encode(['message' => 'حدث خطأ أثناء حذف الحساب. من فضلك حاول مرة أخرى لاحقاً', 'code' => 0]);
}
?>