<?php
require 'php/coptic-start.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/elearning/legacy-coptic-converter.php';
$copticPassageIndex = json_decode(file_get_contents(__DIR__ . '/php/coptic-search-passages.json'), true) ?? [];
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- Start Generic parts -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = "قبطي | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";

    // For breadcrumb
    $libraryContainer = ""; // Nesting level 1
    $pageShortTitle = "قبطي"; // Nesting level 2
    ?>

    <title><?php echo $pageTitle; ?></title>
    <meta property="og:title" content="<?php echo $pageTitle; ?>" />

    <meta name="keywords"
        content="تعليم اللغة القبطية، تعليم القبطي للأطفال، دروس اللغة القبطية، تعليم القبطي في الكنيسة، القبطي في الألحان و الصلوات، قواعد اللغة القبطية">

    <?php $pageDescription = "منهج لتعليم القبطي على 3 مستويات (أساسي و متوسط و متقدّم) 🔑
    <br>
    من صلوات الكنيسة و ألحانها عشان نفهم و نعيش صلوات الكنيسة 💡";
    echo '<meta name="description" content="' . $pageDescription . '">'; ?>
    <meta property="og:description" content="<?php echo $pageDescription; ?> ">

    <!-- URL -->
    <meta property="og:url" content="https://madraset-elshamamsa.com/articles/html/Coptic.php" />

    <!-- Image -->
    <meta property="og:image" content="https://assets.madraset-elshamamsa.com/images/CopticCross.png" />

    <link href="https://cdn.datatables.net/1.10.23/css/jquery.dataTables.min.css" rel="stylesheet">
    <link href="https://assets.madraset-elshamamsa.com/static-js-css/articles/pie-chart.css" rel="stylesheet">

    <style>

        .nav-pills .nav-link.active,
        .nav-pills .nav-link.active:hover,
        .nav-pills .show>.nav-link {
            background-color: #E84393;
            color: white;
        }

        .nav-tabs .nav-item.show .nav-link,
        .nav-tabs .nav-link.active {
            color: #E84393;
            border-color: #7e4296;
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

    <main class="lib-coptic">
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
                    <ul class="nav md-pills pills-primary d-flex justify-content-center text-center">
                        <li class="nav-item">
                            <a class="nav-link text-reset chip" onclick="showTab('1');">المستوى الأساسي</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-reset chip" onclick="showTab('2');">المستوى المتوسط</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-reset chip" onclick="showTab('3');">المستوى المتقدم</a>
                        </li>
                    </ul>
                    <!-- End Cartoons search -->
                </div>
            </div>
        </section>
        <!-- End title and description -->

        <!-- Start next lesson section -->
        <?php
        if ($userLoggedIn == 1 && $NextLesson) {
            echo '
            <div class="container bg-light py-3 my-5">
                <h2 class="fw-light">الدرس القادم</h2>
                <div class="card p-2 bg-white">';
            $rowEntry = $NextLesson;
            include($_SERVER['DOCUMENT_ROOT'] . "/cards/copticEntry.php");
            echo '
                </div>
            </div>';
        } elseif (!empty($suggestions['near'])) {
            echo '
            <div class="container bg-light py-3 my-5">
                <h2 class="fw-light">الدرس القادم</h2>';
            unread_render($suggestions, 1, 'card p-2 bg-white');
            echo '
            </div>';
        }
        ?>
        <!-- End next lesson section -->

        <!-- Start Recent section -->
        <?php
        if ($showRecentArticle == true) {
            echo '
            <div class="container bg-light py-3 my-5">
                <h2 class="fw-light">درس جديد</h2>
                <div class="card p-2 bg-white">';
            $rowEntry = $rowRecentArticle;
            include($_SERVER['DOCUMENT_ROOT'] . "/cards/copticEntry.php");
            $showRecentArticle = false; // no need to show it again in the next section
            echo '
                </div>
            </div>';
        }
        ?>
        <!-- End Recent section -->

        <!-- Start Local Navigation -->
        <!-- Pills navs -->
        <section class="container mt-3">
            <?php
            $librarySearchCopticKeyboard = true;
            require $_SERVER['DOCUMENT_ROOT'] . '/common/library-search.php';
            ?>
        </section>

        <div class="container py-1 my-3 bg-white">
            <ul class="nav nav-pills nav-justified my-3" id="ex1" role="tablist">
                <li class="nav-item mx-2" role="presentation">
                    <a data-mdb-pill-init class="nav-link active" id="stats-tab" data-mdb-toggle="pill"
                        href="#stats-pills" role="tab" aria-controls="stats-pills" aria-selected="true"><i
                            class="fas fa-chart-line fa-2x"></i></a>
                </li>
                <?php
                for ($i = 1; $i <= $MaxDiffiultyLevel; $i++) {
                    echo '
                    <li class="nav-item mx-2" role="presentation">
                        <a data-mdb-pill-init class="nav-link" id="ex3-tab-' . $i . '" data-mdb-toggle="pill" href="#ex3-pills-' . $i . '" role="tab" aria-controls="ex3-pills-' . $i . '" aria-selected="false">
                        <span class="text-large">' . $i . '</span></a>
                    </li>
                    ';
                }
                ?>
            </ul>
            <!-- Pills navs -->
            <!-- End Local Navigation -->

            <hr class="mb-3">

            <!-- Pills content -->
            <div class="tab-content">
                <div class="tab-pane fade show active" id="stats-pills" role="tabpanel" aria-labelledby="stats-tab">

                    <h2 class="fw-normal">الإحصائيات</h2>
                    <!-- Start Disclainer Section -->
                    <?php
                    if ($userLoggedIn == 0) {
                        echo '
                                <div class="alert alert-warning container" role="alert">
                                    <i class="fas fa-lg fa-user-circle"></i>
                                    انت حالياً مش logged in. فمش هانعرف نسجّل الدروس اللي اتعلّمتها
                                    <br>
                                    لو عندك account على الموقع تقدر تعمل
                                    <a href="https://madraset-elshamamsa.com/login.php">Log in</a>
                                    <br>
                                    لو ماعندكش account، تقدر تعمل
                                    <a href="https://madraset-elshamamsa.com/signup.php">Sign up</a>
                                </div>';
                    }
                    ?>
                    <!-- End Disclainer Section -->

                    <?php
                    if ($userLoggedIn == 1) {
                        echo '
                        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 mb-5">';
                        for ($monasbaCounter = 0; $monasbaCounter < $MaxDiffiultyLevel; $monasbaCounter++) {
                            echo '
                            <div class = "col card align-items-center p-3">';
                            $current7efzDoros = 0;
                            for ($j = 0; $j < count($Nb7efzLevel); $j++) {
                                if ($Nb7efzLevel[$j] == $monasbaCounter + 1) {
                                    $current7efzDoros = $Nb7efzDorosLevel[$j];
                                    break;
                                }
                            }
                            $currentPercent = round(($current7efzDoros / $NbDorosLevel[$monasbaCounter]) * 100);
                            // Color based on current percent
                            $currentColor = "green";
                            $message = "برافو عليك، نسبة رائعة 🏆";
                            if ($currentPercent < 10) {
                                $currentColor = "darkred";
                                $message = "ياللا نبدأ بنشاط 💪";
                            } else if ($currentPercent < 25) {
                                $currentColor = "orange";
                                $message = "بدأنا .. عايزين نكمّل كويس 👍";
                            } else if ($currentPercent < 50) {
                                $currentColor = "RoyalBlue";
                                $message = "قرّبنا على النص، ياللا نستمتع 👏";
                            } else if ($currentPercent < 75) {
                                $currentColor = "Gold";
                                $message = "قرّبنا نخلّص - برافو ⭐";
                            }

                            $lookUpMostawaLink =
                                [
                                    "مستوى أساسي",
                                    "مستوى متوسط",
                                    "مستوى متقدم"
                                ];

                            echo '
                                <div>
                                    <a onclick = "showTab(' . ($monasbaCounter + 1) . ');" class="fw-bold my-2 me-5">' . $lookUpMostawaLink[$monasbaCounter] . '</a>
                                    <span class="my-2"><span><strong>' . $current7efzDoros . '</strong> من </span>' . $NbDorosLevel[$monasbaCounter] . '</span>
                                </div>

                                <div onclick = "showTab(' . ($monasbaCounter + 1) . ');" class="pie animate no-round bg-light" style="--p:' . $currentPercent . ';--c:' . $currentColor . ';--b:10px"> ' . $currentPercent . '%</div>
                                <p class = "text-muted"><small>' . $message . '</small></p>';
                            echo '
                                </div>
                                ';
                        }
                        echo '
                    </div>
                    ';
                    }
                    ?>

                    <hr class="my-5">

                    <!-- Start Articles search -->
                    <h2 class="fw-normal">كل الدروس</h2>
                    <div data-article-library-browse="درس" data-coptic-search dir="ltr" class="card p-3 mb-5">
                        <table dir="rtl" class="table-lg w-100" id="articleTable">
                            <thead class="d-none">
                                <tr><th>الدرس</th></tr>
                            </thead>
                            <tbody>
                                <?php
                                while ($rowEntry = $resultArticles->fetch_assoc()) {
                                    $bodyFile = basename($rowEntry['DarsBodyHTML'] ?? '');
                                    $passages = $copticPassageIndex[$bodyFile] ?? [];
                                    $unicodePassages = array_filter(array_map('elearning_convert_avva_shenouda', $passages), 'is_string');
                                    $searchRecord = $encodeLibrarySearchRecord([
                                        'id' => (string) $rowEntry['DarsID'],
                                        'title' => $rowEntry['DarsTitle'],
                                        'url' => $rowEntry['URL'],
                                        'metadata' => 'المستوى ' . $rowEntry['DifficultyLevel'],
                                        'keywords' => $rowEntry['Keywords'] ?? '',
                                        'preview' => $rowEntry['DarsHeadline'] ?? '',
                                        'copticPassages' => array_values(array_unique(array_merge($unicodePassages, $passages))),
                                    ]);
                                    echo '<tr data-library-record="' . $searchRecord . '"><td class="border-top border-bottom py-4">';
                                    include $_SERVER['DOCUMENT_ROOT'] . '/cards/copticEntry.php';
                                    echo '</td></tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <!-- End Articles search -->

                </div>
                <?php
                $levelTitles = array(
                    "مستوى #1 (أساسي)",
                    "مستوى #2 (متوسط)",
                    "مستوى #3 (متقدم)"
                );
                $levelDescriptions = array(
                    "أساسيات اللغة .. دروس لازم أي حد يبقى عارفها",
                    "قواعد اللغة القبطية اللي لو عرفناها هانقدر نقرا و نكتب كويس",
                    "دروس متقدمة تخلينا فاهمين القبطي كويس جداً"
                );

                $imagePaths = array(
                    "https://assets.madraset-elshamamsa.com/images/articles/Coptic/learn/Start_Up_Monochromatic.svg",
                    "https://assets.madraset-elshamamsa.com/images/articles/Coptic/learn/Winner_Monochromatic.svg",
                    "https://assets.madraset-elshamamsa.com/images/articles/Coptic/learn/Achievement_Monochromatic.svg"
                );

                for ($i = 1; $i <= $MaxDiffiultyLevel; $i++) {
                    echo '
                        <div class="tab-pane fade" id="ex3-pills-' . $i . '" role="tabpanel" aria-labelledby="ex3-tab-' . $i . '">';
                    echo '
                            <h2 class="fw-normal">' . $levelTitles[$i - 1] . '</h2>

                            <div class="row align-items-center py-3">
                                <div class="col-md-4 mb-4">
                                    <div class="rounded text-center">
                                        <img src="' . $imagePaths[$i - 1] . '" class="img-fluid" alt="">
                                    </div>
                                </div>
                                <div class="col-md-6">                                    
                                    <p class="text-large">
                                        ' . $levelDescriptions[$i - 1] . '
                                    </p>
                                </div>
                            </div>
                            <hr class="my-5">';

                    $currentCategory = "";
                    $currentSubCategory = "";
                    $conterMonasba = 0;

                    while ($rowEntry = ${"resultLevel" . $i}->fetch_assoc()) {
                        include($_SERVER['DOCUMENT_ROOT'] . "/cards/copticEntry.php");
                        echo '<hr class="my-3">';
                    }

                    echo '
                    </div>';
                }
                ?>
            </div>
            <!-- Pills content -->
        </div>

        <!-- Start Contact Us Section -->
        <div class="h2-contact">
            <img class="h2-contact-kid" src="https://assets.madraset-elshamamsa.com/images/home/v2/cast-bishoy.webp?v=1" alt="" loading="lazy">
        <?php
        $stringForContactUs = "إيه رأيك في المنهج و الدروس اللي فيه؟ هل ساعدك تتعلّم قبطي بطريقة سهلة؟ هل خلاك تفهم أكتر ألحان و صلوات الكنيسة و تستمتع بها؟";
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

    <script src="/elearning/js/coptic-keyboard.js"></script>
    <script type="module" src="/js/article-library-search.js?v=5"></script>
    <script>
        function showTab(tabId) {
            const tab = document.getElementById('ex3-tab-' + tabId);
            if (tab) {
                tab.click();
                document.getElementById('ex1').scrollIntoView({ block: 'center' });
            }
        }
    </script>

</body>

</html>
