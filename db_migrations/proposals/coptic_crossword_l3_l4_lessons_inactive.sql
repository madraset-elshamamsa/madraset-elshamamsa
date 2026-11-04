-- SUPERSEDED BY LIVE PREFLIGHT: DO NOT EXECUTE. Both lesson rows already exist.
-- L4 actual slug/path is coptic-primary-5-6-conversation; this draft would create a duplicate.
-- HOLD: run the separate lesson preflight first. Operator review only; do not auto-execute.
-- Existing rows are never updated or replaced. Return their complete bindings for separate review.
-- DOCX eLearning curriculum manifest (review only)
-- Generated from the approved content manifest. Do not auto-execute.
-- Purpose: add at most 2 missing subject-grade courses and 2 inactive reviewed lessons.
-- Course visibility is not controlled here. Review the live schema/catalog before any course INSERT.
-- Rollback: retain inactive additive rows; do not delete learner or curriculum data.

-- Preflight: this result must be empty before applying.
SELECT required_schools.url AS missing_school FROM (SELECT 'coptic' AS url) required_schools LEFT JOIN el_schools s ON s.url = required_schools.url WHERE s.id IS NULL;

INSERT INTO el_courses (school_id, name, description, url, image_url, level, sections, sort_order)
SELECT s.id, 'قبطي ثالثة ورابعة ابتدائي', NULL, 'coptic-primary-3-4', NULL, NULL, '["المنهج"]', 1
FROM el_schools s
WHERE s.url = 'coptic'
  AND NOT EXISTS (SELECT 1 FROM el_courses existing WHERE existing.url = 'coptic-primary-3-4');
SELECT ROW_COUNT() AS inserted_course_rows; -- Capture immediately in the same connection; expect 0 or 1, diagnose every zero.

INSERT INTO el_courses (school_id, name, description, url, image_url, level, sections, sort_order)
SELECT s.id, 'قبطي خامسة وسادسة ابتدائي', NULL, 'coptic-primary-5-6', NULL, NULL, '["المنهج"]', 2
FROM el_schools s
WHERE s.url = 'coptic'
  AND NOT EXISTS (SELECT 1 FROM el_courses existing WHERE existing.url = 'coptic-primary-5-6');
SELECT ROW_COUNT() AS inserted_course_rows; -- Capture immediately in the same connection; expect 0 or 1, diagnose every zero.

-- Preflight after course inserts: this result must be empty before lesson inserts.
SELECT required.course_key AS missing_course FROM (SELECT 'coptic-primary-3-4' AS course_key UNION ALL SELECT 'coptic-primary-5-6' AS course_key) required LEFT JOIN el_courses c ON c.url = required.course_key WHERE c.id IS NULL;

INSERT INTO el_lessons (course_id, section_id, name, url, image_url, summary, content_path, media_url, pdf_path, outline, `references`, tags, social, counters, to_publish, publish_date, sort_order, estimated_minutes)
SELECT c.id, 'المنهج', 'أدوات التعريف و التنكير', 'coptic-primary-3-4-definite-indefinite-articles', NULL, NULL, 'elearning/coptic-primary-3-4/coptic-primary-3-4-definite-indefinite-articles.html', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 8, NULL
FROM el_courses c
JOIN el_schools s ON s.id=c.school_id
WHERE s.url='coptic' AND c.url = 'coptic-primary-3-4'
  AND NOT EXISTS (SELECT 1 FROM el_lessons existing WHERE existing.url = 'coptic-primary-3-4-definite-indefinite-articles');
SELECT ROW_COUNT() AS inserted_lesson_rows; -- Capture immediately in the same connection; expect 0 or 1, diagnose every zero.

INSERT INTO el_lessons (course_id, section_id, name, url, image_url, summary, content_path, media_url, pdf_path, outline, `references`, tags, social, counters, to_publish, publish_date, sort_order, estimated_minutes)
SELECT c.id, 'المنهج', 'كلمات للمحادثة', 'coptic-primary-5-6-conversation-words', NULL, NULL, 'elearning/coptic-primary-5-6/coptic-primary-5-6-conversation-words.html', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 8, NULL
FROM el_courses c
JOIN el_schools s ON s.id=c.school_id
WHERE s.url='coptic' AND c.url = 'coptic-primary-5-6'
  AND NOT EXISTS (SELECT 1 FROM el_lessons existing WHERE existing.url = 'coptic-primary-5-6-conversation-words');
SELECT ROW_COUNT() AS inserted_lesson_rows; -- Capture immediately in the same connection; expect 0 or 1, diagnose every zero.

-- Verification: expected 2 rows, all inactive.
SELECT l.id AS lesson_id, l.url AS lesson_url, l.name AS lesson_name, c.id AS course_id, c.url AS course_url, s.id AS school_id, s.url AS school_url, l.content_path, l.to_publish, l.publish_date, l.sort_order
FROM el_lessons l JOIN el_courses c ON c.id = l.course_id JOIN el_schools s ON s.id = c.school_id
WHERE l.url IN ('coptic-primary-3-4-definite-indefinite-articles', 'coptic-primary-5-6-conversation-words') ORDER BY c.url, l.sort_order;
