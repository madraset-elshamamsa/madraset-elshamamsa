<!-- This is a template file that should not be modified -->
<?php require ("wa3za-start.php"); ?>
<!-- Start scripts / requires -->

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<?php require ("wa3za-head.php"); ?>
<!-- Head start, depends on its ID ;) -->

<body class="home-v2 lib-v2 art-v2 lv-grown" onload="initializePage();">
    <!-- Body start -->

    <header>
        <?php require ($_SERVER['DOCUMENT_ROOT'] . "/common/top-navbar.php"); ?>
    </header>

    <main class="lib-wa3zat">
        <!-- Start breadcrumb -->
        <?php require ($_SERVER['DOCUMENT_ROOT'] . "/common/breadcrumb.php"); ?>
        <!-- End breadcrumb -->
        <?php require ($_SERVER['DOCUMENT_ROOT'] . "/common/announcement.php"); ?>

        <?php require ("wa3za-intro.php"); ?>
        <?php require ("wa3za-media.php"); ?>
        <?php //require("wa3za-image.php"); ?>
        <?php require ("wa3za-outline.php"); ?>
        <?php require ("wa3za-body.php"); ?>
        <?php //require("wa3za-share.php"); ?>
        <?php require ("wa3za-navigation.php"); ?>

        <div class="h2-contact">
            <img class="h2-contact-kid" src="https://assets.madraset-elshamamsa.com/images/library/v2/cast-andrew.webp?v=1" alt="" loading="lazy">
            <?php require ("wa3za-contact.php"); ?>
        </div>
        <?php include $_SERVER['DOCUMENT_ROOT'] . "/trophies/wa3zat.html"; ?>
    </main>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/library-v2-footer.php'; ?>

    <?php require ("wa3za-scripts.php"); ?>
    <!-- End scripts / requires -->

</body> <!-- Body end -->

</html>