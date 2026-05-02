<?php

function site_secret($key, $default = null)
{
    static $secrets = null;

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
