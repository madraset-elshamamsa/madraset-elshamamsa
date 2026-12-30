<head>
    <!-- Start Generic parts -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <!-- Link custom player CSS & JS -->
    <link href="https://assets.madraset-elshamamsa.com/static-js-css/articles/audio-player.css?v=2" rel="stylesheet">
    <script src="https://assets.madraset-elshamamsa.com/static-js-css/articles/audio-player.js?v=1" defer></script>

    <?php
    $pageTitle = $articleData["Wa3zaTitle"] . " | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";
    $pageDescription = $articleData["Summary"];
    // For breadcrumb
    $libraryContainer = "Wa3zat"; // Nesting level 1
    $pageShortTitle = $articleData["Wa3zaTitle"]; // Nesting level 2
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


        /*** Blockquotes ***/
        .blockquote {
            padding: .5rem 1rem;
            border-right: .25rem solid #eceeef;
            border-left: none
        }

        .blockquote .bq-title {
            margin-bottom: 0;
            font-size: 1.5rem;
            font-weight: 400
        }

        .blockquote p {
            padding: 1rem 0;
            font-size: 1.1rem
        }

        .bq-primary {
            border-left: 3px solid #4285f4 !important
        }

        .bq-primary .bq-title {
            color: #4285f4 !important
        }

        .bq-danger {
            border-left: 3px solid #ff3547 !important
        }

        .bq-danger .bq-title {
            color: #ff3547 !important
        }

        .bq-warning {
            border-left: 3px solid #fb3 !important
        }

        .bq-warning .bq-title {
            color: #fb3 !important
        }

        .bq-success {
            border-left: 3px solid #00c851 !important
        }

        .bq-success .bq-title {
            color: #00c851 !important
        }

        .bq-info {
            border-left: 3px solid #33b5e5 !important
        }

        .bq-info .bq-title {
            color: #33b5e5 !important
        }

        .accordion-button:not(.collapsed) {
            color: white;
        }

        .accordion-button {
            color: white;
        }

        .accordion-button:after {
            background-image: url("data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23ffffff'><path fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/></svg>") !important;
        }

        .bg-wa3za-complementary {
            background-color: #0ba354;
            color: white;
        }

        .text-wa3za-complementary {
            color: #0ba354;
        }

        .bq-wa3za-complementary {
            border-left: 3px solid #0ba354 !important
        }

        .bq-wa3za-complementary .bq-title {
            color: #0ba354 !important
        }
    </style>

    <link rel="stylesheet" href="http://assets.madraset-elshamamsa.com/content/articles/embeddable-bootstrap.css" />
    <script src="http://assets.madraset-elshamamsa.com/content/articles/embeddable-bootstrap.js" defer></script>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/article-v2-head.php'; ?>
</head>