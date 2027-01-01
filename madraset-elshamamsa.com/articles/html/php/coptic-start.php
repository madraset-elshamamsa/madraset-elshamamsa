<?php
    $searchBoxInNav = 1;
    $searchBoxText = "بتدوّر على إيه؟";

    $useMdbNew = 1;

    include $_SERVER['DOCUMENT_ROOT'].'/common/common-start.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/php/search-engine.php';
    
    // Read all articles data
    $sql = "SELECT * FROM CopticLessons WHERE toPublish = 1 ORDER BY DarsOrder ASC" ;
    $resultArticles = mysqli_query($db,$sql);

    $sql = "SELECT MAX(DifficultyLevel) AS MaxDiffiultyLevel FROM CopticLessons WHERE toPublish = 1";
    $result = mysqli_query($db, $sql);
    $row = $result->fetch_assoc();
    $MaxDiffiultyLevel = $row["MaxDiffiultyLevel"];

    // Doros sorted by difficulty level
    for ($i = 1; $i <= $MaxDiffiultyLevel; $i++)
    {
        $sql = 'SELECT * FROM CopticLessons WHERE DifficultyLevel = ? AND toPublish = 1 ORDER BY DarsOrder ASC';
        $sqlParams = [$i];
        ${"resultLevel" . $i} = db_query($db, $sql, $sqlParams);
    }
    $sql = "SELECT COUNT(*) as NbDoros FROM CopticLessons GROUP BY DifficultyLevel";
    $result = mysqli_query($db, $sql);
    while($row = $result->fetch_assoc())
    {
        $NbDorosLevel[] = $row["NbDoros"];
    }

    $Nb7efzLevel = [];
    $learntDorosResult = [];

    // 4) User-related data
    if($userLoggedIn == 0)
    {
        $userID = -1;
        // Without an account, the next lesson is the first one not opened on this device.
        require_once $_SERVER['DOCUMENT_ROOT'] . '/common/unread-suggestions.php';
        $suggestions = unread_next_in_series($db, 'coptic');
    }
    else
    {
        require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';
        $userID = SessionManager::getUserId();
        if (!$userID) {
            $userID = -1;
        } else {
            // a) User's al7an list
            $sql = 'SELECT DarsID FROM LearntCopticLessons WHERE UserID = ?';
            $sqlParams = [$userID];
            $result = db_query($db, $sql, $sqlParams);
            while($row7efz = $result->fetch_assoc())
            {
                $learntDorosResult[] = $row7efz["DarsID"];
            }

            // b) User's counters [Level]
            // Join LearntCopticLessons with Al7an on DarsID match and UserID = $userID
            // Then sort by level
            $sql = 'SELECT DifficultyLevel, COUNT(*) as Nb7efzDoros
            FROM LearntCopticLessons
            INNER JOIN CopticLessons ON LearntCopticLessons.DarsID = CopticLessons.DarsID
            WHERE UserID = ?
            GROUP BY DifficultyLevel';
            $sqlParams = [$userID];
            $result = db_query($db, $sql, $sqlParams);
            while($row = $result->fetch_assoc())
            {
                $Nb7efzLevel[] = $row["DifficultyLevel"];
                $Nb7efzDorosLevel[] = $row["Nb7efzDoros"];
            }
            
            /* Next lesson: lesson with least order that the user did not learn about yet */
            $sql = 'SELECT * FROM CopticLessons WHERE toPublish = 1 AND DarsID NOT IN (SELECT DarsID FROM LearntCopticLessons WHERE UserID = ?) ORDER BY DarsOrder ASC';
            $sqlParams = [$userID];
            $result = db_query($db, $sql, $sqlParams);
            $NextLesson = $result->fetch_assoc();
        }
    }

    // Check latest articles data
    $sql = "SELECT * FROM CopticLessons WHERE toPublish = 1 ORDER BY publishDate DESC" ;
    $resultArticlesRecent = mysqli_query($db,$sql);
    $rowRecentArticle = $resultArticlesRecent->fetch_assoc();
    $now = time();
    $articleDate = strtotime($rowRecentArticle["publishDate"]);
    $datediff = ($now - $articleDate) / (60 * 60 * 24);
    if ($datediff <= 30)
        $showRecentArticle = true;
    else
        $showRecentArticle = false;
    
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