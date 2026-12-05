<?php
// Local preview only. start.ps1 loads this through php -d auto_prepend_file.
// It rewrites absolute links to the live site so clicks stay on localhost,
// the same job docker/apache/local-url-rewrite.conf does for Docker.
// It never runs on AwardSpace: the built-in PHP server is the only SAPI it acts on.
if (PHP_SAPI !== 'cli-server') {
    return;
}

ob_start(static function (string $buffer): string {
    foreach (headers_list() as $header) {
        if (stripos($header, 'Content-Type:') === 0 && stripos($header, 'text/html') === false) {
            return $buffer;
        }
    }
    $origin = 'http://' . ($_SERVER['HTTP_HOST'] ?? 'localhost:8080');
    // Matches madraset-elshamamsa.com and www., never assets.madraset-elshamamsa.com.
    return preg_replace('#https?://(?:www\.)?madraset-elshamamsa\.com(?![\w.-])#i', $origin, $buffer);
});
