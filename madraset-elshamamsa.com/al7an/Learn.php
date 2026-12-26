<?php require("learn/al7an-learn-start.php"); ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- Start Generic parts -->
    <?php require $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = "اتعلم ألحان | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";

    // For breadcrumb
    $libraryContainer = "Al7an"; // Nesting level 1
    $pageShortTitle = "اتعلم ألحان"; // Nesting level 2
    ?>

    <title><?php echo $pageTitle; ?></title>
    <meta property="og:title" content="<?php echo $pageTitle; ?>" />

    <meta name="keywords"
        content="منهج تعليم ألحان الكنيسة، إزاي أتعلم ألحان، طريقة لتعليم ألخان الكنيسة، تعليم ألحان الكنيسة للصغار">

    <?php $pageDescription = "منهج و ترتيب لتعليم و متابعة الألحان 💡 حسب مستوى الصعوبة أو المناسبة 🔑";
    echo '<meta name="description" content="' . $pageDescription . '">'; ?>
    <meta property="og:description" content="<?php echo $pageDescription; ?> ">

    <!-- URL -->
    <meta property="og:url" content="https://madraset-elshamamsa.com/al7an/Learn.php" />

    <!-- Image -->
    <meta property="og:image" content="https://assets.madraset-elshamamsa.com/images/Al7anMusic.jpg" />

    <!-- Specific CSS for al7an -->
    <link href="https://assets.madraset-elshamamsa.com/static-js-css/la7nGeneration/la7nGeneration.min.css?v=2"
        rel="stylesheet">
    <link rel="stylesheet" href="/css/coptic-font.css?v=1">
    <link href="https://assets.madraset-elshamamsa.com/static-js-css/articles/pie-chart.css" rel="stylesheet">

    <style>
        .nav-pills .nav-link.active,
        .nav-pills .nav-link.active:hover,
        .nav-pills .show>.nav-link {
            background-color: #7e4296;
            color: white;
        }

        .nav-tabs .nav-item.show .nav-link,
        .nav-tabs .nav-link.active {
            color: #7e4296;
            border-color: #7e4296;
        }

        .accordion-button:not(.collapsed) {
            background-color: #7e4296;
            color: white;
        }

        .accordion-button:after {
            background-image: url("data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23ffffff'><path fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/></svg>") !important;
        }
    </style>
</head>

