<?php
$showLibBadge = $showLibBadge ?? false;

echo '
        <div class="col py-3 px-3 card" style="max-width: 400px;">';
if ($showLibBadge == true)
    echo '<span class="badge bg-al7an h2 mx-auto">#تأملات_ألحان</span>';
echo '
            <div class="rounded text-center position-relative">
                <img data-lazysrc="' . $rowEntry["imageURL"] . '" class="img-fluid card-img-top" alt="">
            </div>';
echo '
            <div class="card-body">';
echo '
            <h1 class="badge badge-pill h6 ';
// Category scripts
// Badge class
// https://mdbootstrap.com/docs/jquery/components/badges/#pills
if ($rowEntry["Category"] == "صوم الرسل" || $rowEntry["Category"] == "عيد النيروز")
    echo "badge-info";
else if ($rowEntry["Category"] == "التسبحة" || $rowEntry["Category"] == "كيهك")
    echo "badge-success";
else if ($rowEntry["Category"] == "عيد الميلاد" || $rowEntry["Category"] == "عيد الغطاس")
    echo "badge-light";
else if ($rowEntry["Category"] == "الصوم الكبير")
    echo "badge-danger";
else if ($rowEntry["Category"] == "القداس" || $rowEntry["Category"] == "رفع بخور")
    echo "badge-dark";
else if ($rowEntry["Category"] == "الخمسين المقدسة")
    echo "badge-secondary";
else if ($rowEntry["Category"] == "صوم العدرا" || $rowEntry["Category"] == "مناسبات تانية")
    echo "badge-warning";
else if ($rowEntry["Category"] == "أسبوع الآلام")
    echo "badge-primary";
// Other colors: cyan, light-blue, indigo, purpleو orange, badge-success, pink
echo '"># ' . $rowEntry["Category"] . '</h1>';
echo '
        <h5 class="card-title">' . $rowEntry["Ta2amolTitle"] . '</h5>';
echo '               <p class="card-text fw-light">' . $rowEntry["Summary"] . '</p>
            </div>
            <div class="card-footer border-top-0">
                <a class="btn btn-secondary bg-al7an bg-gradient btn-rounded btn-lg btn-block lift-landkit" href="' . $rowEntry["URL"] . '">التفاصيل</a>
            </div>
        </div>';
?>