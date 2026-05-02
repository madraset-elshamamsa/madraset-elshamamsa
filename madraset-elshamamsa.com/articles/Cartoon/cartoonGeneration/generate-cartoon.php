<!-- This is a template file that should not be modified -->
<?php include("cartoon-start.php"); ?>
<!-- Start scripts / includes -->

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<?php include("cartoon-head.php"); ?>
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

        <?php include("cartoon-intro.php"); ?>

        <?php include("cartoon-video.php"); ?>
        <?php include("cartoon-bible.php"); ?>
        <?php include("cartoon-body.php"); ?>

        <?php //include("cartoon-share.php"); ?>
        <?php include("cartoon-navigation.php"); ?>

        <?php include("cartoon-contact.php"); ?>
        <?php include $_SERVER['DOCUMENT_ROOT'] . "/trophies/cartoon.html"; ?>
    </main>

    <div>
        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/footer.php"); ?>
    </div>

    <?php include("cartoon-scripts.php"); ?>
    <!-- End scripts / includes -->

</body> <!-- Body end -->

</html>