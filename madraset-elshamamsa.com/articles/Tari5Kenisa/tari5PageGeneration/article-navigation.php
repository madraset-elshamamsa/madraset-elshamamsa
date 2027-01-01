<?php
if (!isset($suggestions))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Tari5Kenisa.php"); </script>';
?>

<?php
$countNavCategory = count($suggestions['near']) + count($suggestions['other']);

if ($countNavCategory > 0) // There are similar mola5ast
{
    echo '
        <div class="container card p-0 d-print-none my-3">
            <div class="accordion mb-3" id="ArticleNavigationSection">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingArticleNavigation">
                        <button data-mdb-collapse-init class="accordion-button bg-tari5-dark" type="button" data-mdb-toggle="collapse" data-mdb-target="#collapseArticleNavigation" aria-expanded="true" aria-controls="collapseArticleNavigation">
                            <i class="fas fa-gift me-2"></i>
                            معلومات تانية
                        </button>
                    </h2>
                    <div id="collapseArticleNavigation" class="accordion-collapse collapse show" aria-labelledby="headingArticleNavigation" data-mdb-parent="#ArticleNavigationSection">
                        <div class="accordion-body accordion-Navigation">
            ';

    unread_render($suggestions);
    echo '
                        </div>
                    </div>
                </div>
            </div>
        </div>
        ';
}
?>