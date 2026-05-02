<?php
$skipCookie = 1;
$useMdbNew = 1;
include $_SERVER['DOCUMENT_ROOT'] . '/common/common-start.php';

if (!isset($wa3zaId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Wa3zat.php"); </script>';

// Read article data
$sql = "SELECT * FROM Wa3zat WHERE Wa3zaID = " . $wa3zaId;
$result = mysqli_query($db, $sql);
$count = mysqli_num_rows($result);
if ($count != 1)
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Wa3zat.php"); </script>';
$articleData = mysqli_fetch_array($result, MYSQLI_ASSOC);

/*** Navigations suggestions ***/
$cat = $articleData['Category'];
$sql = "SELECT * FROM Wa3zat WHERE toPublish = 1 AND NOT Wa3zaID = $wa3zaId AND Category = '$cat' ORDER BY isRecommended DESC, publishDate DESC";
$resultNavigationCategory = mysqli_query($db, $sql);

$wa3ez = $articleData['Wa3ez'];
$sql = "SELECT * FROM Wa3zat WHERE toPublish = 1 AND NOT Wa3zaID = $wa3zaId AND Wa3ez = '$wa3ez' ORDER BY isRecommended DESC, publishDate DESC";
$resultNavigationWa3ez = mysqli_query($db, $sql);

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
        $sql = "SELECT * FROM LikedWa3zat WHERE UserID = " . $userID . " AND Wa3zaID = " . $articleData['Wa3zaID'];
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