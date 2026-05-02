<?php
if (!isset($articleData))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Tari5Kenisa.php"); </script>';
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

$cardObject = json_decode($articleData["ArticleBody"]);
$picturesData = $cardObject->{'PicturesData'};

if ($articleData["ArticleOutline"] != null) {
    $cardObject = json_decode($articleData["ArticleOutline"]);
    $outlineArticle = $cardObject->{'Outline'};
}

$cdnContentPrefix = "https://assets.madraset-elshamamsa.com/content/articles/Tari5Kenisa/";
?>

<div class="container card p-0">

    <div class="accordion mb-3" id="bodySection">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingArticleBody">
                <button data-mdb-collapse-init class="accordion-button bg-tari5-dark" type="button"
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
                        $currentObj = $outlineArticle[$i];
                        echo '
                            <section id="section' . $i . '">';
                        if ($articleData["ArticleOutline"] != null)
                            echo '
                                <h2 class="fw-bold mb-5">' . $outlineArticle[$i]->{'Title'} . '</h2>';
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
                            // if it is in php, do not call fix_url
                            if (strpos($picturesData[$i]->{"Description"}, ".php") !== false) {
                                ob_start(); // Start capturing output
                                require($picturesData[$i]->{"Description"});
                                $description = ob_get_clean(); // Get the captured output and clear the buffer
                            } else {
                                $description = file_get_contents(fix_url($picturesData[$i]->{"Description"}));
                            }
                            echo $description;
                            echo '
                                </div>';
                        }
                        echo '
                            </div>

                            </section>';
                        if ($i < sizeof($picturesData) - 1)
                            echo '
                            <hr class = "py-3 my-5 px-0 mx-0 bg-tari5-light">
                            ';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>