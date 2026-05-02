<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';

// Get user ID from session
$userId = SessionManager::getUserId();

// IF there is no active user
if(!$userId) {
    print -1;
    exit();
} else {
    // Database authentication file
    include($_SERVER['DOCUMENT_ROOT'] . "/php/Config.php");

    $jsonObject = json_decode(file_get_contents('php://input'));
    $data = trim($jsonObject->{'correct'});

    // Main table
    $nbCorrectData = 0;
    $hasAnsweredToday = 0;

    // Check whether the user has already answered before
    $sql = "SELECT * FROM QuestionsAnswers WHERE UserID = " . $userId;
    $result = mysqli_query($db, $sql);
    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
    $count = mysqli_num_rows($result);
    // IF user has answered any question before		
    if ($count > 0) {
        $hasAnsweredToday = $row['hasAnswered'];
        $nbCorrectData = $row['NumberCorrect'];
        if ($hasAnsweredToday == 0) {
            // Just update the counters
            $nbCorrectData = $row['NumberCorrect'] + $data;
            $sql = "UPDATE QuestionsAnswers SET NumberCorrect=" . $nbCorrectData . ", NumberTotal=" . ($row['NumberTotal'] + 1) . ", hasAnswered=1 WHERE UserID=" . $userId;
            $result = mysqli_query($db, $sql);
        }
    }
    // Otherwise
    else {
        $nbCorrectData = $data;
        // Insert new entry
        $sql = "INSERT INTO QuestionsAnswers VALUES(" . $userId . "," . $data . ",1,1)";
        $result = mysqli_query($db, $sql);
    }

    // Print normal message
    print $nbCorrectData;

    // Secondary table
    $nbCorrectData = 0;
    // Check whether the user has already answered before
    $sql = "SELECT * FROM QuestionsAnswersFeb20192 WHERE UserID = " . $userId;
    $result = mysqli_query($db, $sql);
    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
    $count = mysqli_num_rows($result);
    // IF user has answered any question before		
    if ($count > 0) {
        if ($hasAnsweredToday == 0) {
            // Just update the counters
            $nbCorrectData = $row['NumberCorrect'] + $data;
            $sql = "UPDATE QuestionsAnswersFeb20192 SET NumberCorrect=" . $nbCorrectData . ", NumberTotal=" . ($row['NumberTotal'] + 1) . ", hasAnswered=1 WHERE UserID=" . $userId;
            $result = mysqli_query($db, $sql);
        }
    }
    // Otherwise
    else {
        $nbCorrectData = $data;
        // Insert new entry
        $sql = "INSERT INTO QuestionsAnswersFeb20192 VALUES(" . $userId . "," . $data . ",1,1)";
        $result = mysqli_query($db, $sql);
    }

    // Close connection to DB
    mysqli_close($db);

    exit();
}
?>