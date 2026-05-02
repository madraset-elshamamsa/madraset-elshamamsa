<?php
if (!isset($articleData))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Coptic.php"); </script>';
?>
<!-- Format:
    ../Coptic/7orof.html
-->

<div class="container card p-0">
    <div class="accordion mb-3" id="bodySection">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingArticleBody">
                <button data-mdb-collapse-init class="accordion-button bg-coptic" type="button" data-mdb-toggle="collapse" data-mdb-target="#collapseArticleBody" aria-expanded="true" aria-controls="collapseArticleBody">
                    <i class="fas fa-key me-2"></i>
                    الدرس
                </button>
            </h2>
            <div id="collapseArticleBody" class="accordion-collapse collapse show" aria-labelledby="headingArticleBody" data-mdb-parent="#bodySection">
                <div class="accordion-body text-large">
                    <?php
                    echo '
                    <section id="textSection">
                        ' . file_get_contents("https://assets.madraset-elshamamsa.com/content/articles/Coptic/" . $articleData["DarsBodyHTML"]) . '
                    </section>';

                    ?>

                </div>
            </div>
        </div>
    </div>
</div>