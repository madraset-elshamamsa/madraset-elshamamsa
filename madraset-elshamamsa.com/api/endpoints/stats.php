<?php
/**
 * Unified Stats API: Handles likes, shares, and views across all content types.
 * Supports separate JSON columns for social stats and view counters.
 */

include_once $_SERVER['DOCUMENT_ROOT'] . '/api/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';

$db = connect();

header('Content-Type: application/json');

$typeMapping = [
    'seneksar' => ['table' => 'Seneksar', 'main_pk' => 'ID', 'social_col' => 'seneksarSocial', 'views_col' => 'seneksarCounters', 'liked_table' => 'LikedSeneksar', 'id_col' => 'SeneksarID'],
    'taqs'     => ['table' => 'TaqsArticles', 'main_pk' => 'ID', 'social_col' => 'Social', 'views_col' => 'Counters', 'liked_table' => 'LikedArticles', 'id_col' => 'ArticleID', 'ref_col' => 'ArticleID'],
    'tari5'    => ['table' => 'Tari5Kenisa', 'main_pk' => 'ID', 'social_col' => 'Social', 'views_col' => 'Counters', 'liked_table' => 'LikedArticles', 'id_col' => 'ArticleID', 'ref_col' => 'ArticleID'],
    'la7n'     => ['table' => 'Al7an', 'main_pk' => 'La7nID', 'social_col' => 'la7nSocial', 'views_col' => null, 'liked_table' => 'LikedAl7an', 'id_col' => 'La7nID'],
    'verses'   => ['table' => 'VerseWithExplanation', 'main_pk' => 'ID', 'social_col' => 'Social', 'views_col' => null, 'liked_table' => 'LikedVerses', 'id_col' => 'VerseID'],
    'wa3za'    => ['table' => 'Wa3zat', 'main_pk' => 'Wa3zaID', 'social_col' => 'wa3zaSocial', 'views_col' => 'wa3zaCounters', 'liked_table' => 'LikedWa3zat', 'id_col' => 'Wa3zaID'],
    'cartoon'  => ['table' => 'BibleCartoon', 'main_pk' => 'CartoonID', 'social_col' => 'SocialCounters', 'views_col' => 'cartoonCounters', 'liked_table' => 'LikedCartoon', 'id_col' => 'CartoonID'],
    'ma3lomat3amma' => ['table' => 'Ma3lomat3amma', 'main_pk' => 'Ma3lomaID', 'social_col' => 'ma3lomaSocial', 'views_col' => 'ma3lomaCounters', 'liked_table' => 'LikedArticles', 'id_col' => 'ArticleID', 'ref_col' => 'ArticleID'],
    'quote'    => ['table' => 'AqwalAba2', 'main_pk' => 'QuoteID', 'social_col' => 'Social', 'views_col' => 'Counters', 'liked_table' => 'LikedQuotes', 'id_col' => 'QuoteID'],
    'bible'    => ['table' => 'BibleSummary', 'main_pk' => 'ID', 'social_col' => 'Social', 'views_col' => 'Counters', 'liked_table' => 'LikedArticles', 'id_col' => 'ArticleID', 'ref_col' => 'ArticleID'],
    'coptic'   => ['table' => 'CopticLessons', 'main_pk' => 'DarsID', 'social_col' => 'SocialCounters', 'views_col' => 'darsCounters', 'liked_table' => 'LikedArticles', 'id_col' => 'ArticleID', 'ref_col' => 'ArticleID'],
    'books'    => ['table' => 'KotobWTa2amolat', 'main_pk' => 'KetabID', 'social_col' => 'ketabSocial', 'views_col' => 'ketabCounters', 'liked_table' => 'LikedArticles', 'id_col' => 'ArticleID', 'ref_col' => 'ArticleID'],
    'ta2amol'  => ['table' => 'Ta2amolatAl7an', 'main_pk' => 'Ta2amolID', 'social_col' => 'ta2amolSocial', 'views_col' => 'ta2amolCounters', 'liked_table' => 'LikedArticles', 'id_col' => 'ArticleID', 'ref_col' => 'ArticleID'],
];

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        handleGet($db, $typeMapping);
        break;
    case 'POST':
        handlePost($db, $typeMapping);
        break;
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method Not Allowed']);
        break;
}

