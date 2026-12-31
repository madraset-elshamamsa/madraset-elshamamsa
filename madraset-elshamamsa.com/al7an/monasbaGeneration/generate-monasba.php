<?php require("monasba-page-start.php"); ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<?php require("monasba-page-head.php"); ?>
<!-- Head start for any la7n, depends on its ID ;) -->

<body class="home-v2 lib-v2 lv-all">
    <!-- Body start for any la7n -->

    <header>
        <?php
        $librarySearchShortcut = true;
        require $_SERVER['DOCUMENT_ROOT'] . '/common/top-navbar.php';
        ?>
    </header>

    <main class="lib-al7an">
        <!-- Start breadcrumb -->
        <?php require $_SERVER['DOCUMENT_ROOT'] . "/common/breadcrumb.php"; ?>
        <!-- End breadcrumb -->
        <?php require $_SERVER['DOCUMENT_ROOT'] . "/common/announcement.php"; ?>

        <?php require("monasba-intro.php"); ?>

        <?php require("monasba-main.php"); ?>

        <?php require("monasba-disclaimer.php"); ?>

        <?php require("monasba-contact.php"); ?>
    </main>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/library-v2-footer.php'; ?>

    <?php require("monasba-scripts.php"); ?>
    <!-- End scripts / includes -->

</body>