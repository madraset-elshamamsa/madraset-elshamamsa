<?php
if (!isset($monasba))
    echo '<script> location.replace("http://madraset-elshamamsa.com/al7an/"); </script>';
?>

<!-- Start title and description -->
<section class="container card mt-1" style="position: sticky; top: 95px; background: white; z-index: 1000;">
    <div class="bg-light d-flex justify-content-between align-items-center py-1">
        <button class="btn btn-xl btn-secondary bg-la7n-dark" type="button" data-bs-toggle="offcanvas"
            data-bs-target="#pageNav" aria-controls="pageNav">
            <i class="mx-1 fas fa-lg fa-bars"></i>
        </button>
        <div>
            <div class="text-center">
                <div class="badge badge-pill bg-la7n-dark">
                    #<?php echo $monasba; ?>
                </div>
            </div>
            <div class="divider-new mt-1 mb-1">
                <h1 class="text-center mx-3 fw-light"><?php echo $monasbaSubCategory; ?></h1>
            </div>
        </div>
        <button class="btn btn-xl btn-secondary bg-la7n-dark" type="button" data-bs-toggle="offcanvas"
            data-bs-target="#pageNavSubCat" aria-controls="pageNavSubCat">
            <i class="mx-1 fas fa-lg fa-signs-post"></i>
        </button>
        <!--
        <button class="btn btn-xl btn-outline-primary" type="button" onclick="" aria-label="Settings">
            <i class="mx-1 fas fa-lg fa-gear"></i></button>
        -->
    </div>
</section>
<div class="container card mb-2">
    <?php require $_SERVER['DOCUMENT_ROOT'] . "/al7an/la7nGeneration/la7n-settings-menu.php"; ?>
</div>
<!-- End title and description -->