<?php
/**
 * Session Manager Helper
 * Handles secure session-based authentication using database storage
 */

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/security.php';

class SessionManager {
    private static $cookieName = 'session_id';
    private static $sessionDuration = 1209600; // 14 days in seconds
    private static $currentSession = null;

    public static function withPasswordLock($userId, callable $operation) {
        // BasicInfo can be MyISAM, so a row lock or rollback is not sufficient.
        $db = db();
        $lockName = 'madraset-password-' . (int) $userId;
        $lock = $db->selectOne('SELECT GET_LOCK(?, 5) AS acquired', [$lockName]);
        if ((int) ($lock['acquired'] ?? 0) !== 1) {
            throw new RuntimeException('Could not acquire password lock.');
        }

        try {
            return $operation($db);
        } finally {
            try {
                $db->selectOne('SELECT RELEASE_LOCK(?)', [$lockName]);
            } catch (Exception $e) {
                // The non-persistent connection will release the lock when this request ends.
                error_log('Could not release the password lock.');
            }
        }
    }

    /**
     * Create a new session for a user
     * @param string $userId
     * @return string|false Session ID or false on failure
     */
    public static function createSession($userId) {
        $sessionId = self::generateUuid();
        $expiresAt = date('Y-m-d H:i:s', time() + self::$sessionDuration);
        $ip = self::getClientIp();
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';

        try {
            $db = db();
            $db->insert(
                "INSERT INTO sessions (session_id, user_id, expires_at, ip_address, user_agent) VALUES (?, ?, ?, ?, ?)",
                [$sessionId, $userId, $expiresAt, $ip, $userAgent]
            );

            self::setSessionCookie($sessionId);
            return $sessionId;
        } catch (Exception $e) {
            error_log('Failed to create session: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Validate the current session from cookie
     * @return array|false Session data or false if invalid
     */
    public static function validateSession() {
        if (self::$currentSession !== null) {
            return self::$currentSession;
        }

        $sessionId = $_COOKIE[self::$cookieName] ?? null;
        if (!$sessionId) {
            return false;
        }

        try {
            $db = db();
            $session = $db->selectOne(
                "SELECT * FROM sessions WHERE session_id = ? AND revoked = 0 AND expires_at > NOW()",
                [$sessionId]
            );

            if (!$session) {
                self::deleteSessionCookie();
                return false;
            }

            // Sliding expiry: update expires_at and last_activity
            $newExpiresAt = date('Y-m-d H:i:s', time() + self::$sessionDuration);
            $db->update(
                "UPDATE sessions SET expires_at = ?, last_activity = NOW() WHERE session_id = ?",
                [$newExpiresAt, $sessionId]
            );

            self::$currentSession = $session;
            return $session;
        } catch (Exception $e) {
            error_log('Session validation error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Revoke a specific session
     * @param string $sessionId
     * @return bool
     */
    public static function revokeSession($sessionId) {
        try {
            $db = db();
            $db->update("UPDATE sessions SET revoked = 1 WHERE session_id = ?", [$sessionId]);
            if (isset($_COOKIE[self::$cookieName]) && $_COOKIE[self::$cookieName] === $sessionId) {
                self::deleteSessionCookie();
            }
            return true;
        } catch (Exception $e) {
            error_log('Failed to revoke session: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete the session cookie
     */
    public static function deleteSessionCookie() {
        if (headers_sent()) {
            return;
        }
        $isSecure = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || 
                    (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
        setcookie(
            self::$cookieName,
            '',
            time() - 3600,
            '/',
            'madraset-elshamamsa.com',
            $isSecure, // secure
            true  // httponly
        );
        unset($_COOKIE[self::$cookieName]);
    }

    /**
     * Set the session cookie
     * @param string $sessionId
     */
    private static function setSessionCookie($sessionId) {
        if (headers_sent()) {
            return;
        }
        $isSecure = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || 
                    (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');

        if (PHP_VERSION_ID >= 70300) {
            setcookie(self::$cookieName, $sessionId, [
                'expires' => time() + self::$sessionDuration,
                'path' => '/',
                'domain' => 'madraset-elshamamsa.com',
                'secure' => $isSecure,
                'httponly' => true,
                'samesite' => 'Lax'
            ]);
        } else {
            setcookie(
                self::$cookieName,
                $sessionId,
                time() + self::$sessionDuration,
                '/; samesite=Lax',
                'madraset-elshamamsa.com',
                $isSecure,
                true
            );
        }
        // Update $_COOKIE superglobal so cookie is immediately available
        $_COOKIE[self::$cookieName] = $sessionId;
    }

    /**
     * Generate a UUID v4
     * @return string
     */
    private static function generateUuid() {
        if (function_exists('uuid_create')) {
            return uuid_create(UUID_TYPE_RANDOM);
        }

        // Fallback for systems without uuid extension
        return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );
    }

    /**
     * Get client IP address
     * @return string
     */
    private static function getClientIp() {
        $ipKeys = ['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'];
        foreach ($ipKeys as $key) {
            if (!empty($_SERVER[$key])) {
                $ips = explode(',', $_SERVER[$key]);
                $ip = trim($ips[0]);
                if (filter_var($ip, FILTER_VALIDATE_IP)) {
                    return $ip;
                }
            }
        }
        return '0.0.0.0';
    }

    /**
     * Get current user ID from session
     * @return string|null
     */
    public static function getUserId() {
        $session = self::validateSession();
        return $session ? $session['user_id'] : null;
    }

    /**
     * Cleanup expired and revoked sessions from DB
     */
    public static function cleanup() {
        try {
            $db = db();
            $db->delete("DELETE FROM sessions WHERE expires_at < NOW() OR revoked = 1");
        } catch (Exception $e) {
            error_log('Session cleanup error: ' . $e->getMessage());
        }
    }
}
?>
