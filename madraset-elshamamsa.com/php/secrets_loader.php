<?php

function site_secret($key, $default = null)
{
    static $secrets = null;

    $preferEnv = getenv('SECRETS_ENV_PRECEDENCE');
    if ($preferEnv !== false && in_array(strtolower($preferEnv), ['1', 'true', 'yes', 'on'], true)) {
        $value = getenv($key);
        if ($value !== false && $value !== '') {
            return $value;
        }
    }

    if ($secrets === null) {
        $secretsPath = __DIR__ . '/secrets.php';
        $loadedSecrets = is_file($secretsPath) ? require $secretsPath : [];
        $secrets = is_array($loadedSecrets) ? $loadedSecrets : [];
    }

    if (array_key_exists($key, $secrets)) {
        return $secrets[$key];
    }

    $value = getenv($key);
    if ($value !== false && $value !== '') {
        return $value;
    }

    return $default;
}
