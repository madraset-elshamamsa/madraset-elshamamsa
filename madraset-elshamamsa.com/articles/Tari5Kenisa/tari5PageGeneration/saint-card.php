<?php
if (!isset($articleData))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Tari5Kenisa.php"); </script>';
?>

<!-- Format:
{
  "King": [
    "الإمبراطور فالنس الأريوسي"
  ],
  "Tags": "",
  "Time": "وُلد سنة 329م و تنيّح سنة 379م",
  "A3iad": [
    "<a href='https://madraset-elshamamsa.com/Seneksar.php?m=1&d=14#saint6'>يوم 6 طوبه بنحتفل بعيد نياحته</a>",
    "<a href='https://madraset-elshamamsa.com/Seneksar.php?m=9&d=23#saint0'>يوم 13 توت بنحتفل بتذكار الأعجوبة اللي حصلت في عهده</a>"
  ],
  "Place": "مدينة سبسطية بالكبادوك",
  "Picture": "",
  "Achievements": [
    "المعجزة اللي حصلت في عهده و أنقذ شاب مربوط من الشياطين",
    "كتب القداس الباسيلي ، الذي تستعمله كنيستنا القبطية.",
    "وضع العديد من الكتب الروحية و التفسيرية و النسكية و القوانين الكنسية",
    "له حوالي 400 رسالة في مواضيع متنوعة تاريخية وعقيدية وأدبية تعليمية وتفسيرية وقوانين، ورسائل تعزية"
  ]
}
-->

<section class="container bg-tari5-light mt-1 mb-2 py-2 shadow-2-strong">
    <h2 class="card-title text-center">بطاقة القديس</h2>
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
                        <i class="fas me-2 fa-map-signs"></i><b> البلد : </b> ' . $place . '
                    </li>
                    ';

                    $king = $magma3CardObject->{'King'};
                    if ($king != "") {
                        echo '<li class="mt-4"><i class="fas me-2 fa-crown text-warning"></i><b> الملوك : </b>
                    <ul>';
                        for ($loopCounter = 0; $loopCounter < sizeof($king); $loopCounter++) {
                            echo '<li class="mt-2">' . $king[$loopCounter] . '</li>';
                        }
                        echo '
                    </ul>
                    </li>';
                    }

                    $Tags = $magma3CardObject->{'Tags'};
                    if ($Tags != "") {
                        echo '<li class="mt-4"><i class="fas me-2 fa-tag"></i><b> أهم الألقاب : </b>
                        <ul>';
                        for ($loopCounter = 0; $loopCounter < sizeof($Tags); $loopCounter++) {
                            echo '<li class="mt-2">' . $Tags[$loopCounter] . '</li>';
                        }
                        echo '
                        </ul>
                        </li>';
                    }

                    $Achievements = $magma3CardObject->{'Achievements'};
                    if ($Achievements != "") {
                        echo '<li class="mt-4"><i class="fas me-2 fa-user-check text-success"></i><b> أهم الأعمال : </b>
                        <ul>';
                        for ($loopCounter = 0; $loopCounter < sizeof($Achievements); $loopCounter++) {
                            echo '<li class="mt-2">' . $Achievements[$loopCounter] . '</li>';
                        }
                        echo '
                        </ul>
                        </li>';
                    }

                    $Picture = $magma3CardObject->{'Picture'};
                    if ($Picture != "")
                        echo '
                    <li class="mt-4">
                        <i class="fas me-2 fa-pen"></i><b> الأيقونة : </b> ' . $Picture . '
                    </li>
                    ';

                    $A3iad = $magma3CardObject->{'A3iad'};
                    if ($A3iad != "") {
                        echo '<li class="mt-4"><i class="fas me-2 fa-laugh-beam text-success"></i><b> الأعياد : </b>
                            <ul>';
                        for ($loopCounter = 0; $loopCounter < sizeof($A3iad); $loopCounter++) {
                            echo '<li class="mt-2">' . $A3iad[$loopCounter] . '</li>';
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