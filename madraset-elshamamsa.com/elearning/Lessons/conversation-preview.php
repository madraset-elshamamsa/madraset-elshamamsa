<?php
// Database-free review. Keep the shared head and stylesheet order used by reader.php.
$skipCookie = true;
$fragmentPath = dirname(__DIR__, 3) . '/content/elearning/activities/conversation.html';
$lessonContent = is_file($fragmentPath) ? file_get_contents($fragmentPath) : false;
if ($lessonContent === false) {
    http_response_code(404);
    exit('Conversation preview content is unavailable.');
}
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <?php
    ob_start();
    require $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php';
    $previewHead = ob_get_clean();
    // A fresh local build's hash is not on the CDN until a separately approved release.
    if (is_file($_SERVER['DOCUMENT_ROOT'] . '/build/manifest.json')) {
        $previewHead = str_replace('https://assets.madraset-elshamamsa.com/static-js-css/', '/build/', $previewHead);
    }
    echo $previewHead;
    ?>
    <meta name="robots" content="noindex, nofollow">
    <title>كلمات للمحادثة | معاينة مدرسة الشمامسة</title>
    <link rel="stylesheet" href="/elearning/css/elearning.css?v=6">
    <link rel="stylesheet" href="/elearning/css/elearning-reader.css?v=7">
    <link rel="stylesheet" href="/elearning/css/elearning-conversation.css?v=1">
    <link rel="stylesheet" href="https://assets.madraset-elshamamsa.com/content/elearning/elearning-content.css">
</head>
<body>
    <main id="el-reader-wrap" class="el-reader-wrap" data-el-coptic-font="avva">
        <article class="el-lesson-content" id="el-lesson-content">
            <?php echo $lessonContent; /* Trusted repository fragment. */ ?>
        </article>
    </main>
    <script src="/elearning/js/elearning-device-preferences.js?v=1" defer></script>
    <script src="/elearning/js/elearning-exercise-feedback.js?v=1" defer></script>
    <script src="/elearning/js/elearning-conversation.js?v=2" defer></script>
</body>
</html>
