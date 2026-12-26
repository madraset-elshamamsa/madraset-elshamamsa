<?php include("php/wa3za-start.php"); ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- Start Generic parts -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = "وعظات | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";

    // For breadcrumb
    $libraryContainer = ""; // Nesting level 1
    $pageShortTitle = "وعظات"; // Nesting level 2
    ?>

    <title><?php echo $pageTitle; ?></title>
    <meta property="og:title" content="<?php echo $pageTitle; ?>" />

    <meta name="keywords" content="مكتبة الوعظات، وعظات مسيحية، وعظات كنيسة السيدة العذراء بالدقي، 
        وعظات أسبوع الآلام، وعظات البسخة، وعظات نهضة السيدة العذراء، وعظات مكتوبة، برنامج فتح كلام">

    <?php $pageDescription = "كلمات منفعة في مختلف المناسبات و المواضيع 🎙️ هنا نقدر نسمعها و نقرا ملخصها 👂";
    echo '<meta name="description" content="' . $pageDescription . '">'; ?>
    <meta property="og:description" content="<?php echo $pageDescription; ?> ">

    <!-- URL -->
    <meta property="og:url" content="https://madraset-elshamamsa.com/articles/html/Wa3zat.php" />

    <!-- Image -->
    <meta property="og:image" content="https://assets.madraset-elshamamsa.com/images/Podium.jpg" />

    <link href="https://cdn.datatables.net/1.10.23/css/jquery.dataTables.min.css" rel="stylesheet">


    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/library-v2-head.php'; ?>
</head>

