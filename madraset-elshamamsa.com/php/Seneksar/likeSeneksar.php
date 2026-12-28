<?php
// Database authentication file
include($_SERVER['DOCUMENT_ROOT'] . '/php/Config.php');
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';

$seneksarId = legacy_post_int('seneksarId');
$toLike = $_POST['toLike'];

header('Content-Type: application/json');

// Get user ID from session
$userID = SessionManager::getUserId();

// User is present?
if (!$userID) {
    print json_encode(array('message' => 'اعمل Log In عشان نقدر نحتفظ لك بصفحات السنكسار اللي بتحبها', 'nbLikes' => 0, 'code' => 3));
    exit();
} else {

    $sql = 'SELECT * FROM Seneksar WHERE ID=?';
    $sqlParams = [$seneksarId];
    $result = db_query($db, $sql, $sqlParams);
    $seneksarData = mysqli_fetch_array($result, MYSQLI_ASSOC);
    
    // Initialize social object if it doesn't exist
    $socialObject = json_decode($seneksarData["seneksarSocial"]);
    if ($socialObject === null) {
        $socialObject = new stdClass();
    }
    
    // Initialize nbLikes if it doesn't exist
    if (!isset($socialObject->{'nbLikes'})) {
        $socialObject->{'nbLikes'} = 0;
    }
    $nbLikes = $socialObject->{'nbLikes'};

    // Want to Like
    if ($toLike == 1) {
        $sql = 'SELECT * FROM LikedSeneksar WHERE UserID = ? AND SeneksarID = ?';
        $sqlParams = [$userID, $seneksarId];
        $result = db_query($db, $sql, $sqlParams);
        $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
        $count = mysqli_num_rows($result);
        if ($count == 0) // Increment only if user did not like before
        {
            $nbLikes++;

            $sql = 'INSERT INTO LikedSeneksar(UserID,SeneksarID) Values(?,?)';
            $sqlParams = [$userID, $seneksarId];
            $result = db_query($db, $sql, $sqlParams);
            $sql = 'SELECT * FROM LikedSeneksar WHERE UserID = ? AND SeneksarID = ?';
            $sqlParams = [$userID, $seneksarId];
            $result = db_query($db, $sql, $sqlParams);
            $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
            $count = mysqli_num_rows($result);
            if ($count > 0) {
                // Check for trophy
                $trophyResult = checkNewTrophy($db);
                if ($trophyResult[0] == 1) {
                    print json_encode(array('message' => 'زودنا صفحة السنكسار في ال favourites', 'nbLikes' => $nbLikes, 'code' => 4, 'responseTrophy' => $trophyResult[1]));
                } else {
                    print json_encode(array('message' => 'زودنا صفحة السنكسار في ال favourites', 'nbLikes' => $nbLikes, 'code' => 1));
                }
            } else {
                print json_encode(array('message' => 'ماقدرناش نزود صفحة السنكسار في ال favourites', 'nbLikes' => $nbLikes, 'code' => 0));
            }
        } else {
            print json_encode(array('message' => 'صفحة السنكسار في ال favourites', 'nbLikes' => $nbLikes, 'code' => 1));
        }
    }
    // Want to dislike
    else {
        $sql = 'SELECT * FROM LikedSeneksar WHERE UserID = ? AND SeneksarID = ?';
        $sqlParams = [$userID, $seneksarId];
        $result = db_query($db, $sql, $sqlParams);
        $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
        $count = mysqli_num_rows($result);
        if ($count > 0) // Increment only if user did like before
        {
            $nbLikes--;

            $sql = 'DELETE FROM LikedSeneksar WHERE UserID = ? AND SeneksarID = ?';
            $sqlParams = [$userID, $seneksarId];
            $result = db_query($db, $sql, $sqlParams);
            $sql = 'SELECT * FROM LikedSeneksar WHERE UserID = ? AND SeneksarID = ?';
            $sqlParams = [$userID, $seneksarId];
            $result = db_query($db, $sql, $sqlParams);
            $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
            $count = mysqli_num_rows($result);
            if ($count == 0) {
                print json_encode(array('message' => 'شيلنا صفحة السنكسار من ال favourites', 'nbLikes' => $nbLikes, 'code' => 2));
            } else {
                print json_encode(array('message' => 'ماقدرناش نشيل صفحة السنكسار من ال favourites', 'nbLikes' => $nbLikes, 'code' => 0));
            }
        } else {
            print json_encode(array('message' => 'صفحة السنكسار مش في ال favourites', 'nbLikes' => $nbLikes, 'code' => 2));
        }
    }

    // Update social counter
    $socialObject->{'nbLikes'} = $nbLikes;
    $sql = 'UPDATE Seneksar SET seneksarSocial = ? WHERE ID = ?';
    $sqlParams = [' ' . json_encode($socialObject) . ' ', $seneksarId];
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
    $sql = 'SELECT Seneksar.DateMilady, Seneksar.DateEbty, Seneksar.Qedisin
        FROM Seneksar
        INNER JOIN LikedSeneksar ON LikedSeneksar.UserID=? AND Seneksar.ID = LikedSeneksar.SeneksarID';
    $sqlParams = [$userID];
    $result = db_query($db, $sql, $sqlParams);
    $count = mysqli_num_rows($result);

    if ($count == 1)
        return array(1, 'seneksar1');
    else if ($count == 10)
        return array(1, 'seneksar2');
    else if ($count == 25)
        return array(1, 'seneksar3');
    else if ($count == 50)
        return array(1, 'seneksar4');
    else if ($count == 100)
        return array(1, 'seneksar5');
    else
        return array(0, 0);
}
?>
