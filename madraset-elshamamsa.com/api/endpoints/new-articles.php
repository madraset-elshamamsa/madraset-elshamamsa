<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/api/config.php';

$db = connect();

switch ($_SERVER["REQUEST_METHOD"]) {
    case 'GET':
        getNewArticle($db);
        break;
    default:
        echo json_encode(["message" => "Method Not Allowed"]);
        break;
}

// Fetch NewArticle details
// Use case: in landing-page and account
function getNewArticle($db)
{
    try {
        /*** New articles ***/
        // Check latest la7n data
        $now = time();

        $sql = "SELECT * FROM Al7an WHERE toPublish = 1 ORDER BY publishDate DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute();
        $rowRecentLa7n = $stmt->fetch();

        $la7nDate = strtotime($rowRecentLa7n["publishDate"]);
        $datediff = ($now - $la7nDate) / (60 * 60 * 24);
        if ($datediff <= 30)
            $showRecentLa7n = true;
        else {
            $showRecentLa7n = false;
            $rowRecentLa7n = null;
        }

        // Check latest articles data
        $sql = "SELECT * FROM Ta2amolatAl7an WHERE toPublish = 1 ORDER BY publishDate DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute();
        $rowRecentTa2amol = $stmt->fetch();

        $articleDate = strtotime($rowRecentTa2amol["publishDate"]);
        $datediff = ($now - $articleDate) / (60 * 60 * 24);
        if ($datediff <= 30)
            $showRecentTa2amol = true;
        else {
            $showRecentTa2amol = false;
            $rowRecentTa2amol = null;
        }

        $sql = "SELECT * FROM TaqsArticles WHERE ToPublish = 1 ORDER BY PublishDate DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute();
        $rowRecentTaqs = $stmt->fetch();

        $articleDate = strtotime($rowRecentTaqs["PublishDate"]);
        $datediff = ($now - $articleDate) / (60 * 60 * 24);
        if ($datediff <= 30)
            $showRecentTaqs = true;
        else {
            $showRecentTaqs = false;
            $rowRecentTaqs = null;
        }

        $sql = "SELECT * FROM CopticLessons WHERE toPublish = 1 ORDER BY publishDate DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute();
        $rowRecentCoptic = $stmt->fetch();

        $articleDate = strtotime($rowRecentCoptic["publishDate"]);
        $datediff = ($now - $articleDate) / (60 * 60 * 24);
        if ($datediff <= 30)
            $showRecentCoptic = true;
        else {
            $showRecentCoptic = false;
            $rowRecentCoptic = null;
        }

        $sql = "SELECT * FROM Tari5Kenisa WHERE ToPublish = 1 ORDER BY PublishDate DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute();
        $rowRecentTari5 = $stmt->fetch();

        $articleDate = strtotime($rowRecentTari5["PublishDate"]);
        $datediff = ($now - $articleDate) / (60 * 60 * 24);
        if ($datediff <= 30)
            $showRecentTari5 = true;
        else {
            $showRecentTari5 = false;
            $rowRecentTari5 = null;
        }

        $sql = "SELECT * FROM BibleSummary WHERE toPublish = 1 ORDER BY publishDate DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute();
        $rowRecentBible = $stmt->fetch();

        $SummaryDate = strtotime($rowRecentBible["publishDate"]);
        $datediff = ($now - $SummaryDate) / (60 * 60 * 24);
        if ($datediff <= 30)
            $showRecentBible = true;
        else {
            $showRecentBible = false;
            $rowRecentBible = null;
        }

        $sql = "SELECT * FROM BibleCartoon WHERE toPublish = 1 ORDER BY publishDate DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute();
        $rowRecentCartoon = $stmt->fetch();

        $cartoonDate = strtotime($rowRecentCartoon["publishDate"]);
        $datediff = ($now - $cartoonDate) / (60 * 60 * 24);
        if ($datediff <= 30)
            $showRecentCartoon = true;
        else {
            $showRecentCartoon = false;
            $rowRecentCartoon = null;
        }

        $sql = "SELECT * FROM Wa3zat WHERE toPublish = 1 ORDER BY publishDate DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute();
        $rowRecentWa3zat = $stmt->fetch();

        $articleDate = strtotime($rowRecentWa3zat["publishDate"]);
        $datediff = ($now - $articleDate) / (60 * 60 * 24);
        if ($datediff <= 30)
            $showRecentWa3zat = true;
        else {
            $showRecentWa3zat = false;
            $rowRecentWa3zat = null;
        }

        $sql = "SELECT * FROM KotobWTa2amolat WHERE toPublish = 1 ORDER BY publishDate DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute();
        $rowRecentMola5as = $stmt->fetch();

        $articleDate = strtotime($rowRecentMola5as["publishDate"]);
        $datediff = ($now - $articleDate) / (60 * 60 * 24);
        if ($datediff <= 30)
            $showRecentMola5as = true;
        else {
            $showRecentMola5as = false;
            $rowRecentMola5as = null;
        }

        $sql = "SELECT * FROM Ma3lomat3amma WHERE toPublish = 1 ORDER BY publishDate DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute();
        $rowRecentGeneral = $stmt->fetch();

        $articleDate = strtotime($rowRecentGeneral["publishDate"]);
        $datediff = ($now - $articleDate) / (60 * 60 * 24);
        if ($datediff <= 30)
            $showRecentGeneral = true;
        else {
            $showRecentGeneral = false;
            $rowRecentGeneral = null;
        }

        $sql = "SELECT * FROM VerseWithExplanation ORDER BY publishDate DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute();
        $rowRecentVerse = $stmt->fetch();

        $articleDate = strtotime($rowRecentVerse["publishDate"]);
        $datediff = ($now - $articleDate) / (60 * 60 * 24);
        if ($datediff <= 30)
            $showRecentVerse = true;
        else {
            $rowRecentVerse = false;
            $showRecentVerse = null;
        }

        echo json_encode(
            [
                "showRecentLa7n" => $showRecentLa7n,
                "rowRecentLa7n" => $rowRecentLa7n,
                "showRecentTa2amol" => $showRecentTa2amol,
                "rowRecentTa2amol" => $rowRecentTa2amol,
                "showRecentTaqs" => $showRecentTaqs,
                "rowRecentTaqs" => $rowRecentTaqs,
                "showRecentCoptic" => $showRecentCoptic,
                "rowRecentCoptic" => $rowRecentCoptic,
                "showRecentTari5" => $showRecentTari5,
                "rowRecentTari5" => $rowRecentTari5,
                "showRecentCartoon" => $showRecentCartoon,
                "rowRecentCartoon" => $rowRecentCartoon,
                "showRecentWa3zat" => $showRecentWa3zat,
                "rowRecentWa3zat" => $rowRecentWa3zat,
                "showRecentMola5as" => $showRecentMola5as,
                "rowRecentMola5as" => $rowRecentMola5as,
                "showRecentGeneral" => $showRecentGeneral,
                "rowRecentGeneral" => $rowRecentGeneral,
                "showRecentVerse" => $showRecentVerse,
                "rowRecentVerse" => $rowRecentVerse,
                "showRecentBible" => $showRecentBible,
                "rowRecentBible" => $rowRecentBible
            ]
        );
    } catch (Exception $e) {
        die("DB error: " . $e->getMessage());
    }
}