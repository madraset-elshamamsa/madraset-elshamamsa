<?php
if (!isset($articleId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/General.php"); </script>';
?>

<?php

$decodeJsonObject = static function ($json) {
    if (!is_string($json) || trim($json) === '') {
        return new stdClass();
    }

    $decoded = json_decode($json);
    return is_object($decoded) ? $decoded : new stdClass();
};

$socialObject = $decodeJsonObject($articleData["ma3lomaSocial"] ?? null);
$nbLikes = $socialObject->{'nbLikes'} ?? 0;
$nbWhatsapp = $socialObject->{'nbWhatsapp'} ?? 0;
$nbFb = $socialObject->{'nbFb'} ?? 0;
$nbTwitter = $socialObject->{'nbTwitter'} ?? 0;
$nbDownload = $socialObject->{'nbDownload'} ?? 0;

$fullPath = $articleData["pdfPath"] ?? $articleData["PdfPath"] ?? "";

$socialObject = $decodeJsonObject($articleData["ma3lomaCounters"] ?? null);
$nbViews = $socialObject->{'nbViews'} ?? 0;

?>

<?php
if ($articleData["Category"] == "معلومة تاريخية")
    $currentColor = "bg-tari5";
else if ($articleData["Category"] == "معلومة كتابية")
    $currentColor = "badge-primary";
else if ($articleData["Category"] == "معلومة كنسية")
    $currentColor = "bg-taqs-dark";
else
    $currentColor = "bg-ma3loma-dark";
?>

<!-- Start intro section -->
<section class="container bg-white mt-1 mb-2 py-2">
    <div class="text-center">
        <div class="badge badge-pill <?php echo $currentColor; ?> " id="articleBadge">
            #<span id="textTag">
                <?php echo $articleData['Category']; ?>
            </span>
        </div>
    </div>
    <div class="divider-new mt-2 mb-2">
        <h1 class="text-center mx-3 fw-light" id="articleTitle"><?php echo $articleData["Ma3lomaTitle"]; ?></h1>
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
            <?php if ($fullPath !== ""): ?>
            <li class="list-inline-item">
                <span id="downloadCounter" class="badge rounded-pill badge-notification bg-danger"
                    style="display:none; z-index: 100;"></span>
                <a class="btn btn-info btn-md btn-floating lift-landkit" role="button" onclick="downloadArticle();"
                    aria-label="Download"><i class="fas fa-download fa-lg"></i></a>
            </li>
            <?php endif; ?>
            <li class="list-inline-item">
                <span id="viewCounter" class="badge rounded-pill badge-notification bg-danger"
                    style="display:none; z-index: 100;"></span>
                <span class="btn btn-secondary btn-md btn-floating">
                    <i class="fas fa-glasses fa-lg"> </i>
                </span>
            </li>
        </ul>
    </div>

    <?php
    /*$authorsObject = json_decode($articleData["Ma3lomaAuthor"]);
    $authorsText = $authorsObject->{'author'};*/
    echo '
        <div class="d-flex justify-content-center">
        <p class="indigo-text small me-2 mb-0">';
    /*
    echo '
    <i class="fas fa-pen mx-2"></i>';
for ($loopCounter = 0; $loopCounter < sizeof($authorsText); $loopCounter++) {
    if ($loopCounter > 0)
        echo ' - ';
    echo $authorsText[$loopCounter];
}
echo '
    </p>';*/
    if ($articleData["readingTime"] > 0) {
        echo '<p class="indigo-text small mb-0"> <i class="fas fa-clock mx-2"></i>' . $articleData["readingTime"];
        if ($articleData["readingTime"] == 10 || $articleData["readingTime"] == 5)
            echo
                " دقايق قراية </p>";
        else
            echo
                " دقيقة قراية </p>";
    }
    echo '</div>';
    ?>
</section>
<!-- End intro section -->

<section class="container mt-1 mb-2 py-2">
    <div class="row">
        <div class="col-12 col-md-6 my-2">
            <div class="mx-auto">
                <img src="<?php echo $articleData["imageURL"] ?>"
                    class="img-fluid hover-shadow rounded z-depth-1 mx-auto d-block" alt="" id="articleImage">
            </div>
        </div>
        <div class="col-12 col-md-6 p-3 card bg-white shadow-2 border my-auto">
            <p class="my-2 lead text-center"><?php echo $articleData["Summary"] ?></p>
        </div>
    </div>
</section>
<!-- End intro section -->