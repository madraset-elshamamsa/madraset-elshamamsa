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
    <link rel="stylesheet" href="/elearning/css/elearning-home.css?v=5" />
</head>

<body class="el-home-page">

    <header>
        <?php require($_SERVER['DOCUMENT_ROOT'] . "/common/top-navbar.php"); ?>
    </header>

    <main>
        <!-- Start breadcrumb -->
        <?php require($_SERVER['DOCUMENT_ROOT'] . "/common/breadcrumb.php"); ?>
        <!-- End breadcrumb -->


        <div class="container home-container mt-3 mb-5">
            <?php require __DIR__ . '/Dashboard/learning-home.php'; ?>
            <section class="home-school-news mt-4" aria-label="أخبار المدرسة">
                <h2 class="h6" id="home-news-title" hidden><i class="fas fa-bullhorn me-2" aria-hidden="true"></i> من أخبار المدرسة</h2>
                <?php include($_SERVER['DOCUMENT_ROOT'] . '/common/announcement.php'); ?>
            </section>
            <section id="home-contact" aria-label="كلّمنا">
                <?php $stringForContactUs = 'إيه رأيك في رحلة التعلّم والمناهج؟ إيه اللي يساعدك تتعلّم وتستمتع أكتر؟'; include $_SERVER['DOCUMENT_ROOT'] . '/common/contact-us-form.php'; ?>
            </section>
        </div>



    </main>

    <?php require($_SERVER['DOCUMENT_ROOT'] . "/common/footer.php"); ?>

    <!-- SCRIPTS -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/script-includes.php'; ?>
    <script src="https://madraset-elshamamsa.com/js/validate-forms.js"></script>
    <script src="/elearning/js/elearning-api.js?v=1"></script>

    <script src="/elearning/js/elearning-quiz-history.js?v=4"></script>
    <script src="/elearning/js/elearning-staff.js?v=1"></script>
    <script src="/elearning/js/learner-preferences.js?v=1"></script>
    <script src="/elearning/js/elearning-home.js?v=4"></script>
    <script src="/elearning/js/elearning-dashboard.js?v=4"></script>
    <script src="/elearning/js/elearning-search.js?v=5"></script>
</body>

</html>
