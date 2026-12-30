<!--Section: Yom-->
<section id="Yom" class="px-2">
    <!--Panel 1-->
    <div class="verseDiv">
        <!--First row-->
        <div class="text-center">
            <!--Verse-->
            <div class="badge badge-pill" id="verseBadge">
                #<span id="textTag">
                    <?php echo $row['Category']; ?>
                </span>
            </div>
            <blockquote class="blockquote blockquote-reverse text-center mb-3">
                <p class="mb-2 fw-bold text-info">
                    <span id="textVerse">
                        <?php echo $row['Aya']; ?>
                    </span>
                </p>
                <div class="blockquote-footer">
                    <span id="shahedVerse">
                        <?php echo $row['Shahed']; ?>
                    </span>
                </div>
            </blockquote>
        </div>
        <hr>
        <div class="row">
            <!--First column-->
            <div class="my-3 col-lg-4 offset-lg-0 col-md-6 offset-md-3 col-sm-8 offset-sm-2 text-center animated fadeInRight">
                <?php echo "<img id='imageVerse' src='https://assets.madraset-elshamamsa.com/images/Verses/" . $row['Sora'] . "' class='rounded img-fluid' alt=''>"; ?>
            </div>
            <!--Second column-->
            <div class="col-lg-8 ml-lg-auto col-md-12 animated fadeInLeft">
                <div class="d-flex align-items-center justify-content-start mb-4">
                    <div>
                        <i class="fas fa-lightbulb me-3 fa-2x text-warning animation pulse"></i>
                    </div>
                    <div>
                        <div class="text-large">
                            <span id="ta2amolVerse"> <?php echo $row['Ta2amol']; ?> </span>
                        </div>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-start my-4">
                    <div>
                        <i class="fas fa-praying-hands me-3 fa-2x text-success slideInUp"></i>
                    </div>
                    <div>
                        <div class="text-large"><span id="salaVerse"> <?php echo $row['Sala']; ?> </span></div>
                    </div>
                </div>
                <div class="mt-4 d-print-none row">
                    <?php
                    // Include possible modals to display
                    include $_SERVER['DOCUMENT_ROOT'] . "/trophies/verses.html";
                    $authorsObject = json_decode($row["Author"]);
                    $authorsText = $authorsObject->{'author'};
                    echo '
                                <div class="text-info fw-light text-start mb-3 col-xs-12 col-md-6">
                                <i class="fas fa-pen me-2"></i>';
                    for ($loopCounter = 0; $loopCounter < sizeof($authorsText); $loopCounter++) {
                        if ($loopCounter > 0) echo ' - ';
                        echo $authorsText[$loopCounter];
                    }
                    echo '
                                </div>';

                    echo '
                        <div class = "av-social text-end col-xs-12 col-md-6">
                            <ul class="list-unstyled list-inline">
                                <li class="list-inline-item">
                                    <span id = "likeCounter" class="badge rounded-pill badge-notification bg-danger" style="display:none; z-index: 100;"></span>
                                    <a onclick="likeVerse();" class="btn btn-warning btn-md btn-floating lift-landkit" role="button">
                                        <i class="far fa-star fa-lg" id="likeFa"> </i>
                                    </a>
                                </li>
                                <li class="list-inline-item">
                                    <span id = "whCounter" class="badge rounded-pill badge-notification bg-danger" style="display:none; z-index: 100;"></span>
                                    <a onclick="shareVerseWhatsapp();" class="btn btn-success btn-md btn-floating lift-landkit" role="button">
                                        <i class="fab fa-whatsapp fa-lg"> </i>
                                    </a>
                                </li>
                                <li class="list-inline-item">
                                    <span id = "fbCounter" class="badge rounded-pill badge-notification bg-danger" style="display:none; z-index: 100;"></span>
                                    <a onclick="shareVerseFb();" class="btn btn-primary btn-md btn-floating lift-landkit" role="button">
                                        <i class="fab fa-facebook fa-lg"> </i>
                                    </a>
                                </li>
                                <li class="list-inline-item">
                                    <span id = "twCounter" class="badge rounded-pill badge-notification bg-danger" style="display:none; z-index: 100;"></span>
                                    <a onclick="shareVerseTwitter();" class="btn btn-dark btn-md btn-floating lift-landkit" role="button">
                                        <i class="fab fa-x-twitter fa-lg"> </i>
                                    </a>
                                </li>
                            </ul>
                        </div>';
                    ?>
                </div>
            </div>
            <!--First row-->
        </div>
    </div>
</section>
<!--Section: Yom-->