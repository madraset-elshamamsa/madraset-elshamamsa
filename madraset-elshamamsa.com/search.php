<?php include("php/search-start.php"); ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- Start Generic parts -->
    <?php include 'common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = "صفحة البحث | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";

    // For breadcrumb
    $libraryContainer = ""; // Nesting level 1
    $pageShortTitle = "صفحة البحث"; // Nesting level 2
    ?>

    <title><?php echo $pageTitle; ?></title>

    <?php $pageDescription = "دوّر على اللي أنت عايزه في كل أقسام و مكتبات موقعنا";
    echo '<meta name="description" content="' . $pageDescription . '">'; ?>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/instantsearch.css@8.5.1/themes/reset-min.css"
        integrity="sha256-KvFgFCzgqSErAPu6y9gz/AhZAvzK48VJASu3DpNLCEQ=" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/instantsearch.css@8.5.1/themes/satellite-min.css"
        integrity="sha256-woeV7a4SRDsjDc395qjBJ4+ZhDdFn8AqswN1rlTO64E=" crossorigin="anonymous">

    <style>
        @font-face {
            font-family: 'CopticFont';
            src: url('https://assets.madraset-elshamamsa.com/fonts/Avva_Shenouda/Avva_Shenouda.ttf') format('truetype'),
                url('https://assets.madraset-elshamamsa.com/fonts/Avva_Shenouda/avva_shenouda-webfont.woff2') format('woff2'),
                url('https://assets.madraset-elshamamsa.com/fonts/Avva_Shenouda/avva_shenouda-webfont.woff') format('woff');
            /*unicode-range: U+0-10FFFF;*/
        }

        .coptic-text {
            font-family: 'CopticFont';
            direction: ltr;
        }

        /* Search Algolia styles */
        .ais-SearchBox {
            margin: 1em 0;
        }

        .ais-Pagination {
            margin-top: 1em
        }

        .search-panel {
            display: flex;
        }

        .search-panel__filters {
            flex: 1;
            min-height: 380px;
            /* to avoid CLS */
        }

        .search-panel__results {
            flex: 3;
        }

        .ais-Highlight-highlighted {
            color: inherit;
            font-size: inherit;
        }

        #searchbox {
            margin-bottom: 2rem;
        }

        #pagination {
            margin: 2rem auto;
            text-align: center;
        }

        #related-products,
        .ais-Hits--single {
            margin-top: 1rem;
        }

        .ais-Hits--single article {
            display: flex;
            gap: 1rem;
        }

        .ais-Hits--single img {
            width: 150px;
            height: 150px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .ais-Carousel-item {
            padding: 0.5rem !important;
        }

        .ais-Carousel-list {
            margin: -0.5rem !important;
            grid-auto-columns: calc(22% - 0.5rem) !important;
        }

        .ais-Carousel::before,
        .ais-Carousel::after {
            position: absolute;
            top: 0;
            bottom: 0;
            width: 0.5rem;
            display: block;
            background: rgb(255, 255, 255);
            content: '';
        }

        .ais-Carousel::before {
            left: -0.5rem;
            background: linear-gradient(90deg,
                    rgba(255, 255, 255, 1) 0%,
                    rgba(255, 255, 255, 0) 100%);
        }

        .ais-Carousel::after {
            right: -0.5rem;
            background: linear-gradient(90deg,
                    rgba(255, 255, 255, 0) 0%,
                    rgba(255, 255, 255, 1) 100%);
        }

        .ais-Pagination-list {
            flex-wrap: wrap;
        }

        .ais-InstantSearch {
            min-height: 100vh;
        }

        .ais-Panel-header {
            font-size: 1.25rem !important;
            color: var(--madrasa-dark) !important;
        }

        .ais-RefinementList-checkbox,
        .ais-RefinementList-labelText {
            margin-left: 0.25rem;
        }

        .ais-SearchBox-reset {
            right: 0;
        }

        .ais-SearchBox-input {
            padding-right: 2rem;
        }

        .ais-Highlight-nonHighlighted {
            font-size: 1rem;
        }

        a .ais-Highlight .ais-Highlight-nonHighlighted {
            font-size: 1.1rem;
        }

        /* Relaxed hit styles */
        .ais-Hits-item {
            padding: 1.5rem !important;
            border-bottom: 1px solid #eee;
        }

        .compact-hit h4 {
            font-size: 1.3rem;
            margin-bottom: 0.8rem !important;
        }

        .compact-hit .summary-text {
            font-size: 1.05rem;
            line-height: 1.7;
            white-space: pre-line;
        }

        .seneksar-entry {
            display: block;
            margin-bottom: 5px;
            padding-bottom: 5px;
            border-bottom: 1px dashed #eee;
        }

        .seneksar-entry:last-child {
            border-bottom: none;
        }

        /* ============================================
         * DARK MODE — Algolia InstantSearch overrides
         * ============================================ */

        /* Search box input */
        [data-mdb-theme="dark"] .ais-SearchBox-input {
            background-color: #2d2d2d !important;
            border-color: #404040 !important;
            color: #e0e0e0 !important;
        }

        [data-mdb-theme="dark"] .ais-SearchBox-input:focus {
            background-color: #353535 !important;
            border-color: #5a8dd4 !important;
            color: #e0e0e0 !important;
            outline: none !important;
        }

        [data-mdb-theme="dark"] .ais-SearchBox-input::placeholder {
            color: #9e9e9e !important;
        }

        /* Search box submit / reset / loading icons */
        [data-mdb-theme="dark"] .ais-SearchBox-submit svg,
        [data-mdb-theme="dark"] .ais-SearchBox-reset svg,
        [data-mdb-theme="dark"] .ais-SearchBox-loadingIcon svg {
            fill: #9e9e9e !important;
        }

        [data-mdb-theme="dark"] .ais-SearchBox-submit:hover svg,
        [data-mdb-theme="dark"] .ais-SearchBox-reset:hover svg {
            fill: #6ea8fe !important;
        }

        /* Hits list */
        [data-mdb-theme="dark"] .ais-Hits-list {
            background-color: #2d2d2d !important;
        }

        [data-mdb-theme="dark"] .ais-Hits-item {
            background-color: #2d2d2d !important;
            border-bottom-color: #404040 !important;
            color: #e0e0e0 !important;
        }

        /* Hit links */
        [data-mdb-theme="dark"] .ais-Hits-item a {
            color: #6ea8fe !important;
        }

        [data-mdb-theme="dark"] .ais-Hits-item a:hover {
            color: #90c0ff !important;
        }

        /* Highlight */
        [data-mdb-theme="dark"] .ais-Highlight-highlighted {
            background-color: rgba(110, 168, 254, 0.25) !important;
            color: #6ea8fe !important;
        }

        /* Summary / muted text */
        [data-mdb-theme="dark"] .summary-text.text-muted {
            color: #b0b0b0 !important;
        }

        /* Seneksar dashed separator */
        [data-mdb-theme="dark"] .seneksar-entry {
            border-bottom-color: #404040 !important;
        }

        /* Refinement list (filter panel) */
        [data-mdb-theme="dark"] #brand-list {
            background-color: #2d2d2d !important;
            border-color: #404040 !important;
            color: #e0e0e0 !important;
        }

        [data-mdb-theme="dark"] .ais-Panel-header {
            color: #6ea8fe !important;
            border-bottom-color: #404040 !important;
        }

        [data-mdb-theme="dark"] .ais-RefinementList-item {
            color: #e0e0e0 !important;
        }

        [data-mdb-theme="dark"] .ais-RefinementList-label {
            color: #e0e0e0 !important;
        }

        [data-mdb-theme="dark"] .ais-RefinementList-labelText {
            color: #e0e0e0 !important;
        }

        [data-mdb-theme="dark"] .ais-RefinementList-count {
            background-color: #404040 !important;
            color: #b0b0b0 !important;
        }

        [data-mdb-theme="dark"] .ais-RefinementList-item--selected .ais-RefinementList-count {
            background-color: #3b71ca !important;
            color: #ffffff !important;
        }

        [data-mdb-theme="dark"] .ais-RefinementList-checkbox {
            accent-color: #5a8dd4;
        }

        [data-mdb-theme="dark"] .ais-RefinementList-showMore {
            color: #6ea8fe !important;
        }

        [data-mdb-theme="dark"] .ais-RefinementList-showMore:hover {
            color: #90c0ff !important;
        }

        /* Pagination — must reset background-image since satellite uses a white gradient */
        [data-mdb-theme="dark"] .ais-Pagination-link {
            background-color: #2d2d2d !important;
            background-image: none !important;
            border-color: #404040 !important;
            color: #e0e0e0 !important;
            box-shadow: none !important;
        }

        [data-mdb-theme="dark"] .ais-Pagination-item:not(.ais-Pagination-item--selected):not(.ais-Pagination-item--disabled) .ais-Pagination-link:hover {
            background-color: #2d4a6a !important;
            background-image: none !important;
            border-color: #5a8dd4 !important;
            color: #ffffff !important;
        }

        [data-mdb-theme="dark"] .ais-Pagination-item--selected .ais-Pagination-link {
            background-color: #3a5a7a !important;
            background-image: none !important;
            border-color: #5a8dd4 !important;
            color: #ffffff !important;
            box-shadow: none !important;
        }

        [data-mdb-theme="dark"] .ais-Pagination-item--disabled .ais-Pagination-link {
            background-color: #1e1e1e !important;
            background-image: none !important;
            border-color: #333 !important;
            color: #555 !important;
            box-shadow: none !important;
        }

        /* Carousel edge gradients — replace hardcoded white with dark bg */
        [data-mdb-theme="dark"] .ais-Carousel::before {
            background: linear-gradient(90deg, #1a1a1a 0%, rgba(26, 26, 26, 0) 100%) !important;
        }

        [data-mdb-theme="dark"] .ais-Carousel::after {
            background: linear-gradient(90deg, rgba(26, 26, 26, 0) 0%, #1a1a1a 100%) !important;
        }

        /* Carousel nav buttons */
        [data-mdb-theme="dark"] .ais-Carousel-navigation button {
            background-color: #2d2d2d !important;
            border-color: #404040 !important;
            color: #e0e0e0 !important;
        }

        [data-mdb-theme="dark"] .ais-Carousel-navigation button:hover {
            background-color: #3a5a7a !important;
            color: #ffffff !important;
        }

        /* Empty / no results */
        [data-mdb-theme="dark"] .ais-Hits--empty,
        [data-mdb-theme="dark"] .ais-StateResults {
            color: #9e9e9e !important;
        }

        /* Stats */
        [data-mdb-theme="dark"] .ais-Stats-text {
            color: #9e9e9e !important;
        }
    </style>

</head>

<body>

    <header>
        <?php include("common/top-navbar.php"); ?>
    </header>

    <main>
        <!-- Start breadcrumb -->
        <?php include("common/breadcrumb.php"); ?>
        <!-- End breadcrumb -->
        <?php include("common/announcement.php"); ?>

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
        </section>
        <!-- End title and description -->

        <!-- Ask Zico banner -->
        <div class="container alert alert-primary text-center my-3">
            <strong>معلومة سريعة:</strong> لو عندك سؤال عن أي موضوع إجابنه على الموقع، ممكن
            <a href="/ask-zico.php" class="alert-link">تسأل زيكو</a>.
        </div>

        <div class="container ais-InstantSearch">
            <div class="search-panel d-flex flex-column flex-md-row">
                <div class="search-panel__filters">
                    <div id="brand-list" class="card p-2 m-2 mt-3"></div>
                </div>

                <div class="search-panel__results">
                    <div id="searchbox"></div>
                    <div id="hits"></div>
                    <div id="pagination"></div>
                </div>
            </div>
        </div>
        <!-- Start Contact Us Section -->
        <?php
        $stringForContactUs = "إيه رأيك في الصفحة دي و فكرتها؟ هل هي مفيدة ليك و عرفت بسهولة توصل للحاجة اللي بتدوّر عليها؟ ...";
        include 'common/contact-us-form.php'; ?>
        </div>
        <!-- End Contact Us Section-->


    </main>

    <div>
        <?php include("common/footer.php"); ?>
    </div>
    <!-- SCRIPTS -->
    <?php include 'common/script-includes.php'; ?>
    <script src="https://madraset-elshamamsa.com/js/validate-forms.js?v=<?php echo @filemtime($_SERVER['DOCUMENT_ROOT'] . '/js/validate-forms.js'); ?>"></script>

    <script src="https://cdn.jsdelivr.net/npm/algoliasearch@5.25.0/dist/lite/builds/browser.umd.js"
        integrity="sha256-t31on0KfouV03l7wdB9UyMmUyt/jw0fUrnJTBNmQIbc=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/instantsearch.js@4.78.3/dist/instantsearch.production.min.js"
        integrity="sha256-+oOH+z1DGwjDUSt3zhzpZWmo8FBolovV3I/Mv6xy5PY=" crossorigin="anonymous"></script>
    <script>
        const mapper = {
            "مكتبة الألحان": 'bg-la7n-dark',
            "تأملات في الألحان": 'bg-la7n-dark',
            "طقس": 'bg-taqs-dark',
            "قبطي": 'bg-coptic-dark',
            "تاريخ كنيسة": 'bg-tari5',
            "ملخص الكتاب المقدس": 'bg-primary',
            "تأملات على الآيات": 'bg-verse-dark',
            "كارتون الكتاب المقدس": 'bg-cartoon-dark',
            "وعظات": 'bg-wa3za',
            "كتب و مقالات": 'bg-ketab-dark',
            "معلومات عامة": 'bg-ma3loma-dark',
            "السنكسار": 'bg-tari5',
            "أقوال آباء": 'bg-tari5',
        }
        const {
            liteClient: algoliasearch
        } = window['algoliasearch/lite'];
        const searchClient = algoliasearch('IBYN6J0RV7', '709cd017180197ce64d668bbd2d841ff');

        // Render the InstantSearch.js wrapper
        const initQuery = <?php echo "'" . $queryParameter . "'"; ?> ?? "";
        const search = instantsearch({
            indexName: 'shamamsaMEF',
            searchClient,
            initialUiState: {
                shamamsaMEF: {
                    query: initQuery,
                },
            },
            insights: true, // To check if this is needed
        });

        search.addWidgets([
            instantsearch.widgets.searchBox({
                container: '#searchbox',
                queryHook(query, search) {
                    search(query);
                },
            }),

            instantsearch.widgets.hits({
                container: '#hits',
                templates: {
                    item: (hit, {
                        html,
                        components
                    }) => {
                        let summaryHtml;

                        // Seneksar: make each entry on a new line
                        if (hit.Library === "السنكسار") {
                            const summaryText = hit._highlightResult?.Summary?.value || hit.Summary || "";
                            // Split by common delimiters (replace with new lines based on dash) and wrap in spans
                            const parts = summaryText.split("- ").filter(p => p.trim() !== "");
                            // replace with new line
                            const partsWithNewlines = parts.map(p => p.trim()).join('\n- ');
                            summaryHtml = html`${partsWithNewlines}`;
                        }
                        // Bible: extract summary only, remove She3ar
                        else if (hit.Library === "ملخص الكتاب المقدس") {
                            let mola5as = "";
                            try {
                                const parsed = JSON.parse(hit.Summary);
                                mola5as = parsed.Mola5as || "";
                            } catch (e) {
                                mola5as = hit.Summary || "";
                            }
                            // Also remove She3ar if it's there as text
                            mola5as = mola5as.split(/الشعار:|الآية:/)[0].trim();
                            summaryHtml = html`${mola5as}`;
                        }
                        else {
                            summaryHtml = components.Highlight({ hit, attribute: 'Summary' });
                        }

                        return html`
                            <article class="compact-hit w-100">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <h4 class="mb-0">
                                        <a href="${hit.URL}">${components.Highlight({ hit, attribute: 'Title' })}</a>
                                    </h4>
                                    <span class="badge badge-pill h6 ${mapper[hit.Library] || 'bg-secondary'} "># ${hit.Library}</span>
                                </div>
                                <div class="summary-text text-muted">
                                    ${summaryHtml}
                                </div>
                            </article>
                        `;
                    },
                },
            })
        ]);

        search.addWidgets([
            instantsearch.widgets.panel({
                templates: {
                    header: 'المكتبة'
                },
            })(instantsearch.widgets.refinementList)({
                container: '#brand-list',
                attribute: 'Library',
            }),

            instantsearch.widgets.configure({
                hitsPerPage: 10
            }),

            instantsearch.widgets.pagination({
                container: '#pagination',
            })
        ]);

        search.start();
    </script>
</body>

</html>