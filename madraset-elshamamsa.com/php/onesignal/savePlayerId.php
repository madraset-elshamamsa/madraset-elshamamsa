<?php

// If user is not logged in
if (!isset($_COOKIE["UserID"]) || is_null($_COOKIE["UserID"]) || !is_numeric($_COOKIE["UserID"])) {
    header('Content-Type: application/json');
    echo json_encode(["info" => "player is not logged in"]);
} else // User is logged in
{
    // Database authentication file
    include($_SERVER['DOCUMENT_ROOT'] . "/php/Config.php");

    // Read JSON POST data
    $input = file_get_contents("php://input");
    $data = json_decode($input, true);
    $playerId = isset($data['playerId']) ? $data['playerId'] : '';

    if (!$playerId) {
        echo json_encode(["error" => "No playerId provided"]);
        exit;
    }

    $sql = "SELECT notificationsInfo FROM BasicInfo WHERE UserID=" . $_COOKIE["UserID"];
    $result = mysqli_query($db, $sql);
    $action = "Already exists, no update needed";
    $userData = mysqli_fetch_array($result, MYSQLI_ASSOC);
    if ($userData["notificationsInfo"] == null) {
        $notificationsObject = array("oneSignalPlayerId" => $playerId);
        $sql = "UPDATE BasicInfo SET notificationsInfo = '" . json_encode($notificationsObject) . "' WHERE UserID = " . $_COOKIE["UserID"];
        $result = mysqli_query($db, $sql);
        $action = "Added first registration";
    } else {
        $notificationsObject = json_decode($userData["notificationsInfo"]);
        // Add the playerId to the elements in oneSignalPlayerId array if it the id is not already there
        if (!in_array($playerId, $notificationsObject->oneSignalPlayerId)) {
            array_push($notificationsObject->oneSignalPlayerId, $playerId);
            $sql = "UPDATE BasicInfo SET notificationsInfo = '" . json_encode($notificationsObject) . "' WHERE UserID = " . $_COOKIE["UserID"];
            $result = mysqli_query($db, $sql);
            $action = "Added new ID to list";
        }
    }

    //}
    $db->close();

    header('Content-Type: application/json');
    //print json_encode(array('external_id' => $externalUserId, 'playerId' => $playerId, 'httpCode' => $httpCode, 'result' => $result));
    print json_encode(array('playerId' => $playerId, 'result' => $result, 'action' => $action));
}
exit();
