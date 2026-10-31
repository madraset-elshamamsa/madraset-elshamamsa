<?php include("php/al7an-start.php"); ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- Start Generic parts -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = "تأملات في الألحان | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";

    // For breadcrumb
    $libraryContainer = ""; // Nesting level 1
    $pageShortTitle = "تأملات في الألحان"; // Nesting level 2
    ?>

    <title><?php echo $pageTitle; ?></title>
    <meta property="og:title" content="<?php echo $pageTitle; ?>" />

    <meta name="keywords"
        content="تأملات على ألحان الكنيسة، ألحان الكنيسة الأرثوذكسية، تأمل على الألحان، تأمل على كلمات الألحان">

    <?php $pageDescription = "هدفنا و إحنا بنقول أو نسمع ألحان 🎯 نستمتع و نسبّح بالروح و الذهن عن فهم لكلام و موسيقى اللحن 😄 ";
    echo '<meta name="description" content="' . $pageDescription . '">'; ?>
    <meta property="og:description" content="<?php echo $pageDescription; ?> ">

    <!-- URL -->
    <meta property="og:url" content="https://madraset-elshamamsa.com/articles/html/Al7an.php" />

    <!-- Image -->
    <meta property="og:image" content="https://assets.madraset-elshamamsa.com/images/Al7anMusic.jpg" />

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
                    <div class="row text-center my-3">
                        <div class="col-12 col-md-4 mb-4 mb-md-0">
                            <div class="shadow-3-strong d-flex align-items-center justify-content-center mx-auto rounded-circle bg-al7an"
                                style="width: 60px; height: 60px;">
                                <i class="fas fa-lightbulb fa-lg text-white"></i>
                            </div>
                            <h5 class="mt-3">كلام اللحن</h5>
                            <p class="mb-md-0 fw-light">
                                تأملات على كلام و موسيقى اللحن
                            </p>
                        </div>

                        <div class="col-12 col-md-4 mb-4 mb-md-0">
                            <div class="shadow-3-strong d-flex align-items-center justify-content-center mx-auto rounded-circle bg-al7an"
                                style="width: 60px; height: 60px;">
                                <i class="fas fa-bible fa-lg text-white"></i>
                            </div>
                            <h5 class="mt-3">مرجعية اللحن</h5>
                            <p class="mb-md-0 fw-light">
                                مرجعية كلمات اللحن من الكتاب المقدس
                            </p>
                        </div>

                        <div class="col-12 col-md-4 mb-4 mb-md-0">
                            <div class="shadow-3-strong d-flex align-items-center justify-content-center mx-auto rounded-circle bg-al7an"
                                style="width: 60px; height: 60px;">
                                <i class="fas fa-key fa-lg text-white"></i>
                            </div>
                            <h5 class="mt-3">عقيدة اللحن</h5>
                            <p class="mb-md-0 fw-light">
                                دقة و صحة العقيدة في اللحن
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Start categories search -->
            <ul class="nav md-pills pills-primary d-flex justify-content-center text-center">
                <?php while ($rowEntry = $resultCategory->fetch_assoc()) {
                    echo '
                            <li class="nav-item">
                                <a class="nav-link text-reset chip" onclick="searchTable(\'' . $rowEntry["Category"] . '\');">
                                ' . $rowEntry["Category"] . '</a>
                            </li>
                            ';
                }
                ?>
            </ul>
            <!-- End categories search -->
            <!-- Start Promo Section -->
            <div class="alert alert-primary bg-la7n-light container text-large text-center rounded" role="alert">
                <p>
                    <i class="fas fa-music fa-lg me-2"></i>
                    لو عايز تسمع و تتعلّم الألحان، ادخل على
                    <a href="https://madraset-elshamamsa.com/al7an/">
                        مكتبة الألحان
                    </a>
                </p>
            </div>
            <!-- End Promo Section -->
        </section>
        <!-- End title and description -->

        <!-- Start 'Recommended' -->
        <div class="container bg-light py-3 my-3">
            <h2 class="fw-light">تأملات لازم تقراها</h2>
            <?php
            echo '<div class="row row-cols-1 row-cols-md-3 gx-0 card-group">';
            $i = 0;
            while ($rowEntry = $resultRecommended->fetch_assoc()) {
                // Display vertical column
                require($_SERVER['DOCUMENT_ROOT'] . "/cards/ta2amol-nav-entry.php");
                $i++;
                if ($i == 3)
                    break;
            }
            echo '</div>';
            ?>
        </div>
        <!-- End 'Recommended' -->

        <!-- Start Recent section -->
        <?php
        if ($showRecentArticle == true) {
            echo '
                    <div class="container bg-light py-3 my-5">
                        <h2 class="fw-light">تأمل جديد</h2>
                            <div class="card p-2 bg-white">';
            $rowEntry = $rowRecentArticle;
            include($_SERVER['DOCUMENT_ROOT'] . "/cards/la7nTa2amolEntry.php");
            $showRecentArticle = false; // no need to show it again in the next section
            echo '
                            </div>
                    </div>';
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
                        echo "<tr><td scope='row' class='border-top border-bottom py-5'>";
                        include($_SERVER['DOCUMENT_ROOT'] . "/cards/la7nTa2amolEntry.php");
                        echo "</td>";
                        echo "<td class='d-none'>" . phpLocalSearchText($rowEntry["Ta2amolTitle"]) . phpLocalSearchText($rowEntry["Category"]) . phpLocalSearchText($rowEntry["Tags"]) . "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <!-- End Articles search -->

        <!-- Start Contact Us Section -->
        <?php
        $stringForContactUs = "إيه رأيك في فكرة المكتبة دي و طريقة التأمل في الألحان؟ هل ساعدك اللي مكتوب إنك تفهم اللحن بطريقة أحسن؟ هل بعد كده لمّا تقوله هاتسبّح بالروح و الذهن؟";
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
                    "info": "إظهار _START_ إلى _END_ من _TOTAL_ تأمل",
                    "infoEmpty": "",
                    "infoFiltered": "(متفلترين من _MAX_ تأمل)",
                    "lengthMenu": " _MENU_ تأمل",
                    "zeroRecords": "مافيش تأمل باللي انت بتدوّر عليه",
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
    </script>

</body>

</html>