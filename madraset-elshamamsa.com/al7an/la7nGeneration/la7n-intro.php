<!-- Print the monasba and title of the La7n -->
<?php
// If the data of the la7n is not passed
if (!isset($la7nData))
    // Cannot proceed --> redirect to maktabet el al7an
    echo '<script> location.replace("http://madraset-elshamamsa.com/al7an"); </script>';
?>
<?php

$socialObject = json_decode($la7nData["la7nSocial"]);
$nbLikes = $socialObject->{'nbLikes'};
$nbWhatsapp = $socialObject->{'nbWhatsapp'};
$nbFb = $socialObject->{'nbFb'};
$nbTwitter = $socialObject->{'nbTwitter'};
$nbDownload = $socialObject->{'nbDownload'};

$downloadObject = json_decode($la7nData["pdfPaths"]);
$fullPath = $downloadObject->{'Full'};

?>

<!-- Start intro section -->
<section class="container lv-hero av-hero av-band">
    <div class="av-title">
    <div class="text-center">
        <div class="badge badge-pill" id="la7nBadge">
            #<span id="textTag">
                <?php echo $la7nData["Monasba"]; ?>
            </span>
        </div>
    </div>

    <div class="divider-new mt-2 mb-2">
        <h1 class="text-center mx-3 fw-light" id="la7nTitle"><?php echo $la7nData["La7nTitle"]; ?></h1>
    </div>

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
        </ul>
    </div>


</section>