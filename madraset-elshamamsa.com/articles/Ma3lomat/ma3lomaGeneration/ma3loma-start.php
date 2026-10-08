<?php
$skipCookie = 1;

$useMdbNew = 1;
include $_SERVER['DOCUMENT_ROOT'] . '/common/common-start.php';

// New URL-based routes remain unavailable until registration is published.
if (isset($articleCanonicalUrl)) {
    $statement = mysqli_prepare($db, 'SELECT * FROM Ma3lomat3amma WHERE URL = ? AND toPublish = 1');
    mysqli_stmt_bind_param($statement, 's', $articleCanonicalUrl);
    mysqli_stmt_execute($statement);
    $result = mysqli_stmt_get_result($statement);
    if (!$result || mysqli_num_rows($result) !== 1) {
        mysqli_stmt_close($statement);
        mysqli_close($db);
        http_response_code(404);
        echo '<p lang="ar" dir="rtl">المعلومة غير متاحة حاليًا. <a href="/articles/html/General.php">معلومات عامة</a></p>';
        exit;
    }
    $articleData = mysqli_fetch_array($result, MYSQLI_ASSOC);
    $articleId = (int) $articleData['Ma3lomaID'];
    mysqli_stmt_close($statement);
} else {
    if (!isset($articleId))
        echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/General.php"); </script>';

    // Preserve the existing ID-based wrappers.
    $sql = "SELECT * FROM Ma3lomat3amma WHERE Ma3lomaID = " . $articleId;
    $result = mysqli_query($db, $sql);
    $count = mysqli_num_rows($result);
    if ($count != 1)
        echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/General.php"); </script>';
    $articleData = mysqli_fetch_array($result, MYSQLI_ASSOC);
}

/*** Navigations suggestions ***/
$cat = $articleData['Category'];
$sql = "SELECT * FROM Ma3lomat3amma WHERE toPublish = 1 AND NOT Ma3lomaID = $articleId AND Category = '$cat' ORDER BY publishDate DESC";
$resultNavigation = mysqli_query($db, $sql);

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
        $sql = "SELECT * FROM LikedArticles WHERE UserID = " . $userID . " AND ArticleID = " . $articleData['ArticleID'];
        $result = mysqli_query($db, $sql);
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