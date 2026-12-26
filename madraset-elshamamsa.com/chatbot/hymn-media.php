<?php
// Recordings and lyrics PDF of one published hymn, for the hymn sources that Ask Zico shows.
include_once $_SERVER['DOCUMENT_ROOT'] . '/api/config.php';

header('Content-Type: application/json; charset=utf-8');

$page = $_GET['page'] ?? '';
if (!is_string($page) || !preg_match('#^/al7an/php/[A-Za-z0-9_\-/]{1,150}\.php$#', $page)) {
    http_response_code(400);
    echo json_encode(['message' => 'Invalid hymn page']);
    return;
}

try {
    $stmt = connect()->prepare('SELECT Audio, pdfPaths, Tasgil FROM Al7an WHERE URL = :url AND toPublish = 1 LIMIT 1');
    $stmt->execute([':url' => 'https://madraset-elshamamsa.com' . $page]);
    $hymn = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

    $recordings = [];
    foreach (json_decode($hymn['Audio'] ?? '', true)['AudioMemebers'] ?? [] as $recording) {
        if (empty($recording['ServerFile'])) continue;
        // The hymn page sends the same extension hint, which lets Safari recognise the format.
        $extension = strtolower(pathinfo($recording['RenameString'] ?? '', PATHINFO_EXTENSION)) ?: 'mp3';
        $recordings[] = [
            'label' => trim(strip_tags($recording['Description'] ?? '')) ?: 'تسجيل ' . trim($hymn['Tasgil']),
            'src' => 'https://assets.madraset-elshamamsa.com/audio/al7an/' . rawurlencode($recording['ServerFile'])
                . '?t=.' . ($extension === 'm4a' ? 'mp4' : $extension),
        ];
    }
    $pdf = json_decode($hymn['pdfPaths'] ?? '', true)['Full'] ?? '';

    header('Cache-Control: public, max-age=600');
    echo json_encode([
        'recordings' => $recordings,
        'pdf' => str_starts_with($pdf, 'https://') ? $pdf : '',
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['message' => 'Could not load the hymn media']);
}
