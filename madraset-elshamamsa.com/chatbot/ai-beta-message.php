<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/secrets_loader.php';

header('Content-Type: application/json; charset=utf-8');

const MAX_MESSAGE_CHARS = 400;
const MAX_FOLLOW_UP_CHARS = 1200;
const MAX_CITED_CHUNK_IDS = 4;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond_json(['error' => 'method_not_allowed'], 405);
}

$workerBaseUrl = rtrim((string) site_secret('ASSISTANT_WORKER_BASE_URL', 'http://localhost:8787'), '/');
$workerToken = (string) site_secret('ASSISTANT_BETA_ACCESS_TOKEN', '');
if ($workerBaseUrl === '' || $workerToken === '') {
    respond_json(['error' => 'assistant_not_configured'], 500);
}

$rawBody = file_get_contents('php://input');
$input = json_decode($rawBody ?: '{}', true);
if (!is_array($input)) {
    respond_json(['error' => 'invalid_json'], 400);
}

$requestType = isset($input['request_type']) && is_string($input['request_type'])
    ? $input['request_type']
    : 'message';

if ($requestType === 'feedback') {
    $payload = sanitize_feedback_payload($input);
    proxy_worker_json($workerBaseUrl . '/api/assistant/feedback', $workerToken, $payload);
}

if ($requestType === 'quota_status') {
    $payload = array_filter([
        'session_id' => sanitize_id($input['session_id'] ?? null),
        'assistant_device_id' => sanitize_id($input['assistant_device_id'] ?? null),
        'user_id' => resolve_user_id($input['user_id'] ?? null),
    ], static function ($value) {
        return $value !== null && $value !== [];
    });
    proxy_worker_json($workerBaseUrl . '/api/assistant/quota-status', $workerToken, $payload);
}

if ($requestType !== 'message') {
    respond_json(['error' => 'invalid_request_type'], 400);
}

$message = sanitize_prompt($input['message'] ?? null, MAX_MESSAGE_CHARS);
if ($message === null) {
    respond_json(['error' => 'invalid_message'], 400);
}

$payload = [
    'session_id' => sanitize_id($input['session_id'] ?? null),
    'conversation_id' => sanitize_id($input['conversation_id'] ?? null),
    'assistant_device_id' => sanitize_id($input['assistant_device_id'] ?? null),
    'user_id' => resolve_user_id($input['user_id'] ?? null),
    'message' => $message,
    'page_context' => sanitize_page_context($input['page_context'] ?? null),
    'locale' => sanitize_locale($input['locale'] ?? null),
];

$followUp = sanitize_follow_up($input['follow_up'] ?? null);
if ($followUp !== null) {
    $payload['follow_up'] = $followUp;
}

$payload = array_filter($payload, static function ($value) {
    return $value !== null && $value !== [];
});

proxy_worker_json($workerBaseUrl . '/api/assistant/message', $workerToken, $payload);

function sanitize_prompt($value, int $maxChars): ?string
{
    if (!is_string($value)) {
        return null;
    }

    $cleaned = strip_tags($value);
    $cleaned = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', ' ', $cleaned);
    $cleaned = preg_replace('/\s+/u', ' ', $cleaned ?? '');
    $cleaned = trim($cleaned ?? '');

    if ($cleaned === '' || utf8_length($cleaned) > $maxChars) {
        return null;
    }

    return $cleaned;
}

function sanitize_optional_string($value, int $maxChars): ?string
{
    return is_string($value) ? sanitize_prompt($value, $maxChars) : null;
}

