<?php
// Saved lessons now live on the eLearning home, including old account bookmarks.
if (isset($_GET['currenttab']) && is_string($_GET['currenttab'])
    && in_array(ltrim($_GET['currenttab'], '#'), ['lessons', 'lessons-tab', 'lessons-pills', 'el-saved-lessons'], true)) {
    header('Location: /elearning/#home-saved', true, 302);
    exit;
}
$useMdbNew = 1;
include $_SERVER['DOCUMENT_ROOT'] . '/common/common-start.php';
include "php/myaccount-start.php";
include $_SERVER['DOCUMENT_ROOT'] . "/common/library-store.php";
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <script>
        // Fragments are only available in the browser; keep old saved-lesson links working.
        (function () {
            function redirectSavedLessons() {
                if (['#el-saved-lessons', '#lessons-pills', '#lessons-tab'].includes(window.location.hash)) {
                    window.location.replace('/elearning/#home-saved');
                }
            }
            redirectSavedLessons();
            window.addEventListener('hashchange', redirectSavedLessons);
        })();
    </script>
    <!-- Start Generic parts -->
    <?php include 'common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = "حسابي | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";
    echo '<title>' . esc($pageTitle) . '</title>';

    // For breadcrumb
    $libraryContainer = ""; // Nesting level 1
    $pageShortTitle = "حسابي"; // Nesting level 2
    ?>

    <link href="https://cdn.datatables.net/1.10.23/css/jquery.dataTables.min.css" rel="stylesheet">

    <style>
        .animation {
            -webkit-animation-duration: 1s;
            animation-duration: 1s;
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
                -webkit-transform: scale3d(1.05, 1.05, 1.05);
                transform: scale3d(1.05, 1.05, 1.05)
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
                -webkit-transform: scale3d(1.05, 1.05, 1.05);
                transform: scale3d(1.05, 1.05, 1.05)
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
            animation-duration: 2s;
        }

        .cascading-admin-card {
            margin-top: 20px;
        }

        .cascading-admin-card .admin-up {
            margin-left: 4%;
            margin-right: 4%;
            margin-top: -20px;
        }

        .cascading-admin-card .admin-up .data {
            float: right;
            margin-top: 2rem;
            text-align: right;
        }

        .cascading-admin-card .admin-up .fas {
            padding: 1.7rem;
            font-size: 2rem;
            color: #fff;
            text-align: left;
            margin-right: 1rem;
            -webkit-border-radius: 3px;
            border-radius: 3px;
        }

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

        .blue-gradient {
            background: linear-gradient(40deg, #45cafc, #303f9f) !important;
        }

        .accordion-button:not(.collapsed):after {
            background-image: url("data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23ffffff'><path fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/></svg>") !important;
        }

        .accordion-al7an .accordion-button:not(.collapsed) {
            background-color: #7e4296;
            color: white;
        }

        .accordion-taqs .accordion-button:not(.collapsed) {
            background-color: #6d4c41;
            color: white;
        }

        .accordion-coptic .accordion-button:not(.collapsed) {
            background-color: #880e4f;
            color: white;
        }

        .accordion-tari5 .accordion-button:not(.collapsed) {
            background-color: #636e72;
            color: white;
        }

        .accordion-quote .accordion-button:not(.collapsed) {
            background-color: #636e72;
            color: white;
        }

        .accordion-cartoon .accordion-button:not(.collapsed) {
            background-color: #FFE082 !important;
            color: rgb(36, 58, 81) !important;
        }

        .accordion-wa3za .accordion-button:not(.collapsed) {
            background-color: #c0392b;
            color: white;
        }

        .accordion-kotob .accordion-button:not(.collapsed) {
            background-color: #1b5e20;
            color: white;
        }

        .accordion-ma3lomat .accordion-button:not(.collapsed) {
            background-color: var(--yellow-dark);
            color: white;
        }

        .input-group label {
            top: 0;
            margin-bottom: 0
        }

        .md-form.input-group .input-group-text {
            background-color: #e0e0e0
        }

        .md-form.input-group .input-group-text.md-addon {
            border: none;
            background-color: transparent;
            font-weight: 500
        }

        .md-form.input-group .form-control form-control-lg {
            margin: 0;
            padding: .375rem .75rem
        }

        .mdb-upload {
            display: -webkit-box;
            display: -webkit-flex;
            display: -ms-flexbox;
            display: flex;
            -webkit-box-pack: center;
            -webkit-justify-content: center;
            -ms-flex-pack: center;
            justify-content: center;
            -webkit-box-align: center;
            -webkit-align-items: center;
            -ms-flex-align: center;
            align-items: center;
            position: relative;
            cursor: pointer;
            overflow: hidden;
            width: 100%;
            max-width: 100%;
            height: 200px;
            padding: 5px 10px;
            font-size: 1rem;
            text-align: center;
            color: #ccc
        }

        .card.card-body.has-error .mdb-upload-message .mdb-error,
        .card.card-body.has-preview .btn.btn-sm.btn-danger {
            display: block
        }

        .mdb-upload i {
            font-size: 3rem
        }

        .mdb-upload .mask.rgba-stylish-slight {
            opacity: 0;
            -webkit-transition: all .15s linear;
            -o-transition: all .15s linear;
            transition: all .15s linear
        }

        .mdb-upload:hover .mask.rgba-stylish-slight {
            opacity: .8
        }

        .card.card-body.has-error {
            border-color: #f34141
        }

        .card.card-body.has-error:hover .mdb-errors-container {
            visibility: visible;
            opacity: 1;
            -webkit-transition-delay: 0s;
            -o-transition-delay: 0s;
            transition-delay: 0s
        }

        .card.card-body.disabled input {
            cursor: not-allowed
        }

        .card.card-body.disabled:hover {
            background-image: none;
            -webkit-animation: none;
            animation: none
        }

        .card.card-body.disabled .mdb-upload-message {
            opacity: .5;
            text-decoration: line-through
        }

        .card.card-body.disabled .mdb-infos-message {
            display: none
        }

        .card.card-body input {
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            height: 100%;
            width: 100%;
            opacity: 0;
            cursor: pointer;
            z-index: 5
        }

        .card.card-body .mdb-upload-message {
            position: relative;
            top: 50px;
            -webkit-transform: translateY(-50%);
            -ms-transform: translateY(-50%);
            transform: translateY(-50%)
        }

        .card.card-body .mdb-upload-message span.file-icon {
            font-size: 50px;
            color: #ccc
        }

        .card.card-body .mdb-upload-message p {
            margin: 5px 0 0
        }

        .card.card-body .mdb-upload-message p.mdb-error {
            color: #f34141;
            font-weight: 700;
            display: none
        }

        .mdb-upload-message {
            display: none
        }

        .mdb-upload-message {
            -webkit-transform: translate(0, 0);
            -ms-transform: translate(0, 0);
            transform: translate(0, 0);
            padding: 40px 0
        }

        .book {
            padding: 15px 0 0 0;
            margin: auto;
        }

        .book>a:before {
            content: '';
            display: block;
            width: 80%;
            height: 1em;
            background: rgba(0, 0, 0, .35);
            border-radius: 50%;
            position: absolute;
            bottom: -10px;
            -webkit-filter: blur(5px);
            filter: blur(5px);
            z-index: -5;
        }

        .shelf {
            border-bottom: 30px solid #a5a5a5;
            border-left: 20px solid transparent;
            border-right: 20px solid transparent;
            top: -15px;
            width: 100%;
            position: relative;
            min-height: 1px;
            margin-right: 10px;
            margin-left: 10px;
            margin-bottom: 15px;
        }

        .shelf:after {
            content: '';
            background: #686868;
            height: 20px;
            width: calc(100% + 40px);
            position: absolute;
            top: 30px;
            left: 0;
            right: 0;
            z-index: 1;
            margin: 0 -20px;
        }
    </style>

</head>

<body>
    <header>
        <?php include "common/top-navbar.php"; ?>
    </header>

    <!-- Start breadcrumb -->
    <?php include "common/breadcrumb.php"; ?>
    <!-- End breadcrumb -->

    <main>


        <?php include "common/announcement.php"; ?>

        <!-- Start Intro Section -->
        <section class="container card mt-3">
            <div class="divider-new">
                <h1 class="text-center mx-3 fw-light"><?php echo esc($pageShortTitle); ?></h1>
            </div>
            <div class="row">
                <div class="col-12 col-lg-10 offset-lg-1">
                    <p class="lead fw-normal text-center">
                        نستمتع بكل حاجة كنيستنا الرائعة بتقدّمها لنا:
                        <span class="typed-element text-nav fw-bold"></span>
                    </p>
                </div>
            </div>

        </section>
        <!-- End Intro Section -->

        <!-- Start Main Navigation -->
        <!-- Pills navs -->
        <div class="container py-1 my-3 bg-light">
            <ul class="nav nav-pills nav-justified my-3 px-2 px-md-3" id="ex1" role="tablist">
                <li class="nav-item mx-2" role="presentation">
                    <a data-mdb-pill-init class="nav-link active" id="activity-tab" data-mdb-toggle="pill"
                        href="#activity-pills" role="tab" aria-controls="activity-pills" aria-selected="true">
                        <span class="h6"><i class="fas fa-bookmark me-2"></i>مكتبتي</span>
                    </a>
                </li>
                <!--<li class="nav-item mx-2" role="presentation">
                    <a data-mdb-pill-init class="nav-link" id="madrasty-tab" data-mdb-toggle="pill"
                        href="#madrasty-pills" role="tab" aria-controls="madrasty-pills" aria-selected="false"><i
                            class="fas fa-school fa-2x"></i>درجاتي</a>
                </li>-->
                <li class="nav-item mx-2" role="presentation">
                    <a data-mdb-pill-init class="nav-link h1" id="account-tab" data-mdb-toggle="pill"
                        href="#account-pills" role="tab" aria-controls="account-pills" aria-selected="false">
                        <span class="h6"><i class="fas fa-user me-2"></i>بياناتي</span>
                    </a>
                </li>
                <!--
                <li class="nav-item mx-2" role="presentation">
                    <a class="nav-link" id="chat-tab" data-mdb-toggle="pill" href="#chat-pills" role="tab" aria-controls="chat-pills" aria-selected="false"><i class="fas fa-comment fa-2x"></i></a>
                </li>
                -->
            </ul>
            <!-- Pills navs -->
            <!-- End Main Navigation -->

            <hr class="mb-3">

            <!-- Pills content -->
            <div class="tab-content bg-white">
                <div class="tab-pane fade show active" id="activity-pills" role="tabpanel"
                    aria-labelledby="activity-tab">

                    <p class="lead text-center">
                        هنا هتقدر تشوف أقسام الموقع و الصفحات اللي عجبتك
                    </p>
                    <section class="my-3">
                        <!-- Tabs navs -->
                        <ul class="nav nav-pills nav-justified mb-3" id="ex-with-icons" role="tablist">
                            <li class="nav-item mx-2" role="presentation">
                                <a data-mdb-pill-init class="nav-link active" id="ex-with-icons-tab-1"
                                    href="#ex-with-icons-tabs-1" role="tab" aria-controls="ex-with-icons-tabs-1"
                                    aria-selected="true" aria-label="ألحان"><i
                                        class="fas fa-headphones fa-lg mx-2"></i></a>
                            </li>
                            <li class="nav-item mx-2" role="presentation">
                                <a data-mdb-pill-init class="nav-link" id="ex-with-icons-tab-2"
                                    href="#ex-with-icons-tabs-2" role="tab" aria-controls="ex-with-icons-tabs-2"
                                    aria-selected="false" aria-label="علوم كنسية (طقس / قبطي / تاريخ)"><i
                                        class="fas fa-church fa-lg mx-2"></i></a>
                            </li>
                            <li class="nav-item mx-2" role="presentation">
                                <a data-mdb-pill-init class="nav-link" id="ex-with-icons-tab-3"
                                    href="#ex-with-icons-tabs-3" role="tab" aria-controls="ex-with-icons-tabs-3"
                                    aria-selected="false" aria-label="كتاب مقدس - آيات - كارتون"><i
                                        class="fas fa-bible fa-lg mx-2"></i></a>
                            </li>
                            <li class="nav-item mx-2" role="presentation">
                                <a data-mdb-pill-init class="nav-link" id="ex-with-icons-tab-4"
                                    href="#ex-with-icons-tabs-4" role="tab" aria-controls="ex-with-icons-tabs-4"
                                    aria-selected="false" aria-label="وعظات - كتب - معلومات"><i
                                        class="fas fa-bookmark fa-lg mx-2"></i></a>
                            </li>
                            <li class="nav-item mx-2" role="presentation">
                                <a data-mdb-pill-init class="nav-link" id="ex-with-icons-tab-5"
                                    href="#ex-with-icons-tabs-5" role="tab" aria-controls="ex-with-icons-tabs-5"
                                    aria-selected="false" aria-label="سؤال اليوم"><i
                                        class="fas fa-info-circle fa-lg mx-2"></i></a>
                            </li>
                        </ul>
                        <!-- Tabs navs -->

                        <!-- Tabs content -->
                        <div class="tab-content" id="ex-with-icons-content">
                            <div class="tab-pane fade show active" id="ex-with-icons-tabs-1" role="tabpanel"
                                aria-labelledby="ex-with-icons-tab-1">
                                <div class="accordion my-5" id="al7an-textSection">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header accordion-al7an" id="headingtextSection">
                                            <button data-mdb-collapse-init class="accordion-button collapsed"
                                                type="button" data-mdb-toggle="collapse"
                                                data-mdb-target="#collapsetextSection" aria-expanded="true"
                                                aria-controls="collapsetextSection">
                                                <i class="fas fa-music me-2"></i>
                                                مكتبة الألحان
                                            </button>
                                        </h2>
                                        <div id="collapsetextSection" class="accordion-collapse collapse show"
                                            aria-labelledby="headingtextSection" data-mdb-parent="#al7an-textSection">
                                            <div class="accordion-body text-readable">

                                                <p class="lead">
                                                    <?php echo esc($librariesDescription["al7an"]) ?>
                                                </p>
                                                <a href="https://madraset-elshamamsa.com/al7an/"
                                                    class="btn btn-secondary btn-rounded btn-block btn-lg lift-landkit">
                                                    إلى مكتبة الألحان</a>

                                                <hr class="my-3">

                                                <h2 class="my-3">دولاب البطولات</h2>
                                                <div>
                                                    <p>
                                                        هتاخد جوايز على حسب عدد الألحان اللي حفظتها من مكتبة الألحان
                                                        (لحن واحد / 10 ألحان / 50 / 100 / 500 (لحن
                                                        <br>
                                                        <span class="fw-light">
                                                            لو الجايزة لونها أخضر يبقى معاك و تقدر تدوس عليها
                                                        </span>
                                                    </p>
                                                    <p>
                                                        تعالوا نتحمّس و نستمتع و نصلي ألحان كنيستنا الجميلة 😀
                                                    </p>
                                                </div>

                                                <div class="row py-5 d-flex justify-content-center">
                                                    <div class="text-center d-flex justify-content-center">
                                                        <?php
                                                        // Include possible modals to display
                                                        include $_SERVER['DOCUMENT_ROOT'] . "/trophies/al7an.html";

                                                        if ($nbAl7anLearnt >= 1)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#al7an1" onclick="applause();">
                                                        <i class="fas fa-lg fa-bookmark text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="أول لحن" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-lg fa-bookmark text-muted"></i></a>';

                                                        if ($nbAl7anLearnt >= 10)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#al7an2" onclick="applause();">
                                                        <i class="fas fa-2x fa-medal text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="10 ألحان" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-2x fa-medal text-muted"></i></a>';

                                                        if ($nbAl7anLearnt >= 50)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#al7an3" onclick="applause();">
                                                        <i class="fas fa-3x fa-star text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="50 لحن" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-3x fa-star text-muted"></i></a>';

                                                        if ($nbAl7anLearnt >= 100)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#al7an4" onclick="applause();">
                                                        <i class="fas fa-4x fa-trophy text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="100 لحن" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-4x fa-trophy text-muted"></i></a>';

                                                        if ($nbAl7anLearnt >= 500)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#al7an5" onclick="applause();">
                                                        <i class="fas fa-5x fa-graduation-cap text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="500 لحن" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-5x fa-graduation-cap text-muted"></i></a>';
                                                        ?>
                                                    </div>
                                                    <div class="col-xs-12 shelf"></div>
                                                </div>

                                                <hr class="my-3">

                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <!--Card-->
                                                        <div
                                                            class="card card-cascade cascading-admin-card border shadow-2">
                                                            <!--Card Data-->
                                                            <div class="admin-up text-end">
                                                                <i class="fas fa-graduation-cap bg-al7an"></i>
                                                                <div class="data mb-3">
                                                                    <h4 class="fw-bold">
                                                                        <?php echo esc_attr($nbAl7anLearnt); ?>
                                                                    </h4>
                                                                    لحن حفظته
                                                                    <br>
                                                                    <a href="https://madraset-elshamamsa.com/al7an/Learn.php"
                                                                        class="small">التفاصيل</a>
                                                                </div>
                                                            </div>
                                                            <!--/.Card Data-->
                                                        </div>
                                                        <!--/.Card-->
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <!--Card-->
                                                        <div
                                                            class="card card-cascade cascading-admin-card border shadow-2">
                                                            <!--Card Data-->
                                                            <div class="admin-up text-end">
                                                                <i class="fas fa-thumbs-up bg-al7an"></i>
                                                                <div class="data mb-3">
                                                                    <h4 class="fw-bold">
                                                                        <?php echo esc_attr($nbAl7anLiked); ?>
                                                                    </h4>
                                                                    لحن عجبك
                                                                    <br>
                                                                    <span class="text-muted small">التفاصيل تحت</span>
                                                                </div>
                                                            </div>
                                                            <!--/.Card Data-->
                                                        </div>
                                                        <!--/.Card-->
                                                    </div>
                                                </div>

                                                <?php
                                                if ($nbAl7anLiked > 0) {
                                                    echo "<div dir='ltr'><table dir='rtl' id='al7anTable' class='table-hover table-sm'>
                                                <thead class='blue-gradient text-white'>
                                                <tr>
                                                <th scope='col'>اللحن</th>
                                                <th scope='col'>المناسبة</th>
                                                <th scope='col'>Link</th>
                                                </tr>
                                                </thead>
                                                <tbody>";
                                                    $i = 0;
                                                    // output data of each row
                                                    while ($row2 = $resultAl7an->fetch_assoc()) {
                                                        $i++;
                                                        echo "<tr>";
                                                        echo "<td scope='row' class='la7nIdColumn border-bottom'>" . $row2['La7nTitle'] . "</td>";
                                                        echo "<td class='border-bottom'>" . $row2['Monasba'] . "</td>";
                                                        echo "<td class='border-bottom'><a href='" . $row2['URL'] . "' class='text-primary'><i class='fas fa-link'></i></a></td>";
                                                        echo "</tr>";
                                                    }
                                                    echo "</tbody>
                                                </table></div>";
                                                } else {
                                                    echo "مافيش ألحان عجبتك؟ ادخل على
                                                <a href='http://madraset-elshamamsa.com/al7an'>مكتبة الألحان</a>
                                                و استمتع بألحان كنيستنا";
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion my-5" id="ta2amol-textSection">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header accordion-al7an" id="heading2">
                                            <button data-mdb-collapse-init class="accordion-button collapsed"
                                                type="button" data-mdb-toggle="collapse" data-mdb-target="#collapse2"
                                                aria-expanded="true" aria-controls="collapse2">
                                                <i class="fas fa-lightbulb me-2"></i>
                                                تأملات في الألحان
                                            </button>
                                        </h2>
                                        <div id="collapse2" class="accordion-collapse collapse show"
                                            aria-labelledby="heading2" data-mdb-parent="#ta2amol-textSection">
                                            <div class="accordion-body text-readable">
                                                <p class="lead">
                                                    <?php echo $librariesDescription["ta2amolat"] ?>
                                                </p>
                                                <a href="https://madraset-elshamamsa.com/articles/html/Al7an.php"
                                                    class="btn btn-secondary btn-rounded btn-block btn-lg lift-landkit">
                                                    إلى مكتبة تأملات الألحان</a>

                                                <hr class="my-3">

                                                <h2 class="my-3">دولاب البطولات</h2>
                                                <div>
                                                    <p>
                                                        هتاخد جوايز على حسب عدد التأملات اللي عجبتك
                                                        (تأمل واحد / 10 تأملات / 25 / 50
                                                        / 100 تأمل)
                                                        <br>
                                                        <span class="fw-light">
                                                            لو الجايزة لونها أخضر يبقى معاك و تقدر تدوس عليها
                                                        </span>
                                                    </p>
                                                    <p>
                                                        تعالوا نتحمّس و نستمتع و نفهم ألحان كنيستنا الجميلة 😀
                                                    </p>
                                                </div>

                                                <div class="row py-5 d-flex justify-content-center">
                                                    <div class="text-center d-flex justify-content-center">
                                                        <?php
                                                        // Include possible modals to display
                                                        include $_SERVER['DOCUMENT_ROOT'] . "/trophies/ta2amolat.html";

                                                        if ($nbTa2amolatLiked >= 1)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#ta2amolat1" onclick="applause();">
                                                        <i class="fas fa-lg fa-bookmark text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="أول تأمل" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-lg fa-bookmark text-muted"></i></a>';

                                                        if ($nbTa2amolatLiked >= 10)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#ta2amolat2" onclick="applause();">
                                                        <i class="fas fa-2x fa-medal text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="10 تأملات" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-2x fa-medal text-muted"></i></a>';

                                                        if ($nbTa2amolatLiked >= 25)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#ta2amolat3" onclick="applause();">
                                                        <i class="fas fa-3x fa-star text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="25 تأمل" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-3x fa-star text-muted"></i></a>';

                                                        if ($nbTa2amolatLiked >= 50)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#ta2amolat4" onclick="applause();">
                                                        <i class="fas fa-4x fa-trophy text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="50 تأمل" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-4x fa-trophy text-muted"></i></a>';

                                                        if ($nbTa2amolatLiked >= 100)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#ta2amolat5" onclick="applause();">
                                                        <i class="fas fa-5x fa-graduation-cap text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="100 تأمل" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-5x fa-graduation-cap text-muted"></i></a>';
                                                        ?>
                                                    </div>
                                                    <div class="col-xs-12 shelf"></div>
                                                </div>

                                                <hr class="my-3">

                                                <div class="row mt-3">
                                                    <div class="col-md-6 mb-3">
                                                        <!--Card-->
                                                        <div
                                                            class="card card-cascade cascading-admin-card border shadow-2">
                                                            <!--Card Data-->
                                                            <div class="admin-up text-end">
                                                                <i class="fas fa-thumbs-up bg-al7an"></i>
                                                                <div class="data mb-3">
                                                                    <h4 class="fw-bold"><?php echo $nbTa2amolatLiked; ?>
                                                                    </h4>
                                                                    تأمل عجبك
                                                                </div>
                                                            </div>
                                                            <!--/.Card Data-->
                                                        </div>
                                                        <!--/.Card-->
                                                    </div>
                                                </div>
                                                <?php
                                                if ($nbTa2amolatLiked > 0) {
                                                    echo "<div dir='ltr'><table dir='rtl' id='ta2amolatTable' class='table-hover table-sm'>
                                                <thead class='blue-gradient text-white'>
                                                <tr>
                                                <th scope='col'>التأمل</th>
                                                <th scope='col'>المناسبة</th>
                                                <th scope='col'>Link</th>
                                                </tr>
                                                </thead>
                                                <tbody>";
                                                    $i = 0;
                                                    // output data of each row
                                                    while ($row2 = $resultTa2amolat->fetch_assoc()) {
                                                        $i++;
                                                        echo "<tr>";
                                                        echo "<td scope='row' class='ta2amolIdColumn border-bottom'>" . $row2['Ta2amolTitle'] . "</td>";
                                                        echo "<td class='border-bottom'>" . $row2['Category'] . "</td>";
                                                        echo "<td class='border-bottom'><a href='" . $row2['URL'] . "' class='text-primary'><i class='fas fa-link'></i></a></td>";
                                                        echo "</tr>";
                                                    }
                                                    echo "</tbody>
                                                </table></div>";
                                                } else {
                                                    echo "مافيش تأملات عجبتك؟ ادخل على
                                                <a href='https://madraset-elshamamsa.com/articles/html/Al7an.php'>صفحة تأملات الألحان</a>
                                                و استمتع بألحان كنيستنا";
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="ex-with-icons-tabs-2" role="tabpanel"
                                aria-labelledby="ex-with-icons-tab-2">

                                <div class="accordion my-5" id="taqs-textSection">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header accordion-taqs" id="heading3">
                                            <button data-mdb-collapse-init class="accordion-button collapsed"
                                                type="button" data-mdb-toggle="collapse" data-mdb-target="#collapse3"
                                                aria-expanded="true" aria-controls="collapse3">
                                                <i class="fas fa-list-ul me-2"></i>
                                                طقس
                                            </button>
                                        </h2>
                                        <div id="collapse3" class="accordion-collapse collapse show"
                                            aria-labelledby="heading3" data-mdb-parent="#taqs-textSection">
                                            <div class="accordion-body text-readable">
                                                <p class="lead">
                                                    <?php echo $librariesDescription["taqs"] ?>
                                                </p>
                                                <a href="https://madraset-elshamamsa.com/articles/html/Taqs.php"
                                                    class="btn btn-secondary btn-rounded btn-block btn-lg lift-landkit">
                                                    إلى مكتبة الطقس</a>

                                                <hr class="my-3">

                                                <h2 class="my-3">دولاب البطولات</h2>
                                                <div>
                                                    <p>
                                                        هتاخد جوايز على حسب عدد المعلومات اللي عجبتك
                                                        (معلومة واحدة / 10 معلومات / 25 / 50
                                                        / 100 معلومة)
                                                        <br>
                                                        <span class="fw-light">
                                                            لو الجايزة لونها أخضر يبقى معاك و تقدر تدوس عليها
                                                        </span>
                                                    </p>
                                                    <p class="text-success">
                                                        تعالوا نتحمّس و نستمتع و نفهم طقس كنيستنا الجميلة 😀
                                                    </p>
                                                </div>

                                                <div class="row py-5 d-flex justify-content-center">
                                                    <div class="text-center d-flex justify-content-center">
                                                        <?php
                                                        // Include possible modals to display
                                                        include $_SERVER['DOCUMENT_ROOT'] . "/trophies/taqs.html";

                                                        if ($nbTaqsLiked >= 1)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#taqs1" onclick="applause();">
                                                        <i class="fas fa-lg fa-bookmark text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="أول معلومة" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-lg fa-bookmark text-muted"></i></a>';

                                                        if ($nbTaqsLiked >= 10)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#taqs2" onclick="applause();">
                                                        <i class="fas fa-2x fa-medal text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="10 معلومات" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-2x fa-medal text-muted"></i></a>';

                                                        if ($nbTaqsLiked >= 25)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#taqs3" onclick="applause();">
                                                        <i class="fas fa-3x fa-star text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="25 معلومة" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-3x fa-star text-muted"></i></a>';

                                                        if ($nbTaqsLiked >= 50)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#taqs4" onclick="applause();">
                                                        <i class="fas fa-4x fa-trophy text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="50 معلومة" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-4x fa-trophy text-muted"></i></a>';

                                                        if ($nbTaqsLiked >= 100)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#taqs5" onclick="applause();">
                                                        <i class="fas fa-5x fa-graduation-cap text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="100 معلومة" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-5x fa-graduation-cap text-muted"></i></a>';
                                                        ?>
                                                    </div>
                                                    <div class="col-xs-12 shelf"></div>
                                                </div>

                                                <hr class="my-3">

                                                <div class="row mt-3">
                                                    <div class="col-md-6 mb-3">
                                                        <!--Card-->
                                                        <div
                                                            class="card card-cascade cascading-admin-card border shadow-2">
                                                            <!--Card Data-->
                                                            <div class="admin-up text-end">
                                                                <i class="fas fa-thumbs-up bg-taqs-dark"></i>
                                                                <div class="data mb-3">
                                                                    <h4 class="fw-bold"><?php echo $nbTaqsLiked; ?></h4>
                                                                    معلومة عجبتك
                                                                </div>
                                                            </div>
                                                            <!--/.Card Data-->
                                                        </div>
                                                        <!--/.Card-->
                                                    </div>
                                                </div>
                                                <?php
                                                if ($nbTaqsLiked > 0) {
                                                    echo "<div dir='ltr'><table dir='rtl' id='taqsTable' class='table-hover table-sm'>
                                                <thead class='blue-gradient text-white'>
                                                <tr>
                                                <th scope='col'>المعلومة</th>
                                                <th scope='col'>النوع</th>
                                                <th scope='col'>Link</th>
                                                </tr>
                                                </thead>
                                                <tbody>";
                                                    $i = 0;
                                                    // output data of each row
                                                    while ($row2 = $resultTaqs->fetch_assoc()) {
                                                        $i++;
                                                        echo "<tr>";
                                                        echo "<td scope='row' class='taqsIdColumn border-bottom'>" . $row2['Title'] . "</td>";
                                                        echo "<td class='border-bottom'>" . $row2['Category'] . "</td>";
                                                        echo "<td class='border-bottom'><a href='" . $row2['URL'] . "' class='text-primary'><i class='fas fa-link'></i></a></td>";
                                                        echo "</tr>";
                                                    }
                                                    echo "</tbody>
                                                </table></div>";
                                                } else {
                                                    echo "مافيش معلومات عجبتك؟ ادخل على
                                                <a href='https://madraset-elshamamsa.com/articles/html/Taqs.php'>مكتبة الطقس</a>
                                                و اعرف أكتر عن طقس كنيستنا";
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion my-5" id="coptic-textSection">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header accordion-coptic" id="headingtext4">
                                            <button data-mdb-collapse-init class="accordion-button collapsed"
                                                type="button" data-mdb-toggle="collapse"
                                                data-mdb-target="#collapsetextCoptic" aria-expanded="true"
                                                aria-controls="collapsetextCoptic">
                                                <i class="fas fa-key me-2"></i>
                                                قبطي
                                            </button>
                                        </h2>
                                        <div id="collapsetextCoptic" class="accordion-collapse collapse show"
                                            aria-labelledby="headingtext4" data-mdb-parent="#coptic-textSection">
                                            <div class="accordion-body text-readable">
                                                <p class="lead">
                                                    <?php echo $librariesDescription["coptic"] ?>
                                                </p>
                                                <a href="https://madraset-elshamamsa.com/articles/html/Coptic.php"
                                                    class="btn btn-secondary btn-rounded btn-block btn-lg lift-landkit">
                                                    إلى مكتبة القبطي</a>

                                                <hr class="my-3">

                                                <h2 class="my-3">دولاب البطولات</h2>
                                                <div>
                                                    <p>
                                                        هتاخد جوايز على حسب عدد الدروس اللي اتعلّمتها
                                                        (درس واحد / 10 دروس / 25 / 50 / 100
                                                        درس)
                                                        <br>
                                                        <span class="fw-light">
                                                            لو الجايزة لونها أخضر يبقى معاك و تقدر تدوس عليها
                                                        </span>
                                                    </p>
                                                    <p>
                                                        تعالوا نتحمّس و نستمتع و نعرف لغة كنيستنا الجميلة 😀
                                                    </p>
                                                </div>

                                                <div class="row py-5 d-flex justify-content-center">
                                                    <div class="text-center d-flex justify-content-center">
                                                        <?php
                                                        // Include possible modals to display
                                                        include $_SERVER['DOCUMENT_ROOT'] . "/trophies/coptic.html";

                                                        if ($nbCopticLearnt >= 1)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#coptic1" onclick="applause();">
                                                        <i class="fas fa-lg fa-bookmark text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="أول درس" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-lg fa-bookmark text-muted"></i></a>';

                                                        if ($nbCopticLearnt >= 10)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#coptic2" onclick="applause();">
                                                        <i class="fas fa-2x fa-medal text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="10 دروس" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-2x fa-medal text-muted"></i></a>';

                                                        if ($nbCopticLearnt >= 25)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#coptic3" onclick="applause();">
                                                        <i class="fas fa-3x fa-star text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="25 درس" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-3x fa-star text-muted"></i></a>';

                                                        if ($nbCopticLearnt >= 50)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#coptic4" onclick="applause();">
                                                        <i class="fas fa-4x fa-trophy text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="50 درس" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-4x fa-trophy text-muted"></i></a>';

                                                        if ($nbCopticLearnt >= 100)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#coptic5" onclick="applause();">
                                                        <i class="fas fa-5x fa-graduation-cap text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="100 درس" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-5x fa-graduation-cap text-muted"></i></a>';
                                                        ?>
                                                    </div>
                                                    <div class="col-xs-12 shelf"></div>
                                                </div>

                                                <hr class="my-3">

                                                <div class="row mt-3">
                                                    <div class="col-md-6 mb-3">
                                                        <!--Card-->
                                                        <div
                                                            class="card card-cascade cascading-admin-card border shadow-2">
                                                            <!--Card Data-->
                                                            <div class="admin-up text-end">
                                                                <i class="fas fa-graduation-cap bg-coptic-dark"></i>
                                                                <div class="data mb-3">
                                                                    <h4 class="fw-bold"><?php echo $nbCopticLearnt; ?>
                                                                    </h4>
                                                                    درس اتعلمته
                                                                    <br>
                                                                    <a href="https://madraset-elshamamsa.com/articles/html/Coptic.php"
                                                                        class="small">التفاصيل</a>
                                                                </div>
                                                            </div>
                                                            <!--/.Card Data-->
                                                        </div>
                                                        <!--/.Card-->
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <!--Card-->
                                                        <div
                                                            class="card card-cascade cascading-admin-card border shadow-2">
                                                            <!--Card Data-->
                                                            <div class="admin-up text-end">
                                                                <i class="fas fa-thumbs-up bg-coptic-dark"></i>
                                                                <div class="data mb-3">
                                                                    <h4 class="fw-bold"><?php echo $nbCopticLiked; ?>
                                                                    </h4>
                                                                    درس عجبك
                                                                    <br>
                                                                    <span class="text-muted small">التفاصيل تحت</span>
                                                                </div>
                                                            </div>
                                                            <!--/.Card Data-->
                                                        </div>
                                                        <!--/.Card-->
                                                    </div>
                                                </div>
                                                <?php
                                                if ($nbCopticLiked > 0) {
                                                    echo "<div dir='ltr'><table dir='rtl' id='copticTable' class='table-hover table-sm'>
                                                <thead class='blue-gradient text-white'>
                                                <tr>
                                                <th scope='col'>الدرس</th>
                                                <th scope='col'>المستوى</th>
                                                <th scope='col'>Link</th>
                                                </tr>
                                                </thead>
                                                <tbody>";
                                                    $i = 0;
                                                    // output data of each row
                                                    while ($row2 = $resultCoptic->fetch_assoc()) {
                                                        $i++;
                                                        echo "<tr>";
                                                        echo "<td scope='row' class='copticIdColumn border-bottom'>" . $row2['DarsTitle'] . "</td>";
                                                        echo "<td class='border-bottom'>" . $row2['DifficultyLevel'] . "</td>";
                                                        echo "<td class='border-bottom'><a href='" . $row2['URL'] . "' class='text-primary'><i class='fas fa-link'></i></a></td>";
                                                        echo "</tr>";
                                                    }
                                                    echo "</tbody>
                                                </table></div>";
                                                } else {
                                                    echo "مافيش دروس عجبتك؟ ادخل على
                                                <a href='https://madraset-elshamamsa.com/articles/html/Coptic.php'>مكتبة القبطي</a>
                                                و استمتع بلُغة كنيستنا";
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion my-5" id="tari5-textSection">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header accordion-tari5" id="heading6">
                                            <button data-mdb-collapse-init class="accordion-button collapsed"
                                                type="button" data-mdb-toggle="collapse" data-mdb-target="#collapse6"
                                                aria-expanded="true" aria-controls="collapse6">
                                                <i class="fas fa-history me-2"></i>
                                                تاريخ كنيسة
                                            </button>
                                        </h2>
                                        <div id="collapse6" class="accordion-collapse collapse show"
                                            aria-labelledby="heading6" data-mdb-parent="#tari5-textSection">
                                            <div class="accordion-body text-readable">
                                                <p class="lead">
                                                    <?php echo $librariesDescription["tari5"] ?>
                                                </p>
                                                <a href="https://madraset-elshamamsa.com/articles/html/Tari5Kenisa.php"
                                                    class="btn btn-secondary btn-rounded btn-block btn-lg lift-landkit">
                                                    إلى مكتبة تاريخ الكنيسة</a>

                                                <hr class="my-3">

                                                <h2 class="my-3">دولاب البطولات</h2>
                                                <div>
                                                    <p>
                                                        هتاخد جوايز على حسب عدد المعلومات اللي عجبتك
                                                        (معلومة واحدة / 10 معلومات / 25 / 50
                                                        / 100 معلومة)
                                                        <br>
                                                        <span class="fw-light">
                                                            لو الجايزة لونها أخضر يبقى معاك و تقدر تدوس عليها
                                                        </span>
                                                    </p>
                                                    <p class="text-success">
                                                        تعالوا نتحمّس و نستمتع و نعرف تاريخ كنيستنا الجميلة 😀
                                                    </p>
                                                </div>

                                                <div class="row py-5 d-flex justify-content-center">
                                                    <div class="text-center d-flex justify-content-center">
                                                        <?php
                                                        // Include possible modals to display
                                                        include $_SERVER['DOCUMENT_ROOT'] . "/trophies/tari5.html";

                                                        if ($nbTari5Liked >= 1)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#tari51" onclick="applause();">
                                                        <i class="fas fa-lg fa-bookmark text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="أول معلومة" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-lg fa-bookmark text-muted"></i></a>';

                                                        if ($nbTari5Liked >= 10)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#tari52" onclick="applause();">
                                                        <i class="fas fa-2x fa-medal text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="10 معلومات" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-2x fa-medal text-muted"></i></a>';

                                                        if ($nbTari5Liked >= 25)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#tari53" onclick="applause();">
                                                        <i class="fas fa-3x fa-star text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="25 معلومة" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-3x fa-star text-muted"></i></a>';

                                                        if ($nbTari5Liked >= 50)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#tari54" onclick="applause();">
                                                        <i class="fas fa-4x fa-trophy text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="50 معلومة" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-4x fa-trophy text-muted"></i></a>';

                                                        if ($nbTari5Liked >= 100)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#tari55" onclick="applause();">
                                                        <i class="fas fa-5x fa-graduation-cap text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="100 معلومة" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-5x fa-graduation-cap text-muted"></i></a>';
                                                        ?>
                                                    </div>
                                                    <div class="col-xs-12 shelf"></div>
                                                </div>

                                                <hr class="my-3">

                                                <div class="row mt-3">
                                                    <div class="col-md-6 mb-3">
                                                        <!--Card-->
                                                        <div
                                                            class="card card-cascade cascading-admin-card border shadow-2">
                                                            <!--Card Data-->
                                                            <div class="admin-up text-end">
                                                                <i class="fas fa-thumbs-up bg-tari5"></i>
                                                                <div class="data mb-3">
                                                                    <h4 class="fw-bold"><?php echo $nbTari5Liked; ?>
                                                                    </h4>
                                                                    معلومة عجبتك
                                                                </div>
                                                            </div>
                                                            <!--/.Card Data-->
                                                        </div>
                                                        <!--/.Card-->
                                                    </div>
                                                </div>
                                                <?php
                                                if ($nbTari5Liked > 0) {
                                                    echo "<div dir='ltr'><table dir='rtl' id='tari5Table' class='table-hover table-sm'>
                                                <thead class='blue-gradient text-white'>
                                                <tr>
                                                <th scope='col'>المعلومة</th>
                                                <th scope='col'>النوع</th>
                                                <th scope='col'>Link</th>
                                                </tr>
                                                </thead>
                                                <tbody>";
                                                    $i = 0;
                                                    // output data of each row
                                                    while ($row2 = $resultTari5->fetch_assoc()) {
                                                        $i++;
                                                        echo "<tr>";
                                                        echo "<td scope='row' class='tari5IdColumn border-bottom'>" . $row2['Title'] . "</td>";
                                                        echo "<td class='border-bottom'>" . $row2['Category'] . "</td>";
                                                        echo "<td class='border-bottom'><a href='" . $row2['URL'] . "' class='text-primary'><i class='fas fa-link'></i></a></td>";
                                                        echo "</tr>";
                                                    }
                                                    echo "</tbody>
                                                </table></div>";
                                                } else {
                                                    echo "مافيش معلومات عجبتك؟ ادخل على
                                                <a href='https://madraset-elshamamsa.com/articles/html/Tari5Kenisa.php'>مكتبة تاريخ الكنيسة</a>
                                                و اعرف أكتر عن تاريخ كنيستنا";
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="ex-with-icons-tabs-3" role="tabpanel"
                                aria-labelledby="ex-with-icons-tab-3">

                                <div class="accordion my-5" id="Bible-textSection">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header accordion-Bible accordion-primary" id="heading7">
                                            <button data-mdb-collapse-init class="accordion-button collapsed"
                                                type="button" data-mdb-toggle="collapse" data-mdb-target="#collapse7"
                                                aria-expanded="true" aria-controls="collapse7">
                                                <i class="fas fa-book-reader me-2"></i>
                                                ملخص الكتاب المقدس
                                            </button>
                                        </h2>
                                        <div id="collapse7" class="accordion-collapse collapse show"
                                            aria-labelledby="heading7" data-mdb-parent="#Bible-textSection">
                                            <div class="accordion-body text-readable">
                                                <p class="lead">
                                                    <?php echo $librariesDescription["bible"] ?>
                                                </p>
                                                <a href="https://madraset-elshamamsa.com/articles/html/bibleSummary.php"
                                                    class="btn btn-secondary btn-rounded btn-block btn-lg lift-landkit">
                                                    إلى مكتبة ملخص الكتاب المقدس</a>

                                                <hr class="my-3">

                                                <h2 class="my-3">دولاب البطولات</h2>
                                                <div>
                                                    <p>
                                                        هتاخد جوايز على حسب عدد الملخصات اللي عجبتك
                                                        (ملخص واحد / 10 ملخصات / 25 ملخص / 50 ملخص
                                                        / 70
                                                        ملخص)
                                                        <br>
                                                        <span class="fw-light">
                                                            لو الجايزة لونها أخضر يبقى معاك و تقدر تدوس عليها
                                                        </span>
                                                    </p>
                                                    <p>
                                                        تعالوا نتحمّس و نستمتع و نعرف كلمة ربنا 😀
                                                    </p>
                                                </div>

                                                <div class="row py-5 d-flex justify-content-center">
                                                    <div class="text-center d-flex justify-content-center">
                                                        <?php
                                                        // Include possible modals to display
                                                        include $_SERVER['DOCUMENT_ROOT'] . "/trophies/bibleSummary.html";

                                                        if ($nbBibleLiked >= 1)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#bible1" onclick="applause();">
                                                        <i class="fas fa-lg fa-bookmark text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="أول ملخص" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-lg fa-bookmark text-muted"></i></a>';

                                                        if ($nbBibleLiked >= 10)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#bible2" onclick="applause();">
                                                        <i class="fas fa-2x fa-medal text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="10 ملخصات" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-2x fa-medal text-muted"></i></a>';

                                                        if ($nbBibleLiked >= 25)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#bible3" onclick="applause();">
                                                        <i class="fas fa-3x fa-star text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="25 ملخص" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-3x fa-star text-muted"></i></a>';

                                                        if ($nbBibleLiked >= 50)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#bible4" onclick="applause();">
                                                        <i class="fas fa-4x fa-trophy text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="50 ملخص" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-4x fa-trophy text-muted"></i></a>';

                                                        if ($nbBibleLiked >= 70)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#bible5" onclick="applause();">
                                                        <i class="fas fa-5x fa-graduation-cap text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="70 ملخص" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-5x fa-graduation-cap text-muted"></i></a>';
                                                        ?>
                                                    </div>
                                                    <div class="col-xs-12 shelf"></div>
                                                </div>

                                                <hr class="my-3">

                                                <div class="row mt-3">
                                                    <div class="col-md-6 mb-3">
                                                        <!--Card-->
                                                        <div
                                                            class="card card-cascade cascading-admin-card border shadow-2">
                                                            <!--Card Data-->
                                                            <div class="admin-up text-end">
                                                                <i class="fas fa-thumbs-up bg-primary"></i>
                                                                <div class="data mb-3">
                                                                    <h4 class="fw-bold"><?php echo $nbBibleLiked; ?>
                                                                    </h4>
                                                                    ملخص عجبك
                                                                </div>
                                                            </div>
                                                            <!--/.Card Data-->
                                                        </div>
                                                        <!--/.Card-->
                                                    </div>
                                                </div>
                                                <?php
                                                if ($nbBibleLiked > 0) {
                                                    echo "<div dir='ltr'><table dir='rtl' id='BibleTable' class='table-hover table-sm'>
                                                <thead class='blue-gradient text-white'>
                                                <tr>
                                                <th scope='col'>السفر</th>
                                                <th scope='col'>النوع</th>
                                                <th scope='col'>Link</th>
                                                </tr>
                                                </thead>
                                                <tbody>";
                                                    $i = 0;
                                                    // output data of each row
                                                    while ($row2 = $resultBible->fetch_assoc()) {
                                                        $i++;
                                                        echo "<tr>";
                                                        echo "<td scope='row' class='BibleIdColumn border-bottom'>" . $row2['Title'] . "</td>";
                                                        echo "<td class='border-bottom'>" . $row2['Category'] . "</td>";
                                                        echo "<td class='border-bottom'><a href='" . $row2['URL'] . "' class='text-primary'><i class='fas fa-link'></i></a></td>";
                                                        echo "</tr>";
                                                    }
                                                    echo "</tbody>
                                                </table></div>";
                                                } else {
                                                    echo "مافيش ملخص عجبك؟ ادخل على
                                                <a href='https://madraset-elshamamsa.com/articles/html/bibleSummary.php'>مكتبة ملخص  الكتاب المقدس</a>
                                                و استمتع بالملخصات";
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion my-5" id="verse-textSection">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header accordion-verse accordion-info" id="heading8">
                                            <button data-mdb-collapse-init class="accordion-button collapsed"
                                                type="button" data-mdb-toggle="collapse" data-mdb-target="#collapse8"
                                                aria-expanded="true" aria-controls="collapse8">
                                                <i class="fas fa-praying-hands me-2"></i>
                                                تأملات على الآيات
                                            </button>
                                        </h2>
                                        <div id="collapse8" class="accordion-collapse collapse show"
                                            aria-labelledby="heading8" data-mdb-parent="#verse-textSection">
                                            <div class="accordion-body text-readable">
                                                <p class="lead">
                                                    <?php echo $librariesDescription["verses"] ?>
                                                </p>
                                                <a href="https://madraset-elshamamsa.com/verseOfTheDay.php"
                                                    class="btn btn-secondary btn-rounded btn-block btn-lg lift-landkit">
                                                    إلى مكتبة الآيات</a>
                                                <hr class="my-3">

                                                <h2 class="my-3">دولاب البطولات</h2>
                                                <div>
                                                    <p>
                                                        هتاخد جوايز على حسب عدد الآيات اللي عجبتك من مكتبة الآيات:
                                                        <br>
                                                        <span class="text-info">
                                                            كتاب مقدس مفتوح (آية واحدة) / ودن منصتة لصوت ربنا
                                                            (10 آيات)
                                                            / فرح بكلمة ربنا (25 آية) / حياة بكلمة ربنا (50 آية) / ثمر
                                                            بكلمة
                                                            ربنا
                                                            (100 آية)
                                                        </span>
                                                        <br>
                                                        <span class="fw-light">
                                                            لو الجايزة لونها أخضر يبقى معاك و تقدر تدوس عليها
                                                        </span>
                                                    </p>
                                                    <p class="text-success">
                                                        تعالوا نتحمّس و نستمتع و نتأمل في كلمة ربنا 😀
                                                    </p>
                                                </div>

                                                <div class="row py-5 d-flex justify-content-center">
                                                    <div class="text-center d-flex justify-content-center">
                                                        <?php
                                                        // Include possible modals to display
                                                        include $_SERVER['DOCUMENT_ROOT'] . "/trophies/verses.html";

                                                        if ($nbVerseLiked >= 1)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#verses1" onclick="applause();">
                                                        <i class="fas fa-lg fa-book-open text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="أول آية" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-lg fa-book-open text-muted"></i></a>';

                                                        if ($nbVerseLiked >= 10)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#verses2" onclick="applause();">
                                                        <i class="fas fa-2x fa-headphones text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="10 آيات" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-2x fa-headphones text-muted"></i></a>';

                                                        if ($nbVerseLiked >= 25)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#verses3" onclick="applause();">
                                                        <i class="fas fa-3x fa-grin-beam text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="25 آية" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-3x fa-grin-beam text-muted"></i></a>';

                                                        if ($nbVerseLiked >= 50)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#verses4" onclick="applause();">
                                                        <i class="fas fa-4x fa-lightbulb text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="50 آية" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-4x fa-lightbulb text-muted"></i></a>';

                                                        if ($nbVerseLiked >= 100)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#verses5" onclick="applause();">
                                                        <i class="fas fa-5x fa-bible text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="100 آية" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-5x fa-bible text-muted"></i></a>';
                                                        ?>
                                                    </div>
                                                    <div class="col-xs-12 shelf"></div>
                                                </div>

                                                <hr class="my-3">

                                                <div class="row mt-3">
                                                    <div class="col-md-6 mb-3">
                                                        <!--Card-->
                                                        <div
                                                            class="card card-cascade cascading-admin-card border shadow-2">
                                                            <!--Card Data-->
                                                            <div class="admin-up text-end">
                                                                <i class="fas fa-thumbs-up bg-info"></i>
                                                                <div class="data mb-3">
                                                                    <h4 class="fw-bold"><?php echo $nbVerseLiked; ?>
                                                                    </h4>
                                                                    آية عجبتك
                                                                </div>
                                                            </div>
                                                            <!--/.Card Data-->
                                                        </div>
                                                        <!--/.Card-->
                                                    </div>
                                                </div>
                                                <?php
                                                if ($nbVerseLiked > 0) {
                                                    echo "<div dir='ltr'><table dir='rtl' id='verseTable' class='table-hover table-sm'>
                                                <thead class='blue-gradient text-white'>
                                                <tr>
                                                <th scope='col'>الآية</th>
                                                <th scope='col'>الشاهد</th>
                                                <th scope='col'>Link</th>
                                                </tr>
                                                </thead>
                                                <tbody>";
                                                    $i = 0;
                                                    // output data of each row
                                                    while ($row2 = $resultVerse->fetch_assoc()) {
                                                        $i++;
                                                        echo "<tr>";
                                                        echo "<td scope='row' class='verseIdColumn border-bottom'>" . $row2['Aya'] . "</td>";
                                                        echo "<td class='border-bottom'>" . $row2['Shahed'] . "</td>";
                                                        echo "<td class='border-bottom'><a href='https://madraset-elshamamsa.com/generateVerse.php?id=" . $row2['ID'] . "' class='text-primary'><i class='fas fa-link'></i></a></td>";
                                                        echo "</tr>";
                                                    }
                                                    echo "</tbody>
                                                </table></div>";
                                                } else {
                                                    echo "مافيش تأمل عجبك؟ ادخل على
                                                <a href='https://madraset-elshamamsa.com/verseOfTheDay.php'>مكتبة الآيات</a>
                                                و استمتع بالتأملات";
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion my-5" id="cartoon-textSection">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header accordion-cartoon" id="heading9">
                                            <button data-mdb-collapse-init class="accordion-button collapsed"
                                                type="button" data-mdb-toggle="collapse" data-mdb-target="#collapse9"
                                                aria-expanded="true" aria-controls="collapse9">
                                                <i class="fas fa-video me-2"></i>
                                                كارتون الكتاب المقدس
                                            </button>
                                        </h2>
                                        <div id="collapse9" class="accordion-collapse collapse show"
                                            aria-labelledby="heading9" data-mdb-parent="#cartoon-textSection">
                                            <div class="accordion-body text-readable">
                                                <p class="lead">
                                                    <?php echo $librariesDescription["cartoon"] ?>
                                                </p>
                                                <a href="https://madraset-elshamamsa.com/articles/html/Cartoon.php"
                                                    class="btn btn-secondary btn-rounded btn-block btn-lg lift-landkit">
                                                    إلى مكتبة كارتون الكتاب المقدس</a>

                                                <hr class="my-3">

                                                <h2 class="my-3">دولاب البطولات</h2>
                                                <div>
                                                    <p>
                                                        هتاخد جوايز على حسب عدد الكارتون اللي عجبك من مكتبة الكارتون:
                                                        <br>
                                                        <span class="text-cartoon">
                                                            مشاهدة القصص (كارتون واحد) / تركيز معاها (10 كارتون)
                                                            / تفاعل
                                                            مع الشخصيات (25 كارتون) / نطلع بكنوز و دروس عملية (50
                                                            كارتون) /
                                                            تأمل في
                                                            قصص حوالينا نتعلّم منها (100 كارتون)
                                                        </span>
                                                        <br>
                                                        <span class="fw-light">
                                                            لو الجايزة لونها أخضر يبقى معاك و تقدر تدوس عليها
                                                        </span>
                                                    </p>
                                                    <p>
                                                        تعالوا نتحمّس و نستمتع و نعيش حكايات الكتاب المقدس 😀
                                                    </p>
                                                </div>

                                                <div class="row py-5 d-flex justify-content-center">
                                                    <div class="text-center d-flex justify-content-center">
                                                        <?php
                                                        // Include possible modals to display
                                                        include $_SERVER['DOCUMENT_ROOT'] . "/trophies/cartoon.html";

                                                        if ($nbCartoonLiked >= 1)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#cartoon1" onclick="applause();">
                                                        <i class="fas fa-lg fa-tv text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="أول كارتون" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-lg fa-tv text-muted"></i></a>';

                                                        if ($nbCartoonLiked >= 10)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#cartoon2" onclick="applause();">
                                                        <i class="fas fa-2x fa-glasses text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="10 كارتون" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-2x fa-glasses text-muted"></i></a>';

                                                        if ($nbCartoonLiked >= 25)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#cartoon3" onclick="applause();">
                                                        <i class="fas fa-3x fa-gamepad text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="25 كارتون" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-3x fa-gamepad text-muted"></i></a>';

                                                        if ($nbCartoonLiked >= 50)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#cartoon4" onclick="applause();">
                                                        <i class="fas fa-4x fa-gem text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="50 كارتون" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-4x fa-gem text-muted"></i></a>';

                                                        if ($nbCartoonLiked >= 100)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#cartoon5" onclick="applause();">
                                                        <i class="fas fa-5x fa-camera text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="100 كارتون" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-5x fa-camera text-muted"></i></a>';
                                                        ?>
                                                    </div>
                                                    <div class="col-xs-12 shelf"></div>
                                                </div>

                                                <hr class="my-3">

                                                <div class="row mt-3">
                                                    <div class="col-md-6 mb-3">
                                                        <!--Card-->
                                                        <div
                                                            class="card card-cascade cascading-admin-card border shadow-2">
                                                            <!--Card Data-->
                                                            <div class="admin-up text-end">
                                                                <i class="fas fa-thumbs-up bg-cartoon"></i>
                                                                <div class="data mb-3">
                                                                    <h4 class="fw-bold"><?php echo $nbCartoonLiked; ?>
                                                                    </h4>
                                                                    كارتون عجبك
                                                                </div>
                                                            </div>
                                                            <!--/.Card Data-->
                                                        </div>
                                                        <!--/.Card-->
                                                    </div>
                                                </div>
                                                <?php
                                                if ($nbCartoonLiked > 0) {
                                                    echo "<div dir='ltr'><table dir='rtl' id='cartoonTable' class='table-hover table-sm'>
                                                <thead class='blue-gradient text-white'>
                                                <tr>
                                                <th scope='col'>الموضوع</th>
                                                <th scope='col'>الشاهد</th>
                                                <th scope='col'>Link</th>
                                                </tr>
                                                </thead>
                                                <tbody>";
                                                    $i = 0;
                                                    // output data of each row
                                                    while ($row2 = $resultCartoon->fetch_assoc()) {
                                                        $i++;
                                                        echo "<tr>";
                                                        echo "<td scope='row' class='cartoonIdColumn border-bottom'>" . $row2['CartoonTitle'] . "</td>";
                                                        echo "<td class='border-bottom'>" . $row2['Shahed'] . "</td>";
                                                        echo "<td class='border-bottom'><a href='" . $row2['URL'] . "' class='text-primary'><i class='fas fa-link'></i></a></td>";
                                                        echo "</tr>";
                                                    }
                                                    echo "</tbody>
                                                </table></div>";
                                                } else {
                                                    echo "مافيش كارتون عجبك؟ ادخل على
                                                <a href='https://madraset-elshamamsa.com/articles/html/Cartoon.php'>مكتبة كارتون  الكتاب المقدس</a>
                                                و استمتع بالكارتون";
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="ex-with-icons-tabs-4" role="tabpanel"
                                aria-labelledby="ex-with-icons-tab-4">

                                <div class="accordion my-5" id="wa3zat-textSection">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header accordion-wa3za" id="heading10">
                                            <button data-mdb-collapse-init class="accordion-button collapsed"
                                                type="button" data-mdb-toggle="collapse" data-mdb-target="#collapse10"
                                                aria-expanded="true" aria-controls="collapse10">
                                                <i class="fas fa-microphone me-2"></i>
                                                وعظات
                                            </button>
                                        </h2>
                                        <div id="collapse10" class="accordion-collapse collapse show"
                                            aria-labelledby="heading10" data-mdb-parent="#wa3zat-textSection">
                                            <div class="accordion-body text-readable">
                                                <p class="lead">
                                                    <?php echo $librariesDescription["wa3zat"] ?>
                                                </p>
                                                <a href="https://madraset-elshamamsa.com/articles/html/Wa3zat.php"
                                                    class="btn btn-secondary btn-rounded btn-block btn-lg lift-landkit">
                                                    إلى مكتبة الوعظات</a>

                                                <hr class="my-3">

                                                <h2 class="my-3">دولاب البطولات</h2>
                                                <div>
                                                    <p>
                                                        هتاخد جوايز على حسب عدد الوعظات اللي عجبتك
                                                        (وعظة واحدة / 10 وعظات / 25 / 50 / 100 وعظة)
                                                        <br>
                                                        <span class="fw-light">
                                                            لو الجايزة لونها أخضر يبقى معاك و تقدر تدوس عليها
                                                        </span>
                                                    </p>
                                                    <p class="text-success">
                                                        تعالوا نتحمّس و نستمتع و نسمع كلمات الروح القدس على لسان
                                                        معلّمينا و نعمل
                                                        بيها 😀
                                                    </p>
                                                </div>

                                                <div class="row py-5 d-flex justify-content-center">
                                                    <div class="text-center d-flex justify-content-center">
                                                        <?php
                                                        // Include possible modals to display
                                                        include $_SERVER['DOCUMENT_ROOT'] . "/trophies/wa3zat.html";

                                                        if ($nbWa3zatLiked >= 1)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#wa3zat1" onclick="applause();">
                                                        <i class="fas fa-lg fa-bell text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="أول وعظة" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-lg fa-bell text-muted"></i></a>';

                                                        if ($nbWa3zatLiked >= 10)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#wa3zat2" onclick="applause();">
                                                        <i class="fas fa-2x fa-lightbulb text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="10 وعظات" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-2x fa-lightbulb text-muted"></i></a>';

                                                        if ($nbWa3zatLiked >= 25)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#wa3zat3" onclick="applause();">
                                                        <i class="fas fa-3x fa-key text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="25 وعظة" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-3x fa-key text-muted"></i></a>';

                                                        if ($nbWa3zatLiked >= 50)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#wa3zat4" onclick="applause();">
                                                        <i class="fas fa-4x fa-bible text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="50 وعظة" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-4x fa-bible text-muted"></i></a>';

                                                        if ($nbWa3zatLiked >= 100)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#wa3zat5" onclick="applause();">
                                                        <i class="fas fa-5x fa-church text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="100 وعظة" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-5x fa-church text-muted"></i></a>';
                                                        ?>
                                                    </div>
                                                    <div class="col-xs-12 shelf"></div>
                                                </div>

                                                <hr class="my-3">

                                                <div class="row mt-3">
                                                    <div class="col-md-6 mb-3">
                                                        <!--Card-->
                                                        <div
                                                            class="card card-cascade cascading-admin-card border shadow-2">
                                                            <!--Card Data-->
                                                            <div class="admin-up text-end">
                                                                <i class="fas fa-thumbs-up bg-wa3za"></i>
                                                                <div class="data mb-3">
                                                                    <h4 class="fw-bold"><?php echo $nbWa3zatLiked; ?>
                                                                    </h4>
                                                                    وعظة عجبتك
                                                                </div>
                                                            </div>
                                                            <!--/.Card Data-->
                                                        </div>
                                                        <!--/.Card-->
                                                    </div>
                                                </div>
                                                <?php
                                                if ($nbWa3zatLiked > 0) {
                                                    echo "<div dir='ltr'><table dir='rtl' id='wa3zaTable' class='table-hover table-sm'>
                                                <thead class='blue-gradient text-white'>
                                                <tr>
                                                <th scope='col'>الموضوع</th>
                                                <th scope='col'>الواعظ</th>
                                                <th scope='col'>Link</th>
                                                </tr>
                                                </thead>
                                                <tbody>";
                                                    $i = 0;
                                                    // output data of each row
                                                    while ($row2 = $resultWa3zat->fetch_assoc()) {
                                                        $i++;
                                                        echo "<tr>";
                                                        echo "<td scope='row' class='cartoonIdColumn border-bottom'>" . $row2['Wa3zaTitle'] . "</td>";
                                                        echo "<td class='border-bottom'>" . $row2['Wa3ez'] . "</td>";
                                                        echo "<td class='border-bottom'><a href='" . $row2['URL'] . "' class='text-primary'><i class='fas fa-link'></i></a></td>";
                                                        echo "</tr>";
                                                    }
                                                    echo "</tbody>
                                                </table></div>";
                                                } else {
                                                    echo "مافيش وعظة عجبتك؟ ادخل على
                                                <a href='https://madraset-elshamamsa.com/articles/html/Wa3zat.php'>مكتبة الوعظات</a>
                                                و استمتع بالوعظات";
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion my-5" id="kotob-textSection">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header accordion-kotob" id="heading11">
                                            <button data-mdb-collapse-init class="accordion-button collapsed"
                                                type="button" data-mdb-toggle="collapse" data-mdb-target="#collapse11"
                                                aria-expanded="true" aria-controls="collapse11">
                                                <i class="fas fa-book me-2"></i>
                                                كتب و مقالات
                                            </button>
                                        </h2>
                                        <div id="collapse11" class="accordion-collapse collapse show"
                                            aria-labelledby="heading11" data-mdb-parent="#kotob-textSection">
                                            <div class="accordion-body text-readable">
                                                <p class="lead">
                                                    <?php echo $librariesDescription["kotob"] ?>
                                                </p>
                                                <a href="https://madraset-elshamamsa.com/articles/html/Mola5asat.php"
                                                    class="btn btn-secondary btn-rounded btn-block btn-lg lift-landkit">
                                                    إلى مكتبة الكتب و المقالات</a>

                                                <hr class="my-3">

                                                <h2 class="my-3">دولاب البطولات</h2>
                                                <div>
                                                    <p>
                                                        هتاخد جوايز على حسب عدد الكتب اللي عجبتك
                                                        (كتاب واحد / 10 كتب / 25 / 50 / 100 كتاب)
                                                        <br>
                                                        <span class="fw-light">
                                                            لو الجايزة لونها أخضر يبقى معاك و تقدر تدوس عليها
                                                        </span>
                                                    </p>
                                                    <p>
                                                        تعالوا نتحمّس و نستمتع و نقرا كلمات الروح القدس على أقلام
                                                        معلّمينا و
                                                        نعمل بيها 😀
                                                    </p>
                                                </div>

                                                <div class="row py-5 d-flex justify-content-center">
                                                    <div class="text-center d-flex justify-content-center">
                                                        <?php
                                                        // Include possible modals to display
                                                        include $_SERVER['DOCUMENT_ROOT'] . "/trophies/mola5asat.html";

                                                        if ($nbKotobLiked >= 1)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#mola5as1" onclick="applause();">
                                                        <i class="fas fa-lg fa-bookmark text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="أول كتاب" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-lg fa-bookmark text-muted"></i></a>';

                                                        if ($nbKotobLiked >= 10)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#mola5as2" onclick="applause();">
                                                        <i class="fas fa-2x fa-medal text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="10 كتب" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-2x fa-medal text-muted"></i></a>';

                                                        if ($nbKotobLiked >= 25)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#mola5as3" onclick="applause();">
                                                        <i class="fas fa-3x fa-star text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="25 كتاب" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-3x fa-star text-muted"></i></a>';

                                                        if ($nbKotobLiked >= 50)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#mola5as4" onclick="applause();">
                                                        <i class="fas fa-4x fa-trophy text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="50 كتاب" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-4x fa-trophy text-muted"></i></a>';

                                                        if ($nbKotobLiked >= 100)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#mola5as5" onclick="applause();">
                                                        <i class="fas fa-5x fa-graduation-cap text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="100 كتاب" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-5x fa-graduation-cap text-muted"></i></a>';
                                                        ?>
                                                    </div>
                                                    <div class="col-xs-12 shelf"></div>
                                                </div>

                                                <hr class="my-3">

                                                <div class="row mt-3">
                                                    <div class="col-md-6 mb-3">
                                                        <!--Card-->
                                                        <div
                                                            class="card card-cascade cascading-admin-card border shadow-2">
                                                            <!--Card Data-->
                                                            <div class="admin-up text-end">
                                                                <i class="fas fa-thumbs-up bg-ketab-dark"></i>
                                                                <div class="data mb-3">
                                                                    <h4 class="fw-bold"><?php echo $nbKotobLiked; ?>
                                                                    </h4>
                                                                    كتاب عجبك
                                                                </div>
                                                            </div>
                                                            <!--/.Card Data-->
                                                        </div>
                                                        <!--/.Card-->
                                                    </div>
                                                </div>
                                                <?php
                                                if ($nbKotobLiked > 0) {
                                                    echo "<div dir='ltr'><table dir='rtl' id='kotobTable' class='table-hover table-sm'>
                                                <thead class='blue-gradient text-white'>
                                                <tr>
                                                <th scope='col'>الكتاب</th>
                                                <th scope='col'>النوع</th>
                                                <th scope='col'>Link</th>
                                                </tr>
                                                </thead>
                                                <tbody>";
                                                    $i = 0;
                                                    // output data of each row
                                                    while ($row2 = $resultKotob->fetch_assoc()) {
                                                        $i++;
                                                        echo "<tr>";
                                                        echo "<td scope='row' class='cartoonIdColumn border-bottom'>" . $row2['KetabTitle'] . "</td>";
                                                        echo "<td class='border-bottom'>" . $row2['Category'] . "</td>";
                                                        echo "<td class='border-bottom'><a href='" . $row2['URL'] . "' class='text-primary'><i class='fas fa-link'></i></a></td>";
                                                        echo "</tr>";
                                                    }
                                                    echo "</tbody>
                                                </table></div>";
                                                } else {
                                                    echo "مافيش كتاب عجبك؟ ادخل على
                                                <a href='https://madraset-elshamamsa.com/articles/html/Mola5asat.php'>مكتبة الكتب و المقالات</a>
                                                و استمتع بالقراءة";
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion my-5" id="ma3lomat-textSection">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header accordion-ma3lomat" id="heading12">
                                            <button data-mdb-collapse-init class="accordion-button collapsed"
                                                type="button" data-mdb-toggle="collapse" data-mdb-target="#collapse12"
                                                aria-expanded="true" aria-controls="collapse12">
                                                <i class="fas fa-glasses me-2"></i>
                                                معلومات عامة
                                            </button>
                                        </h2>
                                        <div id="collapse12" class="accordion-collapse collapse show"
                                            aria-labelledby="heading12" data-mdb-parent="#ma3lomat-textSection">
                                            <div class="accordion-body text-readable">
                                                <p class="lead">
                                                    <?php echo $librariesDescription["general"] ?>
                                                </p>
                                                <a href="https://madraset-elshamamsa.com/articles/html/General.php"
                                                    class="btn btn-secondary btn-rounded btn-block btn-lg lift-landkit">
                                                    إلى مكتبة المعلومات العامة</a>

                                                <hr class="my-3">

                                                <h2 class="my-3">دولاب البطولات</h2>
                                                <div>
                                                    <p>
                                                        هتاخد جوايز على حسب عدد المعلومات اللي عجبتك
                                                        (معلومة واحدة / 10 معلومات / 25 / 50 /
                                                        100
                                                        معلومة)
                                                        <br>
                                                        <span class="fw-light">
                                                            لو الجايزة لونها أخضر يبقى معاك و تقدر تدوس عليها
                                                        </span>
                                                    </p>
                                                    <p>
                                                        تعالوا نتحمّس و نستمتع و نعرف قصص و معلومات مفيدة 😀
                                                    </p>
                                                </div>

                                                <div class="row py-5 d-flex justify-content-center">
                                                    <div class="text-center d-flex justify-content-center">
                                                        <?php
                                                        // Include possible modals to display
                                                        include $_SERVER['DOCUMENT_ROOT'] . "/trophies/ma3lomat.html";

                                                        if ($nbMa3lomatLiked >= 1)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#ma3loma1" onclick="applause();">
                                                        <i class="fas fa-lg fa-bookmark text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="أول معلومة" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-lg fa-bookmark text-muted"></i></a>';

                                                        if ($nbMa3lomatLiked >= 10)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#ma3loma2" onclick="applause();">
                                                        <i class="fas fa-2x fa-medal text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="10 معلومات" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-2x fa-medal text-muted"></i></a>';

                                                        if ($nbMa3lomatLiked >= 25)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#ma3loma3" onclick="applause();">
                                                        <i class="fas fa-3x fa-star text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="25 معلومة" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-3x fa-star text-muted"></i></a>';

                                                        if ($nbMa3lomatLiked >= 50)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#ma3loma4" onclick="applause();">
                                                        <i class="fas fa-4x fa-trophy text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="50 معلومة" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-4x fa-trophy text-muted"></i></a>';

                                                        if ($nbMa3lomatLiked >= 100)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#ma3loma5" onclick="applause();">
                                                        <i class="fas fa-5x fa-graduation-cap text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="100 معلومة" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-5x fa-graduation-cap text-muted"></i></a>';
                                                        ?>
                                                    </div>
                                                    <div class="col-xs-12 shelf"></div>
                                                </div>

                                                <hr class="my-3">

                                                <div class="row mt-3">
                                                    <div class="col-md-6 mb-3">
                                                        <!--Card-->
                                                        <div
                                                            class="card card-cascade cascading-admin-card border shadow-2">
                                                            <!--Card Data-->
                                                            <div class="admin-up text-end">
                                                                <i class="fas fa-thumbs-up bg-ma3loma-dark"></i>
                                                                <div class="data mb-3">
                                                                    <h4 class="fw-bold"><?php echo $nbMa3lomatLiked; ?>
                                                                    </h4>
                                                                    معلومة عجبتك
                                                                </div>
                                                            </div>
                                                            <!--/.Card Data-->
                                                        </div>
                                                        <!--/.Card-->
                                                    </div>
                                                </div>
                                                <?php
                                                if ($nbMa3lomatLiked > 0) {
                                                    echo "<div dir='ltr'><table dir='rtl' id='ma3lomatTable' class='table-hover table-sm'>
                                                <thead class='blue-gradient text-white'>
                                                <tr>
                                                <th scope='col'>الموضوع</th>
                                                <th scope='col'>النوع</th>
                                                <th scope='col'>Link</th>
                                                </tr>
                                                </thead>
                                                <tbody>";
                                                    $i = 0;
                                                    // output data of each row
                                                    while ($row2 = $resultMa3lomat->fetch_assoc()) {
                                                        $i++;
                                                        echo "<tr>";
                                                        echo "<td scope='row' class='cartoonIdColumn border-bottom'>" . $row2['Ma3lomaTitle'] . "</td>";
                                                        echo "<td class='border-bottom'>" . $row2['Category'] . "</td>";
                                                        echo "<td class='border-bottom'><a href='" . $row2['URL'] . "' class='text-primary'><i class='fas fa-link'></i></a></td>";
                                                        echo "</tr>";
                                                    }
                                                    echo "</tbody>
                                                </table></div>";
                                                } else {
                                                    echo "مافيش معلومة عجبتك؟ ادخل على
                                                <a href='https://madraset-elshamamsa.com/articles/html/General.php'>مكتبة المعلومات</a>
                                                و استمتع بالمعلومات الجديدة";
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion my-5" id="quote-textSection">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header accordion-quote" id="headingQ">
                                            <button data-mdb-collapse-init class="accordion-button collapsed"
                                                type="button" data-mdb-toggle="collapse" data-mdb-target="#collapseQ"
                                                aria-expanded="true" aria-controls="collapseQ">
                                                <i class="fas fa-quote-right me-2"></i>
                                                أقوال آباء
                                            </button>
                                        </h2>
                                        <div id="collapseQ" class="accordion-collapse collapse show"
                                            aria-labelledby="heading6" data-mdb-parent="#quote-textSection">
                                            <div class="accordion-body text-readable">
                                                <p class="lead">
                                                    <?php echo $librariesDescription["quotes"] ?>
                                                </p>
                                                <a href="https://madraset-elshamamsa.com/articles/html/AqwalAba2.php"
                                                    class="btn btn-secondary btn-rounded btn-block btn-lg lift-landkit">
                                                    إلى مكتبة أقوال الآباء</a>

                                                <hr class="my-3">

                                                <h2 class="my-3">دولاب البطولات</h2>
                                                <div>
                                                    <p>
                                                        هتاخد جوايز على حسب عدد الأقوال اللي عجبتك
                                                        (قول واحد / 10 أقوال / 25 / 50
                                                        / 100 قول)
                                                        <br>
                                                        <span class="fw-light">
                                                            لو الجايزة لونها أخضر يبقى معاك و تقدر تدوس عليها
                                                        </span>
                                                    </p>
                                                    <p class="text-success">
                                                        تعالوا نتحمّس و نستمتع و نعرف أقوال قديسي كنيستنا الجميلة 😀
                                                    </p>
                                                </div>

                                                <div class="row py-5 d-flex justify-content-center">
                                                    <div class="text-center d-flex justify-content-center">
                                                        <?php
                                                        // Include possible modals to display
                                                        include $_SERVER['DOCUMENT_ROOT'] . "/trophies/quotes.html";

                                                        if ($nbQuotesLiked >= 1)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#quote1" onclick="applause();">
                                                        <i class="fas fa-lg fa-bookmark text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="أول قول" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-lg fa-bookmark text-muted"></i></a>';

                                                        if ($nbQuotesLiked >= 10)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#quote2" onclick="applause();">
                                                        <i class="fas fa-2x fa-medal text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="10 أقوال" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-2x fa-medal text-muted"></i></a>';

                                                        if ($nbQuotesLiked >= 25)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#quote3" onclick="applause();">
                                                        <i class="fas fa-3x fa-star text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="25 قول" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-3x fa-star text-muted"></i></a>';

                                                        if ($nbQuotesLiked >= 50)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#quote4" onclick="applause();">
                                                        <i class="fas fa-4x fa-trophy text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="50 قول" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-4x fa-trophy text-muted"></i></a>';

                                                        if ($nbQuotesLiked >= 100)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#quote5" onclick="applause();">
                                                        <i class="fas fa-5x fa-graduation-cap text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="100 قول" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-5x fa-graduation-cap text-muted"></i></a>';
                                                        ?>
                                                    </div>
                                                    <div class="col-xs-12 shelf"></div>
                                                </div>

                                                <hr class="my-3">

                                                <div class="row mt-3">
                                                    <div class="col-md-6 mb-3">
                                                        <!--Card-->
                                                        <div
                                                            class="card card-cascade cascading-admin-card border shadow-2">
                                                            <!--Card Data-->
                                                            <div class="admin-up text-end">
                                                                <i class="fas fa-thumbs-up bg-tari5"></i>
                                                                <div class="data mb-3">
                                                                    <h4 class="fw-bold"><?php echo $nbQuotesLiked; ?>
                                                                    </h4>
                                                                    قول عجبك
                                                                </div>
                                                            </div>
                                                            <!--/.Card Data-->
                                                        </div>
                                                        <!--/.Card-->
                                                    </div>
                                                </div>
                                                <?php
                                                if ($nbQuotesLiked > 0) {
                                                    echo "<div dir='ltr'><table dir='rtl' id='quoteTable' class='table-hover table-sm'>
                                                <thead class='blue-gradient text-white'>
                                                <tr>
                                                <th scope='col'>الفول</th>
                                                <th scope='col'>القديس</th>
                                                <th scope='col'>Link</th>
                                                </tr>
                                                </thead>
                                                <tbody>";
                                                    $i = 0;
                                                    // output data of each row
                                                    while ($row2 = $resultQuotes->fetch_assoc()) {
                                                        $i++;
                                                        echo "<tr>";
                                                        echo "<td scope='row' class='quoteIdColumn border-bottom'>" . $row2['QuoteText'] . "</td>";
                                                        echo "<td class='border-bottom'>" . $row2['Author'] . "</td>";
                                                        echo "<td class='border-bottom'><a href='" . $row2['URL'] . "' class='text-primary'><i class='fas fa-link'></i></a></td>";
                                                        echo "</tr>";
                                                    }
                                                    echo "</tbody>
                                                </table></div>";
                                                } else {
                                                    echo "مافيش قول عجبك؟ ادخل على
                                                <a href='https://madraset-elshamamsa.com/articles/html/AqwalAba2.php'>مكتبة أقوال الآباء</a>
                                                و اعرف أكتر عن أقوال آباء كنيستنا";
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="tab-pane fade" id="ex-with-icons-tabs-5" role="tabpanel"
                                aria-labelledby="ex-with-icons-tab-5">
                                <div class="accordion my-5" id="so2al-textSection">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="heading13">
                                            <button data-mdb-collapse-init class="accordion-button collapsed"
                                                type="button" data-mdb-toggle="collapse" data-mdb-target="#collapse13"
                                                aria-expanded="true" aria-controls="collapse13">
                                                <i class="fas fa-question me-2"></i>
                                                سؤال اليوم
                                            </button>
                                        </h2>
                                        <div id="collapse13" class="accordion-collapse collapse show"
                                            aria-labelledby="heading13" data-mdb-parent="#so2al-textSection">
                                            <div class="accordion-body text-readable">
                                                <p class="lead">
                                                    ادخل كل يوم، و ابداً كل يوم بمعلومة سريعة
                                                </p>
                                                <a href="https://madraset-elshamamsa.com/page-of-the-day.php"
                                                    class="btn btn-secondary btn-rounded btn-block btn-lg lift-landkit">
                                                    إلى صفحة اليوم</a>

                                                <hr class="my-3">

                                                <h2 class="my-3">دولاب البطولات</h2>
                                                <div>
                                                    <p>
                                                        هتاخد جوايز على حسب عدد إجاباتك الصحيحة لسؤال اليوم
                                                        (سؤال واحد / 50 / 200 / 500 / 1000 سؤال)
                                                        <br>
                                                        <span class="fw-light">
                                                            لو الجايزة لونها أخضر يبقى معاك و تقدر تدوس عليها
                                                        </span>
                                                    </p>
                                                    <p>
                                                        تعالوا نتحمّس و نستمتع و نعرف معلومات أكتر عن الطقس و الألحان و
                                                        الكناب
                                                        المقدس 😀
                                                    </p>
                                                </div>

                                                <div class="row py-5 d-flex justify-content-center">
                                                    <div class="text-center d-flex justify-content-center">
                                                        <?php
                                                        // Include possible modals to display
                                                        include $_SERVER['DOCUMENT_ROOT'] . "/trophies/questions.html";

                                                        if ($countAnswersOfUSer >= 1)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#questions1" onclick="applause();">
                                                        <i class="fas fa-lg fa-check text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="أول سؤال" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-lg fa-check text-muted"></i></a>';

                                                        if ($countAnswersOfUSer >= 50)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#questions2" onclick="applause();">
                                                        <i class="fas fa-2x fa-thumbs-up text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="50 سؤال" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-2x fa-thumbs-up text-muted"></i></a>';

                                                        if ($countAnswersOfUSer >= 200)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#questions3" onclick="applause();">
                                                        <i class="fas fa-3x fa-wallet text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="200 سؤال" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-3x fa-wallet text-muted"></i></a>';

                                                        if ($countAnswersOfUSer >= 500)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#questions4" onclick="applause();">
                                                        <i class="fas fa-4x fa-suitcase text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="500 سؤال" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-4x fa-suitcase text-muted"></i></a>';

                                                        if ($countAnswersOfUSer >= 1000)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#questions5" onclick="applause();">
                                                        <i class="fas fa-5x fa-crown text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="1000 سؤال" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-5x fa-crown text-muted"></i></a>';
                                                        ?>
                                                    </div>
                                                    <div class="col-xs-12 shelf"></div>
                                                </div>

                                                <hr class="my-3">

                                                <div class="row mt-3">
                                                    <div class="col-md-6 mb-3">
                                                        <!--Card-->
                                                        <div
                                                            class="card card-cascade cascading-admin-card border shadow-2">
                                                            <!--Card Data-->
                                                            <div class="admin-up text-end">
                                                                <i class="fas fa-check bg-primary"></i>
                                                                <div class="data mb-3">
                                                                    <h4 class="fw-bold">
                                                                        <?php echo $countAnswersOfUSer; ?>
                                                                    </h4>
                                                                    إجابة صحيحة
                                                                </div>
                                                            </div>
                                                            <!--/.Card Data-->
                                                        </div>
                                                        <!--/.Card-->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="accordion-item">
                                        <h2 class="accordion-header accordion-tari5" id="headingSeneksar">
                                            <button data-mdb-collapse-init class="accordion-button collapsed"
                                                type="button" data-mdb-toggle="collapse"
                                                data-mdb-target="#collapseSeneksar" aria-expanded="false"
                                                aria-controls="collapseSeneksar">
                                                <i class="fas fa-trophy me-2"></i>
                                                السنكسار
                                            </button>
                                        </h2>
                                        <div id="collapseSeneksar" class="accordion-collapse collapse show"
                                            aria-labelledby="headingSeneksar" data-mdb-parent="#so2al-textSection">
                                            <div class="accordion-body text-readable">
                                                <p class="lead">
                                                    هنا هتلاقي كل سير القديسين اللي نوّروا تاريخ كنيستنا
                                                </p>
                                                <a href="https://madraset-elshamamsa.com/Seneksar.php"
                                                    class="btn btn-secondary btn-rounded btn-block btn-lg lift-landkit">
                                                    إلى السنكسار</a>

                                                <hr class="my-3">
                                                <h2 class="my-3">دولاب البطولات</h2>
                                                <div>
                                                    <p>
                                                        هتاخد جوايز على حسب عدد صفحات السنكسار اللي حبيتها
                                                        (صفحة واحدة / 10 / 25 / 50 / 100 صفحة)
                                                        <br>
                                                        <span class="fw-light">
                                                            لو الجايزة لونها أخضر يبقى معاك و تقدر تدوس عليها
                                                        </span>
                                                    </p>
                                                    <p>
                                                        تعالوا نتحمّس و نستمتع و نعرف معلومات أكتر عن سير القديسين 😀
                                                    </p>
                                                </div>

                                                <div class="row py-5 d-flex justify-content-center">
                                                    <div class="text-center d-flex justify-content-center">
                                                        <?php
                                                        // Include possible modals to display
                                                        $isFromMyAccount = true;
                                                        include $_SERVER['DOCUMENT_ROOT'] . "/trophies/seneksar.html";

                                                        if ($nbSeneksarLiked >= 1)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#seneksar1" onclick="applause();">
                                                        <i class="fas fa-lg fa-book-open text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="أول صفحة سنكسار" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-lg fa-book-open text-muted"></i></a>';

                                                        if ($nbSeneksarLiked >= 10)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#seneksar2" onclick="applause();">
                                                        <i class="fas fa-2x fa-medal text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="10 صفحات سنكسار" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-2x fa-medal text-muted"></i></a>';

                                                        if ($nbSeneksarLiked >= 25)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#seneksar3" onclick="applause();">
                                                        <i class="fas fa-3x fa-star amber-text animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="25 صفحة سنكسار" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-3x fa-star text-muted"></i></a>';

                                                        if ($nbSeneksarLiked >= 50)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#seneksar4" onclick="applause();">
                                                        <i class="fas fa-4x fa-trophy amber-text animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="50 صفحة سنكسار" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-4x fa-trophy text-muted"></i></a>';

                                                        if ($nbSeneksarLiked >= 100)
                                                            echo '
                                                    <a class="book mb-3" data-mdb-toggle="modal" data-mdb-modal-init data-mdb-target="#seneksar5" onclick="applause();">
                                                        <i class="fas fa-5x fa-graduation-cap text-success animated pulse fast infinite"></i>
                                                    </a>
                                                    ';
                                                        else
                                                            echo '<a title="100 صفحة سنكسار" class="book mb-3" data-mdb-toggle="tooltip">
                                                    <i class="fas fa-5x fa-graduation-cap text-muted"></i></a>';
                                                        ?>
                                                    </div>
                                                    <div class="col-xs-12 shelf"></div>
                                                </div>

                                                <hr class="my-3">
                                                <div class="row mt-3">
                                                    <div class="col-md-6 mb-3">
                                                        <!--Card-->
                                                        <div
                                                            class="card card-cascade cascading-admin-card border shadow-2">
                                                            <!--Card Data-->
                                                            <div class="admin-up text-end">
                                                                <i class="fas fa-star bg-tari5"></i>
                                                                <div class="data mb-3">
                                                                    <h4 class="fw-bold">
                                                                        <?php echo $nbSeneksarLiked; ?>
                                                                    </h4>
                                                                    صفحة عجبتك
                                                                </div>
                                                            </div>
                                                            <!--/.Card Data-->
                                                        </div>
                                                        <!--/.Card-->
                                                    </div>
                                                </div>

                                                <?php
                                                if ($nbSeneksarLiked > 0) {
                                                    echo "<div dir='ltr'><table dir='rtl' id='seneksarTable' class='table-hover table-sm w-100'>
                                                        <thead class='blue-gradient text-white'>
                                                        <tr>
                                                        <th scope='col'>التاريخ</th>
                                                        <th scope='col'>القديسين</th>
                                                        <th scope='col'>Link</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>";
                                                    while ($rowS = $resultSeneksar->fetch_assoc()) {
                                                        // Parse Qedisin JSON to extract saint titles
                                                        $qedisinData = json_decode($rowS['Qedisin'], true);
                                                        $saintTitles = [];
                                                        if ($qedisinData && isset($qedisinData['Saints']) && is_array($qedisinData['Saints'])) {
                                                            foreach ($qedisinData['Saints'] as $saint) {
                                                                if (isset($saint['Title'])) {
                                                                    $saintTitles[] = $saint['Title'];
                                                                }
                                                            }
                                                        }
                                                        $saintsList = !empty($saintTitles) ? implode('<br>', $saintTitles) : 'لا يوجد';

                                                        echo "<tr>";
                                                        echo "<td scope='row' class='border-bottom'>" . $rowS['DateEbty'] . "</td>";
                                                        echo "<td class='border-bottom'>" . $saintsList . "</td>";
                                                        echo "<td class='border-bottom'><a href='https://madraset-elshamamsa.com/Seneksar.php?q=" . $rowS['ID'] . "' class='text-primary'><i class='fas fa-link'></i></a></td>";
                                                        echo "</tr>";
                                                    }
                                                    echo "</tbody>
                                                        </table></div>";
                                                } else {
                                                    echo "مافيش صفحات في السنكسار عجبتك؟ ادخل على 
                                                        <a href='https://madraset-elshamamsa.com/Seneksar.php'>السنكسار</a>
                                                        و ابدأ اعرف سير قديسين أكتر";
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Tabs content -->
                    </section>

                </div>
                <!-- Tab content -->
                <!-- End horizontal nav tabs for libraries -->
                <div class="tab-pane fade" id="account-pills" role="tabpanel" aria-labelledby="account-tab">
                    <p class="lead text-center mb-5">
                        راجع بياناتك و لو حابب تغيّر حاجة غيّرها و دوس (تعديل البيانات)
                    </p>
                    <form id="saveForm" action="php/updateAccount.php" enctype="multipart/form-data" method="post"
                        class="needs-validation col-12 col-md-6" novalidate>
                        <?php require_once $_SERVER['DOCUMENT_ROOT'] . "/php/security_helpers/csrf.php";
                        echo csrf_field('update_account'); ?>
                        <?php require $_SERVER['DOCUMENT_ROOT'] . "/php/user-info-form.php"; ?>

                        <button type="submit" id="accountInfoNext"
                            class="btn btn-rounded btn-lg btn-dark bg-dark-blue w-100 my-3">تعديل البيانات</button>
                    </form>

                    <!-- Delete account section -->
                    <div class="col-12 col-md-6 mt-4">
                        <button type="button" class="btn btn-danger w-100" data-mdb-modal-init data-mdb-toggle="modal"
                            data-mdb-target="#deleteAccountModal">
                            عايز أحذف حسابي
                        </button>
                    </div>
                    <!-- Delete Account Modal -->
                    <div class="modal fade" id="deleteAccountModal" tabindex="-1"
                        aria-labelledby="deleteAccountModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <form id="deleteAccountForm" method="post" class="needs-validation" novalidate>
                                    <?php require_once $_SERVER['DOCUMENT_ROOT'] . "/php/security_helpers/csrf.php";
                                    echo csrf_field('delete_account'); ?>
                                    <input type="hidden" name="action" value="delete_account" />
                                    <div class="modal-header bg-danger text-white">
                                        <h5 class="modal-title" id="deleteAccountModalLabel">تأكيد حذف الحساب</h5>
                                        <button type="button" class="btn-close" data-mdb-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p class="fw-bold text-danger">ده هيحذف حسابك نهائياً بجميع البيانات
                                            المرتبطة به.</p>
                                        <div class="mb-3">
                                            <label for="password_delete" class="form-label">دخّل ال password
                                                للتأكيد</label>
                                            <input type="password" name="password" id="password_delete"
                                                class="form-control" required />
                                            <div class="invalid-feedback">دخّل ال password
                                                للتأكيد</div>
                                        </div>
                                        <div class="form-check text-start">
                                            <input class="form-check-input" type="checkbox" value="1"
                                                id="confirmIrreversible" required>
                                            <label class="form-check-label" for="confirmIrreversible">
                                                فاهم و عايز أحذف حسابي
                                            </label>
                                            <div class="invalid-feedback">من فضلك أكّد الحذف.</div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light"
                                            data-mdb-dismiss="modal">إلغاء</button>
                                        <button type="submit" id="confirmDeleteAccount" class="btn btn-danger">حذف
                                            الحساب نهائياً</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Grid row -->
            </div>
            <!--
                <div class="tab-pane fade" id="chat-pills" role="tabpanel" aria-labelledby="chat-tab">
                    Chat
                </div>
                -->
        </div>

        <?php include 'php/benefit-support.php'; ?>

        <!-- Start Contact Us Section -->
        <?php
        $stringForContactUs = "هل الصفحة دي ساعدتك إنك توصل بسرعة للحاجات اللي عايزها على الموقع؟ هل سهّلت عليك ترجع للصفحات اللي عجبتك؟ هل حمّستك تزور الموقع أكتر و تستفيد منه؟";
        include 'common/contact-us-form.php'; ?>
        <!-- End Contact Us Section-->
    </main>

    <div>
        <?php include("common/footer.php"); ?>
    </div>

    <!-- SCRIPTS -->
    <script type="module" src="https://madraset-elshamamsa.com/js/api/post-of-the-day.js"></script>
    <?php include 'common/script-includes.php'; ?>

    <!-- See https://developers.cloudflare.com/speed/optimization/content/rocket-loader/ignore-javascripts/ -->
    <script src="https://madraset-elshamamsa.com/js/validate-forms.js?v=<?php echo @filemtime($_SERVER['DOCUMENT_ROOT'] . '/js/validate-forms.js'); ?>"></script>

    <!-- MDBootstrap Datatables  -->
    <script src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>
    <script src="/js/search-engine.js?v=2"></script>

    <!--<script src="https://cdn.jsdelivr.net/npm/typed.js@2.0.12"></script>-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/typed.js/2.0.12/typed.min.js"></script>

    <script>
        var typed = new Typed('.typed-element', {
            strings: ['ألحان', 'طقس', 'قبطي', 'تاريخ كنيسة', 'كتاب مقدس', 'كارتون', 'وعظات', 'كتب', 'معلومات', 'تأملات', 'أقوال آباء'],
            typeSpeed: 80,
            startDelay: 500,
            backSpeed: 80,
            shuffle: false,
            backDelay: 1500,
            loop: true
        });

        $(document).ready(function () {
            $('#al7anTable').DataTable({
                "language": {
                    "info": "إظهار _START_ إلى _END_ من _TOTAL_ لحن",
                    "infoEmpty": "",
                    "infoFiltered": "(متفلترين من _MAX_ لحن)",
                    "lengthMenu": " _MENU_ لحن",
                    "zeroRecords": "مافيش لحن باللي انت بتدوّر عليه",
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
            $('#ta2amolatTable').DataTable({
                "language": {
                    "info": "إظهار _START_ إلى _END_ من _TOTAL_ تأمل",
                    "infoEmpty": "",
                    "infoFiltered": "(متفلترين من _MAX_ تأمل)",
                    "lengthMenu": " _MENU_ لحن",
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

            $('#taqsTable').DataTable({
                "language": {
                    "info": "إظهار _START_ إلى _END_ من _TOTAL_ معلومة",
                    "infoEmpty": "",
                    "infoFiltered": "(متفلترين من _MAX_ معلومة)",
                    "lengthMenu": " _MENU_ لحن",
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

            $('#copticTable').DataTable({
                "language": {
                    "info": "إظهار _START_ إلى _END_ من _TOTAL_ درس",
                    "infoEmpty": "",
                    "infoFiltered": "(متفلترين من _MAX_ درس)",
                    "lengthMenu": " _MENU_ لحن",
                    "zeroRecords": "مافيش درس باللي انت بتدوّر عليه",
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

            $('#tari5Table').DataTable({
                "language": {
                    "info": "إظهار _START_ إلى _END_ من _TOTAL_ معلومة",
                    "infoEmpty": "",
                    "infoFiltered": "(متفلترين من _MAX_ معلومة)",
                    "lengthMenu": " _MENU_ لحن",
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

            $('#quoteTable').DataTable({
                "language": {
                    "info": "إظهار _START_ إلى _END_ من _TOTAL_ قول",
                    "infoEmpty": "",
                    "infoFiltered": "(متفلترين من _MAX_ قول)",
                    "lengthMenu": " _MENU_ قول",
                    "zeroRecords": "مافيش قول باللي انت بتدوّر عليه",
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

            $('#BibleTable').DataTable({
                "language": {
                    "info": "إظهار _START_ إلى _END_ من _TOTAL_ ملخص",
                    "infoEmpty": "",
                    "infoFiltered": "(متفلترين من _MAX_ ملخص)",
                    "lengthMenu": " _MENU_ لحن",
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

            $('#verseTable').DataTable({
                "language": {
                    "info": "إظهار _START_ إلى _END_ من _TOTAL_ آية",
                    "infoEmpty": "",
                    "infoFiltered": "(متفلترين من _MAX_ آية)",
                    "lengthMenu": " _MENU_ لحن",
                    "zeroRecords": "مافيش آية باللي انت بتدوّر عليه",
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

            $('#cartoonTable').DataTable({
                "language": {
                    "info": "إظهار _START_ إلى _END_ من _TOTAL_ كارتون",
                    "infoEmpty": "",
                    "infoFiltered": "(متفلترين من _MAX_ كارتون)",
                    "lengthMenu": " _MENU_ لحن",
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

            $('#wa3zaTable').DataTable({
                "language": {
                    "info": "إظهار _START_ إلى _END_ من _TOTAL_ وعظة",
                    "infoEmpty": "",
                    "infoFiltered": "(متفلترين من _MAX_ وعظة)",
                    "lengthMenu": " _MENU_ لحن",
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

            $('#kotobTable').DataTable({
                "language": {
                    "info": "إظهار _START_ إلى _END_ من _TOTAL_ كتاب",
                    "infoEmpty": "",
                    "infoFiltered": "(متفلترين من _MAX_ كتاب)",
                    "lengthMenu": " _MENU_ لحن",
                    "zeroRecords": "مافيش كتاب باللي انت بتدوّر عليه",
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

            $('#ma3lomatTable').DataTable({
                "language": {
                    "info": "إظهار _START_ إلى _END_ من _TOTAL_ معلومة",
                    "infoEmpty": "",
                    "infoFiltered": "(متفلترين من _MAX_ معلومة)",
                    "lengthMenu": " _MENU_ لحن",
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

            // Keep local saved-library searches consistent without changing table order.
            $('#al7anTable, #ta2amolatTable, #taqsTable, #copticTable, #tari5Table, #quoteTable, #BibleTable, #verseTable, #cartoonTable, #wa3zaTable, #kotobTable, #ma3lomatTable').each(function () {
                LocalSearch.bindTable($(this).DataTable());
            });

        });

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


        // Example starter JavaScript for disabling form submissions if there are invalid fields
        $(function () {
            'use strict';
            window.addEventListener('load', function () {
                // Fetch all the forms we want to apply custom Bootstrap validation styles to
                var forms = document.getElementsByClassName('needs-validation');
                // Loop over them and prevent submission
                var validation = Array.prototype.filter.call(forms, function (form) {
                    form.addEventListener('submit', function (event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);
        })

        $(document).ready(function (e) {
            $("#saveForm").on('submit', (function (e) {
                e.preventDefault();

                var errorStr;
                var isCorrect;

                let accountFormToast = document.getElementById('account-form-toast');
                let accountFormToastMessage = document.getElementById('account-form-toast-message');

                // 1 - Validate name is correct
                var name = document.getElementById('name').value;
                errorStr = validateFullName(name);
                if (errorStr != "") {
                    //toastr.error(errorStr);
                    accountFormToast.classList.add('d-none');
                    accountFormToast.classList.remove('alert-info');
                    accountFormToast.classList.remove('alert-success');
                    accountFormToast.classList.add('alert-danger');
                    accountFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-exclamation-triangle me-3"></i>' + errorStr + '<span>';
                    accountFormToast.classList.remove('d-none');

                    return false;
                }
                // 2 - Validate mail is correct
                var mail = document.getElementById('email').value;
                isCorrect = validateEmail(mail);
                if (isCorrect != true) {
                    //toastr.error("من فضلك اتأكد من ال email");
                    accountFormToast.classList.add('d-none');
                    accountFormToast.classList.remove('alert-info');
                    accountFormToast.classList.remove('alert-success');
                    accountFormToast.classList.add('alert-danger');
                    accountFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-exclamation-triangle me-3"></i>' + 'من فضلك اتأكد من ال email' + '<span>';
                    accountFormToast.classList.remove('d-none');

                    return false;
                }
                // 3 - Validate password is set
                var password = document.getElementById('password').value;
                isCorrect = validateString(password);
                if (isCorrect != true) {
                    //toastr.error("ال password لازم تكون على الأقل حرفين");
                    accountFormToast.classList.add('d-none');
                    accountFormToast.classList.remove('alert-info');
                    accountFormToast.classList.remove('alert-success');
                    accountFormToast.classList.add('alert-danger');
                    accountFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-exclamation-triangle me-3"></i>' + 'ال password لازم تكون على الأقل حرفين' + '<span>';
                    accountFormToast.classList.remove('d-none');

                    return false;
                }

                // 4 - Validate date
                var todayDate = new Date();
                var date = new Date(document.getElementById('birthday').value);
                if (date > todayDate) {
                    //toastr.error("من فضلك اتأكد من تاريخ الميلاد");
                    accountFormToast.classList.add('d-none');
                    accountFormToast.classList.remove('alert-info');
                    accountFormToast.classList.remove('alert-success');
                    accountFormToast.classList.add('alert-danger');
                    accountFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-exclamation-triangle me-3"></i>' + 'من فضلك اتأكد من تاريخ الميلاد' + '<span>';
                    accountFormToast.classList.remove('d-none');
                    return false;
                }

                // Under 13: the parent ticks the box
                // Guard: a stale cached validate-forms.js may lack this; the server (age_check.php) still enforces consent
                if (typeof parentConsentMissing === 'function' && parentConsentMissing()) {
                    syncParentConsent();
                    accountFormToast.classList.add('d-none');
                    accountFormToast.classList.remove('alert-info');
                    accountFormToast.classList.remove('alert-success');
                    accountFormToast.classList.add('alert-danger');
                    accountFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-exclamation-triangle me-3"></i>' + PARENT_CONSENT_MESSAGE + '<span>';
                    accountFormToast.classList.remove('d-none');
                    return false;
                }

                // 5 - Validate image
                /*var files = $('#picture').prop('files');
                if (files.length > 0) {
                    var file_data = files[0];
                    if (!file_data.type.includes("image")) {
                        //toastr.error("من فضلك اتأكد إنك مدخل صورة مظبوطة");
                        accountFormToast.classList.add('d-none');
                        accountFormToast.classList.remove('alert-info');
                        accountFormToast.classList.remove('alert-success');
                        accountFormToast.classList.add('alert-danger');
                        accountFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-exclamation-triangle me-3"></i>' + 'من فضلك اتأكد إنك مدخل صورة مظبوطة' + '<span>';
                        accountFormToast.classList.remove('d-none');
                        return false;
                    }
                }*/

                //toastr.info("لحظات نتأكد من البيانات");
                accountFormToast.classList.add('d-none');
                accountFormToast.classList.remove('alert-danger');
                accountFormToast.classList.remove('alert-success');
                accountFormToast.classList.add('alert-info');
                accountFormToastMessage.innerHTML = '<div class="spinner-border me-2" role="status"><span class="visually-hidden">Loading...</span></div><span class="fw-bold text-large">لحظات نتأكد من البيانات</span>';
                accountFormToast.classList.remove('d-none');

                var name = document.getElementById('name').value;
                var fname = name.substr(0, name.indexOf(' ')); // Before 1st space
                var lname = name.substr(name.indexOf(' ') + 1);

                var formData = new FormData(this);
                formData.append('fname', fname);
                formData.append('lname', lname);

                $.ajax({
                    url: "php/updateAccount.php",
                    type: "POST",
                    data: formData,
                    contentType: false,
                    cache: false,
                    processData: false,
                    success: function (data, textStatus, jqXHR) {
                        if (data.code) {
                            //toastr.success("تم تحديث البيانات بنجاح");

                            accountFormToast.classList.add('d-none');
                            accountFormToast.classList.remove('alert-danger');
                            accountFormToast.classList.remove('alert-info');
                            accountFormToast.classList.add('alert-success');
                            accountFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-check me-3"></i>' + "تم تحديث البيانات بنجاح" + '<span>';
                            accountFormToast.classList.remove('d-none');
                        } else {
                            if (data.parent_consent_required && typeof setParentConsentVisible === 'function') setParentConsentVisible(true);
                            //toastr.error(data.message);
                            accountFormToast.classList.add('d-none');
                            accountFormToast.classList.remove('alert-info');
                            accountFormToast.classList.remove('alert-success');
                            accountFormToast.classList.add('alert-danger');
                            accountFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-exclamation-triangle me-3"></i>' + data.message + '<span>';
                            accountFormToast.classList.remove('d-none');
                        }
                    },
                    error: function (jqXHR) {
                        accountFormToast.classList.add('d-none');
                        accountFormToast.classList.remove('alert-info');
                        accountFormToast.classList.remove('alert-success');
                        accountFormToast.classList.add('alert-danger');
                        accountFormToastMessage.textContent = jqXHR.responseJSON?.message
                            || 'حدث خطأ أثناء تعديل البيانات. حاول مرة تانية.';
                        accountFormToast.classList.remove('d-none');
                    }
                });

            }));
        });

        function applause() {
            var audio = new Audio("https://assets.madraset-elshamamsa.com/audio/General/applause-01.mp3");
            audio.play();
        }

        // When the page loads, if URL contains q=myInformation,
        // activate the account tab (id="account-tab") and scroll to it smoothly.
        document.addEventListener('DOMContentLoaded', function () {
            try {
                var params = new URLSearchParams(window.location.search);
                if (params.get('q') === 'myInformation') {
                    var accountTab = document.getElementById('account-tab');
                    if (accountTab) {
                        // Click to activate the pill (works with MDB/Bootstrap initialization)
                        accountTab.click();

                        // Scroll the nav into view smoothly. Prefer the nav container if present.
                        var nav = document.getElementById('ex1');
                        var toScroll = nav || accountTab;
                        // Slight delay to allow the tab to become active / DOM to settle
                        setTimeout(function () {
                            if (toScroll && toScroll.scrollIntoView) {
                                try {
                                    toScroll.scrollIntoView({ behavior: 'smooth', block: 'center' });
                                } catch (e) {
                                    // fallback for older browsers
                                    toScroll.scrollIntoView();
                                }
                            }
                        }, 500);
                    }
                }
            } catch (e) {
                if (window.console && console.error) console.error('Account tab activation error', e);
            }
        });

        $(document).ready(function (e) {
            // Delete account form submission via AJAX, show toasts and redirect on success
            $('#deleteAccountForm').on('submit', function (e) {
                e.preventDefault();
                var form = this;
                if (form.checkValidity() === false) {
                    form.classList.add('was-validated');
                    return;
                }

                var accountFormToast = document.getElementById('account-form-toast');
                var accountFormToastMessage = document.getElementById('account-form-toast-message');

                if (accountFormToast) {
                    accountFormToast.classList.remove('d-none');
                    accountFormToast.classList.remove('alert-danger');
                    accountFormToast.classList.remove('alert-success');
                    accountFormToast.classList.add('alert-info');
                    accountFormToastMessage.innerHTML = '<div class="spinner-border me-2" role="status"><span class="visually-hidden">Loading...</span></div><span class="fw-bold text-large">جاري حذف الحساب...</span>';
                }

                var data = $(form).serialize();

                $.ajax({
                    url: "/api/auth/account.php",
                    method: 'POST',
                    data: data,
                    success: function (resp) {
                        var dataResp = resp;
                        try { if (typeof resp === 'string') dataResp = JSON.parse(resp); } catch (e) { }

                        if (dataResp && dataResp.code) {
                            if (accountFormToast) {
                                accountFormToast.classList.remove('alert-info');
                                accountFormToast.classList.remove('alert-danger');
                                accountFormToast.classList.add('alert-success');
                                accountFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-check me-3"></i>' + dataResp.message + '</span>';
                            } else { alert(dataResp.message); }
                            try { $('#deleteAccountModal').modal('hide'); } catch (e) { }
                            setTimeout(function () { window.location.href = 'https://madraset-elshamamsa.com/landing-page.html'; }, 1400);
                        } else {
                            var msg = (dataResp && dataResp.message) ? dataResp.message : 'حدث خطأ أثناء الحذف';
                            if (accountFormToast) {
                                accountFormToast.classList.remove('alert-info');
                                accountFormToast.classList.remove('alert-success');
                                accountFormToast.classList.add('alert-danger');
                                accountFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-exclamation-triangle me-3"></i>' + msg + '</span>';
                            } else { alert(msg); }
                        }
                    },
                    error: function (xhr) {
                        var msg = 'حدث خطأ أثناء الحذف';
                        try { if (xhr && xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message; } catch (e) { }
                        if (accountFormToast) {
                            accountFormToast.classList.remove('alert-info');
                            accountFormToast.classList.remove('alert-success');
                            accountFormToast.classList.add('alert-danger');
                            accountFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-exclamation-triangle me-3"></i>' + msg + '</span>';
                        } else { alert(msg); }
                    }
                });

            });
        });

    </script>

</body>

</html>
