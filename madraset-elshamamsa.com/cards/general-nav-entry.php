<?php
$showLibBadge = $showLibBadge ?? false;

echo '
        <div class="col py-3 px-3 card" style="max-width: 400px;">';
if ($showLibBadge == true)
    echo '<span class="badge bg-ma3loma-dark h2 mx-auto">#معلومات</span>';
echo '
            <div class="rounded text-center position-relative">
                <img data-lazysrc="' . $rowEntry["imageURL"] . '" class="img-fluid card-img-top" alt="">
            </div>';

if ($rowEntry["Category"] == "معلومة تاريخية")
    $currentColor = "bg-tari5";
else if ($rowEntry["Category"] == "معلومة كتابية")
    $currentColor = "badge-primary";
else if ($rowEntry["Category"] == "معلومة كنسية")
    $currentColor = "bg-taqs-dark";
else
    $currentColor = "bg-ma3loma-dark";

echo '
            <div class="card-body">
                <h6><span class="badge badge-pill ' . $currentColor . '"># ' . $rowEntry["Category"] . '</span></h6>
                <h5 class="card-title">' . $rowEntry["Ma3lomaTitle"] . '</h5>';
echo '
                <p class="card-text fw-light">' . $rowEntry["Summary"] . '</p>
            </div>
            <div class="card-footer border-top-0">
                <a class="btn btn-warning bg-ma3loma-light bg-gradient btn-rounded btn-lg btn-block lift-landkit" href="' . $rowEntry["URL"] . '">التفاصيل</a>
            </div>
        </div>
';

?>