<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/api/config.php';

$db = connect();

switch ($_SERVER["REQUEST_METHOD"]) {
    case 'GET':
        getNewPost($db);
        break;
    default:
        echo json_encode(["message" => "Method Not Allowed"]);
        break;
}

// Fetch PostOfTheDay
// Use case: in landing-page and account
function getNewPost($db)
{
    try {
        // Post of the day ad
        $todayDate = date('m-d');
        $neededDate = $todayDate;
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

        $sql = 'SELECT * FROM PostOfTheDay WHERE DateMilady LIKE ?';
        $sqlParams = ['____-' . $neededDate];
        $stmt = $db->prepare($sql);
        $stmt->execute($sqlParams);
        $row = $stmt->fetch();

        $postOfTheDayAdText = "";

        if ($row) {
            // Get the topic
            $postOfTheDayJson = json_decode($row['PostOfTheDay']);
            $postOfTheDayType = $postOfTheDayJson->{'type'};
            $postOfTheDayID = $postOfTheDayJson->{'post-id'};

            if ($postOfTheDayType == "La7n") {
                $sql = 'SELECT La7nTitle FROM Al7an WHERE La7nID = ?';
                $sqlParams = [$postOfTheDayID];
                $stmt = $db->prepare($sql);
                $stmt->execute($sqlParams);
                $rowEntry = $stmt->fetch();
                $postOfTheDayAdText = '<i class="fas fa-music me-1"></i>لحن اليوم: ' . $rowEntry["La7nTitle"];
            } else if ($postOfTheDayType == "La7nTa2amol") {
                $sql = 'SELECT Ta2amolTitle FROM Ta2amolatAl7an WHERE Ta2amolID = ?';
                $sqlParams = [$postOfTheDayID];
                $stmt = $db->prepare($sql);
                $stmt->execute($sqlParams);
                $rowEntry = $stmt->fetch();
                $postOfTheDayAdText = '<i class="fas fa-lightbulb me-1"></i>تأمل اليوم: ' . $rowEntry["Ta2amolTitle"];
            } else if ($postOfTheDayType == "Taqs") {
                $sql = 'SELECT Title FROM TaqsArticles WHERE ID = ?';
                $sqlParams = [$postOfTheDayID];
                $stmt = $db->prepare($sql);
                $stmt->execute($sqlParams);
                $rowEntry = $stmt->fetch();
                $postOfTheDayAdText = '<i class="fas fa-list-ul me-1"></i>معلومة اليوم: ' . $rowEntry["Title"];
            } else if ($postOfTheDayType == "Coptic") {
                $sql = 'SELECT DarsTitle FROM CopticLessons WHERE DarsID = ?';
                $sqlParams = [$postOfTheDayID];
                $stmt = $db->prepare($sql);
                $stmt->execute($sqlParams);
                $rowEntry = $stmt->fetch();
                $postOfTheDayAdText = '<i class="fas fa-key me-1"></i>درس اليوم: ' . $rowEntry["DarsTitle"];
            } else if ($postOfTheDayType == "Tari5") {
                $sql = 'SELECT Title FROM Tari5Kenisa WHERE ID = ?';
                $sqlParams = [$postOfTheDayID];
                $stmt = $db->prepare($sql);
                $stmt->execute($sqlParams);
                $rowEntry = $stmt->fetch();
                $postOfTheDayAdText = '<i class="fas fa-history me-1"></i>معلومة اليوم: ' . $rowEntry["Title"];
            } else if ($postOfTheDayType == "BibleSummary") {
                $sql = 'SELECT Title FROM BibleSummary WHERE ID = ?';
                $sqlParams = [$postOfTheDayID];
                $stmt = $db->prepare($sql);
                $stmt->execute($sqlParams);
                $rowEntry = $stmt->fetch();
                $postOfTheDayAdText = '<i class="fas fa-book-reader me-1"></i>ملخص اليوم: ' . $rowEntry["Title"];
            } else if ($postOfTheDayType == "Verse") {
                $sql = 'SELECT Shahed FROM VerseWithExplanation WHERE ID = ?';
                $sqlParams = [$postOfTheDayID];
                $stmt = $db->prepare($sql);
                $stmt->execute($sqlParams);
                $rowEntry = $stmt->fetch();
                $postOfTheDayAdText = '<i class="fas fa-praying-hands me-1"></i>آية اليوم: ' . $rowEntry["Shahed"];
            } else if ($postOfTheDayType == "Cartoon") {
                $sql = 'SELECT CartoonTitle FROM BibleCartoon WHERE CartoonID = ?';
                $sqlParams = [$postOfTheDayID];
                $stmt = $db->prepare($sql);
                $stmt->execute($sqlParams);
                $rowEntry = $stmt->fetch();
                $postOfTheDayAdText = '<i class="fas fa-video me-1"></i>كارتون اليوم: ' . $rowEntry["CartoonTitle"];
            } else if ($postOfTheDayType == "Wa3za") {
                $sql = 'SELECT Wa3zaTitle FROM Wa3zat WHERE Wa3zaID = ?';
                $sqlParams = [$postOfTheDayID];
                $stmt = $db->prepare($sql);
                $stmt->execute($sqlParams);
                $rowEntry = $stmt->fetch();
                $postOfTheDayAdText = '<i class="fas fa-microphone me-1"></i>وعظة اليوم: ' . $rowEntry["Wa3zaTitle"];
            } else if ($postOfTheDayType == "Mola5as") {
                $sql = 'SELECT KetabTitle FROM KotobWTa2amolat WHERE KetabID = ?';
                $sqlParams = [$postOfTheDayID];
                $stmt = $db->prepare($sql);
                $stmt->execute($sqlParams);
                $rowEntry = $stmt->fetch();
                $postOfTheDayAdText = '<i class="fas fa-book me-1"></i>كتاب اليوم: ' . $rowEntry["KetabTitle"];
            } else if ($postOfTheDayType == "GeneralInfo") {
                $sql = 'SELECT Ma3lomaTitle FROM Ma3lomat3amma WHERE Ma3lomaID = ?';
                $sqlParams = [$postOfTheDayID];
                $stmt = $db->prepare($sql);
                $stmt->execute($sqlParams);
                $rowEntry = $stmt->fetch();
                $postOfTheDayAdText = '<i class="fas fa-glasses me-1"></i>معلومة اليوم: ' . $rowEntry["Ma3lomaTitle"];
            } else if ($postOfTheDayType == "Seneksar") {
                $sql = 'SELECT Qedisin FROM Seneksar WHERE DateMilady LIKE ?';
                $sqlParams = ['____-' . $neededDate];
                $stmt = $db->prepare($sql);
                $stmt->execute($sqlParams);
                $rowSeneksar = $stmt->fetch();
                $qedisinObject = json_decode($rowSeneksar["Qedisin"]);
                $saintsObject = $qedisinObject->{'Saints'};
                $currentEntry = $saintsObject[0];
                $postOfTheDayAdText = '<i class="fas fa-crown me-1"></i>سنكسار اليوم: ' . $currentEntry->{"Title"};
            } else if ($postOfTheDayType == "A3iad") {
                $sql = 'SELECT Title FROM A3iad WHERE ArticleID = ?';
                $sqlParams = [$postOfTheDayID];
                $stmt = $db->prepare($sql);
                $stmt->execute($sqlParams);
                $rowEntry = $stmt->fetch();
                $postOfTheDayAdText = '<i class="fas fa-laugh-beam me-1"></i>تذكار اليوم: ' . $rowEntry["Title"];
            } else if ($postOfTheDayType == "AqwalAba2") {
                $sql = 'SELECT Author FROM AqwalAba2 WHERE QuoteID = ?';
                $sqlParams = [$postOfTheDayID];
                $stmt = $db->prepare($sql);
                $stmt->execute($sqlParams);
                $rowEntry = $stmt->fetch();
                $postOfTheDayAdText = '<i class="fas fa-quote-right me-1"></i>قول اليوم ل: ' . $rowEntry["Author"];
            }
        } else {
            // Do nothing
        }
        echo json_encode(["postOfTheDayAdText" => $postOfTheDayAdText]);
    } catch (Exception $e) {
        die("DB error: " . $e->getMessage());
    }
}