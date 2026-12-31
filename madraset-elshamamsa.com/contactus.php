<?php include $_SERVER['DOCUMENT_ROOT'] . '/common/common-start.php'; ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <!-- Start Generic parts -->
    <?php include 'common/head-includes.php'; ?>
    <!-- End Generic parts -->

    <!-- Specific parts -->
    <?php
    $pageTitle = "كلّمنا | مدرسة الشمامسة | كنيسة السيدة العذراء بالدقي";

    // For breadcrumb
    $libraryContainer = ""; // Nesting level 1
    $pageShortTitle = "كلّمنا"; // Nesting level 2
    ?>

    <title><?php echo $pageTitle; ?></title>

    <?php $pageDescription = "ابعت لنا رسالة و إحنا نردّ على ال email";
    echo '<meta name="description" content="' . $pageDescription . '">'; ?>

    <style>
    </style>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/general-v2-head.php'; ?>
</head>

<body class="home-v2 lib-v2 gen-v2 lv-all">

    <header>
        <?php include("common/top-navbar.php"); ?>
    </header>

    <main class="gen-contact lib-elearning">
        <!-- Start breadcrumb -->
        <?php include("common/breadcrumb.php"); ?>
        <!-- End breadcrumb -->
        <?php include("common/announcement.php"); ?>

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
        </section>
        <!-- End title and description -->

        <!-- Start Contact Us Section -->
        <div class="h2-contact">
            <img class="h2-contact-kid" src="https://assets.madraset-elshamamsa.com/images/library/v2/cast-fady.webp?v=1" alt="" loading="lazy">
        <?php
        $stringForContactUs = "إيه رأيك في موقعنا؟ هل هو مفيد لك؟ ...";
        include 'common/contact-us-form.php'; ?>
        </div>
        <!-- End Contact Us Section-->


    </main>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/library-v2-footer.php'; ?>
    <!-- SCRIPTS -->
    <?php include 'common/script-includes.php'; ?>
    <script src="https://madraset-elshamamsa.com/js/validate-forms.js?v=<?php echo @filemtime($_SERVER['DOCUMENT_ROOT'] . '/js/validate-forms.js'); ?>"></script>

    <script>
        window.onload = function () {
            document.getElementById("form-contact-message").focus();
            $('html, body').animate({
                scrollTop: $("#contact-form").offset().top - 100
            }, 'fast');
        }
    </script>

</body>

</html>