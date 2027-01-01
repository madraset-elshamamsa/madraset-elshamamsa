<?php
    $searchBoxInNav = 1;
    $searchBoxText = "بتدوّر على إيه؟";

    include $_SERVER['DOCUMENT_ROOT'].'/common/common-start.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/php/search-engine.php';

    /* Use new MDB package */
    /*if ($_COOKIE['UserID'] == 1) $useMdbNew = 1;
    else $useMdbNew = 0;*/
    $useMdbNew = 1;
    
    // Read all articles data
    $sql = "SELECT * FROM VerseWithExplanation ORDER BY ID DESC" ;
    $resultArticles = mysqli_query($db,$sql);
    
    // Check verse of the day
    $neededDate = date('m-d');
    $pieces = explode("-", $neededDate);
    $neededDay = $pieces[1];
    $neededMonth = $pieces[0];
    
    // #2: If sana kabisa: get DB readings from previous day
    if (fmod(date("Y") + 1 , 4) == 0 && $neededMonth >= 9) {
        if ($neededMonth > 9
        || ($neededMonth == 9 && $neededDay > 11))
        {
            $date = date_create(date("Y") . '-' . $neededMonth . '-' . $neededDay);
            date_add($date, date_interval_create_from_date_string("-1 day"));
            $neededDate = date_format($date, "m-d");    
        }
        else if ($neededMonth == 9 && $neededDay == 11)
        {
            $neededDate = date('m-d', mktime(0, 0, 0, 2, 29, date("Y")+1));
        }
    }
    else if (fmod(date("Y"), 4) == 0 && $neededMonth < 3)
    {
        $date = date_create(date("Y") . '-' . $neededMonth . '-' . $neededDay);
        date_add($date, date_interval_create_from_date_string("-1 day"));
        $neededDate = date_format($date, "m-d");    
    }

    $sql = 'SELECT VerseID FROM PostOfTheDay WHERE DateMilady LIKE ?';
    $sqlParams = ['____-' . $neededDate];
    $resultVerseId = db_query($db, $sql, $sqlParams);
    $rowVerseId = mysqli_fetch_array($resultVerseId, MYSQLI_ASSOC);
    $verseId = $rowVerseId['VerseID'];
    // Read current verse contents from DB
    $sql = 'SELECT * FROM VerseWithExplanation WHERE ID = ?';
    $sqlParams = [$verseId];
    $result = db_query($db, $sql, $sqlParams);
    $rowVerse = mysqli_fetch_array($result,MYSQLI_ASSOC);    
    
    require_once $_SERVER['DOCUMENT_ROOT'] . '/common/unread-suggestions.php';
    $suggestions = unread_for_library($db, 'verses');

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