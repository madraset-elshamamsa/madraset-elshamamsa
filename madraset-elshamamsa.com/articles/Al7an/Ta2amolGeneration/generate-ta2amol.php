<!-- This is a template file that should not be modified -->
<?php require "ta2amol-start.php"; ?>
<!-- Start scripts / requires -->

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<?php require "ta2amol-head.php"; ?>
<!-- Head start, depends on its ID ;) -->

<body class="home-v2 lib-v2 art-v2 lv-grown" onload="initializePage();">
    <!-- Body start -->

    <header>
        <?php require $_SERVER['DOCUMENT_ROOT'] . "/common/top-navbar.php"; ?>
    </header>

    <main class="lib-al7an lib-taamol">
        <!-- Start breadcrumb -->
        <?php require $_SERVER['DOCUMENT_ROOT'] . "/common/breadcrumb.php"; ?>
        <!-- End breadcrumb -->
        <?php include $_SERVER['DOCUMENT_ROOT'] . "/common/announcement.php"; ?>

        <?php require "ta2amol-intro.php"; ?>
        <?php require "ta2amol-la7n.php"; ?>
        <?php require "ta2amol-outline.php"; ?>
        <?php require "ta2amol-body.php"; ?>
        <?php require "ta2amol-ending.php"; ?>
        <?php require "ta2amol-references.php"; ?>
        <?php //require("ta2amol-share.php"; ?>
        <?php require "ta2amol-navigation.php"; ?>

        <div class="h2-contact">
            <img class="h2-contact-kid" src="https://assets.madraset-elshamamsa.com/images/library/v2/cast-kiro.webp?v=1" alt="" loading="lazy">
        <?php require "ta2amol-contact.php"; ?>
        </div>
        <?php include $_SERVER['DOCUMENT_ROOT'] . "/trophies/ta2amolat.html"; ?>
    </main>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/library-v2-footer.php'; ?>

    <?php require "ta2amol-scripts.php"; ?>
    <!-- End scripts / requires -->

</body> <!-- Body end -->

</html>