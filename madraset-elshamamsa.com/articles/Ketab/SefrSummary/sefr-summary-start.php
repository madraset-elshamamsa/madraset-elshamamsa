<?php
$skipCookie = 1;
$useMdbNew = 1;
include $_SERVER['DOCUMENT_ROOT'] . '/common/common-start.php';

if (!isset($sefrId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/bibleSummary.php"); </script>';

// Read sefr data
$sql = "SELECT * FROM BibleSummary WHERE ID = " . $sefrId;
$result = mysqli_query($db, $sql);
$count = mysqli_num_rows($result);
if ($count != 1)
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/bibleSummary.php"); </script>';
$sefrData = mysqli_fetch_array($result, MYSQLI_ASSOC);

/*** Navigations suggestions ***/
$pieces = explode(" -", $sefrData['Title']);
$cat = $pieces[0];
$sql = "SELECT * FROM VerseWithExplanation WHERE Shahed REGEXP '" . $cat . " [0-9]+.*' ORDER BY publishDate DESC";
$resultNavigationVerse = mysqli_query($db, $sql);
$sql = "SELECT * FROM BibleCartoon WHERE Shahed REGEXP '" . $cat . " [0-9]+.*'"
    . (empty($pwaRenderingPublicCopy) ? '' : ' AND toPublish = 1') . " ORDER BY publishDate DESC";
$resultNavigationCartoon = mysqli_query($db, $sql);

$catSefr = $sefrData['Category'];
$sql = "SELECT * FROM BibleSummary WHERE toPublish = 1 AND NOT ID = $sefrId AND Category = '$catSefr' ORDER BY bibleOrder ASC";
$resultNavigationCategory = mysqli_query($db, $sql);
$sql = "SELECT * FROM BibleSummary WHERE toPublish = 1 AND NOT ID = $sefrId AND Title LIKE '$cat%' ORDER BY bibleOrder ASC";
$resultNavigationSame = mysqli_query($db, $sql);

/*****************************/
// 2 - Check number of people who liked ... and did the user like it or not?
// a - Howa 3amel account?
if ($userLoggedIn == 0) {
    $userExists = 0;
    $didUserLike = 0;
    $userID = 0;
} else {
    require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';
    $userID = SessionManager::getUserId();
    if ($userID) {
        $userExists = 1;

        // b - Howa 3amel like?
        $sql = "SELECT * FROM LikedArticles WHERE UserID = " . $userID . " AND ArticleID = " . $sefrData['ArticleID'];
        $result = mysqli_query($db, $sql);
        $count = mysqli_num_rows($result);
        if ($count == 0)
            $didUserLike = 0;
        else
            $didUserLike = 1;
    } else {
        $userExists = 0;
        $didUserLike = 0;
        $userID = 0;
    }
}

// Close connection to DB
mysqli_close($db);
?>
