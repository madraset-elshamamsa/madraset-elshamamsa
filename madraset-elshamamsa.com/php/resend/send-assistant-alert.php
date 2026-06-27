<?php
require_once __DIR__ . '/../secrets_loader.php';
require_once __DIR__ . '/send-mail.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'method_not_allowed']);
    exit;
}

$configuredSecret = site_secret('ASSISTANT_ALERT_WEBHOOK_SECRET');
$requestSecret = $_SERVER['HTTP_X_ASSISTANT_ALERT_SECRET'] ?? '';

if (!$configuredSecret || !hash_equals($configuredSecret, $requestSecret)) {
    http_response_code(401);
    echo json_encode(['error' => 'invalid_secret']);
    exit;
}

$rawBody = file_get_contents('php://input');
$payload = json_decode($rawBody ?: '{}', true);
if (!is_array($payload)) {
    http_response_code(400);
    echo json_encode(['error' => 'invalid_json']);
    exit;
}

$defaultTo = site_secret('ASSISTANT_ALERT_EMAIL_TO');
$to = $payload['to'] ?? $defaultTo;
$subject = is_string($payload['subject'] ?? null)
    ? $payload['subject']
    : 'Assistant budget alert';
$alert = is_array($payload['alert'] ?? null) ? $payload['alert'] : [];

if (!$to) {
    http_response_code(400);
    echo json_encode(['error' => 'missing_recipient']);
    exit;
}

$metric = htmlspecialchars((string) ($alert['metric'] ?? 'unknown'), ENT_QUOTES, 'UTF-8');
$period = htmlspecialchars((string) ($alert['periodType'] ?? 'unknown'), ENT_QUOTES, 'UTF-8');
$periodKey = htmlspecialchars((string) ($alert['periodKey'] ?? 'unknown'), ENT_QUOTES, 'UTF-8');
$threshold = htmlspecialchars((string) ($alert['threshold'] ?? 'unknown'), ENT_QUOTES, 'UTF-8');
$value = htmlspecialchars((string) ($alert['value'] ?? 'unknown'), ENT_QUOTES, 'UTF-8');
$limit = htmlspecialchars((string) ($alert['limit'] ?? 'unknown'), ENT_QUOTES, 'UTF-8');

$html = <<<HTML
<h2>Assistant budget alert</h2>
<p>The assistant reached a configured budget threshold.</p>
<table>
  <tr><th align="left">Metric</th><td>{$metric}</td></tr>
  <tr><th align="left">Period</th><td>{$period}: {$periodKey}</td></tr>
  <tr><th align="left">Threshold</th><td>{$threshold}%</td></tr>
  <tr><th align="left">Current value</th><td>{$value}</td></tr>
  <tr><th align="left">Limit</th><td>{$limit}</td></tr>
</table>
HTML;

$sent = resend_send($to, $subject, $html, 'assistant@madraset-elshamamsa.com');
if (!$sent) {
    http_response_code(502);
    echo json_encode(['error' => 'send_failed']);
    exit;
}

echo json_encode(['ok' => true]);
