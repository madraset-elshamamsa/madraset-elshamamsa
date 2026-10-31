<?php include("php/coptic-start.php"); ?>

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

    <link href="http://cdn.datatables.net/1.10.23/css/jquery.dataTables.min.css" rel="stylesheet">
    <link href="https://assets.madraset-elshamamsa.com/static-js-css/articles/pie-chart.css" rel="stylesheet">

    <style>
        .datatable table td,
        .datatable table th {
            white-space: normal;
        }

        .dataTables_filter,
        .dataTables_filter label,
        input[type=search] {
            width: 100%;
            text-align: right;
            height: 50px;
            margin-bottom: 25px;
            background-color: white;
            font-size: 20px;
        }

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

</head>

<body>

    <header>
        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/top-navbar.php"); ?>
    </header>

    <main>
        <!-- Start breadcrumb -->
        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/breadcrumb.php"); ?>
        <!-- End breadcrumb -->
        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/announcement.php"); ?>

        <!-- Start title and description -->
        <section class="container card mt-1 mb-2">
            <div class="divider-new">
                <h1 class="text-center mx-3 fw-light"><?php echo $pageShortTitle; ?></h1>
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
                    <div dir='ltr' class="bg-light card py-5 mb-5">
                        <table dir='rtl' class='table-lg w-100' id='articleTable'>
                            <thead class="mb-5">
                                <tr class='d-none'>
                                    <td>Shown text</td>
                                    <td>Tags</td>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                while ($rowEntry = $resultArticles->fetch_assoc()) {
                                    echo "<tr><td scope='row' class='border-top border-bottom py-5'>";
                                    include($_SERVER['DOCUMENT_ROOT'] . "/cards/copticEntry.php");
                                    echo "</td>";
                                    echo "<td class='d-none'>" . phpLocalSearchText($rowEntry["DarsTitle"]) . phpLocalSearchText($rowEntry["Keywords"]) . "</td>";
                                    echo "</tr>";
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
        <?php
        $stringForContactUs = "إيه رأيك في المنهج و الدروس اللي فيه؟ هل ساعدك تتعلّم قبطي بطريقة سهلة؟ هل خلاك تفهم أكتر ألحان و صلوات الكنيسة و تستمتع بها؟";
        include $_SERVER['DOCUMENT_ROOT'] . '/common/contact-us-form.php'; ?>
        </div>
        <!-- End Contact Us Section-->

    </main>
    <div>
        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/footer.php"); ?>
    </div>

    <!-- SCRIPTS -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/script-includes.php'; ?>
    <script src="https://madraset-elshamamsa.com/js/validate-forms.js"></script>
    <script src="/js/search-engine.js?v=2"></script>

    <!-- MDBootstrap Datatables  -->
    <script src="http://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>

    <script>
        var table;
        $(document).ready(function () {
            table = $('#articleTable').DataTable({
                "language": {
                    "info": "إظهار _START_ إلى _END_ من _TOTAL_ درس",
                    "infoEmpty": "",
                    "infoFiltered": "(متفلترين من _MAX_ درس)",
                    "lengthMenu": " _MENU_ درس",
                    "zeroRecords": "مافيش درس باللي انت بتدوّر عليه",
                    "search": "_INPUT_",
                    "searchPlaceholder": "بتدوّر على إيه؟",
                    "paginate": {
                        "previous": "السابق",
                        "next": "التالي"
                    }
                },
                "ordering": false,
                autoFill: true,
                "lengthChange": false
            });

            $('#articleTable_wrapper .dataTables_filter').find('input').each(function () {
                $('input[type="search"]').on('input', scrollToDiv);
            });

            $('.dataTables_filter input').off().on('input.localSearch search.localSearch', function () {
                var e;
                scrollToDiv(e);
                var value = prepareSearchString($(this).val());
                LocalSearch.searchTable(table, value);
            });

            // Searchbox in navbar: user inputs something
            $('#search-box').on('input', copySearchString);
            // Searchbox of datatable: Keyup
            $('.dataTables_filter input').off().on('input.localSearch search.localSearch', function () {
                triggerSearch();
            });
            // Searchbox of datatable: x

        });

        function copySearchString() {
            $('.dataTables_filter').find('input').each(function () {
                $('input[type="search"]').val($('#search-box').val());
                $('input[type="search"]').focus();
                $('#search-box').val("")
            });
            triggerSearch();
        }

        function searchXClicked(e) {
            triggerSearch();
        }

        function triggerSearch() {
            var e;
            var value;

            $('.dataTables_filter input').each(function () {
                value = $(this).val();
            });

            value = prepareSearchString(value);
            LocalSearch.searchTable(table, value);
            scrollToDiv(e);
        }

        function scrollToDiv(e) {
            $('html, body').animate({
                scrollTop: $(".dataTables_wrapper").offset().top - 100
            }, 'fast');
        }

        $('#articleTable').on('page.dt', function () {
            $('html, body').animate({
                scrollTop: $(".dataTables_wrapper").offset().top
            }, 'fast');
        });

        function searchTable(searchStr) {
            LocalSearch.searchTable(table, searchStr);
            var e;
            scrollToDiv(e);
        }
        // Reload images async
        function ReLoadImages() {
            $('img[data-lazysrc]').each(function () {
                //* set the img src from data-src
                $(this).attr('src', $(this).attr('data-lazysrc'));
            });

            // Reset newBadge visibility to be seen on mobile
            var x = document.getElementById("newBadge");
            if (x != null) {
                x.style.display = "none";
                x.style.display = "inline";
            }
        }

        document.addEventListener('readystatechange', event => {
            if (event.target.readyState === "interactive") { //or at "complete" if you want it to execute in the most last state of window.
                ReLoadImages();
            }
        });

        window.addEventListener('load', (event) => {
            if (<?php echo "'" . $queryParameter . "'"; ?> != "") {
                window.setTimeout(() => {
                    searchTable(<?php echo "'" . $queryParameter . "'"; ?>);
                }, 500);
            }
        });

        function showTab(tabId) {
            var tab = '#ex1 a[href="#ex3-pills-'.concat(tabId).concat('"]');
            $(tab).tab('show') // Select tab by name
            $('html, body').animate({
                scrollTop: $("#ex1").offset().top - 100
            }, 'slow');
        }
    </script>

</body>

</html>