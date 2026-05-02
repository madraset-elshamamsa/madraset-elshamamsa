<?php
if (!isset($cartoonData))
    // Cannot proceed --> redirect to maktabet el wa3zat
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Cartoon.php"); </script>';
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
  "nbViews": 0
}
-->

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

<div class="container card p-0 d-print-none">

    <div class="accordion mb-3" id="shareSection">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingShare">
                <button class="accordion-button bg-cartoon" type="button" data-mdb-toggle="collapse" data-mdb-target="#collapseShare" aria-expanded="true" aria-controls="collapseShare">
                    <i class="fas fa-share-square me-2"></i>
                    عجبك الكارتون؟
                </button>
            </h2>
            <div id="collapseShare" class="accordion-collapse collapse show" aria-labelledby="headingShare" data-mdb-parent="#shareSection">
                <div class="accordion-body">

                    <?php
                    echo '
                            <ul class="list-unstyled text">';
                    if ($userExists == 0) {
                        // User is not in DB --> olloh e3mel account w e7tefez bih
                        echo '<li class-"my-2"><i class="fas fa-user-plus me-2 fa-2x text-muted"></i>
                                    تقدر تعمل
                                    <a href="http://madraset-elshamamsa.com/signup.php"> account </a>
                                    على الموقع من هنا و تحتفظ بالكارتون على صفحة ال
                                    <a href="https://madraset-elshamamsa.com/myAccount.php"> account </a>
                                    بتاعك
                                    </li>';
                    } else {
                        // Include possible modals to display
                        include $_SERVER['DOCUMENT_ROOT']."/trophies/cartoon.html";
                        // User in our DB
                        echo '<li class="my-2">
                                        <span id = "likeCounter" class="badge rounded-pill badge-notification bg-danger" style="display:none; z-index: 100;"></span>
                                        <a id = "likeBtn" onclick="likeArticle();" class="btn btn-primary btn-md btn-floating lift-landkit me-2" role="button" style="background-color: #3b5998;" >
                                            <i id = "likeFa" class="far fa-star fa-lg"></i>
                                        </a>
                                        لو عملت
                                            like 
                                        للكارتون، هاتقدر تحتفظ بيه في صفحة ال
                                        <a href="https://madraset-elshamamsa.com/myAccount.php"> account
                                        بتاعك </a>
                                    </li>';
                    }
                    echo '<li><i class="fas fa-share me-2 fa-2x text-muted my-2"></i>
                                تقدر تعمل
                                 share 
                                للصفحة دي 
                                مع أصحابك و كنيستك عشان نستفيد بالكارتون ده مع بعض
                                </li>
                                <ul class="list-unstyled list-inline my-4">
                                    <li class="list-inline-item">
                                        <span id = "viewCounter" class="badge rounded-pill badge-notification bg-danger" style="display:none; z-index: 100;"></span>
                                        <a class="btn btn-primary btn-md btn-floating" style="background-color: #4b515d;">
                                            <i class="fas fa-glasses fa-lg"> </i>
                                        </a>
                                    </li>
                                    <li class="list-inline-item">
                                        <span id = "fbCounter" class="badge rounded-pill badge-notification bg-danger" style="display:none; z-index: 100;"></span>
                                        <a onclick="shareArticleFb();" class="btn btn-primary btn-md btn-floating lift-landkit" role="button" style="background-color: #3b5998;">
                                            <i class="fab fa-facebook fa-lg"> </i>
                                        </a>
                                    </li>
                                    <li class="list-inline-item">
                                        <span id = "twCounter" class="badge rounded-pill badge-notification bg-danger" style="display:none; z-index: 100;"></span>
                                        <a onclick="shareArticleTwitter();" class="btn btn-primary btn-md btn-floating lift-landkit" role="button" style="background-color: #55acee;">
                                            <i class="fab fa-twitter fa-lg"> </i>
                                        </a>
                                    </li>
                                    <li class="list-inline-item">
                                        <span id = "whCounter" class="badge rounded-pill badge-notification bg-danger" style="display:none; z-index: 100;"></span>
                                        <a onclick="shareArticleWhatsapp();" class="btn btn-primary btn-md btn-floating lift-landkit" role="button" style="background-color: #56b68b;">
                                            <i class="fab fa-whatsapp fa-lg"> </i>
                                        </a>
                                    </li>
                                </ul>';

                    echo '<li class="my-2">
                                <span id = "downloadCounter" class="badge rounded-pill badge-notification bg-danger" style="display:none; z-index: 100;"></span>
                                <a class="btn btn-info btn-md btn-floating lift-landkit me-2" role="button" onclick="downloadArticle();"><i class="fas fa-download fa-lg"></i></a>
                                تقدر تعمل download للصفحة دي على الجهاز بتاعك 
                                </li>';

                    echo '</ul>';
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>