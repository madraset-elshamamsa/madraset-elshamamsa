<?php
$sefrId = 19;
?>

<!-- This is a template file that should not be modified -->
<?php include("SefrSummary/sefr-summary-start.php"); ?>
<!-- Start scripts / includes -->

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<?php include("SefrSummary/sefr-summary-head.php"); ?>
<!-- Head start, depends on its ID ;) -->

<body onload="initializePage();">
    <!-- Body start -->

    <header>
        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/top-navbar.php"); ?>
    </header>

    <main>
        <!-- Start breadcrumb -->
        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/breadcrumb.php"); ?>
        <!-- End breadcrumb -->
        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/announcement.php"); ?>

        <?php include("SefrSummary/sefr-summary-intro.php"); ?>

        <?php include("SefrSummary/sefr-summary-disclaimer.php"); ?>

        <?php include("SefrSummary/sefr-summary-about.php"); ?>

        <?php include("SefrSummary/sefr-summary-tartib.php"); ?>

        <?php include("SefrSummary/Corinth1/corinth1-body.php"); ?>

        <?php include("SefrSummary/sefr-summary-references.php"); ?>

        <?php //include("SefrSummary/sefr-summary-share.php"); ?>

        <?php include("SefrSummary/sefr-summary-navigation.php"); ?>

        <?php include("SefrSummary/sefr-summary-contact.php"); ?>

        <?php include $_SERVER['DOCUMENT_ROOT'] . "/trophies/bibleSummary.html"; ?>
    </main>

    <div>
        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/footer.php"); ?>
    </div>

    <?php include("SefrSummary/sefr-summary-scripts.php"); ?>
    <!-- End scripts / includes -->

</body> <!-- Body end -->

</html>