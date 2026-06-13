<?php
$isFromGloablSearchLib = $isFromGloablSearchLib ?? false;
$comingFromArticlesLib = $comingFromArticlesLib ?? false;

if ($rowEntry["toPublish"] > 0) {
    echo '
        <div class="row align-items-center">';
    if (!$isFromGloablSearchLib) {
        echo '
                <div class="col-md-4 mb-4">
                    <div class="rounded text-center">';
        if ($comingFromArticlesLib)
            echo '<img data-lazysrc="' . $rowEntry["imageURL"] . '" class="img-fluid" alt="">';
        else
            echo '<img src="' . $rowEntry["imageURL"] . '" class="img-fluid" alt="">';
        echo '
                </div>
            </div>';
    }
    echo '
            <div class="col-md-8">';

    echo '
            <p style = "float:left;">';

    $tags = explode("،", $rowEntry["Tags"]);
    for ($loopCounter = 0; $loopCounter < sizeof($tags); $loopCounter++) {
        echo '
                <span class="badge bg-ketab-dark h4 p-2"><i class="fas fa-tag me-2"></i>' . $tags[$loopCounter] . '</span>';
    }
    echo '
                </p>
                <h4 class="mb-2 font-weight-bold">' . $rowEntry["KetabTitle"] . '</h4>
                <p class="lead fw-normal text-black-50">' . $rowEntry["Summary"] . '</p>
                <div class = "d-md-flex justify-content-between">
                    <div>';
    $authorsObject = json_decode($rowEntry["KetabAuthor"]);
    $authorsText = $authorsObject->{'author'};
    for ($loopCounter = 0; $loopCounter < sizeof($authorsText); $loopCounter++) {
        echo '
                        <span class="badge badge-pill badge-success h4 p-2"><i class="fas fa-pen me-2"></i>' . $authorsText[$loopCounter] . '</span>';
    }
    echo '
                    </div>
                    <div class="mb-3 small">';

    echo '
                    <p class="mb-1">
                    <i class="fas fa-lightbulb mx-1 amber-text"></i>
                    <span class="indigo-text fw-bold">' . $rowEntry["Genre"] . '</span>
                    </p>';
    echo '
                    </div>
                </div>';

    $difficultyObject = json_decode($rowEntry["KetabLevel"]);
    $difficultyLevel = $difficultyObject->{'Level'};
    $difficultyComment = $difficultyObject->{'Comment'};
    $difficultyColor = "text-danger";
    if ($difficultyLevel === "سهل")
        $difficultyColor = "text-success";
    else if ($difficultyLevel === "وسط")
        $difficultyColor = "text-primary";
    echo '
                    <p class = "mb-1">
                    <i class="fas fa-star mx-1 amber-text"></i>
                    مستوى الصعوبة:
                    <span class = "' . $difficultyColor . ' fw-bold">' . $difficultyLevel . '</span>
                     - 
                    ' . $difficultyComment . '
                    </p>';

    echo '
                    <p class="mb-1">
                    <i class="fas fa-language mx-1 text-secondary"></i>
                    <span>لغة الكتاب:  </span>
                    <span class="indigo-text fw-bold">' . $rowEntry["KetabLanguage"] . '</span>
                    </p>';

    echo '
                    <p class="mb-1">
                    <i class="fas fa-calendar mx-1"></i>
                    تاريخ الإصدار
                    <span class="indigo-text fw-bold">' . $rowEntry["ReleaseDate"] . '</span>
                    </p>';

    $shortOrLong = "طويل";
    if ($rowEntry["nbPages"] <= 150)
        $shortOrLong = "قصير";
    else if ($rowEntry["nbPages"] <= 300)
        $shortOrLong = "متوسط";
    echo '
                    <p>
                    📜
                    <span>عدد الصفحات: </span>
                    <span class="indigo-text fw-bold">' . $shortOrLong . '</span>
                     - 
                     ' . $rowEntry["nbPages"] . '
                    صفحة
                    </p>';

    echo '
                <a class="btn btn-dark bg-dark-blue btn-rounded btn-lg btn-block lift-landkit mt-3" href="' . $rowEntry["KetabLink"] . '">التفاصيل</a>
            </div>
        </div>';
}
