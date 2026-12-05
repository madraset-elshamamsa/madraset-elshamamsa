<?php include "php/landing-page-start.php"; ?>
<?php include $_SERVER['DOCUMENT_ROOT'] . "/common/library-store.php"; ?>
<?php
$pwaProjectHome = empty($pwaRenderingPublicCopy) && ($_SERVER['HTTP_X_PWA_NAVIGATION'] ?? '') === '1'
    && parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) === '/';
if ($pwaProjectHome) {
    require_once __DIR__ . '/pwa/reading-copy.php';
    ob_start();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- Start Generic parts -->
    <?php include 'common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = "الصفحة الرئيسية | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";
    echo '<title>' . $pageTitle . '</title>';
    ?>
    <meta name="keywords" content="مدرسة الشمامسة،
        منهج طقس الكنيسة، تعليم اللغة القبطية، مكتبة ألحان الكنيسة، كنيسة السيدة العذراء بالدقي">
    <meta name="description" content="مدرسة شمامسة مار إفرام السرياني بكنيسة العدرا الدقي ...
        هدفنا تعليم شمامستنا و شعبنا من مختلف الأعمار الاستمتاع بصلوات الكنيسة .. بطقسها و لغتها القبطية و ألحانها.
    ادخل على صفحتنا عشان تشوف مناهجنا و كتبنا و دروسنا لكل المراحل العمرية.">

    <style>
        /* Keep the launch screen styled before the app bundle is ready. */
        #pwa-launch-screen {
            position: fixed;
            inset: 0;
            z-index: 1100;
            display: grid;
            place-items: center;
            background: #4673a2;
        }

        #pwa-launch-screen img {
            width: min(84vw, 84vh);
            height: auto;
        }

        #post-of-the-day-ad {
            margin-top: 110px;
        }

        .animation {
            -webkit-animation-duration: 1s;
            animation-duration: 1s;
            -webkit-animation-fill-mode: both;
            animation-fill-mode: both;
        }

        @media (prefers-reduced-motion) {
            .animation {
                -webkit-transition: none !important;
                transition: none !important;
                -webkit-animation: unset !important;
                animation: unset !important
            }
        }

        @-webkit-keyframes pulse {
            0% {
                -webkit-transform: scaleX(1);
                transform: scaleX(1)
            }

            50% {
                -webkit-transform: scale3d(1.05, 1.05, 1.05);
                transform: scale3d(1.05, 1.05, 1.05)
            }

            to {
                -webkit-transform: scaleX(1);
                transform: scaleX(1)
            }
        }

        @keyframes pulse {
            0% {
                -webkit-transform: scaleX(1);
                transform: scaleX(1)
            }

            50% {
                -webkit-transform: scale3d(1.05, 1.05, 1.05);
                transform: scale3d(1.05, 1.05, 1.05)
            }

            to {
                -webkit-transform: scaleX(1);
                transform: scaleX(1)
            }
        }

        .pulse {
            -webkit-animation-name: pulse;
            animation-name: pulse;
            /* EAS */
            animation-iteration-count: infinite;
            animation-duration: 2s;
        }

        @font-face {
            font-family: 'CopticFont';
            src: url('https://assets.madraset-elshamamsa.com/fonts/Avva_Shenouda/Avva_Shenouda.ttf') format('truetype'),
                url('https://assets.madraset-elshamamsa.com/fonts/Avva_Shenouda/avva_shenouda-webfont.woff2') format('woff2'),
                url('https://assets.madraset-elshamamsa.com/fonts/Avva_Shenouda/avva_shenouda-webfont.woff') format('woff');
            /*unicode-range: U+0-10FFFF;*/
        }

        .coptic-text {
            font-family: 'CopticFont';
            direction: ltr;
        }
    </style>

</head>

