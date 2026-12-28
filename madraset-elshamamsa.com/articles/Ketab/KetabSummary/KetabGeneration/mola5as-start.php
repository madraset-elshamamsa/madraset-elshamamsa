<?php
$skipCookie = 1;
$useMdbNew = 1;
include $_SERVER['DOCUMENT_ROOT'] . '/common/common-start.php';

if (!isset($ketabId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Mola5asat.php"); </script>';

// Read article data
$sql = 'SELECT * FROM KotobWTa2amolat WHERE KetabID = ?';
$sqlParams = [$ketabId];
$result = db_query($db, $sql, $sqlParams);
$count = mysqli_num_rows($result);
if ($count != 1)
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Mola5asat.php"); </script>';
$articleData = mysqli_fetch_array($result, MYSQLI_ASSOC);

/*** Navigations suggestions ***/
$cat = $articleData['Category'];
$sql = 'SELECT * FROM KotobWTa2amolat WHERE toPublish = 1 AND NOT KetabID = ? AND Category = ? ORDER BY isRecommended DESC, publishDate DESC';
$sqlParams = [$ketabId, $cat];
$resultNavigationCategory = db_query($db, $sql, $sqlParams);

$authorsObject = json_decode($articleData["KetabAuthor"]);
$authorsText = $authorsObject->{'author'};
$authorConditions = [];
$authorParams = [];
foreach ($authorsText as $authorName) {
    $authorConditions[] = 'KetabAuthor LIKE ?';
    $authorParams[] = '%' . $authorName . '%';
}
$strAuthorCheck = $authorConditions ? implode(' OR ', $authorConditions) : '0';

$wa3ez = $articleData['KetabAuthor'];
$sql = 'SELECT * FROM KotobWTa2amolat WHERE toPublish = 1 AND NOT KetabID = ? AND (' . $strAuthorCheck . ') ORDER BY isRecommended DESC, publishDate DESC';
$sqlParams = array_merge([$ketabId], $authorParams);
$resultNavigationAuthor = db_query($db, $sql, $sqlParams);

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