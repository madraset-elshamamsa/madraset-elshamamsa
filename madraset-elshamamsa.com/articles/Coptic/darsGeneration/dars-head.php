<head>
    <!-- Start Generic parts -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = "اتعلم " . $articleData["DarsTitle"] . " | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";
    $pageDescription = $articleData["DarsHeadline"];
    // For breadcrumb
    $libraryContainer = "Coptic"; // Nesting level 1
    $pageShortTitle = $articleData["DarsTitle"]; // Nesting level 2
    ?>

    <!-- Title -->
    <title> <?php echo $pageTitle; ?> </title>
    <meta property="og:title" content="<?php echo $pageTitle; ?>" />

    <!-- Keywords -->
    <meta name="keywords" content=" <?php echo $articleData["Keywords"]; ?> ">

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

        .accordion-button:not(.collapsed) {
            background-color: #E84393;
            color: white;
        }

        .accordion-button:after {
            background-image: url("data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23ffffff'><path fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/></svg>") !important;
        }

        @font-face {
            font-family: 'CopticFont';
            src: url('https://assets.madraset-elshamamsa.com/fonts/Avva_Shenouda/Avva_Shenouda.ttf') format('truetype'),
                url('https://assets.madraset-elshamamsa.com/fonts/Avva_Shenouda/avva_shenouda-webfont.woff2') format('woff2'),
                url('https://assets.madraset-elshamamsa.com/fonts/Avva_Shenouda/avva_shenouda-webfont.woff') format('woff');
            /*unicode-range: U+0-10FFFF;*/
        }

        .coptic-text {
            font-family: 'CopticFont';
            direction: ltr;
            color: #880E4F;
            margin-left: 5px;
            margin-right: 5px;
            font-size: 1.5em;
        }
    </style>
    <link rel="stylesheet" href="/css/coptic-font.css?v=1">
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/article-v2-head.php'; ?>
</head>