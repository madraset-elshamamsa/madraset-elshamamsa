<head>
    <!-- Start Generic parts -->
    <?php include($_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'); ?>
    <!-- End Generic parts -->

    <?php $saintName = $articleData['Author']; ?>
    <!-- Specific parts -->
    <?php
    $pageTitle = "أقوال " . $saintName . " | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";
    $pageDescription = strip_tags(trim(preg_replace('/\s\s+/', ' ', $articleData['QuoteText'])));

    // For breadcrumb
    $libraryContainer = "Quotes"; // Nesting level 1
    $pageShortTitle = "أقوال " . $saintName; // Nesting level 2
    ?>

    <title><?php echo $pageTitle; ?></title>
    <meta property="og:title" content="<?php echo $pageTitle; ?>" />

    <?php
    echo '<meta name="description" content="' . $pageDescription . '">';
    echo '<meta name="og:description" content="' . $pageDescription . '">';

    echo '<meta name="keywords" content="أقوال آباء - ' . $articleData['QuoteText'] . ' - ' . $articleData["Keywords"] . ' - ' . $saintName . '">';

    echo '<meta property="og:url" content="' . $articleData['URL'] . '" />';

    echo '<meta property="og:image" content="' . $articleData["Sora"] . '" />';
    ?>


    <style>
        #quoteOfTheDay img {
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

        .accordion-button:not(.collapsed) {
            background-color: #4F4F4F;
            color: white;
        }

        .accordion-button {
            color: white;
        }

        .accordion-button:after {
            background-image: url("data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23ffffff'><path fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/></svg>") !important;
        }
    </style>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/article-v2-head.php'; ?>
</head>