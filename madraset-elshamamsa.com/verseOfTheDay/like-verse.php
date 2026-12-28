<?php
    // Database authentication file
    include($_SERVER['DOCUMENT_ROOT'].'/php/Config.php');
    require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';

    $toLike = $_POST['toLike'];
    $ID = legacy_post_int('verseId');

    header('Content-Type: application/json');

    // Get user ID from session
    $userID = SessionManager::getUserId();

    // User is present?
    if(!$userID)
    {
        print json_encode(array('message' => 'اعمل Log In عشان نقدر نحتفظ لك بالتأملات اللي بتحبها', 'code' => 3));
        exit();
    }
    else
    {

        $sql = 'SELECT * FROM VerseWithExplanation WHERE ID=?';
        $sqlParams = [$ID];
        $result = db_query($db, $sql, $sqlParams);
        $Data = mysqli_fetch_array($result,MYSQLI_ASSOC);
        $socialObject = json_decode($Data["Social"]);
        $nbLikes = $socialObject->{'nbLikes'};
        
        // Want to Like
        if($toLike == 1)
        {
            $sql = 'SELECT * FROM LikedVerses WHERE UserID = ? AND VerseID = ?';
            $sqlParams = [$userID, $ID];
            $result = db_query($db, $sql, $sqlParams);
            $row = mysqli_fetch_array($result,MYSQLI_ASSOC);
            $count = mysqli_num_rows($result);		
            if($count == 0) // Increment only if user did not like before
            {
                $nbLikes++;

                $sql = 'INSERT INTO LikedVerses(UserID,VerseID) Values(?,?)';
                $sqlParams = [$userID, $ID];
                $result = db_query($db, $sql, $sqlParams);
                $sql = 'SELECT * FROM LikedVerses WHERE UserID = ? AND VerseID = ?';
                $sqlParams = [$userID, $ID];
                $result = db_query($db, $sql, $sqlParams);
                $row = mysqli_fetch_array($result,MYSQLI_ASSOC);
                $count = mysqli_num_rows($result);	

                if($count > 0)
                {
                    // Check if he won a new trophy
                    $responseTrophy = checkNewTrophy($db);
                    // If he won a trophy
                    if ($responseTrophy[0] == 1)
                        // Send normal response + trophy status
                        print json_encode(array('message' => 'زودنا التأمل في ال favourites', 'responseTrophy' => $responseTrophy[1], 'nbLikes' => $nbLikes, 'code' => 4));
                    // Otherwise
                    else
                        // Send normal response
                        print json_encode(array('message' => 'زودنا التأمل في ال favourites', 'nbLikes' => $nbLikes, 'code' => 1));
                } else {
                    print json_encode(array('message' => 'ماقدرناش نزود التأمل في ال favourites', 'nbLikes' => $nbLikes, 'code' => 0));
                }
            }
            else
            {
               print json_encode(array('message' => 'التأمل في ال favourites', 'nbLikes' => $nbLikes, 'code' => 1));
            }
        }
        // Want to dislike
        else
        {
            $sql = 'SELECT * FROM LikedVerses WHERE UserID = ? AND VerseID = ?';
            $sqlParams = [$userID, $ID];
            $result = db_query($db, $sql, $sqlParams);
            $row = mysqli_fetch_array($result,MYSQLI_ASSOC);
            $count = mysqli_num_rows($result);		
            if($count > 0) // Increment only if user did like before
            {
                $nbLikes--;

                $sql = 'DELETE FROM LikedVerses WHERE UserID = ? AND VerseID = ?';
                $sqlParams = [$userID, $ID];
                $result = db_query($db, $sql, $sqlParams);
                $sql = 'SELECT * FROM LikedVerses WHERE UserID = ? AND VerseID = ?';
                $sqlParams = [$userID, $ID];
                $result = db_query($db, $sql, $sqlParams);
                $row = mysqli_fetch_array($result,MYSQLI_ASSOC);
                $count = mysqli_num_rows($result);		
                if($count == 0)
                {
                    print json_encode(array('message' => 'شيلنا التأمل من ال favourites', 'nbLikes' => $nbLikes, 'code' => 2));
                } else {
                    print json_encode(array('message' => 'ماقدرناش نشيل التأمل من ال favourites', 'nbLikes' => $nbLikes, 'code' => 0));
                }     
            }
            else
            {
               print json_encode(array('message' => 'التأمل مش في ال favourites', 'nbLikes' => $nbLikes, 'code' => 2));
            }           
        }
        // Update social counter
        $socialObject->{'nbLikes'} = $nbLikes;
        $sql = 'UPDATE VerseWithExplanation SET Social = ? WHERE ID = ?';
        $sqlParams = [' ' . json_encode($socialObject) . ' ', $ID];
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
        $sql = 'SELECT * FROM LikedVerses WHERE UserID = ?';
        $sqlParams = [$userID];
        $result = db_query($db, $sql, $sqlParams);
        $count = mysqli_num_rows($result);		

        if ($count == 1)
            return array(1, 'verses1');
        else if ($count == 10)
            return array(1, 'verses2');
        else if ($count == 25)
            return array(1, 'verses3');
        else if ($count == 50)
            return array(1, 'verses4');
        else if ($count == 100)
            return array(1, 'verses5');
        else
            return array(0,0);
    }
?>