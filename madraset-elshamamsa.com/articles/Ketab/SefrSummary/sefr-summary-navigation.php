<?php
if (!isset($sefrId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/bibleSummary.php"); </script>';
?>

<?php
$countNavVerse = mysqli_num_rows($resultNavigationVerse);
$countNavCartoon = mysqli_num_rows($resultNavigationCartoon);

if ($countNavVerse > 0 || $countNavCartoon > 0) // There are navigation options
{
    echo '
        <div class="container card p-0 d-print-none">
            <div class="accordion mb-3" id="ArticleNavigationSection">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingArticleNavigation">
                        <button data-mdb-collapse-init class="accordion-button" type="button" data-mdb-toggle="collapse" data-mdb-target="#collapseArticleNavigation" aria-expanded="true" aria-controls="collapseArticleNavigation">
                            <i class="fas fa-gift me-2"></i>
                            مواضيع متعلقة بالسفر
                        </button>
                    </h2>
                    <div id="collapseArticleNavigation" class="accordion-collapse collapse show" aria-labelledby="headingArticleNavigation" data-mdb-parent="#ArticleNavigationSection">
                        <div class="accordion-body accordion-Navigation">
            ';

    if ($countNavVerse > 0) {
        echo '<hr>
        <h1 class="mt-5 mb-3 h3"><i class="fas fa-praying-hands me-2"></i>تأملات على آيات السفر</h1>';
        echo '<div class="row row-cols-1 row-cols-md-3 gx-0 card-group">';
        $i = 0;
        while ($rowEntry = $resultNavigationVerse->fetch_assoc()) {
            // Display vertical column
            require($_SERVER['DOCUMENT_ROOT'] . "/cards/verse-nav-entry.php");

            $i++;
            if ($i == 3)
                break;
        }
        echo '</div>';
        if ($countNavVerse > 3) // There are similar mola5ast
        {
            echo '<a class="my-3 btn btn-info bg-info bg-gradient btn-rounded btn-lg btn-block lift-landkit" href="https://madraset-elshamamsa.com/verseOfTheDay.php?q=' . $cat . '">تأملات تانية</a>';
        }
    }
    if ($countNavCartoon > 0) {
        echo '<hr>
        <h1 class="mt-5 mb-3 h3"><i class="fas fa-video me-2"></i>كارتون على أحداث السفر</h1>';
        echo '<div class="row row-cols-1 row-cols-md-3 gx-0 card-group">';
        $i = 0;
        while ($rowEntry = $resultNavigationCartoon->fetch_assoc()) {
            // Display vertical column
            require($_SERVER['DOCUMENT_ROOT'] . "/cards/cartoon-nav-entry.php");

            $i++;
            if ($i == 3)
                break;
        }
        echo '</div>';
        if ($countNavCartoon > 3) // There are similar mola5ast
        {
            echo '<a class="my-3 btn btn-warning bg-cartoon-light bg-gradient btn-rounded btn-lg btn-block lift-landkit" href="https://madraset-elshamamsa.com/articles/html/Cartoon.php?q=' . $cat . '">كارتون تاني</a>';
        }
    }

    echo '
                    </div>
                </div>
            </div>
        </div>
        </div>
        ';
}

$usedIds = array(); // To avoid duplicated suggestions
$countNavCat = mysqli_num_rows($resultNavigationCategory);
$countNavSame = mysqli_num_rows($resultNavigationSame);
if ($countNavCat > 0 || $countNavSame > 0) // There are navigation options
{
    echo '
        <div class="container card p-0 d-print-none">
            <div class="accordion mb-3" id="CatNavigationSection">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingCatNavigation">
                        <button data-mdb-collapse-init class="accordion-button" type="button" data-mdb-toggle="collapse" data-mdb-target="#collapseCatNavigation" aria-expanded="true" aria-controls="collapseCatNavigation">
                            <i class="fas fa-gift me-2"></i>
                            ملخصات تانية
                        </button>
                    </h2>
                    <div id="collapseCatNavigation" class="accordion-collapse collapse show" aria-labelledby="headingCatNavigation" data-mdb-parent="#CatNavigationSection">
                        <div class="accordion-body accordion-Navigation">
            ';

    echo '<div class="row row-cols-1 row-cols-md-3 gx-0 card-group">';
    $newCount = 0;
    if ($countNavSame > 0) {
        while ($rowEntry = $resultNavigationSame->fetch_assoc()) {
            // Display vertical column
            require($_SERVER['DOCUMENT_ROOT'] . "/cards/Bible-nav-entry.php");
            array_push($usedIds, $rowEntry["ID"]);

            $newCount++;
            if ($newCount == 3)
                break;
        }
    }
    if ($countNavCat > 0 && $newCount < 3) {
        while ($rowEntry = $resultNavigationCategory->fetch_assoc()) {
            if (!in_array($rowEntry["ID"], $usedIds)) {

                // Display vertical column
                require($_SERVER['DOCUMENT_ROOT'] . "/cards/Bible-nav-entry.php");

                $newCount++;
                if ($newCount == 3)
                    break;
            }
        }
    }
    echo '</div>';
    if ($countNavCat > 3) // There are similar mola5ast
    {
        echo '<a class="my-3 btn btn-primary bg-gradient btn-rounded btn-lg btn-block lift-landkit" href="https://madraset-elshamamsa.com/articles/html/bibleSummary.php?q=' . $sefrData['Category'] . '">أسفار تانية</a>';
    }

    echo '
                        </div>
                    </div>
                </div>
            </div>
        </div>
        ';
}

?>