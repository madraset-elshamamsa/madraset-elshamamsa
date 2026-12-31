<?php include("php/taqs-start.php"); ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- Start Generic parts -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = "طقس | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";

    // For breadcrumb
    $libraryContainer = ""; // Nesting level 1
    $pageShortTitle = "طقس"; // Nesting level 2
    ?>

    <title><?php echo $pageTitle; ?></title>
    <meta property="og:title" content="<?php echo $pageTitle; ?>" />

    <meta name="keywords" content="تأملات على طقس الكنيسة، طقس الكنيسة الأرثوذكسية، معلومات عن طقس الكنيسة">

    <?php $pageDescription = "طقس كنيستنا مترتّب عشان يوصّل لنا معانى مُهِمة و عميقة 🎯 ... لو فهمناه هانستمتع بصلوات كنيستنا 💡";
    echo '<meta name="description" content="' . $pageDescription . '">'; ?>
    <meta property="og:description" content="<?php echo $pageDescription; ?> ">

    <!-- URL -->
    <meta property="og:url" content="https://madraset-elshamamsa.com/articles/html/Taqs.php" />

    <!-- Image -->
    <meta property="og:image" content="https://assets.madraset-elshamamsa.com/images/articles/Ma3lomaFekra.jpg" />

    <link href="https://cdn.datatables.net/1.10.23/css/jquery.dataTables.min.css" rel="stylesheet">

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/library-v2-head.php'; ?>
</head>

<body class="home-v2 lib-v2 lv-all">

    <header>
        <?php
        $librarySearchShortcut = true;
        include $_SERVER['DOCUMENT_ROOT'] . "/common/top-navbar.php";
        ?>
    </header>

    <main class="lib-taqs">
        <!-- Start breadcrumb -->
        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/breadcrumb.php"); ?>
        <!-- End breadcrumb -->
        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/announcement.php"); ?>

        <!-- Start title and description -->
        <section class="container card lv-hero mt-1 mb-2">
            <div class="divider-new">
                <h1 class="text-center mx-3 fw-light"><?php echo $pageShortTitle; ?></h1>
                <span class="h2-age"><i class="fas fa-child-reaching" aria-hidden="true"></i>كل الأعمار</span>
            </div>
            <div class="row">
                <div class="col-12 col-lg-10 offset-lg-1">
                    <p class="lead fw-normal text-center">
                        <?php echo $pageDescription; ?>
                    </p>
                    <!-- Start category shortcuts -->
                    <ul class="nav md-pills pills-primary d-flex justify-content-center text-center">
                        <li class="nav-item">
                            <a class="nav-link text-reset" data-article-search-shortcut href="?category=<?= rawurlencode('مقال') ?>">
                                <span style="font-size:50px">
                                    📖
                                </span>
                                <br> مقال</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-reset" data-article-search-shortcut href="?category=<?= rawurlencode('معلومة سريعة') ?>">
                                <span style="font-size:50px">
                                    📜
                                </span>
                                <br> معلومة سريعة</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-reset" href="https://madraset-elshamamsa.com/articles/Taqs/Odas.php">
                                <span style="font-size:50px">
                                    😄
                                </span>
                                <br> طقس القداس</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-reset" data-article-search-shortcut href="?category=<?= rawurlencode('خاص بالشمامسة') ?>">
                                <span style="font-size:50px">
                                    🔐
                                </span>
                                <br> خاص بالشمامسة</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-reset" data-article-search-shortcut href="?category=<?= rawurlencode('الأعياد و الأصوام') ?>">
                                <span style="font-size:50px">
                                    📅
                                </span>
                                <br> الأعياد و الأصوام</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-reset" data-article-search-shortcut href="?category=<?= rawurlencode('أسرار الكنيسة') ?>">
                                <span style="font-size:50px">
                                    🕊️
                                </span>
                                <br> أسرار الكنيسة</a>
                        </li>
                    </ul>
                    <!-- End category shortcuts -->
                </div>
            </div>
        </section>
        <!-- End title and description -->

        <!-- Start 'Recommended' -->
        <section class="container bg-light py-3 my-3">
            <h2 class="fw-light">مواضيع لازم تقراها</h2>
            <?php unread_render($suggestions); ?>
        </section>
        <!-- End 'Recommended' -->

        <section class="container mt-3">
            <?php
            $taqsArticles = [];
            $taqsCategories = [];
            while ($article = $resultArticles->fetch_assoc()) {
                $taqsArticles[] = $article;
                $category = trim((string) $article['Category']);
                if ($category !== '') {
                    $taqsCategories[$category] = $category;
                }
            }
            $librarySearchFilters = [
                'category' => ['label' => 'نوع الموضوع', 'options' => $taqsCategories],
            ];
            require $_SERVER['DOCUMENT_ROOT'] . '/common/library-search.php';
            ?>

            <!-- Start Recent section -->
            <?php
            if ($showRecentArticle == true) {
                echo '
                        <div data-article-library-featured class="container bg-light py-3 my-5">
                            <h2 class="fw-light">موضوع جديد</h2>
                                <div class="card p-2 bg-white">';
                $rowEntry = $rowRecentArticle;
                include($_SERVER['DOCUMENT_ROOT'] . "/cards/taqsEntry.php");
                $showRecentArticle = false; // no need to show it again in the next section
                echo '
                                </div>
                        </div>';
            }
            ?>
            <!-- End Recent section -->

            <div data-article-library-browse="مقال" dir="ltr" class="card p-3 mb-5">
                <table dir="rtl" class="table-lg w-100" id="articleTable" data-article-category-column="1">
                    <thead class="d-none">
                        <tr><th>الموضوع</th><th>نوع الموضوع</th></tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($taqsArticles as $rowEntry) {
                            $category = trim((string) $rowEntry['Category']);
                            $searchRecord = $encodeLibrarySearchRecord([
                                'id' => (string) $rowEntry['ID'],
                                'title' => $rowEntry['Title'],
                                'url' => $rowEntry['URL'],
                                'metadata' => $category,
                                'category' => $category,
                                'keywords' => $rowEntry['Tags'] ?? '',
                                'preview' => $rowEntry['Summary'] ?? '',
                            ]);
                            echo '<tr data-library-record="' . $searchRecord . '"><td class="border-top border-bottom py-4">';
                            include $_SERVER['DOCUMENT_ROOT'] . '/cards/taqsEntry.php';
                            echo '</td><td class="d-none">' . $escapeLibrarySearch($category) . '</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Start Contact Us Section -->
        <div class="h2-contact">
            <img class="h2-contact-kid" src="https://assets.madraset-elshamamsa.com/images/home/v2/cast-mina.webp?v=1" alt="" loading="lazy">
        <?php
        $stringForContactUs = "إيه رأيك في المكتبة دي و محتوى و طريقة المعلومات الطقسية؟ هل بيساعدك تفهم و تعيش ترتيب الكنيسة بطريقة بسيطة؟ هل بقيت تحب أكتر الليتورجيا؟ ...";
        include $_SERVER['DOCUMENT_ROOT'] . '/common/contact-us-form.php'; ?>
        </div>
        <!-- End Contact Us Section-->

    </main>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/library-v2-footer.php'; ?>

    <!-- SCRIPTS -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/script-includes.php'; ?>
    <script src="https://madraset-elshamamsa.com/js/validate-forms.js?v=<?php echo @filemtime($_SERVER['DOCUMENT_ROOT'] . '/js/validate-forms.js'); ?>"></script>
    <script src="/js/search-engine.js?v=2"></script>

    <script src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>
    <script type="module" src="/js/article-library-search.js"></script>

</body>

</html>
