<?php
$isFromGloablSearchLib = $isFromGloablSearchLib ?? false;
$comingFromArticlesLib = $comingFromArticlesLib ?? false;
$learntDorosResult = $learntDorosResult ?? null;

if ($rowEntry["toPublish"] > 0) {
    echo '<div class="row align-items-center">';
    if (!$isFromGloablSearchLib) {
        echo '
            <div class="col-md-4 mb-4">
                <div class="rounded text-center">';
        if ($comingFromArticlesLib)
            echo '<img data-lazysrc="' . $rowEntry["imageURL"] . '" class="img-fluid" alt="">';
        else
            echo '
                    <img src="' . $rowEntry["imageURL"] . '" class="img-fluid" alt="">';
        echo '
                </div>
            </div> ';
    }
    echo '
            <div class="col-md-8">
                <div class = "d-flex justify-content-between align-items-center">';
    $levelArray = array("المستوى الأساسي", "المستوى المتوسط", "المستوى المتقدّم");
    $colorArray = array("bg-success", "bg-primary", "bg-danger");
    $currentLevel = $levelArray[$rowEntry["DifficultyLevel"] - 1];
    $currentColor = $colorArray[$rowEntry["DifficultyLevel"] - 1];
    echo '

                    <h4 class="mb-3">' . $rowEntry["DarsTitle"] . '</h4>
                    <h6><span class="badge badge-pill ' . $currentColor . ' fw-normal p-2 h4"># ' . $currentLevel . '</span></h6>
                </div>
                <p class="lead">' . $rowEntry["DarsHeadline"] . '</p>';

    if ($learntDorosResult) {
        $knowsDars = 0;
        if ($userLoggedIn == 1) {
            foreach ($learntDorosResult as $id) {
                if ($id == $rowEntry["DarsID"]) {
                    $knowsDars = 1;
                    break;
                }
            }
        }
    }
    echo '
                <div class="d-flex justify-content-between">
                    <div>';
    if ($learntDorosResult) {
        if ($knowsDars == 1) {
            echo '<span class="badge rounded-pill bg-success-soft mb-2">
                            <span class="h6">اتعلمته</span>
                        </span>';
        } else {
            echo '<span class="badge rounded-pill bg-danger-soft mb-2">
                            <span class="h6">ماتعلمتوش</span>
                        </span>';
        }
    }
    echo '
                    </div>
                    <p class="fw-light small">';
    $socialObjectC = json_decode($rowEntry["SocialCounters"] ?? '');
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
    $socialObjectC = json_decode($rowEntry["darsCounters"] ?? '');
    $nbViewsC = $socialObjectC->{'nbViews'} ?? 0;
    if ($nbViewsC > 0)
        echo '<span class="text-secondary"><i class="fas fa-book-reader me-1 ms-2"></i>' . $nbViewsC . '</span>';
    echo '</p>
                </div>
                <a class="btn btn-danger bg-coptic-dark bg-gradient btn-rounded btn-lg btn-block lift-landkit" href="' . $rowEntry["URL"] . '">التفاصيل</a>
            </div>
        </div>';
}
?>