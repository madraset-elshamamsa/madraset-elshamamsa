<?php
    // Database authentication file
    include($_SERVER['DOCUMENT_ROOT'].'/php/Config.php');
    require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';
    
    $cartoonId = legacy_post_int('cartoonId');
    $toLike = $_POST['toLike'];

    header('Content-Type: application/json');

    // Get user ID from session
    $userID = SessionManager::getUserId();

    // User is present?
    if(!$userID)
    {
        print json_encode(array('message' => 'اعمل Log In عشان نقدر نحتفظ لك بالكارتون اللي بتحبها', 'nbLikes' => $nbLikes, 'code' => 3));
        exit();
    }
    else
    {

        $sql = 'SELECT * FROM BibleCartoon WHERE CartoonID=?';
        $sqlParams = [$cartoonId];
        $result = db_query($db, $sql, $sqlParams);
        $cartoonData = mysqli_fetch_array($result,MYSQLI_ASSOC);
        $socialObject = json_decode($cartoonData["SocialCounters"]);
        $nbLikes = $socialObject->{'nbLikes'};

        // Want to Like
        if($toLike == 1)
        {
            $sql = 'SELECT * FROM LikedCartoon WHERE UserID = ? AND CartoonID = ?';
            $sqlParams = [$userID, $cartoonId];
            $result = db_query($db, $sql, $sqlParams);
            $row = mysqli_fetch_array($result,MYSQLI_ASSOC);
            $count = mysqli_num_rows($result);	
            if($count == 0) // Increment only if user did not like before
            {
                $nbLikes++;
    
                $sql = 'INSERT INTO LikedCartoon(UserID,CartoonID) Values(?,?)';
                $sqlParams = [$userID, $cartoonId];
                $result = db_query($db, $sql, $sqlParams);
                $sql = 'SELECT * FROM LikedCartoon WHERE UserID = ? AND CartoonID = ?';
                $sqlParams = [$userID, $cartoonId];
                $result = db_query($db, $sql, $sqlParams);
                $row = mysqli_fetch_array($result,MYSQLI_ASSOC);
                $count = mysqli_num_rows($result);	
                if($count > 0)
                {
                    // Add user to list of likers
    
                    // Check if he won a new trophy
                    $responseTrophy = checkNewTrophy($db);
                    // If he won a trophy
                    if ($responseTrophy[0] == 1)
                        // Send normal response + trophy status
                        print json_encode(array('message' => 'زودنا الكارتون في ال favourites', 'responseTrophy' => $responseTrophy[1], 'nbLikes' => $nbLikes, 'code' => 4));
                    else
                        print json_encode(array('message' => 'زودنا الكارتون في ال favourites', 'nbLikes' => $nbLikes, 'code' => 1));
                } else {
                    print json_encode(array('message' => 'ماقدرناش نزود الكارتون في ال favourites', 'nbLikes' => $nbLikes, 'code' => 0));
                }
             }
             else
             {
                print json_encode(array('message' => 'الكارتون في ال favourites', 'nbLikes' => $nbLikes, 'code' => 1));
             }	
        }
        // Want to dislike
        else
        {
            $sql = 'SELECT * FROM LikedCartoon WHERE UserID = ? AND CartoonID = ?';
            $sqlParams = [$userID, $cartoonId];
            $result = db_query($db, $sql, $sqlParams);
            $row = mysqli_fetch_array($result,MYSQLI_ASSOC);
            $count = mysqli_num_rows($result);	
            if($count > 0) // Increment only if user did like before
            {
                $nbLikes--;

                $sql = 'DELETE FROM LikedCartoon WHERE UserID = ? AND CartoonID = ?';
                $sqlParams = [$userID, $cartoonId];
                $result = db_query($db, $sql, $sqlParams);
                $sql = 'SELECT * FROM LikedCartoon WHERE UserID = ? AND CartoonID = ?';
                $sqlParams = [$userID, $cartoonId];
                $result = db_query($db, $sql, $sqlParams);
                $row = mysqli_fetch_array($result,MYSQLI_ASSOC);
                $count = mysqli_num_rows($result);		
                if($count == 0)
                {
                    print json_encode(array('message' => 'شيلنا الكارتون من ال favourites', 'nbLikes' => $nbLikes, 'code' => 2));
                } else {
                    print json_encode(array('message' => 'ماقدرناش نشيل الكارتون من ال favourites', 'nbLikes' => $nbLikes, 'code' => 0));
                }
            }
            else
            {
               print json_encode(array('message' => 'الكارتون مش في ال favourites', 'nbLikes' => $nbLikes, 'code' => 2));
            }	
        }

        // Update social counter
        $socialObject->{'nbLikes'} = $nbLikes;
        $sql = 'UPDATE BibleCartoon SET SocialCounters = ? WHERE CartoonID = ?';
        $sqlParams = [' ' . json_encode($socialObject) . ' ', $cartoonId];
        $result = db_query($db, $sql, $sqlParams);
    }

    $db->close();
    exit();
?>

<?php
    function checkNewTrophy($db)
    {
        require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';
        $userID = SessionManager::getUserId();
        $sql = 'SELECT * FROM LikedCartoon WHERE UserID = ?';
        $sqlParams = [$userID];
        $result = db_query($db, $sql, $sqlParams);
        $row = mysqli_fetch_array($result,MYSQLI_ASSOC);
        $count = mysqli_num_rows($result);		

        if ($count == 1)
            return array(1, 'cartoon1');
        else if ($count == 10)
            return array(1, 'cartoon2');
        else if ($count == 25)
            return array(1, 'cartoon3');
        else if ($count == 50)
            return array(1, 'cartoon4');
        else if ($count == 100)
            return array(1, 'cartoon5');
        else
            return array(0,0);
    }
?>