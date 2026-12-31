<?php
if (!isset($articleId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Taqs.php"); </script>';
?>

<?php

$socialObject = json_decode($articleData["Social"]);
$nbLikes = $socialObject->{'nbLikes'};
$nbWhatsapp = $socialObject->{'nbWhatsapp'};
$nbFb = $socialObject->{'nbFb'};
$nbTwitter = $socialObject->{'nbTwitter'};
$nbDownload = $socialObject->{'nbDownload'};

$fullPath = $articleData["PdfPath"];

$socialObject = json_decode($articleData["Counters"]);
$nbViews = $socialObject->{'nbViews'};

?>

<!-- Start intro section -->
<div class="container lv-hero av-hero">
<section class="av-title">
    <div class="text-center">
        <div class="badge badge-pill" id="articleBadge">
        #<span id="textTag">
                <?php echo $articleData['Category']; ?>
            </span>
        </div>
    </div>

    <div class="divider-new mt-2 mb-2">
        <h1 class="text-center mx-3 fw-light" id="articleTitle"><?php echo $articleData["Title"]; ?></h1>
    </div>

    <div class="av-social d-print-none">
        <ul class="list-unstyled list-inline mb-0">
            <li class="list-inline-item">
                <span id="likeCounter" class="badge rounded-pill badge-notification bg-danger" style="display:none; z-index: 100;"></span>
                <a id="likeBtn" onclick="likeArticle();" class="btn btn-warning btn-md btn-floating lift-landkit" role="button">
                    <i id="likeFa" class="far fa-star fa-lg"></i>
                </a>
            </li>
            <li class="list-inline-item">
                <span id="whCounter" class="badge rounded-pill badge-notification bg-danger" style="display:none; z-index: 100;"></span>
                <a onclick="shareArticleWhatsapp();" class="btn btn-success btn-md btn-floating lift-landkit" role="button">
                    <i class="fab fa-whatsapp fa-lg"> </i>
                </a>
            </li>
            <li class="list-inline-item">
                <span id="fbCounter" class="badge rounded-pill badge-notification bg-danger" style="display:none; z-index: 100;"></span>
                <a onclick="shareArticleFb();" class="btn btn-primary btn-md btn-floating lift-landkit" role="button">
                    <i class="fab fa-facebook fa-lg"> </i>
                </a>
            </li>
            <li class="list-inline-item">
                <span id="twCounter" class="badge rounded-pill badge-notification bg-danger" style="display:none; z-index: 100;"></span>
                <a onclick="shareArticleTwitter();" class="btn btn-dark btn-md btn-floating lift-landkit" role="button">
                    <i class="fab fa-x-twitter fa-lg"> </i>
                </a>
            </li>
            <li class="list-inline-item">
                <span id="downloadCounter" class="badge rounded-pill badge-notification bg-danger" style="display:none; z-index: 100;"></span>
                <a class="btn btn-info btn-md btn-floating lift-landkit" role="button" onclick="downloadArticle();"><i class="fas fa-download fa-lg"></i></a>
            </li>
            <li class="list-inline-item">
                <span id="viewCounter" class="badge rounded-pill badge-notification bg-danger" style="display:none; z-index: 100;"></span>
                <a class="btn btn-secondary btn-md btn-floating">
                    <i class="fas fa-glasses fa-lg"> </i>
                </a>
            </li>
        </ul>
    </div>

</section>
<section class="av-cover">
    <div class="row">
        <div class="col-12 col-md-6 my-2">
                <div class="mx-auto">
                    <img src="<?php echo $articleData["ImageURL"] ?>" class="img-fluid mx-auto d-block" alt="" id="articleImage">
                </div>
        </div>
        <div class="col-12 col-md-6 av-summary">
            <p class="my-2 lead text-center"><?php echo  $articleData["Summary"] ?></p>
        </div>
    </div>
</section>
</div>
<!-- End intro section -->
