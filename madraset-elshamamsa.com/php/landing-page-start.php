<?php

/* Use new MDB package */
$useMdbNew = 1;
$skipCookie = true; // SSG: prevent session/cookie headers for Cloudflare caching

include $_SERVER['DOCUMENT_ROOT'] . '/common/common-start.php';

// Post of the day ad: NOW hydrated client-side by post-of-the-day.js
// The #fetch-post-of-the-day span is populated by JS - no DB query needed.

// Close connection to DB (opened by common-start.php)
mysqli_close($db);
?>
