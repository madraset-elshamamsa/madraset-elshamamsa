<?php
include $_SERVER['DOCUMENT_ROOT'] . '/common/common-start.php';

/* Use new MDB package */
/*if ($_COOKIE['UserID'] == 1) $useMdbNew = 1;
    else $useMdbNew = 0;*/
$useMdbNew = 1;


// Check the needed date
$dayParameter = 0;
$monthParameter = 0;

// #1: Is a date parameter passed or not?
if (isset($_GET['m']) && isset($_GET['d'])) {
    $monthParameter = $_GET['m'];
    $dayParameter = $_GET['d'];
    $neededDate = date('m-d', mktime(0, 0, 0, $monthParameter, $dayParameter, date("Y")));
} else {
    $todayDate = date('m-d');
    $neededDate = $todayDate;
}

$pieces = explode("-", $neededDate);
$neededDay = $pieces[1];
$neededMonth = $pieces[0];

// #2: If sana kabisa: get DB readings from previous day
if (fmod(date("Y") + 1, 4) == 0 && $neededMonth >= 9) {
    if (
        $neededMonth > 9
        || ($neededMonth == 9 && $neededDay > 11)
    ) {
        $date = date_create(date("Y") . '-' . $neededMonth . '-' . $neededDay);
        date_add($date, date_interval_create_from_date_string("-1 day"));
        $neededDate = date_format($date, "m-d");
    } else if ($neededMonth == 9 && $neededDay == 11) {
        $neededDate = date('m-d', mktime(0, 0, 0, 2, 29, date("Y") + 1));
    }
} else if (fmod(date("Y"), 4) == 0 && $neededMonth < 3) {
    $date = date_create(date("Y") . '-' . $neededMonth . '-' . $neededDay);
    date_add($date, date_interval_create_from_date_string("-1 day"));
    $neededDate = date_format($date, "m-d");
}

