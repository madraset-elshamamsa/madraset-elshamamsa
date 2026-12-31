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
require_once $_SERVER['DOCUMENT_ROOT'] . '/common/unread-suggestions.php';
$suggestions = unread_for_article($db, 'ta2amol', $ta2amolId);
ob_start();
if (!isset($_GET['unread'])) {
    // Pages cached before the unread suggestions have their own card group and no script for them.
    unread_print_cards($suggestions['card'], array_slice($suggestions['near'], 0, 3));
} elseif ($suggestions['near'] || $suggestions['other']) {
    unread_render($suggestions, 3, 'card-group mb-3');
}
$relatedHtml = ob_get_clean();

echo json_encode([
    'status' => 'success',
    'userLiked' => $userLiked,
    'relatedHtml' => $relatedHtml,
    'category' => $category // Return back for confirmation
]);

