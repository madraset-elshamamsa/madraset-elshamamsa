<?php require("sefr-summary-start.php"); ?>
<!-- This is a template file that should not be modified -->
<!-- Start scripts / includes -->

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<?php require("sefr-summary-head.php"); ?>
<!-- Head start, depends on its ID ;) -->

<body class="home-v2 lib-v2 art-v2 lv-grown" onload="initializePage();">
    <!-- Body start -->

    <header>
        <?php require($_SERVER['DOCUMENT_ROOT'] . "/common/top-navbar.php"); ?>
    </header>

    <main class="lib-bible">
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

        <div class="h2-contact">
            <img class="h2-contact-kid" src="https://assets.madraset-elshamamsa.com/images/library/v2/cast-marina.webp?v=1" alt="" loading="lazy">
        <?php include("sefr-summary-contact.php"); ?>
        </div>
        <?php include $_SERVER['DOCUMENT_ROOT'] . "/trophies/bibleSummary.html"; ?>
    </main>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/library-v2-footer.php'; ?>

    <?php include("sefr-summary-scripts.php"); ?>
    <!-- End scripts / includes -->

</body> <!-- Body end -->

</html>