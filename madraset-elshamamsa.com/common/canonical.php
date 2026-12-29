<?php

/**
 * Main address of the current page, for <link rel="canonical">.
 *
 * Search, filter and tracking parameters (q, fbclid, redirect...) are dropped.
 * Parameters that select different content are kept.
 */
function site_canonical_url(string $scriptName, array $query, ?string $recordUrl, string $documentRoot): string
{
    $site = 'https://madraset-elshamamsa.com';

    // Two files can show the same database record: prefer the record's own URL,
    // if it is a page that exists on this site.
    $recordPath = preg_match('~^https?://madraset-elshamamsa\.com(/[^?#]+\.php)$~', trim((string) $recordUrl), $match)
        ? $match[1]
        : null;
    $path = $recordPath && !str_contains($recordPath, '..') && is_file($documentRoot . rawurldecode($recordPath))
        ? $recordPath
        : preg_replace('~/index\.php$~', '/', $scriptName);

    $parameters = [
        '/generateVerse.php' => ['id'],
        '/elearning/Lessons/' => ['course_id'],
        '/elearning/Lessons/reader.php' => ['id'],
    ][$path] ?? [];
    $kept = [];
    foreach ($parameters as $name) {
        if (!isset($query[$name]) || !is_string($query[$name]) || !ctype_digit($query[$name])) {
            return $site . $path;
        }
        $kept[] = $name . '=' . $query[$name];
    }

    return $site . $path . ($kept ? '?' . implode('&', $kept) : '');
}
