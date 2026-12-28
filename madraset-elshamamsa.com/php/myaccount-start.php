<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';

if ($userLoggedIn == 0) {
    if (!headers_sent()) {
        header('X-Debug-MyAccount-Redirect-Reason: userLoggedIn_is_0');
    }
    header("Location: https://madraset-elshamamsa.com/login.php");
    exit;
}

// Get user ID from session
$id = SessionManager::getUserId();
if (!$id) {
    if (!headers_sent()) {
        header('X-Debug-MyAccount-Redirect-Reason: session_getUserId_failed');
    }
    header("Location: https://madraset-elshamamsa.com/login.php");
    exit;
}

// Database authentication file
include ($_SERVER['DOCUMENT_ROOT'] . "/php/Config.php");

// Al7an reading and initialization
$sql = 'SELECT Al7an.La7nID, Al7an.La7nTitle, Al7an.Monasba, Al7an.SubCategory, Al7an.URL
    FROM Al7an
    INNER JOIN LikedAl7an ON LikedAl7an.UserID=? AND Al7an.La7nID = LikedAl7an.La7nID
    ORDER BY Al7an.Monasba';
$sqlParams = [$id];

$resultAl7an = db_query($db, $sql, $sqlParams);
$nbAl7anLiked = 0;
if ($resultAl7an->num_rows > 0) {
    $nbAl7anLiked = $resultAl7an->num_rows;
}

$sql = 'SELECT * FROM LearntAl7an WHERE UserID=?';
$sqlParams = [$id];

$resultLearntAl7an = db_query($db, $sql, $sqlParams);
$nbAl7anLearnt = 0;
if ($resultLearntAl7an->num_rows > 0) {
    $nbAl7anLearnt = $resultLearntAl7an->num_rows;
}

// Ta2amolat reading and initialization
$sql = 'SELECT Ta2amolatAl7an.Ta2amolTitle, Ta2amolatAl7an.Category, Ta2amolatAl7an.URL
    FROM Ta2amolatAl7an
    INNER JOIN LikedArticles ON LikedArticles.UserID=? AND Ta2amolatAl7an.ArticleID = LikedArticles.ArticleID
    ORDER BY Ta2amolatAl7an.Category';
$sqlParams = [$id];

$resultTa2amolat = db_query($db, $sql, $sqlParams);
$nbTa2amolatLiked = 0;
if ($resultTa2amolat->num_rows > 0) {
    $nbTa2amolatLiked = $resultTa2amolat->num_rows;
}

// Taqs reading and initialization
$sql = 'SELECT TaqsArticles.Title, TaqsArticles.Category, TaqsArticles.URL
    FROM TaqsArticles
    INNER JOIN LikedArticles ON LikedArticles.UserID=? AND TaqsArticles.ArticleID = LikedArticles.ArticleID
    ORDER BY TaqsArticles.Category';
$sqlParams = [$id];

$resultTaqs = db_query($db, $sql, $sqlParams);
$nbTaqsLiked = 0;
if ($resultTaqs->num_rows > 0) {
    $nbTaqsLiked = $resultTaqs->num_rows;
}

// Coptic reading and initialization
$sql = 'SELECT CopticLessons.DarsTitle, CopticLessons.DifficultyLevel, CopticLessons.URL
    FROM CopticLessons
    INNER JOIN LikedArticles ON LikedArticles.UserID=? AND CopticLessons.ArticleID = LikedArticles.ArticleID
    ORDER BY CopticLessons.DifficultyLevel';
$sqlParams = [$id];

$resultCoptic = db_query($db, $sql, $sqlParams);
$nbCopticLiked = 0;
if ($resultCoptic->num_rows > 0) {
    $nbCopticLiked = $resultCoptic->num_rows;
}

$sql = 'SELECT * FROM LearntCopticLessons WHERE UserID=?';
$sqlParams = [$id];

$resultLearntCoptic = db_query($db, $sql, $sqlParams);
$nbCopticLearnt = 0;
if ($resultLearntCoptic->num_rows > 0) {
    $nbCopticLearnt = $resultLearntCoptic->num_rows;
}

// Tari5 reading and initialization
$sql = 'SELECT Tari5Kenisa.Title, Tari5Kenisa.Category, Tari5Kenisa.URL
    FROM Tari5Kenisa
    INNER JOIN LikedArticles ON LikedArticles.UserID=? AND Tari5Kenisa.ArticleID = LikedArticles.ArticleID
    ORDER BY Tari5Kenisa.Category';
$sqlParams = [$id];

$resultTari5 = db_query($db, $sql, $sqlParams);
$nbTari5Liked = 0;
if ($resultTari5->num_rows > 0) {
    $nbTari5Liked = $resultTari5->num_rows;
}

// Bible reading and initialization
$sql = 'SELECT BibleSummary.Title, BibleSummary.Category, BibleSummary.URL
    FROM BibleSummary
    INNER JOIN LikedArticles ON LikedArticles.UserID=? AND BibleSummary.ArticleID = LikedArticles.ArticleID
    ORDER BY BibleSummary.Category';
$sqlParams = [$id];

$resultBible = db_query($db, $sql, $sqlParams);
$nbBibleLiked = 0;
if ($resultBible->num_rows > 0) {
    $nbBibleLiked = $resultBible->num_rows;
}

