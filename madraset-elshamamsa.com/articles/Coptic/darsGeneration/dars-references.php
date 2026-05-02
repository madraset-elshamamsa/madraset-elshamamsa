<?php
if (!isset($articleData))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Coptic.php"); </script>';
?>
<!-- Format:
{
  "DarsReferences": [
    {
      "ReferenceURL": "https://st-takla.org/Learn_Languages/01_Learn_Coptic-ta3leem-2ebty/Learn-Coptic_01-Egyptian-Coptic-Language-Alphabet-Audio.html",
      "ReferenceTitle": "موقع St. Takla"
    },
    {
      "ReferenceURL": "https://manhag.madraset-elshamamsa.com/Books.php",
      "ReferenceTitle": "كتب و مراجع مدرستنا"
    }
  ]
}
-->
<?php

$articleReferences = $articleData["DarsReferences"];
if ($articleReferences != null) {
    $referencesObject = json_decode($articleData["DarsReferences"]);
    $referencesArray = $referencesObject->{'DarsReferences'};

    echo '
<div class="container card p-0">

    <div class="accordion mb-3" id="accordionReferences">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingReferences">
                <button data-mdb-collapse-init class="accordion-button bg-coptic" type="button" data-mdb-toggle="collapse" data-mdb-target="#collapseReferences" aria-expanded="true" aria-controls="collapseReferences">
                    <i class="fas fa-book-open me-2"></i>
                    المصادر
                </button>
            </h2>
            <div id="collapseReferences" class="accordion-collapse collapse show" aria-labelledby="headingReferences" data-mdb-parent="#accordionReferences">
                <div class="accordion-body">';

    echo '<ul class="list-unstyled">';

    for ($i = 0; $i < sizeof($referencesArray); $i++) {
        $currentReference = $referencesArray[$i];
        echo '<li><i class="fas fa-link text-secondary me-2"></i>';
        if ($currentReference->{"ReferenceURL"} != "")
            echo '<a href="' . $currentReference->{"ReferenceURL"} . '">';
        echo $currentReference->{"ReferenceTitle"};
        if ($currentReference->{"ReferenceURL"} != "")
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