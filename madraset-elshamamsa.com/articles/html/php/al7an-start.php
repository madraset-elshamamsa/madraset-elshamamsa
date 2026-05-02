<?php
    $searchBoxInNav = 1;
    $searchBoxText = "بتدوّر على إيه؟";

    /* Use new MDB package */
    /*if ($_COOKIE['UserID'] == 1) $useMdbNew = 1;
    else $useMdbNew = 0;*/
    $useMdbNew = 1;
    $skipCookie = true; // prevent server-side session checks in common-start

    include $_SERVER['DOCUMENT_ROOT'].'/common/common-start.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/php/search-engine.php';
    
    // Read all articles data
    $sql = "SELECT * FROM Ta2amolatAl7an WHERE toPublish = 1 ORDER BY publishDate DESC" ;
    $resultArticles = mysqli_query($db,$sql);

    // Read recommended articles data
    $sql = "SELECT * FROM Ta2amolatAl7an WHERE toPublish = 1 AND isRecommended > 0 ORDER BY isRecommended DESC, publishDate DESC" ;
    $resultRecommended = mysqli_query($db,$sql);
    
    // Check latest articles data
    $sql = "SELECT * FROM Ta2amolatAl7an WHERE toPublish = 1 ORDER BY publishDate DESC" ;
    $resultArticlesRecent = mysqli_query($db,$sql);
    $rowRecentArticle = $resultArticlesRecent->fetch_assoc();
    $now = time();
    $articleDate = strtotime($rowRecentArticle["publishDate"]);
    $datediff = ($now - $articleDate) / (60 * 60 * 24);
    if ($datediff <= 30)
        $showRecentArticle = true;
    else
        $showRecentArticle = false;
    
    // Read monasbat list
    $sql = "SELECT DISTINCT Category FROM Ta2amolatAl7an WHERE toPublish = 1" ;
    $resultCategory = mysqli_query($db,$sql);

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