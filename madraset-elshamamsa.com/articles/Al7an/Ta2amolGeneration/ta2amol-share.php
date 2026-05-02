<?php
if (!isset($ta2amolId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Al7an.php"); </script>';
?>
<!-- Format:
{
    "nbLikes": 0,
    "nbWhatsapp": 0,
    "nbFb": 0,
    "nbTwitter": 0,
    "nbDownload": 0
}
-->

<!-- Format:
{
  "nbViews": 0,
}
-->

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

include $_SERVER['DOCUMENT_ROOT'] . "/trophies/ta2amolat.html";

?>

<!-- Alerts -->
<div data-mdb-alert-init id="alertLike" role="alert" data-mdb-color="info" data-mdb-position="top-right" data-mdb-stacking="true" data-mdb-width="300px" data-mdb-append-to-body="true" data-mdb-hidden="true" data-mdb-autohide="true" data-mdb-delay="5000" class="alert fade">
    <i class="fas fa-check me-2"></i>
    زودنا التأمل في
    <a href="https://madraset-elshamamsa.com/myAccount.php" class="alert-link me-1">صفحة (حسابي)</a>
</div>
<div data-mdb-alert-init id="alertUnlike" role="alert" data-mdb-color="info" data-mdb-position="top-right" data-mdb-stacking="true" data-mdb-width="300px" data-mdb-append-to-body="true" data-mdb-hidden="true" data-mdb-autohide="true" data-mdb-delay="5000" class="alert fade">
    <i class="fas fa-check me-2"></i>
    شيلنا التأمل من
    <a href="https://madraset-elshamamsa.com/myAccount.php" class="alert-link me-1">صفحة (حسابي)</a>
</div>
<div data-mdb-alert-init id="alertLogin" role="alert" data-mdb-color="info" data-mdb-position="top-right" data-mdb-stacking="true" data-mdb-width="500px" data-mdb-append-to-body="true" data-mdb-hidden="true" data-mdb-autohide="true" data-mdb-delay="5000" class="alert fade">
    <i class="fas fa-check me-2"></i>
    اعمل
    <a href="https://madraset-elshamamsa.com/login.php" class="alert-link me-1">Log In</a>
    عشان نقدر نحتفظ لك بالتأملات اللي بتحبها
</div>

<div class="container card p-0 d-print-none">
    <div class="bg-light text-center py-3">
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
</div>