<?php
    // Database authentication file
    include($_SERVER['DOCUMENT_ROOT'].'/php/Config.php');
    
    $quoteId = legacy_post_int('quoteId');
    $shareType = $_POST['shareType'];

    header('Content-Type: application/json');

    $sql = 'SELECT * FROM AqwalAba2 WHERE QuoteID=?';
    $sqlParams = [$quoteId];
    $result = db_query($db, $sql, $sqlParams);
    $Data = mysqli_fetch_array($result,MYSQLI_ASSOC);
    $socialObject = json_decode($Data["Social"]);
    $nbShares = $socialObject->{$shareType} ?? 0;

    if(!isset($_COOKIE['sharedQuote'.$shareType]) || is_null($_COOKIE['sharedQuote'.$shareType]) ||
     $_COOKIE['sharedQuote'.$shareType] != $Data["QuoteID"]) 
     {
        $nbShares++;

        // Avoid error of setting cookie after starting
        error_reporting(E_ERROR | E_PARSE);
        setcookie('sharedQuote'.$shareType,$Data["QuoteID"] , time()+(24*60*60), '/', 'madraset-elshamamsa.com');
        
        // Update social counter
        $socialObject->{$shareType} = $nbShares;
        $sql = 'UPDATE AqwalAba2 SET Social = ? WHERE QuoteID = ?';
        $sqlParams = [' ' . json_encode($socialObject) . ' ', $quoteId];
        $result = db_query($db, $sql, $sqlParams);    
     }

    print json_encode(array('message' => 'Shared', 'nbShares' => $nbShares, 'code' => 1));

    $db->close();
    exit();
?>