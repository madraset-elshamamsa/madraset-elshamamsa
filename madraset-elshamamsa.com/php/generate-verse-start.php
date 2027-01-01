<?php
    include $_SERVER['DOCUMENT_ROOT'] . '/common/common-start.php';

    // If the ID of the verse is not passed in the URL
    if (!isset($_GET['id'])) 
        // Go to main verses page
        echo '<script> location.replace("http://madraset-elshamamsa.com/verseOfTheDay.php"); </script>';

    /* Use new MDB package */
    /*if ($_COOKIE['UserID'] == 1) $useMdbNew = 1;
    else $useMdbNew = 0;*/
    $useMdbNew = 1;

    $verseId = $_GET['id'];

    include("verseOfTheDay/verse-common-start.php");

    /*** Navigations suggestions ***/
    $cat = $row['Category'];
    require_once $_SERVER['DOCUMENT_ROOT'] . '/common/unread-suggestions.php';
    $suggestions = unread_for_article($db, 'verses', (int) $verseId);

    // Disconnect to DB
    mysqli_close($db);
?>