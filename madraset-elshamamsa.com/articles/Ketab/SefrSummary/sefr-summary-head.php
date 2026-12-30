<head>
    <!-- Start Generic parts -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = $sefrData["Title"] . " | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";
    $pageDescription = 'ملخص ل' . $sefrData["Title"] . ' بالصور، مع أهم الآيات و بعض التأملات و المعلومات عن السفر و الكاتب';
    // For breadcrumb
    $libraryContainer = "BibleSummary"; // Nesting level 1
    $pageShortTitle = $sefrData["Title"]; // Nesting level 2
    ?>

    <!-- Title -->
    <title> <?php echo $pageTitle; ?> </title>
    <meta property="og:title" content="<?php echo $pageTitle; ?>" />

    <!-- Keywords -->
    <meta name="keywords" content=" <?php echo $sefrData["Tags"]; ?> ">

    <!-- Description -->
    <meta name="description" content=" <?php echo $pageDescription; ?> ">
    <meta property="og:description" content="<?php echo $pageDescription; ?> ">

    <!-- URL -->
    <meta property="og:url" content=" <?php echo $sefrData["URL"]; ?>" />

    <?php
    if ($sefrData["thumbnailURL"] == "") {
        $cardObject = json_decode($sefrData["sefrCard"]);
        $imageURL = $cardObject->{'Picture'};
    } else {
        $imageURL = $sefrData["thumbnailURL"];
    }

    echo '<meta property="og:image" content="' . $imageURL . '" />';
    ?>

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
                -webkit-transform: scale3d(1.2, 1.2, 1.2);
                transform: scale3d(1.2, 1.2, 1.2)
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
                -webkit-transform: scale3d(1.2, 1.2, 1.2);
                transform: scale3d(1.2, 1.2, 1.2)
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

        #picturesSection a, #aboutSection a, #accordionReferences a {
            text-decoration: underline;
        }

    </style>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/article-v2-head.php'; ?>
</head>