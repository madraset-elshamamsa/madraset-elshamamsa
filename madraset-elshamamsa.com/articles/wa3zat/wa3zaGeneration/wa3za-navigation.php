<?php
if (!isset($wa3zaId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Wa3zat.php"); </script>';
?>

<?php
if ($suggestions['near'] || $suggestions['other'])
{
    echo '
        <div class="container card p-0 d-print-none">
            <div class="accordion mb-3" id="ArticleNavigationSection">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingArticleNavigation">
                        <button data-mdb-collapse-init class="accordion-button bg-danger" type="button" data-mdb-toggle="collapse" data-mdb-target="#collapseArticleNavigation" aria-expanded="true" aria-controls="collapseArticleNavigation">
                            <i class="fas fa-gift me-2"></i>
                            وعظات تانية
                        </button>
                    </h2>
                    <div id="collapseArticleNavigation" class="accordion-collapse collapse show" aria-labelledby="headingArticleNavigation" data-mdb-parent="#ArticleNavigationSection">
                        <div class="accordion-body accordion-Navigation">
            ';

    echo '<div data-unread-block>';
    if (count($suggestions['near']) >= 3)
        echo '<div data-unread-heading><h3 class="my-3 text-center"><i class="fas fa-tag me-2"></i>' . $articleData["Category"] . '</h3>
        <hr></div>';
    $shownIds = array_column(unread_render($suggestions), 'Wa3zaID');
    echo '</div>';

    // The same author, without the pages printed above
    $sameAuthor = array_values(array_filter([...$suggestions['near'], ...$suggestions['other']], static fn(array $row): bool =>
        $row['Wa3ez'] === $articleData['Wa3ez'] && !in_array($row['Wa3zaID'], $shownIds)));
    if ($sameAuthor) {
        echo '<div data-unread-block><h3 class="my-3 text-center"><i class="fas fa-microphone me-2"></i>' . $articleData["Wa3ez"] . '</h3>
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