<?php include("php/bible-summary-start.php"); ?>
<?php include $_SERVER['DOCUMENT_ROOT'] . "/common/library-store.php"; ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- Start Generic parts -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = "ملخص الكتاب المقدس | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";

    // For breadcrumb
    $libraryContainer = ""; // Nesting level 1
    $pageShortTitle = "ملخص الكتاب المقدس"; // Nesting level 2
    ?>

    <title><?php echo $pageTitle; ?></title>
    <meta property="og:title" content="<?php echo $pageTitle; ?>" />

    <meta name="keywords"
        content="ملخص أسفار الكتاب المقدس بالصور، ملخص أسفار الكتاب المقدس بطريقة شيقة، BibleProject بالعربي، مكتبة الكتاب المقدس">

    <?php $pageDescription = $librariesDescription["bible"];
    echo '<meta name="description" content="' . $pageDescription . '">'; ?>
    <meta property="og:description" content="<?php echo $pageDescription; ?> ">

    <?php $pageDescription = "تلخيص أسفار الكتاب المقدس في مجموعة من الصور و شرح بسيط";
    echo '<meta name="description" content="' . $pageDescription . '">'; ?>

    <!-- URL -->
    <meta property="og:url" content="https://madraset-elshamamsa.com/articles/html/bibleSummary.php" />

    <!-- Image -->
    <meta property="og:image" content="https://assets.madraset-elshamamsa.com/images/Bible.png" />

    <link href="https://cdn.datatables.net/1.10.23/css/jquery.dataTables.min.css" rel="stylesheet">

    <style>

        /** Animations **/
        .animation {
            -webkit-animation-duration: 4s;
            animation-duration: 4s;
            -webkit-animation-fill-mode: both;
            animation-fill-mode: both;
        }

        @media (prefers-reduced-motion) {
            .animation {
                -webkit-transition: none !important;
                transition: none !important;
                -webkit-animation: unset !important;
                animation: unset !important
            }
        }

        @-webkit-keyframes pulse {
            0% {
                -webkit-transform: scaleX(1);
                transform: scaleX(1)
            }

            50% {
                -webkit-transform: scale3d(1.1, 1.1, 1.1);
                transform: scale3d(1.1, 1.1, 1.1)
            }

            to {
                -webkit-transform: scaleX(1);
                transform: scaleX(1)
            }
        }

        @keyframes pulse {
            0% {
                -webkit-transform: scaleX(1);
                transform: scaleX(1)
            }

            50% {
                -webkit-transform: scale3d(1.1, 1.1, 1.1);
                transform: scale3d(1.1, 1.1, 1.1)
            }

            to {
                -webkit-transform: scaleX(1);
                transform: scaleX(1)
            }
        }

        .pulse {
            -webkit-animation-name: pulse;
            animation-name: pulse;
            /* EAS */
            animation-iteration-count: infinite;
            animation-duration: 4s;
        }

        @keyframes rotateVertical {
            0% {
                transform: rotate(0);
            }

            80%,
            100% {
                transform: rotate(360deg);
            }
        }

        .rotateVertical {
            animation: rotateVertical 8s linear infinite;
        }

        .ma3loma-nav .nav-link:hover {
            background-color: #eeeeee;
        }
    </style>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/library-v2-head.php'; ?>
</head>

