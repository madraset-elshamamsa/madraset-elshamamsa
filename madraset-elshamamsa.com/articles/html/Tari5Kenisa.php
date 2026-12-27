<?php include("php/tari5-start.php"); ?>
<?php include $_SERVER['DOCUMENT_ROOT'] . "/common/library-store.php"; ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- Start Generic parts -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = "تاريخ كنيسة | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";

    // For breadcrumb
    $libraryContainer = ""; // Nesting level 1
    $pageShortTitle = "تاريخ كنيسة"; // Nesting level 2
    ?>

    <title><?php echo $pageTitle; ?></title>
    <meta property="og:title" content="<?php echo $pageTitle; ?>" />

    <meta name="keywords"
        content="تاريخ الكنيسة، تاريخ الكنيسة الأرثوذكسية، إيمان الكنيسة الأرثوذكسية، تاريخ المجامع المسكونية، أهم الأحداث في تاريخ الكنيسة، أبطال إيمان الكنيسة المصرية">

    <?php $pageDescription = $librariesDescription["tari5"];
    echo '<meta name="description" content="' . $pageDescription . '">'; ?>
    <meta property="og:description" content="<?php echo $pageDescription; ?> ">

    <!-- URL -->
    <meta property="og:url" content="https://madraset-elshamamsa.com/articles/html/Tari5Kenisa.php" />

    <!-- Image -->
    <meta property="og:image"
        content="https://assets.madraset-elshamamsa.com/images/articles/Tari5Kenisa/Kenisty.jpg" />

    <link href="https://cdn.datatables.net/1.10.23/css/jquery.dataTables.min.css" rel="stylesheet">

    <style>

        /** Animations **/
        .animation {
            -webkit-animation-duration: 4s;
            animation-duration: 4s;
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
                -webkit-transform: scale3d(1.1, 1.1, 1.1);
                transform: scale3d(1.1, 1.1, 1.1)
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
                -webkit-transform: scale3d(1.1, 1.1, 1.1);
                transform: scale3d(1.1, 1.1, 1.1)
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
            animation-duration: 4s;
        }

        @keyframes rotateVertical {
            0% {
                transform: rotate(0);
            }

            80%,
            100% {
                transform: rotate(360deg);
            }
        }

        .rotateVertical {
            animation: rotateVertical 8s linear infinite;
        }

        .ma3loma-nav .nav-link:hover {
            background-color: #eeeeee;
        }
    </style>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/library-v2-head.php'; ?>
</head>

