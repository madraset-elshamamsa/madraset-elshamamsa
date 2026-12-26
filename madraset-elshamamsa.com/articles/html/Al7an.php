<?php include("php/al7an-start.php"); ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- Start Generic parts -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = "تأملات في الألحان | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";

    // For breadcrumb
    $libraryContainer = ""; // Nesting level 1
    $pageShortTitle = "تأملات في الألحان"; // Nesting level 2
    ?>

    <title><?php echo $pageTitle; ?></title>
    <meta property="og:title" content="<?php echo $pageTitle; ?>" />

    <meta name="keywords"
        content="تأملات على ألحان الكنيسة، ألحان الكنيسة الأرثوذكسية، تأمل على الألحان، تأمل على كلمات الألحان">

    <?php $pageDescription = "هدفنا و إحنا بنقول أو نسمع ألحان 🎯 نستمتع و نسبّح بالروح و الذهن عن فهم لكلام و موسيقى اللحن 😄 ";
    echo '<meta name="description" content="' . $pageDescription . '">'; ?>
    <meta property="og:description" content="<?php echo $pageDescription; ?> ">

    <!-- URL -->
    <meta property="og:url" content="https://madraset-elshamamsa.com/articles/html/Al7an.php" />

    <!-- Image -->
    <meta property="og:image" content="https://assets.madraset-elshamamsa.com/images/Al7anMusic.jpg" />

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

    <main class="lib-al7an lib-taamol">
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
                    <div class="row text-center my-3">
                        <div class="col-12 col-md-4 mb-4 mb-md-0">
                            <div class="shadow-3-strong d-flex align-items-center justify-content-center mx-auto rounded-circle bg-al7an"
                                style="width: 60px; height: 60px;">
                                <i class="fas fa-lightbulb fa-lg text-white"></i>
                            </div>
                            <h5 class="mt-3">كلام اللحن</h5>
                            <p class="mb-md-0 fw-light">
                                تأملات على كلام و موسيقى اللحن
                            </p>
                        </div>

                        <div class="col-12 col-md-4 mb-4 mb-md-0">
                            <div class="shadow-3-strong d-flex align-items-center justify-content-center mx-auto rounded-circle bg-al7an"
                                style="width: 60px; height: 60px;">
                                <i class="fas fa-bible fa-lg text-white"></i>
                            </div>
                            <h5 class="mt-3">مرجعية اللحن</h5>
                            <p class="mb-md-0 fw-light">
                                مرجعية كلمات اللحن من الكتاب المقدس
                            </p>
                        </div>

                        <div class="col-12 col-md-4 mb-4 mb-md-0">
                            <div class="shadow-3-strong d-flex align-items-center justify-content-center mx-auto rounded-circle bg-al7an"
                                style="width: 60px; height: 60px;">
                                <i class="fas fa-key fa-lg text-white"></i>
                            </div>
                            <h5 class="mt-3">عقيدة اللحن</h5>
                            <p class="mb-md-0 fw-light">
                                دقة و صحة العقيدة في اللحن
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Start categories search -->
            <ul class="nav md-pills pills-primary d-flex justify-content-center text-center">
                <?php while ($rowEntry = $resultCategory->fetch_assoc()) {
                    echo '
                            <li class="nav-item">
                                <a class="nav-link text-reset chip" data-article-search-shortcut href="?q=' . rawurlencode($rowEntry["Category"]) . '">
                                ' . $rowEntry["Category"] . '</a>
                            </li>
                            ';
                }
                ?>
            </ul>
            <!-- End categories search -->
            <!-- Start Promo Section -->
            <div class="alert alert-primary bg-la7n-light container text-large text-center rounded" role="alert">
                <p>
                    <i class="fas fa-music fa-lg me-2"></i>
                    لو عايز تسمع و تتعلّم الألحان، ادخل على
                    <a href="https://madraset-elshamamsa.com/al7an/">
                        مكتبة الألحان
                    </a>
                </p>
            </div>
            <!-- End Promo Section -->
        </section>
        <!-- End title and description -->

        <!-- Start 'Recommended' -->
        <div class="container bg-light py-3 my-3">
            <h2 class="fw-light">تأملات لازم تقراها</h2>
            <?php
            echo '<div class="row row-cols-1 row-cols-md-3 gx-0 card-group">';
            $i = 0;
            while ($rowEntry = $resultRecommended->fetch_assoc()) {
                // Display vertical column
                require($_SERVER['DOCUMENT_ROOT'] . "/cards/ta2amol-nav-entry.php");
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
                            <h2 class="fw-light">تأمل جديد</h2>
                                <div class="card p-2 bg-white">';
                $rowEntry = $rowRecentArticle;
                include($_SERVER['DOCUMENT_ROOT'] . "/cards/la7nTa2amolEntry.php");
                $showRecentArticle = false; // no need to show it again in the next section
                echo '
                                </div>
                        </div>';
            }
            ?>
            <!-- End Recent section -->

            <div data-article-library-browse="تأمل" dir="ltr" class="card p-3 mb-5">
                <table dir="rtl" class="table-lg w-100" id="articleTable">
                    <thead class="d-none">
                        <tr><th>الموضوع</th></tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($rowEntry = $resultArticles->fetch_assoc()) {
                            $searchRecord = $encodeLibrarySearchRecord([
                                'id' => (string) $rowEntry['Ta2amolID'],
                                'title' => $rowEntry['Ta2amolTitle'],
                                'url' => $rowEntry['URL'],
                                'metadata' => $rowEntry['Category'] ?? '',
                                'keywords' => $rowEntry['Tags'] ?? '',
                                'preview' => $rowEntry['Summary'] ?? '',
                            ]);
                            echo '<tr data-library-record="' . $searchRecord . '"><td class="border-top border-bottom py-4">';
                            include $_SERVER['DOCUMENT_ROOT'] . '/cards/la7nTa2amolEntry.php';
                            echo '</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Start Contact Us Section -->
        <div class="h2-contact">
            <img class="h2-contact-kid" src="https://assets.madraset-elshamamsa.com/images/library/v2/cast-kiro.webp?v=1" alt="" loading="lazy">
        <?php
        $stringForContactUs = "إيه رأيك في فكرة المكتبة دي و طريقة التأمل في الألحان؟ هل ساعدك اللي مكتوب إنك تفهم اللحن بطريقة أحسن؟ هل بعد كده لمّا تقوله هاتسبّح بالروح و الذهن؟";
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