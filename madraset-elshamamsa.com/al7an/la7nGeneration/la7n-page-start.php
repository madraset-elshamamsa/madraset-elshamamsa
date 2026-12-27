<?php
// If the ID of the la7n is not passed
if (!isset($la7nId) || gettype($la7nId) != "integer")
    // Cannot proceed --> redirect to maktabet el al7an
    echo '<script> location.replace("http://madraset-elshamamsa.com/al7an"); </script>';

$useMdbNew = 1;
require $_SERVER['DOCUMENT_ROOT'] . '/common/common-start.php';

// Read la7n data
$sql = 'SELECT * FROM Al7an WHERE La7nID = ?';
$sqlParams = [$la7nId];
$result = db_query($db, $sql, $sqlParams);
$count = mysqli_num_rows($result);

// If no la7n was found
if ($count != 1)
    echo '<script> location.replace("http://madraset-elshamamsa.com/al7an"); </script>';

// Else, la7n was found --> save its data
$la7nData = mysqli_fetch_array($result, MYSQLI_ASSOC);

/*** Navigations suggestions ***/
$cat = $la7nData['Monasba'];
$subCat = $la7nData['SubCategory'];
$sql = 'SELECT * FROM Al7an WHERE toPublish = 1 AND NOT La7nID = ? AND Monasba = ? ORDER BY SubCategory, OrderInSubCategory';
$sqlParams = [$la7nId, $cat];
$resultNavigationCategory = db_query($db, $sql, $sqlParams);

$taqsArticleId = $la7nData['TaqsArticleID'];
if ($taqsArticleId > 0) {
    $sql = 'SELECT * FROM TaqsArticles WHERE ID = ?';
    $sqlParams = [$taqsArticleId];
    $resultRelevantTaqs = db_query($db, $sql, $sqlParams);
}

if ($userLoggedIn == 0) {
    $userExists = 0;
    $didUserLike = 0;
    $userID = 0;
    $isUser7afezLa7n = 0;
} else {
    require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';
    $userID = SessionManager::getUserId();
    if ($userID) {
        $userExists = 1;

        // b - Howa 3amel like?
        $sql = 'SELECT * FROM LikedAl7an WHERE UserID = ? AND La7nID = ?';
        $sqlParams = [$userID, $la7nId];
        $result = db_query($db, $sql, $sqlParams);
        $count = mysqli_num_rows($result);
        if ($count == 0)
            $didUserLike = 0;
        else
            $didUserLike = 1;

        // c - Kam Wa7ed 3amel like?
        $sql = 'SELECT * FROM LikedAl7an WHERE La7nID = ?';
        $sqlParams = [$la7nId];
        $result = db_query($db, $sql, $sqlParams);
        $count = mysqli_num_rows($result);
        $nbLikers = $count;

        // d - Howa 7afez?
        $sql = 'SELECT * FROM LearntAl7an WHERE UserID = ? AND La7nID = ?';
        $sqlParams = [$userID, $la7nId];
        $result = db_query($db, $sql, $sqlParams);
        $count = mysqli_num_rows($result);
        if ($count == 0)
            $isUser7afezLa7n = 0;
        else
            $isUser7afezLa7n = 1;
    } else {
        $userExists = 0;
        $didUserLike = 0;
        $userID = 0;
        $isUser7afezLa7n = 0;
    }
}

// Close connection to DB
mysqli_close($db);
?>

<!-- Refresh the settings cookie -->
<?php
// Avoid error of setting cookie after starting
error_reporting(E_ERROR | E_PARSE);
if (empty($pwaRenderingPublicCopy) && (!isset($_COOKIE["Al7anSettings"]) || is_null($_COOKIE["Al7anSettings"])))
    setcookie('Al7anSettings', $_COOKIE["Al7anSettings"], time() + (366 * 60 * 60), '/', 'madraset-elshamamsa.com');
?>

<!-- Settings -->
<?php
$default_font = 18;
// Did the user choose some settings before?
if (!isset($_COOKIE["Al7anSettings"]) || is_null($_COOKIE["Al7anSettings"])) {
    // No --> continue with default settings
    $la7nFontSize = $default_font;
    $la7nIs3araby = 1;
    $la7nIsEbty = 1;
    $la7nIsMo3arrab = 1;
} else {
    // Cookie is set --> parse it
    // 1 - Arabic?
    if (strpos($_COOKIE["Al7anSettings"], "3araby:true") !== false)
        $la7nIs3araby = 1;
    else
        $la7nIs3araby = 0;
    // 2 - Coptic?
    if (strpos($_COOKIE["Al7anSettings"], "Ebty:true") !== false)
        $la7nIsEbty = 1;
    else
        $la7nIsEbty = 0;
    // 3 - Mo3arrab?
    if (strpos($_COOKIE["Al7anSettings"], "Mo3arrab:true") !== false)
        $la7nIsMo3arrab = 1;
    else
        $la7nIsMo3arrab = 0;
    // 4 - Font size:
    if (preg_match('/fontSize:[0-9]+/', $_COOKIE["Al7anSettings"], $matches)) {
        $la7nFontSize = explode(":", $matches[0])[1];
    } else
        $la7nFontSize = $default_font;
}
?>
