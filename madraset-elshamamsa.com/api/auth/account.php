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

    // Serialize journey writes against deletion of their owning account.
    $db->selectOne("SELECT UserID FROM BasicInfo WHERE UserID = ? FOR UPDATE", [$userId]);

    // Manually delete sessions just in case FK is not set yet
    $db->delete("DELETE FROM sessions WHERE user_id = ?", [$userId]);

    // Optional until the separately reviewed social/journey migrations are applied.
    // Table names are a fixed application allowlist, never request input.
    foreach (['el_lesson_likes', 'el_journey_preferences', 'el_stage_achievements', 'el_learner_profiles'] as $journeyTable) {
        try {
            $journeyDelete = $db->getConnection()->prepare("DELETE FROM " . $journeyTable . " WHERE user_id = ?");
            $journeyDelete->execute([$userId]);
        } catch (PDOException $error) {
            if ($error->getCode() !== '42S02') throw $error;
        }
    }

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
