<?php
function checkNewArticles(
    $db,
    &$showRecentLa7n,
    &$rowRecentLa7n,
    &$showRecentTa2amol,
    &$rowRecentTa2amol,
    &$showRecentTaqs,
    &$rowRecentTaqs,
    &$showRecentCoptic,
    &$rowRecentCoptic,
    &$showRecentTari5,
    &$rowRecentTari5,
    &$showRecentCartoon,
    &$rowRecentCartoon,
    &$showRecentWa3zat,
    &$rowRecentWa3zat,
    &$showRecentMola5as,
    &$rowRecentMola5as,
    &$showRecentGeneral,
    &$rowRecentGeneral,
    &$showRecentVerse,
    &$rowRecentVerse,
    &$showRecentBible,
    &$rowRecentBible
) {
    /*** New articles ***/
    // Check latest la7n data
    $now = time();

    $sql = "SELECT * FROM Al7an WHERE toPublish = 1 ORDER BY publishDate DESC";
    $resultLa7nRecent = mysqli_query($db, $sql);
    $rowRecentLa7n = $resultLa7nRecent->fetch_assoc();
    $la7nDate = strtotime($rowRecentLa7n["publishDate"]);
    $datediff = ($now - $la7nDate) / (60 * 60 * 24);
    if ($datediff <= 30)
        $showRecentLa7n = true;
    else
        $showRecentLa7n = false;
    // Check latest articles data
    $sql = "SELECT * FROM Ta2amolatAl7an WHERE toPublish = 1 ORDER BY publishDate DESC";
    $resultTa2amolRecent = mysqli_query($db, $sql);
    $rowRecentTa2amol = $resultTa2amolRecent->fetch_assoc();
    $articleDate = strtotime($rowRecentTa2amol["publishDate"]);
    $datediff = ($now - $articleDate) / (60 * 60 * 24);
    if ($datediff <= 30)
        $showRecentTa2amol = true;
    else
        $showRecentTa2amol = false;

    $sql = "SELECT * FROM TaqsArticles WHERE ToPublish = 1 ORDER BY PublishDate DESC";
    $resultTaqsRecent = mysqli_query($db, $sql);
    $rowRecentTaqs = $resultTaqsRecent->fetch_assoc();
    $articleDate = strtotime($rowRecentTaqs["PublishDate"]);
    $datediff = ($now - $articleDate) / (60 * 60 * 24);
    if ($datediff <= 30)
        $showRecentTaqs = true;
    else
        $showRecentTaqs = false;

    $sql = "SELECT * FROM CopticLessons WHERE toPublish = 1 ORDER BY publishDate DESC";
    $resultCopticRecent = mysqli_query($db, $sql);
    $rowRecentCoptic = $resultCopticRecent->fetch_assoc();
    $articleDate = strtotime($rowRecentCoptic["publishDate"]);
    $datediff = ($now - $articleDate) / (60 * 60 * 24);
    if ($datediff <= 30)
        $showRecentCoptic = true;
    else
        $showRecentCoptic = false;

    $sql = "SELECT * FROM Tari5Kenisa WHERE ToPublish = 1 ORDER BY PublishDate DESC";
    $resultTari5Recent = mysqli_query($db, $sql);
    $rowRecentTari5 = $resultTari5Recent->fetch_assoc();
    $articleDate = strtotime($rowRecentTari5["PublishDate"]);
    $datediff = ($now - $articleDate) / (60 * 60 * 24);
    if ($datediff <= 30)
        $showRecentTari5 = true;
    else
        $showRecentTari5 = false;

    $sql = "SELECT * FROM BibleSummary WHERE toPublish = 1 ORDER BY publishDate DESC";
    $resultSummaryBible = mysqli_query($db, $sql);
    $rowRecentBible = $resultSummaryBible->fetch_assoc();
    $SummaryDate = strtotime($rowRecentBible["publishDate"]);
    $datediff = ($now - $SummaryDate) / (60 * 60 * 24);
    if ($datediff <= 30)
        $showRecentBible = true;
    else
        $showRecentBible = false;

    $sql = "SELECT * FROM BibleCartoon WHERE toPublish = 1 ORDER BY publishDate DESC";
    $resultCartoonRecent = mysqli_query($db, $sql);
    $rowRecentCartoon = $resultCartoonRecent->fetch_assoc();
    $cartoonDate = strtotime($rowRecentCartoon["publishDate"]);
    $datediff = ($now - $cartoonDate) / (60 * 60 * 24);
    if ($datediff <= 30)
        $showRecentCartoon = true;
    else
        $showRecentCartoon = false;

    $sql = "SELECT * FROM Wa3zat WHERE toPublish = 1 ORDER BY publishDate DESC";
    $resultWa3zatRecent = mysqli_query($db, $sql);
    $rowRecentWa3zat = $resultWa3zatRecent->fetch_assoc();
    $articleDate = strtotime($rowRecentWa3zat["publishDate"]);
    $datediff = ($now - $articleDate) / (60 * 60 * 24);
    if ($datediff <= 30)
        $showRecentWa3zat = true;
    else
        $showRecentWa3zat = false;

    $sql = "SELECT * FROM KotobWTa2amolat WHERE toPublish = 1 ORDER BY publishDate DESC";
    $resultArticlesMola5as = mysqli_query($db, $sql);
    $rowRecentMola5as = $resultArticlesMola5as->fetch_assoc();
    $articleDate = strtotime($rowRecentMola5as["publishDate"]);
    $datediff = ($now - $articleDate) / (60 * 60 * 24);
    if ($datediff <= 30)
        $showRecentMola5as = true;
    else
        $showRecentMola5as = false;

    $sql = "SELECT * FROM Ma3lomat3amma WHERE toPublish = 1 ORDER BY publishDate DESC";
    $resultGeneralRecent = mysqli_query($db, $sql);
    $rowRecentGeneral = $resultGeneralRecent->fetch_assoc();
    $articleDate = strtotime($rowRecentGeneral["publishDate"]);
    $datediff = ($now - $articleDate) / (60 * 60 * 24);
    if ($datediff <= 30)
        $showRecentGeneral = true;
    else
        $showRecentGeneral = false;

    $sql = "SELECT * FROM VerseWithExplanation ORDER BY publishDate DESC";
    $resultVerseRecent = mysqli_query($db, $sql);
    $rowRecentVerse = $resultVerseRecent->fetch_assoc();
    $articleDate = strtotime($rowRecentVerse["publishDate"]);
    $datediff = ($now - $articleDate) / (60 * 60 * 24);
    if ($datediff <= 30)
        $showRecentVerse = true;
    else
        $showRecentVerse = false;
}

