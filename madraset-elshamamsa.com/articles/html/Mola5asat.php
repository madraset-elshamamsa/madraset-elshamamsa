<?php include "php/mola5asat-start.php"; ?>
<?php include $_SERVER['DOCUMENT_ROOT'] . "/common/library-store.php"; ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- Start Generic parts -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = "كتب و مقالات | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";

    // For breadcrumb
    $libraryContainer = ""; // Nesting level 1
    $pageShortTitle = "كتب و مقالات"; // Nesting level 2
    ?>

    <title><?php echo $pageTitle; ?></title>
    <meta property="og:title" content="<?php echo $pageTitle; ?>" />

    <meta name="keywords" content="مكتبة الكتب و التأملات، كتب و تأملات مسيحية، كتب و تأملات كنيسة السيدة العذراء بالدقي، 
        كتب و تأملات آحاد الصوم الكبير، كتب و تأملات مكتوبة، ملخصات لكتب مسيحية، ملخصات كتب مسيحية عالمية بالعربي">

    <?php $pageDescription = $librariesDescription["kotob"];
    echo '<meta name="description" content="' . $pageDescription . '">'; ?>
    <meta property="og:description" content="<?php echo $pageDescription; ?> ">

    <!-- URL -->
    <meta property="og:url" content="https://madraset-elshamamsa.com/articles/html/Mola5asat.php" />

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
            </div>
            <!-- Start Promo Section -->
            <div class="alert alert-success container text-large text-center rounded" role="alert">
                <p>
                    <i class="fas fa-book fa-lg me-2"></i>
                    عايز مجموعة من أجمل الكتب المسيحية (سواء مصرية أو أجنبية)؟ ادخل على صفحة
                    <a href="https://madraset-elshamamsa.com/articles/html/Maktabty.php">
                        مكتبتي
                    </a>
                </p>
            </div>
            <!-- End Promo Section -->
        </section>
        <!-- End title and description -->

        <!-- Start 'Recommended' -->
        <div class="container bg-light py-3 my-3">
            <h2 class="text-nav fw-normal mb-3">ملخصات لازم تقراها</h2>
            <?php
            echo '<div class="row row-cols-1 row-cols-md-3 gx-0 card-group">';
            $i = 0;
            while ($rowEntry = $resultRecommended->fetch_assoc()) {
                // Display vertical column
                require($_SERVER['DOCUMENT_ROOT'] . "/cards/mola5as-nav-entry.php");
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
                            <h2 class="text-nav fw-normal mb-3">ملخص جديد</h2>
                                <div class="card p-2 bg-white">';
                $rowEntry = $rowRecentArticle;
                include($_SERVER['DOCUMENT_ROOT'] . "/cards/mola5asEntry.php");
                $showRecentArticle = false; // no need to show it again in the next section
                echo '
                                </div>
                        </div>';
            }
            ?>
            <!-- End Recent section -->

            <div data-article-library-browse="ملخص" dir="ltr" class="card p-3 mb-5">
                <table dir="rtl" class="table-lg w-100" id="articleTable">
                    <thead class="d-none">
                        <tr><th>الموضوع</th></tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($rowEntry = $resultArticles->fetch_assoc()) {
                            $authorData = json_decode($rowEntry['KetabAuthor'] ?? '', true);
                            $authors = array_filter((array) ($authorData['author'] ?? []), 'is_string');
                            $metadata = implode(' · ', array_filter([
                                implode('، ', $authors),
                                $rowEntry['Category'] ?? '',
                            ]));
                            $searchRecord = $encodeLibrarySearchRecord([
                                'id' => (string) $rowEntry['KetabID'],
                                'title' => $rowEntry['KetabTitle'],
                                'url' => $rowEntry['URL'],
                                'metadata' => $metadata,
                                'keywords' => $rowEntry['Tags'] ?? '',
                                'preview' => $rowEntry['Summary'] ?? '',
                            ]);
                            echo '<tr data-library-record="' . $searchRecord . '"><td class="border-top border-bottom py-4">';
                            include $_SERVER['DOCUMENT_ROOT'] . '/cards/mola5asEntry.php';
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
        $stringForContactUs = "إيه رأيك في فكرة المكتبة دي و طريقة اختيار و تلخيص الكتب؟ هل قرأت ملخص مفيد و جديد؟ هل الملخص شجّعك على قراءة الكتاب الأصلي و معرفة تفاصيله؟ ...";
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