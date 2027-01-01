<?php
if (!isset($ketabId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Mola5asat.php"); </script>';
?>

<?php
if ($suggestions['near'] || $suggestions['other'])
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

    echo '<div data-unread-block>';
    if (count($suggestions['near']) >= 3)
        echo '<div data-unread-heading><h3 class="my-3 text-center"><i class="fas fa-tag me-2"></i>' . $articleData["Category"] . '</h3>
        <hr></div>';
    $shownIds = array_column(unread_render($suggestions), 'KetabID');
    echo '</div>';

    // The same author, without the pages printed above
    $sameAuthor = array_values(array_filter([...$suggestions['near'], ...$suggestions['other']], static fn(array $row): bool =>
        array_intersect(json_decode($row['KetabAuthor'])->author ?? [], $authorsText) && !in_array($row['KetabID'], $shownIds)));
    if ($sameAuthor) {
        echo '<div data-unread-block><h3 class="my-3 text-center"><i class="fas fa-pen me-2"></i>نفس الكاتب</h3>
        <hr>';
        unread_render(['card' => $suggestions['card'], 'near' => $sameAuthor, 'other' => []]);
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