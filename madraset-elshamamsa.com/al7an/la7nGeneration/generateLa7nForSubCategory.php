<?php
/* la7n-page-start.php */

// Database authentication file
include $_SERVER['DOCUMENT_ROOT'] . "/php/Config.php";

// Read la7n data
$sql = 'SELECT * FROM Al7an WHERE La7nID = ?';
$sqlParams = [$la7nId];
$result = db_query($db, $sql, $sqlParams);
$count = mysqli_num_rows($result);
// If no la7n was found
if ($count != 1)
    exit;
// Else, la7n was found --> save its data
$la7nData = mysqli_fetch_array($result, MYSQLI_ASSOC);

// Close connection to DB
mysqli_close($db);

/* la7n-page-head.php */
/* la7n-intro.php */
echo '
    <div class="divider-new my-5">
        <h2 class="text-center mx-3 fw-light">' . $la7nData["La7nTitle"] . '</h2>
    </div>';
/* la7n-audio.php */
/* la7n-text.php */
require $_SERVER['DOCUMENT_ROOT'] . "/al7an/la7nGeneration/la7n-text-only.php";
?>