<?php

$useMdbNew = 1;
include $_SERVER['DOCUMENT_ROOT'] . '/common/common-start.php';

$queryParameter = "";
if (isset($_GET['q'])) {
    $queryParameter = $_GET['q'];
}

$searchBoxText = "بتدوّر على إيه؟";
$isFromGloablSearchLib = true;

// Close connection to DB
mysqli_close($db);
?>