<?php if (!isset($metadata)) { http_response_code(404); return; } ?>
<!doctype html>
<html lang="ar" dir="rtl" data-mdb-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= pwa_escape($title) ?> | مدرسة الشمامسة</title>
    <link rel="icon" href="/apple-touch-icon.webp">
    <link rel="stylesheet" href="/css/mdb.rtl.min.css">
    <link rel="stylesheet" href="/pwa/reader.css">
    <script src="<?= pwa_escape(pwa_history_script()) ?>" defer></script>
    <script src="<?= pwa_escape(pwa_client_script()) ?>" defer></script>
    <?php foreach ($assets ?? [] as $path => $type): ?>
        <?php if ($type === 'script'): ?>
            <script src="<?= pwa_escape($path) ?>" defer crossorigin="anonymous"></script>
        <?php elseif ($type === 'style'): ?>
            <link rel="stylesheet" href="<?= pwa_escape($path) ?>" crossorigin="anonymous">
        <?php endif; ?>
    <?php endforeach; ?>
</head>
<body class="pwa-reader" data-reading-key="<?= pwa_escape($key ?? '/') ?>">
    <header class="sticky-top pwa-bar">
        <nav class="navbar container-fluid pwa-width d-flex align-items-center justify-content-between py-2" aria-label="التصفح بدون إنترنت">
            <a class="navbar-brand d-inline-flex align-items-center gap-2 m-0" href="/">
                <img src="/apple-touch-icon.webp" width="36" height="36" alt=""> مدرسة الشمامسة
            </a>
            <span data-pwa-menu hidden></span>
        </nav>
        <div data-pwa-connection hidden></div>
    </header>
    <main class="container-fluid pwa-width pwa-content py-4">
        <p class="alert alert-primary py-2 mb-4 small" data-pwa-check-time hidden>دي نسخة من الصفحة بتاريخ <!--pwa-checked--></p>
        <?= $body ?>
    </main>
    <script type="application/json" id="pwa-copy"><?= $metadata ?></script>
</body>
</html>
