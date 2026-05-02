<?php
if (!isset($la7nId))
    echo '<script> location.replace("http://madraset-elshamamsa.com/al7an"); </script>';
?>

<?php
$countNavCategory = mysqli_num_rows($resultNavigationCategory);

$usedIds = array(); // To avoid duplicated suggestions

if ($countNavCategory > 0) // There are similar mola5ast
{
    echo '
        <section class="container bg-white mt-1 mb-2 px-0 d-print-none">
            <div class="accordion mb-3" id="ArticleNavigationSection">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingArticleNavigation">
                        <button data-mdb-collapse-init class="accordion-button bg-al7an" type="button" data-mdb-toggle="collapse" data-mdb-target="#collapseArticleNavigation" aria-expanded="true" aria-controls="collapseArticleNavigation">
                            <i class="fas fa-gift me-2"></i>
                            ألحان تانية من ' . $cat . '
                        </button>
                    </h2>
                    <div id="collapseArticleNavigation" class="accordion-collapse collapse show" aria-labelledby="headingArticleNavigation" data-mdb-parent="#ArticleNavigationSection">
                        <div class="accordion-body accordion-Navigation">
            ';
    require("../../learn/learn-promo.php");
    echo '<div class="card-group mb-3">';
    $i = 0;
    while ($rowEntry = $resultNavigationCategory->fetch_assoc()) {
        // Display vertical column
        require($_SERVER['DOCUMENT_ROOT'] . "/cards/la7n-nav-entry.php");

        array_push($usedIds, $rowEntry["La7nID"]);
        $i++;
        if ($i == 3)
            break;
    }
    echo '</div>';
    if ($countNavCategory > 3) // There are similar mola5ast
    {
        echo '<a class="btn btn-secondary btn-rounded btn-lg btn-block lift-landkit ripple-surface" href="https://madraset-elshamamsa.com/al7an/?q=' . $cat . '">ألحان تانية</a>';
    }
    echo '
                        </div>
                    </div>
                </div>
            </div>
        </section>
        ';
}
?>