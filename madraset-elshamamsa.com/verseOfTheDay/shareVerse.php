<?php
    // Database authentication file
    include($_SERVER['DOCUMENT_ROOT'].'/php/Config.php');
    
    $verseId = $_POST['verseId'];
    $shareType = $_POST['shareType'];

    header('Content-Type: application/json');

    $sql = "SELECT * FROM VerseWithExplanation WHERE ID=".$verseId;
    $result = mysqli_query($db,$sql);
    $Data = mysqli_fetch_array($result,MYSQLI_ASSOC);
    $socialObject = json_decode($Data["Social"]);
    $nbShares = $socialObject->{$shareType};

    if(!isset($_COOKIE['sharedVerse'.$shareType]) || is_null($_COOKIE['sharedVerse'.$shareType]) ||
     $_COOKIE['sharedVerse'.$shareType] != $Data["ID"]) 
     {
        $nbShares++;

        // Avoid error of setting cookie after starting
        error_reporting(E_ERROR | E_PARSE);
        setcookie('sharedVerse'.$shareType,$Data["ID"] , time()+(24*60*60), '/', 'madraset-elshamamsa.com');
        
        // Update social counter
        $socialObject->{$shareType} = $nbShares;
        $sql = "UPDATE VerseWithExplanation SET Social = ' ".json_encode($socialObject)." ' WHERE ID = ".$verseId;
        $result = mysqli_query($db,$sql);    
     }

    print json_encode(array('message' => 'Shared', 'nbShares' => $nbShares, 'code' => 1));

    $db->close();
    exit();
?>