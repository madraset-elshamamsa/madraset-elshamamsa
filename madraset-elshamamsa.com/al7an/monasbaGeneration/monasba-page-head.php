<head>
    <!-- Start Generic parts -->
    <?php require $_SERVER['DOCUMENT_ROOT'] . '/common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific meta tags -->
    <?php
    // Title: La7n - Monaba
    $la7nTitle = $monasba;
    // Description
    $la7nDescription = "ألحان " . $monasba .
        ' مكتوبة و مسموعة لمعلم و خورس كنيسة السيدة العذراء بالدقي ';

    $pageDescription = $la7nDescription;
    ?>

    <!-- Specific parts -->
    <?php
    $pageTitle = "ألحان " . $la7nTitle . " | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";

    // For breadcrumb
    $libraryContainer = "Al7an"; // Nesting level 1
    $pageShortTitle = $la7nTitle; // Nesting level 2
    ?>

    <title><?php echo $pageTitle; ?></title>
    <meta property="og:title" content="<?php echo $pageTitle; ?>" />

    <meta name="keywords"
        content=" <?php echo 'مدرسة الشمامسة، مكتبة الألحان، ألحان الكنيسة الأرثوذكسية، ألحان مكتوبة، كلمات الألحان، سماع الألحان، تحميل الألحان، ألحان ' . $monasba; ?> ">

    <meta name="description" content=" <?php echo $pageDescription; ?>">
    <meta property="og:description" content="<?php echo $pageDescription; ?> ">

    <!-- URL -->
    <!--<meta property="og:url" content=" <?php echo $la7nData["URL"]; ?>" />-->

    <meta property="og:image" content="https://assets.madraset-elshamamsa.com/images/Al7anMusic.jpg" />

    <!-- Specific CSS for al7an -->
    <link href="https://assets.madraset-elshamamsa.com/static-js-css/la7nGeneration/la7nGeneration.min.css?v=2" rel="stylesheet">
    <link href="http://cdn.datatables.net/1.10.23/css/jquery.dataTables.min.css" rel="stylesheet">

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
            color: #ffc107;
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
            animation-duration: 4s;
        }

        .accordion-button {
            background-color: #7e4296 !important;
            color: white !important;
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
    </style>
</head>