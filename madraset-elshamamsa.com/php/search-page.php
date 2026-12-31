<?php
// Database authentication file
include("Config.php");

include $_SERVER['DOCUMENT_ROOT'] . '/php/search-engine.php';

header('Content-Type: application/json');

// Input capturing
$query = $_POST['query'];

// Parameters
$MAX_RESULT_PER_LIB = 20; // to avoid having a very large DOM in case of repeated words
$isFromGloablSearchLib = true; // to avoid showing pictures
$showSeneksarImage = false;
$seneksarLinkByIdId = true;

$words = explode(" ", $query);
$resultAl7an = "";
$resultTa2amolat = "";
$resultTaqs = "";
$resultCoptic = "";
$resultTari5 = "";
$resultBible = "";
$resultVerse = "";
$resultCartoon = "";
$resultWa3zat = "";
$resultKotob = "";
$resultMa3lomat = "";
$resultSeneksar = "";

$searchParams = [
    [
        "resultStr" => &$resultAl7an,

        "dbName" => "Al7an",
        "primaryFields" => ["La7nTitle", "Keywords", "Monasba", "SubCategory"],
        "secondaryFields" => ["la7nText", "Tasgil"],
        "additionalSelectArgs" => "AND toPublish = 1 ORDER BY Monasba,Subcategory",

        "entryFile" => "la7nEntry.php"
    ],
    [
        "resultStr" => &$resultTa2amolat,

        "dbName" => "Ta2amolatAl7an",
        "primaryFields" => ["Ta2amolTitle", "Tags", "Category", "Summary"],
        "secondaryFields" => ["ArticleBody"],
        "additionalSelectArgs" => "AND toPublish = 1 ORDER BY publishDate DESC",

        "entryFile" => "la7nTa2amolEntry.php"
    ],
    [
        "resultStr" => &$resultTaqs,

        "dbName" => "TaqsArticles",
        "primaryFields" => ["Title", "Tags", "Category", "Summary"],
        "secondaryFields" => ["introArticle", "ArticleOutline", "ArticleBody"],
        "additionalSelectArgs" => "AND ToPublish = 1 ORDER BY Category DESC, categoryOrder ASC, PublishDate DESC",

        "entryFile" => "taqsEntry.php"
    ],
    [
        "resultStr" => &$resultCoptic,

        "dbName" => "CopticLessons",
        "primaryFields" => ["DarsTitle", "Keywords", "DarsHeadline"],
        "secondaryFields" => ["SanaDeraseya"],
        "additionalSelectArgs" => "AND toPublish = 1 ORDER BY DarsOrder ASC",

        "entryFile" => "copticEntry.php"
    ],
    [
        "resultStr" => &$resultTari5,

        "dbName" => "Tari5Kenisa",
        "primaryFields" => ["Title", "Tags", "Category", "Summary"],
        "secondaryFields" => ["magma3Card", "ArticleOutline", "ArticleBody"],
        "additionalSelectArgs" => "AND ToPublish = 1 ORDER BY categoryOrder ASC",

        "entryFile" => "tari5Entry.php"
    ],
    [
        "resultStr" => &$resultBible,

        "dbName" => "BibleSummary",
        "primaryFields" => ["Title", "Tags", "Category", "Summary", "sefrCard", "katebCard"],
        "secondaryFields" => ["SefrText", "Mola5as", "importantVerses", "tafsirVerses"],
        "additionalSelectArgs" => "AND toPublish = 1 ORDER BY bibleOrder DESC",

        "entryFile" => "bibleSummaryEntry.php"
    ],
    [
        "resultStr" => &$resultVerse,

        "dbName" => "VerseWithExplanation",
        "primaryFields" => ["Aya", "Shahed"],
        "secondaryFields" => ["Ta2amol", "Sala", "Category", "Author"],
        "additionalSelectArgs" => "ORDER BY ID DESC",

        "entryFile" => "verseEntry.php"
    ],
    [
        "resultStr" => &$resultCartoon,

        "dbName" => "BibleCartoon",
        "primaryFields" => ["CartoonTitle", "Tags", "Shahed", "CartoonSummary"],
        "secondaryFields" => ["BibleText", "cartoonDars", "cartoonBackground"],
        "additionalSelectArgs" => "AND toPublish = 1 ORDER BY bibleOrder ASC",

        "entryFile" => "cartoonEntry.php"
    ],
    [
        "resultStr" => &$resultWa3zat,

        "dbName" => "Wa3zat",
        "primaryFields" => ["Wa3zaTitle", "Category", "Tags", "Wa3ez", "Summary"],
        "secondaryFields" => ["ArticleBody", "Monasba"],
        "additionalSelectArgs" => "AND toPublish = 1 ORDER BY publishDate DESC",

        "entryFile" => "wa3zaEntry.php"
    ],
    [
        "resultStr" => &$resultKotob,

        "dbName" => "KotobWTa2amolat",
        "primaryFields" => ["KetabTitle", "Category", "Tags", "KetabAuthor", "Summary"],
        "secondaryFields" => ["ArticleBody", "ArticleOutline"],
        "additionalSelectArgs" => "AND toPublish = 1 ORDER BY publishDate DESC",

        "entryFile" => "mola5asEntry.php"
    ],
    [
        "resultStr" => &$resultMa3lomat,

        "dbName" => "Ma3lomat3amma",
        "primaryFields" => ["Ma3lomaTitle", "Category", "Tags", "Summary"],
        "secondaryFields" => ["ArticleBody", "ArticleOutline"],
        "additionalSelectArgs" => "AND toPublish = 1 ORDER BY isRecommended DESC, publishDate DESC",

        "entryFile" => "generalInfoEntry.php"
    ],
    [
        "resultStr" => &$resultSeneksar,

        "dbName" => "Seneksar",
        "primaryFields" => ["Qedisin"],
        "secondaryFields" => ["DateEbty"],
        "additionalSelectArgs" => "ORDER BY DateMilady ASC",

        "entryFile" => "seneksarEntry.php"
    ],
];

