<?php
$isFromGloablSearchLib = $isFromGloablSearchLib ?? false;
$comingFromTaqsLib = $comingFromTaqsLib ?? false;

echo '<div class="row align-items-center">';
if (!$isFromGloablSearchLib) {
    echo '
    <div class="col-md-4 mb-4">
        <div class="rounded text-center">';
    if ($comingFromTaqsLib)
        echo '<img data-lazysrc="https://assets.madraset-elshamamsa.com/images/Verses/' . $rowVerse["Sora"] . '" class="img-fluid" alt="">';
    else
        echo '<img src="https://assets.madraset-elshamamsa.com/images/Verses/' . $rowVerse["Sora"] . '" class="img-fluid" alt="">';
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
if ($rowVerse["Category"] == "تأمل")
    echo 'badge-info bg-light ';
else if ($rowVerse["Category"] == "تسبيح")
    echo 'badge-success';
else if ($rowVerse["Category"] == "رجاء")
    echo 'badge-light bg-light ';
else if ($rowVerse["Category"] == "توبة")
    echo 'badge-danger';
else if ($rowVerse["Category"] == "خدمة")
    echo 'badge-dark';
else if ($rowVerse["Category"] == "تعليم")
    echo 'badge-secondary';
else if ($rowVerse["Category"] == "وصية")
    echo 'badge-warning';
else if ($rowVerse["Category"] == "صلاة")
    echo 'badge-primary';
// Other colors: cyan, light-blue, indigo, purpleو orange, badge-success, pink

echo '" onclick="searchTable(\'' . $rowVerse["Category"] . '\');"># ' . $rowVerse["Category"] . '</a></h6>
                <h4 class="mb-4">' . $rowVerse["Shahed"] . '</h4>
                <p class="text-info lead fw-bold">' . mb_substr($rowVerse["Aya"], 0, 100) . ' ... </p>
                <p><i class="fas fa-lightbulb text-warning me-2"></i>' . mb_substr(strip_tags(trim(preg_replace('/\s\s+/', ' ', $rowVerse['Ta2amol']))), 0, 150) . '... </p>';
//<p class="text-nav"><i class="fas fa-praying-hands me-2"></i>'.mb_substr(strip_tags(trim(preg_replace('/\s\s+/', ' ', $rowVerse['Sala']))),0,100).'... </p>
echo '<p class="fw-light text-end small">';
$socialObjectC = json_decode($rowVerse["Social"]);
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
echo '</p>
                <a class="btn btn-info bg-info bg-gradient btn-rounded btn-lg btn-block lift-landkit" href="https://madraset-elshamamsa.com/generateVerse.php?id=' . $rowVerse["ID"] . '">التفاصيل</a>
            </div>
        </div>';
?>