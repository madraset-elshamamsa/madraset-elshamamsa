<!-- This is a template file that should not be modified -->
<?php require ("wa3za-start.php"); ?>
<!-- Start scripts / requires -->

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<?php require ("wa3za-head.php"); ?>
<!-- Head start, depends on its ID ;) -->

<body onload="initializePage();">
    <!-- Body start -->

    <header>
        <?php require ($_SERVER['DOCUMENT_ROOT'] . "/common/top-navbar.php"); ?>
    </header>

    <main>
        <!-- Start breadcrumb -->
        <?php require ($_SERVER['DOCUMENT_ROOT'] . "/common/breadcrumb.php"); ?>
        <!-- End breadcrumb -->
        <?php require ($_SERVER['DOCUMENT_ROOT'] . "/common/announcement.php"); ?>

        <?php require ("wa3za-intro.php"); ?>
        <?php require ("wa3za-media.php"); ?>
        <?php //require("wa3za-image.php"); ?>
        <?php require ("wa3za-outline.php"); ?>
        <?php require ("wa3za-body.php"); ?>
        <?php //require("wa3za-share.php"); ?>
        <?php require ("wa3za-navigation.php"); ?>

        <?php require ("wa3za-contact.php"); ?>
        <?php include $_SERVER['DOCUMENT_ROOT'] . "/trophies/wa3zat.html"; ?>
    </main>

    <div>
        <?php require ($_SERVER['DOCUMENT_ROOT'] . "/common/footer.php"); ?>
    </div>

    <?php require ("wa3za-scripts.php"); ?>
    <!-- End scripts / requires -->

</body> <!-- Body end -->

</html>