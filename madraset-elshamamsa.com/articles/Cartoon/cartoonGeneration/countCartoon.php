<?php
    // Database authentication file
    include($_SERVER['DOCUMENT_ROOT'].'/php/Config.php');
    
    $cartoonId = legacy_post_int('cartoonId');
    $shareType = $_POST['countType'];

    header('Content-Type: application/json');

    $sql = 'SELECT * FROM BibleCartoon WHERE CartoonID=?';
    $sqlParams = [$cartoonId];
    $result = db_query($db, $sql, $sqlParams);
    $Data = mysqli_fetch_array($result,MYSQLI_ASSOC);
    $socialObject = json_decode($Data["cartoonCounters"]);
    $nbShares = $socialObject->{$shareType} ?? 0;

    if(!isset($_COOKIE['countCartoon'.$shareType]) || is_null($_COOKIE['countCartoon'.$shareType]) ||
     $_COOKIE['countCartoon'.$shareType] != $Data["CartoonID"]) 
     {
        $nbShares++;

        // Avoid error of setting cookie after starting
        error_reporting(E_ERROR | E_PARSE);
        setcookie('countCartoon'.$shareType,$Data["CartoonID"] , time()+(24*60*60), '/', 'madraset-elshamamsa.com');
        
        // Update social counter
        $socialObject->{$shareType} = $nbShares;
        $sql = 'UPDATE BibleCartoon SET cartoonCounters = ? WHERE CartoonID = ?';
        $sqlParams = [' ' . json_encode($socialObject) . ' ', $cartoonId];
        $result = db_query($db, $sql, $sqlParams);    
     }

    print json_encode(array('message' => 'Shared', 'nbShares' => $nbShares, 'code' => 1));

    $db->close();
    exit();
?>