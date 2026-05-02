<?php include("quote-start.php"); ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<?php require("quote-head.php"); ?>

<body onload="initializePage();">

    <header>
        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/top-navbar.php"); ?>
    </header>

    <main>
        <!-- Start breadcrumb -->
        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/breadcrumb.php"); ?>
        <!-- End breadcrumb -->
        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/announcement.php"); ?>

        <?php require("quote-intro.php"); ?>
        <!-- Start Quote section -->
        <?php require("quote-entry-full.php"); ?>
        <?php require("quote-saint.php"); ?>
        <?php require("quote-navigation.php"); ?>
        <!-- End Quote section -->

        <!-- Start Contact Us Section -->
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
    <div>
        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/footer.php"); ?>
    </div>

    <?php include("quote-scripts.php"); ?>

</body>

</html>