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
        <div class="row align-items-center">';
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
            <div class="col-md-8">';
    echo '
                <div class="d-flex justify-content-between align-items-center">';
    echo '
                    <h6><a class="badge badge-pill bg-ketab-dark" onclick="searchTable(\'' . $rowEntry["Category"] . '\');"># ' . $rowEntry["Category"] . '</a></h6>';
    echo '          <div class="d-flex flex-wrap">';
    $authorsObject = json_decode($rowEntry["KetabAuthor"]);
    $authorsText = $authorsObject->{'author'};
    for ($loopCounter = 0; $loopCounter < sizeof($authorsText); $loopCounter++) {
        echo '
                        <h6><a class="badge badge-pill badge-success mx-1" onclick="searchTable(\'' . $authorsText[$loopCounter] . '\');"><i class="fas fa-pen me-2"></i>' . $authorsText[$loopCounter] . '</a></h6>
                    ';
    }
    echo '
                    </div>
                </div>';

    echo '      <h4 class="mb-3">' . $rowEntry["KetabTitle"] . '</h4>';

    echo '
                <p class="lead">' . $rowEntry["Summary"] . '</p>';
    echo '<p class="fw-light text-end small">';
    $socialObjectC = $decodeCounterJson($rowEntry["ketabSocial"] ?? null);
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
    $socialObjectC = $decodeCounterJson($rowEntry["ketabCounters"] ?? null);
    $nbViewsC = $socialObjectC->{'nbViews'} ?? 0;
    if ($nbViewsC > 0)
        echo '<span class="text-secondary"><i class="fas fa-book-reader me-1 ms-2"></i>' . $nbViewsC . '</span>';
    echo '</p>
                <a class="btn btn-success bg-gradient btn-rounded btn-lg btn-block lift-landkit" href="' . $rowEntry["URL"] . '">التفاصيل</a>
            </div>
        </div>';
}
?>