function utf8_length(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

function sanitize_id($value): ?string
{
    if (!is_string($value)) {
        return null;
    }
    $value = trim($value);
    if ($value === '' || strlen($value) > 120) {
        return null;
    }
    return preg_match('/^[A-Za-z0-9:_@.\-]+$/', $value) ? $value : null;
}

function sanitize_locale($value): ?string
{
    if (!is_string($value)) {
        return null;
    }
    $value = trim($value);
    return preg_match('/^[A-Za-z]{2,8}(?:-[A-Za-z0-9]{2,8})?$/', $value) ? $value : null;
}

function sanitize_page_context($value): ?array
{
    if (!is_array($value)) {
        return null;
    }
    $context = [];
    $url = sanitize_optional_string($value['url'] ?? null, 500);
    $title = sanitize_optional_string($value['title'] ?? null, 200);
    if ($url !== null) {
        $context['url'] = $url;
    }
    if ($title !== null) {
        $context['title'] = $title;
    }
    return $context ?: null;
}

function sanitize_follow_up($value): ?array
{
    if (!is_array($value)) {
        return null;
    }

    $parentMessageId = sanitize_id($value['parent_message_id'] ?? null);
    $previousUserMessage = sanitize_prompt($value['previous_user_message'] ?? null, MAX_FOLLOW_UP_CHARS);
    $previousAssistantAnswer = sanitize_prompt($value['previous_assistant_answer'] ?? null, MAX_FOLLOW_UP_CHARS);

    if (!$parentMessageId || !$previousUserMessage || !$previousAssistantAnswer) {
        return null;
    }

    $ids = [];
    if (isset($value['previous_cited_chunk_ids']) && is_array($value['previous_cited_chunk_ids'])) {
        foreach ($value['previous_cited_chunk_ids'] as $chunkId) {
            $cleanId = sanitize_id($chunkId);
            if ($cleanId !== null && !in_array($cleanId, $ids, true)) {
                $ids[] = $cleanId;
            }
            if (count($ids) >= MAX_CITED_CHUNK_IDS) {
                break;
            }
        }
    }

    return [
        'parent_message_id' => $parentMessageId,
        'previous_user_message' => $previousUserMessage,
        'previous_assistant_answer' => $previousAssistantAnswer,
        'previous_cited_chunk_ids' => $ids,
    ];
}

function sanitize_feedback_payload(array $input): array
{
    return array_filter([
        'session_id' => sanitize_id($input['session_id'] ?? null),
        'message_id' => sanitize_id($input['message_id'] ?? null),
        'conversation_id' => sanitize_id($input['conversation_id'] ?? null),
        'rating' => in_array($input['rating'] ?? null, ['up', 'down'], true) ? $input['rating'] : null,
        'confidence' => is_string($input['confidence'] ?? null) ? trim($input['confidence']) : null,
        'doc_ids' => sanitize_string_array($input['doc_ids'] ?? null, 20),
        'chunk_ids' => sanitize_string_array($input['chunk_ids'] ?? null, 20),
        'citation_urls' => sanitize_string_array($input['citation_urls'] ?? null, 20, 500),
        'created_at' => sanitize_optional_string($input['created_at'] ?? null, 80),
    ], static function ($value) {
        return $value !== null && $value !== [];
    });
}

function sanitize_string_array($value, int $maxItems, int $maxChars = 160): array
{
    if (!is_array($value)) {
        return [];
    }
    $items = [];
    foreach ($value as $item) {
        $clean = sanitize_optional_string($item, $maxChars);
        if ($clean !== null && !in_array($clean, $items, true)) {
            $items[] = $clean;
        }
        if (count($items) >= $maxItems) {
            break;
        }
    }
    return $items;
}

function resolve_user_id($fallback): ?string
{
    global $session;
    if (isset($session) && is_array($session) && isset($session['user_id'])) {
        return sanitize_id((string) $session['user_id']);
    }

    try {
        $userId = SessionManager::getUserId();
        if ($userId !== null) {
            return sanitize_id((string) $userId);
        }
    } catch (Throwable $e) {
        // Fall back to the browser-provided beta identifier when no PHP session is available.
    }

    return sanitize_id($fallback);
}

function proxy_worker_json(string $url, string $token, array $payload): void
{
    $body = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    if ($body === false) {
        respond_json(['error' => 'invalid_request'], 400);
    }

    $headers = [
        'Content-Type: application/json',
        'Accept: application/json',
        'x-assistant-beta-token: ' . $token,
    ];

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_POSTFIELDS => $body,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER => false,
            CURLOPT_TIMEOUT => 45,
        ]);
        $responseBody = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($responseBody === false) {
            respond_json(['error' => 'worker_request_failed', 'detail' => $error], 502);
        }
        http_response_code($status ?: 502);
        echo $responseBody;
        exit;
    }

    $context = stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => implode("\r\n", $headers),
            'content' => $body,
            'timeout' => 45,
            'ignore_errors' => true,
        ],
    ]);
    $responseBody = file_get_contents($url, false, $context);
    $status = 502;
    if (isset($http_response_header) && is_array($http_response_header)) {
        foreach ($http_response_header as $header) {
            if (preg_match('/^HTTP\/\S+\s+(\d+)/', $header, $matches)) {
                $status = (int) $matches[1];
                break;
            }
        }
    }

    if ($responseBody === false) {
        respond_json(['error' => 'worker_request_failed'], 502);
    }

    http_response_code($status);
    echo $responseBody;
    exit;
}

function respond_json(array $payload, int $status = 200): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}


