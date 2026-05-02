<!-- This is a template file that should not be modified -->
<?php require("mola5as-start.php"); ?>
<!-- Start scripts / requires -->

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<?php require("mola5as-head.php"); ?>
<!-- Head start, depends on its ID ;) -->

<body onload="initializePage();">
    <!-- Body start -->

    <header>
        <?php require($_SERVER['DOCUMENT_ROOT'] . "/common/top-navbar.php"); ?>
    </header>

    <main>
        <!-- Start breadcrumb -->
        <?php require($_SERVER['DOCUMENT_ROOT'] . "/common/breadcrumb.php"); ?>
        <!-- End breadcrumb -->
        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/announcement.php"); ?>

        <?php require("mola5as-intro.php"); ?>
        <?php require("mola5as-outline.php"); ?>
        <?php require("mola5as-body.php"); ?>
        <?php //require("mola5as-share.php"); ?>
        <?php require("mola5as-navigation.php"); ?>

        <?php require("mola5as-contact.php"); ?>
        <?php include $_SERVER['DOCUMENT_ROOT'] . "/trophies/mola5asat.html"; ?>
    </main>

    <div>
        <?php require($_SERVER['DOCUMENT_ROOT'] . "/common/footer.php"); ?>
    </div>

    <?php require("mola5as-scripts.php"); ?>
    <!-- End scripts / requires -->

</body> <!-- Body end -->

</html>