<?php
// Local, database-free preview of the exact fragment destined for the content CDN.
$fragmentPath = dirname(__DIR__, 3) . '/content/elearning/activities/alpha.html';
$lessonContent = is_file($fragmentPath) ? file_get_contents($fragmentPath) : false;
if ($lessonContent === false) {
    http_response_code(404);
    exit('Alpha preview content is unavailable.');
}
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>نكتشف حرف ألفا | مدرسة الشمامسة</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap">
    <link rel="stylesheet" href="/elearning/css/elearning-reader.css?v=7">
    <link rel="stylesheet" href="https://assets.madraset-elshamamsa.com/content/elearning/elearning-content.css">
    <link rel="stylesheet" href="/elearning/css/elearning-alpha.css?v=1">
</head>
<body>
    <main class="el-reader-wrap" data-el-coptic-font="avva">
        <article class="el-lesson-content" id="el-lesson-content">
            <?php echo $lessonContent; /* trusted repository fragment */ ?>
        </article>
    </main>
    <script src="/elearning/js/elearning-device-preferences.js?v=1" defer></script>
    <script src="/elearning/js/elearning-exercise-feedback.js?v=1" defer></script>
    <script src="/elearning/js/elearning-alpha.js?v=2" defer></script>
</body>
</html>
