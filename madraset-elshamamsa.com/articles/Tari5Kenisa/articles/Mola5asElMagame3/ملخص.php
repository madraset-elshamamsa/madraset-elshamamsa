<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div id="content">
                        <ul class="timeline bg-tari5-light">
                            <?php
                            $mainObject = json_decode($articleData["magma3Card"]);
                            $mola5asObject = $mainObject->{"Characters"};
                            for ($loopCounter = 0; $loopCounter < sizeof($mola5asObject); $loopCounter++) {
                                $currentSaint = $mola5asObject[$loopCounter];
                                echo '<li class="event text-start">';
                                $currentTone = "text-primary";
                                if ($currentSaint->{'Category'} == "Good")
                                    $currentTone = "text-success";
                                else if ($currentSaint->{'Category'} == "Bad")
                                    $currentTone = "text-danger";
                                echo '<h1 class="fw-bold mb-4 ' . $currentTone . '">' . $currentSaint->{'Name'} . '</h1>';

                                echo '<ul class="list-unstyled">';
                                if ($currentSaint->{'Time'} != "")
                                    echo '<li class="mt-2 fw-light"><i class="fas me-2 fa-calendar-alt"></i>' . $currentSaint->{'Time'} . '</li>';
                                if ($currentSaint->{'Place'} != "")
                                    echo '<li class="mt-2 fw-light"><i class="fas me-2 fa-map-marker"></i>' . $currentSaint->{'Place'} . '</li>';
                                if ($currentSaint->{'Title'} != "")
                                    echo '<li class="mt-2 fw-light"><i class="fas me-2 fa-tag"></i>' . $currentSaint->{'Title'} . '</li>';

                                $descriptionArray = $currentSaint->{'Description'};
                                for ($j = 0; $j < sizeof($descriptionArray); $j++)
                                    echo '<li class="mt-4"><i class="fas me-2 fa-lightbulb text-warning"></i>' . $descriptionArray[$j] . '</li>';

                                $linksArray = $currentSaint->{'Details'};
                                for ($j = 0; $j < sizeof($linksArray); $j++)
                                    echo '<li class="mt-4"><i class="fas me-2 fa-link"></i><a href="' . $linksArray[$j]->{'Link'} . '">' . $linksArray[$j]->{'Text'} . '</a></li>';

                                echo '</ul>
                                </li>
                                <hr class="mb-3">';
                            }
                            ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>