<body class="home-v2 lib-v2 lv-grown">

    <header>
        <?php
        $librarySearchShortcut = true;
        require $_SERVER['DOCUMENT_ROOT'] . '/common/top-navbar.php';
        ?>
    </header>

    <main class="lib-tari5">
        <!-- Start breadcrumb -->
        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/breadcrumb.php"); ?>
        <!-- End breadcrumb -->
        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/announcement.php"); ?>

        <!-- Start title and description -->
        <section class="container card lv-hero mt-1 mb-2">
            <div class="divider-new">
                <h1 class="text-center mx-3 fw-light"><?php echo $pageShortTitle; ?></h1>
                <span class="h2-age"><i class="fas fa-child-reaching" aria-hidden="true"></i>إعدادي و أكبر</span>
            </div>
            <div class="row">
                <div class="col-12 col-lg-10 offset-lg-1">
                    <p class="lead fw-normal text-center">
                        <?php echo $pageDescription; ?>
                    </p>
                </div>
                <!-- Start Cartoons search -->
                <ul class="nav md-pills pills-primary d-flex justify-content-center text-center ma3loma-nav">
                    <li class="nav-item">
                        <a class="nav-link text-reset" data-article-search-shortcut href="?q=<?= rawurlencode('المجامع') ?>">
                            <div style="font-size:35px" class="pulse m-0 p-0">
                                📖
                            </div>
                            مجامع
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-reset" data-article-search-shortcut href="?q=<?= rawurlencode('قديسين') ?>">
                            <span style="font-size:35px">
                                👑
                            </span>
                            <br> قديسين</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-reset" data-article-search-shortcut href="?q=<?= rawurlencode('ملخصات') ?>">
                            <div style="font-size:35px" class="pulse m-0 p-0">
                                💡
                            </div>
                            ملخصات
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-reset" data-article-search-shortcut href="?q=<?= rawurlencode('أبطال الإيمان') ?>">
                            <div style="font-size:35px" class="rotateVertical">
                                🛡️
                            </div>
                            أبطال الإيمان
                        </a>
                    </li>
                </ul>
                <!-- End Cartoons search -->
            </div>
            <div class="alert alert-secondary container text-large mt-3" role="alert">
                <i class="fas fa-history me-2"></i>
                تقدر تلاقي معلومات تاريخية (عن الكنيسة و القديسين)
                <u>
                    <a href="https://madraset-elshamamsa.com/articles/html/General.php?q=معلومة تاريخية"
                        class="text-dark">
                        هنا
                    </a>
                </u>
            </div>
        </section>
        <!-- End title and description -->

        <!-- Start 'Recommended' -->
        <section class="container bg-light py-3 my-3">
            <h2 class="fw-light">معلومات لازم تقراها</h2>
            <?php
            echo '<div class="row row-cols-1 row-cols-md-3 gx-0 card-group">';
            $i = 0;
            while ($rowEntry = $resultRecommended->fetch_assoc()) {
                // Display vertical column
                require($_SERVER['DOCUMENT_ROOT'] . "/cards/tari5-nav-entry.php");
                $i++;
                if ($i == 3)
                    break;
            }
            echo '</div>';
            ?>
        </section>
        <!-- End 'Recommended' -->

        <section class="container mt-3">
            <?php require $_SERVER['DOCUMENT_ROOT'] . '/common/library-search.php'; ?>

            <!-- Start Recent section -->
            <?php
            if ($showRecentArticle == true) {
                echo '
                    <section data-article-library-featured class="container bg-light py-3 my-5">
                        <h2 class="fw-light">معلومة جديدة</h2>
                        <div class="card p-2 bg-white">';
                $rowEntry = $rowRecentArticle;
                include($_SERVER['DOCUMENT_ROOT'] . "/cards/tari5Entry.php");
                $showRecentArticle = false; // no need to show it again in the next section
                echo '
                        </div>
                    </section>';
            }
            ?>
            <!-- End Recent section -->

            <div data-article-library-browse="معلومة" dir="ltr" class="card p-3 mb-5">
                <table dir="rtl" class="table-lg w-100" id="articleTable">
                    <thead class="d-none">
                        <tr><th>الموضوع</th></tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($rowEntry = $resultArticles->fetch_assoc()) {
                            $searchRecord = $encodeLibrarySearchRecord([
                                'id' => (string) $rowEntry['ID'],
                                'title' => $rowEntry['Title'],
                                'url' => $rowEntry['URL'],
                                'metadata' => $rowEntry['Category'] ?? '',
                                'keywords' => $rowEntry['Tags'] ?? '',
                                'preview' => $rowEntry['Summary'] ?? '',
                            ]);
                            echo '<tr data-library-record="' . $searchRecord . '"><td class="border-top border-bottom py-4">';
                            include $_SERVER['DOCUMENT_ROOT'] . '/cards/tari5Entry.php';
                            echo '</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Start Contact Us Section -->
        <div class="h2-contact">
            <img class="h2-contact-kid" src="https://assets.madraset-elshamamsa.com/images/library/v2/cast-baba.webp?v=1" alt="" loading="lazy">
        <?php
        $stringForContactUs = "إيه رأيك في فكرة المكتبة دي و اختيار المواضيع و الأبطال؟ هل ساعدتك تعرف أكتر تاريخ كنيستنا وعقيدتها و تفخر بأبطالها اللي حافظوا لنا على الإيمان المستقيم؟";
        include $_SERVER['DOCUMENT_ROOT'] . '/common/contact-us-form.php'; ?>
        </div>
        </div>
        <!-- End Contact Us Section-->

    </main>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/library-v2-footer.php'; ?>

    <!-- SCRIPTS -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/script-includes.php'; ?>
    <script src="https://madraset-elshamamsa.com/js/validate-forms.js?v=<?php echo @filemtime($_SERVER['DOCUMENT_ROOT'] . '/js/validate-forms.js'); ?>"></script>
    <script src="/js/search-engine.js?v=2"></script>

    <!-- MDBootstrap Datatables  -->
    <script src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>

    <script type="module" src="/js/article-library-search.js"></script>

</body>

</html>