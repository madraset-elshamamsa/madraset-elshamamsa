<?php
$searchBoxInNav = 1;
$searchBoxText = "بتدوّر على إيه؟";

$useMdbNew = 1;
require $_SERVER['DOCUMENT_ROOT'] .  '/common/common-start.php';
require $_SERVER['DOCUMENT_ROOT'] .  '/php/search-engine.php';

// Read all al7an data
$sql = "SELECT * FROM Al7an WHERE toPublish = 1 ORDER BY RAND()";
$resultAl7an = mysqli_query($db, $sql);

require_once $_SERVER['DOCUMENT_ROOT'] . '/common/unread-suggestions.php';
$suggestions = unread_for_library($db, 'al7an');

// Check latest la7n data
$sql = "SELECT * FROM Al7an WHERE toPublish = 1 ORDER BY publishDate DESC";
$resultLa7nRecent = mysqli_query($db, $sql);
$rowRecentLa7n = $resultLa7nRecent->fetch_assoc();
$now = time();
$la7nDate = strtotime($rowRecentLa7n["publishDate"]);
$datediff = ($now - $la7nDate) / (60 * 60 * 24);
if ($datediff <= 30)
    $showRecentLa7n = true;
else
    $showRecentLa7n = false;

// For async loading of images
$comingFromTaqsLib = true;

// Get query parameter (if any)
$queryParameter = "";
if (isset($_GET['q'])) {
    $queryParameter = $_GET['q'];
}

$learntDorosResult = [];

// 4) User-related data
if ($userLoggedIn == 0) {
    $userID = -1;
} else {
    require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';
    $userID = SessionManager::getUserId();
    if (!$userID) {
        $userID = -1;
    } else {
        // a) User's al7an list
        $sql = 'SELECT La7nID FROM LearntAl7an WHERE UserID = ?';
        $sqlParams = [$userID];
        $result = db_query($db, $sql, $sqlParams);
        while ($row7efz = $result->fetch_assoc()) {
            $learntDorosResult[] = $row7efz["La7nID"];
        }
    }
}

// Close connection to DB
mysqli_close($db);
?>