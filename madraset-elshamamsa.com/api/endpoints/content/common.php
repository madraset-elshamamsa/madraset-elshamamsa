<?php
declare(strict_types=1);
use MadrasetElShamamsa\Content\{ContentConfiguration,ContentException,ContentSchema,ContentWorkflow};
require_once __DIR__.'/../../../php/content/ContentAccess.php';
use MadrasetElShamamsa\Content\ContentAccess;
require_once __DIR__.'/../../../php/content/ContentException.php';

function content_api(array $methods, callable $handler): void
{
    header('Content-Type: application/json; charset=utf-8');
    ContentAccess::privateHeaders();
    header('X-Content-Type-Options: nosniff');
    try {
        $identity = ContentAccess::session($methods);
        $input = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $mediaType = strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '', 2)[0]));
            if ($mediaType !== 'application/json') throw new ContentException('JSON required', 400);
            if ((int)($_SERVER['CONTENT_LENGTH'] ?? 0) > ContentConfiguration::MAX_REQUEST_BYTES) throw new ContentException('Request too large', 413);
            $raw = file_get_contents('php://input', false, null, 0, ContentConfiguration::MAX_REQUEST_BYTES + 1);
            if ($raw === false || strlen($raw) > ContentConfiguration::MAX_REQUEST_BYTES) throw new ContentException('Request too large', 413);
            $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
            CSRF::init();
            $expected = CSRF::getToken('content-editorial');
            // The shared validator logs mismatches verbatim; precheck to keep secrets out of logs.
            if (!is_string($token) || strlen($token) > 128 || !$expected || !hash_equals($expected, $token)
                || !CSRF::validateToken($token, 'content-editorial', false)) throw new ContentException('CSRF validation failed', 403);
            if (session_status() === PHP_SESSION_ACTIVE) session_write_close();
            try { $input = json_decode($raw, true, 64, JSON_THROW_ON_ERROR); }
            catch (JsonException $error) { throw new ContentException('Invalid JSON', 400); }
            if (!is_array($input) || array_is_list($input)) throw new ContentException('JSON object required', 400);
        }
        $workflow = ContentAccess::workflow($identity);
        $result = $handler($workflow, $input);
        $response = json_encode($result, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    } catch (ContentException $error) {
        http_response_code($error->getCode());
        $response = json_encode(['error'=>$error->getMessage()], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    } catch (PDOException $error) {
        if ((int)($error->errorInfo[1] ?? 0) === 1062) {
            http_response_code(409);
            $response = json_encode(['error'=>'Content identity or publication conflict; reload before retrying']);
        } else {
            http_response_code(503); header('Retry-After: 1');
            error_log('Content storage unavailable ['.get_class($error).']');
            $response = json_encode(['error'=>'Content storage temporarily unavailable']);
        }
    } catch (Throwable $error) {
        http_response_code(503);
        error_log('Content request unavailable ['.get_class($error).']');
        $response = json_encode(['error'=>'Content system temporarily unavailable']);
    } finally {
        if (session_status() === PHP_SESSION_ACTIVE) session_write_close();
    }
    ContentAccess::privateHeaders();
    echo $response;
}

function content_query_number(mixed $value): int
{
    if (!is_string($value) || !preg_match('/^[1-9][0-9]{0,9}$/D', $value) || (int)$value > 2147483647) {
        throw new ContentException('Invalid revision ID', 422);
    }
    return (int)$value;
}
