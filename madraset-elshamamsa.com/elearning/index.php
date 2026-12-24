<?php require("elearning-start.php"); ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- Start Generic parts -->
    <?php require $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = "المدرسة الإلكترونية | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";

    // For breadcrumb
    $libraryContainer = ""; // Top level of eLearning
    $pageShortTitle = "المدرسة الإلكترونية";
    $pageDescription = "اتعلّم مناهج طقس وألحان الكنيسة و لغتها القبطية online من مرحلة حضانة لحد ثانوي.";
    ?>

    <title><?php echo $pageTitle; ?></title>
    <meta property="og:title" content="<?php echo $pageTitle; ?>" />
    <meta name="keywords" content="تعليم الطقس, تعليم ألحان, تعليم القبطي, المدرسة الإلكترونية, شمامسة">
    <meta name="description" content="<?php echo $pageDescription; ?>">
    <meta property="og:description" content="<?php echo $pageDescription; ?> ">

    <!-- URL -->
    <meta property="og:url" content="https://madraset-elshamamsa.com/elearning/" />
    <!-- Image -->
    <meta property="og:image" content="https://madraset-elshamamsa.com/apple-touch-icon.png" />

    <link rel="stylesheet" href="https://madraset-elshamamsa.com/elearning/css/elearning.css?v=6" />
    <link rel="stylesheet" href="/elearning/css/elearning-home.css?v=14" />
    <link rel="stylesheet" href="https://assets.madraset-elshamamsa.com/content/elearning/elearning-content.css" />
    <link rel="stylesheet" href="/elearning/css/elearning-staff.css?v=4" />
    <link rel="stylesheet" href="/css/home-v2.css?v=2" />
    <link rel="stylesheet" href="/elearning/css/elearning-home-v2.css?v=1" />
</head>

<?php $homeArt = "https://assets.madraset-elshamamsa.com/images/home/v2/"; ?>
<body class="el-home-page home-v2">

    <header>
        <?php require($_SERVER['DOCUMENT_ROOT'] . "/common/top-navbar.php"); ?>
    </header>

    <main>
        <!-- Start breadcrumb -->
        <?php require($_SERVER['DOCUMENT_ROOT'] . "/common/breadcrumb.php"); ?>
        <!-- End breadcrumb -->
        <?php include($_SERVER['DOCUMENT_ROOT'] . '/common/announcement.php'); ?>

        <div class="container home-container mt-3 mb-5">
            <?php require __DIR__ . '/Dashboard/learning-home.php'; ?>
            <section id="home-contact" class="h2-contact" aria-label="كلّمنا">
                <img class="h2-contact-kid" src="<?php echo $homeArt; ?>cast-mina.webp?v=1" alt="" width="217" height="589" loading="lazy">
                <?php $stringForContactUs = 'إيه رأيك في رحلة التعلّم والمناهج؟ إيه اللي يساعدك تتعلّم وتستمتع أكتر؟'; include $_SERVER['DOCUMENT_ROOT'] . '/common/contact-us-form.php'; ?>
            </section>
        </div>



    </main>

    <div class="h2-footer">
        <svg class="h2-foot-hills" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true"><path d="M0 0 H1440 V40 C 1100 110, 800 20, 480 70 S 120 60, 0 90Z"/></svg>
        <?php require($_SERVER['DOCUMENT_ROOT'] . "/common/footer.php"); ?>
    </div>

    <!-- SCRIPTS -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/script-includes.php'; ?>
    <script src="https://madraset-elshamamsa.com/js/validate-forms.js?v=<?php echo @filemtime($_SERVER['DOCUMENT_ROOT'] . '/js/validate-forms.js'); ?>"></script>
    <script src="/elearning/js/elearning-api.js?v=2"></script>

    <script src="/elearning/js/elearning-enrollment.js?v=2"></script>
    <script src="/elearning/js/elearning-achievement-share.js?v=1"></script>
    <script src="/elearning/js/elearning-quiz-history.js?v=9"></script>
    <script src="/js/search-engine.js?v=2"></script>
    <script src="/elearning/js/elearning-staff.js?v=16"></script>
    <script src="/elearning/js/elearning-device-preferences.js?v=1"></script>
    <script src="/elearning/js/learner-preferences.js?v=3"></script>
    <script src="/elearning/js/elearning-home.js?v=12"></script>
    <script src="/elearning/js/elearning-dashboard.js?v=9"></script>
    <script src="/elearning/js/elearning-search.js?v=8"></script>
</body>

</html>
