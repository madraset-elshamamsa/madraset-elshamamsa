<?php
// Database authentication file
include($_SERVER['DOCUMENT_ROOT'] . '/php/Config.php');
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';

$ta2amolId = legacy_post_int('ta2amolId');
$toLike = $_POST['toLike'];

header('Content-Type: application/json');

// Get user ID from session
$userID = SessionManager::getUserId();

// User is present?
if (!$userID) {
    print json_encode(array('message' => 'اعمل Log In عشان نقدر نحتفظ لك بالتأملات اللي بتحبها', 'nbLikes' => $nbLikes, 'code' => 3));
    exit();
} else {

    $sql = 'SELECT * FROM Ta2amolatAl7an WHERE Ta2amolID =?';
    $sqlParams = [$ta2amolId];
    $result = db_query($db, $sql, $sqlParams);
    $ta2amolData = mysqli_fetch_array($result, MYSQLI_ASSOC);
    $socialObject = json_decode($ta2amolData["ta2amolSocial"]);
    $nbLikes = $socialObject->{'nbLikes'};

    // Want to Like
    if ($toLike == 1) {
        $sql = 'SELECT * FROM LikedArticles WHERE UserID = ? AND ArticleID = ?';
        $sqlParams = [$userID, $ta2amolData["ArticleID"]];
        $result = db_query($db, $sql, $sqlParams);
        $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
        $count = mysqli_num_rows($result);
        if ($count == 0) // Increment only if user did not like before
        {
            $nbLikes++;

            $sql = 'INSERT INTO LikedArticles(UserID,ArticleID) Values(?,?)';
            $sqlParams = [$userID, $ta2amolData["ArticleID"]];
            $result = db_query($db, $sql, $sqlParams);
            $sql = 'SELECT * FROM LikedArticles WHERE UserID = ? AND ArticleID = ?';
            $sqlParams = [$userID, $ta2amolData["ArticleID"]];
            $result = db_query($db, $sql, $sqlParams);
            $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
            $count = mysqli_num_rows($result);
            if ($count > 0) {
                // Add user to list of likers

                // Check if he won a new trophy
                $responseTrophy = checkNewTrophy($db);
                // If he won a trophy
                if ($responseTrophy[0] == 1)
                    // Send normal response + trophy status
                    print json_encode(array('message' => 'زودنا التأمل في ال favourites', 'responseTrophy' => $responseTrophy[1], 'nbLikes' => $nbLikes, 'code' => 4));
                else
                    print json_encode(array('message' => 'زودنا التأمل في ال favourites', 'nbLikes' => $nbLikes, 'code' => 1));
            } else {
                print json_encode(array('message' => 'ماقدرناش نزود التأمل في ال favourites', 'nbLikes' => $nbLikes, 'code' => 0));
            }
        } else {
            print json_encode(array('message' => 'التأمل في ال favourites', 'nbLikes' => $nbLikes, 'code' => 1));
        }
    }
    // Want to dislike
    else {
        $sql = 'SELECT * FROM LikedArticles WHERE UserID = ? AND ArticleID = ?';
        $sqlParams = [$userID, $ta2amolData["ArticleID"]];
        $result = db_query($db, $sql, $sqlParams);
        $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
        $count = mysqli_num_rows($result);
        if ($count > 0) // Increment only if user did like before
        {
            $nbLikes--;

            $sql = 'DELETE FROM LikedArticles WHERE UserID = ? AND ArticleID = ?';
            $sqlParams = [$userID, $ta2amolData["ArticleID"]];
            $result = db_query($db, $sql, $sqlParams);
            $sql = 'SELECT * FROM LikedArticles WHERE UserID = ? AND ArticleID = ?';
            $sqlParams = [$userID, $ta2amolData["ArticleID"]];
            $result = db_query($db, $sql, $sqlParams);
            $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
            $count = mysqli_num_rows($result);
            if ($count == 0) {
                print json_encode(array('message' => 'شيلنا التأمل من ال favourites', 'nbLikes' => $nbLikes, 'code' => 2));
            } else {
                print json_encode(array('message' => 'ماقدرناش نشيل التأمل من ال favourites', 'nbLikes' => $nbLikes, 'code' => 0));
            }
        } else {
            print json_encode(array('message' => 'التأمل مش في ال favourites', 'nbLikes' => $nbLikes, 'code' => 2));
        }
    }

    // Update social counter
    $socialObject->{'nbLikes'} = $nbLikes;
    $sql = 'UPDATE Ta2amolatAl7an SET ta2amolSocial = ? WHERE Ta2amolID = ?';
    $sqlParams = [' ' . json_encode($socialObject) . ' ', $ta2amolId];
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
    $sql = 'SELECT Ta2amolatAl7an.Ta2amolTitle, Ta2amolatAl7an.Category, Ta2amolatAl7an.URL
        FROM Ta2amolatAl7an
        INNER JOIN LikedArticles ON LikedArticles.UserID=? AND Ta2amolatAl7an.ArticleID = LikedArticles.ArticleID';
    $sqlParams = [$userID];
    $result = db_query($db, $sql, $sqlParams);
    $count = mysqli_num_rows($result);

    if ($count == 1)
        return array(1, 'ta2amolat1');
    else if ($count == 10)
        return array(1, 'ta2amolat2');
    else if ($count == 25)
        return array(1, 'ta2amolat3');
    else if ($count == 50)
        return array(1, 'ta2amolat4');
    else if ($count == 100)
        return array(1, 'ta2amolat5');
    else
        return array(0, 0);
}
?>