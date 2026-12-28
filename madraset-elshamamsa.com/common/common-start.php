<?php
if (isset($skipCookie) && $skipCookie) {
    // Prevent PHP from sending "Cache-Control: no-store" if a session is somehow started
    if (!headers_sent()) {
        session_cache_limiter(''); // Completely disable PHP's default cache headers
        header_remove('Pragma');
        header_remove('Expires');
        header_remove('Cache-Control');
        header('Vary: Accept-Encoding'); // Ensure we don't vary by Cookie
    }
}

// only allow resources from the same origin/domain
$csp = "default-src 'self' https://assets.madraset-elshamamsa.com; ";

$csp .= "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.datatables.net https://code.jquery.com https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://cdn.onesignal.com https://assets.madraset-elshamamsa.com https://madraset-elshamamsa.com http://localhost:5173 https://static.cloudflareinsights.com https://api.onesignal.com https://www.google-analytics.com https://connect.facebook.net https://www.googletagmanager.com https://challenges.cloudflare.com http://cdn.datatables.net https://w.soundcloud.com; ";
$csp .= "style-src 'self' 'unsafe-inline' https://cdn.datatables.net https://use.fontawesome.com https://cdn.jsdelivr.net https://fonts.googleapis.com https://assets.madraset-elshamamsa.com https://onesignal.com http://cdn.datatables.net; ";
$csp .= "img-src 'self' data: https://madraset-elshamamsa.com https://assets.madraset-elshamamsa.com https://onesignal.com https://www.googletagmanager.com https://*.google-analytics.com https://*.analytics.google.com; ";
$csp .= "font-src 'self' https://use.fontawesome.com https://fonts.gstatic.com https://assets.madraset-elshamamsa.com https://madraset-elshamamsa.com; ";
$csp .= "connect-src 'self' https://madraset-elshamamsa.com https://assets.madraset-elshamamsa.com https://onesignal.com http://localhost:5173 ws://localhost:5173 https://www.google-analytics.com https://*.google-analytics.com https://*.analytics.google.com https://*.googletagmanager.com https://api.onesignal.com https://ibyn6j0rv7-dsn.algolia.net https://ibyn6j0rv7-1.algolianet.com https://ibyn6j0rv7-2.algolianet.com https://ibyn6j0rv7-3.algolianet.com https://insights.algolia.io https://cdn.onesignal.com https://challenges.cloudflare.com https://connect.facebook.net; ";
$csp .= "frame-src 'self' https://www.youtube.com https://sketchfab.com https://challenges.cloudflare.com https://www.youtube-nocookie.com/ https://w.soundcloud.com; ";
$csp .= "manifest-src 'self' https://madraset-elshamamsa.com; ";

if (!headers_sent()) {
    header("Content-Security-Policy: " . $csp);
}

// Database configuration
include $_SERVER['DOCUMENT_ROOT'] . "/php/Config.php";

// Session management and security helpers
require_once $_SERVER['DOCUMENT_ROOT'] . "/php/security_helpers/db.php";
require_once $_SERVER['DOCUMENT_ROOT'] . "/php/security_helpers/SessionManager.php";
require_once $_SERVER['DOCUMENT_ROOT'] . "/php/security_helpers/security.php";
require_once $_SERVER['DOCUMENT_ROOT'] . "/php/security_helpers/csrf.php";

// Initialize sessions (native PHP) for CSRF (Skip if $skipCookie is true for SSG/Caching)
if (!isset($skipCookie) || !$skipCookie) {
    CSRF::init();
}

$userLoggedIn = 0;
$row = null;

// Use session-based auth only (Skip if $skipCookie is true for SSG/Caching)
if (!isset($skipCookie) || !$skipCookie) {
    $session = SessionManager::validateSession();
    // Debug info
    if (!headers_sent()) {
        header('X-Debug-Session-Check: 1');
        header('X-Debug-Cookie-ID: ' . (isset($_COOKIE['session_id']) ? 'found' : 'missing'));
        header('X-Debug-Session-Valid: ' . ($session ? 'yes' : 'no'));
    }
} else {
    $session = false;
    if (!headers_sent()) {
        header('X-Debug-Session-Check: skipped');
    }
}

if ($session) {
    $userLoggedIn = 1;
    $db_pdo = db();
    $row = $db_pdo->selectOne(
        "SELECT FirstName, LastName, Mail, ImagePath FROM BasicInfo WHERE UserID = ?",
        [$session['user_id']]
    );
}

// More debug
if (!headers_sent()) {
    header('X-Debug-Logged-In: ' . ($userLoggedIn ? 'yes' : 'no'));
}

