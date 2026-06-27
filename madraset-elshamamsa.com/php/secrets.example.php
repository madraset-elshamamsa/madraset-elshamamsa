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
    'ASSISTANT_BETA_ACCESS_TOKEN' => 'private-beta-token',
];
