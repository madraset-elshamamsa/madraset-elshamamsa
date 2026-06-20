<?php
/**
 * Security Helper
 * Provides input sanitization, output escaping, and security utilities
 */

class Security
{
    /**
     * Escape output for HTML context
     * @param string $string String to escape
     * @param string $encoding Character encoding
     * @return string Escaped string
     */
    public static function escape($string, $encoding = 'UTF-8')
    {
        if ($string === null || $string === '') {
            return '';
        }
        return htmlspecialchars($string, ENT_QUOTES | ENT_HTML5, $encoding);
    }

    /**
     * Escape output for HTML attribute context
     * @param string $string String to escape
     * @param string $encoding Character encoding
     * @return string Escaped string
     */
    public static function escapeAttr($string, $encoding = 'UTF-8')
    {
        if ($string === null || $string === '') {
            return '';
        }
        return htmlspecialchars($string, ENT_QUOTES | ENT_HTML5, $encoding);
    }

    /**
     * Escape output for JavaScript context
     * @param string $string String to escape
     * @return string Escaped string
     */
    public static function escapeJs($string)
    {
        if ($string === null || $string === '') {
            return '';
        }
        return json_encode($string, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
    }

    /**
     * Escape output for URL context
     * @param string $string String to escape
     * @return string Escaped string
     */
    public static function escapeUrl($string)
    {
        if ($string === null || $string === '') {
            return '';
        }
        return rawurlencode($string);
    }

    /**
     * Escape output for CSS context
     * @param string $string String to escape
     * @return string Escaped string
     */
    public static function escapeCss($string)
    {
        if ($string === null || $string === '') {
            return '';
        }
        // Remove any characters that could break out of CSS context
        return preg_replace('/[^a-zA-Z0-9\-_]/', '', $string);
    }

    /**
     * Sanitize string input
     * @param string $string String to sanitize
     * @param int $flags Deprecated compatibility parameter
     * @return string Sanitized string
     */
    public static function sanitizeString($string, $flags = FILTER_FLAG_NO_ENCODE_QUOTES)
    {
        if ($string === null) {
            return '';
        }

        $string = str_replace(chr(0), '', (string) $string);
        return strip_tags($string);
    }

    /**
     * Sanitize email address
     * @param string $email Email to sanitize
     * @return string|false Sanitized email or false if invalid
     */
    public static function sanitizeEmail($email)
    {
        $sanitized = filter_var($email, FILTER_SANITIZE_EMAIL);
        return filter_var($sanitized, FILTER_VALIDATE_EMAIL) ? $sanitized : false;
    }

    /**
     * Sanitize URL
     * @param string $url URL to sanitize
     * @return string|false Sanitized URL or false if invalid
     */
    public static function sanitizeUrl($url)
    {
        $sanitized = filter_var($url, FILTER_SANITIZE_URL);
        return filter_var($sanitized, FILTER_VALIDATE_URL) ? $sanitized : false;
    }

    /**
     * Sanitize integer
     * @param mixed $value Value to sanitize
     * @return int Sanitized integer
     */
    public static function sanitizeInt($value)
    {
        return filter_var($value, FILTER_SANITIZE_NUMBER_INT);
    }

    /**
     * Sanitize float
     * @param mixed $value Value to sanitize
     * @return float Sanitized float
     */
    public static function sanitizeFloat($value)
    {
        return filter_var($value, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    }

    /**
     * Sanitize filename
     * @param string $filename Filename to sanitize
     * @return string Sanitized filename
     */
    public static function sanitizeFilename($filename)
    {
        // Remove any path traversal attempts
        $filename = basename($filename);

        // Remove special characters except dots, dashes, and underscores
        $filename = preg_replace('/[^a-zA-Z0-9._-]/', '', $filename);

        // Prevent double extensions and hidden files
        $filename = preg_replace('/\.+/', '.', $filename);
        $filename = ltrim($filename, '.');

        return $filename;
    }

    /**
     * Validate email address
     * @param string $email Email to validate
     * @return bool True if valid, false otherwise
     */
    public static function isValidEmail($email)
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Validate URL
     * @param string $url URL to validate
     * @return bool True if valid, false otherwise
     */
    public static function isValidUrl($url)
    {
        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }

    /**
     * Validate IP address
     * @param string $ip IP address to validate
     * @param int $flags Validation flags (FILTER_FLAG_IPV4, FILTER_FLAG_IPV6)
     * @return bool True if valid, false otherwise
     */
    public static function isValidIp($ip, $flags = null)
    {
        return filter_var($ip, FILTER_VALIDATE_IP, $flags) !== false;
    }

    /**
     * Hash password securely
     * @param string $password Password to hash
     * @return string Hashed password
     */
    public static function hashPassword($password)
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    /**
     * Verify password against hash
     * @param string $password Password to verify
     * @param string $hash Hash to verify against
     * @return bool True if valid, false otherwise
     */
    public static function verifyPassword($password, $hash)
    {
        return password_verify($password, $hash);
    }

    /**
     * Check if password needs rehashing
     * @param string $hash Hash to check
     * @return bool True if needs rehash, false otherwise
     */
    public static function needsRehash($hash)
    {
        return password_needs_rehash($hash, PASSWORD_DEFAULT);
    }

    /**
     * Generate random token
     * @param int $length Token length in bytes
     * @return string Random token (hex)
     */
    public static function generateToken($length = 32)
    {
        return bin2hex(random_bytes($length));
    }

    /**
     * Constant-time string comparison
     * @param string $known Known string
     * @param string $user User-provided string
     * @return bool True if equal, false otherwise
     */
    public static function timingSafeEquals($known, $user)
    {
        return hash_equals($known, $user);
    }

    /**
     * Remove XSS attempts from string
     * @param string $string String to clean
     * @return string Cleaned string
     */
    public static function removeXss($string)
    {
        // Remove null bytes
        $string = str_replace(chr(0), '', $string);

        // Remove potentially dangerous tags
        $string = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', '', $string);
        $string = preg_replace('/<iframe\b[^>]*>(.*?)<\/iframe>/is', '', $string);
        $string = preg_replace('/<object\b[^>]*>(.*?)<\/object>/is', '', $string);
        $string = preg_replace('/<embed\b[^>]*>/is', '', $string);

        // Remove event handlers
        $string = preg_replace('/on\w+\s*=\s*["\']?[^"\']*["\']?/i', '', $string);

        // Remove javascript: protocol
        $string = preg_replace('/javascript:/i', '', $string);

        return $string;
    }

    /**
     * Sanitize HTML using allowed tags
     * @param string $html HTML to sanitize
     * @param array $allowedTags Allowed HTML tags
     * @return string Sanitized HTML
     */
    public static function sanitizeHtml($html, $allowedTags = ['p', 'br', 'strong', 'em', 'u', 'a', 'ul', 'ol', 'li'])
    {
        $allowedTagsString = '<' . implode('><', $allowedTags) . '>';
        return strip_tags($html, $allowedTagsString);
    }

    /**
     * Prevent SQL injection in LIKE clauses
     * @param string $string String to escape
     * @return string Escaped string
     */
    public static function escapeLike($string)
    {
        return addcslashes($string, '%_');
    }

    /**
     * Validate and sanitize input array
     * @param array $data Input data
     * @param array $rules Validation rules
     * @return array Sanitized data
     */
    public static function sanitizeArray($data, $rules = [])
    {
        $sanitized = [];

        foreach ($data as $key => $value) {
            if (isset($rules[$key])) {
                $sanitized[$key] = self::applySanitization($value, $rules[$key]);
            } else {
                $sanitized[$key] = self::escape($value);
            }
        }

        return $sanitized;
    }

    /**
     * Apply sanitization based on type
     * @param mixed $value Value to sanitize
     * @param string $type Sanitization type
     * @return mixed Sanitized value
     */
    private static function applySanitization($value, $type)
    {
        switch ($type) {
            case 'email':
                return self::sanitizeEmail($value);
            case 'url':
                return self::sanitizeUrl($value);
            case 'int':
                return self::sanitizeInt($value);
            case 'float':
                return self::sanitizeFloat($value);
            case 'filename':
                return self::sanitizeFilename($value);
            case 'html':
                return self::sanitizeHtml($value);
            default:
                return self::escape($value);
        }
    }

    /**
     * Fix URL encoding by decoding first and then encoding path segments properly.
     * This handles URLs with unencoded Arabic characters or spaces while preserving structure.
     * @param string $url URL to fix
     * @return string Fixed URL
     */
    public static function fixUrlEncoding($url)
    {
        if (empty($url))
            return $url;

        $parts = parse_url($url);
        if ($parts === false) {
            return $url; // Return original if parse_url fails completely
        }

        $output = '';
        if (isset($parts['scheme']))
            $output .= $parts['scheme'] . '://';
        if (isset($parts['host']))
            $output .= $parts['host'];
        if (isset($parts['port']))
            $output .= ':' . $parts['port'];

        if (isset($parts['path'])) {
            $pathSegments = explode('/', $parts['path']);
            foreach ($pathSegments as &$segment) {
                $segment = rawurlencode(rawurldecode($segment));
            }
            $output .= implode('/', $pathSegments);
        }

        if (isset($parts['query']))
            $output .= '?' . $parts['query'];
        if (isset($parts['fragment']))
            $output .= '#' . $parts['fragment'];

        return $output;
    }
}

// Helper functions for quick access
function fix_url($url)
{
    return Security::fixUrlEncoding($url);
}

function esc($string)
{
    return Security::escape($string);
}

function esc_attr($string)
{
    return Security::escapeAttr($string);
}

function esc_js($string)
{
    return Security::escapeJs($string);
}

function esc_url($string)
{
    return Security::escapeUrl($string);
}

function sanitize($string)
{
    return Security::sanitizeString($string);
}

function sanitize_email($email)
{
    return Security::sanitizeEmail($email);
}

function sanitize_url($url)
{
    return Security::sanitizeUrl($url);
}
