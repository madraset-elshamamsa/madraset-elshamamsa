<?php include("php/generate-verse-start.php"); ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- Start Generic parts -->
    <?php include 'common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = $row["Shahed"] . " | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";

    // For breadcrumb
    $libraryContainer = "Verses"; // Nesting level 1
    $pageShortTitle = $row["Shahed"]; // Nesting level 2
    ?>

    <title><?php echo $pageTitle; ?></title>
    <?php echo '<meta property="og:title" content="' . $pageTitle . '" />'; ?>

    <?php $pageDescription = strip_tags(trim(preg_replace('/\s\s+/', ' ', $row['Ta2amol'])));
    echo '<meta name="description" content="' . $pageDescription . '">';
    echo '<meta name="og:description" content="' . $pageDescription . '">';

    echo '<meta name="keywords" content="' . $row['Aya'] . ' . ' . $row["Shahed"] . '">';

    echo '<meta property="og:url" content="https://madraset-elshamamsa.com/generateVerse.php?id=' . $verseId . '" />';

    echo '<meta property="og:image" content="https://assets.madraset-elshamamsa.com/images/Verses/' . $row["Sora"] . '" />';
    ?>


    <style>
        #verseOfTheDay img {
            max-height: 400px;
        }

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
    </style>
    <link href="https://assets.madraset-elshamamsa.com/static-js-css/animations-extended.min.css" rel="stylesheet">

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/article-v2-head.php'; ?>
</head>

<body class="home-v2 lib-v2 art-v2 lv-all">

    <header>
        <?php include("common/top-navbar.php"); ?>
    </header>

    <main class="lib-verses">
        <!-- Start breadcrumb -->
        <?php include("common/breadcrumb.php"); ?>
        <!-- End breadcrumb -->
        <?php include("common/announcement.php"); ?>

        <!-- Start Verse of the day section -->
        <?php
        // This section is only needed if the post of the day is not a verse
        echo '<section class="container card av-saying">
            <div class="p-2" id="verseOfTheDay">
            ';
        include("verseOfTheDay/verse-entry-full-verse.php");
        echo '
            </div>
            </section>';
        echo '<section class="container card av-related">
            <div class="p-2">
            ';
        include("verseOfTheDay/verse-entry-full-sefr.php");
        echo '
            </div>
            </section>';
        echo '<section class="container card av-related">
            <div class="p-2">
            ';
        include("verseOfTheDay/verse-entry-full-nav.php");
        echo '
            </div>
            </section>';
        ?>

        <!-- Start Contact Us Section -->
        <div class="h2-contact">
            <img class="h2-contact-kid" src="https://assets.madraset-elshamamsa.com/images/home/v2/cast-mariam.webp?v=1" alt="" loading="lazy">
        <?php
        $stringForContactUs = "إيه رأيك في التأمل و الصلاة؟ هل ساعدك تفهم الآية و تحفظها و تصلّيها و تعيش بيها؟ ...";
        include 'common/contact-us-form.php'; ?>
        </div>
        <!-- End Contact Us Section-->

    </main>

    <!-- Modals -->
    <?php
    // Include possible modals to display
    include $_SERVER['DOCUMENT_ROOT'] . "/trophies/verses.html";
    ?>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/library-v2-footer.php'; ?>

    <!-- SCRIPTS -->
    <?php include 'common/script-includes.php'; ?>
    <script src="https://madraset-elshamamsa.com/js/validate-forms.js?v=<?php echo @filemtime($_SERVER['DOCUMENT_ROOT'] . '/js/validate-forms.js'); ?>"></script>
    <?php include("verseOfTheDay/verse-scripts.php"); ?>

</body>

</html>