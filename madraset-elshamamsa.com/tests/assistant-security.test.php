<?php
require_once __DIR__ . '/../php/assistant_security.php';

function expect_true($condition, string $message): void
{
    if (!$condition) {
        fwrite(STDERR, $message . PHP_EOL);
        exit(1);
    }
}

$key = 'unit-test-secret';
$expires = time() + 3600;
$cookie = assistant_build_signed_cookie('anon-identifier-123', $expires, $key);
$parsed = assistant_parse_signed_cookie($cookie, $key, time());
expect_true($parsed === 'anon-identifier-123', 'valid signed cookie must be accepted');
expect_true(assistant_parse_signed_cookie($cookie . 'x', $key, time()) === null, 'modified cookie must be rejected');
expect_true(assistant_parse_signed_cookie(assistant_build_signed_cookie('expired', time() - 1, $key), $key, time()) === null, 'expired cookie must be rejected');

$trustedServer = ['REMOTE_ADDR' => '173.245.48.10', 'HTTP_CF_CONNECTING_IP' => '203.0.113.25'];
$untrustedServer = ['REMOTE_ADDR' => '198.51.100.10', 'HTTP_CF_CONNECTING_IP' => '203.0.113.25'];
$trustedCidrs = ['173.245.48.0/20'];
expect_true(assistant_resolve_client_ip($trustedServer, $trustedCidrs) === '203.0.113.25', 'trusted Cloudflare proxy header must be used');
expect_true(assistant_resolve_client_ip($untrustedServer, $trustedCidrs) === '198.51.100.10', 'untrusted proxy header must be ignored');
expect_true(assistant_resolve_client_ip(['REMOTE_ADDR' => '173.245.48.10'], $trustedCidrs) === null, 'trusted proxy without a valid client header must fail closed');

$ipv6A = assistant_network_identity('2001:db8:abcd:1234:1111:2222:3333:4444', $key);
$ipv6B = assistant_network_identity('2001:db8:abcd:1234:aaaa:bbbb:cccc:dddd', $key);
expect_true($ipv6A === $ipv6B, 'IPv6 network identities must use a /64');
expect_true(strpos($ipv6A, '2001:db8') === false, 'raw IP must not appear in network identity');

$loggedIn = assistant_actor_identity('42', null, $key);
$anonymous = assistant_actor_identity(null, 'anon-identifier-123', $key);
expect_true(str_starts_with($loggedIn, 'user:'), 'logged-in identity must be server user based');
expect_true(str_starts_with($anonymous, 'anon:'), 'anonymous identity must use signed cookie value');
expect_true($loggedIn !== assistant_actor_identity('1', null, $key), 'different server users must not collide');

$turnstile = ['success' => true, 'hostname' => 'madraset-elshamamsa.com', 'action' => 'ask_zico'];
expect_true(assistant_turnstile_result_is_valid($turnstile, 'madraset-elshamamsa.com', 'ask_zico'), 'valid Turnstile result must be accepted');
expect_true(!assistant_turnstile_result_is_valid(['success' => false], 'madraset-elshamamsa.com', 'ask_zico'), 'invalid, expired, or replayed Turnstile tokens must be rejected');
expect_true(!assistant_turnstile_result_is_valid($turnstile, 'wrong.example', 'ask_zico'), 'wrong Turnstile hostname must be rejected');
expect_true(!assistant_turnstile_result_is_valid($turnstile, 'madraset-elshamamsa.com', 'wrong_action'), 'wrong Turnstile action must be rejected');
echo "assistant security tests passed\n";
