<?php
$skipCookie = 1;
$useMdbNew = 1;
include $_SERVER['DOCUMENT_ROOT'] . '/common/common-start.php';

if (!isset($sefrId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/bibleSummary.php"); </script>';

// Read sefr data
$sql = 'SELECT * FROM BibleSummary WHERE ID = ?';
$sqlParams = [$sefrId];
$result = db_query($db, $sql, $sqlParams);
$count = mysqli_num_rows($result);
if ($count != 1)
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/bibleSummary.php"); </script>';
$sefrData = mysqli_fetch_array($result, MYSQLI_ASSOC);

/*** Navigations suggestions ***/
$pieces = explode(" -", $sefrData['Title']);
$cat = $pieces[0];
$sql = 'SELECT * FROM VerseWithExplanation WHERE Shahed REGEXP ? ORDER BY publishDate DESC';
$sqlParams = [$cat . ' [0-9]+.*'];
$resultNavigationVerse = db_query($db, $sql, $sqlParams);
$sql = 'SELECT * FROM BibleCartoon WHERE Shahed REGEXP ?'
    . (empty($pwaRenderingPublicCopy) ? '' : ' AND toPublish = 1') . ' ORDER BY publishDate DESC';
$resultNavigationCartoon = db_query($db, $sql, [$cat . ' [0-9]+.*']);

$catSefr = $sefrData['Category'];
$sql = 'SELECT * FROM BibleSummary WHERE toPublish = 1 AND NOT ID = ? AND Category = ? ORDER BY bibleOrder ASC';
$sqlParams = [$sefrId, $catSefr];
$resultNavigationCategory = db_query($db, $sql, $sqlParams);
$sql = 'SELECT * FROM BibleSummary WHERE toPublish = 1 AND NOT ID = ? AND Title LIKE ? ORDER BY bibleOrder ASC';
$sqlParams = [$sefrId, $cat . '%'];
$resultNavigationSame = db_query($db, $sql, $sqlParams);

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
        $sql = 'SELECT * FROM LikedArticles WHERE UserID = ? AND ArticleID = ?';
        $sqlParams = [$userID, $sefrData['ArticleID']];
        $result = db_query($db, $sql, $sqlParams);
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
