<?php
$showLibBadge = $showLibBadge ?? false;

echo '
        <div class="col py-3 px-3 card" style="max-width: 400px;">';
if ($showLibBadge == true)
        echo '<span class="badge badge-info h2 mx-auto">#تأمل_على_آية</span>';
echo '
            <div class="rounded text-center position-relative">
                <img data-lazysrc="https://assets.madraset-elshamamsa.com/images/Verses/' . $rowEntry["Sora"] . '" class="img-fluid card-img-top" alt="">
            </div>';
echo '
            <div class="card-body">';
echo '
            <h1 class="badge badge-pill h6 ';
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

echo '"># ' . $rowEntry["Category"] . '</h1>
            <h1 class="card-title h5">' . $rowEntry["Shahed"] . '</h1>';
echo '               <p class="card-text fw-light text-info">' . $rowEntry["Aya"] . '</p>
            </div>
            <div class="card-footer border-top-0">
                <a class="btn btn-info bg-info bg-gradient btn-rounded btn-lg btn-block lift-landkit" href="https://madraset-elshamamsa.com/generateVerse.php?id=' . $rowEntry["ID"] . '">التفاصيل</a>
            </div>
        </div>';

?>