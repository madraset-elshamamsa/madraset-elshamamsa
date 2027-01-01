<?php
    $searchBoxInNav = 1;
    $searchBoxText = "بتدوّر على إيه؟";

    $useMdbNew = 1;

    include $_SERVER['DOCUMENT_ROOT'].'/common/common-start.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/php/search-engine.php';
    
    // Read all articles data
    $sql = "SELECT * FROM TaqsArticles WHERE ToPublish = 1 ORDER BY Category DESC, categoryOrder ASC, PublishDate DESC" ;
    $resultArticles = mysqli_query($db,$sql);

    require_once $_SERVER['DOCUMENT_ROOT'] . '/common/unread-suggestions.php';
    $suggestions = unread_for_library($db, 'taqs');

    // Check latest articles data
    $sql = "SELECT * FROM TaqsArticles WHERE ToPublish = 1 ORDER BY PublishDate DESC" ;
    $resultArticlesRecent = mysqli_query($db,$sql);
    $rowRecentArticle = $resultArticlesRecent->fetch_assoc();
    $now = time();
    $articleDate = strtotime($rowRecentArticle["PublishDate"]);
    $datediff = ($now - $articleDate) / (60 * 60 * 24);
    if ($datediff <= 30)
        $showRecentArticle = true;
    else
        $showRecentArticle = false;
    
    // For async loading of images
    $comingFromTaqsLib = true;

    // Get query parameter (if any)
    $queryParameter = "";
    if (isset($_GET['q'])) {
        $queryParameter = $_GET['q'];
    }    
    
    // Close connection to DB
    mysqli_close($db);
?>