foreach ($searchParams as $library) {
    $currentResults = 0;
    $whereClause = "";
    $whereParams = [];

    foreach ($library['primaryFields'] as $field) {
        if (strlen($query) > 2) { // Ignore too short strings to avoid spam
            if ($whereClause != "")
                $whereClause .= " OR ";
            $whereClause .= " " . $field . " LIKE ? OR " . $field . " LIKE ? ";
            $whereParams[] = '%' . $query . '%';
            $whereParams[] = '%' . phpProcessSearchStr($query) . '%';
        }
    }
    foreach ($library['secondaryFields'] as $field) {
        if (strlen($query) > 2) { // Ignore too short strings to avoid spam
            if ($whereClause != "")
                $whereClause .= " OR ";
            $whereClause .= " " . $field . " LIKE ? OR " . $field . " LIKE ? ";
            $whereParams[] = '%' . $query . '%';
            $whereParams[] = '%' . phpProcessSearchStr($query) . '%';
        }
    }

    // Table names and extra clauses come from $searchParams above; search terms are bound values.
    $str = "SELECT * FROM " . $library['dbName'] . " WHERE (" . ($whereClause !== "" ? $whereClause : "0") . ") " . $library['additionalSelectArgs'];
    $result = db_query($db, $str, $whereParams);
    while ($rowEntry = $result->fetch_assoc()) {
        $rowVerse = $rowEntry;
        $rowSeneksar = $rowEntry;
        $seneksarLinkByIdId = $rowSeneksar["ID"] ?? null;

        $currentResults++;

        $library['resultStr'] .= "<tr><td scope='row' class='border-top border-bottom my-5'>";

        // Method to read PHP files outputs to strings
        ob_start();
        require $_SERVER['DOCUMENT_ROOT'] . "/cards/" . $library['entryFile'];
        $library['resultStr'] .= ob_get_clean();

        $library['resultStr'] .= "</td></tr>";
    }

    if ($currentResults < $MAX_RESULT_PER_LIB) {
        $whereClause = "";
        $whereParams = [];
        foreach ($library['primaryFields'] as $field) {
            foreach ($words as $word) {
                if (strlen($word) > 2) { // Ignore too short strings to avoid spam
                    if ($whereClause != "")
                        $whereClause .= " OR ";
                    $whereClause .= " " . $field . " LIKE ? OR " . $field . " LIKE ? ";
                    $whereParams[] = '%' . $word . '%';
                    $whereParams[] = '%' . phpProcessSearchStr($word) . '%';
                }
            }
        }

        // Table names and extra clauses come from $searchParams above; search terms are bound values.
        $str = "SELECT * FROM " . $library['dbName'] . " WHERE (" . ($whereClause !== "" ? $whereClause : "0") . ") " . $library['additionalSelectArgs'];
        $result = db_query($db, $str, $whereParams);
        while ($rowEntry = $result->fetch_assoc()) {
            $rowVerse = $rowEntry;
            $rowSeneksar = $rowEntry;
            $seneksarLinkByIdId = $rowSeneksar["ID"] ?? null;

            $currentResults++;

            $library['resultStr'] .= "<tr><td scope='row' class='border-top border-bottom my-5'>";

            // Method to read PHP files outputs to strings
            ob_start();
            require $_SERVER['DOCUMENT_ROOT'] . "/cards/" . $library['entryFile'];
            $library['resultStr'] .= ob_get_clean();

            $library['resultStr'] .= "</td></tr>";
        }

        if ($currentResults < $MAX_RESULT_PER_LIB) {
            $whereClause = "";
            $whereParams = [];
            foreach ($library['secondaryFields'] as $field) {
                foreach ($words as $word) {
                    if (strlen($word) > 2) { // Ignore too short strings to avoid spam
                        if ($whereClause != "")
                            $whereClause .= " OR ";
                        $whereClause .= " " . $field . " LIKE ? OR " . $field . " LIKE ? ";
                        $whereParams[] = '%' . $word . '%';
                        $whereParams[] = '%' . phpProcessSearchStr($word) . '%';
                    }
                }
            }

            // Table names and extra clauses come from $searchParams above; search terms are bound values.
            $str = "SELECT * FROM " . $library['dbName'] . " WHERE (" . ($whereClause !== "" ? $whereClause : "0") . ") " . $library['additionalSelectArgs'];
            $result = db_query($db, $str, $whereParams);
            while ($rowEntry = $result->fetch_assoc()) {
                $rowVerse = $rowEntry;
                $rowSeneksar = $rowEntry;
                $seneksarLinkByIdId = $rowSeneksar["ID"] ?? null;

                $currentResults++;
                if ($currentResults > $MAX_RESULT_PER_LIB)
                    break;

                $library['resultStr'] .= "<tr><td scope='row' class='border-top border-bottom my-5'>";

                // Method to read PHP files outputs to strings
                ob_start();
                require $_SERVER['DOCUMENT_ROOT'] . "/cards/" . $library['entryFile'];
                $library['resultStr'] .= ob_get_clean();

                $library['resultStr'] .= "</td></tr>";
            }
        }
    }
}

if (
    $resultAl7an != "" || $resultTa2amolat != "" || $resultTaqs != "" || $resultCoptic != ""
    || $resultTari5 != "" || $resultBible != "" || $resultVerse != "" || $resultCartoon != ""
    || $resultWa3zat != "" || $resultKotob != "" || $resultMa3lomat != "" || $resultSeneksar != ""
)
    print json_encode([
        'resultAl7an' => $resultAl7an,
        'resultTa2amolat' => $resultTa2amolat,
        'resultTaqs' => $resultTaqs,
        'resultCoptic' => $resultCoptic,
        'resultTari5' => $resultTari5,
        'resultBible' => $resultBible,
        'resultVerse' => $resultVerse,
        'resultCartoon' => $resultCartoon,
        'resultWa3zat' => $resultWa3zat,
        'resultKotob' => $resultKotob,
        'resultMa3lomat' => $resultMa3lomat,
        'resultSeneksar' => $resultSeneksar,
        'code' => 1
    ]);
else
    print json_encode(['code' => 0]);

exit();
?>