$todayDate = date('Y-m-d');
$sql = 'SELECT * FROM SocialMediaPosts WHERE ? >= FromDate AND ? <= ToDate';
$sqlParams = [$todayDate, $todayDate];
$resultSocial = db_query($db, $sql, $sqlParams);
$countSocial = mysqli_num_rows($resultSocial);
if ($countSocial > 0) {
    $rowSocial = mysqli_fetch_array($resultSocial, MYSQLI_ASSOC);
    $articleIdForSocial = $rowSocial['ArticleID'];

    $socialDbName = "";
    $socialBgName = "";
    $socialBadgeText = "";
    $socialMessage = "";

    if ($rowSocial['Library'] == "Ma3lomat3amma" && $articleIdForSocial != 0) {
        $socialDbName = "Ma3lomat3amma";
        $socialIdColumnName = "Ma3lomaID";
    } else if ($rowSocial['Library'] == "KotobWTa2amolat" && $articleIdForSocial != 0) {
        $socialDbName = "KotobWTa2amolat";
        $socialIdColumnName = "KetabID";
    } else if ($rowSocial['Library'] == "Seneksar" && $articleIdForSocial != 0) {
        $socialDbName = "Seneksar";
        $socialIdColumnName = "ID";
    } else if ($rowSocial['Library'] == "Wa3za" && $articleIdForSocial != 0) {
        $socialDbName = "Wa3zat";
        $socialIdColumnName = "Wa3zaID";
    } else if ($rowSocial['Library'] == "La7n" && $articleIdForSocial != 0) {
        $socialDbName = "Al7an";
        $socialIdColumnName = "La7nID";
    } else if ($rowSocial['Library'] == "Cartoon" && $articleIdForSocial != 0) {
        $socialDbName = "BibleCartoon";
        $socialIdColumnName = "CartoonID";
    } else if ($rowSocial['Library'] == "Ta2amol" && $articleIdForSocial != 0) {
        $socialDbName = "Ta2amolatAl7an";
        $socialIdColumnName = "Ta2amolID";
    } else if ($rowSocial['Library'] == "A3iad" && $articleIdForSocial != 0) {
        $socialDbName = "A3iad";
        $socialIdColumnName = "ArticleID";
    } else if ($rowSocial['Library'] == "Verse" && $articleIdForSocial != 0) {
        $socialDbName = "VerseWithExplanation";
        $socialIdColumnName = "ID";
    } else if ($rowSocial['Library'] == "BibleSummary" && $articleIdForSocial != 0) {
        $socialDbName = "BibleSummary";
        $socialIdColumnName = "ID";
    } else if ($rowSocial['Library'] == "Tari5" && $articleIdForSocial != 0) {
        $socialDbName = "Tari5Kenisa";
        $socialIdColumnName = "ID";
    } else if ($rowSocial['Library'] == "Taqs" && $articleIdForSocial != 0) {
        $socialDbName = "TaqsArticles";
        $socialIdColumnName = "ID";
    }

    if ($socialDbName != "") {
        // Table and column names come from the fixed list above; only the ID is a value.
        $sql = "SELECT * FROM " . $socialDbName . " WHERE " . $socialIdColumnName . " = ?";
        $resultSocialDetail = db_query($db, $sql, [$articleIdForSocial]);
        $rowSocialDetail = mysqli_fetch_array($resultSocialDetail, MYSQLI_ASSOC);
    }

    if ($rowSocial['Library'] == "Ma3lomat3amma") {
        $socialBgName = "ma3loma";
        $socialBadgeText = "معلومة";
        if ($articleIdForSocial != 0) {
            $socialMessage = '<a href = "' . $rowSocialDetail['URL'] . '">' . $rowSocialDetail['Ma3lomaTitle'] . '</a>
                - ' . $rowSocial['Comment'];
        } else {
            $socialMessage = $rowSocial['Comment'];
        }
    } else if ($rowSocial['Library'] == "KotobWTa2amolat") {
        $socialBgName = "ketab";
        $socialBadgeText = "كتاب";
        if ($articleIdForSocial != 0) {
            $socialMessage = '<a href = "' . $rowSocialDetail['URL'] . '">' . $rowSocialDetail['KetabTitle'] . '</a>
                - ' . $rowSocial['Comment'];
        } else {
            $socialMessage = $rowSocial['Comment'];
        }
    } else if ($rowSocial['Library'] == "Seneksar") {
        $socialBgName = "tari5";
        $socialBadgeText = "سنكسار";

        if ($articleIdForSocial != 0) {
            $dateSeneksar = explode("-", $rowSocial['MainDay']);
            $socialSeneksarObject = json_decode($rowSocialDetail["Qedisin"]);
            $socialSaintsArray = $socialSeneksarObject->{'Saints'};
            $currentSaint = $socialSaintsArray[0];

            $socialMessage = '<a href = "https://madraset-elshamamsa.com/Seneksar.php?m=' . $dateSeneksar[1] . '&d=' . $dateSeneksar[2] .
                '">' . $currentSaint->{'Title'} . '</a>
                - ' . $rowSocial['Comment'];
        } else {
            $socialMessage = $rowSocial['Comment'];
        }
    } else if ($rowSocial['Library'] == "Wa3za") {
        $socialBgName = "wa3za";
        $socialBadgeText = "وعظة";
        if ($articleIdForSocial != 0) {
            $socialMessage = '<a href = "' . $rowSocialDetail['URL'] . '">' . $rowSocialDetail['Wa3zaTitle'] . '</a>
                - ' . $rowSocial['Comment'];
        } else {
            $socialMessage = $rowSocial['Comment'];
        }
    } else if ($rowSocial['Library'] == "La7n") {
        $socialBgName = "la7n";
        $socialBadgeText = "لحن";
        if ($articleIdForSocial != 0) {
            $socialMessage = '<a href = "' . $rowSocialDetail['URL'] . '">' . $rowSocialDetail['La7nTitle'] . '</a>
                - ' . $rowSocial['Comment'];
        } else {
            $socialMessage = $rowSocial['Comment'];
        }
    } else if ($rowSocial['Library'] == "Cartoon") {
        $socialBgName = "cartoon";
        $socialBadgeText = "كارتون";
        if ($articleIdForSocial != 0) {
            $socialMessage = '<a href = "' . $rowSocialDetail['URL'] . '">' . $rowSocialDetail['CartoonTitle'] . '</a>
                - ' . $rowSocial['Comment'];
        } else {
            $socialMessage = $rowSocial['Comment'];
        }
    } else if ($rowSocial['Library'] == "Ta2amol") {
        $socialBgName = "ta2amol";
        $socialBadgeText = "تأمل";
        if ($articleIdForSocial != 0) {
            $socialMessage = '<a href = "' . $rowSocialDetail['URL'] . '">' . $rowSocialDetail['Ta2amolTitle'] . '</a>
                - ' . $rowSocial['Comment'];
        } else {
            $socialMessage = $rowSocial['Comment'];
        }
    } else if ($rowSocial['Library'] == "A3iad") {
        $socialBgName = "taqs";
        $socialBadgeText = "عيد";
        if ($articleIdForSocial != 0) {
            $socialMessage = '<a href = "' . $rowSocialDetail['URL'] . '">' . $rowSocialDetail['Title'] . '</a>
                - ' . $rowSocial['Comment'];
        } else {
            $socialMessage = $rowSocial['Comment'];
        }
    } else if ($rowSocial['Library'] == "Verse") {
        $socialBgName = "primary";
        $socialBadgeText = "آية";
        if ($articleIdForSocial != 0) {
            $socialMessage = '<a href = "https://madraset-elshamamsa.com/generateVerse.php?id=' . $rowSocialDetail['ID'] . '">' . $rowSocialDetail['Shahed'] . '</a>
                - ' . $rowSocial['Comment'];
        } else {
            $socialMessage = $rowSocial['Comment'];
        }
    } else if ($rowSocial['Library'] == "BibleSummary") {
        $socialBgName = "primary";
        $socialBadgeText = "ملخص";
        if ($articleIdForSocial != 0) {
            $socialMessage = '<a href = "' . $rowSocialDetail['URL'] . '">' . $rowSocialDetail['Title'] . '</a>
                - ' . $rowSocial['Comment'];
        } else {
            $socialMessage = $rowSocial['Comment'];
        }
    } else if ($rowSocial['Library'] == "Tari5") {
        $socialBgName = "tari5";
        $socialBadgeText = "معلومة";
        if ($articleIdForSocial != 0) {
            $socialMessage = '<a href = "' . $rowSocialDetail['URL'] . '">' . $rowSocialDetail['Title'] . '</a>
                - ' . $rowSocial['Comment'];
        } else {
            $socialMessage = $rowSocial['Comment'];
        }
    } else if ($rowSocial['Library'] == "Taqs") {
        $socialBgName = "taqs";
        $socialBadgeText = "طقس";
        if ($articleIdForSocial != 0) {
            $socialMessage = '<a href = "' . $rowSocialDetail['URL'] . '">' . $rowSocialDetail['Title'] . '</a>
                - ' . $rowSocial['Comment'];
        } else {
            $socialMessage = $rowSocial['Comment'];
        }
    }
}
?>