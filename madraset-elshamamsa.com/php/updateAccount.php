<?php
// Load security helpers
require_once __DIR__ . '/security_helpers/db.php';
require_once __DIR__ . '/security_helpers/security.php';
require_once __DIR__ . '/security_helpers/age_check.php';

// Set JSON response header
header('Content-Type: application/json');
require_once __DIR__ . '/security_helpers/csrf.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';

// CSRF Protection
CSRF::protectRoute('update_account');

// Input capturing - support both JSON and FormData
$data = [];
$contentType = isset($_SERVER['CONTENT_TYPE']) ? $_SERVER['CONTENT_TYPE'] : '';

if (strpos($contentType, 'application/json') !== false) {
    $data = json_decode(file_get_contents('php://input'), true) ?: [];
}

// Merge with POST data (for FormData or regular form submissions)
$data = array_merge($data, $_POST);

// Input Sanitization
$fname = isset($data['fname']) ? Security::sanitizeString($data['fname']) : '';
$lname = isset($data['lname']) ? Security::sanitizeString($data['lname']) : '';

// Handle combined name input (from user-info-form.php)
if (isset($data['name'])) {
    $parts = explode(' ', trim($data['name']), 2);
    $fname = Security::sanitizeString($parts[0] ?? '');
    $lname = Security::sanitizeString($parts[1] ?? '');
}

$mail = isset($data['email']) ? Security::sanitizeEmail($data['email']) : '';
$password = isset($data['password']) ? $data['password'] : '';
$birthday = isset($data['birthday']) ? trim($data['birthday']) : '0000-00-00';
$place = isset($data['place']) ? Security::sanitizeString($data['place']) : '';

// Get user ID from session
$session = SessionManager::validateSession();
$id = $session ? $session['user_id'] : null;

if (!$id) {
    echo json_encode(['message' => 'غير مصرح لك بتعديل البيانات', 'code' => 0]);
    exit();
}

// Validate inputs
if (empty($fname) || empty($lname)) {
    echo json_encode(['message' => 'الاسم غير صحيح', 'code' => 0]);
    exit();
}

if (!$mail || !Security::isValidEmail($mail)) {
    echo json_encode(['message' => 'من فضلك اتأكد من صحة ال email', 'code' => 0]);
    exit();
}

// Under-13: the parent must tick the box on the form
require_parent_consent($birthday, $data);

// Check if date is empty and set to '0000-00-00' if it is
if (empty($birthday) || !preg_match('/\d{4}-\d{2}-\d{2}/', $birthday)) {
    $birthday = '0000-00-00';
}

$db = db();

// 1 - Validation of name (ensure unique name for different users)
$existingName = $db->selectOne("SELECT UserID FROM BasicInfo WHERE FirstName = ? AND LastName = ? AND UserID <> ?", [$fname, $lname, $id]);
if ($existingName) {
    echo json_encode(['message' => 'الاسم متسجل عندنا لحد تاني ...  يا ريت تدخل الاسم التالت أو الرابع :)', 'code' => 0]);
    exit();
}

// 2 - Validation of mail (ensure unique email)
$existingEmail = $db->selectOne("SELECT UserID FROM BasicInfo WHERE Mail = ? AND UserID <> ?", [$mail, $id]);
if ($existingEmail) {
    echo json_encode(['message' => 'ال email متسجل عندنا لحد تاني.  :)', 'code' => 0]);
    exit();
}

try {
    // Determine if we need to update the password
    if (!empty($password) && $password !== '********') {
        // Hash password for security
        $passwordHash = Security::hashPassword($password);
        
        // Update basic info and modernize password storage (including password update)
        $db->update(
            "UPDATE BasicInfo SET FirstName = ?, LastName = ?, Mail = ?, password_hash = ?, password_algo = 'bcrypt', Password = NULL, BirthDate = ?, Place = ? WHERE UserID = ?",
            [$fname, $lname, $mail, $passwordHash, $birthday, $place, $id]
        );
    } else {
        // Update basic info WITHOUT changing password
        $db->update(
            "UPDATE BasicInfo SET FirstName = ?, LastName = ?, Mail = ?, BirthDate = ?, Place = ? WHERE UserID = ?",
            [$fname, $lname, $mail, $birthday, $place, $id]
        );
    }
    
    echo json_encode(['message' => 'تمام، تم تحديث البيانات', 'code' => 1]);
} catch (Exception $e) {
    error_log("Account update error for UserID $id: " . $e->getMessage());
    echo json_encode(['message' => 'معلش حصلت مشكلة في تحديث البيانات، حاول في وقت تاني', 'code' => 0]);
}
exit();
?>


?>