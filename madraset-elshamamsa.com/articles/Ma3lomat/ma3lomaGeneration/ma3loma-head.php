<head>
    <!-- Start Generic parts -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = $articleData["Ma3lomaTitle"] . " | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";
    $pageDescription = $articleData["Summary"];
    // For breadcrumb
    $libraryContainer = "General"; // Nesting level 1
    $pageShortTitle = $articleData["Ma3lomaTitle"]; // Nesting level 2
    ?>

    <!-- Title -->
    <title> <?php echo $pageTitle; ?> </title>
    <meta property="og:title" content="<?php echo $pageTitle; ?>" />

    <!-- Keywords -->
    <meta name="keywords" content=" <?php echo $articleData["Tags"]; ?> ">

    <!-- Description -->
    <meta name="description" content=" <?php echo $pageDescription; ?> ">
    <meta property="og:description" content="<?php echo $pageDescription; ?> ">

    <!-- URL -->
    <meta property="og:url" content=" <?php echo $articleData["URL"]; ?>" />

    <meta property="og:image" content=" <?php echo $articleData["imageURL"]; ?>" />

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

        /* Specific colors */
        .text-general-complementary {
            color: #5f55e3;
        }

        .bq-general {
            border-left: 3px solid #5f55e3 !important
        }

        .bq-general .bq-title {
            color: #5f55e3 !important
        }

        .accordion-button:not(.collapsed) {
            background-color: #ffc107;
            color: black;
        }
    </style>

    <?php foreach ($ma3lomaStylesheets ?? [] as $stylesheet): ?>
        <link rel="stylesheet" href="<?php echo htmlspecialchars($stylesheet, ENT_QUOTES, 'UTF-8'); ?>">
    <?php endforeach; ?>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/article-v2-head.php'; ?>
</head>