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

<body class="home-v2 lib-v2 art-v2 lv-grown" onload="initializePage();">
    <!-- Body start -->

    <header>
        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/top-navbar.php"); ?>
    </header>

    <main class="lib-bible">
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

        <div class="h2-contact">
            <img class="h2-contact-kid" src="https://assets.madraset-elshamamsa.com/images/library/v2/cast-marina.webp?v=1" alt="" loading="lazy">
            <?php include("SefrSummary/sefr-summary-contact.php"); ?>
        </div>

        <?php include $_SERVER['DOCUMENT_ROOT'] . "/trophies/bibleSummary.html"; ?>
    </main>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/library-v2-footer.php'; ?>

    <?php include("SefrSummary/sefr-summary-scripts.php"); ?>
    <!-- End scripts / includes -->

</body> <!-- Body end -->

</html>