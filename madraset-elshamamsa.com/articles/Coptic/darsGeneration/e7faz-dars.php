<?php
// Database authentication file
include($_SERVER['DOCUMENT_ROOT'] . '/php/Config.php');
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';

$darsId = legacy_post_int('darsId');
$is7afez = $_POST['is7afez'];

header('Content-Type: application/json');

// Get user ID from session
$userID = SessionManager::getUserId();

// User is present?
if (!$userID) {
    print json_encode(array('message' => 'اعمل Log In عشان نقدر نحتفظ لك بالدروس اللي حفظتها', 'code' => 3));
    exit();
} else {

    // Want to Like
    if ($is7afez == 1) {
        $sql = 'SELECT * FROM LearntCopticLessons WHERE UserID = ? AND DarsID = ?';
        $sqlParams = [$userID, $darsId];
        $result = db_query($db, $sql, $sqlParams);
        $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
        $count = mysqli_num_rows($result);

        if ($count == 0) // Increment only if user did not like before
        {
            $sql = 'INSERT INTO LearntCopticLessons(UserID,DarsID) Values(?,?)';
            $sqlParams = [$userID, $darsId];
            $result = db_query($db, $sql, $sqlParams);
            $sql = 'SELECT * FROM LearntCopticLessons WHERE UserID = ? AND DarsID = ?';
            $sqlParams = [$userID, $darsId];
            $result = db_query($db, $sql, $sqlParams);
            $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
            $count = mysqli_num_rows($result);

            if ($count > 0) {
                // Check if he won a new trophy
                $responseTrophy = checkNewTrophy($db);
                // If he won a trophy
                if ($responseTrophy[0] == 1)
                    // Send normal response + trophy status
                    print json_encode(array('message' => 'برافو إنك حفظت الدرس 👏', 'responseTrophy' => $responseTrophy[1], 'nbLikes' => $nbLikes, 'code' => 4));
                else

                    print json_encode(array('message' => 'برافو إنك حفظت الدرس 👏', 'code' => 1));
            } else {
                print json_encode(array('message' => 'ماقدرناش نزود الدرس، حاول في وقت تاني 😔', 'code' => 0));
            }
        } else {
            print json_encode(array('message' => 'برافو إنك حفظت الدرس 👏', 'code' => 1));
        }
    }
    // Want to dislike
    else {
        $sql = 'SELECT * FROM LearntCopticLessons WHERE UserID = ? AND DarsID = ?';
        $sqlParams = [$userID, $darsId];
        $result = db_query($db, $sql, $sqlParams);
        $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
        $count = mysqli_num_rows($result);
        if ($count > 0) // Increment only if user did like before
        {
            $sql = 'DELETE FROM LearntCopticLessons WHERE UserID = ? AND DarsID = ?';
            $sqlParams = [$userID, $darsId];
            $result = db_query($db, $sql, $sqlParams);
            $sql = 'SELECT * FROM LearntCopticLessons WHERE UserID = ? AND DarsID = ?';
            $sqlParams = [$userID, $darsId];
            $result = db_query($db, $sql, $sqlParams);
            $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
            $count = mysqli_num_rows($result);
            if ($count == 0) {
                print json_encode(array('message' => 'حاول تحفظ الدرس 🙏🏻', 'code' => 2));
            } else {
                print json_encode(array('message' => 'ماقدرناش نزود الدرس، حاول في وقت تاني 😔', 'code' => 0));
            }
        } else {
            print json_encode(array('message' => 'حاول تحفظ الدرس 🙏🏻', 'code' => 2));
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
    $sql = 'SELECT * FROM LearntCopticLessons WHERE UserID=?';
    $sqlParams = [$userID];
    $result = db_query($db, $sql, $sqlParams);
    $count = mysqli_num_rows($result);

    if ($count == 1)
        return array(1, 'coptic1');
    else if ($count == 10)
        return array(1, 'coptic2');
    else if ($count == 25)
        return array(1, 'coptic3');
    else if ($count == 50)
        return array(1, 'coptic4');
    else if ($count == 100)
        return array(1, 'coptic5');
    else
        return array(0, 0);
}
?>