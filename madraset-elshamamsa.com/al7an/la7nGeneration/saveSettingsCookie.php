<?php
header('Content-Type: application/json');

$la7nIs3araby = $_POST['isAraby'];
$la7nIsEbty = $_POST['isEbty'];
$la7nIsMo3arrab = $_POST['isMo3arrab'];
$la7nFontSize = $_POST['fontSize'];
$la7nIsM3allem = $_POST['isM3allem'];

setcookie(
    'Al7anSettings',
    "3araby:" . $la7nIs3araby . ",Ebty:" . $la7nIsEbty . ",Mo3arrab:" . $la7nIsMo3arrab . ",fontSize:" . $la7nFontSize . ",M3allem:" . $la7nIsM3allem,
    time() + (366 * 60 * 60),
    '/',
    'madraset-elshamamsa.com'
);

print json_encode(array('code' => 1));
exit();
?>