<?php
$skipCookie = 1;
$useMdbNew = 1;
include $_SERVER['DOCUMENT_ROOT'] . '/common/common-start.php';

if (!isset($articleId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Tari5Kenisa.php"); </script>';

// Read article data
$sql = 'SELECT * FROM Tari5Kenisa WHERE ID = ?';
$sqlParams = [$articleId];
$result = db_query($db, $sql, $sqlParams);
$count = mysqli_num_rows($result);
if ($count != 1)
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Tari5Kenisa.php"); </script>';
$articleData = mysqli_fetch_array($result, MYSQLI_ASSOC);

/*** Navigations suggestions ***/
$cat = $articleData['Category'];
$sql = 'SELECT * FROM Tari5Kenisa WHERE ToPublish = 1 AND NOT ID = ? AND Category = ? ORDER BY isRecommended DESC, PublishDate DESC';
$sqlParams = [$articleId, $cat];
$resultNavigationCategory = db_query($db, $sql, $sqlParams);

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
        $sqlParams = [$userID, $articleData['ArticleID']];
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