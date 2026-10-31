<?php require("php/al7an-library-start.php"); ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- Start Generic parts -->
    <?php require $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = "مكتبة الألحان | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";

    // For breadcrumb
    $libraryContainer = ""; // Nesting level 1
    $pageShortTitle = "مكتبة الألحان"; // Nesting level 2
    ?>

    <title><?php echo $pageTitle; ?></title>
    <meta property="og:title" content="<?php echo $pageTitle; ?>" />

    <meta name="keywords"
        content="مكتبة الألحان، ألحان الكنيسة الأرثوذكسية، ألحان قبطية بالهزات، ألحان مكتوبة، كلمات الألحان، سماع الألحان الكنسية، تحميل ألحان الكنيسة">

    <?php $pageDescription = "هنا نقدر نسمع و نفهم و نتعلّم ألحان الكنيسة 💡 لغة السما اللي بها نشارك السمائيين تسبحتهم 🙏";
    echo '<meta name="description" content="' . $pageDescription . '">'; ?>
    <meta property="og:description" content="<?php echo $pageDescription; ?> ">

    <!-- URL -->
    <meta property="og:url" content="https://madraset-elshamamsa.com/al7an" />

    <!-- Image -->
    <meta property="og:image" content="https://assets.madraset-elshamamsa.com/images/Al7anMusic.jpg" />

    <!-- Specific CSS for al7an -->
    <link href="https://assets.madraset-elshamamsa.com/static-js-css/la7nGeneration/la7nGeneration.min.css?v=2" rel="stylesheet">

    <style>
        .al7an-card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 1.5rem;
        }

        @media (max-width: 768px) {
            .al7an-card-grid {
                grid-template-columns: 1fr;
            }
        }

        .filter-chip {
            cursor: pointer;
            transition: all 0.2s;
            user-select: none;
        }

        .filter-chip.active {
            background-color: #2F2D2E !important;
            color: white !important;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .al7an-grid-item {
            transition: transform 0.3s ease;
        }

        .al7an-grid-item:hover {
            transform: translateY(-5px);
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
                    <div class="row text-center my-3">
                        <div class="col-12 col-md-4 mb-4 mb-md-0">
                            <div class="shadow-3-strong d-flex align-items-center justify-content-center mx-auto rounded-circle bg-al7an"
                                style="width: 60px; height: 60px;">
                                <i class="fas fa-glasses fa-lg text-white"></i>
                            </div>
                            <h5 class="mt-3">كتابة اللحن</h5>
                            <p class="mb-md-0 fw-light">
                                كتابة واضحة مع الهزّات للألحان الطويلة
                            </p>
                        </div>

                        <div class="col-12 col-md-4 mb-4 mb-md-0">
                            <div class="shadow-3-strong d-flex align-items-center justify-content-center mx-auto rounded-circle bg-al7an"
                                style="width: 60px; height: 60px;">
                                <i class="fas fa-list-ol fa-lg text-white"></i>
                            </div>
                            <h5 class="mt-3">منهج ألحان</h5>
                            <p class="mb-md-0 fw-light">
                                منهج لتعلّم الألحان حسب مستوى الصعوبة
                            </p>
                        </div>

                        <div class="col-12 col-md-4 mb-4 mb-md-0">
                            <div class="shadow-3-strong d-flex align-items-center justify-content-center mx-auto rounded-circle bg-al7an"
                                style="width: 60px; height: 60px;">
                                <i class="fas fa-key fa-lg text-white"></i>
                            </div>
                            <h5 class="mt-3">شرح اللحن</h5>
                            <p class="mb-md-0 fw-light">
                                معلومات و تأمل عن اللحن
                            </p>
                        </div>
                    </div>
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
            <!-- Start Promo Section -->
            <?php require("learn/learn-promo.php"); ?>
            <!-- End Promo Section -->
            <!-- Start Promo Section -->
            <div class="alert alert-warning container text-large text-center rounded" role="alert">
                <i class="fab fa-soundcloud fa-lg me-2"></i>
                تقدر تسمع الألحان على
                <a href="https://soundcloud.com/shamamsa-mef" class="alert-link">
                    قناة المدرسة على SoundCloud
                </a>
            </div>
            <!-- End Promo Section -->
        </section>
        <!-- End title and description -->

        <section class="container mt-3">
            <!-- Start Faceted Search -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card p-3 shadow-1-soft">
                        <div class="input-group mb-3">
                            <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                            <input type="search" id="al7anSearch" class="form-control border-start-0 py-2" placeholder="بتدوّر على إيه؟" aria-label="Search">
                        </div>
                        
                        <div class="mb-3">
                            <div class="fw-bold mb-2 small text-muted"><i class="fas fa-filter me-1"></i> فلتر بالمناسبة:</div>
                            <div class="d-flex flex-wrap gap-2" id="monasbaFilters">
                                <span class="badge badge-pill badge-light border filter-chip active" data-filter="all">الكل</span>
                                <?php
                                for ($i = 0; $i < $nbMonasbat; $i++) {
                                    $mName = htmlspecialchars($lookUpMonasba[$i], ENT_QUOTES);
                                    echo '<span class="badge badge-pill badge-light border filter-chip" data-filter="' . $mName . '">' . $lookUpMonasba[$i] . '</span>';
                                }
                                ?>
                            </div>
                        </div>

                        <div>
                            <div class="fw-bold mb-2 small text-muted"><i class="fas fa-signal me-1"></i> مستوى الصعوبة:</div>
                            <div class="d-flex flex-wrap gap-2" id="difficultyFilters">
                                <span class="badge badge-pill badge-light border filter-chip active" data-filter="all">الكل</span>
                                <span class="badge badge-pill badge-light border filter-chip" data-filter="1">سهل</span>
                                <span class="badge badge-pill badge-light border filter-chip" data-filter="2">متوسط</span>
                                <span class="badge badge-pill badge-light border filter-chip" data-filter="3">صعب</span>
                                <span class="badge badge-pill badge-light border filter-chip" data-filter="4">صعب جداً</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Faceted Search -->

            <!-- Start La7n gedid -->
            <?php
            if ($showRecentLa7n == true) {
                echo '
                    <div class="container bg-light py-5 my-3">
                        <h2 class="fw-light">لحن جديد</h2>
                            <div class="card p-2 bg-white">';
                $rowEntry = $rowRecentLa7n;
                require $_SERVER['DOCUMENT_ROOT'] . "/cards/la7nEntry.php";
                echo '
                            </div>
                    </div>';
                $showRecentLa7n = false; // no need to show it again in the next section
            }
            ?>
            <!-- End La7n gedid -->

            <!-- Start Search section -->
            <div id="al7anGrid" class="al7an-card-grid mb-5 pb-5">
                <?php
                while ($rowEntry = $resultAl7an->fetch_assoc()) {
                    $searchKeywords = phpLocalSearchText($rowEntry["la7nText"] . " " . $rowEntry["Keywords"] . " " . $rowEntry["La7nTitle"]);
                    echo '<div class="al7an-grid-item" 
                               data-monasba="' . htmlspecialchars($rowEntry["Monasba"], ENT_QUOTES) . '" 
                               data-difficulty="' . $rowEntry["DifficultyLevel"] . '" 
                               data-search="' . htmlspecialchars($searchKeywords, ENT_QUOTES) . '">';
                    echo '<div class="card h-100 p-2 shadow-sm border-0">';
                    require $_SERVER['DOCUMENT_ROOT'] . "/cards/la7nEntry.php";
                    echo '</div>';
                    echo '</div>';
                }
                ?>
            </div>
            <!-- End Search section -->
            <div id="noResults" class="text-center py-5 d-none">
                <i class="fas fa-search fa-3x text-muted mb-3"></i>
                <h5>مافيش لحن باللي انت بتدوّر عليه</h5>
            </div>
        </section>
        <!-- End Al7an tab -->

        <!-- Start Contact Us Section -->
        <?php
        $stringForContactUs = "إيه رأيك في المكتبة دي و طريقة عرض و البحث عن الألحان؟ هل بتساعدك تلاقي اللحن اللي بتدوّر عليه و تشجّعك تحفظ ألحان جديدة؟ ...";
        require $_SERVER['DOCUMENT_ROOT'] . '/common/contact-us-form.php'; ?>
        <!-- End Contact Us Section-->

    </main>
    <div>
        <?php require $_SERVER['DOCUMENT_ROOT'] . "/common/footer.php"; ?>
    </div>

    <!-- SCRIPTS -->
    <?php require $_SERVER['DOCUMENT_ROOT'] . '/common/script-includes.php'; ?>
    <script src="https://madraset-elshamamsa.com/js/validate-forms.js"></script>
    <script src="/js/search-engine.js?v=2"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const searchInput = document.getElementById('al7anSearch');
            const monasbaFilters = document.querySelectorAll('#monasbaFilters .filter-chip');
            const difficultyFilters = document.querySelectorAll('#difficultyFilters .filter-chip');
            const items = document.querySelectorAll('.al7an-grid-item');
            const noResults = document.getElementById('noResults');
            const searchDocuments = new Map(Array.from(items, item => [item, LocalSearch.prepare(item.getAttribute('data-search'))]));

            let activeMonasba = 'all';
            let activeDifficulty = 'all';
            let searchQuery = '';

            const applyFilters = () => {
                let count = 0;
                const preparedQuery = LocalSearch.prepare(searchQuery);
                items.forEach(item => {
                    const monasba = item.getAttribute('data-monasba');
                    const difficulty = item.getAttribute('data-difficulty');
                    const searchData = searchDocuments.get(item);

                    const matchesMonasba = activeMonasba === 'all' || monasba === activeMonasba;
                    const matchesDifficulty = activeDifficulty === 'all' || difficulty === activeDifficulty;
                    const matchesSearch = LocalSearch.scorePrepared(searchData, preparedQuery) !== null;

                    if (matchesMonasba && matchesDifficulty && matchesSearch) {
                        item.classList.remove('d-none');
                        count++;
                    } else {
                        item.classList.add('d-none');
                    }
                });

                if (count === 0) {
                    noResults.classList.remove('d-none');
                } else {
                    noResults.classList.add('d-none');
                }
            };

            // Search box from navbar hook
            const externalSearch = document.getElementById('search-box');
            if(externalSearch) {
                externalSearch.addEventListener('input', (e) => {
                    const val = e.target.value;
                    if(val) {
                        searchInput.value = val;
                        searchQuery = prepareSearchString(val);
                        e.target.value = '';
                        searchInput.focus();
                        applyFilters();
                        window.scrollTo({
                            top: searchInput.offsetTop - 100,
                            behavior: 'smooth'
                        });
                    }
                });
            }

            searchInput.addEventListener('input', (e) => {
                searchQuery = prepareSearchString(searchInput.value);
                applyFilters();
            });

            monasbaFilters.forEach(chip => {
                chip.addEventListener('click', () => {
                    monasbaFilters.forEach(c => c.classList.remove('active'));
                    chip.classList.add('active');
                    activeMonasba = chip.getAttribute('data-filter');
                    applyFilters();
                });
            });

            difficultyFilters.forEach(chip => {
                chip.addEventListener('click', () => {
                    difficultyFilters.forEach(c => c.classList.remove('active'));
                    chip.classList.add('active');
                    activeDifficulty = chip.getAttribute('data-filter');
                    applyFilters();
                });
            });

            // Handle direct link with query
            const urlParams = new URLSearchParams(window.location.search);
            const q = urlParams.get('q');
            if (q) {
                searchInput.value = q;
                searchQuery = prepareSearchString(q);
                applyFilters();
                setTimeout(() => {
                    searchInput.scrollIntoView({ behavior: 'smooth', block: 'center'});
                }, 500);
            }

            ReLoadImages();
        });

        // External function called by cards if needed
        function searchTable(searchStr) {
            const searchInput = document.getElementById('al7anSearch');
            if(searchInput) {
                searchInput.value = searchStr;
                searchInput.dispatchEvent(new Event('input'));
                searchInput.scrollIntoView({ behavior: 'smooth', block: 'center'});
            }
        }

        // Reload images async
        function ReLoadImages() {
            document.querySelectorAll('img[data-lazysrc]').forEach(img => {
                img.src = img.getAttribute('data-lazysrc');
            });

            const badge = document.getElementById("newBadge");
            if (badge) {
                badge.style.display = "none";
                badge.style.display = "inline";
            }
        }
    </script>

</body>

</html>