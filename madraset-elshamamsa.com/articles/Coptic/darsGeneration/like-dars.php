<?php
// Database authentication file
include($_SERVER['DOCUMENT_ROOT'] . '/php/Config.php');
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';

$darsId = legacy_post_int('darsId');
$toLike = $_POST['toLike'];

header('Content-Type: application/json');

// Get user ID from session
$userID = SessionManager::getUserId();

// User is present?
if (!$userID) {
    print json_encode(array('message' => 'اعمل Log In عشان نقدر نحتفظ لك بالدروس اللي بتحبها', 'nbLikes' => $nbLikes, 'code' => 3));
    exit();
} else {

    $sql = 'SELECT * FROM CopticLessons WHERE DarsID =?';
    $sqlParams = [$darsId];
    $result = db_query($db, $sql, $sqlParams);
    $darsData = mysqli_fetch_array($result, MYSQLI_ASSOC);
    $socialObject = json_decode($darsData["SocialCounters"]);
    $nbLikes = $socialObject->{'nbLikes'};

    // Want to Like
    if ($toLike == 1) {
        $sql = 'SELECT * FROM LikedArticles WHERE UserID = ? AND ArticleID = ?';
        $sqlParams = [$userID, $darsData["ArticleID"]];
        $result = db_query($db, $sql, $sqlParams);
        $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
        $count = mysqli_num_rows($result);
        if ($count == 0) // Increment only if user did not like before
        {
            $nbLikes++;

            $sql = 'INSERT INTO LikedArticles(UserID,ArticleID) Values(?,?)';
            $sqlParams = [$userID, $darsData["ArticleID"]];
            $result = db_query($db, $sql, $sqlParams);
            $sql = 'SELECT * FROM LikedArticles WHERE UserID = ? AND ArticleID = ?';
            $sqlParams = [$userID, $darsData["ArticleID"]];
            $result = db_query($db, $sql, $sqlParams);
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
        $sql = 'SELECT * FROM LikedArticles WHERE UserID = ? AND ArticleID = ?';
        $sqlParams = [$userID, $darsData["ArticleID"]];
        $result = db_query($db, $sql, $sqlParams);
        $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
        $count = mysqli_num_rows($result);
        if ($count > 0) // Increment only if user did like before
        {
            $nbLikes--;

            $sql = 'DELETE FROM LikedArticles WHERE UserID = ? AND ArticleID = ?';
            $sqlParams = [$userID, $darsData["ArticleID"]];
            $result = db_query($db, $sql, $sqlParams);
            $sql = 'SELECT * FROM LikedArticles WHERE UserID = ? AND ArticleID = ?';
            $sqlParams = [$userID, $darsData["ArticleID"]];
            $result = db_query($db, $sql, $sqlParams);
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
    $sql = 'UPDATE CopticLessons SET SocialCounters = ? WHERE DarsID = ?';
    $sqlParams = [' ' . json_encode($socialObject) . ' ', $darsId];
    $result = db_query($db, $sql, $sqlParams);
}

$db->close();
exit();
?>