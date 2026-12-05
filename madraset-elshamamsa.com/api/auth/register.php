<?php
/**
 * API Registration Endpoint
 */

require_once __DIR__ . '/../../php/security_helpers/db.php';
require_once __DIR__ . '/../../php/security_helpers/security.php';
require_once __DIR__ . '/../../php/security_helpers/SessionManager.php';
require_once __DIR__ . '/../../php/security_helpers/csrf.php';
require_once __DIR__ . '/../../php/security_helpers/age_check.php';

header('Content-Type: application/json');

// CSRF Protection
CSRF::protectRoute('signup');

// Input capturing - support both JSON and FormData
$data = [];
$contentType = $_SERVER['CONTENT_TYPE'] ?? '';

if (strpos($contentType, 'application/json') !== false) {
    $data = json_decode(file_get_contents('php://input'), true) ?: [];
}

// Merge with POST data
$data = array_merge($data, $_POST);

// Input Sanitization
$fname = isset($data['fname']) ? Security::sanitizeString($data['fname']) : '';
$lname = isset($data['lname']) ? Security::sanitizeString($data['lname']) : '';
$mail = isset($data['mail']) ? Security::sanitizeEmail($data['mail']) : '';
$password = $data['password'] ?? '';
$birthday = isset($data['birthday']) ? trim($data['birthday']) : '';
$place = isset($data['place']) ? Security::sanitizeString($data['place']) : '';

// Validation
if (strlen($fname) < 2 || strlen($lname) < 2) {
    echo json_encode(['message' => 'من فضلك اتأكد من الاسم', 'code' => 0]);
    exit();
}

if (!$mail || !Security::isValidEmail($mail)) {
    echo json_encode(['message' => 'من فضلك اتأكد من ال email', 'code' => 0]);
    exit();
}

if (strlen($password) < 2) {
    echo json_encode(['message' => 'ال password لازم تكون على الأقل حرفين', 'code' => 0]);
    exit();
}

// Under-13: the parent must tick the box on the form
require_parent_consent($birthday, $data);

// Default date handling
if (empty($birthday) || !preg_match('/\d{4}-\d{2}-\d{2}/', $birthday)) {
    $birthday = '0000-00-00';
}

$db = db();

// Check if email already exists
try {
    $existingUser = $db->selectOne("SELECT UserID FROM BasicInfo WHERE Mail = ?", [$mail]);
    if ($existingUser) {
        echo json_encode(['message' => 'البريد الإلكتروني متسجل عندنا، تقدر تعمل login', 'code' => 0]);
        exit();
    }

    // Hash the password
    $passwordHash = Security::hashPassword($password);

    // Insert new user
    $newUserId = $db->insert(
        "INSERT INTO BasicInfo (FirstName, LastName, Mail, password_hash, password_algo, BirthDate, Place) VALUES (?, ?, ?, ?, ?, ?, ?)",
        [$fname, $lname, $mail, $passwordHash, 'bcrypt', $birthday, $place]
    );

    if ($newUserId) {
        // Create new secure session
        SessionManager::createSession($newUserId);

        echo json_encode(['message' => 'تمام، تم عمل الحساب', 'code' => 1]);
    } else {
        throw new Exception("Insert returned no ID");
    }
} catch (Exception $e) {
    error_log("Registration error: " . $e->getMessage());
    echo json_encode(['message' => 'معلش حصلت مشكلة في عمل الحساب، حاول في وقت تاني', 'code' => 0]);
}
?>
