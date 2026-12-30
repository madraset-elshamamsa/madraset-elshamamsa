<head>
    <!-- Start Generic parts -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = $cartoonData["CartoonTitle"] . " | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";
    $pageDescription = $cartoonData["CartoonSummary"];
    // For breadcrumb
    $libraryContainer = "Cartoon"; // Nesting level 1
    $pageShortTitle = $cartoonData["CartoonTitle"]; // Nesting level 2
    ?>

    <!-- Title -->
    <title> <?php echo $pageTitle; ?> </title>
    <meta property="og:title" content="<?php echo $pageTitle; ?>" />

    <!-- Keywords -->
    <meta name="keywords" content=" <?php echo $cartoonData["Tags"]; ?> ">

    <!-- Description -->
    <meta name="description" content=" <?php echo $pageDescription; ?> ">
    <meta property="og:description" content="<?php echo $pageDescription; ?> ">

    <!-- URL -->
    <meta property="og:url" content=" <?php echo $cartoonData["URL"]; ?>" />

    <meta property="og:image" content=" <?php echo $cartoonData["posterURL"]; ?>" />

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

        .text-ma3loma {
            font-size: 20px;
        }

        @-webkit-keyframes swing {
            15% {
                -webkit-transform: translateX(5px);
                transform: translateX(5px);
            }

            30% {
                -webkit-transform: translateX(-5px);
                transform: translateX(-5px);
            }

            50% {
                -webkit-transform: translateX(3px);
                transform: translateX(3px);
            }

            65% {
                -webkit-transform: translateX(-3px);
                transform: translateX(-3px);
            }

            80% {
                -webkit-transform: translateX(2px);
                transform: translateX(2px);
            }

            100% {
                -webkit-transform: translateX(0);
                transform: translateX(0);
            }
        }

        @keyframes swing {
            15% {
                -webkit-transform: translateX(5px);
                transform: translateX(5px);
            }

            30% {
                -webkit-transform: translateX(-5px);
                transform: translateX(-5px);
            }

            50% {
                -webkit-transform: translateX(3px);
                transform: translateX(3px);
            }

            65% {
                -webkit-transform: translateX(-3px);
                transform: translateX(-3px);
            }

            80% {
                -webkit-transform: translateX(2px);
                transform: translateX(2px);
            }

            100% {
                -webkit-transform: translateX(0);
                transform: translateX(0);
            }
        }

        .swing {
            -webkit-animation: swing 5s ease infinite;
            animation: swing 5s ease infinite;
        }

        .cartoon-body {
            font-size: 18px;
        }

        @media (min-width: 768px) {

            .cartoon-body,
            .cartoon-bible {
                border-left: 3px solid var(--cartoon-dark) !important
            }
        }

        .text-note {
            color: var(--wa3za);
        }

        .bg-note {
            background-color: var(--cartoon-light);
        }

        .accordion-button:not(.collapsed) {
            background-color: var(--cartoon-dark);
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