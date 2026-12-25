<?php
/**
 * Limits how many contact messages one network can send.
 *
 * Counts live in temporary files named by a keyed hash, so no address is
 * stored. Any problem with counting lets the message through: losing a real
 * message is worse than receiving an extra one.
 */
require_once __DIR__ . '/assistant_security.php';
require_once __DIR__ . '/secrets_loader.php';

// Mobile and church networks share one address, so keep these generous.
const CONTACT_LIMIT_PER_HOUR = 10;
const CONTACT_LIMIT_PER_DAY = 30;

// Same Cloudflare ranges as chatbot/ask-zico-message.php.
const CONTACT_TRUSTED_PROXY_CIDRS = '173.245.48.0/20,103.21.244.0/22,103.22.200.0/22,103.31.4.0/22,141.101.64.0/18,108.162.192.0/18,190.93.240.0/20,188.114.96.0/20,197.234.240.0/22,198.41.128.0/17,162.158.0.0/15,104.16.0.0/13,104.24.0.0/14,172.64.0.0/13,131.0.72.0/22,2400:cb00::/32,2606:4700::/32,2803:f800::/32,2405:b500::/32,2405:8100::/32,2a06:98c0::/29,2c0f:f248::/32';

function contact_limit_network_key(array $server): ?string
{
    $secret = (string) site_secret('ASSISTANT_IDENTITY_SECRET', '');
    $proxies = (string) site_secret('ASSISTANT_TRUSTED_PROXY_CIDRS', CONTACT_TRUSTED_PROXY_CIDRS);
    $ip = assistant_resolve_client_ip($server, assistant_parse_trusted_proxy_cidrs($proxies));
    if ($secret === '' || $ip === null) {
        return null;
    }
    return hash('sha256', assistant_network_identity($ip, $secret));
}

function contact_limit_remove_expired(string $directory, int $now): void
{
    foreach (glob($directory . '/*.json') ?: [] as $file) {
        if ((int) @filemtime($file) < $now - 86400) {
            @unlink($file);
        }
    }
}

/** Records one message. Returns false when the network is over its limit. */
function contact_limit_allows(string $key, string $directory, int $now): bool
{
    if (!is_dir($directory) && !@mkdir($directory, 0700, true) && !is_dir($directory)) {
        error_log('Contact form limit: cannot create the counter directory');
        return true;
    }
    if (random_int(1, 50) === 1) {
        contact_limit_remove_expired($directory, $now);
    }

    $handle = @fopen($directory . '/' . $key . '.json', 'c+');
    if ($handle === false || !flock($handle, LOCK_EX)) {
        error_log('Contact form limit: cannot open a counter file');
        return true;
    }

    $saved = json_decode((string) stream_get_contents($handle), true);
    $times = array_values(array_filter(is_array($saved) ? $saved : [], function ($time) use ($now) {
        return is_int($time) && $time > $now - 86400;
    }));
    $lastHour = array_filter($times, function ($time) use ($now) {
        return $time > $now - 3600;
    });
    $allowed = count($times) < CONTACT_LIMIT_PER_DAY && count($lastHour) < CONTACT_LIMIT_PER_HOUR;

    if ($allowed) {
        $times[] = $now;
        ftruncate($handle, 0);
        rewind($handle);
        fwrite($handle, json_encode($times));
    }
    fclose($handle);
    return $allowed;
}
