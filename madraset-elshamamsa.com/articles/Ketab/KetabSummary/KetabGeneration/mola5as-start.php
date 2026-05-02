<?php
$skipCookie = 1;
$useMdbNew = 1;
include $_SERVER['DOCUMENT_ROOT'] . '/common/common-start.php';

if (!isset($ketabId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Mola5asat.php"); </script>';

// Read article data
$sql = "SELECT * FROM KotobWTa2amolat WHERE KetabID = " . $ketabId;
$result = mysqli_query($db, $sql);
$count = mysqli_num_rows($result);
if ($count != 1)
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Mola5asat.php"); </script>';
$articleData = mysqli_fetch_array($result, MYSQLI_ASSOC);

/*** Navigations suggestions ***/
$cat = $articleData['Category'];
$sql = "SELECT * FROM KotobWTa2amolat WHERE toPublish = 1 AND NOT KetabID = $ketabId AND Category = '$cat' ORDER BY isRecommended DESC, publishDate DESC";
$resultNavigationCategory = mysqli_query($db, $sql);

$authorsObject = json_decode($articleData["KetabAuthor"]);
$authorsText = $authorsObject->{'author'};
$strAuthorCheck = "";
for ($loopCounter = 0; $loopCounter < sizeof($authorsText); $loopCounter++) {
    if ($loopCounter > 0)
        $strAuthorCheck = $strAuthorCheck . ' OR ';
    $strAuthorCheck = $strAuthorCheck . " KetabAuthor LIKE " . "'%" . $authorsText[$loopCounter] . "%'";
}

$wa3ez = $articleData['KetabAuthor'];
$sql = "SELECT * FROM KotobWTa2amolat WHERE toPublish = 1 AND NOT KetabID = $ketabId AND ($strAuthorCheck) ORDER BY isRecommended DESC, publishDate DESC";
$resultNavigationAuthor = mysqli_query($db, $sql);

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
        $sql = "SELECT * FROM LikedArticles WHERE UserID = " . $userID . " AND ArticleID = " . $articleData['ArticleID'];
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