<?php
if (!isset($articleData))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Coptic.php"); </script>';
?>

<?php

$socialObject = json_decode($articleData["SocialCounters"]);
$nbLikes = $socialObject->{'nbLikes'};
$nbWhatsapp = $socialObject->{'nbWhatsapp'};
$nbFb = $socialObject->{'nbFb'};
$nbTwitter = $socialObject->{'nbTwitter'};
$nbDownload = $socialObject->{'nbDownload'};

$fullPath = $articleData["pdfPath"];

$socialObject = json_decode($articleData["darsCounters"]);
$nbViews = $socialObject->{'nbViews'};
?>

<?php
$levelArray = array("درس أساسي", "درس متوسط", "درس متقدّم");
$colorArray = array("bg-success", "bg-primary", "bg-danger");
$currentLevel = $levelArray[$articleData["DifficultyLevel"] - 1];
$currentColor = $colorArray[$articleData["DifficultyLevel"] - 1];
?>

<!-- Start intro section -->
<section class="container bg-white mt-1 mb-2 py-2">
    <div class="text-center">
        <?php echo '<span class="badge badge-pill ' . $currentColor . '" id="articleBadge">#' . $currentLevel . '</span>'; ?>
    </div>

    <div class="divider-new mt-2 mb-2">
        <h1 class="text-center mx-3 fw-light" id="articleTitle"><?php echo $articleData["DarsTitle"]; ?></h1>
    </div>

    <div class="bg-light text-center py-3 d-print-none">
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

</section>
<!-- End intro section -->

<section class="container card my-4">
    <div class="row align-items-center gx-3">
        <div class="col-md-4 px-0">
            <div class="rounded text-center position-relative">
                <?php
                echo '<img data-lazysrc="' . $articleData["imageURL"] . '" class="img-fluid" alt="">';
                ?>
                <div class="d-none d-md-inline shape shape-left shape-fluid-y svg-shim text-white">
                    <svg viewBox="0 0 112 690" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M0 0h62.759v172C38.62 384 112 517 112 517v173H0V0z" fill="currentColor"></path>
                    </svg>
                </div>
            </div>
        </div>
        <div class="col-md-8 py-3">
            <div class="p-2 lead my-2">
                <?php echo $articleData["DarsHeadline"]; ?>
            </div>
            <?php
            $Prerequisites = $articleData["DarsPrerequisites"];
            if ($Prerequisites != NULL) {
                $PreReqObject = json_decode($Prerequisites);
                $preReqEntries = is_object($PreReqObject) ? ($PreReqObject->{'Prerequisites'} ?? []) : [];
                echo '
                <div class="d-print-none">
                <hr>
                <p>
                    قبل الدرس ده لازم تكون عارف
                </p>
                <ul class="list-unstyled">';
                for ($loopCounter = 0; $loopCounter < sizeof($preReqEntries); $loopCounter++) {
                    $knowsDars = 0;
                    if ($userLoggedIn == 1) {
                        foreach ($learntDorosResult as $id) {
                            if ($id == $preReqEntries[$loopCounter]->{'DarsID'}) {
                                $knowsDars = 1;
                                break;
                            }
                        }
                    }
                    echo '
                    <li>';
                    if ($knowsDars == 0)
                        echo '<i class="fa fa-times-circle text-danger mx-2"></i>';
                    else
                        echo '<i class="fa fa-check-circle text-success mx-2"></i>';

                    echo '<a href = "' . $preReqEntries[$loopCounter]->{'DarsURL'} . '">'
                        . $preReqEntries[$loopCounter]->{'DarsTitle'} . '</a>';

                    echo '
                    </li>';
                }
                echo '
                </ul>
                ';
                if ($knowsDars == 0)
                    echo '<p class="text-danger">يكون أحسن لو عرفت الدروس دي الأول قبل الدرس ده</p>';
                else
                    echo '<p class="text-success">انت جاهز للدرس ده</p>';

                echo '</div>';
            }
            ?>
        </div>
    </div>
</section>