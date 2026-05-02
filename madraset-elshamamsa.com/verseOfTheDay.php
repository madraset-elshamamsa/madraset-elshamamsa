<?php include("verseOfTheDay/verse-of-the-day-start.php"); ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- Start Generic parts -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = "تأملات على الآيات | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";

    // For breadcrumb
    $libraryContainer = ""; // Nesting level 1
    $pageShortTitle = "تأملات على الآيات"; // Nesting level 2
    ?>

    <title><?php echo $pageTitle; ?></title>
    <meta name="keywords" content="رسالة روحية، آية اليوم، Verse of the day، آيات مع تأمل، آيات مع صلاة،
    آيات الكتاب المقدس">

    <?php $pageDescription = "الكتاب المقدس كنز الحياة 🎁، و كل آية فيه جوهرة عظيمة 💎 نشوف فيها ربنا يسوع و نشوف فيها نفسنا
    <br> أعظم كتاب يتعامل مع كل مشاعرنا و احتياجاتنا في حياتنا و يقودنا للخلاص";
    echo '<meta name="description" content="' . $pageDescription . '">'; ?>

    <!-- URL -->
    <meta property="og:url" content="https://madraset-elshamamsa.com/verseOfTheDay.php" />

    <!-- Image -->
    <meta property="og:image" content="https://assets.madraset-elshamamsa.com/images/BibleTreasures.JPG" />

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

        img {
            max-height: 400px;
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
                    <!-- Start Cartoons search -->
                    <ul class="nav md-pills pills-primary d-flex justify-content-center text-center" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link text-reset" onclick="searchTable('رجاء');" role="tab">
                                <span style="font-size:50px">
                                    😊
                                </span>
                                <br> رجاء</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-reset" onclick="searchTable('تأمل');" role="tab">
                                <span style="font-size:50px">
                                    😉
                                </span>
                                <br> تأمل</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-reset" onclick="searchTable('تسبيح');" role="tab">
                                <span style="font-size:50px">
                                    😄
                                </span>
                                <br> تسبيح</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-reset" onclick="searchTable('تعليم');" role="tab">
                                <span style="font-size:50px">
                                    🤓
                                </span>
                                <br> تعليم</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-reset" onclick="searchTable('توبة');" role="tab">
                                <span style="font-size:50px">
                                    😥
                                </span>
                                <br> توبة</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-reset" onclick="searchTable('صلاة');" role="tab">
                                <span style="font-size:50px">
                                    😇
                                </span>
                                <br> صلاة</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-reset" onclick="searchTable('خدمة');" role="tab">
                                <span style="font-size:50px">
                                    😍
                                </span>
                                <br> خدمة</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-reset" onclick="searchTable('وصية');" role="tab">
                                <span style="font-size:50px">
                                    😌
                                </span>
                                <br> وصية</a>
                        </li>
                    </ul>
                    <!-- End Cartoons search -->
                </div>
            </div>
        </section>
        <!-- End title and description -->
        <section class="container card py-3 mb-5">
            <h2 class="fw-light">آية اليوم</h2>
            <div class="p-2" id="verseOfTheDay">
                <?php require("cards/verseEntry.php"); ?>
            </div>
        </section>

        <section class="container bg-light card py-5 mb-5" id="pills-tab">
            <div dir='ltr'>
                <table dir='rtl' class='table-lg w-100' id='sefrTable'>
                    <thead class="mb-5">
                        <tr class='d-none'>
                            <td>Shown text</td>
                            <td>Tags</td>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($rowVerse = $resultArticles->fetch_assoc()) {
                            echo "<tr><td scope='row' class='border-top border-bottom py-5'>";
                            include($_SERVER['DOCUMENT_ROOT'] . "/cards/verseEntry.php");
                            echo "</td>
                            <td class='d-none'>" . phpProcessSearchStr($rowVerse["Category"]) . phpProcessSearchStr($rowVerse["Aya"]) . phpProcessSearchStr($rowVerse["Shahed"]) . phpProcessSearchStr($rowVerse["Author"]) . "</td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Start Contact Us Section -->
        <?php
        $stringForContactUs = "إيه رأيك في المكتبة دي و محتوى و طريقة التأملات؟ هل بيساعدك تفهم و تتأمل أكتر و تستمتع بالكتاب المقدس؟ ...";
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
    <script src="https://madraset-elshamamsa.com/js/search-engine.js"></script>

    <!-- MDBootstrap Datatables  -->
    <script src="http://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>

    <script>
        var table;

        $(document).ready(function() {
            table = $('#sefrTable').DataTable({
                "language": {
                    "info": "إظهار _START_ إلى _END_ من _TOTAL_ آية",
                    "infoEmpty": "",
                    "infoFiltered": "(متفلترين من _MAX_ آية)",
                    "lengthMenu": " _MENU_ آية",
                    "zeroRecords": "مافيش آية باللي انت بتدوّر عليه",
                    "search": "_INPUT_",
                    "searchPlaceholder": "بتدوّر على إيه؟ آية / سفر / موضوع",
                    "paginate": {
                        "previous": "السابق",
                        "next": "التالي"
                    }
                },
                "ordering": false,
                autoFill: true,
                "lengthChange": false
            });

            // Searchbox in navbar: user inputs something
            $('#search-box').on('input', copySearchString);
            // Searchbox of datatable: Keyup
            $('.dataTables_filter input').unbind().keyup(function() {
                triggerSearch();
            });
            // Searchbox of datatable: x
            $('input').on('search', searchXClicked);
        });

        function copySearchString() {
            $('.dataTables_filter').find('input').each(function() {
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

            $('.dataTables_filter input').each(function() {
                value = $(this).val();
            });

            value = prepareSearchString(value);
            table.search(value).draw();
            scrollToDiv(e);
        }

        function scrollToDiv(e) {
            $('html, body').animate({
                scrollTop: $(".dataTables_wrapper").offset().top - 100
            }, 'fast');
        }

        $('#sefrTable').on('page.dt', function() {
            $('html, body').animate({
                scrollTop: $(".dataTables_wrapper").offset().top
            }, 'fast');
        });

        function searchTable(searchStr) {
            var sefrTable = $('#sefrTable').DataTable();
            //sefrTable.search(prepareSearchString(searchStr)).draw();
            sefrTable.search(searchStr).draw();
            // Show the correct div to avoid scrolling
            var e;
            scrollToDiv(e);
        }

        // Reload images async
        function ReLoadImages() {
            $('img[data-lazysrc]').each(function() {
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