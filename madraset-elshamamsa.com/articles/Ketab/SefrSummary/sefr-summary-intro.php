<?php
if (!isset($sefrId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/bibleSummary.php"); </script>';
?>

<?php

$decodeJsonObject = static function ($json) {
    if (!is_string($json) || trim($json) === '') {
        return new stdClass();
    }

    $decoded = json_decode($json);
    return is_object($decoded) ? $decoded : new stdClass();
};

$socialObject = $decodeJsonObject($sefrData["Social"] ?? null);
$nbLikes = $socialObject->{'nbLikes'} ?? 0;
$nbWhatsapp = $socialObject->{'nbWhatsapp'} ?? 0;
$nbFb = $socialObject->{'nbFb'} ?? 0;
$nbTwitter = $socialObject->{'nbTwitter'} ?? 0;
$nbDownload = $socialObject->{'nbDownload'} ?? 0;

$fullPath = $sefrData["pdfPath"] ?? "";

$socialObject = $decodeJsonObject($sefrData["Counters"] ?? null);
$nbViews = $socialObject->{'nbViews'} ?? 0;

?>

<?php
$socialObject = $decodeJsonObject($sefrData["Summary"] ?? null);
$she3ar = $socialObject->{'She3ar'} ?? "";
$mola5as = $socialObject->{'Mola5as'} ?? "";
$coverImage = $socialObject->{'coverImagePath'} ?? "";
$originalVideo = $socialObject->{'videoPath'} ?? "";
?>

<!-- Start intro section -->
<section class="container bg-white mt-1 mb-2 py-2">
    <div class="text-center">
        <span class="badge badge-pill badge-primary h6"
            id="sefrBadge"><i>#<?php echo $sefrData["Category"]; ?></i></span>
    </div>

    <div class="divider-new mt-0 mb-2">
        <h1 class="text-center mx-3 fw-light" id="sefrTitle"><?php echo $sefrData["Title"]; ?></h1>
    </div>

    <div class="bg-light text-center py-3 d-print-none">
        <ul class="list-unstyled list-inline mb-0">
            <li class="list-inline-item">
                <span id="likeCounter" class="badge rounded-pill badge-notification bg-danger"
                    style="display:none; z-index: 100;"></span>
                <a id="likeBtn" onclick="likeArticle();" class="btn btn-warning btn-md btn-floating lift-landkit"
                    role="button" aria-label="Like">
                    <i id="likeFa" class="far fa-star fa-lg"></i>
                </a>
            </li>
            <li class="list-inline-item">
                <span id="whCounter" class="badge rounded-pill badge-notification bg-danger"
                    style="display:none; z-index: 100;"></span>
                <a onclick="shareArticleWhatsapp();" class="btn btn-success btn-md btn-floating lift-landkit"
                    role="button" aria-label="Whatsapp Share">
                    <i class="fab fa-whatsapp fa-lg"> </i>
                </a>
            </li>
            <li class="list-inline-item">
                <span id="fbCounter" class="badge rounded-pill badge-notification bg-danger"
                    style="display:none; z-index: 100;"></span>
                <a onclick="shareArticleFb();" class="btn btn-primary btn-md btn-floating lift-landkit" role="button"
                    aria-label="Facebook Share">
                    <i class="fab fa-facebook fa-lg"> </i>
                </a>
            </li>
            <li class="list-inline-item">
                <span id="twCounter" class="badge rounded-pill badge-notification bg-danger"
                    style="display:none; z-index: 100;"></span>
                <a onclick="shareArticleTwitter();" class="btn btn-dark btn-md btn-floating lift-landkit" role="button"
                    aria-label="X / Twitter Share">
                    <i class="fab fa-x-twitter fa-lg"> </i>
                </a>
            </li>
            <li class="list-inline-item">
                <span id="downloadCounter" class="badge rounded-pill badge-notification bg-danger"
                    style="display:none; z-index: 100;"></span>
                <a class="btn btn-info btn-md btn-floating lift-landkit" role="button" onclick="downloadArticle();"
                    aria-label="Download"><i class="fas fa-download fa-lg"></i></a>
            </li>
            <li class="list-inline-item">
                <span id="viewCounter" class="badge rounded-pill badge-notification bg-danger"
                    style="display:none; z-index: 100;"></span>
                <a class="btn btn-secondary btn-md btn-floating">
                    <i class="fas fa-glasses fa-lg"> </i>
                </a>
            </li>
        </ul>
    </div>

    <div class="alert alert-primary p-2 col-12 col-lg-10 offset-lg-1 lead fw-normal">
        <div class="col-12 col-lg-10 offset-lg-1">
            <p class="text-center fw-bold">
                <?php echo $she3ar; ?>
            </p>
        </div>
        <?php echo $mola5as; ?>
    </div>

</section>
<!-- End intro section -->