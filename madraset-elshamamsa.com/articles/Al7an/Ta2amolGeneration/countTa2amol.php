<?php
    // Database authentication file
    include($_SERVER['DOCUMENT_ROOT'].'/php/Config.php');
    
    $ta2amolId = $_POST['ta2amolId'];
    $shareType = $_POST['countType'];

    header('Content-Type: application/json');

    $sql = "SELECT * FROM Ta2amolatAl7an WHERE Ta2amolID=".$ta2amolId;
    $result = mysqli_query($db,$sql);
    $Data = mysqli_fetch_array($result,MYSQLI_ASSOC);
    $socialObject = json_decode($Data["ta2amolCounters"]);
    $nbShares = $socialObject->{$shareType};

    if(!isset($_COOKIE['countta2amol'.$shareType]) || is_null($_COOKIE['countta2amol'.$shareType]) ||
     $_COOKIE['countta2amol'.$shareType] != $Data["Ta2amolID"]) 
     {
        $nbShares++;

        // Avoid error of setting cookie after starting
        error_reporting(E_ERROR | E_PARSE);
        setcookie('countta2amol'.$shareType,$Data["Ta2amolID"] , time()+(24*60*60), '/', 'madraset-elshamamsa.com');
        
        // Update social counter
        $socialObject->{$shareType} = $nbShares;
        $sql = "UPDATE Ta2amolatAl7an SET ta2amolCounters = ' ".json_encode($socialObject)." ' WHERE Ta2amolID = ".$ta2amolId;
        $result = mysqli_query($db,$sql);    
     }

    print json_encode(array('message' => 'Shared', 'nbShares' => $nbShares, 'code' => 1));

    $db->close();
    exit();
?>