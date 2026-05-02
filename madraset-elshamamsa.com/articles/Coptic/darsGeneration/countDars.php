<?php
    // Database authentication file
    include($_SERVER['DOCUMENT_ROOT'].'/php/Config.php');
    
    $darsId = $_POST['darsId'];
    $shareType = $_POST['countType'];

    header('Content-Type: application/json');

    $sql = "SELECT * FROM CopticLessons WHERE DarsID=".$darsId;
    $result = mysqli_query($db,$sql);
    $Data = mysqli_fetch_array($result,MYSQLI_ASSOC);
    $socialObject = json_decode($Data["darsCounters"]);
    $nbShares = $socialObject->{$shareType};

    if(!isset($_COOKIE['countdars'.$shareType]) || is_null($_COOKIE['countdars'.$shareType]) ||
     $_COOKIE['countdars'.$shareType] != $Data["DarsID"]) 
     {
        $nbShares++;

        // Avoid error of setting cookie after starting
        error_reporting(E_ERROR | E_PARSE);
        setcookie('countdars'.$shareType,$Data["DarsID"] , time()+(24*60*60), '/', 'madraset-elshamamsa.com');
        
        // Update social counter
        $socialObject->{$shareType} = $nbShares;
        $sql = "UPDATE CopticLessons SET darsCounters = ' ".json_encode($socialObject)." ' WHERE DarsID = ".$darsId;
        $result = mysqli_query($db,$sql);    
     }

    print json_encode(array('message' => 'Shared', 'nbShares' => $nbShares, 'code' => 1));

    $db->close();
    exit();
?>