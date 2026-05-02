<?php
if (!isset($quoteId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/AqwalAba2.php"); </script>';
?>

<?php
$countNavCategory = mysqli_num_rows($resultNavigationCategory);
$countNavWa3ez = mysqli_num_rows($resultNavigationWa3ez);

$usedIds = array(); // To avoid duplicated suggestions

if ($countNavCategory > 0 || $countNavCategory > 0) // There are similar wa3zat
{
    echo '
        <div class="container card p-0 d-print-none">
            <div class="accordion mb-3" id="ArticleNavigationSection">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingArticleNavigation">
                        <button data-mdb-collapse-init class="accordion-button" type="button" data-mdb-toggle="collapse" data-mdb-target="#collapseArticleNavigation" aria-expanded="true" aria-controls="collapseArticleNavigation">
                            <i class="fas fa-gift me-2"></i>
                            أقوال تانية
                        </button>
                    </h2>
                    <div id="collapseArticleNavigation" class="accordion-collapse collapse show" aria-labelledby="headingArticleNavigation" data-mdb-parent="#ArticleNavigationSection">
                        <div class="accordion-body accordion-Navigation">
            ';

    if ($countNavCategory > 0) {
        echo '<h3 class="my-3 text-center"><i class="fas fa-tag me-2"></i>' . $articleData["Category"] . '</h3>
        <hr>';
        echo '<div class="row row-cols-1 row-cols-md-3 gx-0 card-group">';
        $i = 0;
        while ($rowEntry = $resultNavigationCategory->fetch_assoc()) {
            // Display vertical column
            require($_SERVER['DOCUMENT_ROOT'] . "/cards/quote-nav-entry.php");

            array_push($usedIds, $rowEntry["QuoteID"]);
            $i++;
            if ($i == 3)
                break;
        }
        echo '</div>';
    }
    if ($countNavWa3ez > 0) {
        echo '<h3 class="my-3 text-center"><i class="fas fa-pen me-2"></i>' . $articleData["Author"] . '</h3>
        <hr>';
        echo '<div class="row row-cols-1 row-cols-md-3 gx-0 card-group">';
        $i = 0;
        while ($rowEntry = $resultNavigationWa3ez->fetch_assoc()) {
            if (!in_array($rowEntry["QuoteID"], $usedIds)) {
                // Display vertical column
                require($_SERVER['DOCUMENT_ROOT'] . "/cards/quote-nav-entry.php");
                $i++;
                if ($i == 3)
                    break;
            }
        }
        echo '</div>';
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