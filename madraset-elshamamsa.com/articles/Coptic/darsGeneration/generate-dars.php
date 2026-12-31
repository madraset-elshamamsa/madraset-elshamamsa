<!-- This is a template file that should not be modified -->
<?php require ("dars-start.php"); ?>
<!-- Start scripts / requires -->

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<?php require ("dars-head.php"); ?>
<!-- Head start, depends on its ID ;) -->

<body class="home-v2 lib-v2 art-v2 lv-all" onload="initializePage();">
    <!-- Body start -->

    <header>
        <?php require ($_SERVER['DOCUMENT_ROOT'] . "/common/top-navbar.php"); ?>
    </header>

    <main class="lib-coptic">
    <!-- Start breadcrumb -->
    <?php require ($_SERVER['DOCUMENT_ROOT'] . "/common/breadcrumb.php"); ?>
    <!-- End breadcrumb -->
    <?php include ($_SERVER['DOCUMENT_ROOT'] . "/common/announcement.php"); ?>

    <?php require ("dars-intro.php"); ?>
    <?php require ("dars-body.php"); ?>
    <?php require ("dars-references.php"); ?>
    <?php require ("dars-navigation.php"); ?>
        <div class="h2-contact">
            <img class="h2-contact-kid" src="https://assets.madraset-elshamamsa.com/images/home/v2/cast-bishoy.webp?v=1" alt="" loading="lazy">
    <?php require ("dars-contact.php"); ?>
        </div>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/trophies/coptic.html"; ?>
    </main>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/library-v2-footer.php'; ?>

    <?php require ("dars-scripts.php"); ?>
    <!-- End scripts / requires -->

</body> <!-- Body end -->

</html>
