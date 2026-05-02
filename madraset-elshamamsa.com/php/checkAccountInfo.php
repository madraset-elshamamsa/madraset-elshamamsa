<?php
    // Load security helpers
    require_once __DIR__ . '/security_helpers/db.php';
    require_once __DIR__ . '/security_helpers/security.php';
    require_once __DIR__ . '/security_helpers/csrf.php';

    // Set JSON response header
    header('Content-Type: application/json');

    // CSRF Protection - Validate but DO NOT consume token since register.php needs it next
    if (!CSRF::validate('signup', false)) {
        http_response_code(403);
        echo json_encode(['message' => 'CSRF validation failed', 'code' => 403]);
        exit;
    }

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
    $mail = isset($data['mail']) ? Security::sanitizeEmail($data['mail']) : '';
    
    // 1 - Validation of name
    $db = db();
    
    // Validate name is not empty
    if (empty($fname) || empty($lname)) {
        echo json_encode(['message' => 'من فضلك اتأكد من الاسم', 'code' => 0]);
        exit();
    }

    $existingName = $db->selectOne(
        "SELECT UserID FROM BasicInfo WHERE FirstName = ? AND LastName = ?",
        [$fname, $lname]
    );

    if ($existingName) {
        echo json_encode(['message' => 'الاسم متسجل عندنا. لو انت عندك حساب قبل كده مش محتاج تعمل حساب جديد ... لو ماعملتش حساب يا ريت تدخل الاسم التالت أو الرابع :)', 'code' => 2]);
        exit();
    }

    // 2 - Validation of mail
    if (!$mail || !Security::isValidEmail($mail)) {
        echo json_encode(['message' => 'من فضلك اتأكد من صحة ال email', 'code' => 0]);
        exit();
    }

    $existingEmail = $db->selectOne(
        "SELECT UserID FROM BasicInfo WHERE Mail = ?",
        [$mail]
    );

    if ($existingEmail) {
        echo json_encode(['message' => 'ال email متسجل عندنا. لو انت عندك حساب قبل كده مش محتاج تعمل حساب جديد :)', 'code' => 2]);
        exit();
    }
    
    echo json_encode(['message' => 'البيانات سليمة', 'code' => 1]);
    exit();
?>