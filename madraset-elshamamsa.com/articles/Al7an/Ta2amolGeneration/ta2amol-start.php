<?php
$skipCookie = 1;

$useMdbNew = 1;

include $_SERVER['DOCUMENT_ROOT'] . '/common/common-start.php';

if (!isset($ta2amolId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Al7an.php"); </script>';

// Read article data
$sql = 'SELECT * FROM Ta2amolatAl7an WHERE Ta2amolID = ?';
$sqlParams = [$ta2amolId];
$result = db_query($db, $sql, $sqlParams);
$count = mysqli_num_rows($result);
if ($count != 1)
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Al7an.php"); </script>';
$articleData = mysqli_fetch_array($result, MYSQLI_ASSOC);

/*** La7n from (Al7an) table ***/
if ($articleData["La7nID"] > 0) {
    $sql = 'SELECT * FROM Al7an WHERE La7nID = ?';
    $sqlParams = [$articleData["La7nID"]];
    $resultLa7n = db_query($db, $sql, $sqlParams);
    $la7nData = mysqli_fetch_array($resultLa7n, MYSQLI_ASSOC);
}

/*** Navigations suggestions - MOVED TO CLIENT SIDE ***/
$cat = $articleData['Category'];

/*****************************/
// 2 - Dynamic parts handled by JS (stats_v3.js and ta2amol-dynamic API)
$userExists = 0;
$didUserLike = 0;
$userID = 0;

// Close connection to DB
mysqli_close($db);
?>