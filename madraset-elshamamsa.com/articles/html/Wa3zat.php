<?php include("php/wa3za-start.php"); ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- Start Generic parts -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = "وعظات | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";

    // For breadcrumb
    $libraryContainer = ""; // Nesting level 1
    $pageShortTitle = "وعظات"; // Nesting level 2
    ?>

    <title><?php echo $pageTitle; ?></title>
    <meta property="og:title" content="<?php echo $pageTitle; ?>" />

    <meta name="keywords" content="مكتبة الوعظات، وعظات مسيحية، وعظات كنيسة السيدة العذراء بالدقي، 
        وعظات أسبوع الآلام، وعظات البسخة، وعظات نهضة السيدة العذراء، وعظات مكتوبة، برنامج فتح كلام">

    <?php $pageDescription = "كلمات منفعة في مختلف المناسبات و المواضيع 🎙️ هنا نقدر نسمعها و نقرا ملخصها 👂";
    echo '<meta name="description" content="' . $pageDescription . '">'; ?>
    <meta property="og:description" content="<?php echo $pageDescription; ?> ">

    <!-- URL -->
    <meta property="og:url" content="https://madraset-elshamamsa.com/articles/html/Wa3zat.php" />

    <!-- Image -->
    <meta property="og:image" content="https://assets.madraset-elshamamsa.com/images/Podium.jpg" />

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
                    <!--
                    <div class="row text-center my-3">
                        <div class="col-12 col-md-4 mb-4 mb-md-0">
                            <div class="shadow-3-strong d-flex align-items-center justify-content-center mx-auto rounded-circle bg-danger" style="width: 60px; height: 60px;">
                                <i class="fas fa-users fa-lg text-white"></i>
                            </div>
                            <h5 class="mt-3">خدّام مختلفين</h5>
                        </div>
                        <div class="col-12 col-md-4 mb-4 mb-md-0">
                            <div class="shadow-3-strong d-flex align-items-center justify-content-center mx-auto rounded-circle bg-danger" style="width: 60px; height: 60px;">
                                <i class="fas fa-list fa-lg text-white"></i>
                            </div>
                            <h5 class="mt-3">ملخّص مكتوب</h5>
                        </div>

                        <div class="col-12 col-md-4 mb-4 mb-md-0">
                            <div class="shadow-3-strong d-flex align-items-center justify-content-center mx-auto rounded-circle bg-danger" style="width: 60px; height: 60px;">
                                <i class="fas fa-download fa-lg text-white"></i>
                            </div>
                            <h5 class="mt-3">تحميل الوعظات</h5>
                        </div>
                    </div>
                    -->
                    <!-- Start Cartoons search -->
                    <ul class="nav md-pills pills-primary d-flex justify-content-center text-center">
                        <li class="nav-item">
                            <a class="nav-link text-reset" onclick="searchTable('درس كتاب');">
                                <span style="font-size:35px">
                                    📖
                                </span>
                                <br> درس كتاب</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-reset" onclick="searchTable('تأمل');">
                                <span style="font-size:35px">
                                    😉
                                </span>
                                <br> تأمل</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-reset" onclick="searchTable('موضوع عملي');">
                                <span style="font-size:35px">
                                    👉
                                </span>
                                <br> موضوع عملي</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-reset" onclick="searchTable('كنسيات');">
                                <span style="font-size:35px">
                                    ⛪
                                </span>
                                <br> كنسيات</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-reset" onclick="searchTable('عقيدة');">
                                <span style="font-size:35px">
                                    💡
                                </span>
                                <br> عقيدة</a>
                        </li>
                    </ul>
                    <!-- End Cartoons search -->
                    <!-- Start categories search -->
                    <ul class="nav md-pills pills-primary d-flex justify-content-center text-center">
                        <?php while ($rowEntry = $resultWa3ez->fetch_assoc()) {
                            echo '
                            <li class="nav-item">
                                <a class="nav-link text-reset chip" onclick="searchTable(\'' . $rowEntry["Wa3ez"] . '\');">
                                ' . $rowEntry["Wa3ez"] . '</a>
                            </li>
                            ';
                        }
                        ?>
                    </ul>
                    <!-- End categories search -->
                </div>
                <!-- Start Promo Section -->
                <div class="alert alert-warning container text-large text-center rounded" role="alert">
                    <i class="fab fa-soundcloud fa-lg me-2"></i>
                    تقدر تسمع الوعظات على
                    <a href="https://soundcloud.com/shamamsa-mef" class="alert-link">
                        قناة المدرسة على SoundCloud
                    </a>
                </div>
                <!-- End Promo Section -->
            </div>
        </section>
        <!-- End title and description -->
        <!-- Start 'Recommended' -->
        <div class="container bg-light py-3 my-3">
            <h2 class="fw-light">وعظات لازم تسمعها</h2>
            <?php
            echo '<div class="row row-cols-1 row-cols-md-3 gx-0 card-group">';
            $i = 0;
            while ($rowEntry = $resultRecommended->fetch_assoc()) {
                // Display vertical column
                require($_SERVER['DOCUMENT_ROOT'] . "/cards/wa3za-nav-entry.php");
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
                    <h2 class="fw-light">وعظة جديدة</h2>
                        <div class="card p-2 bg-white">';
            $rowEntry = $rowRecentArticle;
            include($_SERVER['DOCUMENT_ROOT'] . "/cards/wa3zaEntry.php");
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
                        include($_SERVER['DOCUMENT_ROOT'] . "/cards/wa3zaEntry.php");
                        echo "</td>
                                <td class='d-none'>" . phpLocalSearchText($rowEntry["Wa3zaTitle"]) . phpLocalSearchText($rowEntry["Wa3ez"]) . phpLocalSearchText($rowEntry["Tags"]) . "</td>
                            </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <!-- End Articles search -->

        <!-- Start Contact Us Section -->
        <?php
        $stringForContactUs = "إيه رأيك في المكتبة دي و طريقة اختيار و تلخيص الوعظات؟ هل سمعت كلمة منفعة مفيدة و جميلة؟ هل الملخص ساعدك تفتكر النقاط الرئيسية في الوعظة؟ ...";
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
                    "info": "إظهار _START_ إلى _END_ من _TOTAL_ وعظة",
                    "infoEmpty": "",
                    "infoFiltered": "(متفلترين من _MAX_ وعظة)",
                    "lengthMenu": " _MENU_ وعظة",
                    "zeroRecords": "مافيش وعظة باللي انت بتدوّر عليه",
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