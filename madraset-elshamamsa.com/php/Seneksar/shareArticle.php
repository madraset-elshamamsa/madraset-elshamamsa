<?php
    // Database authentication file
    include($_SERVER['DOCUMENT_ROOT'].'/php/Config.php');
    require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';
    
    $neededDay = $_POST['neededDay'];
    $neededMonth = $_POST['neededMonth'];
    $shareType = $_POST['shareType'];

    $neededDate = date('m-d', mktime(0, 0, 0, $neededMonth, $neededDay, date("Y")));

    header('Content-Type: application/json');

    $sql = "SELECT * FROM Seneksar WHERE DateMilady LIKE '____-" . $neededDate . "'";
    $result = mysqli_query($db, $sql);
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
    
    $nbShares = $socialObject->{$shareType};

    $alreadyLiked = false;
    $userID = SessionManager::getUserId();

    // Check if user already liked this Seneksar (in DB)
    if ($userID && $shareType == "nbLikes") {
        $sqlCheck = "SELECT * FROM LikedSeneksar WHERE UserID = $userID AND SeneksarID = " . $Data["ID"];
        $resCheck = mysqli_query($db, $sqlCheck);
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
            $sql = "UPDATE Seneksar SET seneksarSocial = ' ".json_encode($socialObject)." ' WHERE ID = " . $Data["ID"];
            $result = mysqli_query($db, $sql);

            // Store in LikedSeneksar for My Account
            if ($userID && $shareType == "nbLikes" && !$alreadyLiked) {
                $sqlInsert = "INSERT INTO LikedSeneksar (UserID, SeneksarID) VALUES ($userID, " . $Data["ID"] . ")";
                mysqli_query($db, $sqlInsert);
            }
        }
    }

    print json_encode(array('message' => 'Success', 'nbShares' => $nbShares, 'code' => 1));

    $db->close();
    exit();
?>