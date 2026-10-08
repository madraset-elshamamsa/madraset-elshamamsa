<?php
// If the ID of the la7n is not passed
if (!isset($monasba))
    // Cannot proceed --> redirect to maktabet el al7an
    echo '<script> location.replace("http://madraset-elshamamsa.com/al7an/"); </script>';

$searchBoxInNav = 1;
$searchBoxText = "بتدوّر على إيه؟";

$useMdbNew = 1;
require $_SERVER['DOCUMENT_ROOT'] . '/common/common-start.php';
require $_SERVER['DOCUMENT_ROOT'] . '/php/search-engine.php';

// Read monasba data
$sql = "SELECT * FROM Al7an WHERE Monasba = '$monasba' AND toPublish = 1 ORDER BY SubCategory, OrderInSubCategory";
$resultMonasba = mysqli_query($db, $sql);

// Read sub-category list
$sql = "SELECT * FROM Al7anSubcategories WHERE Monasba = '$monasba' ORDER BY OrderOfSubCat, subCatId";
$resultCategory = mysqli_query($db, $sql);

// For async loading of images
$comingFromTaqsLib = true;

// Get query parameter (if any)
$queryParameter = "";
if (isset($_GET['q'])) {
    $queryParameter = $_GET['q'];
}

// Gamification: Get total hymns in this monasba
$sql = "SELECT COUNT(*) as NbAl7an FROM Al7an WHERE Monasba = '$monasba'";
$resultMonasbaCount = mysqli_query($db, $sql);
$rowMonasbaCount = $resultMonasbaCount->fetch_assoc();
$totalMonasbaAl7an = $rowMonasbaCount["NbAl7an"];

// Gamification: Get user's saved hymns for this monasba
$user7efzMonasba = 0;
if ($userLoggedIn == 1) {
    require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';
    $userID = SessionManager::getUserId();
    
    if ($userID) {
        $sql = "SELECT COUNT(*) as Nb7efzAl7an
            FROM LearntAl7an
            INNER JOIN Al7an ON LearntAl7an.La7nID = Al7an.La7nID
            WHERE UserID = $userID AND Monasba = '$monasba'";
        $resultUser7efz = mysqli_query($db, $sql);
        $rowUser7efz = $resultUser7efz->fetch_assoc();
        $user7efzMonasba = $rowUser7efz["Nb7efzAl7an"];
    }
}

// Close connection to DB
mysqli_close($db);
?>
