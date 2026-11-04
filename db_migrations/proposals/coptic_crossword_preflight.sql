-- Coptic crossword quiz preflight. REVIEW ONLY; human-run read-only checks.
-- SQL_APPROVED authorizes preparation/review, never agent execution.
-- Capture the results privately; never include credentials or learner answers.
-- PHASE A: run only through the column query, then STOP for schema review.
-- Do not run this file as an unattended batch; any error/mismatch stops the handoff.
SELECT DATABASE() AS target_database, VERSION() AS server_version;
SHOW CREATE TABLE el_quiz_attempts;
SHOW CREATE TABLE el_quizzes;
SHOW CREATE TABLE el_quiz_questions;
SHOW CREATE TABLE el_quiz_answers;
SHOW CREATE TABLE el_lessons;
SHOW CREATE TABLE el_courses;
SHOW CREATE TABLE el_schools;
SELECT TABLE_NAME, ENGINE, TABLE_ROWS
FROM information_schema.TABLES
WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN
    ('el_quizzes','el_quiz_attempts','el_quiz_questions','el_quiz_answers','el_lessons','el_courses','el_schools');
SELECT COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, NUMERIC_PRECISION, NUMERIC_SCALE
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='el_quiz_attempts' AND COLUMN_NAME='score_percentage';
-- PHASE B: only after Phase A confirms the 005/013 contract and all referenced fields.
-- No attempt identities, answers, private definitions or feedback are selected.
SELECT COUNT(*) AS attempt_rows, MIN(score_percentage) AS minimum_score,
       MAX(score_percentage) AS maximum_score,
       SUM(score_percentage<0 OR score_percentage>100) AS out_of_range_scores
FROM el_quiz_attempts;
SELECT (SELECT COUNT(*) FROM el_quizzes) AS quiz_rows,
       (SELECT COUNT(*) FROM el_quiz_questions) AS question_rows,
       (SELECT COUNT(*) FROM el_quiz_answers) AS answer_rows;
SELECT l.id, l.url, l.name, c.url AS course_url, s.url AS school_url,
       l.to_publish, l.publish_date, l.content_path
FROM el_lessons l JOIN el_courses c ON c.id=l.course_id
JOIN el_schools s ON s.id=c.school_id
WHERE l.id IN (1009,1061)
   OR (c.url='coptic-e3dady'
       AND l.url IN ('coptic-e3dady-our-father','coptic-e3dady-numbers'));
SELECT q.id, q.lesson_id, q.title, q.pass_percentage, q.content_key,
       q.content_version, q.content_hash, q.is_published,
       (SELECT COUNT(*) FROM el_quiz_questions x WHERE x.quiz_id=q.id) AS question_rows,
       (SELECT COUNT(*) FROM el_quiz_attempts a WHERE a.quiz_id=q.id) AS attempt_rows
FROM el_quizzes q
WHERE q.lesson_id IN (1009,1061)
   OR q.content_key='coptic-e3dady-numbers-crossword-v1'
   OR q.lesson_id IN (
       SELECT l.id FROM el_lessons l JOIN el_courses c ON c.id=l.course_id
       WHERE c.url='coptic-e3dady' AND l.url='coptic-e3dady-numbers'
   );
-- Stop on binding mismatch, any existing 1061/content-key quiz, unexpected engine/column
-- shape or out-of-range score. Preserve any existing 1009 quiz unchanged.
-- A current verified backup and staging decimal/persistence checks are required before DDL.
