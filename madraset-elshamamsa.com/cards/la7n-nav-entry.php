<?php
$showLibBadge = $showLibBadge ?? false;

// Display vertical column
echo '
        <div class="col py-3 px-3 card" style="max-width: 400px;">';
if ($showLibBadge == true)
    echo '<span class="badge bg-al7an h2 mx-auto">#ألحان</span>';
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
if ($rowEntry["Monasba"] == "صوم الرسل" || $rowEntry["Monasba"] == "عيد النيروز")
    echo "badge-info";
else if ($rowEntry["Monasba"] == "التسبحة" || $rowEntry["Monasba"] == "كيهك")
    echo "badge-success";
else if ($rowEntry["Monasba"] == "عيد الميلاد" || $rowEntry["Monasba"] == "عيد الغطاس" || $rowEntry["Monasba"] == "الميلاد و الغطاس")
    echo "badge-light";
else if ($rowEntry["Monasba"] == "الصوم الكبير")
    echo "badge-danger";
else if ($rowEntry["Monasba"] == "القداس" || $rowEntry["Monasba"] == "رفع بخور باكر و عشية")
    echo "badge-dark";
else if ($rowEntry["Monasba"] == "الخمسين المقدسة")
    echo "badge-secondary";
else if ($rowEntry["Monasba"] == "صوم العدرا" || $rowEntry["Monasba"] == "المناسبات")
    echo "badge-warning";
else if ($rowEntry["Monasba"] == "أسبوع الآلام")
    echo "badge-primary";
// Other colors: cyan, light-blue, indigo, purpleو orange, badge-success, pink
echo '"># ' . $rowEntry["Monasba"] . '</h1>';
echo '
        <h5 class="card-title">' . $rowEntry["La7nTitle"] . '</h5>';
$la7nObject = json_decode($rowEntry["la7nText"]);
$arabicText = $la7nObject->{'la7nArabic'};
echo '
            <p class="card-text fw-light">' . mb_substr($arabicText[0], 0, 50) . '</p>
        </div>
        <div class="card-footer">
            <a class="btn btn-secondary bg-al7an bg-gradient btn-rounded btn-lg btn-block lift-landkit" href="' . $rowEntry["URL"] . '">التفاصيل</a>
        </div>
    </div>
                ';
?>