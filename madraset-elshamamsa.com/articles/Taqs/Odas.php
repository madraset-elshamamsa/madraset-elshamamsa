<?php include("php/odas-start.php"); ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- Start Generic parts -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = "طقس القداس | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";

    // For breadcrumb
    $libraryContainer = "Taqs"; // Nesting level 1
    $pageShortTitle = "طقس القداس"; // Nesting level 2
    ?>

    <title><?php echo $pageTitle; ?></title>
    <meta property="og:title" content="<?php echo $pageTitle; ?>" />

    <meta name="keywords" content="تأملات على طقس القداس، طقس القداس للأطفال، طقس القداس في الكنيسة القبطية، طقس القداس في الكنيسة الارثوذكسية">

    <?php $pageDescription = "القداس هو رحلة للسماء 🚀 بتاخدنا ليها كنيستنا من خلال صلوات تنتهي بأقدس سر: التناول 💛";
    echo '<meta name="description" content="' . $pageDescription . '">'; ?>
    <meta property="og:description" content="<?php echo $pageDescription; ?> ">

    <!-- URL -->
    <meta property="og:url" content="https://madraset-elshamamsa.com/articles/Taqs/Odas.php" />

    <!-- Image -->
    <meta property="og:image" content="https://assets.madraset-elshamamsa.com/images/TanawolLG.jpg" />

    <style>
        /* Pulse animation */
        .animation {
            -webkit-animation-duration: 10s;
            animation-duration: 10s;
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
            animation-duration: 10s;
        }


        /** Timeline **/

        /* the vertical black line */
        .main-timeline {
            position: relative
        }

        .main-timeline:before {
            content: "";
            width: 5px;
            height: 100%;
            border-radius: 20px;
            margin: 0 auto;
            background: #242922;
            position: absolute;
            top: 0;
            left: 0;
            right: 0
        }

        /******/

        /* the Circle on the timeline */
        .main-timeline .timeline {
            display: inline-block;
            margin-bottom: 50px;
            position: relative
        }

        .main-timeline .timeline:before {
            content: "";
            width: 20px;
            height: 20px;
            border-radius: 50%;
            border: 4px solid #fff;
            background: #6D4C41;
            position: absolute;
            top: 50%;
            left: 50%;
            z-index: 1;
            transform: translate(-50%, -50%)
        }

        /******/

        /* the icon */
        .main-timeline .timeline-icon {
            display: inline-block;
            width: 130px;
            height: 130px;
            border-radius: 50%;
            border: 3px solid #6D4C41;
            padding: 13px;
            text-align: center;
            position: absolute;
            top: 50%;
            right: 29%;
            /*left: 30%;*/
            transform: translateY(-50%)
        }

        .main-timeline .timeline-icon i {
            display: block;
            border-radius: 50%;
            background: #6D4C41;
            font-size: 64px;
            color: #fff;
            line-height: 100px;
            z-index: 1;
            position: relative
        }

        /* the lines between the icon and the timeline */
        .main-timeline .timeline-icon:after,
        .main-timeline .timeline-icon:before {
            content: "";
            width: 90px;
            height: 4px;
            background: #6D4C41;
            position: absolute;
            top: 50%;
            /*right*/
            left: -90px;
            transform: translateY(-50%)
        }

        /* The radius and curvature */
        .main-timeline .timeline-icon:after {
            width: 70px;
            height: 50px;
            background: #fff;
            top: 89px;
            /*right*/
            left: -30px
        }

        /* Even elements */
        .main-timeline .timeline:nth-child(even) .timeline-icon {
            /*left*/
            right: auto;
            /*right*/
            left: 29%
        }

        .main-timeline .timeline:nth-child(even) .timeline-icon:before {
            /*right*/
            left: auto;
            /*left*/
            right: -90px
        }

        .main-timeline .timeline:nth-child(even) .timeline-icon:after {
            /*right*/
            left: auto;
            /*left*/
            right: -30px
        }

        .main-timeline .timeline:nth-child(even) .timeline-icon i,
        .main-timeline .timeline:nth-child(even) .timeline-icon:before {
            background: #01579B;
        }

        .main-timeline .timeline:nth-child(even) .timeline-icon {
            border-color: #01579B;
        }

        /******/

        /* the content */
        .main-timeline .timeline-content {
            width: 50%;
            padding: 0 50px;
            margin: 52px 0 0;
            float:
                /*right*/
                left;
            position: relative
        }

        /* Horizontal line */
        .main-timeline .timeline-content:before {
            content: "";
            width: 70%;
            height: 100%;
            border: 3px solid #6D4C41;
            border-top: none;
            border-left
            /*right*/
            : none;
            position: absolute;
            bottom: -30%;
            /*left*/
            right: 35px;
        }

        .main-timeline .timeline-content:after {
            content: "";
            width: 37px;
            height: 3px;
            background: #6D4C41;
            position: absolute;
            top: 30%;
            /*left*/
            right: 0;
        }

        .main-timeline .timeline:nth-child(even) .timeline-content {
            float:
                /*left*/
                right
        }

        .main-timeline .timeline:nth-child(even) .timeline-content:before {
            /*left*/
            right: auto;
            /*right*/
            left: 35px;
            transform: rotateY(180deg)
        }

        .main-timeline .timeline:nth-child(even) .timeline-content:after {
            /*left*/
            right: auto;
            /*right*/
            left: 0
        }

        .main-timeline .timeline:nth-child(even) .timeline-content:after,
        .main-timeline .timeline:nth-child(even):before {
            background: #01579B
        }

        .main-timeline .timeline:nth-child(even) .title {
            color: #01579B
        }

        .main-timeline .timeline:nth-child(even) .timeline-content:before {
            /*border-left-color*/
            border-right-color: #01579B;
            border-bottom-color: #01579B
        }

        .main-timeline .title {
            color: #6D4C41;
            position: relative;
            z-index: 100;
        }

        .main-timeline .description {
            margin: 0;
            position: relative;
            z-index: 100;
        }

        .main-timeline a {
            position: relative;
            z-index: 100;
            color: #6D4C41;
            border-color: #6D4C41;
        }

        .main-timeline .timeline:nth-child(even) a {
            color: #01579B;
            border-color: #01579B
        }

        @media only screen and (max-width:1200px) {

            .main-timeline .timeline-content {
                margin-top: 75px
            }
        }

        @media only screen and (max-width:990px) {
            .main-timeline .timeline {
                margin: 0 0 10px
            }

            .main-timeline .timeline-icon:before {
                width: 50px;
                /*right*/
                left: -50px
            }

            .main-timeline .timeline:nth-child(even) .timeline-icon:before {
                /*right*/
                left: auto;
                /*left*/
                right: -50px
            }

            .main-timeline .timeline-icon {
                /*left*/
                right: 25%
            }

            .main-timeline .timeline:nth-child(even) .timeline-icon {
                /*right*/
                left: 25%
            }

            .main-timeline .timeline-content {
                margin-top: 115px
            }

            .main-timeline .timeline-content:before {
                bottom: -20%;
            }

            .main-timeline .timeline-content:after {
                top: 20%;
            }

        }

        @media only screen and (max-width:767px) {
            .main-timeline {
                padding-top: 50px
            }

            .main-timeline:before {
                /*left*/
                right: 80px;
                /*right*/
                left: 0;
                margin: 0
            }

            .main-timeline .timeline {
                margin-bottom: 70px
            }

            .main-timeline .timeline:before {
                top: 0;
                /*left*/
                right:
                    /*83*/
                    63px;
                /*right*/
                left: 0;
                margin: 0
            }

            .main-timeline .timeline-icon {
                width: 60px;
                height: 60px;
                line-height: 40px;
                padding: 5px;
                top: 0;
                /*left*/
                right: 0
            }

            .main-timeline .timeline:nth-child(even) .timeline-icon {
                /*left*/
                right: 0;
                /*right*/
                left: auto
            }

            .main-timeline .timeline-icon:before,
            .main-timeline .timeline:nth-child(even) .timeline-icon:before {
                width: 25px;
                /*left*/
                right: auto;
                /*right*/
                left: -25px
            }

            .main-timeline .timeline-icon:after,
            .main-timeline .timeline:nth-child(even) .timeline-icon:after {
                width: 25px;
                height: 30px;
                top: 44px;
                /*left*/
                right: auto;
                /*right*/
                left: -5px
            }

            .main-timeline .timeline-icon i {
                font-size: 30px;
                line-height: 45px
            }

            .main-timeline .timeline-content,
            .main-timeline .timeline:nth-child(even) .timeline-content {
                width: 100%;
                margin-top: -15px;
                padding-right
                /*left*/
                : 130px;
                padding-left
                /*right*/
                : 5px
            }

            .main-timeline .timeline:nth-child(even) .timeline-content {
                float: left
                    /*right*/
            }

            .main-timeline .timeline-content:before,
            .main-timeline .timeline:nth-child(even) .timeline-content:before {
                width: 50%;
                /*left*/
                right: 120px
            }

            .main-timeline .timeline:nth-child(even) .timeline-content:before {
                /*right*/
                left: auto;
                transform: rotateY(0)
            }

            .main-timeline .timeline-content:after,
            .main-timeline .timeline:nth-child(even) .timeline-content:after {
                /*left*/
                right: 85px
            }

            .main-timeline .timeline-content:before {
                bottom: -13px;
            }

            .main-timeline .timeline-content:after {
                top: 13px;
            }
        }

        @media only screen and (max-width:479px) {

            .main-timeline .timeline-content,
            .main-timeline .timeline:nth-child(2n) .timeline-content {
                padding-right
                /*left*/
                : 110px
            }

            .main-timeline .timeline-content:before,
            .main-timeline .timeline:nth-child(2n) .timeline-content:before {
                /*left*/
                right: 99px
            }

            .main-timeline .timeline-content:after,
            .main-timeline .timeline:nth-child(2n) .timeline-content:after {
                /*left*/
                right: 65px
            }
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
            </div>
            <div class="alert alert-warning container text-large text-center rounded" role="alert">
                <i class="fab fa-soundcloud fa-lg me-2"></i>
                نقدر نسمع سلسلة طقس القداس على
                <a href="https://soundcloud.com/shamamsa-mef/sets/taqs-odas" class="alert-link">
                    قناة المدرسة على SoundCloud
                </a>
            </div>        </section>
        <!-- End title and description -->

        <!-- Start main section -->
        <div class="container bg-white my-1 py-5">
            <div class="row">
                <div class="col-md-12">
                    <div class="main-timeline">
                        <?php
                        while ($rowEntry = $resultArticles->fetch_assoc()) {
                            /* Deciding the icon */
                            $icon = "lightbulb";
                            if ($rowEntry["Title"] == "لبس التونية و المزامير") $icon = "user-tie";
                            else if ($rowEntry["Title"] == "تقديم الحمل") $icon = "key";
                            else if ($rowEntry["Title"] == "قداس الموعوظين") $icon = "bible";
                            else if ($rowEntry["Title"] == "صلاة الصلح") $icon = "handshake";
                            else if ($rowEntry["Title"] == "الأنافورا") $icon = "plane-departure";
                            else if ($rowEntry["Title"] == "قدوس") $icon = "pray";
                            else if ($rowEntry["Title"] == "تجسد و تأنس") $icon = "child";
                            else if ($rowEntry["Title"] == "التقديس") $icon = "dove";
                            else if ($rowEntry["Title"] == "الأواشي و الطلبات") $icon = "praying-hands";
                            else if ($rowEntry["Title"] == "المجمع و الترحيم") $icon = "users";
                            else if ($rowEntry["Title"] == "الاعتراف") $icon = "cross";

                            echo
                            '<div class="timeline w-100">';
                            echo
                            '<div class="timeline-icon"><i class="fas fa-' . $icon . ' animation pulse"></i></div>';
                            echo
                            '<div class="timeline-content">';
                            echo
                            '<h3 class="title ms-2">' . $rowEntry["Title"] . '</h3>';
                            echo
                            '<p class="description text-large text-black-50">' . $rowEntry["Summary"] . '</p>';
                            echo
                            '<a class="btn btn-outline-warning btn-rounded btn-md mt-2 btn-block lift-landkit" href="' . $rowEntry["URL"] . '">التفاصيل</a>';
                            echo
                            '</div>';
                            echo
                            '</div>';
                        }
                        ?>

                    </div>
                </div>
            </div>
        </div>
        <!-- End main section -->

        <!-- Start Promo Section -->
        <div class="alert alert-info bg-taqs-light container text-center text-large rounded" role="alert">
            <p>
                <i class="fas fa-lightbulb amber-text fa-lg me-2"></i>
                بتدوّر على معلومات و تأملات تانية؟ ادخل على صفحة
                <a href="https://madraset-elshamamsa.com/articles/html/Taqs.php">
                    الطقس
                </a>
            </p>
        </div>
        <!-- End Promo Section -->


        <!-- Start Contact Us Section -->
        <?php
        $stringForContactUs = "إيه رأيك في الصفحة دي و محتوى و طريقة عرض المعلومات؟ هل ساعدك تفهم و تركّز و تعيش القداس؟ هل بقيت بتحب تروح القداس أكتر؟ ...";
        include $_SERVER['DOCUMENT_ROOT'] . '/common/contact-us-form.php'; ?>
        </div>
        <!-- End Contact Us Section-->

    </main>

    <div>
        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/footer.php"); ?>
    </div>

    <!-- SCRIPTS -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/script-includes.php'; ?>
    <script src="https://madraset-elshamamsa.com/js/validate-forms.js?v=<?php echo @filemtime($_SERVER['DOCUMENT_ROOT'] . '/js/validate-forms.js'); ?>"></script>

</body>