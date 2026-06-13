<?php
if (!isset($sefrId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/bibleSummary.php"); </script>';
?>
<!-- Format:
{
    "Summary": "سفر حجًّي يتكون من 4 نبوات على مدار 3 شهور تقريباً",
    "Outline": [
      {"Title": "ترتيب الأولويات",
       "Verses": "إصحاح #1 آية : 1 ل 15",
       "Description": "عتاب للشعب على إهمالهم في حق ربنا و بيته و اهتمامهم ببناء بيوت ليهم ... و استجابة سريعة من الشعب و القائد"},
      {"Title": "تصحيح التوقعات",
       "Verses": "إصحاح #2 آية : 1 ل 9",
       "Description": "لا تنظر إلى الوراء: تشجيع الشعب على البناء بعد ما يأسوا إنهم يعملوا هيكل فخم زي الهيكل القديم ... لكن على الرغم من كده ربنا كان قابل جداً شغلهم ده"},
      {"Title": "أهمية التوبة و بركاتها",
       "Verses": "إصحاح #2 آية : 10 ل 10",
       "Description": "لازم مع البناء يكون فيه توبة حقيقية و عودة للعهد مع الله من كل القلب ... مع وعود بالبركات العظيمة من عند ربنا"},
      {"Title": "يوم الرب",
       "Verses": "إصحاح #2 آية : 20 ل 23",
       "Description": "يوم دينونة للأشرار و خلاص للأبرار في أورشليم الجديدة"}
      ]
}
-->

<?php

$cardObject = !empty($sefrData["Mola5as"]) ? json_decode($sefrData["Mola5as"]) : null;
$summarySefr = is_object($cardObject) ? ($cardObject->{'Summary'} ?? "") : "";
$outlineSefr = is_object($cardObject) ? ($cardObject->{'Outline'} ?? []) : [];

?>

<div class="container card p-0">

    <div class="accordion mb-3" id="summarySection">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingSefrSummary">
                <button data-mdb-collapse-init class="accordion-button" type="button" data-mdb-toggle="collapse"
                    data-mdb-target="#collapseSefrSummary" aria-expanded="true" aria-controls="collapseSefrSummary">
                    <i class="fas fa-list-ol me-2"></i>
                    ترتيب السفر
                </button>
            </h2>
            <div id="collapseSefrSummary" class="accordion-collapse collapse show" aria-labelledby="headingSefrSummary"
                data-mdb-parent="#summarySection">
                <div class="accordion-body">

                    <?php
                    if ($summarySefr != "")
                        echo '<p class="text-center lead">' . $summarySefr . '</p>';
                    ?>

                    <?php
                    for ($i = 0; $i < sizeof($outlineSefr); $i++) {
                        $currentObj = $outlineSefr[$i];

                        echo '
                        <div class ="d-flex align-items-center mb-2 col-12 col-md-10 offset-md-1 col-lg-8 offset-lg-2">
                            <div class = "me-3">
                                <a class="text-secondary" onclick="document.getElementById(\'section' . $i . '\').scrollIntoView();" >
                                    <i class="fas fa-2x fa-link animation pulse"></i>
                                </a>
                            </div>
                            <div>
                                <span class="badge badge-primary">' . ($currentObj->{'Verses'} ?? '') . '</span>
                                <p class="fw-bold mb-1">' . ($currentObj->{'Title'} ?? '') . '</p>
                                <p class="text-large">' . ($currentObj->{'Description'} ?? '') . '</p>
                            </div>
                        </div>
                        ';
                    }
                    /*if ($originalVideo != "")
                        echo '
                        <div class="ratio ratio-16x9 d-print-none">
                        <iframe
                            src="' . $originalVideo . '"
                            title="فيديو ملخص السفر"
                            allowfullscreen
                        ></iframe>
                        </div>';*/
                    ?>

                </div>
            </div>
        </div>
    </div>
</div>