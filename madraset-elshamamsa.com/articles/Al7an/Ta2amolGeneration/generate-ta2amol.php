<!-- This is a template file that should not be modified -->
<?php require "ta2amol-start.php"; ?>
<!-- Start scripts / requires -->

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<?php require "ta2amol-head.php"; ?>
<!-- Head start, depends on its ID ;) -->

<body onload="initializePage();">
    <!-- Body start -->

    <header>
        <?php require $_SERVER['DOCUMENT_ROOT'] . "/common/top-navbar.php"; ?>
    </header>

    <main>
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

        <?php require "ta2amol-contact.php"; ?>
        <?php include $_SERVER['DOCUMENT_ROOT'] . "/trophies/ta2amolat.html"; ?>
    </main>

    <div>
        <?php require $_SERVER['DOCUMENT_ROOT'] . "/common/footer.php"; ?>
    </div>

    <?php require "ta2amol-scripts.php"; ?>
    <!-- End scripts / requires -->

</body> <!-- Body end -->

</html>