<!-- Print the monasba and title of the La7n -->
<?php
// If the data of the la7n is not passed
if (!isset($monasba))
    // Cannot proceed --> redirect to maktabet el al7an
    echo '<script> location.replace("http://madraset-elshamamsa.com/al7an/"); </script>';
?>

<!-- Start title and description -->
<section class="container card lv-hero mt-1 mb-2">
    <div class="divider-new">
        <h1 class="text-center mx-3 fw-light">ألحان <?php echo $monasba; ?></h1>
    </div>
    <div class="row">
        <div class="col-12 col-lg-10 offset-lg-1">
            <p class="lead fw-normal text-center">
                <?php if ($monasbaDescription)
                    echo $monasbaDescription; ?>
            </p>
        </div>
    </div>
    
    <!-- Start Gamification Progress Bar -->
    <?php if ($userLoggedIn == 1 && $totalMonasbaAl7an > 0): 
        $currentPercent = round(($user7efzMonasba / $totalMonasbaAl7an) * 100);
        // Color based on current percent inspired by learn.php
        $progressColorClass = "bg-success";
        if ($currentPercent < 10) {
            $progressColorClass = "bg-danger";
        } else if ($currentPercent < 25) {
            $progressColorClass = "bg-warning";
        } else if ($currentPercent < 50) {
            $progressColorClass = "bg-info";
        } else if ($currentPercent < 75) {
            $progressColorClass = "bg-primary";
        }
    ?>
    <div class="row mb-4">
        <div class="col-12 col-md-8 offset-md-2">
            <div class="d-flex justify-content-between mb-1">
                <span class="small text-muted fw-bold">الألحان المحفوظة</span>
                <span class="small text-muted fw-bold"><?php echo $user7efzMonasba . " / " . $totalMonasbaAl7an; ?></span>
            </div>
            <div class="progress rounded" style="height: 10px;">
                <div class="progress-bar <?php echo $progressColorClass; ?>" role="progressbar" style="width: <?php echo $currentPercent; ?>%;" aria-valuenow="<?php echo $currentPercent; ?>" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    <!-- End Gamification Progress Bar -->

    <!-- Start categories search -->
    <ul class="nav md-pills pills-primary d-flex justify-content-center text-center" role="tablist">
        <?php while ($rowEntry = $resultCategory->fetch_assoc()) {
            echo '
                            <li class="nav-item">
                                <a class="nav-link text-reset chip" href="https://madraset-elshamamsa.com/al7an/'.$rowEntry["subCatId"].'.php">
                                ' . $rowEntry["SubCategory"] . '</a>
                            </li>
                            ';
        }
        ?>
    </ul>
    <!-- End categories search -->
    <!-- Start Promo Section -->
    <?php require("learn/learn-promo.php"); ?>
    <!-- End Promo Section -->
    <?php
    $catFileName = basename($_SERVER['REQUEST_URI'], '?' . $_SERVER['QUERY_STRING']);
    $ext = pathinfo($catFileName, PATHINFO_EXTENSION);
    $catName = basename($catFileName,".".$ext);
    $catName = strtolower($catName);
    ?>
    <!-- Start Promo Section -->
    <div class="alert alert-warning container text-large text-center rounded" role="alert">
        <i class="fab fa-soundcloud fa-lg me-2"></i>
        تقدر تسمع playlist ألحان المناسبة على
        <a href="https://soundcloud.com/shamamsa-mef/sets/al7an-<?php echo $catName; ?>" class="alert-link">
            قناة المدرسة على SoundCloud
        </a>
    </div>
    <!-- End Promo Section -->

</section>
<!-- End title and description -->