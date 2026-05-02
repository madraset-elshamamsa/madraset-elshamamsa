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
$sql = "SELECT * FROM Al7an WHERE toPublish = 1 ORDER BY Monasba,Subcategory";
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
    $la7nObject = json_decode($row["la7nText"]);
    $arabicText = $la7nObject->{'la7nArabic'};
    $copticText = $la7nObject->{'la7nCoptic'};
    $mo3arrabText = $la7nObject->{'la7nMo3arrab'};

    // Read the first 10 rows of Arabic text
    // not enough record size (Exceeded 10k limit)
    // parse it to an array
    if (is_string($arabicText)) {
        $arabicTextArr = parseArrayField($arabicText);
    } else {
        $arabicTextArr = (array)$arabicText; // Ensure it's an array
    }
    $arabicTextArr = array_slice($arabicTextArr, 0, 10);
    if (is_string($copticText)) {
        $copticTextArr = parseArrayField($copticText);
    } else {
        $copticTextArr = (array)$copticText; // Ensure it's an array
    }
    $copticTextArr = array_slice($copticTextArr, 0, 10);
    if (is_string($mo3arrabText)) {
        $mo3arrabTextArr = parseArrayField($mo3arrabText);
    } else {
        $mo3arrabTextArr = (array)$mo3arrabText; // Ensure it's an array
    }
    $mo3arrabTextArr = array_slice($mo3arrabTextArr, 0, 10);

    $records[] = [
        'objectID' => $row['URL'],                                            // string
        'Library'  => 'مكتبة الألحان',                                        // string
        'Title'    => $row['La7nTitle'],                                      // string
        'Category' => [$row['Monasba'], $row['SubCategory']],                 // string[]
        'URL'      => $row['URL'],                                            // string
        'ImageURL' => $row['imageURL'],                                       // string
        'Summary'  => mb_substr($arabicText[0], 0, 50) . ' ...',              // string
        'Keywords' => [$row['Keywords']],                                     // string[]
        'Authors'  => [$row['Tasgil']],                                       // string[]
        'Details'  => [$arabicTextArr, $copticTextArr, $mo3arrabTextArr]      // string[]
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
file_put_contents(__DIR__ . '/al7an_records.json', $jsonData);
echo $jsonData;

// Close connection (optional)
$db = null;
