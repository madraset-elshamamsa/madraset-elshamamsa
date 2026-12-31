<?php
if (!isset($la7nId))
    echo '<script> location.replace("http://madraset-elshamamsa.com/al7an"); </script>';
?>

<?php
if ($suggestions['near'] || $suggestions['other']) // There are other hymns
{
    echo '
        <section class="container bg-white mt-1 mb-2 px-0 d-print-none" data-unread-block>
            <div class="accordion mb-3" id="ArticleNavigationSection">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingArticleNavigation">
                        <button data-mdb-collapse-init class="accordion-button bg-al7an" type="button" data-mdb-toggle="collapse" data-mdb-target="#collapseArticleNavigation" aria-expanded="true" aria-controls="collapseArticleNavigation">
                            <i class="fas fa-gift me-2"></i>
                            <span>ألحان تانية' . ($suggestions['near'] ? '<span data-unread-heading> من ' . $cat . '</span>' : '') . '</span>
                        </button>
                    </h2>
                    <div id="collapseArticleNavigation" class="accordion-collapse collapse show" aria-labelledby="headingArticleNavigation" data-mdb-parent="#ArticleNavigationSection">
                        <div class="accordion-body accordion-Navigation">
            ';
    require("../../learn/learn-promo.php");
    unread_render($suggestions, 3, 'card-group mb-3');
    if (count($suggestions['near']) > 3) // There are similar mola5ast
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