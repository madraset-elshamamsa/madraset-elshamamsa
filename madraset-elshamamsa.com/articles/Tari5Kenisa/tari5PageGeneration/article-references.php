<?php
if (!isset($articleData))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Tari5Kenisa.php"); </script>';
?>
<!-- Format:
{
  "References": [
    {
      "Title": "كتاب مفتاح العهد الجديد ج2 - البابا تواضروس الثاني",
      "URL": "https://drive.google.com/file/d/1W01g7BS8GUpURg7k4MUVwEMp33mg1vSh/view"
    }
  ]
}
-->
<?php

$articleReferences = $articleData["ArticleReferences"];
if ($articleReferences != null) {
    $referencesObject = json_decode($articleData["ArticleReferences"]);
    $referencesArray = $referencesObject->{'References'};

    echo '
<div class="container card p-0">

    <div class="accordion mb-3" id="accordionReferences">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingReferences">
                <button data-mdb-collapse-init class="accordion-button bg-tari5-dark" type="button" data-mdb-toggle="collapse" data-mdb-target="#collapseReferences" aria-expanded="true" aria-controls="collapseReferences">
                    <i class="fas fa-book-open me-2"></i>
                    المراجع
                </button>
            </h2>
            <div id="collapseReferences" class="accordion-collapse collapse show" aria-labelledby="headingReferences" data-mdb-parent="#accordionReferences">
                <div class="accordion-body">';

    echo '<ul>';

    for ($i = 0; $i < sizeof($referencesArray); $i++) {
        $currentReference = $referencesArray[$i];
        echo '<li>';
        if ($currentReference->{"URL"} != "")
            echo '<a href="' . $currentReference->{"URL"} . '">';
        echo $currentReference->{"Title"};
        if ($currentReference->{"URL"} != "")
            echo '</a>';
        echo '</li>';
    }
    echo '</ul>';
    echo '
                </div>
            </div>
        </div>
    </div>
</div>';
}