<body>
    <template id="pwa-launch-template">
        <div id="pwa-launch-screen" aria-hidden="true">
            <img src="https://assets.madraset-elshamamsa.com/images/icons/icon-512x512.png" alt="" width="512" height="512">
        </div>
    </template>
    <script>
        (() => {
            const launchUrl = new URL(location.href);
            if (launchUrl.searchParams.get('pwa_launch') !== '1') return;

            launchUrl.searchParams.delete('pwa_launch');
            history.replaceState(history.state, '', launchUrl);

            const isAndroid = navigator.userAgentData?.platform === 'Android'
                || /\bAndroid\b/.test(navigator.userAgent);
            if (!isAndroid || !matchMedia('(display-mode: standalone)').matches) return;

            const screen = document.getElementById('pwa-launch-template').content.firstElementChild.cloneNode(true);
            document.body.prepend(screen);

            const timeout = setTimeout(dismiss, 2500);
            function dismiss() {
                clearTimeout(timeout);
                screen.remove();
            }

            const pageReady = new Promise(resolve => {
                document.addEventListener('DOMContentLoaded', resolve, { once: true });
            });
            // Give the decoded logo a brief moment on screen, even when the page loads quickly.
            const logoShown = screen.querySelector('img').decode().then(
                () => new Promise(resolve => setTimeout(resolve, 250))
            );
            Promise.all([pageReady, logoShown]).then(dismiss, dismiss);
        })();
    </script>
    <header>
        <?php include("common/top-navbar.php"); ?>
    </header>

    <main>
        <!-- Start Post of the day banner -->
        <div id="post-of-the-day-ad" class="container px-0 alert alert-light py-0">
            <a class="text-reset btn btn-block bg-light" href="https://madraset-elshamamsa.com/page-of-the-day.php">
                <strong>
                    <span id="fetch-post-of-the-day"></span>
                </strong>
                <br>
                <span class="small">مع آية و سنكسار و سؤال اليوم</span>
            </a>
        </div>
        <!-- End Post of the day banner -->

        <?php include("common/announcement.php"); ?>

        <!-- Start Hero Section -->
        <section class="container card mt-3">
            <div class="row ps-0">
                <div
                    class="col-12 col-sm-10 offset-sm-1 col-md-6 offset-md-0 px-0 d-flex align-items-center justify-content-center">
                    <div class="bg-image rounded hover-overlay ripple" data-mdb-ripple-color="light">

                        <img src="https://assets.madraset-elshamamsa.com/images/hero-image-md.webp"
                            alt="صورة أبونا يشوع تيمور مع المخدومين في حصة طقس" class="w-100" />

                        <div class="mask" style="background-color: rgba(251, 251, 251, 0.2)"></div>

                        <div class="shape shape-left shape-fluid-y svg-shim text-white d-none d-md-inline">
                            <svg viewBox="0 0 112 690" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M0 0h62.759v172C38.62 384 112 517 112 517v173H0V0z" fill="currentColor"></path>
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-10 offset-sm-1 offset-md-0 col-md-6 my-3">
                    <div class="d-flex justify-content-center align-items-center h-100">
                        <div>
                            <h2 class="d-none d-lg-block text-text-dark-blue">مدرسة شمامسة مار أفرام السرياني</h2>
                            <h5 class="d-lg-none text-text-dark-blue">مدرسة شمامسة مار أفرام السرياني</h5>
                            <h5 class="d-none d-lg-block fw-light">كنيسة السيدة العذراء بالدقي</h5>
                            <h6 class="d-lg-none fw-light">كنيسة السيدة العذراء بالدقي</h6>


                            <p class="my-3 my-md-4">
                                <span class="badge bg-primary-soft animation pulse">صلّي .. سبّح .. استمتع</span>
                                <br>
                                <span class="lead fw-normal">
                                    مدرسة و مكتبة إلكترونية هدفها خدمة شمامسة و شعب الكنيسة من كل الأعمار عشان نستمتع
                                    بكل
                                    حاجة
                                    كنيستنا الرائعة بتقدّمها لنا
                                </span>
                            </p>
                            <p>
                                🎁 <span class="typed-element"></span>
                            </p>
                            <div class="me-3">
                                <button class="btn btn-block p-3 btn-success bg-gradient rounded-pill lift-landkit "
                                    onclick='document.getElementById("categoriesSection").scrollIntoView();'>
                                    <span class="h6 fw-bold text-white">أقدر
                                        أتعلّم
                                        إيه؟</span></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End Hero Section -->

        <!-- Start Category Navigation Section -->
        <section class="container my-5 py-5 card shadow-2-strong" id="categoriesSection">
            <div class="divider-new">
                <h4 class="text-center mx-3"><strong>تحب تتعلّم إيه؟</strong></h4>
            </div>

            <div class="row">
                <div class="col-12 col-lg-10 offset-lg-1">
                    <p class="fw-normal lead mx-auto mb-4">
                        بتعشق ألحان الكنيسة؟ ولا تحب تفهم الطقس أو تتعلّم قبطي؟ أحسن وقت ليك و انت بتقرا الكتاب المقدس و
                        تستمتع
                        بآياته؟ بتحب تشوف كارتون أو تسمع وعظات؟ ولا تقرا كتب و
                        مقالات؟
                        <br>
                        اختار اللي يناسبك و ابدأ الرحلة
                        😊
                    </p>
                </div>
            </div>

            <!-- Vertical navbar for categories and horizontal nav tabs for libraries  -->
            <div class="row">
                <!-- Start vertical navbar for categories -->
                <div class="col-3">
                    <!-- Tab navs -->
                    <div class="nav flex-column nav-pills text-center" id="v-pills-tab" role="tablist"
                        aria-orientation="vertical">
                        <a data-mdb-pill-init class="nav-link active" id="v-pills-al7an-tab" data-mdb-toggle="pill"
                            href="#v-pills-al7an" role="tab" aria-controls="v-pills-al7an" aria-selected="true">
                            <i class="fas fa-headphones fa-lg d-block my-2"></i>
                            <span>ألحان</span>
                        </a>
                        <a data-mdb-pill-init class="nav-link" id="v-pills-3olom-tab" data-mdb-toggle="pill"
                            href="#v-pills-3olom" role="tab" aria-controls="v-pills-3olom" aria-selected="false">
                            <i class="fas fa-church fa-lg d-block my-2"></i>
                            <span>علوم كنسية</span>
                        </a>
                        <a data-mdb-pill-init class="nav-link" id="v-pills-bible-tab" data-mdb-toggle="pill"
                            href="#v-pills-bible" role="tab" aria-controls="v-pills-bible" aria-selected="false">
                            <i class="fas fa-bible fa-lg d-block my-2"></i>
                            <span>كتاب مقدس</span>
                        </a>
                        <a data-mdb-pill-init class="nav-link" id="v-pills-library-tab" data-mdb-toggle="pill"
                            href="#v-pills-library" role="tab" aria-controls="v-pills-library" aria-selected="false">
                            <i class="fas fa-bookmark fa-lg d-block my-2"></i>
                            <span>المكتبة</span>
                        </a>
                    </div>
                    <!-- Tab navs -->
                </div>
                <!-- End vertical navbar for categories -->

                <!-- Start horizontal nav tabs for libraries -->
                <div class="col-9 px-0">
                    <!-- Tab content -->
                    <div class="tab-content" id="v-pills-tabContent">

                        <!-- Start Al7an category tab -->
                        <div class="tab-pane fade show active" id="v-pills-al7an" role="tabpanel"
                            aria-labelledby="v-pills-al7an-tab">
                            <!-- Tabs navs -->
                            <ul class="nav nav-tabs nav-justified mb-3" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a data-mdb-pill-init class="nav-link active" id="maktabetElAl7anLink"
                                        data-mdb-toggle="tab" href="#maktabetElAl7anTab" role="tab"
                                        aria-controls="maktabetElAl7anTab" aria-selected="true">
                                        <i class="fas fa-music fa-lg d-block my-2"></i>
                                        <span>مكتبة الألحان</span>
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a data-mdb-pill-init class="nav-link" id="ta2amolatAl7anLink" data-mdb-toggle="tab"
                                        href="#ta2amolatAl7anTab" role="tab" aria-controls="ta2amolatAl7anTab"
                                        aria-selected="false">
                                        <i class="fas fa-lightbulb fa-lg d-block my-2"></i>
                                        <span>تأملات في الألحان</span>
                                    </a>
                                </li>
                            </ul>
                            <!-- Tabs navs -->

                            <!-- Tabs content -->
                            <div class="tab-content mx-auto px-lg-5 px-3">
                                <div class="tab-pane fade show active" id="maktabetElAl7anTab" role="tabpanel"
                                    aria-labelledby="maktabetElAl7anLink">
                                    <p class="lead">
                                        <?php echo $librariesDescription["al7an"] ?>
                                    </p>
                                    <ul class="list-unstyled">
                                        <?php
                                        foreach ($librariesDescription["al7an-details"] as $line) {
                                            echo '
                                        <li>
                                            <span class="badge badge-rounded-circle bg-success-soft">
                                                <i class="fa fa-check"></i>
                                            </span>
                                            ' . $line . '
                                        </li>';
                                        }
                                        ?>
                                    </ul>

                                    <a href="https://madraset-elshamamsa.com/al7an"
                                        class="btn btn-secondary btn-rounded btn-block btn-lg lift-landkit">
                                        إلى مكتبة الألحان</a>
                                </div>
                                <div class="tab-pane fade" id="ta2amolatAl7anTab" role="tabpanel"
                                    aria-labelledby="ta2amolatAl7anLink">
                                    <p class="lead">
                                        <?php echo $librariesDescription["ta2amolat"] ?>
                                    </p>
                                    <ul class="list-unstyled">
                                        <?php
                                        foreach ($librariesDescription["ta2amolat-details"] as $line) {
                                            echo '
                                        <li>
                                            <span class="badge badge-rounded-circle bg-success-soft">
                                                <i class="fa fa-check"></i>
                                            </span>
                                            ' . $line . '
                                        </li>';
                                        }
                                        ?>
                                    </ul>

                                    <a href="https://madraset-elshamamsa.com/articles/html/Al7an.php"
                                        class="btn btn-secondary btn-rounded btn-block btn-lg lift-landkit">
                                        إلى مكتبة تأملات الألحان</a>
                                </div>
                            </div>
                            <!-- Tabs content -->
                        </div>
                        <!-- End Al7an category tab -->

                        <!-- Start 3olom category tab -->
                        <div class="tab-pane fade" id="v-pills-3olom" role="tabpanel"
                            aria-labelledby="v-pills-3olom-tab">
                            <!-- Tabs navs -->
                            <ul class="nav nav-tabs nav-justified mb-3" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a data-mdb-pill-init class="nav-link active" id="taqsLink" data-mdb-toggle="tab"
                                        href="#taqsTab" role="tab" aria-controls="taqsTab" aria-selected="true">
                                        <i class="fas fa-list-ul fa-lg d-block my-2"></i>
                                        <span>طقس</span>
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a data-mdb-pill-init class="nav-link" id="copticLink" data-mdb-toggle="tab"
                                        href="#copticTab" role="tab" aria-controls="copticTab" aria-selected="false">
                                        <i class="fas fa-key fa-lg d-block my-2"></i>
                                        <span>قبطي</span>
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a data-mdb-pill-init class="nav-link" id="tari5Link" data-mdb-toggle="tab"
                                        href="#tari5Tab" role="tab" aria-controls="tari5Tab" aria-selected="true">
                                        <i class="fas fa-history fa-lg d-block my-2"></i>
                                        <span>تاريخ كنيسة</span>
                                    </a>
                                </li>
                            </ul>
                            <!-- Tabs navs -->

                            <!-- Tabs content -->
                            <div class="tab-content mx-auto px-lg-5 px-3">
                                <div class="tab-pane fade show active" id="taqsTab" role="tabpanel"
                                    aria-labelledby="taqsLink">
                                    <p class="lead">
                                        <?php echo $librariesDescription["taqs"] ?>
                                    </p>
                                    <ul class="list-unstyled">
                                        <?php
                                        foreach ($librariesDescription["taqs-details"] as $line) {
                                            echo '
                                        <li>
                                            <span class="badge badge-rounded-circle bg-success-soft">
                                                <i class="fa fa-check"></i>
                                            </span>
                                            ' . $line . '
                                        </li>';
                                        }
                                        ?>
                                    </ul>

                                    <a href="https://madraset-elshamamsa.com/articles/html/Taqs.php"
                                        class="btn btn-secondary btn-rounded btn-block btn-lg lift-landkit">
                                        إلى مكتبة الطقس</a>

                                </div>
                                <div class="tab-pane fade" id="copticTab" role="tabpanel" aria-labelledby="copticLink">
                                    <p class="lead">
                                        <?php echo $librariesDescription["coptic"] ?>
                                    </p>
                                    <ul class="list-unstyled">
                                        <?php
                                        foreach ($librariesDescription["coptic-details"] as $line) {
                                            echo '
                                        <li>
                                            <span class="badge badge-rounded-circle bg-success-soft">
                                                <i class="fa fa-check"></i>
                                            </span>
                                            ' . $line . '
                                        </li>';
                                        }
                                        ?>
                                    </ul>

                                    <a href="https://madraset-elshamamsa.com/articles/html/Coptic.php"
                                        class="btn btn-secondary btn-rounded btn-block btn-lg lift-landkit">
                                        إلى مكتبة القبطي</a>

                                </div>
                                <div class="tab-pane fade" id="tari5Tab" role="tabpanel" aria-labelledby="tari5Link">
                                    <p class="lead">
                                        <?php echo $librariesDescription["tari5"] ?>
                                    </p>
                                    <ul class="list-unstyled">
                                        <?php
                                        foreach ($librariesDescription["tari5-details"] as $line) {
                                            echo '
                                        <li>
                                            <span class="badge badge-rounded-circle bg-success-soft">
                                                <i class="fa fa-check"></i>
                                            </span>
                                            ' . $line . '
                                        </li>';
                                        }
                                        ?>
                                    </ul>

                                    <a href="https://madraset-elshamamsa.com/articles/html/Tari5Kenisa.php"
                                        class="btn btn-secondary btn-rounded btn-block btn-lg lift-landkit">
                                        إلى مكتبة تاريخ الكنيسة</a>
                                </div>

                            </div>
                            <!-- Tabs content -->
                        </div>
                        <!-- End 3olom category tab -->

                        <!-- Start bible category tab -->
                        <div class="tab-pane fade" id="v-pills-bible" role="tabpanel"
                            aria-labelledby="v-pills-bible-tab">
                            <!-- Tabs navs -->
                            <ul class="nav nav-tabs nav-justified mb-3" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a data-mdb-pill-init class="nav-link active" id="bibleSummaryLink"
                                        data-mdb-toggle="tab" href="#bibleSummaryTab" role="tab"
                                        aria-controls="bibleSummaryTab" aria-selected="true">
                                        <i class="fas fa-book-reader fa-lg d-block my-2"></i>
                                        <span>ملخص الكتاب المقدس</span>
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a data-mdb-pill-init class="nav-link" id="bibleVersesLink" data-mdb-toggle="tab"
                                        href="#bibleVersesTab" role="tab" aria-controls="bibleVersesTab"
                                        aria-selected="false">
                                        <i class="fas fa-praying-hands fa-lg d-block my-2"></i>
                                        <span>تأملات على الآيات</span>
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a data-mdb-pill-init class="nav-link" id="bibleCartoonLink" data-mdb-toggle="tab"
                                        href="#bibleCartoonTab" role="tab" aria-controls="bibleCartoonTab"
                                        aria-selected="false">
                                        <i class="fas fa-video fa-lg d-block my-2"></i>
                                        <span>كارتون الكتاب المقدس</span>
                                    </a>
                                </li>
                            </ul>
                            <!-- Tabs navs -->

                            <!-- Tabs content -->
                            <div class="tab-content mx-auto px-lg-5 px-3">
                                <div class="tab-pane fade show active" id="bibleSummaryTab" role="tabpanel"
                                    aria-labelledby="bibleSummaryLink">
                                    <p class="lead">
                                        <?php echo $librariesDescription["bible"] ?>
                                    </p>
                                    <ul class="list-unstyled">
                                        <?php
                                        foreach ($librariesDescription["bible-details"] as $line) {
                                            echo '
                                        <li>
                                            <span class="badge badge-rounded-circle bg-success-soft">
                                                <i class="fa fa-check"></i>
                                            </span>
                                            ' . $line . '
                                        </li>';
                                        }
                                        ?>
                                    </ul>

                                    <a href="https://madraset-elshamamsa.com/articles/html/bibleSummary.php"
                                        class="btn btn-secondary btn-rounded btn-block btn-lg lift-landkit">
                                        إلى مكتبة ملخص الكتاب المقدس</a>

                                </div>
                                <div class="tab-pane fade" id="bibleVersesTab" role="tabpanel"
                                    aria-labelledby="bibleVersesLink">
                                    <p class="lead">
                                        <?php echo $librariesDescription["verses"] ?>
                                    </p>
                                    <ul class="list-unstyled">
                                        <?php
                                        foreach ($librariesDescription["verses-details"] as $line) {
                                            echo '
                                        <li>
                                            <span class="badge badge-rounded-circle bg-success-soft">
                                                <i class="fa fa-check"></i>
                                            </span>
                                            ' . $line . '
                                        </li>';
                                        }
                                        ?>
                                    </ul>

                                    <a href="https://madraset-elshamamsa.com/verseOfTheDay.php"
                                        class="btn btn-secondary btn-rounded btn-block btn-lg lift-landkit">
                                        إلى مكتبة الآيات</a>
                                </div>
                                <div class="tab-pane fade" id="bibleCartoonTab" role="tabpanel"
                                    aria-labelledby="bibleCartoonLink">
                                    <p class="lead">
                                        <?php echo $librariesDescription["cartoon"] ?>
                                    </p>
                                    <ul class="list-unstyled">
                                        <?php
                                        foreach ($librariesDescription["cartoon-details"] as $line) {
                                            echo '
                                        <li>
                                            <span class="badge badge-rounded-circle bg-success-soft">
                                                <i class="fa fa-check"></i>
                                            </span>
                                            ' . $line . '
                                        </li>';
                                        }
                                        ?>
                                    </ul>

                                    <a href="https://madraset-elshamamsa.com/articles/html/Cartoon.php"
                                        class="btn btn-secondary btn-rounded btn-block btn-lg lift-landkit">
                                        إلى مكتبة كارتون الكتاب المقدس</a>
                                </div>
                            </div>
                            <!-- Tabs content -->
                        </div>
                        <!-- End bible category tab -->

                        <!-- Start library category tab -->
                        <div class="tab-pane fade" id="v-pills-library" role="tabpanel"
                            aria-labelledby="v-pills-library-tab">
                            <!-- Tabs navs -->
                            <ul class="nav nav-tabs nav-justified mb-3" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a data-mdb-pill-init class="nav-link active" id="wa3zatLink" data-mdb-toggle="tab"
                                        href="#wa3zatTab" role="tab" aria-controls="wa3zatTab" aria-selected="true">
                                        <i class="fas fa-microphone fa-lg d-block my-2"></i>
                                        <span>وعظات</span>
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a data-mdb-pill-init class="nav-link" id="mola5asatLink" data-mdb-toggle="tab"
                                        href="#mola5asatTab" role="tab" aria-controls="mola5asatTab"
                                        aria-selected="false">
                                        <i class="fas fa-book fa-lg d-block my-2"></i>
                                        <span>كتب و مقالات</span>
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a data-mdb-pill-init class="nav-link" id="generalLink" data-mdb-toggle="tab"
                                        href="#generalTab" role="tab" aria-controls="generalTab" aria-selected="false">
                                        <i class="fas fa-glasses fa-lg d-block my-2"></i>
                                        <span>معلومات عامة</span>
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a data-mdb-pill-init class="nav-link" id="quoteLink" data-mdb-toggle="tab"
                                        href="#quoteTab" role="tab" aria-controls="quoteTab" aria-selected="true">
                                        <i class="fas fa-quote-right fa-lg d-block my-2"></i>
                                        <span>أقوال آباء</span>
                                    </a>
                                </li>
                            </ul>
                            <!-- Tabs navs -->

                            <!-- Tabs content -->
                            <div class="tab-content mx-auto px-lg-5 px-3">
                                <div class="tab-pane fade show active" id="wa3zatTab" role="tabpanel"
                                    aria-labelledby="wa3zatLink">
                                    <p class="lead">
                                        <?php echo $librariesDescription["wa3zat"] ?>
                                    </p>
                                    <ul class="list-unstyled">
                                        <?php
                                        foreach ($librariesDescription["wa3zat-details"] as $line) {
                                            echo '
                                        <li>
                                            <span class="badge badge-rounded-circle bg-success-soft">
                                                <i class="fa fa-check"></i>
                                            </span>
                                            ' . $line . '
                                        </li>';
                                        }
                                        ?>
                                    </ul>

                                    <a href="https://madraset-elshamamsa.com/articles/html/Wa3zat.php"
                                        class="btn btn-secondary btn-rounded btn-block btn-lg lift-landkit">
                                        إلى مكتبة الوعظات</a>
                                </div>
                                <div class="tab-pane fade" id="mola5asatTab" role="tabpanel"
                                    aria-labelledby="mola5asatLink">
                                    <p class="lead">
                                        <?php echo $librariesDescription["kotob"] ?>
                                    </p>
                                    <ul class="list-unstyled">
                                        <?php
                                        foreach ($librariesDescription["kotob-details"] as $line) {
                                            echo '
                                        <li>
                                            <span class="badge badge-rounded-circle bg-success-soft">
                                                <i class="fa fa-check"></i>
                                            </span>
                                            ' . $line . '
                                        </li>';
                                        }
                                        ?>
                                    </ul>

                                    <a href="https://madraset-elshamamsa.com/articles/html/Mola5asat.php"
                                        class="btn btn-secondary btn-rounded btn-block btn-lg lift-landkit">
                                        إلى مكتبة الكتب و المقالات</a>
                                </div>
                                <div class="tab-pane fade" id="generalTab" role="tabpanel"
                                    aria-labelledby="generalLink">
                                    <p class="lead">
                                        <?php echo $librariesDescription["general"] ?>
                                    </p>
                                    <ul class="list-unstyled">
                                        <?php
                                        foreach ($librariesDescription["general-details"] as $line) {
                                            echo '
                                        <li>
                                            <span class="badge badge-rounded-circle bg-success-soft">
                                                <i class="fa fa-check"></i>
                                            </span>
                                            ' . $line . '
                                        </li>';
                                        }
                                        ?>
                                    </ul>

                                    <a href="https://madraset-elshamamsa.com/articles/html/General.php"
                                        class="btn btn-secondary btn-rounded btn-block btn-lg lift-landkit">
                                        إلى مكتبة المعلومات العامة</a>
                                </div>
                                <div class="tab-pane fade" id="quoteTab" role="tabpanel" aria-labelledby="quoteLink">
                                    <p class="lead">
                                        <?php echo $librariesDescription["quotes"] ?>
                                    </p>
                                    <ul class="list-unstyled">
                                        <?php
                                        foreach ($librariesDescription["quotes-details"] as $line) {
                                            echo '
                                        <li>
                                            <span class="badge badge-rounded-circle bg-success-soft">
                                                <i class="fa fa-check"></i>
                                            </span>
                                            ' . $line . '
                                        </li>';
                                        }
                                        ?>
                                    </ul>

                                    <a href="https://madraset-elshamamsa.com/articles/html/AqwalAba2.php"
                                        class="btn btn-secondary btn-rounded btn-block btn-lg lift-landkit">
                                        إلى مكتبة أقوال الآباء</a>
                                </div>
                            </div>
                            <!-- Tabs content -->
                        </div>
                        <!-- End library category tab -->

                    </div>
                    <!-- Tab content -->
                </div>
                <!-- End horizontal nav tabs for libraries -->
            </div>
        </section>
        <!-- End Category Navigation Section -->

        <!-- Start New articles Section -->
        <section class="container my-3 py-3 bg-light" id="fetch-new-articles">
        </section>
        <!-- End New articles Section -->

        <!-- Start About Us Section -->
        <section class="container my-5 py-5 card bg-light-grey">
            <div class="divider-new">
                <h4 class="text-center mx-3"><strong>عن المدرسة</strong></h4>
            </div>
            <div class="row align-items-center">
                <div class="col-12 col-md-6 mb-3">
                    <div class="bg-image hover-overlay ripple shadow-1-strong rounded" data-mdb-ripple-color="light">
                        <img class="img-fluid w-100"
                            data-lazysrc="https://assets.madraset-elshamamsa.com/images/MadrasaTeam.jpg" src=""
                            alt="صورة لمجموعة من خدّام المدرسة في حفلة البداية سنة 2016">
                        <div class="mask" style="background-color: rgba(251, 251, 251, 0.2)"></div>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <ul class="list-unstyled text-large text-dark">
                        <li class="mb-3">
                            <i class="fas fa-users me-2 text-nav"></i>
                            إحنا مجموعة من الخدام من شباب و شابات كنيسة العدرا الدقي
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-hands-helping me-2 text-nav"></i>
                            بدأت خدمتنا في سبتمبر 2016 بمباركة و تشجيع كهنة و خدّام كنيستنا
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-bullseye me-2 text-nav"></i>
                            هدفنا تعليم ولادنا و بناتنا من الصغر (من مرحلة حضانة) يستمتعوا بصلوات الكنيسة
                        </li>
                    </ul>
                    <a href="https://madraset-elshamamsa.com/Aboutus.php"
                        class="btn btn-secondary btn-rounded btn-block btn-lg lift-landkit">
                        معلومات أكتر عن المدرسة</a>

                    <ul class="list-unstyled text-large text-dark mt-5">
                        <li class="mb-3">
                            <i class="fas fa-grin-beam me-2 text-nav"></i>
                            مناهجنا مكتوبة بلغة سهلة و بالصور عشان تسهّل القراية و توصّل المعلومة
                        </li>
                    </ul>
                    <a href="https://madraset-elshamamsa.com/manhag/Books.php"
                        class="btn btn-dark bg-dark-blue btn-rounded btn-block btn-lg lift-landkit">
                        <span class="fw-bold"> تحميل كتب المدرسة</span></a>

                </div>
            </div>
        </section>
        <!-- End About Us Section -->

        <?php include 'php/benefit-support.php'; ?>

        <!-- Start Contact Us Section -->
        <?php
        $stringForContactUs = "يهمنا نعرف رأيك في الموقع و المدرسة عموماً ...";
        include 'common/contact-us-form.php'; ?>
        <!-- End Contact Us Section-->
    </main>

    <div>
        <?php include("common/footer.php"); ?>
    </div>

    <!-- SCRIPTS -->
    <script type="module" src="https://madraset-elshamamsa.com/js/api/post-of-the-day.js"></script>
    <script type="module" src="https://madraset-elshamamsa.com/js/api/new-articles-summary.js"></script>
    <?php include 'common/script-includes.php'; ?>
    <!--<script type="module">
        import { userLoggedIn } from 'https://madraset-elshamamsa.com/js/api/users.js';
        console.log(userLoggedIn);
    </script>-->
    <script src="https://madraset-elshamamsa.com/js/validate-forms.js?v=<?php echo @filemtime($_SERVER['DOCUMENT_ROOT'] . '/js/validate-forms.js'); ?>"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/typed.js/2.0.12/typed.min.js"></script>

    <script>
        var typed = new Typed('.typed-element', {
            strings: [
                'مناسب للأجهزة المختلفة',
                'طريقة كتابة بسيطة لجميع الأعمار',
                'معظمه من خدام وشمامسة كنيستنا',
                'موقع حي (يتم تحديثه باستمرار)'
            ],
            typeSpeed: 80,
            startDelay: 500,
            backSpeed: 20,
            shuffle: false,
            backDelay: 1500,
            loop: true
        });

        // Reload images async
        function ReLoadImages() {
            $('img[data-lazysrc]').each(function () {
                //* set the img src from data-src
                $(this).attr('src', $(this).attr('data-lazysrc'));
            });
        }

        document.addEventListener('readystatechange', event => {
            if (event.target.readyState === "interactive") { //or at "complete" if you want it to execute in the most last state of window.
                ReLoadImages();
            }
        });
    </script>

</body>

</html>
<?php if ($pwaProjectHome) { echo pwa_publish_home_projection(ob_get_clean()); } ?>
