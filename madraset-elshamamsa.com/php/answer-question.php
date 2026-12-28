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
    $sql = 'SELECT * FROM QuestionsAnswers WHERE UserID = ?';
    $sqlParams = [$userId];
    $result = db_query($db, $sql, $sqlParams);
    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
    $count = mysqli_num_rows($result);
    // IF user has answered any question before		
    if ($count > 0) {
        $hasAnsweredToday = $row['hasAnswered'];
        $nbCorrectData = $row['NumberCorrect'];
        if ($hasAnsweredToday == 0) {
            // Just update the counters
            $nbCorrectData = $row['NumberCorrect'] + $data;
            $sql = 'UPDATE QuestionsAnswers SET NumberCorrect=?, NumberTotal=?, hasAnswered=1 WHERE UserID=?';
            $sqlParams = [$nbCorrectData, ($row['NumberTotal']+1), $userId];
            $result = db_query($db, $sql, $sqlParams);
        }
    }
    // Otherwise
    else {
        $nbCorrectData = $data;
        // Insert new entry
        $sql = 'INSERT INTO QuestionsAnswers VALUES(?,?,1,1)';
        $sqlParams = [$userId, $data];
        $result = db_query($db, $sql, $sqlParams);
    }

    // Print normal message
    print $nbCorrectData;

    // Secondary table
    $nbCorrectData = 0;
    // Check whether the user has already answered before
    $sql = 'SELECT * FROM QuestionsAnswersFeb20192 WHERE UserID = ?';
    $sqlParams = [$userId];
    $result = db_query($db, $sql, $sqlParams);
    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
    $count = mysqli_num_rows($result);
    // IF user has answered any question before		
    if ($count > 0) {
        if ($hasAnsweredToday == 0) {
            // Just update the counters
            $nbCorrectData = $row['NumberCorrect'] + $data;
            $sql = 'UPDATE QuestionsAnswersFeb20192 SET NumberCorrect=?, NumberTotal=?, hasAnswered=1 WHERE UserID=?';
            $sqlParams = [$nbCorrectData, ($row['NumberTotal']+1), $userId];
            $result = db_query($db, $sql, $sqlParams);
        }
    }
    // Otherwise
    else {
        $nbCorrectData = $data;
        // Insert new entry
        $sql = 'INSERT INTO QuestionsAnswersFeb20192 VALUES(?,?,1,1)';
        $sqlParams = [$userId, $data];
        $result = db_query($db, $sql, $sqlParams);
    }

    // Close connection to DB
    mysqli_close($db);

    exit();
}
?>