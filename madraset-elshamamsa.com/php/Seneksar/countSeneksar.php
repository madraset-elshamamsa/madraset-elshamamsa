<?php
    // Database authentication file
    include($_SERVER['DOCUMENT_ROOT'].'/php/Config.php');
    
    $neededDay = legacy_post_int('neededDay');
    $neededMonth = legacy_post_int('neededMonth');
    $shareType = $_POST['countType'];

    $neededDate = date('m-d', mktime(0, 0, 0, $neededMonth, $neededDay, date("Y")));

    header('Content-Type: application/json');

    $sql = 'SELECT * FROM Seneksar WHERE DateMilady LIKE ?';
    $sqlParams = ['____-' . $neededDate];
    $result = db_query($db, $sql, $sqlParams);
    $Data = mysqli_fetch_array($result,MYSQLI_ASSOC);
    $socialObject = json_decode($Data["seneksarCounters"]);
    $nbShares = $socialObject->{$shareType} ?? 0;

    if(!isset($_COOKIE['countseneksar'.$shareType]) || is_null($_COOKIE['countseneksar'.$shareType]) ||
     $_COOKIE['countseneksar'.$shareType] != $Data["ID"]) 
     {
        $nbShares++;

        // Avoid error of setting cookie after starting
        error_reporting(E_ERROR | E_PARSE);
        setcookie('countseneksar'.$shareType,$Data["ID"] , time()+(24*60*60), '/', 'madraset-elshamamsa.com');
        
        // Update social counter
        $socialObject->{$shareType} = $nbShares;
        $sql = 'UPDATE Seneksar SET seneksarCounters = ? WHERE DateMilady LIKE ?';
        $sqlParams = [' ' . json_encode($socialObject) . ' ', '____-' . $neededDate];
        $result = db_query($db, $sql, $sqlParams);    
     }

    print json_encode(array('message' => 'Shared', 'nbShares' => $nbShares, 'code' => 1));

    $db->close();
    exit();
?>