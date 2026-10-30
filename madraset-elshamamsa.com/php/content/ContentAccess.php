<?php
declare(strict_types=1);
namespace MadrasetElShamamsa\Content;
require_once __DIR__.'/ContentConfiguration.php';
require_once __DIR__.'/ContentException.php';

/** The same website identity and editorial checks serve HTML and JSON requests. */
final class ContentAccess
{
    public static function privateHeaders(): void
    {
        header('Cache-Control: private, no-store');
        header('Pragma: no-cache');
        header('Expires: Wed, 11 Jan 1984 05:00:00 GMT');
        header('X-Content-Type-Options: nosniff');
        header('Referrer-Policy: no-referrer');
        header('X-Robots-Tag: noindex, nofollow, noarchive');
    }

    public static function session(array $methods): array
    {
        self::privateHeaders();
        if (!ContentConfiguration::enabled()) throw new ContentException('Content module unavailable', 404);
        if (!in_array($_SERVER['REQUEST_METHOD'] ?? '', $methods, true)) {
            header('Allow: '.implode(', ', $methods));
            throw new ContentException('Method Not Allowed', 405);
        }
        if (PHP_VERSION_ID < 80100 || !extension_loaded('pdo_mysql')) throw new ContentException('Content runtime unavailable', 503);
        $cookie = $_COOKIE['session_id'] ?? null;
        if (!is_string($cookie) || $cookie === '' || strlen($cookie) > 64) throw new ContentException('Unauthorized', 401);
        require_once __DIR__.'/../security_helpers/SessionManager.php';
        require_once __DIR__.'/../security_helpers/csrf.php';
        $session = \SessionManager::validateSession();
        if (!$session || !isset($session['user_id']) || (int)$session['user_id'] < 1) throw new ContentException('Unauthorized', 401);
        return ['actor'=>(int)$session['user_id'], 'cookie'=>$cookie];
    }

    public static function workflow(array $identity): ContentWorkflow
    {
        require_once __DIR__.'/PdoContentRepository.php';
        require_once __DIR__.'/ContentWorkflow.php';
        $repository = new PdoContentRepository(\db()->getConnection());
        $repository->ready();
        return new ContentWorkflow($repository, $identity['actor'], $identity['cookie']);
    }

    /** Must complete before any HTML is emitted. No redirects containing draft selectors. */
    public static function page(): ContentWorkflow
    {
        header("Content-Security-Policy: default-src 'self' https://assets.madraset-elshamamsa.com; script-src 'self' https://assets.madraset-elshamamsa.com https://code.jquery.com http://localhost:5173; style-src 'self' 'unsafe-inline' https://assets.madraset-elshamamsa.com http://localhost:5173; font-src 'self' https://assets.madraset-elshamamsa.com https://fonts.gstatic.com; img-src 'self' https: data:; media-src 'self' https:; connect-src 'self' https://assets.madraset-elshamamsa.com http://localhost:5173 ws://localhost:5173; frame-src https://www.youtube.com https://youtube.com; frame-ancestors 'none'; base-uri 'none'; form-action 'self'");
        try {
            $workflow = self::workflow(self::session(['GET']));
            $workflow->listing(); // Enforce the editorial grant, even for an empty shell.
            return $workflow;
        } catch (\Throwable $error) {
            self::failPage($error);
        }
    }

    public static function failPage(\Throwable $error): never
    {
        self::privateHeaders();
        if (session_status() === PHP_SESSION_ACTIVE) session_write_close();
        http_response_code($error instanceof ContentException ? $error->getCode() : 503);
        header('Content-Type: text/html; charset=utf-8');
        echo '<!DOCTYPE html><html lang="en"><meta charset="utf-8"><meta name="robots" content="noindex,nofollow"><title>Content access</title><p>';
        echo htmlspecialchars($error instanceof ContentException ? $error->getMessage() : 'Content system temporarily unavailable', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        echo '</p><a href="/login.php">Website login</a></html>';
        exit;
    }
}
