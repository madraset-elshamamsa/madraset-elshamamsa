<?php
    // Database authentication file
    include($_SERVER['DOCUMENT_ROOT'].'/php/Config.php');
    require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';
    
    $neededDay = legacy_post_int('neededDay');
    $neededMonth = legacy_post_int('neededMonth');
    $shareType = $_POST['shareType'];

    $neededDate = date('m-d', mktime(0, 0, 0, $neededMonth, $neededDay, date("Y")));

    header('Content-Type: application/json');

    $sql = 'SELECT * FROM Seneksar WHERE DateMilady LIKE ?';
    $sqlParams = ['____-' . $neededDate];
    $result = db_query($db, $sql, $sqlParams);
    $Data = mysqli_fetch_array($result, MYSQLI_ASSOC);
    
    if (!$Data) {
        print json_encode(array('message' => 'No data found', 'code' => 0));
        exit();
    }

    $socialObject = json_decode($Data["seneksarSocial"]);
    
    // Handle null or missing socialObject
    if (!$socialObject) {
        $socialObject = new stdClass();
    }
    
    // Handle missing shareType in socialObject
    if (!isset($socialObject->{$shareType})) {
        $socialObject->{$shareType} = 0;
    }
    
    $nbShares = $socialObject->{$shareType} ?? 0;

    $alreadyLiked = false;
    $userID = SessionManager::getUserId();

    // Check if user already liked this Seneksar (in DB)
    if ($userID && $shareType == "nbLikes") {
        $sqlCheck = 'SELECT * FROM LikedSeneksar WHERE UserID = ? AND SeneksarID = ?';
        $sqlCheckParams = [$userID, $Data["ID"]];
        $resCheck = db_query($db, $sqlCheck, $sqlCheckParams);
        if ($resCheck && mysqli_num_rows($resCheck) > 0) {
            $alreadyLiked = true;
        }
    }

    // Cookie prefix
    $cookieName = 'sharedSeneksar' . $shareType . $Data["ID"];

    if(!isset($_COOKIE[$cookieName])) 
    {
        // If it's a like and already liked in DB, we don't increment the global counter again for this user sessions
        if ($shareType == "nbLikes" && $alreadyLiked) {
            // Already accounted for in DB
        } else {
            $nbShares++;

            // Avoid error of setting cookie after starting
            error_reporting(E_ERROR | E_PARSE);
            setcookie($cookieName, "1", time() + (24 * 60 * 60), '/', 'madraset-elshamamsa.com');
            
            // Update social counter
            $socialObject->{$shareType} = $nbShares;
            $sql = 'UPDATE Seneksar SET seneksarSocial = ? WHERE ID = ?';
            $sqlParams = [' ' . json_encode($socialObject) . ' ', $Data["ID"]];
            $result = db_query($db, $sql, $sqlParams);

            // Store in LikedSeneksar for My Account
            if ($userID && $shareType == "nbLikes" && !$alreadyLiked) {
                $sqlInsert = 'INSERT INTO LikedSeneksar (UserID, SeneksarID) VALUES (?, ?)';
                $sqlInsertParams = [$userID, $Data["ID"]];
                db_query($db, $sqlInsert, $sqlInsertParams);
            }
        }
    }

    print json_encode(array('message' => 'Success', 'nbShares' => $nbShares, 'code' => 1));

    $db->close();
    exit();
?>