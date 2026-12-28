<?php
// Database authentication file
include($_SERVER['DOCUMENT_ROOT'] . '/php/Config.php');
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';

$la7nId = legacy_post_int('la7nId');
$is7afez = $_POST['is7afez'];

header('Content-Type: application/json');

// Get user ID from session
$userID = SessionManager::getUserId();

// User is present?
if (!$userID) {
    print json_encode(array('message' => 'اعمل Log In عشان نقدر نحتفظ لك بالألحان اللي حفظتها', 'code' => 3));
    exit();
} else {

    // Want to Like
    if ($is7afez == 1) {
        $sql = 'SELECT * FROM LearntAl7an WHERE UserID = ? AND La7nID = ?';
        $sqlParams = [$userID, $la7nId];
        $result = db_query($db, $sql, $sqlParams);
        $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
        $count = mysqli_num_rows($result);

        if ($count == 0) // Increment only if user did not like before
        {
            $sql = 'INSERT INTO LearntAl7an(UserID,La7nID) Values(?,?)';
            $sqlParams = [$userID, $la7nId];
            $result = db_query($db, $sql, $sqlParams);
            $sql = 'SELECT * FROM LearntAl7an WHERE UserID = ? AND La7nID = ?';
            $sqlParams = [$userID, $la7nId];
            $result = db_query($db, $sql, $sqlParams);
            $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
            $count = mysqli_num_rows($result);

            if ($count > 0) {
                // Check if he won a new trophy
                $responseTrophy = checkNewTrophy($db);
                // If he won a trophy
                if ($responseTrophy[0] == 1)
                    // Send normal response + trophy status
                    print json_encode(array('message' => 'برافو إنك حفظت اللحن 👏', 'responseTrophy' => $responseTrophy[1], 'code' => 4));
                else

                    print json_encode(array('message' => 'برافو إنك حفظت اللحن 👏', 'code' => 1));
            } else {
                print json_encode(array('message' => 'ماقدرناش نزود اللحن، حاول في وقت تاني 😔', 'code' => 0));
            }
        } else {
            print json_encode(array('message' => 'برافو إنك حفظت اللحن 👏', 'code' => 1));
        }
    }
    // Want to dislike
    else {
        $sql = 'SELECT * FROM LearntAl7an WHERE UserID = ? AND La7nID = ?';
        $sqlParams = [$userID, $la7nId];
        $result = db_query($db, $sql, $sqlParams);
        $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
        $count = mysqli_num_rows($result);
        if ($count > 0) // Increment only if user did like before
        {
            $sql = 'DELETE FROM LearntAl7an WHERE UserID = ? AND La7nID = ?';
            $sqlParams = [$userID, $la7nId];
            $result = db_query($db, $sql, $sqlParams);
            $sql = 'SELECT * FROM LearntAl7an WHERE UserID = ? AND La7nID = ?';
            $sqlParams = [$userID, $la7nId];
            $result = db_query($db, $sql, $sqlParams);
            $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
            $count = mysqli_num_rows($result);
            if ($count == 0) {
                print json_encode(array('message' => 'حاول تحفظ اللحن 🙏🏻', 'code' => 2));
            } else {
                print json_encode(array('message' => 'ماقدرناش نزود اللحن، حاول في وقت تاني 😔', 'code' => 0));
            }
        } else {
            print json_encode(array('message' => 'حاول تحفظ اللحن 🙏🏻', 'code' => 2));
        }
    }
}

$db->close();
exit();
?>


<?php
function checkNewTrophy($db)
{
    require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';
    $userID = SessionManager::getUserId();
    $sql = 'SELECT * FROM LearntAl7an WHERE UserID = ?';
    $sqlParams = [$userID];
    $result = db_query($db, $sql, $sqlParams);
    $count = mysqli_num_rows($result);

    if ($count == 1)
        return array(1, 'al7an1');
    else if ($count == 10)
        return array(1, 'al7an2');
    else if ($count == 50)
        return array(1, 'al7an3');
    else if ($count == 100)
        return array(1, 'al7an4');
    else if ($count == 500)
        return array(1, 'al7an5');
    else
        return array(0, 0);
}
?>