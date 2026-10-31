<?php include("php/tari5-start.php"); ?>
<?php include $_SERVER['DOCUMENT_ROOT'] . "/common/library-store.php"; ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- Start Generic parts -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = "تاريخ كنيسة | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";

    // For breadcrumb
    $libraryContainer = ""; // Nesting level 1
    $pageShortTitle = "تاريخ كنيسة"; // Nesting level 2
    ?>

    <title><?php echo $pageTitle; ?></title>
    <meta property="og:title" content="<?php echo $pageTitle; ?>" />

    <meta name="keywords"
        content="تاريخ الكنيسة، تاريخ الكنيسة الأرثوذكسية، إيمان الكنيسة الأرثوذكسية، تاريخ المجامع المسكونية، أهم الأحداث في تاريخ الكنيسة، أبطال إيمان الكنيسة المصرية">

    <?php $pageDescription = $librariesDescription["tari5"];
    echo '<meta name="description" content="' . $pageDescription . '">'; ?>
    <meta property="og:description" content="<?php echo $pageDescription; ?> ">

    <!-- URL -->
    <meta property="og:url" content="https://madraset-elshamamsa.com/articles/html/Tari5Kenisa.php" />

    <!-- Image -->
    <meta property="og:image"
        content="https://assets.madraset-elshamamsa.com/images/articles/Tari5Kenisa/Kenisty.jpg" />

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
                <!-- Start Cartoons search -->
                <ul class="nav md-pills pills-primary d-flex justify-content-center text-center ma3loma-nav">
                    <li class="nav-item">
                        <a class="nav-link text-reset" onclick="searchTable('المجامع');">
                            <div style="font-size:35px" class="pulse m-0 p-0">
                                📖
                            </div>
                            مجامع
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-reset" onclick="searchTable('قديسين');">
                            <span style="font-size:35px">
                                👑
                            </span>
                            <br> قديسين</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-reset" onclick="searchTable('ملخصات');">
                            <div style="font-size:35px" class="pulse m-0 p-0">
                                💡
                            </div>
                            ملخصات
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-reset" onclick="searchTable('أبطال الإيمان');">
                            <div style="font-size:35px" class="rotateVertical">
                                🛡️
                            </div>
                            أبطال الإيمان
                        </a>
                    </li>
                </ul>
                <!-- End Cartoons search -->
            </div>
            <div class="alert alert-secondary container text-large mt-3" role="alert">
                <i class="fas fa-history me-2"></i>
                تقدر تلاقي معلومات تاريخية (عن الكنيسة و القديسين)
                <u>
                    <a href="https://madraset-elshamamsa.com/articles/html/General.php?q=معلومة تاريخية"
                        class="text-dark">
                        هنا
                    </a>
                </u>
            </div>
        </section>
        <!-- End title and description -->

        <!-- Start 'Recommended' -->
        <section class="container bg-light py-3 my-3">
            <h2 class="fw-light">معلومات لازم تقراها</h2>
            <?php
            echo '<div class="row row-cols-1 row-cols-md-3 gx-0 card-group">';
            $i = 0;
            while ($rowEntry = $resultRecommended->fetch_assoc()) {
                // Display vertical column
                require($_SERVER['DOCUMENT_ROOT'] . "/cards/tari5-nav-entry.php");
                $i++;
                if ($i == 3)
                    break;
            }
            echo '</div>';
            ?>
        </section>
        <!-- End 'Recommended' -->

        <!-- Start Recent section -->
        <?php
        if ($showRecentArticle == true) {
            echo '
                <section class="container bg-light py-3 my-5">
                    <h2 class="fw-light">معلومة جديدة</h2>
                    <div class="card p-2 bg-white">';
            $rowEntry = $rowRecentArticle;
            include($_SERVER['DOCUMENT_ROOT'] . "/cards/tari5Entry.php");
            $showRecentArticle = false; // no need to show it again in the next section
            echo '
                    </div>
                </section>';
        }
        ?>
        <!-- End Recent section -->

        <!-- Start Articles search -->
        <div dir='ltr' class="container bg-light card py-5 mb-5">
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
                        echo "<tr><td scope='row' class='border-top border-bottom my-5'>";
                        include($_SERVER['DOCUMENT_ROOT'] . "/cards/tari5Entry.php");
                        echo "</td>";
                        echo "<td class='d-none'>"
                            . phpLocalSearchText($rowEntry["Title"])
                            . phpLocalSearchText($rowEntry["Summary"])
                            . phpLocalSearchText($rowEntry["Tags"])
                            . "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <!-- End Articles search -->

        <!-- Start Contact Us Section -->
        <?php
        $stringForContactUs = "إيه رأيك في فكرة المكتبة دي و اختيار المواضيع و الأبطال؟ هل ساعدتك تعرف أكتر تاريخ كنيستنا وعقيدتها و تفخر بأبطالها اللي حافظوا لنا على الإيمان المستقيم؟";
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
                    "info": "إظهار _START_ إلى _END_ من _TOTAL_ معلومة",
                    "infoEmpty": "",
                    "infoFiltered": "(متفلترين من _MAX_ معلومة)",
                    "lengthMenu": " _MENU_ معلومة",
                    "zeroRecords": "مافيش معلومة باللي انت بتدوّر عليه",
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

        $('#articleTable').on('page.dt', function () {
            $('html, body').animate({
                scrollTop: $(".dataTables_wrapper").offset().top
            }, 'fast');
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