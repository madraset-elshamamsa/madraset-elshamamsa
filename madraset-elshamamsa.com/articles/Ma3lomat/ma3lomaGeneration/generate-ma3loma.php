<!-- This is a template file that should not be modified -->
<?php require("ma3loma-start.php"); ?>
<!-- Start scripts / requires -->

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<?php require("ma3loma-head.php"); ?>
<!-- Head start, depends on its ID ;) -->

<body class="home-v2 lib-v2 art-v2 lv-grown" onload="initializePage();">
    <!-- Body start -->

    <header>
        <?php require($_SERVER['DOCUMENT_ROOT'] . "/common/top-navbar.php"); ?>
    </header>

    <main class="lib-general">
        <!-- Start breadcrumb -->
        <?php require($_SERVER['DOCUMENT_ROOT'] . "/common/breadcrumb.php"); ?>
        <!-- End breadcrumb -->
        <?php require($_SERVER['DOCUMENT_ROOT'] . "/common/announcement.php"); ?>

        <?php require("ma3loma-intro.php"); ?>
        <?php require("ma3loma-outline.php"); ?>
        <?php require("ma3loma-body.php"); ?>
        <?php require("ma3loma-references.php"); ?>
        <?php require("ma3loma-navigation.php"); ?>

        <div class="h2-contact">
            <img class="h2-contact-kid" src="https://assets.madraset-elshamamsa.com/images/library/v2/cast-mama.webp?v=1" alt="" loading="lazy">
        <?php require("ma3loma-contact.php"); ?>
        </div>
    </main>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/library-v2-footer.php'; ?>

    <?php require("ma3loma-scripts.php"); ?>
    <!-- End scripts / requires -->

</body> <!-- Body end -->

</html>