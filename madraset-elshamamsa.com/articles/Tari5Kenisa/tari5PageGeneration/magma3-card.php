<?php
if (!isset($articleData))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Tari5Kenisa.php"); </script>';
?>

<!-- Format:
{
  "Place": "مدينة أفسس",
  "Moharteqin": [
    "نسطور (بطريرك القسطنطينية)"
    ],
  "Beda3": [
    "رفض نسطور لكلمة (ثيئوتوكوس) على العدرا (والدة الإله) ... قال: نسميها (خريستوتوكوس) لأنها ولدت إنسان عادي حَلّ عليه اللاهوت بعد كده"
    ],
  "Abtal": [
    "البابا كيرلس الأول (عمود الدين) بطريرك الإسكندرية رقم 24",
    "القديس الأنبا شنودة رئيس المتوحّدين"
    ],
  "King": "الإمبراطور ثيئودوسيوس الصغير",
  "Time": "سنة 147 للشهداء ( 431م )",
  "Attendance": "",
  "Decisions": [
    "حرم نسطور و تجريده و نفيه إلى مصر",
    "إضافة مقدمة قانون الإيمان (نعظّمك يا أم النور الحقيقي ...)",
    "إثبات كلمة (ثيئوتوكوس) على العدرا"
  ]
}
-->

<section class="container bg-tari5-light mt-1 mb-2 py-2 shadow-2-strong">
    <h2 class="card-title text-center">بطاقة المجمع</h2>
    <div class="row mt-3 flex-md-row-reverse">
        <div class="col-12 col-md-6 p-2">
            <div class="mx-auto">
                <img src="<?php echo $articleData["ImageURL"]; ?>"
                    class="img-fluid hover-shadow rounded z-depth-1 mx-auto d-block" alt="" id="articleImage">
            </div>
        </div>
        <div class="col-12 col-md-6 card-body text-large p-2">
            <div class="card-text">
                <ul class="list-unstyled">
                    <?php
                    $magma3CardObject = json_decode($articleData["magma3Card"]);

                    $time = $magma3CardObject->{'Time'};
                    if ($time != "")
                        echo '
                    <li class="mt-4">
                        <i class="fas me-2 fa-calendar"></i><b> الزمن : </b> ' . $time . '
                    </li>
                    ';

                    $place = $magma3CardObject->{'Place'};
                    if ($place != "")
                        echo '
                    <li class="mt-4">
                        <i class="fas me-2 fa-map-signs"></i><b> المكان : </b> ' . $place . '
                    </li>
                    ';

                    $king = $magma3CardObject->{'King'};
                    if ($king != "")
                        echo '
                    <li class="mt-4">
                        <i class="fas me-2 fa-crown text-warning"></i><b> الملك : </b> ' . $king . '
                    </li>
                    ';

                    $Attendance = $magma3CardObject->{'Attendance'};
                    if ($Attendance != "")
                        echo '
                    <li class="mt-4">
                        <i class="fas me-2 fa-users"></i><b> الحضور : </b> ' . $Attendance . '
                    </li>
                    ';

                    $moharteqin = $magma3CardObject->{'Moharteqin'};
                    if ($moharteqin != "") {
                        echo '<li class="mt-4"><i class="fas me-2 fa-exclamation-triangle text-danger"></i><b> الهراطقة : </b>
                        <ul>';
                        for ($loopCounter = 0; $loopCounter < sizeof($moharteqin); $loopCounter++) {
                            echo '<li class="mt-2">' . $moharteqin[$loopCounter] . '</li>';
                        }
                        echo '
                        </ul>
                        </li>';
                    }

                    $beda3 = $magma3CardObject->{'Beda3'};
                    if ($beda3 != "") {
                        echo '<li class="mt-4"><i class="fas me-2 fa-times-circle text-danger"></i><b> البدع : </b>
                        <ul>';
                        for ($loopCounter = 0; $loopCounter < sizeof($beda3); $loopCounter++) {
                            echo '<li class="mt-2">' . $beda3[$loopCounter] . '</li>';
                        }
                        echo '
                        </ul>
                        </li>';
                    }

                    $abtal = $magma3CardObject->{'Abtal'};
                    if ($abtal != "") {
                        echo '<li class="mt-4"><i class="fas me-2 fa-user-check text-success"></i><b> أبطال الإيمان : </b>
                        <ul>';
                        for ($loopCounter = 0; $loopCounter < sizeof($abtal); $loopCounter++) {
                            echo '<li class="mt-2">' . $abtal[$loopCounter] . '</li>';
                        }
                        echo '
                        </ul>
                        </li>';
                    }

                    $decisions = $magma3CardObject->{'Decisions'};
                    if ($decisions != "") {
                        echo '<li class="mt-4"><i class="fas me-2 fa-gavel"></i><b> القرارات : </b>
                        <ul>';
                        for ($loopCounter = 0; $loopCounter < sizeof($decisions); $loopCounter++) {
                            echo '<li class="mt-2">' . $decisions[$loopCounter] . '</li>';
                        }
                        echo '
                        </ul>
                        </li>';
                    }
                    ?>
                </ul>
            </div>
        </div>
    </div>
</section>