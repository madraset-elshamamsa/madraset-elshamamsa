<!-- This is a template file that should not be modified -->
<?php require("article-start.php"); ?>
<!-- Start scripts / requires -->

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<?php require("article-head.php"); ?>
<!-- Head start, depends on its ID ;) -->

<body class="home-v2 lib-v2 art-v2 lv-grown">
    <!-- Body start -->

    <header>
        <?php require($_SERVER['DOCUMENT_ROOT'] . "/common/top-navbar.php"); ?>
    </header>

    <main class="lib-tari5">
        <!-- Start breadcrumb -->
        <?php require($_SERVER['DOCUMENT_ROOT'] . "/common/breadcrumb.php"); ?>
        <!-- End breadcrumb -->

        <!-- Start announcement -->
        <?php require($_SERVER['DOCUMENT_ROOT'] . "/common/announcement.php"); ?>
        <!-- End announcement -->

        <?php require("article-intro.php"); ?>
        <?php
        if ($articleData["Category"] == "المجامع")
            require("magma3-card.php");
        else if ($articleData["Category"] == "قديسين" || $articleData["Category"] == "أبطال الإيمان")
            require("saint-card.php");
        ?>
        <?php require("article-outline.php"); ?>
        <?php require("article-body.php"); ?>
        <?php require("article-references.php"); ?>
        <?php // require("article-share.php"); ?>
        <?php require("article-navigation.php"); ?>

        <div class="h2-contact">
            <img class="h2-contact-kid" src="https://assets.madraset-elshamamsa.com/images/library/v2/cast-baba.webp?v=1" alt="" loading="lazy">
        <?php
        if ($articleData["Category"] == "المجامع")
            require("magma3-contact.php");
        else if ($articleData["Category"] == "قديسين" || $articleData["Category"] == "أبطال الإيمان")
            require("saint-contact.php");
        else if ($articleData["Category"] == "ملخصات")
            require("mola5as-contact.php");
        ?>
        </div>
        <?php include $_SERVER['DOCUMENT_ROOT'] . "/trophies/tari5.html"; ?>
    </main>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/library-v2-footer.php'; ?>

    <?php require("article-scripts.php"); ?>
    <!-- End scripts / requires -->

</body> <!-- Body end -->

</html>