// Parse the post of the day
$sql = 'SELECT * FROM PostOfTheDay WHERE DateMilady LIKE ?';
$sqlParams = ['____-' . $neededDate];
$result = db_query($db, $sql, $sqlParams);
$row = mysqli_fetch_array($result, MYSQLI_ASSOC);
$count = mysqli_num_rows($result);
if ($count > 0) {
    // Get the topic
    $postOfTheDayJson = json_decode($row['PostOfTheDay']);

    // Get the verse
    $verseId = $row['VerseID'];
    // Read current verse contents from DB
    $sql = 'SELECT * FROM VerseWithExplanation WHERE ID = ?';
    $sqlParams = [$verseId];
    $result = db_query($db, $sql, $sqlParams);
    $rowVerse = mysqli_fetch_array($result, MYSQLI_ASSOC);

    $postOfTheDayType = $postOfTheDayJson->{'type'};
    $postOfTheDayID = $postOfTheDayJson->{'post-id'};
    $postOfTheDayComment = $postOfTheDayJson->{'post-comment'};

    $topicTableName = "";
    $badgeText = "";
    if ($postOfTheDayType == "La7n") {
        $topicTableName = "Al7an";
        $badgeText = "لحن";
        $idField = "La7nID";
    } else if ($postOfTheDayType == "La7nTa2amol") {
        $topicTableName = "Ta2amolatAl7an";
        $badgeText = "تأمل";
        $idField = "Ta2amolID";
    } else if ($postOfTheDayType == "Taqs") {
        $topicTableName = "TaqsArticles";
        $badgeText = "طقس";
        $idField = "ID";
    } else if ($postOfTheDayType == "Coptic") {
        $topicTableName = "CopticLessons";
        $badgeText = "قبطي";
        $idField = "DarsID";
    } else if ($postOfTheDayType == "Tari5") {
        $topicTableName = "Tari5Kenisa";
        $badgeText = "تاريخ كنيسة";
        $idField = "ID";
    } else if ($postOfTheDayType == "BibleSummary") {
        $topicTableName = "BibleSummary";
        $badgeText = "كتاب مقدس";
        $idField = "ID";
    } else if ($postOfTheDayType == "Verse") {
        $topicTableName = "VerseWithExplanation";
        $badgeText = "آية";
        $idField = "ID";
    } else if ($postOfTheDayType == "Cartoon") {
        $topicTableName = "BibleCartoon";
        $badgeText = "كارتون";
        $idField = "CartoonID";
    } else if ($postOfTheDayType == "Wa3za") {
        $topicTableName = "Wa3zat";
        $badgeText = "وعظة";
        $idField = "Wa3zaID";
    } else if ($postOfTheDayType == "Mola5as") {
        $topicTableName = "KotobWTa2amolat";
        $badgeText = "كتاب";
        $idField = "KetabID";
    } else if ($postOfTheDayType == "GeneralInfo") {
        $topicTableName = "Ma3lomat3amma";
        $badgeText = "معلومة";
        $idField = "Ma3lomaID";
    } else if ($postOfTheDayType == "Seneksar") {
        $topicTableName = "";
        $badgeText = "سنكسار";
        $idField = "ID";
    } else if ($postOfTheDayType == "A3iad") {
        $topicTableName = "A3iad";
        $badgeText = "عيد";
        $idField = "ArticleID";
    } else if ($postOfTheDayType == "AqwalAba2") {
        $topicTableName = "AqwalAba2";
        $badgeText = "قول";
        $idField = "QuoteID";
    }

    if ($topicTableName != "") {
        // Table and column names come from the fixed list above; only the ID is a value.
        $sql = "SELECT * FROM $topicTableName WHERE $idField = ?";
        // Public saved copies must never expose scheduled/unpublished topics.
        // The verse table is entirely public and has no publication flag.
        // A3iad has neither a publication flag nor an eligible saved reader.
        if (!empty($pwaRenderingPublicCopy) && $topicTableName !== 'VerseWithExplanation') {
            $sql .= $topicTableName === 'A3iad' ? ' AND 1 = 0' : ' AND toPublish = 1';
        }
        $result = db_query($db, $sql, [$postOfTheDayID]);
        $rowEntry = mysqli_fetch_array($result, MYSQLI_ASSOC);
        if (!empty($pwaRenderingPublicCopy) && !$rowEntry) {
            $postOfTheDayType = '';
            $postOfTheDayComment = '';
            $badgeText = '';
        }
    }

    // Get Seneksar
    $sql = 'SELECT * FROM Seneksar WHERE DateMilady LIKE ?';
    $sqlParams = ['____-' . $neededDate];
    $result = db_query($db, $sql, $sqlParams);
    $rowSeneksar = mysqli_fetch_array($result, MYSQLI_ASSOC);

    $showSeneksarImage = true;
} else {
    $verseId = 0;
    $postOfTheDayType = "";
    $topicTableName = "";
    $badgeText = "";
}

// Saved daily pages contain public reading content only.
if (!empty($pwaRenderingPublicCopy)) {
    mysqli_close($db);
    return;
}

// Number of answered questions
$hasAnswered = 0;

if ($userLoggedIn == 1) {
    require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';
    $userId = SessionManager::getUserId();
    if ($userId) {
        $sql = 'SELECT * FROM QuestionsAnswers WHERE UserID = ?';
        $sqlParams = [$userId];
        $result = db_query($db, $sql, $sqlParams);
        $rowQuestion = mysqli_fetch_array($result, MYSQLI_ASSOC);
        $countAnswersOfUSer = mysqli_num_rows($result);
        // If he exists in the database of questions
        if ($countAnswersOfUSer > 0) {
            // If he answered today's question
            if ($rowQuestion['hasAnswered'] == 1) {
                $hasAnswered = 1;
            }
        }
    }
}

$readQuestionFile = static function ($fileName) {
    $filePath = $_SERVER['DOCUMENT_ROOT'] . '/txt/QuestionOfTheDay/' . $fileName;
    return is_file($filePath) ? file_get_contents($filePath) : '';
};

$Question = $readQuestionFile('Question.txt');
$Answer1 = $readQuestionFile('Answer1.txt');
$Answer2 = $readQuestionFile('Answer2.txt');
$Answer3 = $readQuestionFile('Answer3.txt');
$Answer4 = $readQuestionFile('Answer4.txt');
$CorrectAnswer = $readQuestionFile('CorrectAnswer.txt');
$Illustration = $readQuestionFile('Illustration.txt');

// Close connection to DB
mysqli_close($db);
?>
