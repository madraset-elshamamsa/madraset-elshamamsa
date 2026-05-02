<?php require("subCategory-page-start.php"); ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<?php require("subCategory-page-head.php"); ?>
<!-- Head start for any subCategory -->

<body onload="initializePage();">
    <!-- Body start for any subCategory -->

    <header>
        <?php require $_SERVER['DOCUMENT_ROOT'] . "/common/top-navbar.php"; ?>
    </header>

    <main>
        <!-- Start breadcrumb -->
        <?php require $_SERVER['DOCUMENT_ROOT'] . "/common/breadcrumb.php"; ?>
        <!-- End breadcrumb -->
        <?php include $_SERVER['DOCUMENT_ROOT'] . "/common/announcement.php"; ?>

        <?php require("subCategory-header.php"); ?>

        <?php require("subCategory-sidebar.php"); ?>
        <?php require("subCategory-content.php"); ?>

        <?php require("subCategory-contact.php"); ?>
    </main>

    <div>
        <?php require $_SERVER['DOCUMENT_ROOT'] . "/common/footer.php"; ?>
    </div>

    <?php require("subCategory-scripts.php"); ?>
    <!-- End scripts / includes -->

</body>