<?php
/**
 * Dynamic Data API for Ta2amolat
 * Returns user-specific data and related content that shouldn't be cached in the main HTML.
 */

include_once $_SERVER['DOCUMENT_ROOT'] . '/api/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';

$db = connect();
header('Content-Type: application/json');

$ta2amolId = intval($_GET['id'] ?? 0);
$category = $_GET['category'] ?? '';

if ($ta2amolId <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid ID']);
    exit;
}

// 1. Check user liked status
$userId = SessionManager::getUserId();
$userLiked = false;
if ($userId) {
    // Get ArticleID first from Ta2amolatAl7an
    $stmt = $db->prepare("SELECT ArticleID FROM Ta2amolatAl7an WHERE Ta2amolID = ?");
    $stmt->execute([$ta2amolId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        $articleId = $row['ArticleID'];
        $check = $db->prepare("SELECT 1 FROM LikedArticles WHERE UserID = ? AND ArticleID = ?");
        $check->execute([$userId, $articleId]);
        if ($check->fetch()) {
            $userLiked = true;
        }
    }
}

// 2. Fetch related Ta2amolat
$relatedHtml = '';
if ($category) {
    $stmt = $db->prepare("SELECT * FROM Ta2amolatAl7an 
                          WHERE toPublish = 1 AND NOT Ta2amolID = ? AND Category = ? 
                          ORDER BY isRecommended DESC, publishDate DESC 
                          LIMIT 3");
    $stmt->execute([$ta2amolId, $category]);
    
    // We can't easily include cards/ta2amol-nav-entry.php because it uses echo.
    // Let's manually generate for now or use a buffer.
    while ($rowEntry = $stmt->fetch(PDO::FETCH_ASSOC)) {
        ob_start();
        $showLibBadge = false; // from context of ta2amol-navigation.php
        include $_SERVER['DOCUMENT_ROOT'] . "/cards/ta2amol-nav-entry.php";
        $relatedHtml .= ob_get_clean();
    }
}

echo json_encode([
    'status' => 'success',
    'userLiked' => $userLiked,
    'relatedHtml' => $relatedHtml,
    'category' => $category // Return back for confirmation
]);