function handleGet($db, $typeMapping) {
    $type = $_GET['type'] ?? '';
    $id = intval($_GET['id'] ?? 0);

    if (!isset($typeMapping[$type]) || $id <= 0) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid type or ID']);
        return;
    }

    $map = $typeMapping[$type];
    $pk = $map['main_pk'] ?? 'ID';
    $cols = [$pk . " as main_id"];
    if (!empty($map['social_col'])) {
        $cols[] = $map['social_col'] . " as social";
    }
    if (!empty($map['views_col']) && $map['views_col'] !== $map['social_col']) {
        $cols[] = $map['views_col'] . " as counters";
    }
    if (!empty($map['ref_col']) && $map['ref_col'] !== $pk) {
        $cols[] = $map['ref_col'] . " as ref_id";
    }

    $stmt = $db->prepare("SELECT " . implode(", ", $cols) . " FROM " . $map['table'] . " WHERE " . $pk . " = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        http_response_code(404);
        echo json_encode(['error' => 'Content not found']);
        return;
    }

    $social = !empty($row['social']) ? (json_decode($row['social'], true) ?: []) : [];
    
    if (!empty($map['views_col'])) {
        $counters = ($map['views_col'] === $map['social_col']) ? $social : (json_decode($row['counters'] ?? '{}', true) ?: []);
    } else {
        $counters = [];
    }

    $stats = [
        'nbLikes' => intval($social['nbLikes'] ?? 0),
        'nbFb' => intval($social['nbFb'] ?? 0),
        'nbTwitter' => intval($social['nbTwitter'] ?? 0),
        'nbWhatsapp' => intval($social['nbWhatsapp'] ?? 0),
        'nbViews' => intval($counters['nbViews'] ?? 0),
        'nbListens' => intval($counters['nbListens'] ?? 0),
        'nbDownload' => intval($social['nbDownload'] ?? 0),
        'userLiked' => false
    ];

    // Check if current user liked this
    $userId = SessionManager::getUserId();
    if ($userId && !empty($map['liked_table'])) {
        $refIdValue = $row['ref_id'] ?? $row['main_id'] ?? $id;
        $check = $db->prepare("SELECT 1 FROM " . $map['liked_table'] . " WHERE UserID = ? AND " . $map['id_col'] . " = ?");
        $check->execute([$userId, $refIdValue]);
        if ($check->fetch()) {
            $stats['userLiked'] = true;
        }
    }

    echo json_encode($stats);
}

