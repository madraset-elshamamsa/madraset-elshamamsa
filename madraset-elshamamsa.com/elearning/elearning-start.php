<?php
/**
 * elearning-start.php
 * Included first by every elearning page generator.
 * Sets $skipCookie = 1 (SSG-friendly: no session-based render)
 * and $useMdbNew = 1 to use the latest MDB bundle.
 */
$skipCookie = 1;
$useMdbNew  = 1;

include $_SERVER['DOCUMENT_ROOT'] . '/common/common-start.php';

require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';
$userID = empty($pwaRenderingPublicCopy) ? SessionManager::getUserId() : null;
if ($userID) {
    $userExists = 1;
} else {
    $userExists = 0;
}

// Fetch Schools from Database
$db_pdo = connect();
$schoolsStmt = $db_pdo->query('SELECT id, name, description, url, image_url, library_url FROM el_schools ORDER BY sort_order ASC');
$schools = $schoolsStmt->fetchAll(PDO::FETCH_ASSOC);
?>
