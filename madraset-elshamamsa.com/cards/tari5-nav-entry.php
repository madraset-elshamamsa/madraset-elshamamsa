<?php
$showLibBadge = $showLibBadge ?? false;

echo '
        <div class="col py-3 px-3 card" style="max-width: 400px;">';
if ($showLibBadge == true)
    echo '<span class="badge bg-tari5-light h2 mx-auto">#تاريخ_كنيسة</span>';
echo '
            <div class="rounded text-center position-relative">
                <img data-lazysrc="' . $rowEntry["ImageURL"] . '" class="img-fluid card-img-top" alt="">
            </div>';
echo '
            <div class="card-body">
                <span class="badge badge-pill bg-tari5-dark h6">' . $rowEntry["Category"] . '</span>
                <h5 class="card-title">' . $rowEntry["Title"] . '</h5>';
echo '               <p class="card-text">' . $rowEntry["Summary"] . '</p>
            </div>
            <div class="card-footer">
                <a class="btn btn-dark bg-tari5-dark bg-gradient btn-rounded btn-lg btn-block lift-landkit" href="' . $rowEntry["URL"] . '">التفاصيل</a>
            </div>
        </div>';

?>