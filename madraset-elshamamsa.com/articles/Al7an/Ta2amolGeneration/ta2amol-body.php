<?php
if (!isset($ta2amolId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Al7an.php"); </script>';
?>
<!-- Format:
{
  "Arba3": [
    {
      "Text": "يرفع الله هناك خطايا الشعب من قِبل المحرقات ورائحة البخور",
      "Title": "كلام اللحن",
      "Section": 0,
      "Ta2amol": [
        "كلماته معزّية و تتناسب مع روح التوبة اللي في الصوم الكبير ... و على طول بتفكّرنا بالمشهد في العهد القديم ... لمّا كان الناس بتقدم ذبائح و محرقات تستر خطاياهم ... و برضه البخور كان بيستخدمه الكهنة في العهد القديم",
        "لكن كلمة “هناك” بتشدّ انتباهنا للذبيحة الحقيقية ... هناك (فوق الصليب في الجلجثة) قدّم الابن الوحيد نفسه محرقة و ذبيحة واحدة حقيقية ليرفع خطايانا شعبه في كل الأزمان ... و زي ما بنقول في لحن فاي إيتاف إينف: 'هذا الذي أصعد ذاته ذبيحة مقبولة علي الصليب عن خلاص جنسنا. فاشتمّه أبوه الصالح وقت المساء علي الجلجثة'",
        "هذه الذبيحة الحقيقية هي اللي هنتناول منها كمان شوية (جسد و دم حقيقي يعطَى عنّا خلاصاً و غفراناً للخطايا) ... و البخور طبعاً ذبيحة تُقدَّم أمام الله ( زي ما بنعرف <a href='https://madraset-elshamamsa.com/articles/Taqs/Bo5or.php' target='_blank'> هنا </a> ) و صعوده معناه أن الله يقبل صلوات الشعب المُصلِّى التائب و استراحت أحشاؤه لهذه الرحمة ليرفع الخطايا",
        "و عشان كده اللحن لحن حماسي و عالي (من أول بي لاؤس) لأن رغم التوبة و الحزن على خطايانا كلّنا ثقة إن ربنا هيقبل صلواتنا و توبتنا و يرحمنا"
      ],
      "PictureURL": ""
    }
  ],
  "Intro":
    {
        "IntroText": "الصوم الكبير مميّز بألحانه الحزايني اللي بتزين القداسات و تعمل ليها طعم تاني ... من ضمن الألحان دي مرد الإبركسيس للأيام (من الإثنين للجمعة) ... لحن شاري إفنوتي",
        "icon": "info",
        "iconColor": "primary"
    },
  "Outro": ""
}
-->

<?php

$cardObject = json_decode($articleData["ArticleBody"]);
$introObject = $cardObject->{'Intro'};
$outroObject = $cardObject->{'Outro'};
$Arba3 = $cardObject->{'Arba3'};

if ($articleData["ArticleOutline"] != null) {
    $cardObject = json_decode($articleData["ArticleOutline"]);
    $outlineArticle = $cardObject->{'Outline'};
    $nbSections = sizeof($outlineArticle);
} else {
    $nbSections = 1;
}

?>

<div class="container card p-0">

    <div class="accordion mb-3" id="bodySection">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingArticleBody">
                <button data-mdb-collapse-init class="accordion-button bg-al7an" type="button"
                    data-mdb-toggle="collapse" data-mdb-target="#collapseArticleBody" aria-expanded="true"
                    aria-controls="collapseArticleBody">
                    <i class="fas fa-lightbulb me-2"></i>
                    التأمل
                </button>
            </h2>
            <div id="collapseArticleBody" class="accordion-collapse collapse show" aria-labelledby="headingArticleBody"
                data-mdb-parent="#bodySection">
                <div class="accordion-body text-large text-readable">

                    <?php

                    if ($introObject != "") {
                        if (is_string($introObject))
                            echo '<div class="text-secondary my-3">
                            <i class="fas fa-info-circle text-primary fa-2x me-3"></i>
                            ' . $introObject . '
                        </div>
                        <hr>';
                        else
                            echo '
                        <div class="text-secondary my-3">
                            <i class="fas fa-' . $introObject->{'icon'} . ' ' . $introObject->{'iconColor'} . ' fa-2x me-3"></i>
                            ' . $introObject->{'IntroText'} . '
                        </div>
                        <hr>
                        ';
                    }

                    for ($i = 0; $i < $nbSections; $i++) {
                        echo '
                            <section id="section' . $i . '">';
                        if ($articleData["ArticleOutline"] != null)
                            echo '
                                <h2 class="mb-5">' . $outlineArticle[$i]->{'Title'} . '</h2>';
                        for ($j = 0; $j < sizeof($Arba3); $j++) {
                            $currentRob3 = $Arba3[$j];
                            if ($currentRob3->{'Section'} == $i) {
                                echo '
                                <div class="clearfix mb-5">';
                                if ($Arba3[$j]->{"PictureURL"} != "")
                                    echo '
                                    <div>';
                                echo '
                                        <blockquote class="blockquote bq-la7n mx-3">
                                            <p>';
                                if ($Arba3[$j]->{"Title"} != "")
                                    echo
                                        $Arba3[$j]->{"Title"} . ':
                                                <br>';
                                echo
                                    '<span class="lead">' .
                                    $Arba3[$j]->{"Text"} . '</span>
                                            </p>
                                        </blockquote>
                                        <div class="col-12 text-center" id="col-img-' . $j . '">
                                        <a href="' . $Arba3[$j]->{"PictureURL"} . '">
                                            <img data-lazysrc="' . $Arba3[$j]->{"PictureURL"} . '" class="img-fluid mx-2 mb-3" alt="" id="img-' . $j . '">
                                        </a>
                                    </div>
                                        <div class = "my-3">';
                                $ta2amolatRob3 = $Arba3[$j]->{"Ta2amol"};
                                for ($k = 0; $k < sizeof($ta2amolatRob3); $k++) {
                                    echo '<p><i class="fas fa-lightbulb text-warning me-2"></i>' . $ta2amolatRob3[$k] . '</p>';
                                }
                                echo '
                                        </div>
                                ';
                                echo '
                                </div>';
                                if ($j < sizeof($Arba3) - 1)
                                    echo '
                                <hr class = "my-3">';
                            }
                        }
                        echo '
                            </section>';
                    }

                    if ($outroObject != "") {
                        if (is_string($outroObject))
                            echo '<div class="text-secondary my-3">
                            <i class="fas fa-info-circle text-primary fa-2x me-3"></i>
                            ' . $outroObject . '
                        </div>
                        <hr>';
                        else
                            echo '
                        <hr class="my-3">
                        <div class="text-secondary">
                            <i class="fas fa-' . $outroObject->{'icon'} . ' ' . $outroObject->{'iconColor'} . ' fa-2x me-3"></i>
                            ' . $outroObject->{'OutroText'} . '
                        </div>
                        <hr>
                        ';
                    }

                    ?>
                </div>
            </div>
        </div>
    </div>
</div>