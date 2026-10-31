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

    <link href="http://cdn.datatables.net/1.10.23/css/jquery.dataTables.min.css" rel="stylesheet">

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
        <section class="container card mt-1 mb-2">
            <div class="divider-new">
                <h1 class="text-center fw-light mx-3"><?php echo $pageShortTitle; ?></h1>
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
                        <a class="nav-link text-reset" onclick="searchTable('التوراة');">
                            <div style="font-size:35px" class="pulse m-0 p-0">
                                🔍
                            </div>
                            التوراة
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-reset" onclick="searchTable('أسفار الحكمة');">
                            <div style="font-size:35px" class="pulse m-0 p-0">
                                💡
                            </div>
                            الحكمة
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-reset" onclick="searchTable('الأسفار التاريخية');">
                            <div style="font-size:35px" class="rotateVertical">
                                ⏳
                            </div>
                            التاريخ
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-reset" onclick="searchTable('الأسفار القانونية التانية');">
                            <div style="font-size:35px">
                                ✅
                            </div>
                            الأسفار القانونية التانية
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-reset" onclick="searchTable('الأنبياء');">
                            <div style="font-size:35px" class="rotateVertical">
                                ⚠️
                            </div>
                            الأنبياء
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-reset" onclick="searchTable('الأناجيل');">
                            <div style="font-size:35px" class="pulse m-0 p-0">
                                🎁
                            </div>
                            الأناجيل
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-reset" onclick="searchTable('الإبركسيس');">
                            <div style="font-size:35px">
                                🕊️
                            </div>
                            الإبركسيس
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-reset" onclick="searchTable('البولس');">
                            <div style="font-size:35px">
                                📜
                            </div>
                            البولس
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-reset" onclick="searchTable('الكاثوليكون');">
                            <div style="font-size:35px">
                                📚
                            </div>
                            الكاثوليكون
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-reset" onclick="searchTable('رؤيا');">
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

        <!-- Start Recent section -->
        <?php
        if ($showRecentSummary == true) {
            echo '
                <section class="container bg-light py-3 my-5">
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

        <div dir='ltr' class="container bg-light card py-5 mb-5">
            <table dir='rtl' class='table-lg w-100' id='sefrTable'>
                <thead class="mb-5">
                    <tr class='d-none'>
                        <td>Shown text</td>
                        <td>Tags</td>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while ($rowEntry = $resultBibleSummary->fetch_assoc()) {
                        echo "<tr><td scope='row' class='border-top border-bottom my-5'>";
                        include($_SERVER['DOCUMENT_ROOT'] . "/cards/bibleSummaryEntry.php");
                        echo "</td>";
                        echo "<td class='d-none'>"
                            . phpLocalSearchText($rowEntry["Title"])
                            . phpLocalSearchText($rowEntry["Category"])
                            . phpLocalSearchText($rowEntry["Summary"])
                            . phpLocalSearchText($rowEntry["Tags"])
                            . "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <!-- End El Asfar tab -->

        <!-- Start Contact Us Section -->
        <?php
        $stringForContactUs = "إيه رأيك في المكتبة دي و طريقة عرض الأسفار؟ هل بتسهّل عليك إنك تتابع السفر و تفهمه و تفتكر ملخّصه؟ ...";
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
            table = $('#sefrTable').DataTable({
                "language": {
                    "info": "إظهار _START_ إلى _END_ من _TOTAL_ ملخص",
                    "infoEmpty": "",
                    "infoFiltered": "(متفلترين من _MAX_ ملخص)",
                    "lengthMenu": " _MENU_ ملخص",
                    "zeroRecords": "مافيش ملخص باللي انت بتدوّر عليه",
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

            $('#sefrTable_wrapper .dataTables_filter').find('input').each(function () {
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

        function searchLibrary() {
            var e;
            scrollToDiv(e);
            $('.dataTables_filter').find('input').each(function () {
                $('input[type="search"]').val($('#search-box').val());
                $('input[type="search"]').focus();
                $('#search-box').val("")
            });
        }

        function scrollToDiv(e) {
            $('html, body').animate({
                scrollTop: $(".dataTables_wrapper").offset().top - 100
            }, 'fast');
        }

        $('#sefrTable').on('page.dt', function () {
            $('html, body').animate({
                scrollTop: $(".dataTables_wrapper").offset().top
            }, 'fast');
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
        }

        document.addEventListener('readystatechange', event => {
            if (event.target.readyState === "interactive") { //or at "complete" if you want it to execute in the most last state of window.
                ReLoadImages();
            }
        });

        window.addEventListener('load', (event) => {
            if (<?php echo "'" . $queryParameter . "'"; ?> != "") {
                window.setTimeout(() => {
                    searchTable(prepareSearchString(<?php echo "'" . $queryParameter . "'"; ?>));
                }, 500);
            }
        });
    </script>

</body>

</html>