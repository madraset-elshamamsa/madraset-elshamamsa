<?php
// If the data of the wa3za is not passed
if (!isset($cartoonData))
    // Cannot proceed --> redirect to maktabet el wa3zat
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Cartoon.php"); </script>';
?>
<!-- Format:
{
    "Aya": "",
    "Sala": "",
    "Dars": ""
}
-->
<!-- Format:
{
    "Zaman": "",
    "Makan": "",
    "Sha5seyat": ["", ""]
}
-->

<div class="container card p-0">
    <div class="accordion mb-3" id="CartoonBodySection">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingCartoonBody">
                <button data-mdb-collapse-init class="accordion-button bg-cartoon-dark" type="button"
                    data-mdb-toggle="collapse" data-mdb-target="#collapseCartoonBody" aria-expanded="true"
                    aria-controls="collapseCartoonBody">
                    <i class="fas fa-list-ul me-2"></i>
                    الملخص
                </button>
            </h2>
            <div id="collapseCartoonBody" class="accordion-collapse collapse show" aria-labelledby="headingCartoonBody"
                data-mdb-parent="#CartoonBodySection">
                <div class="accordion-body row gx-0">
                    <div class="col-12 cartoon-body">
                        <?php
                        echo file_get_contents("https://assets.madraset-elshamamsa.com/content/articles/Cartoon/" . $cartoonData["bodyReference"]);
                        ?>
                    </div>
                    <div class="col-12 av-notes">
                        <div class="av-facts">
                            <?php
                            $backgroundObject = json_decode($cartoonData["cartoonBackground"]);
                            $cartoonZaman = $backgroundObject->{'Zaman'};
                            if ($cartoonZaman != "") {
                                echo '
                                <div class="av-note"><h5><i class="me-2 fas fa-calendar"></i>الزمن</h5><p>' . $cartoonZaman . '</p></div>';
                            }
                            $cartoonMakan = $backgroundObject->{'Makan'};
                            if ($cartoonMakan != "") {
                                echo '
                                <div class="av-note"><h5><i class="me-2 fas fa-map-signs"></i>المكان</h5><p>' . $cartoonMakan . '</p></div>';
                            }
                            $cartoonCharacters = $backgroundObject->{'Sha5seyat'};
                            if ($cartoonCharacters != "") {
                                echo '
                                <div class="av-note"><h5><i class="me-2 fas fa-users"></i>الشخصيات</h5>
                                <ul>';
                                for ($j = 0; $j < sizeof($cartoonCharacters); $j++)
                                    echo '
                                    <li>' . $cartoonCharacters[$j] . '</li>';
                                echo '</ul></div>';
                            }
                            ?>
                        </div>
                        <div class="av-keep">
                            <?php
                            $darsObject = json_decode($cartoonData["cartoonDars"]);
                            $cartoonAya = $darsObject->{'Aya'};
                            if ($cartoonAya != "") {
                                echo '
                                <div class="av-note"><h5><i class="me-2 fas fa-bible"></i>تعالى نحفظ</h5><p>' . $cartoonAya . '</p></div>';
                            }
                            $cartoonSala = $darsObject->{'Sala'};
                            if ($cartoonSala != "") {
                                echo '
                                <div class="av-note"><h5><i class="me-2 fas fa-praying-hands"></i>تعالى نصلّي</h5><p>' . $cartoonSala . '</p></div>';
                            }
                            $cartoonDars = $darsObject->{'Dars'};
                            if ($cartoonDars != "") {
                                echo '
                                <div class="av-note"><h5><i class="me-2 fas fa-lightbulb"></i>تعالى نفتكر</h5><p>' . $cartoonDars . '</p></div>';
                            }
                            ?>
                            <div class="av-note"><h5><i class="me-2 fas fa-video"></i>المصدر:</h5><p><?php echo $cartoonData["Reference"]; ?></p></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>