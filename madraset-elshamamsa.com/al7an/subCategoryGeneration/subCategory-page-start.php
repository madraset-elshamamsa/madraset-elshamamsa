<?php
// If the subCatId is not set, redirect to maktabet el al7an
if (!isset($subCatId))
    // Cannot proceed --> redirect to maktabet el al7an
    echo '<script> location.replace("http://madraset-elshamamsa.com/al7an"); </script>';

$useMdbNew = 1;
require $_SERVER['DOCUMENT_ROOT'] . '/common/common-start.php';

// Read subCategoryData data
$sql = 'SELECT * FROM Al7anSubcategories WHERE subCatId = ?';
$sqlParams = [$subCatId];
$resultSubCat = db_query($db, $sql, $sqlParams);
$count = mysqli_num_rows($resultSubCat);
// If no la7n was found
if ($count < 1)
    echo '<script> location.replace("http://madraset-elshamamsa.com/al7an"); </script>';

$subCatData = mysqli_fetch_array($resultSubCat, MYSQLI_ASSOC);
$monasba = $subCatData["Monasba"];
$monasbaSubCategory = $subCatData["SubCategory"];

// Read al7an data
$sql = 'SELECT * FROM Al7an WHERE Monasba = ? AND SubCategory = ? AND toPublish = 1 ORDER BY OrderInSubCategory';
$sqlParams = [$monasba, $monasbaSubCategory];
$resultAl7an = db_query($db, $sql, $sqlParams);
$resultAl7an2 = db_query($db, $sql, $sqlParams);
$count = mysqli_num_rows($resultAl7an);

// If no la7n was found
if ($count < 1)
    echo '<script> location.replace("http://madraset-elshamamsa.com/al7an"); </script>';

// Read other subcategories in same monasba
$sql = 'SELECT * FROM Al7anSubcategories WHERE Monasba = ? ORDER BY OrderOfSubCat, subCatId';
$sqlParams = [$monasba];
$resultSubCatNav = db_query($db, $sql, $sqlParams);

// Close connection to DB
mysqli_close($db);
?>

<!-- Get monasba link -->
<?php
$monasbaUrl = "#";
if ($monasba == "أسبوع الآلام")
    $monasbaUrl = "https://madraset-elshamamsa.com/al7an/Osbo3ElAlam.php";
elseif ($monasba == "التسبحة")
    $monasbaUrl = "https://madraset-elshamamsa.com/al7an/Tasbe7a.php";
elseif ($monasba == "الخمسين المقدسة")
    $monasbaUrl = "https://madraset-elshamamsa.com/al7an/5amasin.php";
elseif ($monasba == "الصوم الكبير")
    $monasbaUrl = "https://madraset-elshamamsa.com/al7an/ElSomElKebir.php";
elseif ($monasba == "القداس")
    $monasbaUrl = "https://madraset-elshamamsa.com//al7an/Odas.php";
elseif ($monasba == "المناسبات")
    $monasbaUrl = "https://madraset-elshamamsa.com/al7an/Monasbat.php";
elseif ($monasba == "الميلاد و الغطاس")
    $monasbaUrl = "https://madraset-elshamamsa.com/al7an/MiladGhotas.php";
elseif ($monasba == "رفع بخور باكر و عشية")
    $monasbaUrl = "https://madraset-elshamamsa.com/al7an/Raf3B5or.php";
elseif ($monasba == "صوم الرسل")
    $monasbaUrl = "https://madraset-elshamamsa.com/al7an/SomElRosol.php";
elseif ($monasba == "صوم العدرا")
    $monasbaUrl = "https://madraset-elshamamsa.com/al7an/SomEl3adra.php";
elseif ($monasba == "عيد النيروز")
    $monasbaUrl = "https://madraset-elshamamsa.com/al7an/Nayroz.php";
elseif ($monasba == "كيهك")
    $monasbaUrl = "https://madraset-elshamamsa.com/al7an/Keyahk.php";
?>

<!-- Refresh the settings cookie -->
<?php
// Avoid error of setting cookie after starting
error_reporting(E_ERROR | E_PARSE);
if (isset($_COOKIE["Al7anSettings"]))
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
