<?php
$searchBoxInNav = 1;
$searchBoxText = "بتدوّر على إيه؟";

$useMdbNew = 1;

include $_SERVER['DOCUMENT_ROOT'] . '/common/common-start.php';
include $_SERVER['DOCUMENT_ROOT'] . '/php/search-engine.php';

// Read all cartoons data
$sql = "SELECT * FROM BibleCartoon WHERE toPublish = 1 ORDER BY bibleOrder ASC";
$resultCartoon = mysqli_query($db, $sql);

require_once $_SERVER['DOCUMENT_ROOT'] . '/common/unread-suggestions.php';
$suggestions = unread_for_library($db, 'cartoon');

// Check latest cartoons data
$sql = "SELECT * FROM BibleCartoon WHERE toPublish = 1 ORDER BY publishDate DESC";
$resultCartoonRecent = mysqli_query($db, $sql);
$rowRecentCartoon = $resultCartoonRecent->fetch_assoc();
$now = time();
$cartoonDate = strtotime($rowRecentCartoon["publishDate"]);
$datediff = ($now - $cartoonDate) / (60 * 60 * 24);
if ($datediff <= 30)
    $showRecentCartoon = true;
else
    $showRecentCartoon = false;

// Check asfar
$sql = "SELECT TRIM(SUBSTRING_INDEX(Shahed, ' ', 1)) AS BibleAsfar
FROM BibleCartoon WHERE toPublish = 1 GROUP BY BibleAsfar ORDER BY MIN(bibleOrder) ASC
";
$resultAsfar = mysqli_query($db, $sql);

// For async loading of images
$comingFromArticlesLib = true;

// Get query parameter (if any)
$queryParameter = "";
if (isset($_GET['q'])) {
    $queryParameter = $_GET['q'];
}

// Close connection to DB
mysqli_close($db);
?>