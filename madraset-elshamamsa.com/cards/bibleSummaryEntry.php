<?php
$comingFromArticlesLib = $comingFromArticlesLib ?? false;

if ($rowEntry["toPublish"] > 0) {
    if ($rowEntry["thumbnailURL"] == "") {
        $cardObject = json_decode($rowEntry["sefrCard"]);
        $pictureSefr = $cardObject->{'Picture'};
    } else {
        $pictureSefr = $rowEntry["thumbnailURL"];
    }
    echo '<div class="row align-items-center">
            <div class="col-md-4 mb-4">
                <div class="rounded text-center">';
    if ($comingFromArticlesLib)
        echo '<img data-lazysrc="' . $pictureSefr . '" class="img-fluid" alt="">';
    else
        echo '<img src="' . $pictureSefr . '" class="img-fluid" alt="">';
    echo '
                </div>
            </div> ';
    echo '
            <div class="col-md-8">';
    $mola5asObject = json_decode($rowEntry["Summary"]);
    $she3ar = $mola5asObject->{'She3ar'};
    $mola5as = $mola5asObject->{'Mola5as'};
    echo '
                <div class = "d-flex justify-content-between align-items-center">
                    <h4 class="mb-2 fw-bold">' . $rowEntry["Title"] . '</h4>
                    <span class="badge badge-pill badge-primary h6">' . $rowEntry["Category"] . '</span>
                </div>
                <p class="lead">' . $mola5as . '</p>
                <div class = "d-md-flex justify-content-between">
                    <div class="small text-primary mb-3"><i class="fas fa-tag me-2"></i>' . $she3ar . '</div>
                    <p class="fw-light text-end small">';
    $socialObjectC = json_decode($rowEntry["Social"]);
    $nbLikesC = $socialObjectC->{'nbLikes'};
    if ($nbLikesC > 0)
        echo '<span class="text-warning"><i class="fas fa-star me-1 ms-2"></i>' . $nbLikesC . '</span>';
    $nbWhatsappC = $socialObjectC->{'nbWhatsapp'};
    if ($nbWhatsappC > 0)
        echo '<span class="text-success"><i class="fab fa-whatsapp me-1 ms-2"></i>' . $nbWhatsappC . '</span>';
    $nbFbC = $socialObjectC->{'nbFb'};
    if ($nbFbC > 0)
        echo '<span class="text-primary"><i class="fab fa-facebook me-1 ms-2"></i>' . $nbFbC . '</span>';
    $nbTwitterC = $socialObjectC->{'nbTwitter'};
    if ($nbTwitterC > 0)
        echo '<span class="text-dark"><i class="fab fa-x-twitter me-1 ms-2"></i>' . $nbTwitterC . '</span>';
    $nbDownloadC = $socialObjectC->{'nbDownload'};
    if ($nbDownloadC > 0)
        echo '<span class="text-info"><i class="fas fa-download me-1 ms-2"></i>' . $nbDownloadC . '</span>';
    $socialObjectC = json_decode($rowEntry["Counters"]);
    $nbViewsC = $socialObjectC->{'nbViews'};
    if ($nbViewsC > 0)
        echo '<span class="text-secondary"><i class="fas fa-book-reader me-1 ms-2"></i>' . $nbViewsC . '</span>';
    echo '</p>
                </div>
                <a class="btn btn-primary bg-gradient btn-rounded btn-lg btn-block lift-landkit" href="' . $rowEntry["URL"] . '">التفاصيل</a>
            </div>
        </div>
    </div>';
}
?>