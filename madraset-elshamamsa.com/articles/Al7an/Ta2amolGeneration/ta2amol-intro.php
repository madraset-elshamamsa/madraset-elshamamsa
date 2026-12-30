<?php
if (!isset($ta2amolId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Al7an.php"); </script>';
?>
<?php

$socialObject = json_decode($articleData["ta2amolSocial"]);
$nbLikes = $socialObject->{'nbLikes'};
$nbWhatsapp = $socialObject->{'nbWhatsapp'};
$nbFb = $socialObject->{'nbFb'};
$nbTwitter = $socialObject->{'nbTwitter'};
$nbDownload = $socialObject->{'nbDownload'};

$fullPath = $articleData["pdfPath"];

$socialObject = json_decode($articleData["ta2amolCounters"]);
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
        <h1 class="text-center mx-3 fw-light" id="articleTitle"><?php echo $articleData["Ta2amolTitle"]; ?></h1>
    </div>

    <?php
    if ($articleData["La7nID"] > 0) {
        echo '
    <p class="av-summary">' . $articleData["Summary"] . '</p>';
    }
    ?>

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

<?php
if ($articleData["La7nID"] == 0) {
    echo '
<section class="av-cover">
    <div class="row">
        <div class="col-12 col-md-6 my-2">
                <div class="mx-auto">
                    <img src="' . $articleData["imageURL"] . '" class="img-fluid hover-shadow rounded z-depth-1 mx-auto d-block" alt="" id="articleImage">
                </div>
        </div>
        <div class="col-12 col-md-6 av-summary">
            <ul class="list-unstyled text-large text-readable m-auto">
                ';
    $maktabaLink = $articleData["La7nLink"];
    if ($maktabaLink != "") {
        echo '<li class="my-2"><i class="fas fa-music mx-2"></i>';
        echo '<a href = "' . $maktabaLink . '">سماع اللحن</a>';
        echo "</li>";
    }
    echo '
                <li class="my-2 lead text-center">
                    ' . $articleData["Summary"] . '
                </li>
            </ul>
        </div>
    </div>
</section>
<!-- End intro section -->';
}
?>
</div>
