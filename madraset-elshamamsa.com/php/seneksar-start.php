<?php

/* Use new MDB package */
$useMdbNew = 1;
include $_SERVER['DOCUMENT_ROOT'] . '/common/common-start.php';

// Check the needed date
$dayParameter = 0;
$monthParameter = 0;
$yearParameter = date("Y");
$seneksarId = null;

// #1: Is a date parameter passed or not?
if (isset($_GET['q']) && $_GET['q'] > 0 && $_GET['q'] <= 366) {
    $seneksarId = $_GET['q'];
} else if (
    isset($_GET['m']) && $_GET['m'] > 0 && $_GET['m'] <= 12
    && isset($_GET['d']) && $_GET['d'] > 0 && $_GET['d'] <= 31
) {
    $monthParameter = $_GET['m'];
    $dayParameter = $_GET['d'];
    if (isset($_GET['y']) && $_GET['y'] >= 1900 && $_GET['y'] <= 3000)
        $yearParameter = $_GET['y'];
    $neededDate = date('m-d', mktime(0, 0, 0, $monthParameter, $dayParameter, $yearParameter));
} else {
    $todayDate = date('m-d');
    $neededDate = $todayDate;
}

if (!$seneksarId) {
    $pieces = explode("-", $neededDate);
    $neededDay = $pieces[1];
    $neededMonth = $pieces[0];

    // #2: If sana kabisa: get DB readings from previous day
    if (fmod($yearParameter + 1, 4) == 0 && $neededMonth >= 9) {
        if (
            $neededMonth > 9
            || ($neededMonth == 9 && $neededDay > 11)
        ) {
            $date = date_create($yearParameter . '-' . $neededMonth . '-' . $neededDay);
            date_add($date, date_interval_create_from_date_string("-1 day"));
            $neededDate = date_format($date, "m-d");
        } else if ($neededMonth == 9 && $neededDay == 11) {
            $neededDate = date('m-d', mktime(0, 0, 0, 2, 29, $yearParameter + 1));
        }
    } else if (fmod($yearParameter, 4) == 0 && $neededMonth < 3) {
        $date = date_create($yearParameter . '-' . $neededMonth . '-' . $neededDay);
        date_add($date, date_interval_create_from_date_string("-1 day"));
        $neededDate = date_format($date, "m-d");
    }

}

// Get Seneksar
if ($seneksarId) {
    $sql = 'SELECT * FROM Seneksar WHERE ID = ?';
    $sqlParams = [$seneksarId];
} else {
    $sql = 'SELECT * FROM Seneksar WHERE DateMilady LIKE ?';
    $sqlParams = ['____-' . $neededDate];
}
$result = db_query($db, $sql, $sqlParams);
$rowSeneksar = mysqli_fetch_array($result, MYSQLI_ASSOC);

if ($seneksarId) {
    $neededDate = $rowSeneksar['DateMilady'];
    $pieces = explode("-", $neededDate);
    $neededDay = $pieces[2];
    $neededMonth = $pieces[1];
}

$seneksarObject = json_decode($rowSeneksar["Qedisin"]);
$saintsArray = $seneksarObject->{'Saints'};
$siteObject = json_decode($rowSeneksar["siteElements"]);
$siteArray = $siteObject->{'Saints'};

/* Picture to be Saint of the day (if available) */
$pictureURL = "https://assets.madraset-elshamamsa.com/images/articles/Taqs/Magma3.jpg";
for ($loopCounter = 0; $loopCounter < sizeof($saintsArray); $loopCounter++) {
    $currentEntry = $saintsArray[$loopCounter];
    if ($currentEntry->{'PictureURL'} != "") {
        $pictureURL = $currentEntry->{'PictureURL'};
        break;
    }
}

$shareURL = "https://madraset-elshamamsa.com/Seneksar.php?m=" . $neededMonth . "&d=" . $neededDay;
// One main address per day, whether it was opened by date or by record id.
if ($seneksarId || $monthParameter) {
    $pageCanonicalUrl = $shareURL;
}

$socialObject = json_decode($rowSeneksar["seneksarSocial"] ?? '');
$nbLikes = $socialObject->{'nbLikes'} ?? 0;
$nbWhatsapp = $socialObject->{'nbWhatsapp'} ?? 0;
$nbFb = $socialObject->{'nbFb'} ?? 0;
$nbTwitter = $socialObject->{'nbTwitter'} ?? 0;
$nbDownload = $socialObject->{'nbDownload'} ?? 0;

$socialObject = json_decode($rowSeneksar["seneksarCounters"] ?? '');
$nbViews = $socialObject->{'nbViews'} ?? 0;

$showSeneksarImage = true;

// Check link to AqwalAba2
$seneksarId = $rowSeneksar["ID"];
$sql = 'SELECT Author, SeneksarSaintOrderInDay FROM AqwalAba2 WHERE SeneksarID = ?'
    . (empty($pwaRenderingPublicCopy) ? '' : ' AND toPublish = 1');
$resultQuotes = db_query($db, $sql, [$seneksarId]);
$rowQuotes = mysqli_fetch_array($resultQuotes, MYSQLI_ASSOC);
$quoteSaint = $rowQuotes["Author"] ?? "";
$quoteSaintOrder = $rowQuotes["SeneksarSaintOrderInDay"] ?? "";

// Check if user liked this Seneksar
$didUserLike = 0;
$currentUserId = SessionManager::getUserId();
if ($currentUserId) {
    $sqlLike = 'SELECT * FROM LikedSeneksar WHERE UserID = ? AND SeneksarID = ?';
    $sqlLikeParams = [$currentUserId, $seneksarId];
    $resLike = db_query($db, $sqlLike, $sqlLikeParams);
    if ($resLike && mysqli_num_rows($resLike) > 0) {
        $didUserLike = 1;
    }
}

// Close connection to DB
mysqli_close($db);
?>
