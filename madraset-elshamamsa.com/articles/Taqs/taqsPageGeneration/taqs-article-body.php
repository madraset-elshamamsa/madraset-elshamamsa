<?php
if (!isset($articleId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Taqs.php"); </script>';
?>
<!-- Format:
{
  "PicturesData":
  [
    {
      "Picture": "",
      "Description": "Odas7abashy/قصة_القداس_الحبشي.txt"
    },
    {
      "Picture": "",
      "Description": "Odas7abashy/طقس_القداس_الحبشي.txt"
    },
    {
      "Picture": "",
      "Description": "Odas7abashy/أجزاء_من_القداس_الحبشي.txt"
    },
    {
      "Picture": "https://assets.madraset-elshamamsa.com/images/Taqs/FrEstefanosRez2.jpg",
      "Description": "Odas7abashy/سماع_القداس_الحبشي.txt"
    }
  ]
}
-->

<?php

$cardObject = !empty($articleData["ArticleBody"]) ? json_decode($articleData["ArticleBody"]) : null;
$picturesData = is_object($cardObject) ? ($cardObject->{'PicturesData'} ?? []) : [];

$outlineArticle = [];
$hasArticleOutline = !empty($articleData["ArticleOutline"]);
if ($hasArticleOutline) {
    $cardObject = json_decode($articleData["ArticleOutline"]);
    $outlineArticle = is_object($cardObject) ? ($cardObject->{'Outline'} ?? []) : [];
}

$cdnContentPrefix = "https://assets.madraset-elshamamsa.com/content/articles/Taqs/";
$readOptionalContent = static function ($url) {
    $content = @file_get_contents(fix_url($url));
    return $content === false ? "" : $content;
};

?>

<div class="container card p-0">

    <div class="accordion mb-3" id="bodySection">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingArticleBody">
                <button data-mdb-collapse-init class="accordion-button bg-taqs-dark" type="button"
                    data-mdb-toggle="collapse" data-mdb-target="#collapseArticleBody" aria-expanded="true"
                    aria-controls="collapseArticleBody">
                    <i class="fas fa-list-ul me-2"></i>
                    <?php echo $articleData["Title"]; ?>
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
                                <h2 class="mb-5">' . ($currentOutline->{'Title'} ?? '') . '</h2>';
                        echo '
                            <div class="clearfix my-5">';
                        if ($picturesData[$i]->{"Picture"} != "")
                            echo '
                                <div class="float-lg-end col-12 text-center" id="col-img-' . $i . '">
                                    <a href="' . $picturesData[$i]->{"Picture"} . '" target="_blank">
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

                            </section>

                            <hr class = "my-5">
                            ';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>