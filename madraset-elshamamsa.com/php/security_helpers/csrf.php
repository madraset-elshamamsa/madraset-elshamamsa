<?php
/**
 * CSRF Protection Helper
 * Provides CSRF token generation and validation
 */

class CSRF {
    private static $tokenName = 'csrf_token';
    private static $tokenLength = 32;
    private static $tokenLifetime = 3600; // 1 hour

    /**
     * Initialize session with secure settings
     * @param string $sameSite SameSite attribute (Lax or Strict)
     */
    public static function init($sameSite = 'Lax') {
        if (session_status() === PHP_SESSION_NONE) {
            // Secure session configuration
            if (!headers_sent()) {
                $isSecure = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || 
                            (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
                
                ini_set('session.cookie_httponly', 1);
                ini_set('session.use_only_cookies', 1);
                ini_set('session.cookie_secure', $isSecure ? 1 : 0);
                
                // Set SameSite attribute for the session cookie
                if (PHP_VERSION_ID >= 70300) {
                    session_set_cookie_params([
                        'lifetime' => 0,
                        'path' => '/',
                        'domain' => null, // Default to current host
                        'secure' => $isSecure,
                        'httponly' => true,
                        'samesite' => $sameSite
                    ]);
                } else {
                    $path = '/; samesite=' . $sameSite;
                    session_set_cookie_params(0, $path, null, $isSecure, true);
                }
            }

            if (!headers_sent()) {
                session_start();
            } else if (session_status() === PHP_SESSION_NONE) {
                // If headers sent and no session, we can't do much about cookies,
                // but let's try to start it quietly in case it's needed for reading only.
                @session_start();
            }
        }
    }

    /**
     * Generate CSRF token
     * @param string $formName Optional form name for multiple tokens
     * @return string CSRF token
     */
    public static function generateToken($formName = 'default') {
        self::init();

        // Generate cryptographically secure random token
        $token = bin2hex(random_bytes(self::$tokenLength));

        // Store token with timestamp
        $_SESSION[self::$tokenName][$formName] = [
            'token' => $token,
            'time' => time()
        ];

        return $token;
    }

    /**
     * Get current CSRF token
     * @param string $formName Optional form name
     * @return string|null CSRF token or null if not exists
     */
    public static function getToken($formName = 'default') {
        // If session is not started and we are in a skipCookie environment,
        // do NOT start the session here as it will send anti-caching headers.
        if (session_status() === PHP_SESSION_NONE) {
            return '';
        }

        if (isset($_SESSION[self::$tokenName][$formName])) {
            return $_SESSION[self::$tokenName][$formName]['token'];
        }

        // Generate new token if doesn't exist
        return self::generateToken($formName);
    }

    /**
     * Validate CSRF token
     * @param string $token Token to validate
     * @param string $formName Optional form name
     * @param bool $once If true, token is deleted after validation (one-time use)
     * @return bool True if valid, false otherwise
     */
    public static function validateToken($token, $formName = 'default', $once = true) {
        self::init();

        // Check if token exists in session
        if (!isset($_SESSION[self::$tokenName][$formName])) {
            error_log("CSRF Failure: Token for '$formName' not found in session. Session ID: " . session_id());
            self::$lastError = "Token for '$formName' not found in session. Available keys: " . (isset($_SESSION[self::$tokenName]) ? implode(', ', array_keys($_SESSION[self::$tokenName])) : 'none');
            return false;
        }

        $storedData = $_SESSION[self::$tokenName][$formName];

        // Check token expiration
        if (time() - $storedData['time'] > self::$tokenLifetime) {
            error_log("CSRF Failure: Token for '$formName' expired.");
            self::$lastError = "Token for '$formName' expired.";
            unset($_SESSION[self::$tokenName][$formName]);
            return false;
        }

        // Validate token using timing-safe comparison
        $isValid = hash_equals($storedData['token'], $token);

        if (!$isValid) {
            error_log("CSRF Failure: Token mismatch for '$formName'. Submitted: $token, Stored: " . $storedData['token']);
            self::$lastError = "Token mismatch.";
        }

        // Delete token if one-time use
        if ($once && $isValid) {
            unset($_SESSION[self::$tokenName][$formName]);
        }

        return $isValid;
    }

    /**
     * Validate CSRF token from request
     * @param string $formName Optional form name
     * @param bool $once If true, token is deleted after validation
     * @return bool True if valid, false otherwise
     */
    public static function validate($formName = 'default', $once = true) {
        // Check POST request
        if (isset($_POST[self::$tokenName])) {
            return self::validateToken($_POST[self::$tokenName], $formName, $once);
        }

        // Check JSON input
        $json = json_decode(file_get_contents('php://input'), true);
        if (isset($json[self::$tokenName])) {
            return self::validateToken($json[self::$tokenName], $formName, $once);
        }

        // Check header (for AJAX requests)
        $tokenHeader = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
        if ($tokenHeader) {
            return self::validateToken($tokenHeader, $formName, $once);
        }

        return false;
    }

    private static $lastError = 'Unknown error';

    /**
     * Require valid CSRF token or die
     * @param string $formName Optional form name
     */
    public static function require($formName = 'default') {
        if (!self::validate($formName)) {
            http_response_code(403);
            header('Content-Type: application/json');
            
            $debugInfo = [
                'success' => false,
                'message' => 'CSRF validation failed: ' . self::$lastError,
                'code' => 403,
                'debug' => [
                    'session_id' => session_id(),
                    'form_name' => $formName,
                    'has_session_data' => isset($_SESSION[self::$tokenName]),
                ]
            ];
            
            echo json_encode($debugInfo);
            exit;
        }
    }

    /**
     * Automatically protect POST/PUT/DELETE routes
     * @param string $formName Optional form name
     */
    public static function protectRoute($formName = 'default') {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        if (in_array($method, ['POST', 'PUT', 'DELETE'])) {
            self::require($formName);
        }
    }

    /**
     * Generate HTML hidden input field with CSRF token
     * @param string $formName Optional form name
     * @return string HTML input field
     */
    public static function field($formName = 'default') {
        $token = self::getToken($formName);
        return sprintf(
            '<input type="hidden" name="%s" value="%s" data-csrf-form="%s">',
            htmlspecialchars(self::$tokenName, ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($token, ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($formName, ENT_QUOTES, 'UTF-8')
        );
    }

    /**
     * Generate meta tag with CSRF token (for AJAX)
     * @param string $formName Optional form name
     * @return string HTML meta tag
     */
    public static function meta($formName = 'default') {
        $token = self::getToken($formName);
        return sprintf(
            '<meta name="csrf-token" content="%s" data-form="%s">',
            htmlspecialchars($token, ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($formName, ENT_QUOTES, 'UTF-8')
        );
    }

    /**
     * Get CSRF token as JSON (for AJAX)
     * @param string $formName Optional form name
     * @return string JSON string
     */
    public static function json($formName = 'default') {
        $token = self::getToken($formName);
        return json_encode([
            'csrf_token' => $token
        ]);
    }

    /**
     * Clean up expired tokens
     */
    public static function cleanup() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION[self::$tokenName])) {
            return;
        }

        foreach ($_SESSION[self::$tokenName] as $formName => $data) {
            if (time() - $data['time'] > self::$tokenLifetime) {
                unset($_SESSION[self::$tokenName][$formName]);
            }
        }
    }

    /**
     * Delete specific token
     * @param string $formName Form name
     */
    public static function deleteToken($formName = 'default') {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        unset($_SESSION[self::$tokenName][$formName]);
    }

    /**
     * Delete all tokens
     */
    public static function deleteAllTokens() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        unset($_SESSION[self::$tokenName]);
    }

    /**
     * Set token lifetime
     * @param int $seconds Lifetime in seconds
     */
    public static function setLifetime($seconds) {
        self::$tokenLifetime = $seconds;
    }

    /**
     * Set token name
     * @param string $name Token name
     */
    public static function setTokenName($name) {
        self::$tokenName = $name;
    }
}

// Helper functions for quick access
function csrf_token($formName = 'default') {
    return CSRF::getToken($formName);
}

function csrf_field($formName = 'default') {
    return CSRF::field($formName);
}

function csrf_meta($formName = 'default') {
    return CSRF::meta($formName);
}

function csrf_validate($formName = 'default', $once = true) {
    return CSRF::validate($formName, $once);
}
