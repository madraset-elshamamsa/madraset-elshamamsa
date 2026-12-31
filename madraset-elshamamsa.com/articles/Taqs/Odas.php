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


    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/library-v2-head.php'; ?>
    <link rel="stylesheet" href="/css/odas-journey.css?v=1" />
</head>

<body class="home-v2 lib-v2 lv-all">

    <header>
        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/top-navbar.php"); ?>
    </header>

    <main class="lib-taqs">
        <!-- Start breadcrumb -->
        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/breadcrumb.php"); ?>
        <!-- End breadcrumb -->
        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/announcement.php"); ?>

        <!-- Start title and description -->
        <section class="container card lv-hero mt-1 mb-2">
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
        <div class="container">
            <ol class="oj-path">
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

                            echo '
                            <li class="oj-stop">
                                <span class="oj-icon"><i class="fas fa-' . $icon . '" aria-hidden="true"></i></span>
                                <div class="card oj-card">
                                    <h4>' . $rowEntry["Title"] . '</h4>
                                    <p class="text-large">' . $rowEntry["Summary"] . '</p>
                                    <a class="btn btn-rounded btn-block" href="' . $rowEntry["URL"] . '">التفاصيل</a>
                                </div>
                            </li>';
                        }
                        ?>
            </ol>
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
        <div class="h2-contact">
    <img class="h2-contact-kid" src="https://assets.madraset-elshamamsa.com/images/home/v2/cast-mina.webp?v=1" alt="" loading="lazy">
        <?php
        $stringForContactUs = "إيه رأيك في الصفحة دي و محتوى و طريقة عرض المعلومات؟ هل ساعدك تفهم و تركّز و تعيش القداس؟ هل بقيت بتحب تروح القداس أكتر؟ ...";
        include $_SERVER['DOCUMENT_ROOT'] . '/common/contact-us-form.php'; ?>
        </div>
        <!-- End Contact Us Section-->

    </main>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/library-v2-footer.php'; ?>

    <!-- SCRIPTS -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/script-includes.php'; ?>
    <script src="https://madraset-elshamamsa.com/js/validate-forms.js?v=<?php echo @filemtime($_SERVER['DOCUMENT_ROOT'] . '/js/validate-forms.js'); ?>"></script>

</body>