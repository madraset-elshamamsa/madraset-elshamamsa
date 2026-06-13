<?php
$isFromGloablSearchLib = $isFromGloablSearchLib ?? false;
$comingFromTaqsLib = $comingFromTaqsLib ?? false;

if ($rowEntry["toPublish"] > 0) {
    echo '
        <div class="row align-items-center">';
    if (!$isFromGloablSearchLib) {
        echo '
            <div class="col-md-4 mb-4">
                <div class="rounded text-center">';
        if ($comingFromTaqsLib)
            echo '<img data-lazysrc="' . $rowEntry["imageURL"] . '" class="img-fluid" alt="">';
        else
            echo '<img src="' . $rowEntry["imageURL"] . '" class="img-fluid" alt="">';
        echo '
                </div>
            </div>';
    }
    echo '
            <div class="col-md-8">';
    echo '
            <h6><a class="badge badge-pill ';
    // Category scripts
    // Badge class
    // https://mdbootstrap.com/docs/jquery/components/badges/#pills
    if ($rowEntry["Category"] == "صوم الرسل" || $rowEntry["Category"] == "عيد النيروز")
        echo "badge-info";
    else if ($rowEntry["Category"] == "التسبحة" || $rowEntry["Category"] == "كيهك")
        echo "badge-success";
    else if ($rowEntry["Category"] == "عيد الميلاد" || $rowEntry["Category"] == "عيد الغطاس")
        echo "badge-light";
    else if ($rowEntry["Category"] == "الصوم الكبير")
        echo "badge-danger";
    else if ($rowEntry["Category"] == "القداس" || $rowEntry["Category"] == "رفع بخور باكر و عشية")
        echo "badge-dark";
    else if ($rowEntry["Category"] == "الخمسين المقدسة")
        echo "badge-secondary";
    else if ($rowEntry["Category"] == "صوم العدرا" || $rowEntry["Category"] == "المناسبات")
        echo "badge-warning";
    else if ($rowEntry["Category"] == "أسبوع الآلام")
        echo "badge-primary";
    // Other colors: cyan, light-blue, indigo, purpleو orange, badge-success, pink
    echo '" onclick="searchTable(\'' . $rowEntry["Category"] . '\');"># ' . $rowEntry["Category"] . '</a></h6>';

    echo '
                <h4 class="mb-3">' . $rowEntry["Ta2amolTitle"] . '</h4>
                <p class="lead"><i class="fas fa-lightbulb text-warning me-2"></i>' . $rowEntry["Summary"] . '</p>';
    echo '<p class="fw-light text-end small">';
    $socialObjectC = json_decode($rowEntry["ta2amolSocial"] ?? '');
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
    $socialObjectC = json_decode($rowEntry["ta2amolCounters"] ?? '');
    $nbViewsC = $socialObjectC->{'nbViews'} ?? 0;
    if ($nbViewsC > 0)
        echo '<span class="text-secondary"><i class="fas fa-book-reader me-1 ms-2"></i>' . $nbViewsC . '</span>';
    echo '</p>
                <a class="btn btn-secondary bg-al7an bg-gradient btn-rounded btn-lg btn-block lift-landkit" href="' . $rowEntry["URL"] . '">التفاصيل</a>
            </div>
        </div>';
}
?>