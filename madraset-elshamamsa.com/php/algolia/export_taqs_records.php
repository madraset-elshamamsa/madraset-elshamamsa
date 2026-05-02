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
$sql = "SELECT * FROM TaqsArticles WHERE ToPublish = 1 ORDER BY Category DESC, categoryOrder ASC, PublishDate DESC";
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
    $records[] = [
        'objectID' => $row['URL'],                                            // string
        'Library'  => 'طقس',                                                  // string
        'Title'    => $row['Title'],                                          // string
        'Category' => [$row['Category']],                                     // string[]
        'URL'      => $row['URL'],                                            // string
        'ImageURL' => $row['ImageURL'],                                       // string
        'Summary'  => $row["Summary"],                                        // string
        'Keywords' => [$row['Tags']],                                         // string[]
        'Authors'  => [],                                                     // string[]
        'Details'  => [
            $row["introArticle"],
            $row["ArticleOutline"],
            $row["ArticleBody"]
        ]   // string[]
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
file_put_contents(__DIR__ . '/taqs_records.json', $jsonData);
echo $jsonData;

// Close connection (optional)
$db = null;
