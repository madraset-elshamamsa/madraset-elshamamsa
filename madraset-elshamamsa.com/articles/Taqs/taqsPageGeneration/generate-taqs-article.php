<!-- This is a template file that should not be modified -->
<?php require("taqs-article-start.php"); ?>
<!-- Start scripts / requires -->

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<?php require("taqs-article-head.php"); ?>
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

        <?php require("taqs-article-intro.php"); ?>
        <?php require("taqs-article-media.php"); ?>
        <?php require("taqs-article-outline.php"); ?>
        <?php require("taqs-article-body.php"); ?>
        <?php require("taqs-article-references.php"); ?>
        <?php //require("taqs-article-share.php"); ?>
        <?php include("taqs-article-navigation.php"); ?>

        <?php require("taqs-article-contact.php"); ?>
        <?php include $_SERVER['DOCUMENT_ROOT'] . "/trophies/taqs.html"; ?>
    </main>

    <div>
        <?php require($_SERVER['DOCUMENT_ROOT'] . "/common/footer.php"); ?>
    </div>

    <?php require("taqs-article-scripts.php"); ?>
    <!-- End scripts / requires -->

</body> <!-- Body end -->

</html>