function showRecentArticles(
    &$showRecentLa7n,
    &$rowRecentLa7n,
    &$showRecentTa2amol,
    &$rowRecentTa2amol,
    &$showRecentTaqs,
    &$rowRecentTaqs,
    &$showRecentCoptic,
    &$rowRecentCoptic,
    &$showRecentTari5,
    &$rowRecentTari5,
    &$showRecentCartoon,
    &$rowRecentCartoon,
    &$showRecentWa3zat,
    &$rowRecentWa3zat,
    &$showRecentMola5as,
    &$rowRecentMola5as,
    &$showRecentGeneral,
    &$rowRecentGeneral,
    &$showRecentVerse,
    &$rowRecentVerse,
    &$showRecentBible,
    &$rowRecentBible
) {
    if (
        $showRecentLa7n || $showRecentTa2amol || $showRecentTaqs || $showRecentCoptic
        || $showRecentTari5 || $showRecentCartoon || $showRecentWa3zat || $showRecentMola5as
        || $showRecentGeneral || $showRecentVerse || $showRecentBible
    ) {
        echo '
        <!-- New articles -->
        <section class="my-3">
            <h2 class="text-center">صفحات جديدة</h2>
            <div class="row row-cols-1 row-cols-md-3 gx-0 gy-3 card-group">';

        $showLibBadge = true;
        if ($showRecentLa7n == true) {
            $rowEntry = $rowRecentLa7n;
            require ($_SERVER['DOCUMENT_ROOT'] . "/cards/la7n-nav-entry.php");
        }
        if ($showRecentTa2amol == true) {
            $rowEntry = $rowRecentTa2amol;
            require ($_SERVER['DOCUMENT_ROOT'] . "/cards/ta2amol-nav-entry.php");
        }
        if ($showRecentTaqs == true) {
            $rowEntry = $rowRecentTaqs;
            require ($_SERVER['DOCUMENT_ROOT'] . "/cards/taqs-nav-entry.php");
        }
        if ($showRecentCoptic == true) {
            $rowEntry = $rowRecentCoptic;
            require ($_SERVER['DOCUMENT_ROOT'] . "/cards/coptic-nav-entry.php");
        }
        if ($showRecentTari5 == true) {
            $rowEntry = $rowRecentTari5;
            require ($_SERVER['DOCUMENT_ROOT'] . "/cards/tari5-nav-entry.php");
        }
        if ($showRecentBible == true) {
            $rowEntry = $rowRecentBible;
            require ($_SERVER['DOCUMENT_ROOT'] . "/cards/Bible-nav-entry.php");
        }
        if ($showRecentVerse == true) {
            $rowEntry = $rowRecentVerse;
            require ($_SERVER['DOCUMENT_ROOT'] . "/cards/verse-nav-entry.php");
        }
        if ($showRecentCartoon == true) {
            $rowEntry = $rowRecentCartoon;
            require ($_SERVER['DOCUMENT_ROOT'] . "/cards/cartoon-nav-entry.php");
        }
        if ($showRecentWa3zat == true) {
            $rowEntry = $rowRecentWa3zat;
            require ($_SERVER['DOCUMENT_ROOT'] . "/cards/wa3za-nav-entry.php");
        }
        if ($showRecentMola5as == true) {
            $rowEntry = $rowRecentMola5as;
            require ($_SERVER['DOCUMENT_ROOT'] . "/cards/mola5as-nav-entry.php");
        }
        if ($showRecentGeneral == true) {
            $rowEntry = $rowRecentGeneral;
            require ($_SERVER['DOCUMENT_ROOT'] . "/cards/general-nav-entry.php");
        }

        echo '
        </div>
        </section>';

    }
}
?>