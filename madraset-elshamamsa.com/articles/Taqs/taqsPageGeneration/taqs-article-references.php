<?php
if (!isset($articleId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Taqs.php"); </script>';
?>
<!-- Format:
        <ul>
          <li> 
          <a href="https://www.youtube.com/watch?v=xIxfl03BQoc" target="_blank">القداس الحبشي لأبونا استفانوس رزق</a>
          </li>
        </ul>
-->
<?php

$articleReferences = $articleData["ArticleReferences"];
if ($articleReferences != "") {
    echo '
<div class="container card p-0">

    <div class="accordion mb-3" id="accordionReferences">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingReferences">
                <button data-mdb-collapse-init class="accordion-button bg-taqs-dark" type="button" data-mdb-toggle="collapse" data-mdb-target="#collapseReferences" aria-expanded="true" aria-controls="collapseReferences">
                    <i class="fas fa-book-open me-2"></i>
                    المراجع
                </button>
            </h2>
            <div id="collapseReferences" class="accordion-collapse collapse show" aria-labelledby="headingReferences" data-mdb-parent="#accordionReferences">
                <div class="accordion-body">';

    echo $articleReferences;
    echo '
                </div>
            </div>
        </div>
    </div>
</div>';
}