<body class="home-v2 lib-v2 lv-grown">

    <header>
        <?php
        $librarySearchShortcut = true;
        require $_SERVER['DOCUMENT_ROOT'] . '/common/top-navbar.php';
        ?>
    </header>

    <main class="lib-bible">
        <!-- Start breadcrumb -->
        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/breadcrumb.php"); ?>
        <!-- End breadcrumb -->
        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/announcement.php"); ?>

        <div class="modal fade" id="about" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header text-center">
                        <h3>فكرة المكتبة</h3>
                    </div>
                    <div class="modal-body">
                        <ul class="list-unstyled text-large">
                            <li class="mb-2">
                                <span class="badge badge-rounded-circle bg-success-soft">
                                    <i class="fa fa-check"></i>
                                </span>
                                لقينا موقع اسمه
                                <a href="https://bibleproject.com/explore/">BibleProject</a>
                                مقدّم أسفار الكتاب المقدس بطريقة رائعة: رسمة كبيرة بتلخص السفر مع فيديو بيشرح كل جزء
                            </li>
                            <li class="mb-2">
                                <span class="badge badge-rounded-circle bg-success-soft">
                                    <i class="fa fa-check"></i>
                                </span>
                                حبينا نقدّم الرسومات دي مع بعض تأملات كنيستنا الأرثوذكسية (و خصوصاً وعظات أبونا داود
                                لمعي و
                                أبونا لوقا ماهر)
                            </li>
                            <li class="mb-2">
                                <span class="badge badge-rounded-circle bg-success-soft">
                                    <i class="fa fa-check"></i>
                                </span>
                                بحيث يسهل لينا إننا نجمّع أهم النقاط في السفر في 15 دقيقة قراية بالكتير
                            </li>
                        </ul>

                        <div class="alert alert-warning container text-center" role="alert">
                            <i class="fas fa-lg fa-exclamation-circle me-2"></i>
                            طبعاً الملخص ده لا يغني أبداً عن القراءة الشخصية للكتاب المقدس و التأمل العميق في كلامه
                            <br>
                            ده مجرد ملخص بسيط، مش درس كتاب 😊
                        </div>

                        <h3 class="mt-5">هدف المكتبة</h3>
                        <ul class="list-unstyled text-large">
                            <li class="mb-2">
                                <span class="badge badge-rounded-circle bg-success-soft">
                                    <i class="fa fa-check"></i>
                                </span>
                                الكتاب المقدس أهم حاجة لكل إنسان مسيحي ... و خصوصاً للشمامسة (لأنه أساس الطقس و الألحان)
                            </li>
                            <li class="mb-2">
                                <span class="badge badge-rounded-circle bg-success-soft">
                                    <i class="fa fa-check"></i>
                                </span>
                                الشماس (من أول الأغنسطس) أحد مهامه إنه يقرا الكتاب المقدس في القداس و الصلوات بطريقة
                                تفسيرية
                            </li>
                            <li class="mb-2">
                                <span class="badge badge-rounded-circle bg-success-soft">
                                    <i class="fa fa-check"></i>
                                </span>
                                لازم نكون فاهمين كويس اللي احنا بنقراه
                            </li>
                        </ul>
                        <div class="alert alert-primary container text-center" role="alert">
                            <i class="fas fa-lg fa-check me-2"></i>
                            تعالوا نعيش رحلة جميلة و ممتعة مع كتابنا المقدس
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" data-mdb-dismiss="modal">إغلاق</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Start title and description -->
        <section class="container card lv-hero mt-1 mb-2">
            <div class="divider-new">
                <h1 class="text-center fw-light mx-3"><?php echo $pageShortTitle; ?></h1>
                <span class="h2-age"><i class="fas fa-child-reaching" aria-hidden="true"></i>إعدادي و أكبر</span>
            </div>
            <div class="row">
                <div class="col-12 col-lg-10 offset-lg-1">
                    <p class="lead fw-normal text-center">
                        <?php echo $pageDescription; ?>
                        <button class="btn-secondary btn-rounded btn-xs mx-2 p-2 small text-dark border-0" data-mdb-toggle="modal"
                            data-mdb-modal-init data-mdb-target="#about">
                            <i class="fas fa-xs fa-bookmark"></i>
                            فكرة المكتبة
                        </button>
                    </p>
                </div>
                <!-- Start Cartoons search -->
                <ul class="nav md-pills pills-primary d-flex justify-content-center text-center ma3loma-nav">
                    <li class="nav-item">
                        <a class="nav-link text-reset" data-article-search-shortcut href="?q=<?= rawurlencode('التوراة') ?>">
                            <div style="font-size:35px" class="pulse m-0 p-0">
                                🔍
                            </div>
                            التوراة
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-reset" data-article-search-shortcut href="?q=<?= rawurlencode('أسفار الحكمة') ?>">
                            <div style="font-size:35px" class="pulse m-0 p-0">
                                💡
                            </div>
                            الحكمة
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-reset" data-article-search-shortcut href="?q=<?= rawurlencode('الأسفار التاريخية') ?>">
                            <div style="font-size:35px" class="rotateVertical">
                                ⏳
                            </div>
                            التاريخ
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-reset" data-article-search-shortcut href="?q=<?= rawurlencode('الأسفار القانونية التانية') ?>">
                            <div style="font-size:35px">
                                ✅
                            </div>
                            الأسفار القانونية التانية
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-reset" data-article-search-shortcut href="?q=<?= rawurlencode('الأنبياء') ?>">
                            <div style="font-size:35px" class="rotateVertical">
                                ⚠️
                            </div>
                            الأنبياء
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-reset" data-article-search-shortcut href="?q=<?= rawurlencode('الأناجيل') ?>">
                            <div style="font-size:35px" class="pulse m-0 p-0">
                                🎁
                            </div>
                            الأناجيل
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-reset" data-article-search-shortcut href="?q=<?= rawurlencode('الإبركسيس') ?>">
                            <div style="font-size:35px">
                                🕊️
                            </div>
                            الإبركسيس
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-reset" data-article-search-shortcut href="?q=<?= rawurlencode('البولس') ?>">
                            <div style="font-size:35px">
                                📜
                            </div>
                            البولس
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-reset" data-article-search-shortcut href="?q=<?= rawurlencode('الكاثوليكون') ?>">
                            <div style="font-size:35px">
                                📚
                            </div>
                            الكاثوليكون
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-reset" data-article-search-shortcut href="?q=<?= rawurlencode('رؤيا') ?>">
                            <div style="font-size:35px">
                                📖
                            </div>
                            الرؤيا
                        </a>
                    </li>
                </ul>
                <!-- End Cartoons search -->
            </div>
            <div class="alert alert-primary container text-large mt-3" role="alert">
                <i class="fas fa-bible me-2"></i>
                تقدر تلاقي معلومات كتابية (مواضيع من الكتاب المقدس)
                <u>
                    <a href="https://madraset-elshamamsa.com/articles/html/General.php?q=معلومة كتابية"
                        class="text-dark">
                        هنا
                    </a>
                </u>
            </div>
        </section>
        <!-- End title and description -->

        <!-- Start 'Recommended' -->
        <section class="container bg-light py-3 my-3">
            <h2 class="fw-light">ملخصات لازم تقراها</h2>
            <?php unread_render($suggestions); ?>
        </section>
        <!-- End 'Recommended' -->

        <section class="container mt-3">
            <?php require $_SERVER['DOCUMENT_ROOT'] . '/common/library-search.php'; ?>

            <!-- Start Recent section -->
            <?php
            if ($showRecentSummary == true) {
                echo '
                    <section data-article-library-featured class="container bg-light py-3 my-5">
                        <h2 class="fw-light">ملخص جديد</h2>
                        <div class="card p-2 bg-white">';
                $rowEntry = $rowRecentSummary;
                include($_SERVER['DOCUMENT_ROOT'] . "/cards/bibleSummaryEntry.php");
                $showRecentSummary = false; // no need to show it again in the next section
                echo '
                        </div>
                    </section>';
            }
            ?>
            <!-- End Recent section -->

            <div data-article-library-browse="سفر" dir="ltr" class="card p-3 mb-5">
                <table dir="rtl" class="table-lg w-100" id="sefrTable">
                    <thead class="d-none">
                        <tr><th>الموضوع</th></tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($rowEntry = $resultBibleSummary->fetch_assoc()) {
                            $rawSummary = $rowEntry['Summary'] ?? '';
                            $summary = json_decode($rawSummary);
                            $preview = is_object($summary) ? ($summary->Mola5as ?? '')
                                : (is_string($summary) ? $summary : $rawSummary);
                            $passages = [$summary->She3ar ?? ''];
                            $searchRecord = $encodeLibrarySearchRecord([
                                'id' => (string) $rowEntry['ID'],
                                'title' => $rowEntry['Title'],
                                'url' => $rowEntry['URL'],
                                'metadata' => $rowEntry['Category'] ?? '',
                                'keywords' => $rowEntry['Tags'] ?? '',
                                'preview' => $preview,
                                'body' => array_values(array_filter($passages, 'is_string')),
                            ]);
                            echo '<tr data-library-record="' . $searchRecord . '"><td class="border-top border-bottom py-4">';
                            include $_SERVER['DOCUMENT_ROOT'] . '/cards/bibleSummaryEntry.php';
                            echo '</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Start Contact Us Section -->
        <div class="h2-contact">
            <img class="h2-contact-kid" src="https://assets.madraset-elshamamsa.com/images/library/v2/cast-marina.webp?v=1" alt="" loading="lazy">
        <?php
        $stringForContactUs = "إيه رأيك في المكتبة دي و طريقة عرض الأسفار؟ هل بتسهّل عليك إنك تتابع السفر و تفهمه و تفتكر ملخّصه؟ ...";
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