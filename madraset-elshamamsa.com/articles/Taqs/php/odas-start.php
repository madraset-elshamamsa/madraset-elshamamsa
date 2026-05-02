<?php
    $searchBoxInNav = 0;
    //$searchBoxText = "بتدوّر على إيه؟";

    include $_SERVER['DOCUMENT_ROOT'].'/common/common-start.php';
    
    // Read all articles data
    $sql = "SELECT * FROM TaqsArticles WHERE ToPublish = 1 AND Category = 'طقس القداس' ORDER BY categoryOrder ASC" ;
    $resultArticles = mysqli_query($db,$sql);
    
    // For async loading of images
    $comingFromTaqsLib = true;
    
    // Close connection to DB
    mysqli_close($db);
?>