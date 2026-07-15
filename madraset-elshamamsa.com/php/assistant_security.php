<?php

const ASSISTANT_ANON_COOKIE = 'ask_zico_actor';
const ASSISTANT_VERIFIED_COOKIE = 'ask_zico_verified';
const ASSISTANT_ANON_COOKIE_TTL = 15552000;
const ASSISTANT_VERIFIED_COOKIE_TTL = 1800;

function assistant_base64url_encode(string $value): string
{
    return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
}

function assistant_base64url_decode(string $value): ?string
{
    $padding = strlen($value) % 4;
    if ($padding !== 0) {
        $value .= str_repeat('=', 4 - $padding);
    }
    $decoded = base64_decode(strtr($value, '-_', '+/'), true);
    return $decoded === false ? null : $decoded;
}

function assistant_build_signed_cookie(string $value, int $expiresAt, string $secret): string
{
    $payload = assistant_base64url_encode($value) . '.' . $expiresAt;
    $signature = assistant_base64url_encode(hash_hmac('sha256', $payload, $secret, true));
    return 'v1.' . $payload . '.' . $signature;
}

function assistant_parse_signed_cookie(?string $cookie, string $secret, ?int $now = null): ?string
{
    if (!$cookie || $secret === '') {
        return null;
    }
    $parts = explode('.', $cookie);
    if (count($parts) !== 4 || $parts[0] !== 'v1' || !ctype_digit($parts[2])) {
        return null;
    }
    $expiresAt = (int) $parts[2];
    if ($expiresAt < ($now ?? time())) {
        return null;
    }
    $payload = $parts[1] . '.' . $parts[2];
    $expected = assistant_base64url_encode(hash_hmac('sha256', $payload, $secret, true));
    if (!hash_equals($expected, $parts[3])) {
        return null;
    }
    $value = assistant_base64url_decode($parts[1]);
    return $value !== null && preg_match('/^[A-Za-z0-9_-]{12,128}$/', $value) ? $value : null;
}

function assistant_issue_signed_cookie(string $name, string $value, int $ttl, string $secret): void
{
    if (headers_sent()) {
        return;
    }
    $expiresAt = time() + $ttl;
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    setcookie($name, assistant_build_signed_cookie($value, $expiresAt, $secret), [
        'expires' => $expiresAt,
        'path' => '/',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function assistant_anonymous_id(array $cookies, string $secret): string
{
    $existing = assistant_parse_signed_cookie($cookies[ASSISTANT_ANON_COOKIE] ?? null, $secret);
    if ($existing !== null) {
        return $existing;
    }
    $value = assistant_base64url_encode(random_bytes(24));
    assistant_issue_signed_cookie(ASSISTANT_ANON_COOKIE, $value, ASSISTANT_ANON_COOKIE_TTL, $secret);
    return $value;
}

function assistant_actor_identity(?string $serverUserId, ?string $anonymousId, string $secret): string
{
    $kind = $serverUserId !== null && $serverUserId !== '' ? 'user' : 'anon';
    $value = $kind === 'user' ? $serverUserId : (string) $anonymousId;
    return $kind . ':' . assistant_base64url_encode(hash_hmac('sha256', $kind . ':' . $value, $secret, true));
}

function assistant_ip_in_cidr(string $ip, string $cidr): bool
{
    [$network, $bitsText] = array_pad(explode('/', trim($cidr), 2), 2, null);
    $ipBytes = @inet_pton($ip);
    $networkBytes = @inet_pton($network);
    if ($ipBytes === false || $networkBytes === false || strlen($ipBytes) !== strlen($networkBytes)) {
        return false;
    }
    $maxBits = strlen($ipBytes) * 8;
    $bits = $bitsText === null ? $maxBits : (int) $bitsText;
    if ($bits < 0 || $bits > $maxBits) {
        return false;
    }
    $wholeBytes = intdiv($bits, 8);
    $remainingBits = $bits % 8;
    if ($wholeBytes > 0 && substr($ipBytes, 0, $wholeBytes) !== substr($networkBytes, 0, $wholeBytes)) {
        return false;
    }
    if ($remainingBits === 0) {
        return true;
    }
    $mask = (0xff << (8 - $remainingBits)) & 0xff;
    return (ord($ipBytes[$wholeBytes]) & $mask) === (ord($networkBytes[$wholeBytes]) & $mask);
}

function assistant_resolve_client_ip(array $server, array $trustedProxyCidrs): ?string
{
    $remote = trim((string) ($server['REMOTE_ADDR'] ?? ''));
    if (!filter_var($remote, FILTER_VALIDATE_IP)) {
        return null;
    }
    $trusted = false;
    foreach ($trustedProxyCidrs as $cidr) {
        if (assistant_ip_in_cidr($remote, (string) $cidr)) {
            $trusted = true;
            break;
        }
    }
    if ($trusted) {
        $forwarded = trim((string) ($server['HTTP_CF_CONNECTING_IP'] ?? ''));
        return filter_var($forwarded, FILTER_VALIDATE_IP) ? $forwarded : null;
    }
    return $remote;
}

function assistant_network_identity(string $ip, string $secret): string
{
    $bytes = @inet_pton($ip);
    if ($bytes === false) {
        throw new InvalidArgumentException('invalid client IP');
    }
    $networkBytes = strlen($bytes) === 16 ? substr($bytes, 0, 8) : $bytes;
    return 'net:' . assistant_base64url_encode(hash_hmac('sha256', $networkBytes, $secret, true));
}

function assistant_parse_trusted_proxy_cidrs(string $configured): array
{
    return array_values(array_filter(array_map('trim', explode(',', $configured))));
}

function assistant_has_verified_challenge(array $cookies, string $secret): bool
{
    return assistant_parse_signed_cookie($cookies[ASSISTANT_VERIFIED_COOKIE] ?? null, $secret) !== null;
}

function assistant_mark_challenge_verified(string $secret): void
{
    assistant_issue_signed_cookie(
        ASSISTANT_VERIFIED_COOKIE,
        assistant_base64url_encode(random_bytes(18)),
        ASSISTANT_VERIFIED_COOKIE_TTL,
        $secret
    );
}

function assistant_turnstile_result_is_valid(array $result, string $expectedHostname, string $expectedAction): bool
{
    return ($result['success'] ?? false) === true
        && hash_equals($expectedHostname, (string) ($result['hostname'] ?? ''))
        && hash_equals($expectedAction, (string) ($result['action'] ?? ''));
}
function assistant_validate_turnstile(
    string $token,
    string $secret,
    string $expectedHostname,
    string $expectedAction,
    ?string $clientIp = null
): bool {
    if ($token === '' || $secret === '' || !function_exists('curl_init')) {
        return false;
    }
    $payload = ['secret' => $secret, 'response' => $token];
    if ($clientIp !== null) {
        $payload['remoteip'] = $clientIp;
    }
    $ch = curl_init('https://challenges.cloudflare.com/turnstile/v0/siteverify');
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query($payload),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 10,
    ]);
    $body = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);
    if (!is_string($body) || $status !== 200) {
        return false;
    }
    $result = json_decode($body, true);
    return is_array($result)
        && assistant_turnstile_result_is_valid($result, $expectedHostname, $expectedAction);
}
