<?php
$showLibBadge = $showLibBadge ?? false;

        echo '
        <div class="col col-md-4 p-0">
        <div class="py-3 px-3 card">';
if ($showLibBadge == true) echo '<span class="badge bg-coptic h2 mx-auto">#قبطي</span>';
echo '
            <div class="rounded text-center position-relative">
                    <img data-lazysrc="' . $rowEntry["imageURL"] . '" class="img-fluid card-img-top" alt="">
                </div>';
echo '
                <div class="card-body">
                    <h5 class="card-title">' . $rowEntry["DarsTitle"] . '</h5>';
echo '
                    <p class="card-text fw-light">' . $rowEntry["DarsHeadline"] . '</p>
                </div>
                <div class="card-footer">
                    <a class="btn btn-dark bg-dark-blue btn-rounded btn-lg btn-block lift-landkit" href="' . $rowEntry["URL"] . '">التفاصيل</a>
                </div>
            </div>
            </div>
';

?>
