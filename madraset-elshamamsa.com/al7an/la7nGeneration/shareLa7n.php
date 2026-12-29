<?php
// Database authentication file
include($_SERVER['DOCUMENT_ROOT'] . '/php/Config.php');

$la7nId = legacy_post_int('la7nId');
$shareType = $_POST['shareType'];

header('Content-Type: application/json');

$sql = 'SELECT * FROM Al7an WHERE La7nID=?';
$sqlParams = [$la7nId];
$result = db_query($db, $sql, $sqlParams);
$la7nData = mysqli_fetch_array($result, MYSQLI_ASSOC);
$socialObject = json_decode($la7nData["la7nSocial"]);
$nbShares = $socialObject->{$shareType} ?? 0;

if (
    !isset($_COOKIE['sharedLa7n' . $shareType]) || is_null($_COOKIE['sharedLa7n' . $shareType]) ||
    $_COOKIE['sharedLa7n' . $shareType] != $la7nData["La7nID"]
) {
    $nbShares++;

    // Avoid error of setting cookie after starting
    error_reporting(E_ERROR | E_PARSE);
    setcookie('sharedLa7n' . $shareType, $la7nData["La7nID"], time() + (24 * 60 * 60), '/', 'madraset-elshamamsa.com');

    // Update social counter
    $socialObject->{$shareType} = $nbShares;
    $sql = 'UPDATE Al7an SET la7nSocial = ? WHERE La7nID = ?';
    $sqlParams = [' ' . json_encode($socialObject) . ' ', $la7nId];
    $result = db_query($db, $sql, $sqlParams);
}

print json_encode(array('message' => 'Shared', 'nbShares' => $nbShares, 'code' => 1));

$db->close();
exit();
?>