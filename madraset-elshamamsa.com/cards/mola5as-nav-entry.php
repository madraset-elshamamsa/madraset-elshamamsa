<?php
$showLibBadge = $showLibBadge ?? false;

echo '
        <div class="col py-3 px-3 card" style="max-width: 400px;">';
if ($showLibBadge == true)
    echo '<span class="badge bg-ketab-dark h2 mx-auto">#كتب_تأملات</span>';
echo '
                <div class="rounded text-center position-relative">
                    <img data-lazysrc="' . $rowEntry["imageURL"] . '" class="img-fluid card-img-top" alt="">
                </div>';
echo '
                <div class="card-body">
                    <h5 class="card-title">' . $rowEntry["KetabTitle"] . '</h5>
                    <h6 class="small badge badge-pill bg-ketab-dark"># ' . $rowEntry["Category"] . '</h6>';
$authorsObject = json_decode($rowEntry["KetabAuthor"]);
$authorsText = $authorsObject->{'author'};
for ($loopCounter = 0; $loopCounter < sizeof($authorsText); $loopCounter++) {
    if ($loopCounter > 0)
        echo ' - ';
    echo '
    <h6 class="small badge badge-pill badge-success"><i class="fas fa-pen me-2"></i>' . $authorsText[$loopCounter] . '</h6>';
}

echo '               <p class="card-text fw-light">' . $rowEntry["Summary"] . '</p>
                </div>
                <div class="card-footer border-top-0">
                    <a class="btn btn-success bg-gradient btn-rounded btn-lg btn-block lift-landkit" href="' . $rowEntry["URL"] . '">التفاصيل</a>
                </div>
            </div>';

?>