<body>

    <header>
        <?php require $_SERVER['DOCUMENT_ROOT'] . "/common/top-navbar.php"; ?>
    </header>

    <main>
        <!-- Start breadcrumb -->
        <?php require $_SERVER['DOCUMENT_ROOT'] . "/common/breadcrumb.php"; ?>
        <!-- End breadcrumb -->
        <?php require $_SERVER['DOCUMENT_ROOT'] . "/common/announcement.php"; ?>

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
                </div>
            </div>
            <!-- Start categories search -->
            <ul class="nav pills-primary d-flex justify-content-center text-center my-3" role="tablist">
                <?php require("php/monasbat-look-up.php"); ?>
                <?php
                for ($monasbaCounter = 0; $monasbaCounter < $nbMonasbat; $monasbaCounter++) {
                    echo '
                            <li class="nav-item">
                                <a class="nav-link chip" href="' . $lookUpMonasbaLink[$monasbaCounter] . '" role="tab">
                                ' . $lookUpMonasba[$monasbaCounter] . '</a>
                            </li>
                            ';
                }
                ?>
            </ul>
            <!-- End categories search -->
        </section>
        <!-- End title and description -->

        <!-- Start La7n el shahr -->
        <?php if ($rowLa7nShahr && $rowLa7nElShahr) { ?>
            <div class="container bg-light py-3 my-3">
                <h2 class="fw-light">لحن الشهر</h2>
                <ul class="list-unstyled text-large px-2">
                    <li>
                        <i class="me-2 fas fa-calendar text-la7n"></i>
                        <?php echo $rowLa7nShahr['SeasonDescription']; ?>
                    </li>
                    <li>
                        <i class="me-2 fas fa-gift text-la7n"></i>
                        <?php echo $rowLa7nShahr['La7nDescription']; ?>
                    </li>
                </ul>
                <div class="card py-5 px-2 bg-white">
                    <?php
                    $rowEntry = $rowLa7nElShahr;
                    require $_SERVER['DOCUMENT_ROOT'] . "/cards/la7nEntry.php";
                    ?>
                </div>
            </div>
        <?php } ?>
        <!-- End La7n el shahr -->


        <!-- Start Disclainer Section -->
        <?php
        if ($userLoggedIn == 0) {
            echo '
        <div class="alert alert-warning container" role="alert">
            <i class="fas fa-lg fa-user-circle"></i>
            انت حالياً مش logged in. فمش هانعرف نسجّل حفظك للألحان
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
                    <p>
                        إحصائيات الألحان اللي انت حفظتها 📈
                    </p>

                    <!--<h4>حسب المستوى</h4>-->
                    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 mb-5">
                        <?php
                        for ($monasbaCounter = 0; $monasbaCounter < $MaxDiffiultyLevel; $monasbaCounter++) {
                            echo '
                                    <div class = "col card align-items-center p-3">';
                            $current7efzAl7an = 0;
                            for ($j = 0; $j < count($Nb7efzLevel); $j++) {
                                if ($Nb7efzLevel[$j] == $monasbaCounter + 1) {
                                    $current7efzAl7an = $Nb7efzAl7anLevel[$j];
                                    break;
                                }
                            }
                            $currentPercent = round(($current7efzAl7an / $NbAl7anLevel[$monasbaCounter]) * 100);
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
                                    "مستوى #1",
                                    "مستوى #2",
                                    "مستوى #3",
                                    "مستوى #4",
                                ];


                            echo '
                                <div>
                                    <a onclick = "showTab(' . ($monasbaCounter + 1) . ');" class="fw-bold my-2 me-5">' . $lookUpMostawaLink[$monasbaCounter] . '</a>
                                    <span class="my-2"><span><strong>' . $current7efzAl7an . '</strong> من </span>' . $NbAl7anLevel[$monasbaCounter] . '</span>
                                </div>

                                <div onclick = "showTab(' . ($monasbaCounter + 1) . ');" class="pie animate no-round bg-light" style="--p:' . $currentPercent . ';--c:' . $currentColor . ';--b:10px"> ' . $currentPercent . '%</div>
                                    <p class = "text-muted"><small>' . $message . '</small></p>
                                ';
                            echo '
                                    </div>
                                ';
                        }
                        ?>
                        <!--</section>
                    </div>-->
                    </div>
                    <!--<hr>
                    <h4>حسب المناسبة</h4>
                    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 mt-5 mb-3">
                        <?php
                        // 1st step: by Monasba
                        for ($monasbaCounter = 0; $monasbaCounter < $nbMonasbat; $monasbaCounter++) {
                            $monasbaLink = $lookUpMonasbaLink[$monasbaCounter];

                            echo '
                            <div class = "col card align-items-center p-3">';
                            $current7efzAl7an = 0;
                            for ($j = 0; $j < count($Nb7efzMonasbat); $j++) {
                                if (strcmp($Nb7efzMonasbat[$j], $Monasbat[$monasbaCounter]) == 0) {
                                    $current7efzAl7an = $Nb7efzAl7anMostawa[$j];
                                    break;
                                }
                            }
                            $currentPercent = round(($current7efzAl7an / $NbAl7anMostawa[$monasbaCounter]) * 100);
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
                                $currentColor = "RebeccaPurple";
                                $message = "قرّبنا نخلّص - برافو ⭐";
                            }

                            $lookUpMonasbaLink =
                                [
                                    "https://madraset-elshamamsa.com/al7an/Osbo3ElAlam.php",
                                    "https://madraset-elshamamsa.com/al7an/Tasbe7a.php",
                                    "https://madraset-elshamamsa.com/al7an/5amasin.php",
                                    "https://madraset-elshamamsa.com/al7an/ElSomElKebir.php",
                                    "https://madraset-elshamamsa.com/al7an/Odas.php",
                                    "https://madraset-elshamamsa.com/al7an/Monasbat.php",
                                    "https://madraset-elshamamsa.com/al7an/MiladGhotas.php",
                                    "https://madraset-elshamamsa.com/al7an/Raf3B5or.php",
                                    "https://madraset-elshamamsa.com/al7an/SomElRosol.php",
                                    "https://madraset-elshamamsa.com/al7an/SomEl3adra.php",
                                    "https://madraset-elshamamsa.com/al7an/Nayroz.php",
                                    "https://madraset-elshamamsa.com/al7an/Keyahk.php"
                                ];

                            echo '
                                <div>
                                    <a href="' . $monasbaLink . '" class = "fw-bold my-2 me-5">' . $Monasbat[$monasbaCounter] . '</a>
                                    <span class = "my-2"><span><strong>' . $current7efzAl7an . '</strong> من </span>' . $NbAl7anMostawa[$monasbaCounter] . '</span>
                                </div>

                                <div onclick = "window.location = ' . $Monasbat[$monasbaCounter] . ';" class="pie animate no-round bg-light" style="--p:' . $currentPercent . ';--c:' . $currentColor . ';--b:10px"> ' . $currentPercent . '%</div>
                                <p class = "text-muted"><small>' . $message . '</small></p>

                            ';
                            echo '
                            </div>
                            ';
                        }

                        ?>
                    </div>-->
                </div>
                <?php
                $levelTitles = array(
                    "مستوى #1 (سهل)",
                    "مستوى #2 (متوسط)",
                    "مستوى #3 (صعب)",
                    "مستوى #4 (صعب جداً)"
                );
                $levelDescriptions = array(
                    "ألحان ممكن نبدأ حفظ بيها ... ألحان معروفة و قصيرة و لحنها و كلامها سهل",
                    "ألحان أصعب أو أطول شوية من ألحان المستوى الأول، و مش كل الناس عارفاها",
                    "دي ألحان صعبة شوية ... محتاجة تتسمع كويس أو تتسلّم عشان تتحفظ",
                    "دي الألحان الصعبة الطويلة اللي محتاجة وقت في حفظها"
                );

                $imagePaths = array(
                    "https://assets.madraset-elshamamsa.com/images/al7an/learn/Startup_Monochromatic.svg",
                    "https://assets.madraset-elshamamsa.com/images/al7an/learn/Winner_Monochromatic.svg",
                    "https://assets.madraset-elshamamsa.com/images/al7an/learn/Winner_TwoColor.svg",
                    "https://assets.madraset-elshamamsa.com/images/al7an/learn/Ranking_Isometric.svg"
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
                            <p class = "text-muted">دوس على المناسبة اللي عايز تبتدي بيها
                            <br>
                            لو علامة الصح اللي جنب اللحن بالأخضر يبقى كده إحنا حفظناه 👏 (بنحفظ كل لحن من ال link بتاعه)
                            </p>
                        </div>
                    </div>';

                    $currentCategory = "";
                    $currentSubCategory = "";
                    $conterMonasba = 0;

                    while ($row = ${"resultLevel" . $i}->fetch_assoc()) {
                        // If we are starting a new category
                        if ($row["Monasba"] != $currentCategory) {
                            // Close the old category if needed
                            if ($currentCategory != "") {
                                echo '    </div>
                                </div>
                                </div>
                                </div>
                                <!-- Accordion wrapper -->';
                            }

                            // Update current category
                            $currentCategory = $row["Monasba"];
                            $conterMonasba++;

                            // Start the new category
                            echo '
                            <div class="accordion my-5" id="accordion' . $i . $conterMonasba . '">
                                <div class="accordion-item">
                                <!-- Card header -->
                                <h2 class="accordion-header" id="heading' . $i . $conterMonasba . '">
                                <button data-mdb-collapse-init class="accordion-button bg-al7an collapsed" type="button" data-mdb-toggle="collapse"
                                data-mdb-target="#collapse' . $i . $conterMonasba . '" aria-expanded="false" aria-controls="collapse' . $i . $conterMonasba . '">
                                    <i class="fas fa-check-circle text-success me-3" id="icon' . $i . $conterMonasba . '"></i>' .
                                $currentCategory .
                                '
                                </button>
                                </h2>
                                  <div id="collapse' . $i . $conterMonasba . '" class="accordion-collapse collapse"
                                  aria-labelledby="heading' . $i . $conterMonasba . '" data-mdb-parent="#accordion' . $i . $conterMonasba . '">
                                  <div class="accordion-body">
                            ';
                        }

                        if ($row["SubCategory"] != $currentSubCategory) {
                            $currentSubCategory = $row["SubCategory"];
                            echo '
                            <hr>
                            <h3 class="text-la7n my-3">' . $currentSubCategory . '</h3>';
                        }

                        // Anyway, insert the la7n card
                        $la7nObject = json_decode($row["la7nText"]);
                        $copticText = $la7nObject->{'la7nCoptic'} ?? [];
                        $arabicText = $la7nObject->{'la7nArabic'} ?? [];
                        $arabicPreview = $arabicText[0] ?? '';
                        $copticPreview = $copticText[0] ?? '';

                        echo '
                        <div class="d-flex align-items-center py-3">';
                        $knowsLa7n = 0;
                        if ($userID > 0) {
                            foreach ($learntAl7anResult as $id) {
                                if ($id == $row["La7nID"]) {
                                    $knowsLa7n = 1;
                                    break;
                                }
                            }
                        }
                        if ($knowsLa7n == 1)
                            echo '
                                    <div><i class="fas fa-check-circle text-success ms-1 fa-2x"></i></div>';
                        else {
                            echo '
                                    <div><i class="fas fa-check-circle text-muted ms-1 fa-2x"></i></div>';
                            // Update the color of the icon
                            echo '<script type="text/javascript">
                                  var element = document.getElementById("icon' . $i . $conterMonasba . '");
                                  element.classList.add("fa-info-circle");
                                  element.classList.remove("fa-check-circle");
                                  element.classList.remove("text-success");
                                  var headingElement = document.getElementById("heading' . $i . $conterMonasba . '");
                                  headingElement.classList.remove("alert-success");
                                  </script>';
                        }
                        echo '
                                    <div class="ms-3">
                                        <h4 class="mt-0"><a href="' . $row["URL"] . '">' . $row["La7nTitle"] . '</a></h4>
                                        ' . mb_substr($arabicPreview, 0, 50) . ' ...
                                        <br>';
                        if ($copticPreview != "") {
                            echo '
                                            <span class="coptic-text" dir="ltr"> ' . mb_substr($copticPreview, 0, 50) . '  ...    </span>';
                        }
                        echo '
                                    </div>
                        </div>
                        ';
                    }

                    echo '    </div>
                    </div>
                    </div>
                    </div>
                    <!-- Accordion wrapper -->
                    </div>';
                }
                ?>
            </div>
            <!-- Pills content -->
        </div>


        <!-- Start Contact Us Section -->
        <?php
        $stringForContactUs = "إيه رأيك في فكرة و طريقة الصفحة دي؟ هل بتساعدك تتحمّس أكتر و تقدر تعرف و تصلّي ألحان أكتر؟ ...";
        require $_SERVER['DOCUMENT_ROOT'] . '/common/contact-us-form.php'; ?>
        </div>
        <!-- End Contact Us Section-->

    </main>
    <div>
        <?php require $_SERVER['DOCUMENT_ROOT'] . "/common/footer.php"; ?>
    </div>

    <!-- SCRIPTS -->
    <?php require $_SERVER['DOCUMENT_ROOT'] . '/common/script-includes.php'; ?>
    <script src="https://madraset-elshamamsa.com/js/validate-forms.js?v=<?php echo @filemtime($_SERVER['DOCUMENT_ROOT'] . '/js/validate-forms.js'); ?>"></script>

    <script>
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