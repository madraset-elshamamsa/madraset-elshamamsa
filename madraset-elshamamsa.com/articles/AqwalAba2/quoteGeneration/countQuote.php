<?php
// Database authentication file
include($_SERVER['DOCUMENT_ROOT'] . '/php/Config.php');

$quoteId = legacy_post_int('quoteId');
$shareType = $_POST['countType'];

header('Content-Type: application/json');

$sql = 'SELECT * FROM AqwalAba2 WHERE QuoteID=?';
$sqlParams = [$quoteId];
$result = db_query($db, $sql, $sqlParams);
$wa3zaData = mysqli_fetch_array($result, MYSQLI_ASSOC);
$socialObject = json_decode($wa3zaData["Counters"]);
$nbShares = $socialObject->{$shareType} ?? 0;

if (
    !isset($_COOKIE['countQuote' . $shareType]) || is_null($_COOKIE['countQuote' . $shareType]) ||
    $_COOKIE['countQuote' . $shareType] != $wa3zaData["QuoteID"]
) {
    $nbShares++;

    // Avoid error of setting cookie after starting
    error_reporting(E_ERROR | E_PARSE);
    setcookie('countQuote' . $shareType, $wa3zaData["QuoteID"], time() + (24 * 60 * 60), '/', 'madraset-elshamamsa.com');

    // Update social counter
    $socialObject->{$shareType} = $nbShares;
    $sql = 'UPDATE AqwalAba2 SET Counters = ? WHERE QuoteID = ?';
    $sqlParams = [' ' . json_encode($socialObject) . ' ', $quoteId];
    $result = db_query($db, $sql, $sqlParams);
}

print json_encode(array('message' => 'Shared', 'nbShares' => $nbShares, 'code' => 1));

$db->close();
exit();
