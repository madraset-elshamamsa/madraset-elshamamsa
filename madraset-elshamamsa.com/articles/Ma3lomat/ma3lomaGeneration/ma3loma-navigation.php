<?php
if (!isset($articleId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/General.php"); </script>';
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
                        <button data-mdb-collapse-init class="accordion-button bg-ma3loma-dark" type="button" data-mdb-toggle="collapse" data-mdb-target="#collapseArticleNavigation" aria-expanded="true" aria-controls="collapseArticleNavigation">
                            <i class="fas fa-gift me-2"></i>
                            معلومات تانية
                        </button>
                    </h2>
                    <div id="collapseArticleNavigation" class="accordion-collapse collapse show" aria-labelledby="headingArticleNavigation" data-mdb-parent="#ArticleNavigationSection">
                        <div class="accordion-body accordion-Navigation">
            ';

    if ($cat === 'معلومة كتابية')
        echo '
            <div class="alert alert-secondary my-3">
                <i class="fas fa-book-reader me-2"></i>
                تقدر تلاقي ملخص لأسفار الكتاب المقدس
                <a href="https://madraset-elshamamsa.com/articles/html/bibleSummary.php">هنا</a>
            </div>
            ';
    else if ($cat === 'معلومة كنسية')
        echo '
            <div class="alert alert-secondary my-3">
                <i class="fas fa-list-ul me-2"></i>
                تقدر تلاقي معلومات طقسية
                <a href="https://madraset-elshamamsa.com/articles/html/Taqs.php">هنا</a>
            </div>
            ';
    else if ($cat === 'معلومة تاريخية')
        echo '
            <div class="alert alert-secondary my-3">
                <i class="fas fa-history me-2"></i>
                تقدر تلاقي معلومات عن تاريخ الكنيسة
                <u><a href="https://madraset-elshamamsa.com/articles/html/Tari5Kenisa.php" class="text-dark">هنا</a></u>
            </div>
            ';

    echo '<div class="card-group mb-3">';
    $i = 0;
    while ($rowEntry = $resultNavigation->fetch_assoc()) {
        // Display vertical column
        require($_SERVER['DOCUMENT_ROOT'] . "/cards/general-nav-entry.php");
        $i++;
        if ($i == 3)
            break;
    }
    echo '</div>';
    if ($countNav > 3) // There are similar mola5ast
    {
        echo '<a class="btn btn-secondary btn-rounded btn-lg btn-block lift-landkit ripple-surface" href="https://madraset-elshamamsa.com/articles/html/General.php?q=' . $cat . '">معلومات تانية</a>';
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