// Verse reading and initialization
$sql = 'SELECT VerseWithExplanation.Aya, VerseWithExplanation.Shahed, VerseWithExplanation.ID
    FROM VerseWithExplanation
    INNER JOIN LikedVerses ON LikedVerses.UserID=? AND VerseWithExplanation.ID = LikedVerses.VerseID
    ORDER BY VerseWithExplanation.Shahed';
$sqlParams = [$id];

$resultVerse = db_query($db, $sql, $sqlParams);
$nbVerseLiked = 0;
if ($resultVerse->num_rows > 0) {
    $nbVerseLiked = $resultVerse->num_rows;
}

// Cartoon reading and initialization
$sql = 'SELECT BibleCartoon.CartoonTitle, BibleCartoon.Shahed, BibleCartoon.URL, BibleCartoon.bibleOrder
    FROM BibleCartoon
    INNER JOIN LikedCartoon ON LikedCartoon.UserID=? AND BibleCartoon.CartoonID = LikedCartoon.CartoonID
    ORDER BY BibleCartoon.bibleOrder';
$sqlParams = [$id];

$resultCartoon = db_query($db, $sql, $sqlParams);
$nbCartoonLiked = 0;
if ($resultCartoon->num_rows > 0) {
    $nbCartoonLiked = $resultCartoon->num_rows;
}

// Wa3zat reading and initialization
$sql = 'SELECT Wa3zat.Wa3zaTitle, Wa3zat.Wa3ez, Wa3zat.URL
    FROM Wa3zat
    INNER JOIN LikedWa3zat ON LikedWa3zat.UserID=? AND Wa3zat.Wa3zaID = LikedWa3zat.Wa3zaID
    ORDER BY Wa3zat.Wa3ez';
$sqlParams = [$id];

$resultWa3zat = db_query($db, $sql, $sqlParams);
$nbWa3zatLiked = 0;
if ($resultWa3zat->num_rows > 0) {
    $nbWa3zatLiked = $resultWa3zat->num_rows;
}

// Kotob reading and initialization
$sql = 'SELECT KotobWTa2amolat.KetabTitle, KotobWTa2amolat.Category, KotobWTa2amolat.URL
    FROM KotobWTa2amolat
    INNER JOIN LikedArticles ON LikedArticles.UserID=? AND KotobWTa2amolat.ArticleID = LikedArticles.ArticleID
    ORDER BY KotobWTa2amolat.Category';
$sqlParams = [$id];

$resultKotob = db_query($db, $sql, $sqlParams);
$nbKotobLiked = 0;
if ($resultKotob->num_rows > 0) {
    $nbKotobLiked = $resultKotob->num_rows;
}

// Ma3lomat reading and initialization
$sql = 'SELECT Ma3lomat3amma.Ma3lomaTitle, Ma3lomat3amma.Category, Ma3lomat3amma.URL
    FROM Ma3lomat3amma
    INNER JOIN LikedArticles ON LikedArticles.UserID=? AND Ma3lomat3amma.ArticleID = LikedArticles.ArticleID
    ORDER BY Ma3lomat3amma.Category';
$sqlParams = [$id];

$resultMa3lomat = db_query($db, $sql, $sqlParams);
$nbMa3lomatLiked = 0;
if ($resultMa3lomat->num_rows > 0) {
    $nbMa3lomatLiked = $resultMa3lomat->num_rows;
}

$sql = 'SELECT * FROM QuestionsAnswers WHERE UserID = ?';
$sqlParams = [$id];
$resultQuestions = db_query($db, $sql, $sqlParams);
$rowQuestion = mysqli_fetch_array($resultQuestions, MYSQLI_ASSOC);
$countAnswersOfUSer = $rowQuestion['NumberCorrect'];

// Quotes reading and initialization
$sql = 'SELECT AqwalAba2.QuoteText, AqwalAba2.Author, AqwalAba2.URL
    FROM AqwalAba2
    INNER JOIN LikedQuotes ON LikedQuotes.UserID=? AND AqwalAba2.QuoteID = LikedQuotes.QuoteID
    ORDER BY AqwalAba2.Author';
$sqlParams = [$id];

$resultQuotes = db_query($db, $sql, $sqlParams);
$nbQuotesLiked = 0;
if ($resultQuotes->num_rows > 0) {
    $nbQuotesLiked = $resultQuotes->num_rows;
}

// Seneksar reading and initialization
$sql = 'SELECT Seneksar.DateMilady, Seneksar.DateEbty, Seneksar.Qedisin, Seneksar.ID
    FROM Seneksar
    INNER JOIN LikedSeneksar ON LikedSeneksar.UserID=? AND Seneksar.ID = LikedSeneksar.SeneksarID
    ORDER BY Seneksar.DateMilady DESC';
$sqlParams = [$id];

$resultSeneksar = db_query($db, $sql, $sqlParams);
$nbSeneksarLiked = 0;
if ($resultSeneksar->num_rows > 0) {
    $nbSeneksarLiked = $resultSeneksar->num_rows;
}

/* User information */
$sql = 'SELECT * FROM BasicInfo WHERE UserID = ?';
$sqlParams = [$id];
$result = db_query($db, $sql, $sqlParams);
$rowUser = mysqli_fetch_array($result, MYSQLI_ASSOC);

/* User grades */
$sql = 'SELECT * FROM Grades WHERE UserID = ? ORDER BY Sana DESC';
$sqlParams = [$id];
$resultGrades = db_query($db, $sql, $sqlParams);
$countGrades = mysqli_num_rows($resultGrades);

// Close connection to DB
mysqli_close($db);
?>