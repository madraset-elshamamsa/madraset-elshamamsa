<?php

function elearning_external_content_url(?string $contentPath): ?string
{
    if (!$contentPath || !filter_var($contentPath, FILTER_VALIDATE_URL)) {
        return null;
    }

    $parts = parse_url($contentPath);
    $host = strtolower($parts['host'] ?? '');
    if (($parts['scheme'] ?? '') !== 'https' || !in_array($host, ['madraset-elshamamsa.com', 'www.madraset-elshamamsa.com'], true)) {
        return null;
    }

    return $contentPath;
}

function elearning_hymn_source_id(?string $contentPath): ?int
{
    if (!$contentPath || !preg_match('/^al7an:([1-9][0-9]*)$/', $contentPath, $matches)) {
        return null;
    }

    return (int) $matches[1];
}

function elearning_lesson_href(array $lesson): string
{
    return elearning_external_content_url($lesson['content_path'] ?? null)
        ?? '/elearning/Lessons/reader.php?id=' . (int) $lesson['id'];
}
