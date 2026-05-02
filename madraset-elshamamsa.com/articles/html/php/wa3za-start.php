<?php
    $searchBoxInNav = 1;
    $searchBoxText = "بتدوّر على إيه؟";

    $useMdbNew = 1;

    include $_SERVER['DOCUMENT_ROOT'].'/common/common-start.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/php/search-engine.php';
    
    // Read all articles data
    $sql = "SELECT * FROM Wa3zat WHERE toPublish = 1 ORDER BY publishDate DESC" ;
    $resultArticles = mysqli_query($db,$sql);

    // Read recommended articles data
    $sql = "SELECT * FROM Wa3zat WHERE toPublish = 1 AND isRecommended > 0 ORDER BY isRecommended DESC, publishDate DESC" ;
    $resultRecommended = mysqli_query($db,$sql);
    
    // Check latest articles data
    $sql = "SELECT * FROM Wa3zat WHERE toPublish = 1 ORDER BY publishDate DESC" ;
    $resultArticlesRecent = mysqli_query($db,$sql);
    $rowRecentArticle = $resultArticlesRecent->fetch_assoc();
    $now = time();
    $articleDate = strtotime($rowRecentArticle["publishDate"]);
    $datediff = ($now - $articleDate) / (60 * 60 * 24);
    if ($datediff <= 30)
        $showRecentArticle = true;
    else
        $showRecentArticle = false;

    // Read wa3ez list
    $sql = "SELECT DISTINCT Wa3ez FROM Wa3zat WHERE toPublish = 1" ;
    $resultWa3ez = mysqli_query($db,$sql);

    // For async loading of images
    $comingFromArticlesLib = true;

    // Get query parameter (if any)
    $queryParameter = "";
    if (isset($_GET['q'])) {
        $queryParameter = $_GET['q'];
    }
    
    // Close connection to DB
    mysqli_close($db);
?>