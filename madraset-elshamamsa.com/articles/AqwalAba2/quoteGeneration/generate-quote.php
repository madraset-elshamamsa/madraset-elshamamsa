<?php include("quote-start.php"); ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<?php require("quote-head.php"); ?>

<body class="home-v2 lib-v2 art-v2 lv-grown" onload="initializePage();">

    <header>
        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/top-navbar.php"); ?>
    </header>

    <main class="lib-quotes">
        <!-- Start breadcrumb -->
        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/breadcrumb.php"); ?>
        <!-- End breadcrumb -->
        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/announcement.php"); ?>

        <!-- Start Quote section -->
        <?php require("quote-entry-full.php"); ?>
        <?php require("quote-intro.php"); ?>
        <?php require("quote-saint.php"); ?>
        <?php require("quote-navigation.php"); ?>
        <!-- End Quote section -->

        <!-- Start Contact Us Section -->
        <div class="h2-contact">
            <img class="h2-contact-kid" src="https://assets.madraset-elshamamsa.com/images/library/v2/cast-teta.webp?v=1" alt="" loading="lazy">
        <?php
        $stringForContactUs = "إيه رأيك في القول و التأمل و الصلاة؟ هل القول أعطاك حكمة روحية و حفظته و هتعيش بيه؟ ...";
        include($_SERVER['DOCUMENT_ROOT'] . "/common/contact-us-form.php"); ?>
        </div>
        <!-- End Contact Us Section-->

    </main>

    <!-- Modals -->
    <?php
    // Include possible modals to display
    include $_SERVER['DOCUMENT_ROOT'] . "/trophies/quotes.html";
    ?>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/library-v2-footer.php'; ?>

    <?php include("quote-scripts.php"); ?>

</body>

</html>