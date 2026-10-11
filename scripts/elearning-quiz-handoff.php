<?php
// CLI-only, review-only SQL generator. It never loads credentials or connects.
require_once __DIR__ . '/../madraset-elshamamsa.com/php/elearning/QuizDefinition.php';
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
try {
    if ($argc !== 2) throw new RuntimeException('Usage: php scripts/elearning-quiz-handoff.php <private-quizzes.json>');
    $raw = file_get_contents($argv[1]);
    if ($raw === false || strlen($raw) > 2 * 1024 * 1024) throw new RuntimeException('Invalid or oversized manifest');
    $document = json_decode($raw, true, 64, JSON_THROW_ON_ERROR);
    if (($document['schemaVersion'] ?? null) !== 1 || !is_array($document['quizzes'] ?? null) || !array_is_list($document['quizzes']) || !$document['quizzes']) {
        throw new RuntimeException('Invalid quiz manifest');
    }
    $keys = []; $lessons = [];
    foreach ($document['quizzes'] as $quiz) {
        if (!is_string($quiz['id'] ?? null) || !QuizDefinition::identifier($quiz['id']) || isset($keys[$quiz['id']])
            || !is_string($quiz['lessonSlug'] ?? null) || trim($quiz['lessonSlug']) === ''
            || !is_string($quiz['courseKey'] ?? null) || trim($quiz['courseKey']) === ''
            || ($quiz['qaStatus'] ?? '') !== 'approved' || !is_string($quiz['reviewedBy'] ?? null)
            || trim($quiz['reviewedBy']) === '' || !is_string($quiz['reviewedAt'] ?? null)
            || !preg_match('/^\d{4}-\d{2}-\d{2}$/D', $quiz['reviewedAt'])) {
            throw new RuntimeException('Missing stable identity or educator approval');
        }
        $lessonKey = $quiz['courseKey'] . '/' . $quiz['lessonSlug'];
        if (isset($lessons[$lessonKey])) throw new RuntimeException('Pilot permits one core quiz per lesson');
        $keys[$quiz['id']] = true; $lessons[$lessonKey] = true;
        QuizDefinition::validate($quiz);
        foreach ($quiz['questions'] as $q) {
            if (!is_string($q['id'])) throw new RuntimeException('Source question IDs must be stable strings');
            foreach ($q['answers'] as $a) if (!is_string($a['id'])) throw new RuntimeException('Source option IDs must be stable strings');
        }
    }
    // Hex literals preserve UTF-8 independently of connection charset, SQL mode,
    // quotation, and backslashes. No authored value is interpolated as SQL syntax.
    $sqlText = static fn(string $s): string => $s === '' ? "''" : 'CONVERT(0x' . bin2hex($s) . ' USING utf8mb4)';
    $json = static fn($v): string => json_encode($v, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    $sqlMedia = static fn($v): string => $v === null ? 'NULL' : $sqlText($json($v));
    $lines = [
        '-- PRIVATE ANSWER KEYS. REVIEW ONLY; never put this file in public/, out/, or CDN publish sets.',
        '-- Requires migration 013. INSERT-only: no updates, deletes, or automatic activation.',
        '-- Review target DB, backup, lesson mappings, existing core quizzes and each expected row count.',
        '-- A conflicting content key or an existing quiz on the lesson inserts nothing.',
        '-- Changed definitions require a separately reviewed version/correction plan.',
        'SET NAMES utf8mb4;', 'START TRANSACTION;',
    ];
    foreach ($document['quizzes'] as $quiz) {
        $key = $sqlText($quiz['id']); $slug = $sqlText($quiz['lessonSlug']); $course = $sqlText($quiz['courseKey']);
        $hash = $sqlText(hash('sha256', $json($quiz)));
        $lines[] = 'SELECT l.id,l.url,c.url AS course_key FROM el_lessons l JOIN el_courses c ON c.id=l.course_id WHERE l.url=' . $slug . ' AND c.url=' . $course . ';';
        $lines[] = 'SELECT id,content_key,content_hash,is_published FROM el_quizzes WHERE content_key=' . $key . ';';
        $lines[] = 'SELECT q.id,q.content_key,q.content_hash,q.is_published FROM el_quizzes q JOIN el_lessons l ON l.id=q.lesson_id '
            . 'JOIN el_courses c ON c.id=l.course_id WHERE l.url=' . $slug . ' AND c.url=' . $course . ';';
        $lines[] = 'INSERT INTO el_quizzes (lesson_id,title,pass_percentage,content_key,content_version,content_hash,is_published) '
            . 'SELECT l.id,' . $sqlText($quiz['title']) . ',' . $quiz['pass_percentage'] . ',' . $key . ',' . $quiz['version'] . ',' . $hash . ',0 '
            . 'FROM el_lessons l JOIN el_courses c ON c.id=l.course_id WHERE l.url=' . $slug . ' AND c.url=' . $course
            . ' AND NOT EXISTS (SELECT 1 FROM el_quizzes q WHERE q.content_key=' . $key . ' OR q.lesson_id=l.id);';
        $lines[] = 'SET @quiz_new := ROW_COUNT();';
        $lines[] = 'SET @quiz_id := IF(@quiz_new=1,LAST_INSERT_ID(),NULL);';
        foreach (array_values($quiz['questions']) as $index => $q) {
            $lines[] = 'INSERT INTO el_quiz_questions (quiz_id,source_key,prompt,explanation,media_json,sort_order) SELECT '
                . '@quiz_id,' . $sqlText($q['id']) . ',' . $sqlText($q['prompt']) . ',' . $sqlText($q['explanation']) . ','
                . $sqlMedia($q['media'] ?? null) . ',' . $index . ' WHERE @quiz_new=1;';
            $lines[] = 'SET @question_id := IF(@quiz_new=1,LAST_INSERT_ID(),NULL);';
            foreach (array_values($q['answers']) as $order => $a) {
                $lines[] = 'INSERT INTO el_quiz_answers (question_id,source_key,answer_text,is_correct,media_json,sort_order) SELECT '
                    . '@question_id,' . $sqlText($a['id']) . ',' . $sqlText($a['answer_text']) . ',' . $a['is_correct'] . ','
                    . $sqlMedia($a['media'] ?? null) . ',' . $order . ' WHERE @quiz_new=1;';
            }
        }
        $lines[] = 'SELECT q.id,q.is_published,COUNT(DISTINCT x.id) AS questions,COUNT(a.id) AS options FROM el_quizzes q '
            . 'LEFT JOIN el_quiz_questions x ON x.quiz_id=q.id LEFT JOIN el_quiz_answers a ON a.question_id=x.id '
            . 'WHERE q.content_key=' . $key . ' GROUP BY q.id,q.is_published;';
    }
    $lines[] = '-- Stop for human inspection; publication is a separate reviewed action.';
    $lines[] = '-- COMMIT intentionally omitted. A manual session must explicitly commit or roll back.';
    $lines[] = '-- Existing quizzes/attempts are never replaced. Runtime publication writers must lock the quiz row first.';
    echo implode("\n", $lines) . "\n";
} catch (Throwable $e) { fwrite(STDERR, 'Quiz handoff rejected: ' . $e->getMessage() . "\n"); exit(1); }
