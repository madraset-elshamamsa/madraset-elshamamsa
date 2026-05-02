<?php
if (!isset($sefrId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/bibleSummary.php"); </script>';
?>
<!-- Format:
        <ul>
          <li>موقع
          <a href="https://bibleproject.com/explore/haggai/" target="_blank">The Bible Project</a>
          </li>
          <li>وعظة أبونا داود لمعي من
          <a href="https://www.youtube.com/watch?v=Z-VXYSN0eEY&list=PLIeAmoGYa_PzFQuBt8M6YnyifFWBTiyDP&index=49" target="_blank">
          برنامج فتشوا الكتب
          </a>
          </li>
          <li>موقع
          <a href="https://st-takla.org/Bibles/BibleSearch/showChapter.php?book=45&chapter=1" target="_blank"> القديس تكلاهيمانوت</a>
          </li>
        </ul>
-->
<?php

$sefrReferences = $sefrData["sefrReferences"];

?>

<div class="container card p-0">

    <div class="accordion mb-3" id="accordionReferences">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingReferences">
                <button data-mdb-collapse-init class="accordion-button" type="button" data-mdb-toggle="collapse"
                    data-mdb-target="#collapseReferences" aria-expanded="true" aria-controls="collapseReferences">
                    <i class="fas fa-book-open me-2"></i>
                    المراجع
                </button>
            </h2>
            <div id="collapseReferences" class="accordion-collapse collapse show" aria-labelledby="headingReferences"
                data-mdb-parent="#accordionReferences">
                <div class="accordion-body">

                    <?php
                    echo $sefrReferences;
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>