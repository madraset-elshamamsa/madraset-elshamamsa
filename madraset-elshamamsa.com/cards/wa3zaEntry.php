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
    <div class="d-flex justify-content-between">
    <h6><a class="badge badge-pill ';
    // Category scripts
    // Badge class
    // https://mdbootstrap.com/docs/jquery/components/badges/#pills
    if ($rowEntry["Category"] == "درس كتاب")
        echo "badge-primary";
    else if ($rowEntry["Category"] == "تأمل")
        echo "badge-info";
    else if ($rowEntry["Category"] == "موضوع عملي")
        echo "badge-warning";
    else if ($rowEntry["Category"] == "كنسيات")
        echo "badge-success";
    else if ($rowEntry["Category"] == "عقيدة")
        echo "badge-dark";
    // Other colors: cyan, light-blue, indigo, purpleو orange, badge-success, pink
    echo '" onclick="searchTable(\'' . $rowEntry["Category"] . '\');"># ' . $rowEntry["Category"] . '</a></h6>';

    echo '
        <h6><a class="badge badge-pill badge-danger " onclick="searchTable(\'' . $rowEntry["Wa3ez"] . '\');"><i class="fas fa-microphone me-2"></i>' . $rowEntry["Wa3ez"] . '</a></h6>';
    echo '
    </div>
        <h4 class="mb-3">' . $rowEntry["Wa3zaTitle"] . '</h4>
                <p class="lead">' . $rowEntry["Summary"] . '</p>';
    echo '<p class="fw-light text-end small">';
    $socialObjectC = $decodeCounterJson($rowEntry["wa3zaSocial"] ?? null);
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
    $socialObjectC = $decodeCounterJson($rowEntry["wa3zaCounters"] ?? null);
    $nbListensC = $socialObjectC->{'nbListens'} ?? 0;
    if ($nbListensC > 0)
        echo '<span class="text-danger"><i class="fas fa-headphones me-1 ms-2"></i>' . $nbListensC . '</span>';
    $nbViewsC = $socialObjectC->{'nbViews'} ?? 0;
    if ($nbViewsC > 0)
        echo '<span class="text-secondary"><i class="fas fa-book-reader me-1 ms-2"></i>' . $nbViewsC . '</span>';
    echo '</p>
                <a class="btn btn-danger bg-wa3za bg-gradient btn-rounded btn-lg btn-block lift-landkit" href="' . $rowEntry["URL"] . '">التفاصيل</a>
            </div>
        </div>';
}
?>