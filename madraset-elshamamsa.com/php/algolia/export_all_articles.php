<?php

/**
 * export_all_articles.php
 *
 * Connects to a MySQL database, reads records from all article tables, and outputs them as JSON in txt file.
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
    // loop on $row['ArticleBody'] which contains PicturesData array with "Description" as a text file
    // => parse the text file and extract the descriptions if needed
    $articleBody = json_decode($row['ArticleBody'], true);
    $picturesData = $articleBody['PicturesData'] ?? null;
    $descriptions = "";
    if (is_array($picturesData)) {
        foreach ($picturesData as $picture) {
            if (isset($picture['Description']) && trim($picture['Description']) !== '') {
                // Read the text file in $picture['Description']
                $descriptionFile = $_SERVER['DOCUMENT_ROOT'] . '/articles/Taqs/taqsPageGeneration/' . trim($picture['Description']);
                // Remove the tags if any
                $descriptionText = file_get_contents($descriptionFile);
                if (file_exists($descriptionFile)) {
                    $descriptions .= strip_tags($descriptionText);
                }
            }
        }
    }
    $records[] = [
        'Category' => $row['Category'],
        'URL' => $row['URL'],
        'ImageURL' => $row['ImageURL'],
        'Title' => $row['Title'],
        'Tags' => $row['Tags'],
        'Summary' => $row["Summary"],
        'SoundCloudUrl' => $row['SoundCloudUrl'],
        'ArticleReferences' => $row['ArticleReferences'],
        'Details' => [
            $row["introArticle"],
            $row["ArticleOutline"] = str_replace(["\n", "\t"], ' ', $row["ArticleOutline"]),
            $descriptions = str_replace(["\n", "\t"], ' ', $descriptions),
        ]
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
file_put_contents(__DIR__ . '/articles_records.txt', $jsonData);
echo $jsonData;

// Close connection (optional)
$db = null;
