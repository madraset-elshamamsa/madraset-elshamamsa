<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/security.php';
// No private roster or account data is embedded in this cacheable page shell.
$pageTitle = 'متابعة المخدومين | المدرسة الإلكترونية';
$libraryContainer = '';
$pageShortTitle = 'متابعة المخدومين';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <?php require $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="/elearning/css/elearning-staff.css?v=4">
    <meta name="robots" content="noindex, nofollow">
</head>

<body>
    <header><?php require $_SERVER['DOCUMENT_ROOT'] . '/common/top-navbar.php'; ?></header>
    <main>
        <?php require $_SERVER['DOCUMENT_ROOT'] . '/common/breadcrumb.php'; ?>
        <div class="container mt-2 mb-5">
            <h1 class="h2 fw-bold mb-3">فصلي</h1>
            <?php require __DIR__ . '/staff-view.php'; ?>
        </div>
    </main>
    <?php require $_SERVER['DOCUMENT_ROOT'] . '/common/footer.php'; ?>
    <?php require $_SERVER['DOCUMENT_ROOT'] . '/common/script-includes.php'; ?>
    <script src="/js/search-engine.js?v=2"></script>
    <script src="/elearning/js/elearning-staff.js?v=16"></script>
</body>

</html>
