<?php include("php/cartoon-start.php"); ?>
<?php include $_SERVER['DOCUMENT_ROOT'] . "/common/library-store.php"; ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- Start Generic parts -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = "كارتون الكتاب المقدس | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";

    // For breadcrumb
    $libraryContainer = ""; // Nesting level 1
    $pageShortTitle = "كارتون الكتاب المقدس"; // Nesting level 2
    ?>

    <title><?php echo $pageTitle; ?></title>
    <meta property="og:title" content="<?php echo $pageTitle; ?>" />

    <meta name="keywords" content="مكتبة كارتون الكنيسة، كارتون الكتاب المقدس، Bible for kids بالعربي، كارتون كنيسة السيدة العذراء بالدقي، 
        الكتاب المقدس للأطفال، كارتون أبطال الكتاب المقدس">

    <?php $pageDescription = $librariesDescription["cartoon"];
    echo '<meta name="description" content="' . $pageDescription . '">'; ?>
    <meta property="og:description" content="<?php echo $pageDescription; ?> ">

    <!-- URL -->
    <meta property="og:url" content="https://madraset-elshamamsa.com/articles/html/Cartoon.php" />

    <!-- Image -->
    <meta property="og:image" content="https://assets.madraset-elshamamsa.com/images/BibleCartoon.jpg" />

    <link href="https://cdn.datatables.net/1.10.23/css/jquery.dataTables.min.css" rel="stylesheet">

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/library-v2-head.php'; ?>
</head>

<body class="home-v2 lib-v2 lv-kids">

    <header>
        <?php
        $librarySearchShortcut = true;
        require $_SERVER['DOCUMENT_ROOT'] . '/common/top-navbar.php';
        ?>
    </header>

    <main class="lib-cartoon">
        <!-- Start breadcrumb -->
        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/breadcrumb.php"); ?>
        <!-- End breadcrumb -->
        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/announcement.php"); ?>

        <!-- Start title and description -->
        <section class="container card lv-hero mt-1 mb-2">
            <div class="divider-new">
                <h1 class="text-center mx-3 fw-light"><?php echo $pageShortTitle; ?></h1>
                <span class="h2-age"><i class="fas fa-child-reaching" aria-hidden="true"></i>حضانة و ابتدائي</span>
            </div>
            <div class="row">
                <div class="col-12 col-lg-10 offset-lg-1">
                    <p class="lead fw-normal text-center">
                        <?php echo $pageDescription; ?>
                    </p>
                </div>
                <!-- Start categories search -->
                <ul class="nav md-pills pills-primary d-flex justify-content-center text-center">
                    <?php while ($rowEntry = $resultAsfar->fetch_assoc()) {
                        if ($rowEntry["BibleAsfar"])
                            echo '
                            <li class="nav-item m-1 rounded-2">
                                <a class="nav-link chip bg-cartoon" data-article-search-shortcut href="?q=' . rawurlencode($rowEntry["BibleAsfar"]) . '">
                                📖 ' . $rowEntry["BibleAsfar"] . '</a>
                            </li>
                            ';
                    }
                    ?>
                </ul>
                <!-- End categories search -->
            </div>
            <!-- Start Promo Section -->
            <div class="alert alert-warning container text-large mt-3" role="alert">
                <ul class="list-unstyled">
                    <li>
                        📽️
                        تقدر تشوف كل الفيديوهات على
                        <a href="https://www.youtube.com/playlist?list=PLCb7gWfaqJ7f_AHVaQBbCleoLHZiLugk4"
                            target="_blank">
                            قناتنا على Youtube
                        </a>
                    </li>
                    <li>
                        📖
                        و تقدر تتابع كمان أهم القصص في ال
                        <a href="https://madraset-elshamamsa.com/articles/Cartoon/BibleBook/index.php" target="_blank">
                            online cartoon book
                        </a>
                    </li>
                </ul>
            </div>
            <!-- End Promo Section -->
        </section>
        <!-- End title and description -->

        <!-- Start 'Recommended' -->
        <section class="container bg-light py-3 my-3">
            <h2 class="fw-light">كارتون لازم تشوفه</h2>
            <?php unread_render($suggestions); ?>
        </section>
        <!-- End 'Recommended' -->

        <section class="container mt-3">
            <?php require $_SERVER['DOCUMENT_ROOT'] . '/common/library-search.php'; ?>

            <!-- Start Recent section -->
            <?php
            if ($showRecentCartoon == true) {
                echo '
                    <div data-article-library-featured class="container bg-light py-3 my-5">
                            <h2 class="fw-normal mb-3">كارتون جديد</h2>
                                <div class="card p-2 bg-white">';
                $rowEntry = $rowRecentCartoon;
                include($_SERVER['DOCUMENT_ROOT'] . "/cards/cartoonEntry.php");
                $showRecentCartoon = false; // no need to show it again in the next section
                echo '
                                </div>
                        </div>';
            }
            ?>
            <!-- End Recent section -->

            <div data-article-library-browse="كارتون" dir="ltr" class="card p-3 mb-5">
                <table dir="rtl" class="table-lg w-100" id="sefrTable">
                    <thead class="d-none">
                        <tr><th>الموضوع</th></tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($rowEntry = $resultCartoon->fetch_assoc()) {
                            $bibleText = $rowEntry['BibleText'] ?? '';
                            $scripture = json_decode($bibleText);
                            $passages = is_object($scripture) ? array_merge(
                                [$scripture->Shahed ?? ''],
                                (array) ($scripture->Verses ?? [])
                            ) : [is_string($scripture) ? $scripture : $bibleText];
                            $searchRecord = $encodeLibrarySearchRecord([
                                'id' => (string) $rowEntry['CartoonID'],
                                'title' => $rowEntry['CartoonTitle'],
                                'url' => $rowEntry['URL'],
                                'metadata' => $rowEntry['Shahed'] ?? '',
                                'keywords' => $rowEntry['Tags'] ?? '',
                                'preview' => $rowEntry['CartoonSummary'] ?? '',
                                'body' => array_values(array_filter($passages, 'is_string')),
                            ]);
                            echo '<tr data-library-record="' . $searchRecord . '"><td class="border-top border-bottom py-4">';
                            include $_SERVER['DOCUMENT_ROOT'] . '/cards/cartoonEntry.php';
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
        $stringForContactUs = "إيه رأيك في المكتبة دي و محتوى و طريقة الكارتون؟ هل بيساعدك تعيش القصة بطريقة شيّقة و بسيطة؟ هل الملخص بيساعدك تطلع بدروس مستفادة؟ ...";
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

    <script type="module" src="/js/article-library-search.js?v=2"></script>

</body>

</html>