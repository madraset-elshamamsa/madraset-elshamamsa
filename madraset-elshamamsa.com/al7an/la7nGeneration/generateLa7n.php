<?php require("la7n-page-start.php"); ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<?php require("la7n-page-head.php"); ?>
<!-- Head start for any la7n, depends on its ID ;) -->

<body class="home-v2 lib-v2 art-v2 lv-all hymn-page">
    <!-- Body start for any la7n -->

    <header>
        <?php require $_SERVER['DOCUMENT_ROOT'] . "/common/top-navbar.php"; ?>
    </header>

    <main class="lib-al7an">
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

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/library-v2-footer.php'; ?>

    <?php require("la7n-scripts.php"); ?>
    <!-- End scripts / includes -->

</body>