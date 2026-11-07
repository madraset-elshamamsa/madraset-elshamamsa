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

</head>

<body>

    <header>
        <?php
        $librarySearchShortcut = true;
        include $_SERVER['DOCUMENT_ROOT'] . "/common/top-navbar.php";
        ?>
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
                    <!-- Start category shortcuts -->
                    <ul class="nav md-pills pills-primary d-flex justify-content-center text-center">
                        <li class="nav-item">
                            <a class="nav-link text-reset" data-taqs-category href="?category=<?= rawurlencode('مقال') ?>">
                                <span style="font-size:50px">
                                    📖
                                </span>
                                <br> مقال</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-reset" data-taqs-category href="?category=<?= rawurlencode('معلومة سريعة') ?>">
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
                            <a class="nav-link text-reset" data-taqs-category href="?category=<?= rawurlencode('خاص بالشمامسة') ?>">
                                <span style="font-size:50px">
                                    🔐
                                </span>
                                <br> خاص بالشمامسة</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-reset" data-taqs-category href="?category=<?= rawurlencode('الأعياد و الأصوام') ?>">
                                <span style="font-size:50px">
                                    📅
                                </span>
                                <br> الأعياد و الأصوام</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-reset" data-taqs-category href="?category=<?= rawurlencode('أسرار الكنيسة') ?>">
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
                        <div id="taqsFeatured" class="container bg-light py-3 my-5">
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

            <div id="taqsBrowse" dir="ltr" class="card p-3 mb-5">
                <table dir="rtl" class="table-lg w-100" id="articleTable">
                    <thead class="d-none">
                        <tr><th>الموضوع</th><th>نوع الموضوع</th></tr>
                    </thead>
                    <tbody>
                        <?php
                        $plainArticleText = static fn ($text) => trim(strip_tags(preg_replace(
                            '~<br\s*/?>|</p>~iu',
                            ' ',
                            html_entity_decode((string) $text, ENT_QUOTES | ENT_HTML5, 'UTF-8')
                        )));
                        foreach ($taqsArticles as $rowEntry) {
                            $category = trim((string) $rowEntry['Category']);
                            $summary = $plainArticleText($rowEntry['Summary']);
                            $searchRecord = $encodeLibrarySearchRecord([
                                'id' => (string) $rowEntry['ID'],
                                'title' => $plainArticleText($rowEntry['Title']),
                                'url' => $rowEntry['URL'],
                                'metadata' => $category,
                                'category' => $category,
                                'keywords' => $plainArticleText($rowEntry['Tags']),
                                'preview' => $summary,
                                'body' => [$summary],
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
        <?php
        $stringForContactUs = "إيه رأيك في المكتبة دي و محتوى و طريقة المعلومات الطقسية؟ هل بيساعدك تفهم و تعيش ترتيب الكنيسة بطريقة بسيطة؟ هل بقيت تحب أكتر الليتورجيا؟ ...";
        include $_SERVER['DOCUMENT_ROOT'] . '/common/contact-us-form.php'; ?>
        <!-- End Contact Us Section-->

    </main>
    <div>
        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/footer.php"); ?>
    </div>

    <!-- SCRIPTS -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/script-includes.php'; ?>
    <script src="https://madraset-elshamamsa.com/js/validate-forms.js"></script>
    <script src="/js/search-engine.js?v=2"></script>

    <script src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>
    <script type="module">
        import { mountLibrarySearch } from '/js/library-search.js?v=2';

        const browse = document.getElementById('taqsBrowse');
        const articleTable = document.getElementById('articleTable');
        // DataTables detaches rows outside the current page.
        const records = Array.from(articleTable.querySelectorAll('[data-library-record]'), element => ({
            ...JSON.parse(element.dataset.libraryRecord),
            element,
        }));
        document.querySelectorAll('img[data-lazysrc]').forEach(img => {
            img.loading = 'lazy';
            img.src = img.dataset.lazysrc;
        });

        const $ = window.jQuery;
        const table = $?.fn.DataTable ? $(articleTable).DataTable({
            dom: 'tip',
            language: {
                info: 'إظهار _START_ إلى _END_ من _TOTAL_ مقال',
                infoEmpty: '',
                infoFiltered: '',
                zeroRecords: 'مافيش مقال في التصفية دي',
                paginate: { previous: 'السابق', next: 'التالي' },
            },
            ordering: false,
            columnDefs: [{ targets: 1, visible: false }],
        }) : null;

        if (table) {
            $(articleTable).on('page.dt', () => browse.scrollIntoView({ block: 'start' }));
        }

        const librarySearch = mountLibrarySearch({
            root: document.querySelector('[data-library-search]'),
            results: document.getElementById('library-search-results'),
            browse,
            featured: document.getElementById('taqsFeatured'),
            records,
            shortcut: document.querySelector('[data-library-search-shortcut]'),
            fallback: window.LocalSearch,
            renderBrowse: table ? ({ category }) => {
                const pattern = category ? '^' + $.fn.dataTable.util.escapeRegex(category) + '$' : '';
                const categoryColumn = table.column(1);
                if (categoryColumn.search() !== pattern) categoryColumn.search(pattern, true, false).draw();
            } : undefined,
        });

        for (const link of document.querySelectorAll('[data-taqs-category]')) {
            link.addEventListener('click', event => {
                if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
                event.preventDefault();
                const category = new URL(link.href).searchParams.get('category');
                if (!librarySearch.setFilter('category', category)) librarySearch.search(category);
            });
        }

    </script>

</body>

</html>
