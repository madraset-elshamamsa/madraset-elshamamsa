<?php
include ($_SERVER['DOCUMENT_ROOT'] . "/php/Config.php");
$sql = "EXPLAIN LikedSeneksar";
$result = $db->query($sql);
if ($result) {
    echo "Exists";
} else {
    echo "Doesn't exist";
}
?>
