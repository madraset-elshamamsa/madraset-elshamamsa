<?php
$isFromGloablSearchLib = $isFromGloablSearchLib ?? false;
$comingFromArticlesLib = $comingFromArticlesLib ?? false;
$decodeCounterJson = static function ($json) {
    if (!is_string($json) || trim($json) === '') {
        return new stdClass();
    }

    $decoded = json_decode($json);
    return is_object($decoded) ? $decoded : new stdClass();
};

if ($rowEntry["toPublish"] > 0) {
    echo '
        <article class="row align-items-center">';
    if (!$isFromGloablSearchLib) {
        echo '
            <div class="col-md-4 mb-4">
                <div class="rounded text-center">';
        if ($comingFromArticlesLib)
            echo '<img data-lazysrc="' . $rowEntry["imageURL"] . '" class="img-fluid" alt="">';
        else
            echo '<img src="' . $rowEntry["imageURL"] . '" class="img-fluid" alt="">';
        echo '
                </div>
            </div> ';
    }
    echo '
        <div class="col-md-8">
            <div class = "d-flex justify-content-between align-items-center">';
    if ($rowEntry["Category"] == "معلومة تاريخية")
        $currentColor = "bg-tari5";
    else if ($rowEntry["Category"] == "معلومة كتابية")
        $currentColor = "badge-primary";
    else if ($rowEntry["Category"] == "معلومة كنسية")
        $currentColor = "bg-taqs-dark";
    else
        $currentColor = "bg-ma3loma-dark";

    echo '
                <h4 class="mb-3">' . $rowEntry["Ma3lomaTitle"] . '</h4>
                <h6><span class="badge badge-pill ' . $currentColor . '"># ' . $rowEntry["Category"] . '</span></h6>
            </div>
                <p class="lead">' . $rowEntry["Summary"] . '</p>';
    echo '<p class="fw-light text-end small">';
    $socialObjectC = $decodeCounterJson($rowEntry["ma3lomaSocial"] ?? null);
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
    $socialObjectC = $decodeCounterJson($rowEntry["ma3lomaCounters"] ?? null);
    $nbViewsC = $socialObjectC->{'nbViews'} ?? 0;
    if ($nbViewsC > 0)
        echo '<span class="text-secondary"><i class="fas fa-book-reader me-1 ms-2"></i>' . $nbViewsC . '</span>';
    echo '</p>
                <a class="btn btn-warning bg-ma3loma-light bg-gradient btn-rounded btn-lg btn-block lift-landkit" href="' . $rowEntry["URL"] . '">التفاصيل</a>
            </div>
        </div>
        </article>';
}
?>