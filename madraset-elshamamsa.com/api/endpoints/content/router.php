<?php
declare(strict_types=1);
require_once __DIR__.'/common.php';

// Mounted at /api/index.php/content/{endpoint}; never interpolate include paths.
if (isset($request_uri) && count($request_uri) !== 4) {
    $content_endpoint = '';
}
switch ($content_endpoint ?? '') {
    case 'items': require __DIR__.'/items.php'; break;
    case 'revisions': require __DIR__.'/revisions.php'; break;
    case 'transitions': require __DIR__.'/transitions.php'; break;
    default:
        // Unknown routes also remain dormant without any database access.
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: private, no-store');
        http_response_code(404);
        echo json_encode(['error'=>'Unknown content endpoint']);
}
