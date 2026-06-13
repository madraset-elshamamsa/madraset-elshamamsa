<?php
$showLibBadge = $showLibBadge ?? false;

echo '
        <div class="col py-3 px-3 card" style="max-width: 400px;">';
if ($showLibBadge == true)
    echo '<span class="badge bg-tari5 h2 mx-auto">#أقوال</span>';
echo '
            <div class="rounded text-center position-relative">
                <img data-lazysrc="' . $rowEntry["Sora"] . '" class="img-fluid card-img-top" alt="">
            </div>';
echo '
                <div class="card-body">
                    <h6 class="small badge badge-pill ';
// Category scripts
// Badge class
// https://mdbootstrap.com/docs/jquery/components/badges/#pills
if ($rowEntry["Category"] == "تأمل")
    echo 'badge-info bg-light ';
else if ($rowEntry["Category"] == "تسبيح")
    echo 'badge-success';
else if ($rowEntry["Category"] == "رجاء")
    echo 'badge-light bg-light ';
else if ($rowEntry["Category"] == "توبة")
    echo 'badge-danger';
else if ($rowEntry["Category"] == "خدمة")
    echo 'badge-dark';
else if ($rowEntry["Category"] == "تعليم")
    echo 'badge-secondary';
else if ($rowEntry["Category"] == "وصية")
    echo 'badge-warning';
else if ($rowEntry["Category"] == "صلاة")
    echo 'badge-primary';
// Other colors: cyan, light-blue, indigo, purpleو orange, badge-success, pink
echo '"># ' . $rowEntry["Category"] . '</h6>';
echo '
                    <h5 class="card-title"><i class="fas fa-quote-right me-2"></i>' . $rowEntry["Author"] . '</h5>
                    <p class="card-text fw-light">' . $rowEntry["QuoteText"] . '</p>
                </div>
                <div class="card-footer border-top-0">
                    <a class="btn btn-secondary bg-tari5 bg-gradient btn-rounded btn-lg btn-block lift-landkit" href="' . $rowEntry["URL"] . '">التفاصيل</a>
                </div>
            </div>
';
