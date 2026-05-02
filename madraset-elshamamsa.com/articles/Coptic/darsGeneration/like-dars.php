<?php
// Database authentication file
include($_SERVER['DOCUMENT_ROOT'] . '/php/Config.php');
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';

$darsId = $_POST['darsId'];
$toLike = $_POST['toLike'];

header('Content-Type: application/json');

// Get user ID from session
$userID = SessionManager::getUserId();

// User is present?
if (!$userID) {
    print json_encode(array('message' => 'اعمل Log In عشان نقدر نحتفظ لك بالدروس اللي بتحبها', 'nbLikes' => $nbLikes, 'code' => 3));
    exit();
} else {

    $sql = "SELECT * FROM CopticLessons WHERE DarsID =" . $darsId;
    $result = mysqli_query($db, $sql);
    $darsData = mysqli_fetch_array($result, MYSQLI_ASSOC);
    $socialObject = json_decode($darsData["SocialCounters"]);
    $nbLikes = $socialObject->{'nbLikes'};

    // Want to Like
    if ($toLike == 1) {
        $sql = "SELECT * FROM LikedArticles WHERE UserID = " . $userID . " AND ArticleID = " . $darsData["ArticleID"];
        $result = mysqli_query($db, $sql);
        $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
        $count = mysqli_num_rows($result);
        if ($count == 0) // Increment only if user did not like before
        {
            $nbLikes++;

            $sql = "INSERT INTO LikedArticles(UserID,ArticleID) Values(" . $userID . "," . $darsData["ArticleID"] . ")";
            $result = mysqli_query($db, $sql);
            $sql = "SELECT * FROM LikedArticles WHERE UserID = " . $userID . " AND ArticleID = " . $darsData["ArticleID"];
            $result = mysqli_query($db, $sql);
            $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
            $count = mysqli_num_rows($result);
            if ($count > 0) {
                // Add user to list of likers
                print json_encode(array('message' => 'زودنا الدرس في ال favourites', 'nbLikes' => $nbLikes, 'code' => 1));
            } else {
                print json_encode(array('message' => 'ماقدرناش نزود الدرس في ال favourites', 'nbLikes' => $nbLikes, 'code' => 0));
            }
        } else {
            print json_encode(array('message' => 'الدرس في ال favourites', 'nbLikes' => $nbLikes, 'code' => 1));
        }
    }
    // Want to dislike
    else {
        $sql = "SELECT * FROM LikedArticles WHERE UserID = " . $userID . " AND ArticleID = " . $darsData["ArticleID"];
        $result = mysqli_query($db, $sql);
        $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
        $count = mysqli_num_rows($result);
        if ($count > 0) // Increment only if user did like before
        {
            $nbLikes--;

            $sql = "DELETE FROM LikedArticles WHERE UserID = " . $userID . " AND ArticleID = " . $darsData["ArticleID"];
            $result = mysqli_query($db, $sql);
            $sql = "SELECT * FROM LikedArticles WHERE UserID = " . $userID . " AND ArticleID = " . $darsData["ArticleID"];
            $result = mysqli_query($db, $sql);
            $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
            $count = mysqli_num_rows($result);
            if ($count == 0) {
                print json_encode(array('message' => 'شيلنا الدرس من ال favourites', 'nbLikes' => $nbLikes, 'code' => 2));
            } else {
                print json_encode(array('message' => 'ماقدرناش نشيل الدرس من ال favourites', 'nbLikes' => $nbLikes, 'code' => 0));
            }
        } else {
            print json_encode(array('message' => 'الدرس مش في ال favourites', 'nbLikes' => $nbLikes, 'code' => 2));
        }
    }

    // Update social counter
    $socialObject->{'nbLikes'} = $nbLikes;
    $sql = "UPDATE CopticLessons SET SocialCounters = ' " . json_encode($socialObject) . " ' WHERE DarsID = " . $darsId;
    $result = mysqli_query($db, $sql);
}

$db->close();
exit();
?>