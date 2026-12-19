<?php
if (!isset($articleId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/General.php"); </script>';
?>
<!-- Format:
{
  "PicturesData":
  [
    {
      "Picture": "",
      "Description": "BoulesRe7la3/بطاقة_الرحلة.txt"
    },
    {
      "Picture": "",
      "Description": "BoulesRe7la3/تفاصيل_الرحلة.txt"
    },
    {
      "Picture": "",
      "Description": "BoulesRe7la3/دروس_من_الرحلة.txt"
    }
  ]
}
-->

<?php

$cardObject = !empty($articleData["ArticleBody"]) ? json_decode($articleData["ArticleBody"]) : null;
$picturesData = is_object($cardObject) ? ($cardObject->{'PicturesData'} ?? []) : [];
$cdnContentPrefix = "https://assets.madraset-elshamamsa.com/content/articles/Ma3lomat/";
$readOptionalContent = static function ($url) {
    $content = @file_get_contents(fix_url($url));
    return $content === false ? "" : $content;
};

$outlineArticle = [];
$hasArticleOutline = !empty($articleData["ArticleOutline"]);
if ($hasArticleOutline) {
    $cardObject = json_decode($articleData["ArticleOutline"]);
    $outlineArticle = is_object($cardObject) ? ($cardObject->{'Outline'} ?? []) : [];
}

?>

<div class="container card p-0">

    <div class="accordion mb-3" id="bodySection">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingArticleBody">
                <button data-mdb-collapse-init class="accordion-button bg-ma3loma-dark" type="button"
                    data-mdb-toggle="collapse" data-mdb-target="#collapseArticleBody" aria-expanded="true"
                    aria-controls="collapseArticleBody">
                    <i class="fas fa-list-ul me-2"></i>
                    <?php echo $articleData["Ma3lomaTitle"]; ?>
                </button>
            </h2>
            <div id="collapseArticleBody" class="accordion-collapse collapse show" aria-labelledby="headingArticleBody"
                data-mdb-parent="#bodySection">
                <div class="accordion-body text-large">

                    <?php if (isset($ma3lomaRenderBody)): ?>
                        <?php $ma3lomaRenderBody(); ?>
                    <?php else:
                    for ($i = 0; $i < sizeof($picturesData); $i++) {
                        $currentOutline = $outlineArticle[$i] ?? null;
                        $currentTitle = $currentOutline ? ($currentOutline->{'Title'} ?? '') : '';
                        echo '
                            <section id="section' . $i . '">';
                        if ($hasArticleOutline && $currentOutline)
                            echo '
                                <h2 class="mb-5">' . $currentTitle . '</h2>';
                        echo '
                            <div class="clearfix my-5">';
                        if ($picturesData[$i]->{"Picture"} != "")
                            echo '
                                <div class="float-lg-end col-12 text-center" id="col-img-' . $i . '">
                                    <a href="' . $picturesData[$i]->{"Picture"} . '" aria-label="' . $currentTitle . '">
                                        <img data-lazysrc="' . $picturesData[$i]->{"Picture"} . '" class="img-fluid mx-2 mb-3" alt="" id="img-' . $i . '">
                                    </a>
                                </div>';
                        if ($picturesData[$i]->{"Description"} != "") {
                            echo '
                                <div class="text-large text-readable">';
                            $description = $readOptionalContent($cdnContentPrefix . $picturesData[$i]->{"Description"});
                            echo $description;
                            echo '
                                </div>';
                        }
                        echo '
                            </div>

                            </section>';
                        if ($i < sizeof($picturesData) - 1)
                            echo '
                            <div class = "py-3 my-5 px-0 mx-0 bg-ma3loma-light"></div>
                            ';
                    }
                    endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
