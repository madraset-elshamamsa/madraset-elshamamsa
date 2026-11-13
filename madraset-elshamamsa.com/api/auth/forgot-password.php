<?php
/**
 * Forgot Password Endpoint
 * Handles requests to initiate password reset
 */

// Load helpers
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/security.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/resend/send-mail.php';

header('Content-Type: application/json');
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/csrf.php';

// CSRF Protection
CSRF::protectRoute('forgot_password', false);

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['message' => 'Method not allowed', 'code' => 0]);
    exit();
}

// Get input
$data = json_decode(file_get_contents('php://input'), true);
// Fallback to POST if JSON is empty (for form submissions)
if (empty($data)) {
    $data = $_POST;
}

$email = isset($data['email']) ? Security::sanitizeEmail($data['email']) : '';

if (!$email) {
    echo json_encode(['message' => 'الemail غير صحيح', 'code' => 0]);
    exit();
}

// Generic response message (standard enumeration protection)
$genericResponse = [
    'message' => 'لو كان الemail متسجل عندنا، هنبعت عليه رابط لتغيير الpassword.',
    'code' => 1
];

try {
    $db = db();

    // Check if user exists
    $user = $db->selectOne("SELECT UserID, Mail FROM BasicInfo WHERE Mail = ?", [$email]);

    if ($user) {
        // Generate secure token
        $token = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $token);

        // Send Email with enhanced HTML template
        $resetLink = "https://madraset-elshamamsa.com/reset-password.php?token=" . $token;
        $subject = "🔑 طلب تغيير كلمة المرور - مدرسة الشمامسة";
        
        // Create HTML email template
        $htmlMessage = '
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تغيير كلمة المرور</title>
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f4f4f4;">
    <table role="presentation" style="width: 100%; border-collapse: collapse;">
        <tr>
            <td align="center" style="padding: 40px 0;">
                <table role="presentation" style="width: 600px; border-collapse: collapse; background-color: #ffffff; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 40px 30px; text-align: center;">
                            <h1 style="color: #ffffff; margin: 0; font-size: 28px; font-weight: bold;">
                                🔐 تغيير كلمة المرور
                            </h1>
                            <p style="color: #ffffff; margin: 10px 0 0 0; font-size: 16px; opacity: 0.9;">
                                مدرسة الشمامسة - كنيسة السيدة العذراء بالدقي
                            </p>
                        </td>
                    </tr>
                    
                    <!-- Content -->
                    <tr>
                        <td style="padding: 40px 30px;">
                            <h2 style="color: #333333; margin: 0 0 20px 0; font-size: 22px;">
                                مرحباً! 👋
                            </h2>
                            <p style="color: #666666; line-height: 1.6; margin: 0 0 20px 0; font-size: 16px;">
                                وصلنا طلب لتغيير كلمة المرور الخاصة بحسابك على موقع مدرسة الشمامسة.
                            </p>
                            <p style="color: #666666; line-height: 1.6; margin: 0 0 30px 0; font-size: 16px;">
                                لو أنت اللي طلبت التغيير، اضغط على الزر بتاع تغيير كلمة المرور:
                            </p>
                            
                            <!-- CTA Button -->
                            <table role="presentation" style="width: 100%; border-collapse: collapse;">
                                <tr>
                                    <td align="center" style="padding: 0 0 30px 0;">
                                        <a href="' . $resetLink . '" style="display: inline-block; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #ffffff; text-decoration: none; padding: 16px 40px; border-radius: 8px; font-size: 18px; font-weight: bold; box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);">
                                            🔑 غيّر كلمة المرور
                                        </a>
                                    </td>
                                </tr>
                            </table>
                            
                            <!-- Alternative Link -->
                            <div style="background-color: #f8f9fa; border-radius: 8px; padding: 20px; margin: 0 0 30px 0;">
                                <p style="color: #666666; margin: 0 0 10px 0; font-size: 14px;">
                                    لو الزر مش شغال، انسخ الرابط ده و حطه في المتصفح:
                                </p>
                                <p style="margin: 0; word-break: break-all;">
                                    <a href="' . $resetLink . '" style="color: #667eea; text-decoration: none; font-size: 13px;">
                                        ' . $resetLink . '
                                    </a>
                                </p>
                            </div>
                            
                            <!-- Important Info -->
                            <div style="border-right: 4px solid #ffc107; background-color: #fff9e6; padding: 15px 20px; margin: 0 0 30px 0; border-radius: 4px;">
                                <p style="color: #856404; margin: 0; font-size: 14px; line-height: 1.6;">
                                    <strong>⏰ مهم:</strong> الرابط ده صالح لمدة <strong>24 ساعة</strong> فقط من وقت استلام الرسالة دي.
                                </p>
                            </div>
                            
                            <!-- Security Notice -->
                            <div style="border-right: 4px solid #dc3545; background-color: #f8d7da; padding: 15px 20px; border-radius: 4px;">
                                <p style="color: #721c24; margin: 0 0 10px 0; font-size: 14px; line-height: 1.6;">
                                    <strong>🔒 ملحوظة أمنية:</strong>
                                </p>
                                <p style="color: #721c24; margin: 0; font-size: 14px; line-height: 1.6;">
                                    لو أنت <strong>مطلبتش</strong> تغيير كلمة المرور، ممكن تتجاهل الرسالة دي بأمان. حسابك محمي و مافيش حاجة هتتغير.
                                </p>
                            </div>
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8f9fa; padding: 30px; text-align: center; border-top: 1px solid #e9ecef;">
                            <p style="color: #6c757d; margin: 0 0 10px 0; font-size: 14px;">
                                مع تحيات فريق مدرسة الشمامسة 💙
                            </p>
                            <p style="color: #6c757d; margin: 0 0 15px 0; font-size: 13px;">
                                كنيسة السيدة العذراء بالدقي
                            </p>
                            <p style="color: #adb5bd; margin: 0; font-size: 12px;">
                                لو عندك أي استفسار، تواصل معانا على: 
                                <a href="mailto:contactus@madraset-elshamamsa.com" style="color: #667eea; text-decoration: none;">
                                    contactus@madraset-elshamamsa.com
                                </a>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>';

        $userId = $user['UserID'];
        SessionManager::withPasswordLock($userId, function ($db) use ($tokenHash, $userId, $email, $subject, $htmlMessage) {
            $previous = $db->selectOne(
                "SELECT password_reset_token, password_reset_expires_at FROM BasicInfo WHERE UserID = ?",
                [$userId]
            );
            $expiresAt = date('Y-m-d H:i:s', time() + 24 * 60 * 60);
            $saved = $db->update(
                "UPDATE BasicInfo SET password_reset_token = ?, password_reset_expires_at = ? WHERE UserID = ?",
                [$tokenHash, $expiresAt, $userId]
            );
            if ($saved !== 1) {
                return;
            }

            $accepted = false;
            try {
                $accepted = resend_send($email, $subject, $htmlMessage, "contactus@madraset-elshamamsa.com");
            } finally {
                if (!$accepted) {
                    $db->update(
                        "UPDATE BasicInfo SET password_reset_token = ?, password_reset_expires_at = ?
                         WHERE UserID = ? AND password_reset_token = ?",
                        [$previous['password_reset_token'] ?? null, $previous['password_reset_expires_at'] ?? null, $userId, $tokenHash]
                    );
                }
            }
        });
    }
    
    // Always return success
    echo json_encode($genericResponse);

} catch (Throwable $e) {
    error_log("Forgot password error: " . $e->getMessage());
    echo json_encode($genericResponse);
}
?>
