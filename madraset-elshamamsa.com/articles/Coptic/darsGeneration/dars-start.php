<?php
//$skipCookie = 1; // Remove it to be able to see and mark progress
//TODO: revisit later on
$useMdbNew = 1;
include $_SERVER['DOCUMENT_ROOT'] . '/common/common-start.php';

if (!isset($darsId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Coptic.php"); </script>';

// Read article data
$sql = 'SELECT * FROM CopticLessons WHERE DarsID = ?';
$sqlParams = [$darsId];
$result = db_query($db, $sql, $sqlParams);
$count = mysqli_num_rows($result);
if ($count != 1)
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Coptic.php"); </script>';
$articleData = mysqli_fetch_array($result, MYSQLI_ASSOC);

/*** Navigations suggestions ***/
$sql = 'SELECT * FROM CopticLessons WHERE toPublish = 1 AND DarsOrder > ? ORDER BY DarsOrder ASC';
$sqlParams = [$articleData['DarsOrder']];
$resultNavigationCategory = db_query($db, $sql, $sqlParams);

/*****************************/
// 2 - Check number of people who liked ... and did the user like it or not?
// a - Howa 3amel account?
if ($userLoggedIn == 0) {
    $userExists = 0;
    $didUserLike = 0;
    $userID = 0;
    $resultLearned = null;
    $isUser7afezDars = 0;
    $learntDorosResult = [];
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

        /*** Leant lessons ***/
        // c - Howa 7afez?
        $sql = 'SELECT * FROM LearntCopticLessons WHERE UserID = ? AND DarsID = ?';
        $sqlParams = [$userID, $darsId];
        $result7efz = db_query($db, $sql, $sqlParams);
        $count = mysqli_num_rows($result7efz);
        if ($count == 0)
            $isUser7afezDars = 0;
        else
            $isUser7afezDars = 1;

        $learntDorosResult = [];
        $sql = 'SELECT DarsID FROM LearntCopticLessons WHERE UserID = ?';
        $sqlParams = [$userID];
        $resultLearned = db_query($db, $sql, $sqlParams);
        while ($row7efz = $resultLearned->fetch_assoc()) {
            $learntDorosResult[] = $row7efz["DarsID"];
        }
    }
}

// Close connection to DB
mysqli_close($db);
?>