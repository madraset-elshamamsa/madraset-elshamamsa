<?php
$skipCookie = 1;
$useMdbNew = 1;
include $_SERVER['DOCUMENT_ROOT'] . '/common/common-start.php';

if (!isset($cartoonId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Cartoon.php"); </script>';

// Read sefr data
$sql = 'SELECT * FROM BibleCartoon WHERE CartoonID = ?';
$sqlParams = [$cartoonId];
$result = db_query($db, $sql, $sqlParams);
$count = mysqli_num_rows($result);
if ($count != 1)
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Cartoon.php"); </script>';
$cartoonData = mysqli_fetch_array($result, MYSQLI_ASSOC);

/*** Navigations suggestions ***/
$shahedFull = explode(" ", $cartoonData["Shahed"]);
$sefrShahed = $shahedFull[0];
require_once $_SERVER['DOCUMENT_ROOT'] . '/common/unread-suggestions.php';
$suggestions = unread_for_article($db, 'cartoon', (int) $cartoonId,
    static fn(array $row): bool => $sefrShahed !== '' && str_starts_with($row['Shahed'], $sefrShahed . ' '));

/* Link to Bible Summary */
$countBibleResult = 0;
if ($sefrShahed != "") {
    $sql = 'SELECT * FROM BibleSummary WHERE TITLE LIKE ?';
    $sqlParams = [$sefrShahed . '%'];
    $resultRelevantBible = db_query($db, $sql, $sqlParams);
    $countBibleResult = mysqli_num_rows($resultRelevantBible);
}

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
        $sql = 'SELECT * FROM LikedCartoon WHERE UserID = ? AND CartoonID = ?';
        $sqlParams = [$userID, $cartoonId];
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