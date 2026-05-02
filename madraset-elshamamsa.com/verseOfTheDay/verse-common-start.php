<?php
    // Get maximum number of verses, to ensure correct navigation
    $maxNumberVerses = (int) file_get_contents("txt/MaxCurrentVerse.txt");

    // Read current verse contents from DB
    $sql = "SELECT * FROM VerseWithExplanation WHERE ID = ".$verseId ;
    $result = mysqli_query($db,$sql);

    // If reading was not successfull (i.e. no verse with this ID)
    if (mysqli_num_rows($result) == 0)
        // Go to main verses page
        echo '<script> location.replace("http://madraset-elshamamsa.com/verseOfTheDay.php"); </script>';

    // Get the current verses information
    $row = mysqli_fetch_array($result,MYSQLI_ASSOC);

    // Get current sefr
    $pieces = explode(":", $row["Shahed"]);
    $sefr = trim(preg_replace('/[0-9]+/', '', $pieces[0]));    
    
    // Search for summary:
    $sql = "SELECT * FROM BibleSummary WHERE Title LIKE '".$sefr."%' ORDER BY Title ASC";
    $resultBibleSummary = mysqli_query($db,$sql);

    // Get the social counters
    $socialObject = json_decode($row["Social"]);
    $nbLikes = $socialObject->{'nbLikes'};
    $nbWhatsapp = $socialObject->{'nbWhatsapp'};
    $nbFb = $socialObject->{'nbFb'};
    $nbTwitter = $socialObject->{'nbTwitter'};
    
    // Check if user likes this verse or not
    require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';
    $userID = SessionManager::getUserId();
    
    if(!$userID)
    {
        // If user is not logged in, he did not like previously
        $toLikeInit = 1;
    }
    else
    {
        // User logged in

        // Check if the user liked the verse before
        $sql = "SELECT * FROM LikedVerses WHERE UserID = ".$userID." AND VerseID = ".$verseId;
        $result = mysqli_query($db,$sql);
        $count = mysqli_num_rows($result);	
        if($count > 0)
        {
            // Liked it ==> next click is a dislike
            $toLikeInit = 0;
        } else {
            // Did not like it ==> next click is a like
            $toLikeInit = 1;
        }
    }
?>