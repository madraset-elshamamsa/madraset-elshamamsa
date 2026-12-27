<?php
$useMdbNew = 1;
require $_SERVER['DOCUMENT_ROOT'] . '/common/common-start.php';

// Parameters
// 1) Maximum difficulty level
$sql = "SELECT MAX(DifficultyLevel) AS MaxDiffiultyLevel FROM Al7an";
$result = mysqli_query($db, $sql);
$row = $result->fetch_assoc();
$MaxDiffiultyLevel = $row["MaxDiffiultyLevel"];
// 2) Monasbat
$sql = "SELECT DISTINCT Monasba FROM Al7an ORDER BY Monasba";
$result = mysqli_query($db, $sql);
$nbMonasbat = 0;
while ($row = $result->fetch_assoc()) {
    $Monasbat[] = $row["Monasba"];
    $nbMonasbat++;
}

// DB operations:
// 1) Al7an sorted by difficulty level
for ($i = 1; $i <= $MaxDiffiultyLevel; $i++) {
    $sql = 'SELECT * FROM Al7an WHERE DifficultyLevel = ? AND toPublish = 1 ORDER BY Monasba, SubCategory';
    $sqlParams = [$i];
    ${"resultLevel" . $i} = db_query($db, $sql, $sqlParams);
}

// 2) Number of al7an per monasba
$sql = "SELECT COUNT(*) as NbAl7an FROM Al7an GROUP BY Monasba";
$result = mysqli_query($db, $sql);
while ($row = $result->fetch_assoc()) {
    $NbAl7anMostawa[] = $row["NbAl7an"];
}

// 3) Number of al7an per level
$sql = "SELECT COUNT(*) as NbAl7an FROM Al7an GROUP BY DifficultyLevel";
$result = mysqli_query($db, $sql);
while ($row = $result->fetch_assoc()) {
    $NbAl7anLevel[] = $row["NbAl7an"];
}

$Nb7efzMonasbat = [];
$Nb7efzLevel = [];
$learntAl7anResult = [];

// 4) User-related data
if ($userLoggedIn == 0) {
    $userID = -1;
} else {
    require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';
    $userID = SessionManager::getUserId();
    if (!$userID) {
        $userID = -1;
    } else {
        // a) User's al7an list
        $sql = 'SELECT La7nID FROM LearntAl7an WHERE UserID = ?';
        $sqlParams = [$userID];
        $result = db_query($db, $sql, $sqlParams);
        while ($row7efz = $result->fetch_assoc()) {
            $learntAl7anResult[] = $row7efz["La7nID"];
        }

        // b) User's counters [Monasbat]
        // Join LearntAl7an with Al7an on La7nID match and UserID = $userID
        // Then sort by Monasba
        $sql = 'SELECT Monasba, COUNT(*) as Nb7efzAl7an
            FROM LearntAl7an
            INNER JOIN Al7an ON LearntAl7an.La7nID = Al7an.La7nID
            WHERE UserID = ?
            GROUP BY Monasba';
        $sqlParams = [$userID];
        $result = db_query($db, $sql, $sqlParams);
        while ($row = $result->fetch_assoc()) {
            $Nb7efzMonasbat[] = $row["Monasba"];
            $Nb7efzAl7anMostawa[] = $row["Nb7efzAl7an"];
        }
    }

    // c) User's counters [Level]
    // Join LearntAl7an with Al7an on La7nID match and UserID = $userID
    // Then sort by level
    $sql = 'SELECT DifficultyLevel, COUNT(*) as Nb7efzAl7an
        FROM LearntAl7an
        INNER JOIN Al7an ON LearntAl7an.La7nID = Al7an.La7nID
        WHERE UserID = ?
        GROUP BY DifficultyLevel';
    $sqlParams = [$userID];
    $result = db_query($db, $sql, $sqlParams);
    while ($row = $result->fetch_assoc()) {
        $Nb7efzLevel[] = $row["DifficultyLevel"];
        $Nb7efzAl7anLevel[] = $row["Nb7efzAl7an"];
    }

}

// Check la7n el shahr data
$todayDate = date('Y-m');
$sql = 'SELECT * FROM La7nElShahr WHERE DateMilady LIKE ?';
$sqlParams = [$todayDate . '-__'];
$resultLa7nShahr = db_query($db, $sql, $sqlParams);
$rowLa7nShahr = mysqli_fetch_array($resultLa7nShahr, MYSQLI_ASSOC);
$la7nElShahrId = (int) $rowLa7nShahr['La7nID'];
//$la7nElShahrId = 80;
$sql = 'SELECT * FROM Al7an WHERE La7nId = ?';
$sqlParams = [$la7nElShahrId];
$resultLa7nElShahr = db_query($db, $sql, $sqlParams);
$rowLa7nElShahr = $resultLa7nElShahr ? $resultLa7nElShahr->fetch_assoc() : null;

// Close connection to DB
mysqli_close($db);
?>