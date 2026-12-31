<?php
$searchBoxInNav = 1;
$searchBoxText = "بتدوّر على إيه؟";

$useMdbNew = 1;

require $_SERVER['DOCUMENT_ROOT'] . '/common/common-start.php';
include $_SERVER['DOCUMENT_ROOT'] . '/php/search-engine.php';

// Read all asfar
$sql = "SELECT * FROM BibleSummary WHERE toPublish = 1 ORDER BY bibleOrder ASC";
$resultBibleSummary = mysqli_query($db, $sql);

require_once $_SERVER['DOCUMENT_ROOT'] . '/common/unread-suggestions.php';
$suggestions = unread_for_library($db, 'bible');

// Check latest summaries data
$sql = "SELECT * FROM BibleSummary WHERE toPublish = 1 ORDER BY publishDate DESC";
$resultSummaryRecent = mysqli_query($db, $sql);
$rowRecentSummary = $resultSummaryRecent->fetch_assoc();
$now = time();
$SummaryDate = strtotime($rowRecentSummary["publishDate"]);
$datediff = ($now - $SummaryDate) / (60 * 60 * 24);
if ($datediff <= 30)
    $showRecentSummary = true;
else
    $showRecentSummary = false;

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