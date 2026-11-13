<?php
/**
 * Send an email via Resend.com HTTP API
 *
 * @param string|array $to      Recipient email (or array of emails)
 * @param string       $subject Subject line (UTF-8 OK)
 * @param string       $html    HTML body
 * @param string       $from    Sender address, e.g. "birthday@madraset-elshamamsa.com"
 * @param string|null  $replyTo Optional reply-to address
 *
 * @return bool true on success, false on error
 */
function resend_send($to, $subject, $html, $from = 'birthday@madraset-elshamamsa.com', $replyTo = null)
{
    require_once __DIR__ . '/../secrets_loader.php';

    $apiKey = site_secret('RESEND_API_KEY');
    if (!$apiKey) {
        error_log('Resend API key is not configured.');
        return false;
    }

    $payload = [
        'from' => $from,
        'to' => (array) $to,
        'subject' => $subject,
        'html' => $html,
    ];
    if ($replyTo) {
        $payload['reply_to'] = $replyTo;
    }

    $ch = curl_init('https://api.resend.com/emails');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_USERAGENT => 'MadrasetElShamamsa/1.0',
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . $apiKey,
            'Content-Type: application/json',
        ],
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($payload),
    ]);

    $response = curl_exec($ch);
    $status = (int) curl_getinfo($ch)['http_code'];
    curl_close($ch);

    $data = is_string($response) ? json_decode($response, true) : null;
    $accepted = $status >= 200 && $status < 300
        && is_string($data['id'] ?? null) && trim($data['id']) !== '';
    if (!$accepted) {
        error_log('Resend send failed (HTTP ' . $status . ').');
    }
    return $accepted;
}
