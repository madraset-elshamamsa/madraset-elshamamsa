<!-- This is a template file that should not be modified -->
<?php require("mola5as-start.php"); ?>
<!-- Start scripts / requires -->

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<?php require("mola5as-head.php"); ?>
<!-- Head start, depends on its ID ;) -->

<body class="home-v2 lib-v2 art-v2 lv-grown" onload="initializePage();">
    <!-- Body start -->

    <header>
        <?php require($_SERVER['DOCUMENT_ROOT'] . "/common/top-navbar.php"); ?>
    </header>

    <main class="lib-kotob">
        <!-- Start breadcrumb -->
        <?php require($_SERVER['DOCUMENT_ROOT'] . "/common/breadcrumb.php"); ?>
        <!-- End breadcrumb -->
        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/announcement.php"); ?>

        <?php require("mola5as-intro.php"); ?>
        <?php require("mola5as-outline.php"); ?>
        <?php require("mola5as-body.php"); ?>
        <?php //require("mola5as-share.php"); ?>
        <?php require("mola5as-navigation.php"); ?>

        <div class="h2-contact">
            <img class="h2-contact-kid" src="https://assets.madraset-elshamamsa.com/images/library/v2/cast-fady.webp?v=1" alt="" loading="lazy">
        <?php require("mola5as-contact.php"); ?>
        </div>
        <?php include $_SERVER['DOCUMENT_ROOT'] . "/trophies/mola5asat.html"; ?>
    </main>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/library-v2-footer.php'; ?>

    <?php require("mola5as-scripts.php"); ?>
    <!-- End scripts / requires -->

</body> <!-- Body end -->

</html>