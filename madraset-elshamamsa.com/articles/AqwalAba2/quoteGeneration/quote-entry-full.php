<section class="container card my-2 py-3 mb-5">
    <div class="p-2" id="quoteOfTheDay">
        <!--Section: Yom-->
        <section id="Yom" class="px-2">
            <!--Panel 1-->
            <div class="quoteDiv">
                <!--First row-->
                <div class="text-center">
                    <!--Quote-->
                    <div class="badge badge-pill" id="quoteBadge">
                        <i>#<span id="textTag">
                                <?php echo $articleData['Category']; ?>
                            </span>
                        </i>
                    </div>
                    <div class="streak my-3">
                        <div class="text-center">
                            <ul class="mb-0 list-unstyled">
                                <li>
                                    <h2 class="h2-responsive"><i class="fas fa-quote-right me-2" aria-hidden="true"></i><?php echo $articleData['QuoteText']; ?><i class="fas fa-quote-left ms-2" aria-hidden="true"></i></h2>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <blockquote class="blockquote blockquote-reverse text-center mb-3">
                        <div class="blockquote-footer small fw-light">
                            <span id="authorQuote">
                                <?php echo $saintName; ?>
                            </span>
                        </div>
                    </blockquote>
                </div>
                <hr>
                <div class="row">
                    <!--First column-->
                    <div class="my-3 col-lg-4 offset-lg-0 col-md-6 offset-md-3 col-sm-8 offset-sm-2 text-center animated fadeInRight">
                        <?php echo "<img id='imageQuote' src='" . $articleData['Sora'] . "' class='rounded img-fluid' alt=''>"; ?>
                    </div>
                    <!--Second column-->
                    <div class="col-lg-8 ml-lg-auto col-md-12 animated fadeInLeft">
                        <?php
                        /*$authorsObject = json_decode($articleData["SiteAuthor"]);
                $authorsText = $authorsObject->{'author'};
                echo '
                        <div class="text-muted mb-3">
                        <i class="fas fa-pen me-2"></i>';
                for ($loopCounter = 0; $loopCounter < sizeof($authorsText); $loopCounter++) {
                    if ($loopCounter > 0) echo ' - ';
                    echo $authorsText[$loopCounter];
                }
                echo '
                        </div>';*/
                        ?>
                        <div class="d-flex align-items-center justify-content-start mb-4">
                            <div>
                                <i class="fas fa-history me-3 fa-2x text-secondary animated flash slower infinite"></i>
                            </div>
                            <div>
                                <div class="text-large">
                                    <span id="monasbaQuote"> <?php echo $articleData['Monasba']; ?> </span>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center justify-content-start mb-4">
                            <div>
                                <i class="fas fa-lightbulb me-3 fa-2x text-warning animation pulse slower infinite"></i>
                            </div>
                            <div>
                                <div class="text-large">
                                    <span id="ta2amolQuote"> <?php echo $articleData['Ta2amol']; ?> </span>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center justify-content-start my-4">
                            <div>
                                <i class="fas fa-praying-hands me-3 fa-2x text-success animated bounce slower infinite"></i>
                            </div>
                            <div>
                                <div class="text-large"><span id="salaQuote"> <?php echo $articleData['Sala']; ?> </span></div>
                            </div>
                        </div>
                    </div>
                    <!--First row-->
                </div>
                <!--Panel 1-->

        </section>
        <!--Section: Yom-->
    </div>
</section>