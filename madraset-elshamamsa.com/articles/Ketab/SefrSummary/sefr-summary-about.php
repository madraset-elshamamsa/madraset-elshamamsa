<?php
if (!isset($sefrId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/bibleSummary.php"); </script>';
?>
<!-- Format:
{
    "Picture": "https://madraset-elshamamsa.com/articles/Ketab/SefrSummary/Haggai/Haggai.jpg",
    "PictureCaption": "الصورة من موقع <a href='https://bibleproject.com/'>BibleProject</a>",
    "About": "Haggai/Haggai.txt"
}
-->

<?php

$cdnContentPrefix = "https://assets.madraset-elshamamsa.com/content/articles/Ketab/SefrSummary/";

$cardObject = json_decode($sefrData["sefrCard"]);
if (!is_null($cardObject)) {
    $pictureSefr = $cardObject->{'Picture'};
    $aboutSefr = $cardObject->{'About'};
}

$katebObject = json_decode($sefrData["katebCard"]);
if (!is_null($katebObject)) {
    $pictureAuthor = $katebObject->{'Picture'};
    $aboutAuthor = $katebObject->{'About'};
}

if (!is_null($cardObject)) {

    $figCaption = "";
    if ($cardObject->{"PictureCaption"} != null)
        $figCaption = $cardObject->{"PictureCaption"};

    echo '

<div class="container card p-0">

    <div class="accordion mb-3" id="aboutSection">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingSefrCard">
                <button data-mdb-collapse-init class="accordion-button" type="button" data-mdb-toggle="collapse" data-mdb-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                    <i class="fas fa-info me-2"></i>
                    عن السفر
                </button>
            </h2>
            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingSefrCard" data-mdb-parent="#aboutSection">
                <div class="accordion-body text-large">
                    <div class="clearfix">
                        <div class="float-md-end col-12 col-md-6 text-center">';
    echo '
                <figure class="figure mx-2 mb-3">
                    <img data-lazysrc="' . $pictureSefr . '" class="img-fluid mx-auto mx-md-2 mb-3 shadow-2-strong" alt="" id="sefrImage">
                    <figcaption class="figure-caption text-info">' . $figCaption . '</figcaption>
                </figure>';
    echo '
                        </div>
                        <div class="text-readable">';
    if (!is_null($katebObject)) {
        echo '	<i class="fas fa-pencil-alt me-2 text-primary"></i>
                                    <span class="font-weight-bold">
                                    عن الكاتب:
                                    </span>';
        $aboutAuthor = file_get_contents($cdnContentPrefix . $aboutAuthor);
        $aboutAuthor = str_replace("text-success", "text-primary", $aboutAuthor);
        $aboutAuthor = str_replace("indigo-text", "text-primary", $aboutAuthor);
        echo $aboutAuthor;
    }
    $aboutSefr = file_get_contents($cdnContentPrefix . $aboutSefr);
    $aboutSefr = str_replace("text-success", "text-primary", $aboutSefr);
    $aboutSefr = str_replace("indigo-text", "text-primary", $aboutSefr);
    echo $aboutSefr;
    echo '
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>';
}
?>