<?php
// Database authentication file
include($_SERVER['DOCUMENT_ROOT'] . '/php/Config.php');
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';

$la7nId = legacy_post_int('la7nId');
$toLike = $_POST['toLike'];

header('Content-Type: application/json');

// Get user ID from session
$userID = SessionManager::getUserId();

// User is present?
if (!$userID) {
    print json_encode(array('message' => 'اعمل Log In عشان نقدر نحتفظ لك بالألحان اللي بتحبها', 'nbLikes' => $nbLikes, 'code' => 3));
    exit();
} else {

    $sql = 'SELECT * FROM Al7an WHERE La7nID=?';
    $sqlParams = [$la7nId];
    $result = db_query($db, $sql, $sqlParams);
    $la7nData = mysqli_fetch_array($result, MYSQLI_ASSOC);
    $socialObject = json_decode($la7nData["la7nSocial"]);
    $nbLikes = $socialObject->{'nbLikes'};

    // Want to Like
    if ($toLike == 1) {
        $sql = 'SELECT * FROM LikedAl7an WHERE UserID = ? AND La7nID = ?';
        $sqlParams = [$userID, $la7nId];
        $result = db_query($db, $sql, $sqlParams);
        $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
        $count = mysqli_num_rows($result);
        if ($count == 0) // Increment only if user did not like before
        {
            $nbLikes++;

            $sql = 'INSERT INTO LikedAl7an(UserID,La7nID) Values(?,?)';
            $sqlParams = [$userID, $la7nId];
            $result = db_query($db, $sql, $sqlParams);
            $sql = 'SELECT * FROM LikedAl7an WHERE UserID = ? AND La7nID = ?';
            $sqlParams = [$userID, $la7nId];
            $result = db_query($db, $sql, $sqlParams);
            $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
            $count = mysqli_num_rows($result);
            if ($count > 0) {
                // Add user to list of likers    
                print json_encode(array('message' => 'زودنا اللحن في ال favourites', 'nbLikes' => $nbLikes, 'code' => 1));
            } else {
                print json_encode(array('message' => 'ماقدرناش نزود اللحن في ال favourites', 'nbLikes' => $nbLikes, 'code' => 0));
            }
        } else {
            print json_encode(array('message' => 'اللحن في ال favourites', 'nbLikes' => $nbLikes, 'code' => 1));
        }
    }
    // Want to dislike
    else {
        $sql = 'SELECT * FROM LikedAl7an WHERE UserID = ? AND La7nID = ?';
        $sqlParams = [$userID, $la7nId];
        $result = db_query($db, $sql, $sqlParams);
        $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
        $count = mysqli_num_rows($result);
        if ($count > 0) // Increment only if user did like before
        {
            $nbLikes--;

            $sql = 'DELETE FROM LikedAl7an WHERE UserID = ? AND La7nID = ?';
            $sqlParams = [$userID, $la7nId];
            $result = db_query($db, $sql, $sqlParams);
            $sql = 'SELECT * FROM LikedAl7an WHERE UserID = ? AND La7nID = ?';
            $sqlParams = [$userID, $la7nId];
            $result = db_query($db, $sql, $sqlParams);
            $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
            $count = mysqli_num_rows($result);
            if ($count == 0) {
                print json_encode(array('message' => 'شيلنا اللحن من ال favourites', 'nbLikes' => $nbLikes, 'code' => 2));
            } else {
                print json_encode(array('message' => 'ماقدرناش نشيل اللحن من ال favourites', 'nbLikes' => $nbLikes, 'code' => 0));
            }
        } else {
            print json_encode(array('message' => 'اللحن مش في ال favourites', 'nbLikes' => $nbLikes, 'code' => 2));
        }
    }

    // Update social counter
    $socialObject->{'nbLikes'} = $nbLikes;
    $sql = 'UPDATE Al7an SET la7nSocial = ? WHERE La7nID = ?';
    $sqlParams = [' ' . json_encode($socialObject) . ' ', $la7nId];
    $result = db_query($db, $sql, $sqlParams);
}

$db->close();
exit();
?>