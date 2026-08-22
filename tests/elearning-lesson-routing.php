<?php
require __DIR__ . '/../madraset-elshamamsa.com/elearning/lesson-routing.php';

function expectSame(string $expected, string $actual, string $label): void
{
    if ($expected !== $actual) {
        fwrite(STDERR, "$label: expected $expected, got $actual\n");
        exit(1);
    }
}

$canonical = 'https://madraset-elshamamsa.com/al7an/php/Osbo3ElAlam/Agios.php';
expectSame($canonical, elearning_lesson_href(['id' => 1002, 'content_path' => $canonical]), 'canonical lesson');
expectSame('/elearning/Lessons/reader.php?id=1002', elearning_lesson_href(['id' => 1002, 'content_path' => 'al7an:46']), 'embedded hymn lesson');
expectSame('/elearning/Lessons/reader.php?id=1003', elearning_lesson_href(['id' => 1003, 'content_path' => 'elearning/coptic/lesson.html']), 'hosted lesson');
expectSame('/elearning/Lessons/reader.php?id=1004', elearning_lesson_href(['id' => 1004, 'content_path' => 'javascript:alert(1)']), 'unsafe lesson path');
expectSame($canonical, elearning_external_content_url($canonical) ?? '', 'canonical external URL');
expectSame('', elearning_external_content_url('http://madraset-elshamamsa.com/insecure') ?? '', 'HTTPS required');
expectSame('46', (string) (elearning_hymn_source_id('al7an:46') ?? ''), 'valid hymn source');
expectSame('', (string) (elearning_hymn_source_id('al7an:0') ?? ''), 'positive hymn ID required');
expectSame('', (string) (elearning_hymn_source_id('al7an:46/path') ?? ''), 'exact hymn source syntax required');

echo "elearning lesson routing: ok\n";
