<!-- This is a template file that should not be modified -->
<?php require ("dars-start.php"); ?>
<!-- Start scripts / requires -->

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<?php require ("dars-head.php"); ?>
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
    <?php include ($_SERVER['DOCUMENT_ROOT'] . "/common/announcement.php"); ?>

    <?php require ("dars-intro.php"); ?>
    <?php require ("dars-body.php"); ?>
    <?php require ("dars-references.php"); ?>
    <?php require ("dars-navigation.php"); ?>
    <?php require ("dars-contact.php"); ?>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/trophies/coptic.html"; ?>
    </main>

    <div>
        <?php require ($_SERVER['DOCUMENT_ROOT'] . "/common/footer.php"); ?>
    </div>

    <?php require ("dars-scripts.php"); ?>
    <!-- End scripts / requires -->

</body> <!-- Body end -->

</html>
