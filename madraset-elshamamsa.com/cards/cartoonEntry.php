<?php
$isFromGloablSearchLib = $isFromGloablSearchLib ?? false;
$comingFromArticlesLib = $comingFromArticlesLib ?? false;
$showRecentCartoon = $showRecentCartoon ?? false;
$decodeCounterJson = static function ($json) {
    if (!is_string($json) || trim($json) === '') {
        return new stdClass();
    }

    $decoded = json_decode($json);
    return is_object($decoded) ? $decoded : new stdClass();
};

if ($rowEntry["toPublish"] > 0) {
    if ($rowEntry["gifVideoURL"] != "")
        $gifVideoPath = "https://assets.madraset-elshamamsa.com/videos/articles/Cartoon/" . $rowEntry["gifVideoURL"];
    else
        $gifVideoPath = "";

    echo '
        <article class="row align-items-center">';
    if (!$isFromGloablSearchLib) {
        echo '
            <div class="col-md-4 mb-4">';
        if ($showRecentCartoon && $showRecentCartoon == true)
            //echo '<span class="badge bg-success-soft h6"><i>جديد</i></span>';
            echo '
                <div id="newBadge" class="col-12" style="height: 0;">

              <!-- Badge -->
              <span class="badge rounded-pill bg-danger badge-float badge-float-inside">
                <span class="h6"><i>جديد</i></span>
              </span>

            </div>';

        echo '
                <div class="rounded text-center position-relative">
                ';
        if ($gifVideoPath != "" /*&& $startUsingVideo == 1*/) {
            echo '
                    <video autoplay playsinline muted loop poster="' . $rowEntry["posterURL"] . '" class="img-fluid d-block">
                        <source src="' . $gifVideoPath . '" type="video/mp4">
                    </video>
                ';
        } else {
            if ($comingFromArticlesLib)
                echo '<img data-lazysrc="' . $rowEntry["posterURL"] . '" class="img-fluid d-block" alt="">';
            else
                echo '<img src="' . $rowEntry["posterURL"] . '" class="img-fluid d-block" alt="">';
        }
        echo '
                    <!-- Shape -->
                    <div class="d-none d-md-inline shape shape-left shape-fluid-y svg-shim text-white">
                        <svg viewBox="0 0 112 690" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0 0h62.759v172C38.62 384 112 517 112 517v173H0V0z" fill="currentColor"></path>
                        </svg>
                    </div>
                    <!-- Shape -->
                    <div class="d-inline d-md-none shape shape-bottom shape-fluid-x text-white">
                        <svg viewBox="0 0 2880 56" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M720 28H0v28h2880V28h-720S1874 0 1440 0 720 28 720 28z" fill="currentColor"></path>
                        </svg>
                    </div>
                </div>
            </div> ';
    }
    echo '
            <div class="col-md-8">
                <div class = "d-flex justify-content-between align-items-center">
                    <h4 class="mb-2 font-weight-bold">' . $rowEntry["CartoonTitle"] . '</h4>';
    if ($rowEntry["Shahed"] != "")
        echo '
                    <span class="badge badge-pill bg-cartoon-dark h6">📖 ' . $rowEntry["Shahed"] . '</span>
            ';
    echo '
                </div>
                <p class="lead">' . $rowEntry["CartoonSummary"] . '</p>';
    echo '<p class="fw-light text-end small">';
    $socialObjectC = $decodeCounterJson($rowEntry["SocialCounters"] ?? null);
    $nbLikesC = $socialObjectC->{'nbLikes'} ?? 0;
    if ($nbLikesC > 0)
        echo '<span class="text-warning"><i class="fas fa-star me-1 ms-2"></i>' . $nbLikesC . '</span>';
    $nbWhatsappC = $socialObjectC->{'nbWhatsapp'} ?? 0;
    if ($nbWhatsappC > 0)
        echo '<span class="text-success"><i class="fab fa-whatsapp me-1 ms-2"></i>' . $nbWhatsappC . '</span>';
    $nbFbC = $socialObjectC->{'nbFb'} ?? 0;
    if ($nbFbC > 0)
        echo '<span class="text-primary"><i class="fab fa-facebook me-1 ms-2"></i>' . $nbFbC . '</span>';
    $nbTwitterC = $socialObjectC->{'nbTwitter'} ?? 0;
    if ($nbTwitterC > 0)
        echo '<span class="text-dark"><i class="fab fa-x-twitter me-1 ms-2"></i>' . $nbTwitterC . '</span>';
    $nbDownloadC = $socialObjectC->{'nbDownload'} ?? 0;
    if ($nbDownloadC > 0)
        echo '<span class="text-info"><i class="fas fa-download me-1 ms-2"></i>' . $nbDownloadC . '</span>';
    $socialObjectC = $decodeCounterJson($rowEntry["cartoonCounters"] ?? null);
    $nbViewsC = $socialObjectC->{'nbViews'} ?? 0;
    if ($nbViewsC > 0)
        echo '<span class="text-secondary"><i class="fas fa-book-reader me-1 ms-2"></i>' . $nbViewsC . '</span>';
    echo '</p>
                <a class="btn btn-warning bg-cartoon-light bg-gradient btn-rounded btn-lg btn-block lift-landkit" href="' . $rowEntry["URL"] . '">التفاصيل</a>
            </div>
        </div>';
}
?>