<?php
    // Database authentication file
    include($_SERVER['DOCUMENT_ROOT'].'/php/Config.php');
    
    $darsId = legacy_post_int('darsId');
    $shareType = $_POST['countType'];

    header('Content-Type: application/json');

    $sql = 'SELECT * FROM CopticLessons WHERE DarsID=?';
    $sqlParams = [$darsId];
    $result = db_query($db, $sql, $sqlParams);
    $Data = mysqli_fetch_array($result,MYSQLI_ASSOC);
    $socialObject = json_decode($Data["darsCounters"]);
    $nbShares = $socialObject->{$shareType} ?? 0;

    if(!isset($_COOKIE['countdars'.$shareType]) || is_null($_COOKIE['countdars'.$shareType]) ||
     $_COOKIE['countdars'.$shareType] != $Data["DarsID"]) 
     {
        $nbShares++;

        // Avoid error of setting cookie after starting
        error_reporting(E_ERROR | E_PARSE);
        setcookie('countdars'.$shareType,$Data["DarsID"] , time()+(24*60*60), '/', 'madraset-elshamamsa.com');
        
        // Update social counter
        $socialObject->{$shareType} = $nbShares;
        $sql = 'UPDATE CopticLessons SET darsCounters = ? WHERE DarsID = ?';
        $sqlParams = [' ' . json_encode($socialObject) . ' ', $darsId];
        $result = db_query($db, $sql, $sqlParams);    
     }

    print json_encode(array('message' => 'Shared', 'nbShares' => $nbShares, 'code' => 1));

    $db->close();
    exit();
?>