<?php
// Only the authenticated preview controller supplies this document. Public query parameters cannot enable it.
if (isset($contentPreviewDocument)) {
    require_once $_SERVER['DOCUMENT_ROOT'].'/php/content/ContentRenderer.php';
    echo \MadrasetElShamamsa\Content\ContentRenderer::outline($contentPreviewDocument);
    return;
}
?>
<?php
if (!isset($wa3zaId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Wa3zat.php"); </script>';
?>
<!-- Format:
{
  "Outline": [
    {
      "Title": "بطاقة الرحلة",
      "Description": "معلومات مختصرة عن الرحلة"
    },
    {
      "Title": "تفاصيل الرحلة",
      "Description": "أهم الأحداث في كل محطة"
    },
    {
      "Title": "دروس من الرحلة",
      "Description": "نقدر نتعلّم إيه من الرحلة دي"
    }
  ],
  "Intro": "<p> <i class='fas fa-walking fa-2x text-success me-3'></i> القديس بولس الرسول من أعظم و أقوى الرسل و المبشرين في تاريخ كنيستنا ... الكارز اللي لف العالم كله تقريباً و فتح كنايس في أماكل كتير جداً <br> القديس بولس له 3 رحلات تبشيرية ... تعالوا نشوف تالت رحلة فيهم: خط السبر (و المدن اللي عدّى عليها) ... و مين كان معاه ... و إيه اللي حصل في كل مدينة؟ </p>"
}
-->

<?php

if ($articleData["ArticleOutline"] != null) {
    $cardObject = json_decode($articleData["ArticleOutline"]);
    $outlineArticle = $cardObject->{'Outline'};
    $introArticle = $cardObject->{'Intro'};

    echo '

<div class="container card p-0">

    <div class="accordion mb-3" id="summarySection">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingArticleSummary">
                <button data-mdb-collapse-init class="accordion-button bg-danger" type="button" data-mdb-toggle="collapse" data-mdb-target="#collapseArticleSummary" aria-expanded="true" aria-controls="collapseArticleSummary">
                    <i class="fas fa-list-ol me-2"></i>
                    ترتيب الوعظة
                </button>
            </h2>
            <div id="collapseArticleSummary" class="accordion-collapse collapse show" aria-labelledby="headingArticleSummary" data-mdb-parent="#summarySection">
                <div class="accordion-body">';

    if ($introArticle != "")
        echo '<div class ="my-2 col-12 col-md-10 col-lg-8 mx-auto text-large">' . $introArticle . '</div><hr class="my-3">';

    for ($i = 0; $i < sizeof($outlineArticle); $i++) {
        $currentObj = $outlineArticle[$i];

        echo '
                        <div class ="d-flex align-items-center my-2 col-12 col-md-10 col-lg-8 mx-auto">
                            <div class = "me-3">
                                <a class="text-nav" onclick="document.getElementById(\'section' . $i . '\').scrollIntoView();" >
                                    <i class="fas fa-2x fa-link animation pulse"></i>
                                </a>
                            </div>
                            <div>
                                <h5 class="fw-bold">' . $currentObj->{'Title'} . '</h5>
                                <p class="text-large">' . $currentObj->{'Description'} . '</p>
                            </div>
                        </div>
                        ';
    }

    echo '

                </div>
            </div>
        </div>
    </div>
</div>';
}
