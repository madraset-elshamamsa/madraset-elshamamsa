<!-- This is a template file that should not be modified -->
<?php require("taqs-article-start.php"); ?>
<!-- Start scripts / requires -->

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<?php require("taqs-article-head.php"); ?>
<!-- Head start, depends on its ID ;) -->

<body class="home-v2 lib-v2 art-v2 lv-all" onload="initializePage();">
    <!-- Body start -->

    <header>
        <?php require($_SERVER['DOCUMENT_ROOT'] . "/common/top-navbar.php"); ?>
    </header>

    <main class="lib-taqs">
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

        <div class="h2-contact">
            <img class="h2-contact-kid" src="https://assets.madraset-elshamamsa.com/images/home/v2/cast-mina.webp?v=1" alt="" loading="lazy">
            <?php require("taqs-article-contact.php"); ?>
        </div>
        <?php include $_SERVER['DOCUMENT_ROOT'] . "/trophies/taqs.html"; ?>
    </main>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/library-v2-footer.php'; ?>

    <?php require("taqs-article-scripts.php"); ?>
    <!-- End scripts / requires -->

</body> <!-- Body end -->

</html>