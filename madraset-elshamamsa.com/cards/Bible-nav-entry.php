<?php
$showLibBadge = $showLibBadge ?? false;

echo '
        <div class="col py-3 px-3 card" style="max-width: 400px;">';
if ($showLibBadge == true)
    echo '<span class="badge badge-primary h2 mx-auto">#كتاب_مقدس</span>';
if ($rowEntry["thumbnailURL"] == "") {
    $cardObject = json_decode($rowEntry["sefrCard"]);
    $pictureSefr = $cardObject->{'Picture'};
} else {
    $pictureSefr = $rowEntry["thumbnailURL"];
}
$mola5asObject = json_decode($rowEntry["Summary"]);
$mola5as = $mola5asObject->{'Mola5as'};

echo '
            <div class="rounded text-center position-relative">
                <img data-lazysrc="' . $pictureSefr . '" class="img-fluid card-img-top" alt="">
            </div>';
echo '
            <div class="card-body">
                <span class="badge badge-pill badge-primary h6">' . $rowEntry["Category"] . '</span>
                <h1 class="card-title h5">' . $rowEntry["Title"] . '</h1>';
echo '          <p class="card-text">' . $mola5as . '</p>
            </div>
            <div class="card-footer">
                <a class="btn btn-primary bg-gradient btn-rounded btn-lg btn-block lift-landkit" href="' . $rowEntry["URL"] . '">التفاصيل</a>
            </div>
        </div>';

?>