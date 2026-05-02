<?php
if (!isset($articleId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Taqs.php"); </script>';
?>
<!-- Format:
{
  "Outline": [
    {
      "Title": "قصة القداس الحبشي",
      "Description": "أصل القداس الحبشي و إزاي وصل مصر"
    },
    {
      "Title": "طقس القداس الحبشي",
      "Description": "ترتيب صلوات القداس الحبشي"
    },
    {
      "Title": "أجزاء من القداس الحبشي",
      "Description": "تأملات في الكلمات الجميلة و القوية للقداس الحبشي"
    },
    {
      "Title": "سماع القداس الحبشي",
      "Description": "نسخة مشهورة و رائعة من القداس الحبشي"
    }
  ]
}
-->

<?php

if ($articleData["ArticleOutline"] != null) {
    $cardObject = json_decode($articleData["ArticleOutline"]);
    $outlineArticle = $cardObject->{'Outline'};

    echo '

<div class="container card p-0">

    <div class="accordion mb-3" id="summarySection">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingArticleSummary">
                <button data-mdb-collapse-init class="accordion-button bg-taqs-dark" type="button" data-mdb-toggle="collapse" data-mdb-target="#collapseArticleSummary" aria-expanded="true" aria-controls="collapseArticleSummary">
                    <i class="fas fa-list-ol me-2"></i>
                    ترتيب الصفحة
                </button>
            </h2>
            <div id="collapseArticleSummary" class="accordion-collapse collapse show" aria-labelledby="headingArticleSummary" data-mdb-parent="#summarySection">
                <div class="accordion-body">';
    $introArticle = $articleData["introArticle"];
    if ($introArticle != "")
        echo '<div class ="my-2 col-12 col-md-10 col-lg-8 mx-auto text-large">
    <i class="fas fa-lightbulb text-warning me-2"></i>' . $introArticle . '</div><hr class="my-3">';

    $soundCloudUrl = $articleData["SoundCloudUrl"];
    if ($soundCloudUrl != "")
        echo '<div class="alert alert-warning container text-large text-center rounded" role="alert">
	<i class="fab fa-soundcloud fa-lg me-2"></i>
	تقدر نسمع من اجتماع الشمامسة على
	<a href="https://soundcloud.com/shamamsa-mef/'.$soundCloudUrl.'" class="alert-link">
		قناة المدرسة على SoundCloud
	</a>
</div>';

    for ($i = 0; $i < sizeof($outlineArticle); $i++) {
        $currentObj = $outlineArticle[$i];

        echo '
                        <div class ="d-flex align-items-center my-2 col-12 col-md-10 offset-md-1 col-lg-8 offset-lg-2">
                            <div class = "me-3">
                                <a class="text-secondary" onclick="document.getElementById(\'section' . $i . '\').scrollIntoView();" >
                                    <i class="fas fa-2x fa-link"></i>
                                </a>
                            </div>
                            <div>
                                <h5 class="">' . $currentObj->{'Title'} . '</h5>
                                <p class="text-large fw-light">' . $currentObj->{'Description'} . '</p>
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
