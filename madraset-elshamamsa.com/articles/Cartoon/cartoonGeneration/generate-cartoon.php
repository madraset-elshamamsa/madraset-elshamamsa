<!-- This is a template file that should not be modified -->
<?php include("cartoon-start.php"); ?>
<!-- Start scripts / includes -->

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<?php include("cartoon-head.php"); ?>
<!-- Head start, depends on its ID ;) -->

<body class="home-v2 lib-v2 art-v2 lv-kids" onload="initializePage();">
    <!-- Body start -->

    <header>
        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/top-navbar.php"); ?>
    </header>

    <main class="lib-cartoon">
        <!-- Start breadcrumb -->
        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/breadcrumb.php"); ?>
        <!-- End breadcrumb -->

        <?php include("cartoon-intro.php"); ?>

        <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/announcement.php"); ?>
        <?php include("cartoon-bible.php"); ?>
        <?php include("cartoon-body.php"); ?>

        <?php //include("cartoon-share.php"); ?>
        <?php include("cartoon-navigation.php"); ?>

        <div class="h2-contact">
            <img class="h2-contact-kid" src="https://assets.madraset-elshamamsa.com/images/home/v2/cast-bishoy.webp?v=1" alt="" loading="lazy">
            <?php include("cartoon-contact.php"); ?>
        </div>
        <?php include $_SERVER['DOCUMENT_ROOT'] . "/trophies/cartoon.html"; ?>
    </main>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/common/library-v2-footer.php'; ?>

    <?php include("cartoon-scripts.php"); ?>
    <!-- End scripts / includes -->

</body> <!-- Body end -->

</html>