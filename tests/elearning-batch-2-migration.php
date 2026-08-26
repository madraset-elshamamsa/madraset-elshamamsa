<?php

$path = __DIR__ . '/../db_migrations/008_elearning_batch_2_review.sql';
if (!is_file($path)) {
    fwrite(STDERR, "batch 2 review SQL is missing\n");
    exit(1);
}

$sql = file_get_contents($path);
if (!is_string($sql)) {
    fwrite(STDERR, "batch 2 review SQL could not be read\n");
    exit(1);
}

foreach ([
    'taqs-primary-1-2-ready-for-liturgy',
    'taqs-primary-1-2-service-vestments',
    'coptic-primary-1-2-conversation-words',
    'al7an-primary-1-2-agios-annual',
    'taqs-e3dady-divine-liturgy-rite',
    'coptic-e3dady-definite-indefinite-articles',
    'coptic-e3dady-our-father',
    'al7an-e3dady-ke-eperto',
] as $slug) {
    if (!str_contains($sql, "'$slug'")) {
        fwrite(STDERR, "batch 2 review SQL is missing $slug\n");
        exit(1);
    }
}

foreach (['al7an:156', 'al7an:167'] as $typedSource) {
    if (!str_contains($sql, "'$typedSource'")) {
        fwrite(STDERR, "batch 2 review SQL is missing typed source $typedSource\n");
        exit(1);
    }
}

$executable = preg_replace('/^\s*--.*$/m', '', $sql);
if (preg_match('/\b(?:UPDATE|DELETE|DROP|ALTER|TRUNCATE|REPLACE)\b/i', $executable)) {
    fwrite(STDERR, "batch 2 review SQL contains a forbidden executable mutation\n");
    exit(1);
}
if (substr_count($executable, 'INSERT INTO el_lessons') !== 12) {
    fwrite(STDERR, "batch 2 review SQL must contain twelve idempotent lesson inserts\n");
    exit(1);
}
if (substr_count($executable, 'NOT EXISTS') !== 18) {
    fwrite(STDERR, "batch 2 review SQL must guard all course and lesson inserts\n");
    exit(1);
}

echo "elearning batch 2 SQL review: ok\n";