function handlePost($db, $typeMapping) {
    $input = json_decode(file_get_contents('php://input'), true);
    $type = $input['type'] ?? '';
    $id = intval($input['id'] ?? 0);
    $action = $input['action'] ?? ''; // like, share, view, listen
    $detail = $input['detail'] ?? ''; // fb, tw, wh (for share)

    if (!isset($typeMapping[$type]) || $id <= 0) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid type or ID']);
        return;
    }

    $map = $typeMapping[$type];
    $pk = $map['main_pk'] ?? 'ID';
    $userId = SessionManager::getUserId();

    // Fetch current state
    $cols = [$pk . " as main_id"];
    if (!empty($map['social_col'])) {
        $cols[] = $map['social_col'] . " as social";
    }
    if (!empty($map['views_col']) && $map['views_col'] !== $map['social_col']) {
        $cols[] = $map['views_col'] . " as counters";
    }
    if (!empty($map['ref_col']) && $map['ref_col'] !== $pk) {
        $cols[] = $map['ref_col'] . " as ref_id";
    }

    $stmt = $db->prepare("SELECT " . implode(", ", $cols) . " FROM " . $map['table'] . " WHERE " . $pk . " = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$row) {
        http_response_code(404);
        echo json_encode(['error' => 'Content not found']);
        return;
    }
    
    $social = !empty($row['social']) ? (json_decode($row['social'], true) ?: []) : [];
    
    if (!empty($map['views_col'])) {
        $counters = ($map['views_col'] === $map['social_col']) ? $social : (json_decode($row['counters'] ?? '{}', true) ?: []);
    } else {
        $counters = [];
    }

    $refIdValue = $row['ref_id'] ?? $row['main_id'] ?? $id;

    $response = ['status' => 'success'];

    if ($action === 'like' && !empty($map['social_col'])) {
        if (!$userId) {
            echo json_encode(['status' => 'unauthorized', 'message' => 'Login required to like']);
            return;
        }
        $toLike = $input['toLike'] ?? 1;

        if ($toLike) {
            $check = $db->prepare("SELECT 1 FROM " . $map['liked_table'] . " WHERE UserID = ? AND " . $map['id_col'] . " = ?");
            $check->execute([$userId, $refIdValue]);
            if (!$check->fetch()) {
                $db->prepare("INSERT INTO " . $map['liked_table'] . " (UserID, " . $map['id_col'] . ") VALUES (?, ?)")->execute([$userId, $refIdValue]);
                $social['nbLikes'] = ($social['nbLikes'] ?? 0) + 1;
            }
            $response['code'] = 1;
        } else {
            $db->prepare("DELETE FROM " . $map['liked_table'] . " WHERE UserID = ? AND " . $map['id_col'] . " = ?")->execute([$userId, $refIdValue]);
            $social['nbLikes'] = max(0, ($social['nbLikes'] ?? 0) - 1);
            $response['code'] = 2;
        }
    } else {
        // Rate limiting for views and shares via cookies (24-hour window)
        if ($action === 'share') {
            $cookieAction = "sh_" . $detail;
        } elseif ($action === 'listen') {
            $cookieAction = "ls";
        } else {
            $cookieAction = "vw";
        }
        $cookieName = "ms_" . $type . "_" . $id . "_" . $cookieAction;
        $canIncrement = !isset($_COOKIE[$cookieName]);

        if ($canIncrement) {
             // Record interaction in cookie
            setcookie($cookieName, "1", time() + 86400, "/");

            if ($action === 'share' && !empty($map['social_col'])) {
                $key = 'nb' . ucfirst($detail);
                $social[$key] = ($social[$key] ?? 0) + 1;
            } elseif ($action === 'view' && !empty($map['views_col'])) {
                $counters['nbViews'] = ($counters['nbViews'] ?? 0) + 1;
                if ($map['social_col'] === $map['views_col']) {
                    $social['nbViews'] = $counters['nbViews'];
                }
            } elseif ($action === 'listen' && !empty($map['views_col'])) {
                $counters['nbListens'] = ($counters['nbListens'] ?? 0) + 1;
                if ($map['social_col'] === $map['views_col']) {
                    $social['nbListens'] = $counters['nbListens'];
                }
            }
        } else {
            $response['rate_limited'] = true;
        }
    }

    // Update DB
    if (!empty($map['social_col'])) {
        $db->prepare("UPDATE " . $map['table'] . " SET " . $map['social_col'] . " = ? WHERE " . $pk . " = ?")->execute([json_encode($social), $id]);
    }
    if (!empty($map['views_col']) && $map['views_col'] !== $map['social_col']) {
        $db->prepare("UPDATE " . $map['table'] . " SET " . $map['views_col'] . " = ? WHERE " . $pk . " = ?")->execute([json_encode($counters), $id]);
    }

    $response['stats'] = [
        'nbLikes' => intval($social['nbLikes'] ?? 0),
        'nbFb' => intval($social['nbFb'] ?? 0),
        'nbTwitter' => intval($social['nbTwitter'] ?? 0),
        'nbWhatsapp' => intval($social['nbWhatsapp'] ?? 0),
        'nbViews' => intval($counters['nbViews'] ?? 0),
        'nbListens' => intval($counters['nbListens'] ?? 0),
        'nbDownload' => intval($social['nbDownload'] ?? 0)
    ];
    echo json_encode($response);
}
