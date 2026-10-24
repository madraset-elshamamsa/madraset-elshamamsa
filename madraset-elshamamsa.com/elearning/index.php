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
</head>

<body>

    <header>
        <?php require($_SERVER['DOCUMENT_ROOT'] . "/common/top-navbar.php"); ?>
    </header>

    <main>
        <!-- Start breadcrumb -->
        <?php require($_SERVER['DOCUMENT_ROOT'] . "/common/breadcrumb.php"); ?>
        <!-- End breadcrumb -->
        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/announcement.php"); ?>

        <div class="container el-main-surface mt-2 mb-5">

            <!-- Start Dashboard Hero Section -->
            <section class="mb-4">
                <div class="el-hero py-5 px-3">

                    <!-- Logged-out state -->
                    <div id="el-hero-logged-out" style="display: none;">
                        <div class="fw-light mb-3 h1">أهلاً بك في المدرسة الإلكترونية</div>
                        <p class="lead mb-4"><?php echo $pageDescription; ?></p>
                        <a href="https://madraset-elshamamsa.com/login.php" class="btn btn-light btn-lg text-primary">
                            <i class="fas fa-sign-in-alt mx-2"></i>
                            سجّل دخولك عشان تبدأ
                        </a>
                    </div>

                    <!-- Logged-in state (hidden by default; hydrated via JS) -->
                    <div id="el-hero-logged-in" style="display: none;">
                        <div class="fw-light mb-3 h1">
                            أهلاً بك يا <span id="el-user-name"></span> 👋
                        </div>
                        <p class="lead mb-0" id="el-hero-summary"></p>
                    </div>

                    <!-- Skeleton Loader -->
                    <div id="el-hero-skeleton">
                        <div class="spinner-border text-light" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>

                </div>
            </section>
            <!-- End Dashboard Hero Section -->

            <?php require "Dashboard/gamification-panel.php"; ?>

            <!-- Start "Continue Learning" Widget (Most Critical Block) -->
            <section class="mb-5" id="el-resume-section" style="display: none;">
                <div class="card bg-light border-0 shadow-sm">
                    <div class="card-body p-4 row align-items-center">
                        <div class="col-12 col-md-3 mb-3 mb-md-0 text-center text-md-start">
                            <img id="el-resume-img" src="" alt="Lesson Thumbnail" class="img-fluid rounded"
                                style="max-height: 120px;" />
                        </div>
                        <div class="col-12 col-md-6 text-center text-md-start">
                            <h2 class="h5 text-primary mb-1">
                                <i class="fas fa-play-circle mx-2"></i>
                                كمّل المنهج من مكان ما وقفت
                            </h2>
                            <h3 class="h4 mb-1" id="el-resume-course"></h3>
                            <p class="text-muted mb-0"><small id="el-resume-school"></small> - <span
                                    id="el-resume-lesson"></span></p>
                        </div>
                        <div class="col-12 col-md-3 text-center text-md-start mt-3 mt-md-0">
                            <a id="el-resume-btn" href="#" class="btn btn-primary btn-lg">
                                كمّل الدرس
                                <i class="fas fa-arrow-left mx-2 text-white"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </section>
            <!-- End "Continue Learning" Widget -->
            <?php require "Dashboard/quiz-history-panel.php"; ?>
            <?php require "Dashboard/staff-panel.php"; ?>

            <section class="mb-4" id="el-lesson-search" aria-labelledby="el-lesson-search-heading">
                <h2 class="h4 mb-3" id="el-lesson-search-heading">ابحث عن درس</h2>
                <div role="search">
                    <label class="visually-hidden" for="el-lesson-search-input">اسم الدرس أو كلمات من ملخصه</label>
                    <input class="form-control form-control-lg w-100 text-start" id="el-lesson-search-input" name="q" type="search" dir="rtl"
                        maxlength="100" autocomplete="off" aria-controls="el-lesson-search-results"
                        aria-describedby="el-lesson-search-status" placeholder="بتدوّر على إيه؟">
                </div>
                <p class="small mt-3 mb-2" id="el-lesson-search-status" role="status" aria-live="polite">اكتب اسم الدرس أو كلمات من ملخصه.</p>
                <button class="btn btn-outline-secondary btn-lg mb-3" type="button" data-search-retry hidden>حاول البحث تاني</button>
                <ul class="list-unstyled mb-3" id="el-lesson-search-results" aria-label="نتائج البحث عن الدروس"></ul>
                <nav data-search-pagination aria-label="صفحات نتائج البحث" hidden>
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                    <button class="btn btn-outline-secondary btn-lg" type="button" data-search-prev>السابق</button>
                    <span data-search-page></span>
                    <button class="btn btn-outline-secondary btn-lg" type="button" data-search-next>التالي</button>
                    </div>
                </nav>
                <noscript><p>فعّل JavaScript للبحث، أو افتح المدرسة والمنهج من القائمة التالية.</p></noscript>
            </section>

            <!-- Start Schools Catalog -->
            <section class="py-3">
                <div class="divider-new">
                    <h2 class="text-center mx-3 fw-light">المدارس</h2>
                </div>

                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 mt-2">
                    <?php foreach ($schools as $school): ?>
                        <div class="col">
                            <?php require "Dashboard/school-card.php"; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
            <!-- End Schools Catalog -->

        </div>

        <!-- Start Contact Us Section -->
        <?php
        $stringForContactUs = "إيه رأيك في نظام المدرسة الإلكترونية؟ هل بيساعدك تتعلّم بصورة أفضل؟ ...";
        require $_SERVER['DOCUMENT_ROOT'] . '/common/contact-us-form.php';
        ?>
        <!-- End Contact Us Section-->

    </main>

    <?php require($_SERVER['DOCUMENT_ROOT'] . "/common/footer.php"); ?>

    <!-- SCRIPTS -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/script-includes.php'; ?>
    <script src="https://madraset-elshamamsa.com/js/validate-forms.js"></script>
    <script src="/elearning/js/elearning-api.js?v=1"></script>

    <script src="/elearning/js/elearning-quiz-history.js?v=2"></script>
    <script src="/elearning/js/elearning-staff.js?v=1"></script>
    <script src="/elearning/js/elearning-dashboard.js?v=3"></script>
    <script src="/elearning/js/elearning-search.js?v=2"></script>
</body>

</html>
