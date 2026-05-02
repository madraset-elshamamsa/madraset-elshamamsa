<?php
        echo '
        <div class="col py-3 px-3 card" style="max-width: 400px;">';
if ($showLibBadge == true) echo '<span class="badge bg-taqs-dark h2 mx-auto">#طقس</span>';
echo '
            <div class="rounded text-center position-relative">
                <img data-lazysrc="' . $rowEntry["ImageURL"] . '" class="img-fluid card-img-top" alt="">
            </div>';


            if ($rowEntry["Category"] == "مقال") $currentColor = "badge-primary";
            else if ($rowEntry["Category"] == "معلومة سريعة") $currentColor = "badge-info";
            else if ($rowEntry["Category"] == "طقس القداس") $currentColor = "badge-success";
            else if ($rowEntry["Category"] == "خاص بالشمامسة") $currentColor = "badge-secondary";
            else if ($rowEntry["Category"] == "الأعياد و الأصوام") $currentColor = "badge-dark";
            else if ($rowEntry["Category"] == "أسرار الكنيسة") $currentColor = "badge-danger";
            else $currentColor = "badge-warning";
echo '
                <div class="card-body">
                    <h6><span class="badge badge-pill ' . $currentColor . '"># ' . $rowEntry["Category"] . '</span></h6>
                    <h5 class="card-title">' . $rowEntry["Title"] . '</h5>';
echo '
                    <p class="card-text fw-light">' . $rowEntry["Summary"] . '</p>
                </div>
                <div class="card-footer border-top-0">
                    <a class="btn btn-secondary bg-taqs-dark bg-gradient btn-rounded btn-lg btn-block lift-landkit" href="' . $rowEntry["URL"] . '">التفاصيل</a>
                </div>
            </div>
';

?>