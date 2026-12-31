<?php
if (!isset($cartoonData))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Cartoon.php"); </script>';
?>
<?php

$socialObject = json_decode($cartoonData["SocialCounters"]);
$nbLikes = $socialObject->{'nbLikes'};
$nbWhatsapp = $socialObject->{'nbWhatsapp'};
$nbFb = $socialObject->{'nbFb'};
$nbTwitter = $socialObject->{'nbTwitter'};
$nbDownload = $socialObject->{'nbDownload'};

$fullPath = $cartoonData["PdfPath"];

$socialObject = json_decode($cartoonData["cartoonCounters"]);
$nbViews = $socialObject->{'nbViews'};

?>

<!-- Start intro section -->
<section class="container lv-hero av-hero av-title av-theatre">
    <?php if ($cartoonData["Shahed"])
        echo '
    <div class="text-center">
        <p class="badge badge-pill bg-cartoon-dark h6 mb-0" id="articleBadge">
            # <span id="textTag">
                ' . $cartoonData["Shahed"] . '
            </span>
        </p>
    </div>';
    ?>

    <div class="divider-new mt-0 mb-2">
        <h1 class="text-center mx-3 fw-light" id="cartoonTitle"><?php echo $cartoonData["CartoonTitle"]; ?></h1>
    </div>

    <?php include("cartoon-video.php"); ?>

    <div class="av-under">
    <div class="av-social d-print-none">
        <ul class="list-unstyled list-inline mb-0">
            <li class="list-inline-item">
                <span id="likeCounter" class="badge rounded-pill badge-notification bg-danger"
                    style="display:none; z-index: 100;"></span>
                <a id="likeBtn" onclick="likeArticle();" class="btn btn-warning btn-md btn-floating lift-landkit"
                    role="button">
                    <i id="likeFa" class="far fa-star fa-lg"></i>
                </a>
            </li>
            <li class="list-inline-item">
                <span id="whCounter" class="badge rounded-pill badge-notification bg-danger"
                    style="display:none; z-index: 100;"></span>
                <a onclick="shareArticleWhatsapp();" class="btn btn-success btn-md btn-floating lift-landkit"
                    role="button">
                    <i class="fab fa-whatsapp fa-lg"> </i>
                </a>
            </li>
            <li class="list-inline-item">
                <span id="fbCounter" class="badge rounded-pill badge-notification bg-danger"
                    style="display:none; z-index: 100;"></span>
                <a onclick="shareArticleFb();" class="btn btn-primary btn-md btn-floating lift-landkit" role="button">
                    <i class="fab fa-facebook fa-lg"> </i>
                </a>
            </li>
            <li class="list-inline-item">
                <span id="twCounter" class="badge rounded-pill badge-notification bg-danger"
                    style="display:none; z-index: 100;"></span>
                <a onclick="shareArticleTwitter();" class="btn btn-dark btn-md btn-floating lift-landkit" role="button">
                    <i class="fab fa-x-twitter fa-lg"> </i>
                </a>
            </li>
            <li class="list-inline-item">
                <span id="downloadCounter" class="badge rounded-pill badge-notification bg-danger"
                    style="display:none; z-index: 100;"></span>
                <a class="btn btn-info btn-md btn-floating lift-landkit" role="button" onclick="downloadArticle();"><i
                        class="fas fa-download fa-lg"></i></a>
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

    <div class="av-summary lead">
        <?php echo $cartoonData["CartoonSummary"]; ?>
    </div>
    </div>

</section>
<!-- End intro section -->