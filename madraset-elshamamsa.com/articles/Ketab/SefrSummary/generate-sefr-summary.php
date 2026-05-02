<?php require("sefr-summary-start.php"); ?>
<!-- This is a template file that should not be modified -->
<!-- Start scripts / includes -->

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<?php require("sefr-summary-head.php"); ?>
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

        <?php require("sefr-summary-intro.php"); ?>

        <?php include("sefr-summary-disclaimer.php"); ?>

        <?php include("sefr-summary-about.php"); ?>

        <?php include("sefr-summary-tartib.php"); ?>

        <?php include("sefr-summary-body.php"); ?>

        <?php include("sefr-summary-references.php"); ?>

        <?php //include("sefr-summary-share.php"); ?>

        <?php include("sefr-summary-navigation.php"); ?>

        <?php include("sefr-summary-contact.php"); ?>

        <?php include $_SERVER['DOCUMENT_ROOT'] . "/trophies/bibleSummary.html"; ?>
    </main>

    <div>
        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/footer.php"); ?>
    </div>

    <?php include("sefr-summary-scripts.php"); ?>
    <!-- End scripts / includes -->

</body> <!-- Body end -->

</html>