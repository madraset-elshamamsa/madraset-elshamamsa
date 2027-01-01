<?php
$skipCookie = 1;
$useMdbNew = 1;
include $_SERVER['DOCUMENT_ROOT'] . '/common/common-start.php';

if (!isset($wa3zaId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Wa3zat.php"); </script>';

// Read article data
$sql = 'SELECT * FROM Wa3zat WHERE Wa3zaID = ?';
$sqlParams = [$wa3zaId];
$result = db_query($db, $sql, $sqlParams);
$count = mysqli_num_rows($result);
if ($count != 1)
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Wa3zat.php"); </script>';
$articleData = mysqli_fetch_array($result, MYSQLI_ASSOC);

/*** Navigations suggestions ***/
$cat = $articleData['Category'];
require_once $_SERVER['DOCUMENT_ROOT'] . '/common/unread-suggestions.php';
$suggestions = unread_for_article($db, 'wa3zat', (int) $wa3zaId);

$wa3ez = $articleData['Wa3ez'];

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
        $sql = 'SELECT * FROM LikedWa3zat WHERE UserID = ? AND Wa3zaID = ?';
        $sqlParams = [$userID, $articleData['Wa3zaID']];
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