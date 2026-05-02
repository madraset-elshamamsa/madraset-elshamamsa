<?php require("la7n-page-start.php"); ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<?php require("la7n-page-head.php"); ?>
<!-- Head start for any la7n, depends on its ID ;) -->

<body onload="initializePage();">
    <!-- Body start for any la7n -->

    <header>
        <?php require $_SERVER['DOCUMENT_ROOT'] . "/common/top-navbar.php"; ?>
    </header>

    <main>
        <!-- Start breadcrumb -->
        <?php require $_SERVER['DOCUMENT_ROOT'] . "/common/breadcrumb.php"; ?>
        <!-- End breadcrumb -->
        <?php include $_SERVER['DOCUMENT_ROOT'] . "/common/announcement.php"; ?>

        <?php require("la7n-intro.php"); ?>

        <?php require("la7n-audio.php"); ?>
        <?php require("la7n-text.php"); ?>
        <?php require("la7n-about.php"); ?>
        <?php require("la7n-navigation.php"); ?>

        <?php require("la7n-contact.php"); ?>
        <?php include $_SERVER['DOCUMENT_ROOT'] . "/trophies/al7an.html"; ?>
    </main>

    <div>
        <?php require $_SERVER['DOCUMENT_ROOT'] . "/common/footer.php"; ?>
    </div>

    <?php require("la7n-scripts.php"); ?>
    <!-- End scripts / includes -->

</body>