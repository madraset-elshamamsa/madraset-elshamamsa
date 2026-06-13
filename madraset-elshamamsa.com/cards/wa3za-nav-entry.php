<?php
$showLibBadge = $showLibBadge ?? false;

echo '
        <div class="col py-3 px-3 card" style="max-width: 400px;">';
if ($showLibBadge == true)
    echo '<span class="badge bg-wa3za h2 mx-auto">#وعظات</span>';
echo '
            <div class="rounded text-center position-relative">
                <img data-lazysrc="' . $rowEntry["imageURL"] . '" class="img-fluid card-img-top" alt="">
            </div>';
echo '
                <div class="card-body">
                    <h6 class="small badge badge-pill ';
// Category scripts
// Badge class
// https://mdbootstrap.com/docs/jquery/components/badges/#pills
if ($rowEntry["Category"] == "درس كتاب")
    echo "badge-primary";
else if ($rowEntry["Category"] == "تأمل")
    echo "badge-info";
else if ($rowEntry["Category"] == "موضوع عملي")
    echo "badge-warning";
else if ($rowEntry["Category"] == "كنسيات")
    echo "badge-success";
else if ($rowEntry["Category"] == "عقيدة")
    echo "badge-dark";
// Other colors: cyan, light-blue, indigo, purpleو orange, badge-success, pink
echo '"># ' . $rowEntry["Category"] . '</h6>';
echo '
                        <h6 class="small badge badge-pill badge-danger"><i class="fas fa-microphone me-2"></i>' . $rowEntry["Wa3ez"] . '</h6>';
echo '
                    <h5 class="card-title">' . $rowEntry["Wa3zaTitle"] . '</h5>
                    <p class="card-text fw-light">' . $rowEntry["Summary"] . '</p>
                </div>
                <div class="card-footer border-top-0">
                    <a class="btn btn-danger bg-wa3za bg-gradient btn-rounded btn-lg btn-block lift-landkit" href="' . $rowEntry["URL"] . '">التفاصيل</a>
                </div>
            </div>
';

?>