<!-- This is a template file that should not be modified -->
<?php require("ma3loma-start.php"); ?>
<!-- Start scripts / requires -->

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<?php require("ma3loma-head.php"); ?>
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
        <?php require($_SERVER['DOCUMENT_ROOT'] . "/common/announcement.php"); ?>

        <?php require("ma3loma-intro.php"); ?>
        <?php require("ma3loma-outline.php"); ?>
        <?php require("ma3loma-body.php"); ?>
        <?php require("ma3loma-references.php"); ?>
        <?php require("ma3loma-navigation.php"); ?>

        <?php require("ma3loma-contact.php"); ?>
    </main>

    <div>
        <?php require($_SERVER['DOCUMENT_ROOT'] . "/common/footer.php"); ?>
    </div>

    <?php require("ma3loma-scripts.php"); ?>
    <!-- End scripts / requires -->

</body> <!-- Body end -->

</html>