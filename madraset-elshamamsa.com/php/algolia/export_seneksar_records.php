<?php

/**
 * export_records.php
 *
 * Connects to a MySQL database, reads records from a table, and outputs them as JSON.
 * Adjust the database credentials and table name as needed.
 */
include_once $_SERVER['DOCUMENT_ROOT'] . '/api/config.php';

$db = connect();
if (!$db) {
    die('Database connection failed.');
}

// Prepare and execute query
$sql = "SELECT * FROM Seneksar ORDER BY DateMilady ASC";
$stmt = $db->query($sql);

$records = [];

// Helper function to convert comma-separated string to array
function parseArrayField($value)
{
    if ($value === null || trim($value) === '') {
        return [];
    }
    // If already JSON array string, decode
    $trimmed = trim($value);
    if (strpos($trimmed, '[') === 0) {
        $decoded = json_decode($trimmed, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return $decoded;
        }
    }
    // Otherwise, split on commas
    return array_filter(array_map('trim', explode(',', $value)));
}

// Fetch and build array
while ($row = $stmt->fetch()) {
    $qedisinObject = json_decode($row["Qedisin"]);
    $saintsObject = $qedisinObject->{'Saints'};
    $saintsOfToday = "";
    for ($loopCounter = 0; $loopCounter < sizeof($saintsObject); $loopCounter++) {
        $currentEntry = $saintsObject[$loopCounter];
        $saintsOfToday .= " - " . $currentEntry->{"Title"};
    }
    $records[] = [
        'objectID' => "https://madraset-elshamamsa.com/Seneksar.php?q=" . $row['ID'],                                            // string
        'Library' => 'السنكسار',                                                  // string
        'Title' => $row['DateEbty'],                                          // string
        'Category' => [],                                     // string[]
        'URL' => "https://madraset-elshamamsa.com/Seneksar.php?q=" . $row['ID'],                                            // string
        'ImageURL' => "",                                       // string
        'Summary' => $saintsOfToday,                                        // string
        'Keywords' => [],                                         // string[]
        'Authors' => [],                                                     // string[]
        'Details' => []   // string[]
    ];
}

// Encode as JSON
$jsonOptions = JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE;
$jsonData = json_encode($records, $jsonOptions);

if ($jsonData === false) {
    die('JSON encoding error: ' . json_last_error_msg());
}

// Output JSON to browser and save to file
header('Content-Type: application/json; charset=utf-8');
file_put_contents(__DIR__ . '/seneksar_records.json', $jsonData);
echo $jsonData;

// Close connection (optional)
$db = null;
