<?php
require "php/al7an-library-start.php";
require_once $_SERVER['DOCUMENT_ROOT'] . '/elearning/legacy-coptic-converter.php';
?>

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
        <?php
        $librarySearchShortcut = true;
        require $_SERVER['DOCUMENT_ROOT'] . "/common/top-navbar.php";
        ?>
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
            <?php
            $occasions = array_slice($lookUpMonasba, 0, $nbMonasbat);
            $librarySearchFilters = [
                'occasion' => ['label' => 'المناسبة', 'options' => array_combine($occasions, $occasions)],
                'difficulty' => ['label' => 'مستوى الصعوبة', 'options' => [
                    1 => 'سهل', 2 => 'متوسط', 3 => 'صعب', 4 => 'صعب جداً',
                ]],
            ];
            $librarySearchCopticKeyboard = true;
            require $_SERVER['DOCUMENT_ROOT'] . '/common/library-search.php';
            ?>

            <!-- Start La7n gedid -->
            <?php
            if ($showRecentLa7n == true) {
                echo '
                    <div id="al7anFeatured" class="container bg-light py-5 my-3">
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
                $plainLyric = static fn ($line) => trim(strip_tags(elearning_normalize_source_breaks(
                    html_entity_decode($line, ENT_QUOTES | ENT_HTML5, 'UTF-8')
                )));
                while ($rowEntry = $resultAl7an->fetch_assoc()) {
                    $hymnText = json_decode($rowEntry['la7nText'] ?? '');
                    $arabicVerses = array_values(array_filter(array_map(
                        $plainLyric,
                        array_filter((array) ($hymnText->la7nArabic ?? []), 'is_string')
                    ), static fn ($line) => $line !== ''));
                    $copticVerses = array_filter((array) ($hymnText->la7nCoptic ?? []), 'is_string');
                    $unicodeVerses = array_map('elearning_convert_avva_shenouda', $copticVerses);
                    $searchableVerses = array_merge(
                        $unicodeVerses,
                        $copticVerses,
                        (array) ($hymnText->la7nMo3arrab ?? []),
                        (array) ($hymnText->OtherLanguage->OtherLanguageText ?? []),
                        (array) ($hymnText->OtherLanguage->OtherLanguageMo3arrabText ?? [])
                    );
                    $searchableVerses = array_values(array_unique(array_merge($arabicVerses, array_map(
                        $plainLyric,
                        array_filter($searchableVerses, 'is_string')
                    ))));
                    $searchRecord = $encodeLibrarySearchRecord([
                        'id' => (string) $rowEntry['La7nID'],
                        'title' => html_entity_decode(strip_tags($rowEntry['La7nTitle']), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                        'url' => $rowEntry['URL'],
                        'metadata' => $rowEntry['Monasba'],
                        'occasion' => $rowEntry['Monasba'],
                        'difficulty' => (string) $rowEntry['DifficultyLevel'],
                        'keywords' => $rowEntry['Keywords'],
                        'preview' => $arabicVerses[0] ?? '',
                        'body' => $searchableVerses,
                    ]);
                    echo '<div class="al7an-grid-item" data-library-record="' . $searchRecord . '">';
                    echo '<div class="card h-100 p-2 shadow-sm border-0">';
                    require $_SERVER['DOCUMENT_ROOT'] . "/cards/la7nEntry.php";
                    echo '</div>';
                    echo '</div>';
                }
                ?>
            </div>
            <!-- End Search section -->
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
    <script src="/elearning/js/coptic-keyboard.js"></script>
    <script type="module">
        import { mountLibrarySearch } from '/js/library-search.js?v=5';

        const browse = document.getElementById('al7anGrid');
        const librarySearch = mountLibrarySearch({
            root: document.querySelector('[data-library-search]'),
            results: document.getElementById('library-search-results'),
            browse,
            featured: document.getElementById('al7anFeatured'),
            records: Array.from(browse.querySelectorAll('[data-library-record]'), element => ({
                ...JSON.parse(element.dataset.libraryRecord),
                element,
            })),
            shortcut: document.querySelector('[data-library-search-shortcut]'),
            fallback: window.LocalSearch,
            copticKeyboard: window.CopticKeyboard,
        });
        window.searchTable = query => {
            if (!librarySearch.setFilter('occasion', query)) librarySearch.search(query);
        };

        document.querySelectorAll('img[data-lazysrc]').forEach(img => {
            img.loading = 'lazy';
            img.src = img.dataset.lazysrc;
        });
    </script>

</body>

</html>
