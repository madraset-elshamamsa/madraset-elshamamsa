<?php include("php/cartoon-start.php"); ?>
<?php include $_SERVER['DOCUMENT_ROOT'] . "/common/library-store.php"; ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- Start Generic parts -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = "كارتون الكتاب المقدس | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";

    // For breadcrumb
    $libraryContainer = ""; // Nesting level 1
    $pageShortTitle = "كارتون الكتاب المقدس"; // Nesting level 2
    ?>

    <title><?php echo $pageTitle; ?></title>
    <meta property="og:title" content="<?php echo $pageTitle; ?>" />

    <meta name="keywords" content="مكتبة كارتون الكنيسة، كارتون الكتاب المقدس، Bible for kids بالعربي، كارتون كنيسة السيدة العذراء بالدقي، 
        الكتاب المقدس للأطفال، كارتون أبطال الكتاب المقدس">

    <?php $pageDescription = $librariesDescription["cartoon"];
    echo '<meta name="description" content="' . $pageDescription . '">'; ?>
    <meta property="og:description" content="<?php echo $pageDescription; ?> ">

    <!-- URL -->
    <meta property="og:url" content="https://madraset-elshamamsa.com/articles/html/Cartoon.php" />

    <!-- Image -->
    <meta property="og:image" content="https://assets.madraset-elshamamsa.com/images/BibleCartoon.jpg" />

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
                <!-- Start categories search -->
                <ul class="nav md-pills pills-primary d-flex justify-content-center text-center">
                    <?php while ($rowEntry = $resultAsfar->fetch_assoc()) {
                        if ($rowEntry["BibleAsfar"])
                            echo '
                            <li class="nav-item m-1 rounded-2">
                                <a class="nav-link chip bg-cartoon" onclick="searchTable(\'' . $rowEntry["BibleAsfar"] . '\');">
                                📖 ' . $rowEntry["BibleAsfar"] . '</a>
                            </li>
                            ';
                    }
                    ?>
                </ul>
                <!-- End categories search -->
            </div>
            <!-- Start Promo Section -->
            <div class="alert alert-warning container text-large mt-3" role="alert">
                <ul class="list-unstyled">
                    <li>
                        📽️
                        تقدر تشوف كل الفيديوهات على
                        <a href="https://www.youtube.com/playlist?list=PLCb7gWfaqJ7f_AHVaQBbCleoLHZiLugk4"
                            target="_blank">
                            قناتنا على Youtube
                        </a>
                    </li>
                    <li>
                        📖
                        و تقدر تتابع كمان أهم القصص في ال
                        <a href="https://madraset-elshamamsa.com/articles/Cartoon/BibleBook/index.php" target="_blank">
                            online cartoon book
                        </a>
                    </li>
                </ul>
            </div>
            <!-- End Promo Section -->
        </section>
        <!-- End title and description -->

        <!-- Start Recent section -->
        <?php
        if ($showRecentCartoon == true) {
            echo '
                <div class="container bg-light py-3 my-5">
                        <h2 class="fw-normal mb-3">كارتون جديد</h2>
                            <div class="card p-2 bg-white">';
            $rowEntry = $rowRecentCartoon;
            include($_SERVER['DOCUMENT_ROOT'] . "/cards/cartoonEntry.php");
            $showRecentArticle = false; // no need to show it again in the next section
            echo '
                            </div>
                    </div>';
        }
        ?>
        <!-- End Recent section -->

        <!-- Start Cartoons search -->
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
                    /*$countsTillHide = 1;
                    $startUsingVideo = 0;*/
                    while ($rowEntry = $resultCartoon->fetch_assoc()) {
                        echo "<tr><td scope='row' class='border-top border-bottom my-5'>";
                        include($_SERVER['DOCUMENT_ROOT'] . "/cards/cartoonEntry.php");
                        echo "</td>
                            <td class='d-none'>"
                            . phpLocalSearchText($rowEntry["CartoonTitle"])
                            . phpLocalSearchText($rowEntry["CartoonSummary"])
                            . phpLocalSearchText($rowEntry["Tags"])
                            . phpLocalSearchText($rowEntry["Shahed"])
                            . phpLocalSearchText($rowEntry["BibleText"]) . "</td>
                        </tr>";
                        /*if ($countsTillHide < 1) $countsTillHide++;
                        else $startUsingVideo = 1;*/
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <!-- End Cartoons search -->

        <!-- Start Contact Us Section -->
        <?php
        $stringForContactUs = "إيه رأيك في المكتبة دي و محتوى و طريقة الكارتون؟ هل بيساعدك تعيش القصة بطريقة شيّقة و بسيطة؟ هل الملخص بيساعدك تطلع بدروس مستفادة؟ ...";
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
                    "info": "إظهار _START_ إلى _END_ من _TOTAL_ كارتون",
                    "infoEmpty": "",
                    "infoFiltered": "(متفلترين من _MAX_ كارتون)",
                    "lengthMenu": " _MENU_ كارتون",
                    "zeroRecords": "مافيش كارتون باللي انت بتدوّر عليه",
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
                //$('input').focus();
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

        $('#sefrTable').on('page.dt', function () {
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

    </script>

</body>

</html>