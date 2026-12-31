<?php include("verseOfTheDay/verse-of-the-day-start.php"); ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- Start Generic parts -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = "تأملات على الآيات | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";

    // For breadcrumb
    $libraryContainer = ""; // Nesting level 1
    $pageShortTitle = "تأملات على الآيات"; // Nesting level 2
    ?>

    <title><?php echo $pageTitle; ?></title>
    <meta name="keywords" content="رسالة روحية، آية اليوم، Verse of the day، آيات مع تأمل، آيات مع صلاة،
    آيات الكتاب المقدس">

    <?php $pageDescription = "الكتاب المقدس كنز الحياة 🎁، و كل آية فيه جوهرة عظيمة 💎 نشوف فيها ربنا يسوع و نشوف فيها نفسنا
    <br> أعظم كتاب يتعامل مع كل مشاعرنا و احتياجاتنا في حياتنا و يقودنا للخلاص";
    echo '<meta name="description" content="' . $pageDescription . '">'; ?>

    <!-- URL -->
    <meta property="og:url" content="https://madraset-elshamamsa.com/verseOfTheDay.php" />

    <!-- Image -->
    <meta property="og:image" content="https://assets.madraset-elshamamsa.com/images/BibleTreasures.JPG" />

    <link href="https://cdn.datatables.net/1.10.23/css/jquery.dataTables.min.css" rel="stylesheet">

    <style>
        img {
            max-height: 400px;
        }
    </style>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/library-v2-head.php'; ?>
</head>

<body class="home-v2 lib-v2 lv-all">

    <header>
        <?php
        $librarySearchShortcut = true;
        require $_SERVER['DOCUMENT_ROOT'] . '/common/top-navbar.php';
        ?>
    </header>

    <main class="lib-verses">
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
                    <!-- Start Cartoons search -->
                    <ul class="nav md-pills pills-primary d-flex justify-content-center text-center" role="tablist">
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
                </div>
            </div>
        </section>
        <!-- End title and description -->

        <!-- Start 'Recommended' -->
        <section class="container bg-light py-3 my-3">
            <h2 class="fw-light">آيات لازم تقراها</h2>
            <?php unread_render($suggestions); ?>
        </section>
        <!-- End 'Recommended' -->

        <section class="container mt-3" id="pills-tab">
            <?php require $_SERVER['DOCUMENT_ROOT'] . '/common/library-search.php'; ?>

            <section class="card p-3 mb-4" data-article-library-featured>
                <h2 class="fw-light">آية اليوم</h2>
                <div class="p-2" id="verseOfTheDay">
                    <?php require("cards/verseEntry.php"); ?>
                </div>
            </section>

            <div data-article-library-browse="آية" dir="ltr" class="card p-3 mb-5">
                <table dir="rtl" class="table-lg w-100" id="sefrTable">
                    <thead class="d-none">
                        <tr><th>الآية</th></tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($rowVerse = $resultArticles->fetch_assoc()) {
                            $id = (int) $rowVerse['ID'];
                            $searchRecord = $encodeLibrarySearchRecord([
                                'id' => (string) $id,
                                'title' => $rowVerse['Shahed'],
                                'url' => 'https://madraset-elshamamsa.com/generateVerse.php?id=' . $id,
                                'metadata' => $rowVerse['Category'],
                                'keywords' => $rowVerse['Author'],
                                'preview' => $rowVerse['Aya'],
                            ]);
                            echo '<tr data-library-record="' . $searchRecord . '"><td class="border-top border-bottom py-4">';
                            require $_SERVER['DOCUMENT_ROOT'] . '/cards/verseEntry.php';
                            echo '</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Start Contact Us Section -->
        <div class="h2-contact">
            <img class="h2-contact-kid" src="https://assets.madraset-elshamamsa.com/images/home/v2/cast-mariam.webp?v=1" alt="" loading="lazy">
        <?php
        $stringForContactUs = "إيه رأيك في المكتبة دي و محتوى و طريقة التأملات؟ هل بيساعدك تفهم و تتأمل أكتر و تستمتع بالكتاب المقدس؟ ...";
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

    <script type="module" src="/js/article-library-search.js?v=5"></script>

</body>

</html>