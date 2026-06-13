<?php
if (!isset($sefrId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/bibleSummary.php"); </script>';
?>
<!-- Format:
{
  "PicturesData":
  [
    {
      "Picture": "https://madraset-elshamamsa.com/articles/Ketab/SefrSummary/Haggai/1.JPG",
      "PictureCaption": "الصورة من موقع <a href='https://bibleproject.com/'>BibleProject</a>",
      "Description": "Haggai/1.txt",
      "Net3allemEh": "لازم نرتّب أولوياتنا في الحياة ... ماينفعش نهمل في علاقتنا بربنا و نكسّل لأي سبب ... و لو كنّا بعدنا أو أهملنا شوية، حالاً نقوم و نتوب و نبني، و إلهنا الطيب يسامحنا و يعطينا بركة على طول",
      "Sala": "يا رب إدّيني أن أريد و أن أعمل لمجد اسمك القدوس"
    },
    {
      "Picture": "https://madraset-elshamamsa.com/articles/Ketab/SefrSummary/Haggai/2.JPG",
      "Description": "Haggai/2.txt",
      "Net3allemEh": "كل واحد ياخد أجرته حسب تعبه ... ماتقارنش إمكانياتك بإمكانيات غيرك فيجيلك صغر نفس ... قول يا رب و اشتغل، و إلهنا الطيب هايتمجّد",
      "Sala": "يا رب إدّيني بركة و عدم يأس أبداً ... خليني أعطيك كل إمكانياتي المحدودة و انت بارك يا من أشبع ال 5 آلاف بسمكتين و 5 خبزات"
    },
    {
      "Picture": "https://madraset-elshamamsa.com/articles/Ketab/SefrSummary/Haggai/3.JPG",
      "Description": "Haggai/3.txt",
      "Net3allemEh": "الخدمة ماتنفعش من غير توبة ... لازم دايماً ألاحظ نفسي و أحاسبها باستمرار، أقدم توبة مستمرة و أسعى للنقاوة",
      "Sala": "يا رب إدّيني إني لا أنشغل عنك بالعمل لحسابك ... خليني دايماً أفهم إن التوبة أهم حاجة حتى لا أُرفض"
    },
    {
      "Picture": "https://madraset-elshamamsa.com/articles/Ketab/SefrSummary/Haggai/4.JPG",
      "Description": "Haggai/4.txt",
      "Net3allemEh": "يوم الرب يوم مخوف للأشرار لكن يوم مجد لكل من يجعل قلبه على طريقه و لا يغيب عنه هذا اليوم، و يداوم باستمرار على التوبة",
      "Sala": "يا رب إدّيني حياة توبة نقية دائمة كي أستحق سماع صوتك المملوء فرحاً و أكون كالخاتم في يدك"
    }
  ]
}
-->

<?php

$cardObject = !empty($sefrData["SefrText"]) ? json_decode($sefrData["SefrText"]) : null;
$picturesData = is_object($cardObject) ? ($cardObject->{'PicturesData'} ?? []) : [];

$cdnContentPrefix = "https://assets.madraset-elshamamsa.com/content/articles/Ketab/SefrSummary/";

$impVerseObject = !empty($sefrData["importantVerses"]) ? json_decode($sefrData["importantVerses"]) : null;
$importantData = is_object($impVerseObject) ? ($impVerseObject->{'tafsirData'} ?? []) : [];
$tafsirVerseObject = !empty($sefrData["tafsirVerses"]) ? json_decode($sefrData["tafsirVerses"]) : null;
$tafsirData = is_object($tafsirVerseObject) ? ($tafsirVerseObject->{'tafsirData'} ?? []) : [];


?>

<div class="container card p-0">

    <div class="accordion mb-3" id="picturesSection">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingSefrPictures">
                <button data-mdb-collapse-init class="accordion-button" type="button" data-mdb-toggle="collapse"
                    data-mdb-target="#collapseSefrPictures" aria-expanded="true" aria-controls="collapseSefrPictures">
                    <i class="fas fa-images me-2"></i>
                    ملخص السفر
                </button>
            </h2>
            <div id="collapseSefrPictures" class="accordion-collapse collapse show"
                aria-labelledby="headingSefrPictures" data-mdb-parent="#picturesSection">
                <div class="accordion-body text-large">

                    <?php
                    for ($i = 0; $i < sizeof($picturesData); $i++) {
                        $currentObj = $outlineSefr[$i];
                        $figCaption = "";
                        if (($picturesData[$i]->{"PictureCaption"} ?? null) != null)
                            $figCaption = $picturesData[$i]->{"PictureCaption"};

                        echo '
                            <section id="section' . $i . '">
                                <h2 class="text-primary fw-light"> # ' . ($i + 1) . ': ' . $outlineSefr[$i]->{'Title'} . '</h2>
                                <span class="badge badge-primary">' . $currentObj->{'Verses'} . '</span>

                            <div class="clearfix mb-5 mt-3">
                                <div class="float-lg-end col-12 text-center my-3" id="col-img-' . $i . '">
                                    <figure class="figure mx-2 mb-3">
                                        <img data-lazysrc="' . $picturesData[$i]->{"Picture"} . '" class="img-fluid" alt="" id="img-' . $i . '">
                                        <figcaption class="figure-caption text-info">' . $figCaption . '</figcaption>
                                    </figure>
                                </div>
                                <div class="text-large text-readable">';

                        $description = file_get_contents($cdnContentPrefix . $picturesData[$i]->{"Description"});
                        $description = str_replace("indigo-text", "text-primary", $description);
                        $description = str_replace("badge bg-success-soft", "badge badge-primary", $description);
                        echo $description;
                        echo '
                                </div>
                            </div>

                            ';
                        for ($j = 0; $j < sizeof($importantData); $j++) {
                            $currentVerseId = $importantData[$j]->{"sectionID"};
                            if ($currentVerseId == $i) {
                                $currentTa2amol = $importantData[$j]->{"Ta2amol"};
                                echo '
                                        <blockquote class="blockquote bq-primary mx-3 text-readable">
                                            <p class="text-large fw-bold text-primary mb-0">' . $importantData[$j]->{"Verse"} . '</p>
                                            <small class="text-secondary">' . $importantData[$j]->{"Shahed"} . '</small>
                                        </blockquote>
                                        <ul class="list-unstyled text-readable">';
                                for ($k = 0; $k < sizeof($currentTa2amol); $k++)
                                    echo '<li>
                                                <span class="badge badge-rounded-circle badge-secondary me-2">
                                                    <i class="fa fa-bookmark"></i>
                                                </span>' . $currentTa2amol[$k] . '
                                            </li>';
                                echo '</ul>';
                            }
                        }

                        for ($j = 0; $j < sizeof($tafsirData); $j++) {
                            $currentVerseId = $tafsirData[$j]->{"sectionID"};
                            if ($currentVerseId == $i) {
                                $currentTa2amol = $tafsirData[$j]->{"Ta2amol"};
                                echo '
                                        <blockquote class="blockquote bq-primary mx-3 text-readable">
                                            <p class="text-large fw-bold text-primary mb-0">' . $tafsirData[$j]->{"Verse"} . '</p>
                                            <small class="text-secondary">' . $tafsirData[$j]->{"Shahed"} . '</small>
                                        </blockquote>
                                        <ul class="list-unstyled text-readable">';
                                for ($k = 0; $k < sizeof($currentTa2amol); $k++)
                                    echo '<li>
                                                <span class="badge badge-rounded-circle badge-secondary me-2">
                                                    <i class="fa fa-lightbulb"></i>
                                                </span>' . $currentTa2amol[$k] . '
                                            </li>';
                                echo '</ul>';
                            }
                        }

                        echo '

                            <blockquote class="blockquote bq-info mx-3 text-readable">
                            <p class="bq-title mb-2 pb-0">نتعلّم إيه؟</p>
                            <p class = "text-large mb-0">' . $picturesData[$i]->{"Net3allemEh"} . '</p>
                            <small class="text-secondary mb-3"><i class="fas fa-praying-hands me-2 text-warning"></i>' . $picturesData[$i]->{"Sala"} . '</small>
                            </blockquote>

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
