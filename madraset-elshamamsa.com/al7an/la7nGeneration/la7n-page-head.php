<head>
    <!-- Start Generic parts -->
    <?php require $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific meta tags -->
    <?php
    // Title: La7n - Monaba
    $la7nTitle = $la7nData["La7nTitle"];
    // Description
    $la7nDescription = $la7nData["La7nTitle"] .
        ' الذي يقال في ' .
        $la7nData["Monasba"] .
        ' تسجيل ' .
        $la7nData["Tasgil"];

    $pageDescription = $la7nDescription;
    ?>

    <!-- Specific parts -->
    <?php
    $pageTitle = "لحن " . $la7nTitle . " | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";

    // For breadcrumb
    $libraryContainer = "Al7an"; // Nesting level 1
    $pageShortTitle = $la7nTitle; // Nesting level 2
    ?>

    <title><?php echo $pageTitle; ?></title>
    <meta property="og:title" content="<?php echo $pageTitle; ?>" />

    <meta name="keywords" content=" <?php echo $la7nData["Keywords"]; ?> ">

    <meta name="description" content=" <?php echo $pageDescription; ?>">
    <meta property="og:description" content="<?php echo $pageDescription; ?> ">

    <!-- URL -->
    <meta property="og:url" content=" <?php echo $la7nData["URL"]; ?>" />

    <?php
    if ($la7nData["imageURL"] != "")
        echo '<meta property="og:image" content="' . $la7nData["imageURL"] . '" />';
    ?>

    <!-- Link custom player CSS & JS -->
    <link href="https://assets.madraset-elshamamsa.com/static-js-css/articles/audio-player.css?v=2" rel="stylesheet">
    <script src="https://assets.madraset-elshamamsa.com/static-js-css/articles/audio-player.js?v=1" defer></script>

    <!-- Specific CSS for al7an -->
    <link href="https://assets.madraset-elshamamsa.com/static-js-css/la7nGeneration/la7nGeneration.min.css?v=2"
        rel="stylesheet">
    <link rel="stylesheet" href="/css/coptic-font.css?v=1">
    <style>
        .nav-pills .nav-link.active,
        .nav-pills .nav-link.active:hover,
        .nav-pills .show>.nav-link {
            background-color: #7e4296;
            color: white;
        }

        .nav-tabs .nav-item.show .nav-link,
        .nav-tabs .nav-link.active {
            color: #7e4296;
            border-color: #7e4296;
        }

        .text-secondary {
            color: #7e4296 !important;
        }

        .fa-lightbulb {
            color: #E4A11B;
            margin-left: 0.5em;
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
            background-color: #7e4296;
            color: white;
        }

        .accordion-button:after {
            background-image: url("data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23ffffff'><path fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/></svg>") !important;
        }

        /* MDB has no font-relative reading measure or script-specific leading.
           Keep these exceptions local to the hymn reader; spacing uses MDB utilities. */
        #la7n-text-section .la7n-verses > .text-readable {
            min-width: 0;
            max-width: none;
            line-height: 1.9;
            letter-spacing: normal;
            text-align: start;
            overflow-wrap: anywhere;
        }

        #la7n-text-section .la7n-text-mo3arrab {
            color: var(--madrasa-dark);
        }

        #la7n-text-section .la7n-verses > .la7n-text-coptic {
            color: var(--al7an);
            line-height: 1.7;
            letter-spacing: 0.025em;
        }

        #la7n-text-section .la7n-verses[data-language-count="1"] {
            max-width: min(36em, 72rem);
        }

        /* Focus mode also hides asynchronously injected notification UI. */
        body.focus-mode header,
        body.focus-mode footer,
        body.focus-mode .h2-footer,
        body.focus-mode #breadcrumb,
        body.focus-mode .chatbot-toggler,
        body.focus-mode #chatbot,
        body.focus-mode #onesignal-bell-container,
        body.focus-mode .onesignal-bell-container,
        body.focus-mode .onesignal-bell-launcher,
        body.focus-mode main>section:not(#la7n-text-section),
        body.focus-mode main>div:not(#la7n-text-section) {
            display: none !important;
        }
    </style>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/article-v2-head.php'; ?>
    <link rel="stylesheet" href="/css/al7an-v2.css?v=1" />
</head>
