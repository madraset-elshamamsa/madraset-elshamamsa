<?php
$isFromGloablSearchLib = $isFromGloablSearchLib ?? false;
$comingFromTaqsLib = $comingFromTaqsLib ?? false;
$decodeCounterJson = static function ($json) {
    if (!is_string($json) || trim($json) === '') {
        return new stdClass();
    }

    $decoded = json_decode($json);
    return is_object($decoded) ? $decoded : new stdClass();
};

if ($rowEntry["ToPublish"] > 0) {
    echo '
        <div class="row align-items-center">';
    if (!$isFromGloablSearchLib) {
        echo '
            <div class="col-md-4 mb-4">
                <div class="rounded text-center">';
        if ($comingFromTaqsLib)
            echo '<img data-lazysrc="' . $rowEntry["ImageURL"] . '" class="img-fluid" alt="">';
        else
            echo '<img src="' . $rowEntry["ImageURL"] . '" class="img-fluid" alt="">';
        echo '
            </div>
        </div>';
    }
    echo '
        <div class="col-md-8">
            <div class = "d-flex justify-content-between align-items-center">';
    if ($rowEntry["Category"] == "مقال")
        $currentColor = "badge-primary";
    else if ($rowEntry["Category"] == "معلومة سريعة")
        $currentColor = "badge-info";
    else if ($rowEntry["Category"] == "طقس القداس")
        $currentColor = "badge-success";
    else if ($rowEntry["Category"] == "خاص بالشمامسة")
        $currentColor = "badge-secondary";
    else if ($rowEntry["Category"] == "الأعياد و الأصوام")
        $currentColor = "badge-dark";
    else if ($rowEntry["Category"] == "أسرار الكنيسة")
        $currentColor = "badge-danger";
    else
        $currentColor = "badge-warning";

    echo '
                <h4 class="mb-3">' . $rowEntry["Title"] . '</h4>
                <h6><span class="badge badge-pill ' . $currentColor . '"># ' . $rowEntry["Category"] . '</span></h6>
            </div>
                <p class="lead">' . $rowEntry["Summary"] . '</p>';

    echo '<p class="fw-light text-end small">';
    $socialObjectC = $decodeCounterJson($rowEntry["Social"] ?? null);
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
    $socialObjectC = $decodeCounterJson($rowEntry["Counters"] ?? null);
    $nbViewsC = $socialObjectC->{'nbViews'} ?? 0;
    if ($nbViewsC > 0)
        echo '<span class="text-secondary"><i class="fas fa-book-reader me-1 ms-2"></i>' . $nbViewsC . '</span>';
    echo '</p>
                <a class="btn btn-secondary bg-taqs-dark bg-gradient btn-rounded btn-lg btn-block lift-landkit" href="' . $rowEntry["URL"] . '">التفاصيل</a>
            </div>
        </div>';
}
?>