<body class="home-v2 lib-v2 lv-grown">

    <header>
        <?php
        $librarySearchShortcut = true;
        require $_SERVER['DOCUMENT_ROOT'] . '/common/top-navbar.php';
        ?>
    </header>

    <main class="lib-wa3zat">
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
                    <!--
                    <div class="row text-center my-3">
                        <div class="col-12 col-md-4 mb-4 mb-md-0">
                            <div class="shadow-3-strong d-flex align-items-center justify-content-center mx-auto rounded-circle bg-danger" style="width: 60px; height: 60px;">
                                <i class="fas fa-users fa-lg text-white"></i>
                            </div>
                            <h5 class="mt-3">خدّام مختلفين</h5>
                        </div>
                        <div class="col-12 col-md-4 mb-4 mb-md-0">
                            <div class="shadow-3-strong d-flex align-items-center justify-content-center mx-auto rounded-circle bg-danger" style="width: 60px; height: 60px;">
                                <i class="fas fa-list fa-lg text-white"></i>
                            </div>
                            <h5 class="mt-3">ملخّص مكتوب</h5>
                        </div>

                        <div class="col-12 col-md-4 mb-4 mb-md-0">
                            <div class="shadow-3-strong d-flex align-items-center justify-content-center mx-auto rounded-circle bg-danger" style="width: 60px; height: 60px;">
                                <i class="fas fa-download fa-lg text-white"></i>
                            </div>
                            <h5 class="mt-3">تحميل الوعظات</h5>
                        </div>
                    </div>
                    -->
                    <!-- Start Cartoons search -->
                    <ul class="nav md-pills pills-primary d-flex justify-content-center text-center">
                        <li class="nav-item">
                            <a class="nav-link text-reset" data-article-search-shortcut href="?q=<?= rawurlencode('درس كتاب') ?>">
                                <span style="font-size:35px">
                                    📖
                                </span>
                                <br> درس كتاب</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-reset" data-article-search-shortcut href="?q=<?= rawurlencode('تأمل') ?>">
                                <span style="font-size:35px">
                                    😉
                                </span>
                                <br> تأمل</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-reset" data-article-search-shortcut href="?q=<?= rawurlencode('موضوع عملي') ?>">
                                <span style="font-size:35px">
                                    👉
                                </span>
                                <br> موضوع عملي</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-reset" data-article-search-shortcut href="?q=<?= rawurlencode('كنسيات') ?>">
                                <span style="font-size:35px">
                                    ⛪
                                </span>
                                <br> كنسيات</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-reset" data-article-search-shortcut href="?q=<?= rawurlencode('عقيدة') ?>">
                                <span style="font-size:35px">
                                    💡
                                </span>
                                <br> عقيدة</a>
                        </li>
                    </ul>
                    <!-- End Cartoons search -->
                    <!-- Start categories search -->
                    <ul class="nav md-pills pills-primary d-flex justify-content-center text-center">
                        <?php while ($rowEntry = $resultWa3ez->fetch_assoc()) {
                            echo '
                            <li class="nav-item">
                                <a class="nav-link text-reset chip" data-article-search-shortcut href="?q=' . rawurlencode($rowEntry["Wa3ez"]) . '">
                                ' . $rowEntry["Wa3ez"] . '</a>
                            </li>
                            ';
                        }
                        ?>
                    </ul>
                    <!-- End categories search -->
                </div>
                <!-- Start Promo Section -->
                <div class="alert alert-warning container text-large text-center rounded" role="alert">
                    <i class="fab fa-soundcloud fa-lg me-2"></i>
                    تقدر تسمع الوعظات على
                    <a href="https://soundcloud.com/shamamsa-mef" class="alert-link">
                        قناة المدرسة على SoundCloud
                    </a>
                </div>
                <!-- End Promo Section -->
            </div>
        </section>
        <!-- End title and description -->
        <!-- Start 'Recommended' -->
        <div class="container bg-light py-3 my-3">
            <h2 class="fw-light">وعظات لازم تسمعها</h2>
            <?php
            echo '<div class="row row-cols-1 row-cols-md-3 gx-0 card-group">';
            $i = 0;
            while ($rowEntry = $resultRecommended->fetch_assoc()) {
                // Display vertical column
                require($_SERVER['DOCUMENT_ROOT'] . "/cards/wa3za-nav-entry.php");
                $i++;
                if ($i == 3)
                    break;
            }
            echo '</div>';
            ?>
        </div>
        <!-- End 'Recommended' -->

        <section class="container mt-3">
            <?php require $_SERVER['DOCUMENT_ROOT'] . '/common/library-search.php'; ?>

            <!-- Start Recent section -->
            <?php
            if ($showRecentArticle == true) {
                echo '
                    <div data-article-library-featured class="container bg-light py-3 my-5">
                        <h2 class="fw-light">وعظة جديدة</h2>
                            <div class="card p-2 bg-white">';
                $rowEntry = $rowRecentArticle;
                include($_SERVER['DOCUMENT_ROOT'] . "/cards/wa3zaEntry.php");
                $showRecentArticle = false; // no need to show it again in the next section
                echo '
                                </div>
                        </div>';
            }
            ?>
            <!-- End Recent section -->

            <div data-article-library-browse="وعظة" dir="ltr" class="card p-3 mb-5">
                <table dir="rtl" class="table-lg w-100" id="articleTable">
                    <thead class="d-none">
                        <tr><th>الموضوع</th></tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($rowEntry = $resultArticles->fetch_assoc()) {
                            $searchRecord = $encodeLibrarySearchRecord([
                                'id' => (string) $rowEntry['Wa3zaID'],
                                'title' => $rowEntry['Wa3zaTitle'],
                                'url' => $rowEntry['URL'],
                                'metadata' => $rowEntry['Category'] ?? '',
                                'keywords' => ($rowEntry['Tags'] ?? '') . ' ' . ($rowEntry['Wa3ez'] ?? ''),
                                'preview' => $rowEntry['Summary'] ?? '',
                            ]);
                            echo '<tr data-library-record="' . $searchRecord . '"><td class="border-top border-bottom py-4">';
                            include $_SERVER['DOCUMENT_ROOT'] . '/cards/wa3zaEntry.php';
                            echo '</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Start Contact Us Section -->
        <div class="h2-contact">
            <img class="h2-contact-kid" src="https://assets.madraset-elshamamsa.com/images/library/v2/cast-andrew.webp?v=1" alt="" loading="lazy">
        <?php
        $stringForContactUs = "إيه رأيك في المكتبة دي و طريقة اختيار و تلخيص الوعظات؟ هل سمعت كلمة منفعة مفيدة و جميلة؟ هل الملخص ساعدك تفتكر النقاط الرئيسية في الوعظة؟ ...";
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