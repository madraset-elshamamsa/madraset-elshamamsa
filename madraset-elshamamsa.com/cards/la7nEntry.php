<?php
$comingFromTaqsLib = $comingFromTaqsLib ?? false;
$learntDorosResult = $learntDorosResult ?? null;

if ($rowEntry["toPublish"] > 0) {
    echo '
        <div class="row align-items-center">';
    if (!isset($isFromGloablSearchLib) || !$isFromGloablSearchLib) {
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
            <div class="col-md-8">
            <div class = "d-flex justify-content-between">';
    echo '
            <h6><a class="badge badge-pill ';
    // Category scripts
    // Badge class
    // https://mdbootstrap.com/docs/jquery/components/badges/#pills
    if ($rowEntry["Monasba"] == "صوم الرسل" || $rowEntry["Monasba"] == "عيد النيروز")
        echo "badge-info";
    else if ($rowEntry["Monasba"] == "التسبحة" || $rowEntry["Monasba"] == "كيهك")
        echo "badge-success";
    else if ($rowEntry["Monasba"] == "عيد الميلاد" || $rowEntry["Monasba"] == "عيد الغطاس" || $rowEntry["Monasba"] == "الميلاد و الغطاس")
        echo "badge-light";
    else if ($rowEntry["Monasba"] == "الصوم الكبير")
        echo "badge-danger";
    else if ($rowEntry["Monasba"] == "القداس" || $rowEntry["Monasba"] == "رفع بخور باكر و عشية")
        echo "badge-dark";
    else if ($rowEntry["Monasba"] == "الخمسين المقدسة")
        echo "badge-secondary";
    else if ($rowEntry["Monasba"] == "صوم العدرا" || $rowEntry["Monasba"] == "المناسبات")
        echo "badge-warning";
    else if ($rowEntry["Monasba"] == "أسبوع الآلام")
        echo "badge-primary";
    // Other colors: cyan, light-blue, indigo, purpleو orange, badge-success, pink
    echo '" onclick="searchTable(\'' . $rowEntry["Monasba"] . '\');"># ' . $rowEntry["Monasba"] . '</a></h6>';

    $MostawaSo3obetElLa7n = $rowEntry['DifficultyLevel'];
    $CommentLevel = $MostawaSo3obetElLa7n;
    if ($MostawaSo3obetElLa7n == 1)
        $CommentLevel = 'سهل 😃';
    else if ($MostawaSo3obetElLa7n == 2)
        $CommentLevel = 'متوسط 😉';
    else if ($MostawaSo3obetElLa7n == 3)
        $CommentLevel = 'صعب 💪';
    else if ($MostawaSo3obetElLa7n == 4)
        $CommentLevel = 'صعب جداً 🎓';

    echo '<h6 class = "badge badge-pill bg-la7n-light fw-normal"># ' . $CommentLevel . '</a></h6>';

    echo '</div>';

    echo '
				<h4 class="mb-3">' . $rowEntry["La7nTitle"] . '</h4>';
    $la7nObject = json_decode($rowEntry["la7nText"]);
    $copticText = $la7nObject->{'la7nCoptic'} ?? [];
    $arabicText = $la7nObject->{'la7nArabic'} ?? [];
    echo '<p>' . mb_substr($arabicText[0] ?? '', 0, 50) . ' ...  </p>';
    if ($copticText != "") {
        echo '<p class="coptic-text text-start">' . mb_substr($copticText[0] ?? '', 0, 50) . '  ...  </p>';
    }

    echo '
                <div class = "d-flex justify-content-between">
                    <div class="small text-la7n mb-3"><i class="fas fa-clock me-1"></i>' . $rowEntry["SubCategory"] . '</div>
                        <p class="fw-light text-end small">';

    if ($learntDorosResult) {
        $knowsDars = 0;
        if ($userLoggedIn == 1) {
            foreach ($learntDorosResult as $id) {
                if ($id == $rowEntry["La7nID"]) {
                    $knowsDars = 1;
                    break;
                }
            }
        }
    }
    if ($learntDorosResult) {
        if ($knowsDars == 1) {
            echo '<span class="text-la7n"><i class="fas fa-square-check ms-2"></i></span>';
        }
    }

    $socialObjectC = json_decode($rowEntry["la7nSocial"]);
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
    echo '  </p>
                    </div>
                    <a class="btn btn-secondary bg-al7an bg-gradient btn-rounded btn-lg btn-block lift-landkit" href="' . $rowEntry["URL"] . '">التفاصيل</a>
            </div>
        </div>';
}
?>