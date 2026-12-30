<?php include("php/maktabty-start.php"); ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- Start Generic parts -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = "مكتبتي | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";

    // For breadcrumb
    $libraryContainer = "Mola5asat"; // Nesting level 1
    $pageShortTitle = "مكتبتي"; // Nesting level 2
    ?>

    <title><?php echo $pageTitle; ?></title>
    <meta property="og:title" content="<?php echo $pageTitle; ?>" />

    <meta name="keywords" content="مكتبة الكتب المسيحية العالمية، كتب و تأملات مسيحية، كتب و تأملات مسيحية أجنبية، 
        ملخصات لكتب مسيحية، ملخصات كتب مسيحية عالمية بالعربي">

    <?php $pageDescription = "القراية من أمتع و أفيد الأنشطة 😍 في الصفحة دي بنحاول نجمّع مكتبة مسيحية 😉 (مصرية و أجنبية)";
    echo '<meta name="description" content="' . $pageDescription . '">'; ?>
    <meta property="og:description" content="<?php echo $pageDescription; ?> ">

    <!-- URL -->
    <meta property="og:url" content="https://madraset-elshamamsa.com/articles/html/Maktabty.php" />

    <!-- Image -->
    <meta property="og:image" content="https://assets.madraset-elshamamsa.com/images/BookStore.jpg" />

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

    <main class="lib-kotob">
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
                <!-- Start categories search -->
                <ul class="nav md-pills pills-primary d-flex justify-content-center text-center">
                    <li class="nav-item">
                        <a class="nav-link text-reset chip" data-article-search-shortcut href="?q=<?= rawurlencode('لغة الكتاب: English') ?>">
                            English</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-reset chip" data-article-search-shortcut href="?q=<?= rawurlencode('لغة الكتاب: عربي') ?>">
                            عربي</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-reset chip" data-article-search-shortcut href="?q=<?= rawurlencode('لغة الكتاب: مُتَرجَم') ?>">
                            مُتَرجَم</a>
                    </li>
                </ul>
                <ul class="nav md-pills pills-primary d-flex justify-content-center text-center">
                    <li class="nav-item">
                        <a class="nav-link text-reset chip" data-article-search-shortcut href="?q=<?= rawurlencode('كتاب مقدس') ?>">
                            كتاب مقدس</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-reset chip" data-article-search-shortcut href="?q=<?= rawurlencode('خيال') ?>">
                            خيال</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-reset chip" data-article-search-shortcut href="?q=<?= rawurlencode('قصص') ?>">
                            قصص</a>
                    </li>
                </ul>
                <ul class="nav md-pills pills-primary d-flex justify-content-center text-center">
                    <li class="nav-item">
                        <a class="nav-link text-reset chip" data-article-search-shortcut href="?q=<?= rawurlencode('عدد الصفحات: قصير') ?>">
                            قصير</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-reset chip" data-article-search-shortcut href="?q=<?= rawurlencode('عدد الصفحات: متوسط') ?>">
                            متوسط</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-reset chip" data-article-search-shortcut href="?q=<?= rawurlencode('عدد الصفحات: طويل') ?>">
                            طويل</a>
                    </li>
                </ul>
                <!-- End categories search -->
            </div>
            <!-- Start Promo Section -->
            <div class="alert alert-success container text-large text-center rounded" role="alert">
                <p>
                    <i class="fas fa-book fa-lg me-2"></i>
                    عايز تقرا ملخص لبعض الكتب الرائعة؟ ادخل على مكتبة
                    <a href="https://madraset-elshamamsa.com/articles/html/Mola5asat.php">
                        الكتب و المقالات
                    </a>
                </p>
            </div>
            <!-- End Promo Section -->
        </section>
        <!-- End title and description -->

        <section class="container mt-3">
            <?php require $_SERVER['DOCUMENT_ROOT'] . '/common/library-search.php'; ?>

            <!-- Start Recent section -->
            <?php
            if ($showRecentArticle == true) {
                echo '
                        <div data-article-library-featured class="container bg-light py-3 my-5">
                            <h2 class="fw-normal mb-3">كتاب جديد</h2>
                                <div class="card p-2 bg-white">';
                $rowEntry = $rowRecentArticle;
                include($_SERVER['DOCUMENT_ROOT'] . "/cards/maktabtyEntry.php");
                $showRecentArticle = false; // no need to show it again in the next section
                echo '
                                </div>
                        </div>';
            }
            ?>
            <!-- End Recent section -->

            <div data-article-library-browse="كتاب" dir="ltr" class="card p-3 mb-5">
                <table dir="rtl" class="table-lg w-100" id="articleTable">
                    <thead class="d-none">
                        <tr><th>الكتاب</th></tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($rowEntry = $resultArticles->fetch_assoc()) {
                            $authorData = json_decode($rowEntry['KetabAuthor'] ?? '', true);
                            $authors = array_filter((array) ($authorData['author'] ?? []), 'is_string');
                            $pageCount = $rowEntry['nbPages'];
                            $length = 'طويل';
                            if ($pageCount <= 150) {
                                $length = 'قصير';
                            } elseif ($pageCount <= 300) {
                                $length = 'متوسط';
                            }
                            $keywords = implode('، ', [
                                $rowEntry['Tags'] ?? '',
                                $rowEntry['Genre'] ?? '',
                                'لغة الكتاب: ' . $rowEntry['KetabLanguage'],
                                'عدد الصفحات: ' . $length,
                            ]);
                            $searchRecord = $encodeLibrarySearchRecord([
                                'id' => (string) ($rowEntry['KetabID'] ?? $rowEntry['KetabLink']),
                                'title' => $rowEntry['KetabTitle'],
                                'url' => $rowEntry['KetabLink'],
                                'metadata' => implode('، ', $authors),
                                'keywords' => $keywords,
                                'preview' => $rowEntry['Summary'] ?? '',
                            ]);
                            echo '<tr data-library-record="' . $searchRecord . '"><td class="border-top border-bottom py-4">';
                            include $_SERVER['DOCUMENT_ROOT'] . '/cards/maktabtyEntry.php';
                            echo '</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Start Contact Us Section -->
        <div class="h2-contact">
    <img class="h2-contact-kid" src="https://assets.madraset-elshamamsa.com/images/library/v2/cast-fady.webp?v=1" alt="" loading="lazy">
        <?php
        $stringForContactUs = "إيه رأيك في فكرة المكتبة دي و طريقة اختيار الكتب؟ هل شحّعتك تقرا كتاب جديد؟ هل عندك كتاب حابب تشاركنا به؟ ...";
        include $_SERVER['DOCUMENT_ROOT'] . '/common/contact-us-form.php'; ?>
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

    <script type="module" src="/js/article-library-search.js?v=2"></script>

</body>

</html>