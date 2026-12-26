<?php include("php/quote-start.php"); ?>
<?php include $_SERVER['DOCUMENT_ROOT'] . "/common/library-store.php"; ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- Start Generic parts -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = "أقوال آباء | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";

    // For breadcrumb
    $libraryContainer = ""; // Nesting level 1
    $pageShortTitle = "أقوال آباء"; // Nesting level 2
    ?>

    <title><?php echo $pageTitle; ?></title>
    <meta property="og:title" content="<?php echo $pageTitle; ?>" />

    <meta name="keywords" content="مكتبة أقوال الآباء، أقوال قديسين مسيحيين، أقوال آباء الكنيسة الأرثوذكسية">

    <?php $pageDescription = $librariesDescription["quotes"];
    echo '<meta name="description" content="' . $pageDescription . '">'; ?>
    <meta property="og:description" content="<?php echo $pageDescription; ?> ">

    <!-- URL -->
    <meta property="og:url" content="https://madraset-elshamamsa.com/articles/html/AqwalAba2.php" />

    <!-- Image -->
    <meta property="og:image"
        content="https://assets.madraset-elshamamsa.com/images/articles/AqwalAba2/QuotesLibrary.webp" />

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

    <main class="lib-quotes">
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
                    <!-- Start Cartoons search -->
                    <ul class="nav md-pills pills-primary d-flex justify-content-center text-center">
                        <li class="nav-item">
                            <a class="nav-link text-reset" data-article-search-shortcut href="?q=<?= rawurlencode('رجاء') ?>">
                                <span style="font-size:50px">
                                    😊
                                </span>
                                <br> رجاء</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-reset" data-article-search-shortcut href="?q=<?= rawurlencode('تأمل') ?>">
                                <span style="font-size:50px">
                                    😉
                                </span>
                                <br> تأمل</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-reset" data-article-search-shortcut href="?q=<?= rawurlencode('تسبيح') ?>">
                                <span style="font-size:50px">
                                    😄
                                </span>
                                <br> تسبيح</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-reset" data-article-search-shortcut href="?q=<?= rawurlencode('تعليم') ?>">
                                <span style="font-size:50px">
                                    🤓
                                </span>
                                <br> تعليم</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-reset" data-article-search-shortcut href="?q=<?= rawurlencode('توبة') ?>">
                                <span style="font-size:50px">
                                    😥
                                </span>
                                <br> توبة</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-reset" data-article-search-shortcut href="?q=<?= rawurlencode('صلاة') ?>">
                                <span style="font-size:50px">
                                    😇
                                </span>
                                <br> صلاة</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-reset" data-article-search-shortcut href="?q=<?= rawurlencode('خدمة') ?>">
                                <span style="font-size:50px">
                                    😍
                                </span>
                                <br> خدمة</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-reset" data-article-search-shortcut href="?q=<?= rawurlencode('وصية') ?>">
                                <span style="font-size:50px">
                                    😌
                                </span>
                                <br> وصية</a>
                        </li>
                    </ul>
                    <!-- End Cartoons search -->
                    <!-- Start categories search -->
                    <ul class="nav md-pills pills-primary d-flex justify-content-center text-center">
                        <?php while ($rowEntry = $resultWa3ez->fetch_assoc()) {
                            echo '
                            <li class="nav-item">
                                <a class="nav-link text-reset chip" data-article-search-shortcut href="?q=' . rawurlencode($rowEntry["Author"]) . '">
                                ' . $rowEntry["Author"] . '</a>
                            </li>
                            ';
                        }
                        ?>
                    </ul>
                    <!-- End categories search -->
                </div>
            </div>
        </section>
        <!-- End title and description -->

        <!-- Start quote of the day section -->
        <?php
        /*
        echo '
                <div class="container card py-3 my-5">
                    <h2 class="fw-light">قول اليوم</h2>
                        <div class="p-2">';
        $rowEntry = $rowDayQuote;
        include($_SERVER['DOCUMENT_ROOT'] . "/cards/quoteEntry.php");
        echo '
                            </div>
                    </div>';
        */
        ?>
        <!-- End quote of the day section -->

        <section class="container mt-3">
            <?php require $_SERVER['DOCUMENT_ROOT'] . '/common/library-search.php'; ?>

            <div data-article-library-featured>
                <!-- Start Recent section -->
                <?php
                if ($showRecentArticle == true) {
                    echo '
                        <div class="container bg-light py-3 my-5">
                            <h2 class="fw-light">قول جديد</h2>
                                <div class="card p-2 bg-white">';
                    $rowEntry = $rowRecentArticle;
                    include($_SERVER['DOCUMENT_ROOT'] . "/cards/quoteEntry.php");
                    $showRecentArticle = false; // no need to show it again in the next section
                    echo '
                                    </div>
                            </div>';
                }
                ?>
                <!-- End Recent section -->

                <!-- Start 'Recommended' -->
                <div class="container bg-light py-3 my-3">
                    <h2 class="fw-light">أقوال لازم تقراها</h2>
                    <?php
                    echo '<div class="row row-cols-1 row-cols-md-3 gx-0 card-group">';
                    $i = 0;
                    while ($rowEntry = $resultRecommended->fetch_assoc()) {
                        // Display vertical column
                        require($_SERVER['DOCUMENT_ROOT'] . "/cards/quote-nav-entry.php");
                        $i++;
                        if ($i == 3)
                            break;
                    }
                    echo '</div>';
                    ?>
                </div>
                <!-- End 'Recommended' -->
            </div>

            <div data-article-library-browse="قول" dir="ltr" class="card p-3 mb-5">
                <table dir="rtl" class="table-lg w-100" id="articleTable">
                    <thead class="d-none">
                        <tr><th>الموضوع</th></tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($rowEntry = $resultArticles->fetch_assoc()) {
                            $searchRecord = $encodeLibrarySearchRecord([
                                'id' => (string) $rowEntry['QuoteID'],
                                'title' => $rowEntry['QuoteText'],
                                'url' => $rowEntry['URL'],
                                'metadata' => $rowEntry['Author'] ?? '',
                                'keywords' => ($rowEntry['Keywords'] ?? '') . ' ' . ($rowEntry['Category'] ?? ''),
                                'preview' => $rowEntry['Ta2amol'] ?? '',
                            ]);
                            echo '<tr data-library-record="' . $searchRecord . '"><td class="border-top border-bottom py-4">';
                            include $_SERVER['DOCUMENT_ROOT'] . '/cards/quoteEntry.php';
                            echo '</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Start Contact Us Section -->
        <div class="h2-contact">
            <img class="h2-contact-kid" src="https://assets.madraset-elshamamsa.com/images/library/v2/cast-teta.webp?v=1" alt="" loading="lazy">
        <?php
        $stringForContactUs = "إيه رأيك في المكتبة دي و طريقة اختيار و تلخيص الأقوال؟ هل قرأت كلمة منفعة مفيدة و جميلة؟ هل ارتبطت أكتر بآباء الكنيسة العظماء؟ لو عندك قول جميل، شاركنا به ...";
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