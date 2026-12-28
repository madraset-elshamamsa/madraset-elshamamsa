<?php
$skipCookie = 1;

$useMdbNew = 1;
include $_SERVER['DOCUMENT_ROOT'] . '/common/common-start.php';

if (isset($ma3lomaCanonicalUrl)) {
    $statement = $db->prepare('SELECT * FROM Ma3lomat3amma WHERE URL = ? LIMIT 2');
    $statement->bind_param('s', $ma3lomaCanonicalUrl);
    $statement->execute();
    $result = $statement->get_result();
    $articleData = $result->num_rows === 1 ? $result->fetch_assoc() : null;
    $statement->close();

    if ($articleData === null) {
        mysqli_close($db);
        http_response_code(404);
        exit('<!DOCTYPE html><html lang="ar" dir="rtl"><meta charset="utf-8"><title>المقال غير متاح</title><p>المقال غير متاح حاليًا.</p><a href="/articles/html/General.php">المعلومات العامة</a></html>');
    }

    $articleId = (int) $articleData['Ma3lomaID'];
} else {
    if (!isset($articleId))
        echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/General.php"); </script>';

    $sql = 'SELECT * FROM Ma3lomat3amma WHERE Ma3lomaID = ?';
    $sqlParams = [$articleId];
    $result = db_query($db, $sql, $sqlParams);
    $count = mysqli_num_rows($result);
    if ($count != 1)
        echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/General.php"); </script>';
    $articleData = mysqli_fetch_array($result, MYSQLI_ASSOC);
}

/*** Navigations suggestions ***/
$cat = $articleData['Category'];
$sql = 'SELECT * FROM Ma3lomat3amma WHERE toPublish = 1 AND NOT Ma3lomaID = ? AND Category = ? ORDER BY publishDate DESC';
$sqlParams = [$articleId, $cat];
$resultNavigation = db_query($db, $sql, $sqlParams);

/*****************************/
// 2 - Check number of people who liked ... and did the user like it or not?
// a - Howa 3amel account?
if ($userLoggedIn == 0) {
    $userExists = 0;
    $didUserLike = 0;
    $userID = 0;
} else {
    require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';
    $userID = SessionManager::getUserId();
    if ($userID) {
        $userExists = 1;

        // b - Howa 3amel like?
        $sql = 'SELECT * FROM LikedArticles WHERE UserID = ? AND ArticleID = ?';
        $sqlParams = [$userID, $articleData['ArticleID']];
        $result = db_query($db, $sql, $sqlParams);
        $count = mysqli_num_rows($result);
        if ($count == 0)
            $didUserLike = 0;
        else
            $didUserLike = 1;
    } else {
        $userExists = 0;
        $didUserLike = 0;
        $userID = 0;
    }
}

// Close connection to DB
mysqli_close($db);
?>
