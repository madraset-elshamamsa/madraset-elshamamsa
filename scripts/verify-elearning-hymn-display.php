<?php
/**
 * Audit a reviewed hymn through the real lesson renderer, without database access.
 * Abbreviations must first be transcribed from the source PDF/font and guarded
 * by the complete canonical rows in hymn-lesson-content.php. This tool reports
 * missing guards/source drift; it never strips markers or invents overlines.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require_once dirname(__DIR__) . '/madraset-elshamamsa.com/elearning/hymn-lesson-content.php';

function elearning_hymn_audit_rows(string $html): array
{
    preg_match_all('~<p\b[^>]*class="[^"]*\bel-hymn-coptic\b[^"]*"[^>]*>(.*?)</p>~si', $html, $matches);
    return array_map(static function (string $row): string {
        $row = preg_replace('~<br\s*/?>\r?\n?~iu', "\n", $row) ?? $row;
        return trim(str_replace("\r\n", "\n", html_entity_decode(strip_tags($row), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    }, $matches[1]);
}

function elearning_hymn_audit_read(string $path): string
{
    if (!is_file($path) || !is_readable($path)) {
        throw new RuntimeException('Cannot read file: ' . $path);
    }
    $contents = file_get_contents($path);
    if ($contents === false) {
        throw new RuntimeException('Cannot read file: ' . $path);
    }
    return $contents;
}

$options = getopt('', ['hymn-id:', 'source:', 'reader:', 'preview:', 'require-reviewed', 'help']);
if (isset($options['help'])) {
    echo "Usage: php scripts/verify-elearning-hymn-display.php --hymn-id ID --source canonical.json [--require-reviewed] [--reader captured-reader.html] [--preview local-fragment.html]\n";
    echo "Source accepts a canonical record with la7nText JSON, or the decoded la7nCoptic/la7nMo3arrab/la7nArabic object.\n";
    echo "Exit 0: verified; 1: unresolved display/source drift/reader mismatch; 2: input error. Never executes SQL or publishes.\n";
    exit(0);
}

try {
    $hymnId = filter_var($options['hymn-id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($hymnId === false || !is_string($options['source'] ?? null)) {
        throw new InvalidArgumentException('A positive --hymn-id and local --source JSON file are required. See --help.');
    }
    $input = json_decode(elearning_hymn_audit_read($options['source']), true, 512, JSON_THROW_ON_ERROR);
    if (!is_array($input)) {
        throw new InvalidArgumentException('Source must be a JSON object.');
    }
    if (isset($input['La7nID']) && (int) $input['La7nID'] !== $hymnId) {
        throw new InvalidArgumentException('Source La7nID does not match --hymn-id.');
    }
    $text = $input['la7nText'] ?? $input;
    if (is_string($text)) {
        $text = json_decode($text, true, 512, JSON_THROW_ON_ERROR);
    }
    if (!is_array($text) || !is_array($text['la7nCoptic'] ?? null) || !$text['la7nCoptic']) {
        throw new InvalidArgumentException('Source needs a non-empty la7nCoptic array.');
    }
    foreach ($text['la7nCoptic'] as $row) {
        if (!is_string($row) || trim($row) === '') {
            throw new InvalidArgumentException('Each canonical Coptic row must be a non-empty string.');
        }
    }
    $sourceRows = elearning_hymn_text_array($text['la7nCoptic']);
    $reviewedRows = elearning_hymn_reviewed_coptic_rows($hymnId, $sourceRows);
    $guardMatched = $reviewedRows !== $sourceRows;
    $html = elearning_render_hymn_lesson([
        'La7nID' => $hymnId,
        'URL' => $input['URL'] ?? '',
        'la7nText' => json_encode($text, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR),
    ]);
    $expectedRows = elearning_hymn_audit_rows($html);
    $unresolved = [];
    foreach ($expectedRows as $index => $row) {
        if (preg_match('/[A-Za-z=_]/u', $row)) {
            $unresolved[] = $index + 1;
        }
    }
    $legacyFallback = str_contains($html, 'el-hymn-coptic-legacy');
    $errors = [];
    if (isset($options['require-reviewed']) && !$guardMatched) {
        $errors[] = 'Complete reviewed source guard did not match. Check canonical drift; do not broaden the guard or auto-strip punctuation.';
    }
    if (count($expectedRows) !== count($sourceRows) || $unresolved || $legacyFallback) {
        $errors[] = 'Unresolved encoding/abbreviation markers, legacy fallback, or missing Coptic rows. Inspect the original PDF/font before adding a scoped transcription.';
    }
    $localPassed = !$errors;
    $mismatchedRows = [];
    if (isset($options['reader'])) {
        $actualRows = elearning_hymn_audit_rows(elearning_hymn_audit_read($options['reader']));
        for ($index = 0; $index < max(count($actualRows), count($expectedRows)); $index++) {
            if (($actualRows[$index] ?? null) !== ($expectedRows[$index] ?? null)) {
                $mismatchedRows[] = $index + 1;
            }
        }
        if ($mismatchedRows) {
            $errors[] = 'Captured reader differs from the current reviewed renderer. Check release/deployment separately from local conversion.';
        }
    }
    if (isset($options['preview'])) {
        if (!$localPassed || !is_string($options['preview']) || file_exists($options['preview'])) {
            throw new RuntimeException('Preview requires verified local output and a new output path.');
        }
        $handle = fopen($options['preview'], 'x');
        if ($handle === false) {
            throw new RuntimeException('Cannot create preview.');
        }
        try {
            if (fwrite($handle, $html) !== strlen($html)) {
                throw new RuntimeException('Incomplete preview write.');
            }
        } finally {
            fclose($handle);
        }
    }
    echo json_encode([
        'hymnId' => $hymnId,
        'sourceSha256' => hash_file('sha256', $options['source']),
        'rendererSha256' => hash_file('sha256', dirname(__DIR__) . '/madraset-elshamamsa.com/elearning/hymn-lesson-content.php'),
        'reviewedSourceGuardMatched' => $guardMatched,
        'sourceRows' => count($sourceRows),
        'renderedRows' => count($expectedRows),
        'unresolvedRows' => $unresolved,
        'legacyFallback' => $legacyFallback,
        'readerChecked' => isset($options['reader']),
        'readerMismatchedRows' => $mismatchedRows,
        'passed' => !$errors,
        'errors' => $errors,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR) . "\n";
    exit($errors ? 1 : 0);
} catch (Throwable $error) {
    fwrite(STDERR, $error->getMessage() . "\n");
    exit(2);
}