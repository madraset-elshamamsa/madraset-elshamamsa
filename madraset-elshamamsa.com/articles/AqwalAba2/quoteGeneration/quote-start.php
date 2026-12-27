<?php
$skipCookie = 1;
$useMdbNew = 1;
include $_SERVER['DOCUMENT_ROOT'] . '/common/common-start.php';

if (!isset($quoteId))
    // Go to main quotes page
    echo '<script> location.replace("http://madraset-elshamamsa.com/articles/html/AqwalAba2.php"); </script>';

// Read current quote contents from DB
$sql = 'SELECT * FROM AqwalAba2 WHERE QuoteID = ?';
$sqlParams = [$quoteId];
$result = db_query($db, $sql, $sqlParams);
$count = mysqli_num_rows($result);
if ($count != 1)
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/AqwalAba2.php"); </script>';
$articleData = mysqli_fetch_array($result, MYSQLI_ASSOC);

/*** Navigations suggestions ***/
$saintId = $articleData['SaintTati5Id'];
if ($saintId > 0) {
    $sql = 'SELECT * FROM Tari5Kenisa WHERE ID = ?';
    $sqlParams = [$saintId];
    $resultTari5 = db_query($db, $sql, $sqlParams);
    $rowTari5 = mysqli_fetch_array($resultTari5, MYSQLI_ASSOC);
} else $rowTari5 = null;

$seneksarId = $articleData['SeneksarID'];
if ($seneksarId > 0) {
    $sql = 'SELECT * FROM Seneksar WHERE ID = ?';
    $sqlParams = [$seneksarId];
    $resultSeneksar = db_query($db, $sql, $sqlParams);
    $rowSeneksar = mysqli_fetch_array($resultSeneksar, MYSQLI_ASSOC);
} else $rowSeneksar = null;

$cat = $articleData['Category'];
$sql = 'SELECT * FROM AqwalAba2 WHERE toPublish = 1 AND NOT QuoteID = ? AND Category = ? ORDER BY isRecommended DESC, publishDate DESC';
$sqlParams = [$quoteId, $cat];
$resultNavigationCategory = db_query($db, $sql, $sqlParams);

$author = $articleData['Author'];
$sql = 'SELECT * FROM AqwalAba2 WHERE toPublish = 1 AND NOT QuoteID = ? AND Author = ? ORDER BY isRecommended DESC, publishDate DESC';
$sqlParams = [$quoteId, $author];
$resultNavigationWa3ez = db_query($db, $sql, $sqlParams);

// Check if user likes this quote or not
if ($userLoggedIn == 0) {
    $userExists = 0;
    $didUserLike = 0;
    $userID = 0;
} else {
    require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';
    $userID = SessionManager::getUserId();
    if ($userID) {
        // User logged in
        $userExists = 1;

        // Check if the user liked the quote before
        $sql = 'SELECT * FROM LikedQuotes WHERE UserID = ? AND QuoteID = ?';
        $sqlParams = [$userID, $quoteId];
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

// Disconnect to DB
mysqli_close($db);
