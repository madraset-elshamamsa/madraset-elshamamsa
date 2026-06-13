<?php
if (!isset($ketabId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Mola5asat.php"); </script>';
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
$cdnContentPrefix = "https://assets.madraset-elshamamsa.com/content/articles/Ketab/KetabSummary/";
$readOptionalContent = static function ($url) {
    $content = @file_get_contents($url);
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
                <button data-mdb-collapse-init class="accordion-button bg-ketab-dark" type="button"
                    data-mdb-toggle="collapse" data-mdb-target="#collapseArticleBody" aria-expanded="true"
                    aria-controls="collapseArticleBody">
                    <i class="fas fa-newspaper me-2"></i>
                    الملخص
                </button>
            </h2>
            <div id="collapseArticleBody" class="accordion-collapse collapse show" aria-labelledby="headingArticleBody"
                data-mdb-parent="#bodySection">
                <div class="accordion-body text-large">

                    <?php
                    for ($i = 0; $i < sizeof($picturesData); $i++) {
                        $currentOutline = $outlineArticle[$i] ?? null;
                        echo '
                            <section id="section' . $i . '">';
                        if ($hasArticleOutline && $currentOutline)
                            echo '
                                <h2 class="indigo-text mb-5">' . ($currentOutline->{'Title'} ?? '') . '</h2>';
                        echo '
                            <div class="clearfix mb-5">';
                        if ($picturesData[$i]->{"Picture"} != "")
                            echo '
                                <div class="float-lg-end col-12 text-center" id="col-img-' . $i . '">
                                    <a href="' . $picturesData[$i]->{"Picture"} . '">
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
                            <hr class = "py-3 my-5 px-0 mx-0 bg-success">
                            ';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>