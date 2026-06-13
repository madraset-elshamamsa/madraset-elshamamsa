<?php
$seneksarLinkByIdId = $seneksarLinkByIdId ?? null;
$showSeneksarImage = $showSeneksarImage ?? false;
$qedisinObject = json_decode($rowSeneksar["Qedisin"]);
$saintsObject = $qedisinObject->{'Saints'};

$pictureURL = "";
$saintsOfToday = [];
$spansOfToday = [];
for ($loopCounter = 0; $loopCounter < sizeof($saintsObject); $loopCounter++) {
    $currentEntry = $saintsObject[$loopCounter];
    array_push($saintsOfToday, $currentEntry->{"Title"});

    // Choose the span according to the saint
    $currentSaintType = $currentEntry->{"Category"};
    $currentSpanEntry = '<i class="fas fa-user-tag text-success me-2"></i>';
    if ($currentSaintType == "عيد")
        $currentSpanEntry = '<i class="fas fa-laugh-beam text-success me-2"></i>';
    else if ($currentSaintType == "رسول")
        $currentSpanEntry = '<i class="fas fa-microphone text-muted me-2"></i>';
    else if ($currentSaintType == "شهيد" || $currentSaintType == "شهداء" || $currentSaintType == "شهيدة" || $currentSaintType == "معترف")
        $currentSpanEntry = '<i class="fas fa-heart text-danger me-2"></i>';
    else if ($currentSaintType == "بطرك" || $currentSaintType == "أسقف")
        $currentSpanEntry = '<i class="fas fa-crown amber-text me-2"></i>';
    else if ($currentSaintType == "نبي")
        $currentSpanEntry = '<i class="fas fa-history text-danger me-2"></i>';
    else if ($currentSaintType == "كنيسة" || $currentSaintType == "تكريس كنيسة")
        $currentSpanEntry = '<i class="fas fa-church brown-text me-2"></i>';
    else if ($currentSaintType == "معجزة")
        $currentSpanEntry = '<i class="fas fa-gift text-success me-2"></i>';
    else if ($currentSaintType == "راهب" || $currentSaintType == "راهبة")
        $currentSpanEntry = '<i class="fas fa-praying-hands amber-text me-2"></i>';
    else if ($currentSaintType == "ملاك")
        $currentSpanEntry = '<i class="fas fa-music text-success me-2"></i>';
    else if ($currentSaintType == "العدرا")
        $currentSpanEntry = '<i class="fas fa-grin-hearts text-danger me-2"></i>';
    else if ($currentSaintType == "مجمع")
        $currentSpanEntry = '<i class="fas fa-users text-success me-2"></i>';

    array_push($spansOfToday, $currentSpanEntry);

    if ($pictureURL == "")
        if ($currentEntry->{'PictureURL'} != "")
            $pictureURL = $currentEntry->{'PictureURL'};
}

echo '
                <p>
                    <span class="badge bg-primary-soft h6">' . $rowSeneksar['DateEbty'] . '</span>
                </p>
';

echo '<div class="row align-items-center">';
if ($showSeneksarImage == true) {
    if ($pictureURL == "")
        $pictureURL = "https://assets.madraset-elshamamsa.com/images/articles/Taqs/Magma3.jpg";
    echo '
            <div class="col-md-4 mb-4">
                <div class="rounded text-center">
                    <img src="' . $pictureURL . '" class="img-fluid" alt="">
                </div>
            </div>';

}
echo '
            <div class="col-md-8">';
echo '<ol class = "list-unstyled">';
for ($loopCounter = 0; $loopCounter < sizeof($saintsOfToday); $loopCounter++) {
    echo '<li class = "h5 mb-3">' . $spansOfToday[$loopCounter] . $saintsOfToday[$loopCounter] . '</li>';
}
echo '</ol>';
if ($seneksarLinkByIdId)
    echo '
        <a class="btn btn-dark bg-dark-blue btn-rounded btn-lg btn-block lift-landkit" href="https://madraset-elshamamsa.com/Seneksar.php?q=' . $seneksarLinkByIdId . '">التفاصيل</a>';
else
    echo '
        <a class="btn btn-dark bg-dark-blue btn-rounded btn-lg btn-block lift-landkit" href="https://madraset-elshamamsa.com/Seneksar.php?m=' . $neededMonth . '&d=' . $neededDay . '">التفاصيل</a>';
echo '
        </div>
        </div>';
?>