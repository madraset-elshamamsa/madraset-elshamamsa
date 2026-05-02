<?php
/**
 * Authentication and Session Helper
 * Provides secure session management and authentication helpers
 */

class Auth {
    private static $sessionStarted = false;
    private static $sessionName = 'SECURE_SESSION';
    private static $sessionLifetime = 3600; // 1 hour

    /**
     * Initialize secure session
     */
    public static function init() {
        if (self::$sessionStarted) {
            return;
        }

        // Secure session configuration
        ini_set('session.cookie_httponly', 1);
        ini_set('session.use_only_cookies', 1);
        ini_set('session.cookie_secure', isset($_SERVER['HTTPS']) ? 1 : 0);
        ini_set('session.cookie_samesite', 'Strict');
        ini_set('session.use_strict_mode', 1);
        ini_set('session.sid_length', 48);
        ini_set('session.sid_bits_per_character', 6);

        session_name(self::$sessionName);
        session_start();

        self::$sessionStarted = true;

        // Regenerate session ID periodically
        self::regenerateIfNeeded();

        // Check session timeout
        self::checkTimeout();
    }

    /**
     * Regenerate session ID if needed
     */
    private static function regenerateIfNeeded() {
        if (!isset($_SESSION['last_regeneration'])) {
            $_SESSION['last_regeneration'] = time();
        }

        // Regenerate every 30 minutes
        if (time() - $_SESSION['last_regeneration'] > 1800) {
            session_regenerate_id(true);
            $_SESSION['last_regeneration'] = time();
        }
    }

    /**
     * Check session timeout
     */
    private static function checkTimeout() {
        if (isset($_SESSION['last_activity'])) {
            if (time() - $_SESSION['last_activity'] > self::$sessionLifetime) {
                self::logout();
                return;
            }
        }
        $_SESSION['last_activity'] = time();
    }

    /**
     * Login user
     * @param int $userId User ID
     * @param array $userData Additional user data to store
     */
    public static function login($userId, $userData = []) {
        self::init();

        // Regenerate session ID on login
        session_regenerate_id(true);

        $_SESSION['user_id'] = $userId;
        $_SESSION['logged_in'] = true;
        $_SESSION['login_time'] = time();
        $_SESSION['last_activity'] = time();
        $_SESSION['user_ip'] = self::getClientIp();
        $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? '';

        // Store additional user data
        foreach ($userData as $key => $value) {
            $_SESSION['user_' . $key] = $value;
        }
    }

    /**
     * Logout user
     */
    public static function logout() {
        self::init();

        // Clear session data
        $_SESSION = [];

        // Delete session cookie
        if (isset($_COOKIE[self::$sessionName])) {
            $params = session_get_cookie_params();
            setcookie(
                self::$sessionName,
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        // Destroy session
        session_destroy();
        self::$sessionStarted = false;
    }

    /**
     * Check if user is logged in
     * @return bool
     */
    public static function check() {
        self::init();
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }

    /**
     * Require authentication (redirect if not logged in)
     * @param string $redirectUrl URL to redirect to if not authenticated
     */
    public static function require($redirectUrl = '/login.php') {
        if (!self::check()) {
            header('Location: ' . $redirectUrl);
            exit;
        }

        // Validate session integrity
        if (!self::validateSession()) {
            self::logout();
            header('Location: ' . $redirectUrl);
            exit;
        }
    }

    /**
     * Validate session integrity
     * @return bool
     */
    private static function validateSession() {
        // Check IP address hasn't changed
        if (isset($_SESSION['user_ip'])) {
            if ($_SESSION['user_ip'] !== self::getClientIp()) {
                return false;
            }
        }

        // Check user agent hasn't changed
        if (isset($_SESSION['user_agent'])) {
            if ($_SESSION['user_agent'] !== ($_SERVER['HTTP_USER_AGENT'] ?? '')) {
                return false;
            }
        }

        return true;
    }

    /**
     * Get current user ID
     * @return int|null
     */
    public static function id() {
        self::init();
        return $_SESSION['user_id'] ?? null;
    }

    /**
     * Get user data from session
     * @param string $key Data key
     * @param mixed $default Default value if key doesn't exist
     * @return mixed
     */
    public static function user($key = null, $default = null) {
        self::init();

        if ($key === null) {
            // Return all user data
            $userData = [];
            foreach ($_SESSION as $sessionKey => $value) {
                if (strpos($sessionKey, 'user_') === 0) {
                    $userData[substr($sessionKey, 5)] = $value;
                }
            }
            return $userData;
        }

        return $_SESSION['user_' . $key] ?? $default;
    }

    /**
     * Set user data in session
     * @param string $key Data key
     * @param mixed $value Data value
     */
    public static function setUser($key, $value) {
        self::init();
        $_SESSION['user_' . $key] = $value;
    }

    /**
     * Get client IP address
     * @return string
     */
    private static function getClientIp() {
        $ipKeys = [
            'HTTP_CLIENT_IP',
            'HTTP_X_FORWARDED_FOR',
            'HTTP_X_FORWARDED',
            'HTTP_X_CLUSTER_CLIENT_IP',
            'HTTP_FORWARDED_FOR',
            'HTTP_FORWARDED',
            'REMOTE_ADDR'
        ];

        foreach ($ipKeys as $key) {
            if (isset($_SERVER[$key])) {
                $ip = $_SERVER[$key];
                // Validate IP
                if (filter_var($ip, FILTER_VALIDATE_IP)) {
                    return $ip;
                }
            }
        }

        return 'UNKNOWN';
    }

    /**
     * Set flash message
     * @param string $key Message key
     * @param string $message Message content
     */
    public static function flash($key, $message) {
        self::init();
        $_SESSION['flash_' . $key] = $message;
    }

    /**
     * Get and clear flash message
     * @param string $key Message key
     * @return string|null
     */
    public static function getFlash($key) {
        self::init();
        $message = $_SESSION['flash_' . $key] ?? null;
        unset($_SESSION['flash_' . $key]);
        return $message;
    }

    /**
     * Check if user has specific role
     * @param string|array $roles Role(s) to check
     * @return bool
     */
    public static function hasRole($roles) {
        self::init();
        $userRole = $_SESSION['user_role'] ?? null;

        if (is_array($roles)) {
            return in_array($userRole, $roles);
        }

        return $userRole === $roles;
    }

    /**
     * Set session lifetime
     * @param int $seconds Lifetime in seconds
     */
    public static function setLifetime($seconds) {
        self::$sessionLifetime = $seconds;
    }
}

// Auto-initialize session
Auth::init();
