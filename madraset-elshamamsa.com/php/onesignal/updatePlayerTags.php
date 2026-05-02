<?php

// If user is not logged in
if (!isset($_COOKIE["UserID"]) || is_null($_COOKIE["UserID"]) || !is_numeric($_COOKIE["UserID"])) {
    header('Content-Type: application/json');
    echo json_encode(["info" => "player is not logged in"]);
} else // User is logged in
{
    // Database authentication file
    include($_SERVER['DOCUMENT_ROOT'] . "/php/Config.php");
    require_once $_SERVER['DOCUMENT_ROOT'] . "/php/secrets_loader.php";
    header('Content-Type: application/json');

    // Read JSON POST data
    /*$input = file_get_contents("php://input");
    $data = json_decode($input, true);
    $libraryTag = isset($data['libraryTag']) ? $data['libraryTag'] : '';*/
    $libraryTag = "mola5asat";

    if (!$libraryTag) {
        echo json_encode(["error" => "No playerId provided"]);
        exit;
    }

    $sql = "SELECT notificationsInfo FROM BasicInfo WHERE UserID=" . $_COOKIE["UserID"];
    $result = mysqli_query($db, $sql);
    $userData = mysqli_fetch_array($result, MYSQLI_ASSOC);
    if ($userData["notificationsInfo"] == null) {
        // No tags yet, nothing to do
        echo json_encode(["msg" => "No tags to set"]);
        exit;
    } else {
        $notificationsObject = json_decode($userData["notificationsInfo"]);
        // Check if the notificationsObject is null or if the key $libraryTag is not true

        if (!$notificationsObject->{"tags"} || !$notificationsObject->{"tags"}->{$libraryTag}) {
            // No tags yet, nothing to do
            echo json_encode(["msg" => "$libraryTag does not need to be set"]);
            exit;
        } else {
            $appId = site_secret('ONESIGNAL_APP_ID');
            $restApiKey = site_secret('ONESIGNAL_REST_API_KEY');
            if (!$restApiKey) {
                echo json_encode(["error" => "OneSignal API key is not configured"]);
                exit;
            }

            // Create a new structure like $notificationsObject->{"tags"} with keeping the values of daily and $libraryTag and setting the rest to false
            $newTags = [];
            foreach ($notificationsObject->{"tags"} as $key => $value) {
                if ($key == "daily" || $key == $libraryTag) {
                    $newTags[$key] = $value;
                } /*else {
                    $newTags[$key] = false;
                }*/
            }

            for ($i = 0; $i < count($notificationsObject->oneSignalPlayerId); $i++) {
                $playerId = $notificationsObject->oneSignalPlayerId[$i];

                $url = "https://api.onesignal.com/apps/" . $appId . "/users/by/onesignal_id/" . $playerId . "/";

                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $url);
                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                    "Authorization: Key: " . $restApiKey
                ]);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
                $response = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);

                // Check for errors
                if ($response === false) {
                    $cError = 'cURL Error: ' . curl_error($ch);
                } else {
                    // Process the API response (JSON, XML, etc.)
                    // Encode the response to JSON
                    $user = json_decode($response);
                    // Access the properties of the user object
                    // Check if the user has properties and tags
                    if (isset($user->{"properties"}) && isset($user->{"properties"}->{"tags"})) {
                        // Update the tags
                        $user->{"properties"}->{"tags"} = $newTags;

                        $dataPayload = [
                            "properties" => $user->{"properties"}
                        ];
                    
                        $jsonPayload = json_encode($dataPayload);
                        //$jsonPayload = json_encode($user->{"properties"});

                        $ch = curl_init();
                        curl_setopt($ch, CURLOPT_URL, $url);
                        curl_setopt($ch, CURLOPT_HTTPHEADER, [
                            "Content-Type: application/json; charset=utf-8",
                            "Authorization: Key: " . $restApiKey
                        ]);

                        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
                        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonPayload);

                        $response = curl_exec($ch);
                        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

                        // Check for errors
                        if ($response === false) {
                            $cError = 'cURL Error: ' . curl_error($ch);
                        } else {
                            // Process the API response (JSON, XML, etc.)
                            $cError = 'Response: ' . $response;
                        }
                        curl_close($ch);
                    } else {
                    }
                }
            }

            print json_encode(array('playerId' => $playerId, 'result' => $result, 'newTags' => $newTags, 'cError' => $cError, 'properties' => $user->{"properties"}));
        }
    }
    $db->close();
}
exit();
