<!-- La7n text -->
<?php
// If the data of the la7n is not passed
if (!isset($la7nData))
    // Cannot proceed --> redirect to maktabet el al7an
    echo '<script> location.replace("http://madraset-elshamamsa.com/al7an"); </script>';
?>

<section id="la7n-text-section" class="container bg-white mt-1 mb-2 px-0">
    <div class="accordion mb-3" id="textSection">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingtextSection">
                <button data-mdb-collapse-init class="accordion-button bg-al7an" type="button"
                    data-mdb-toggle="collapse" data-mdb-target="#collapsetextSection" aria-expanded="true"
                    aria-controls="collapsetextSection">
                    <i class="fas fa-align-right me-2"></i>
                    كلام اللحن
                </button>
            </h2>
            <div id="collapsetextSection" class="accordion-collapse collapse show" aria-labelledby="headingtextSection"
                data-mdb-parent="#textSection">
                <div class="accordion-body">
                    <?php

                    require $_SERVER['DOCUMENT_ROOT'] . "/al7an/la7nGeneration/la7n-settings-menu.php";
                    require $_SERVER['DOCUMENT_ROOT'] . "/al7an/la7nGeneration/la7n-text-only.php";
                    // Hazzat
                    $hazzatObject = json_decode($la7nData["hazzatAndComments"]);
                    if ($hazzatObject != null) {
                        echo '<section class="my-5">';
                        $hazzat = is_array($hazzatObject->Hazzat ?? null) ? $hazzatObject->Hazzat : [];
                        $comments = is_array($hazzatObject->Comments ?? null) ? $hazzatObject->Comments : [];
                        // The published files for these legacy notation URLs
                        // now live on the asset host.
                        $legacyNotationBase = 'https://madraset-elshamamsa.com/images/';
                        $notationMirrors = [
                            'FaiEtavEnf.JPG' => 'al7an/FaiEtavEnf.JPG?v=2',
                            'Agios7azayny.JPG' => 'Agios7azayny.JPG',
                            'Ethve1.JPG' => 'Ethve1.JPG',
                            'Ethve2.JPG' => 'Ethve2.JPG',
                            '5etam3eza.jpg' => '5etam3eza.jpg',
                            'Okaty.jpg' => 'Okaty.jpg',
                            'TaiShory1.jpg' => 'TaiShory1.jpg',
                            'TaiShory2.jpg' => 'TaiShory2.jpg',
                            'tishory7azayny.jpg' => 'tishory7azayny.jpg',
                        ];
                        for ($loopCounter = 0; $loopCounter < sizeof($hazzat); $loopCounter++) {
                            $notationUrl = $hazzat[$loopCounter];
                            if (str_starts_with($notationUrl, $legacyNotationBase)) {
                                $filename = substr($notationUrl, strlen($legacyNotationBase));
                                if (isset($notationMirrors[$filename])) {
                                    $notationUrl = 'https://assets.madraset-elshamamsa.com/images/' . $notationMirrors[$filename];
                                }
                            }
                            echo '<div class="text-center">
            <img class="img-rounded img-fluid my-2" data-pwa-notation src="'
                                . htmlspecialchars($notationUrl, ENT_QUOTES, 'UTF-8') . '" alt="هزّات اللحن">
            </div>';
                        }
                        for ($loopCounter = 0; $loopCounter < sizeof($comments); $loopCounter++) {
                            echo '<div class="text-secondary text-center">' . $comments[$loopCounter] . '</div>';
                        }
                        echo '</section>';
                    }

                    ?>
                </div>
            </div>
        </div>
    </div>
</section>
