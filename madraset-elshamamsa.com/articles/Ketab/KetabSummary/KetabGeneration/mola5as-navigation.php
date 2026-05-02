<?php
if (!isset($ketabId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Mola5asat.php"); </script>';
?>

<?php
$countNavCategory = mysqli_num_rows($resultNavigationCategory);
$countNavAuthor = mysqli_num_rows($resultNavigationAuthor);

$usedIds = array(); // To avoid duplicated suggestions

if ($countNavCategory > 0 || $countNavCategory > 0) // There are similar mola5ast
{
    echo '
        <div class="container card p-0 d-print-none">
            <div class="accordion mb-3" id="ArticleNavigationSection">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingArticleNavigation">
                        <button data-mdb-collapse-init class="accordion-button bg-ketab-dark" type="button" data-mdb-toggle="collapse" data-mdb-target="#collapseArticleNavigation" aria-expanded="true" aria-controls="collapseArticleNavigation">
                            <i class="fas fa-gift me-2"></i>
                            ملخصات تانية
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
            require($_SERVER['DOCUMENT_ROOT'] . "/cards/mola5as-nav-entry.php");

            array_push($usedIds, $rowEntry["KetabID"]);
            $i++;
            if ($i == 3)
                break;
        }
        echo '</div>';
    }
    if ($countNavAuthor > 0) {
        echo '<h3 class="my-3 text-center"><i class="fas fa-pen me-2"></i>نفس الكاتب</h3>
        <hr>';
        echo '<div class="row row-cols-1 row-cols-md-3 gx-0 card-group">';
        $i = 0;
        while ($rowEntry = $resultNavigationAuthor->fetch_assoc()) {
            if (!in_array($rowEntry["KetabID"], $usedIds)) {
                // Display vertical column
                require($_SERVER['DOCUMENT_ROOT'] . "/cards/mola5as-nav-entry.php");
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