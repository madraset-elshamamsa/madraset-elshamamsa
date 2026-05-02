<?php
if (!isset($articleId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Taqs.php"); </script>';
?>

<?php
$countNav = mysqli_num_rows($resultNavigation);

if ($countNav > 0) // There are similar cartoons
{
    echo '
        <div class="container card p-0 d-print-none">
            <div class="accordion mb-3" id="ArticleNavigationSection">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingArticleNavigation">
                        <button data-mdb-collapse-init class="accordion-button bg-taqs-dark" type="button" data-mdb-toggle="collapse" data-mdb-target="#collapseArticleNavigation" aria-expanded="true" aria-controls="collapseArticleNavigation">
                            <i class="fas fa-gift me-2"></i>
                            مقالات تانية
                        </button>
                    </h2>
                    <div id="collapseArticleNavigation" class="accordion-collapse collapse show" aria-labelledby="headingArticleNavigation" data-mdb-parent="#ArticleNavigationSection">
                        <div class="accordion-body accordion-Navigation">
            ';

    echo '<div class="card-group mb-3">';
    $i = 0;
    while ($rowEntry = $resultNavigation->fetch_assoc()) {
        // Display vertical column
        require($_SERVER['DOCUMENT_ROOT'] . "/cards/taqs-nav-entry.php");
        $i++;
        if ($i == 3) break;
    }
    echo '</div>';
    if ($countNav > 3) // There are similar mola5ast
    {
        echo '<a class="btn btn-secondary btn-rounded btn-lg btn-block lift-landkit ripple-surface" href="https://madraset-elshamamsa.com/articles/html/Taqs.php?q=' . $cat . '">مقالات تانية</a>';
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