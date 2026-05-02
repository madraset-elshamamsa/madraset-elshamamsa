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
                    <div class="col-12 col-md-9 cartoon-body">
                        <?php
                        echo file_get_contents("https://assets.madraset-elshamamsa.com/content/articles/Cartoon/" . $cartoonData["bodyReference"]);
                        ?>
                    </div>
                    <div class="col-12 col-md-3 text-large d-flex align-items-start flex-column bg-light ps-md-3">
                        <div class="mb-auto mt-3">
                            <?php
                            $backgroundObject = json_decode($cartoonData["cartoonBackground"]);
                            $cartoonZaman = $backgroundObject->{'Zaman'};
                            if ($cartoonZaman != "") {
                                echo '
                                <h5 class="text-note"><i class="me-2 fas fa-calendar"></i>الزمن</h5>
                                <p class="mb-5">' . $cartoonZaman . '</p>';
                            }
                            $cartoonMakan = $backgroundObject->{'Makan'};
                            if ($cartoonMakan != "") {
                                echo '
                                <h5 class="text-note mt-5"><i class="me-2 fas fa-map-signs"></i>المكان</h5>
                                <p class="mb-5">' . $cartoonMakan . '</p>';
                            }
                            $cartoonCharacters = $backgroundObject->{'Sha5seyat'};
                            if ($cartoonCharacters != "") {
                                echo '
                                <h5 class="text-note mt-5"><i class="me-2 fas fa-users"></i>الشخصيات</h5>
                                <ul class="mb-5"> ';
                                for ($j = 0; $j < sizeof($cartoonCharacters); $j++)
                                    echo '
                                    <li>' . $cartoonCharacters[$j] . '</li>';
                                echo '</ul>';
                            }
                            ?>
                        </div>
                        <div class="">
                            <?php
                            $darsObject = json_decode($cartoonData["cartoonDars"]);
                            $cartoonAya = $darsObject->{'Aya'};
                            if ($cartoonAya != "") {
                                echo '
                                <h5 class="text-note"><i class="me-2 fas fa-bible"></i>تعالى نحفظ</h5>
                                <p class="mb-5">' . $cartoonAya . '</p>';
                            }
                            $cartoonSala = $darsObject->{'Sala'};
                            if ($cartoonSala != "") {
                                echo '
                                <h5 class="text-note mt-5"><i class="me-2 fas fa-praying-hands"></i>تعالى نصلّي</h5>
                                <p class="mb-5">' . $cartoonSala . '</p>';
                            }
                            $cartoonDars = $darsObject->{'Dars'};
                            if ($cartoonDars != "") {
                                echo '
                                <h5 class="text-note mt-5"><i class="me-2 fas fa-lightbulb"></i>تعالى نفتكر</h5>
                                <p class="mb-5">' . $cartoonDars . '</p>';
                            }
                            ?>
                            <h5 class="text-note mt-5"><i class="me-2 fas fa-video"></i>المصدر:</h5>
                            <p class=""><?php echo $cartoonData["Reference"]; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>