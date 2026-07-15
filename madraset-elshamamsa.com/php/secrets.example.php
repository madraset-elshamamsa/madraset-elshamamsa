<?php
/**
 * Copy this file to secrets.php on local machines and server.
 * Never commit secrets.php.
 */
return [
    'DB_HOST' => 'database_host',
    'DB_NAME' => 'database_name',
    'DB_USER' => 'database_user',
    'DB_PASS' => 'database_password',
    'ONESIGNAL_APP_ID' => 'public-onesignal-app-id',
    'ONESIGNAL_REST_API_KEY' => 'private-onesignal-rest-api-key',
    'RESEND_API_KEY' => 'private-resend-api-key',
    'ASSISTANT_ALERT_WEBHOOK_SECRET' => 'shared-worker-alert-secret',
    'ASSISTANT_ALERT_EMAIL_TO' => 'admin@example.com',
    'ASSISTANT_WORKER_BASE_URL' => 'http://localhost:8787',
    'ASSISTANT_PROXY_TOKEN' => 'private-proxy-token',
    'ASSISTANT_IDENTITY_SECRET' => 'random-32-byte-minimum-secret',
    'ASSISTANT_TURNSTILE_SITE_KEY' => 'public-turnstile-site-key',
    'ASSISTANT_TURNSTILE_SECRET_KEY' => 'private-turnstile-secret-key',
    'ASSISTANT_TURNSTILE_HOSTNAME' => 'madraset-elshamamsa.com',
    'ASSISTANT_BETA_ACCESS_TOKEN' => 'legacy-token-during-rollout-only',
];
