-- Migration 006: DOCX eLearning curriculum pilot (review only)
-- Generated from the approved content manifest. Do not auto-execute.
-- Date: 2026-08-13
-- Purpose: create four inactive subject-grade courses and four inactive pilot lessons.
-- Rollback guidance (commented): remove the four lesson URLs first, then remove empty course URLs.

-- Preflight: this result must be empty before applying.
SELECT required_schools.url AS missing_school FROM (SELECT 'al7an' AS url UNION ALL SELECT 'coptic' AS url UNION ALL SELECT 'taqs' AS url) required_schools LEFT JOIN el_schools s ON s.url = required_schools.url WHERE s.id IS NULL;

INSERT INTO el_courses (school_id, name, description, url, image_url, level, sections, sort_order)
SELECT s.id, 'طقس أولى وثانية ابتدائي', NULL, 'taqs-primary-1-2', NULL, NULL, '["المنهج"]', 1
FROM el_schools s
WHERE s.url = 'taqs'
  AND NOT EXISTS (SELECT 1 FROM el_courses existing WHERE existing.url = 'taqs-primary-1-2');

INSERT INTO el_courses (school_id, name, description, url, image_url, level, sections, sort_order)
SELECT s.id, 'طقس إعدادي', NULL, 'taqs-e3dady', NULL, NULL, '["المنهج"]', 2
FROM el_schools s
WHERE s.url = 'taqs'
  AND NOT EXISTS (SELECT 1 FROM el_courses existing WHERE existing.url = 'taqs-e3dady');

INSERT INTO el_courses (school_id, name, description, url, image_url, level, sections, sort_order)
SELECT s.id, 'قبطي أولى وثانية ابتدائي', NULL, 'coptic-primary-1-2', NULL, NULL, '["المنهج"]', 3
FROM el_schools s
WHERE s.url = 'coptic'
  AND NOT EXISTS (SELECT 1 FROM el_courses existing WHERE existing.url = 'coptic-primary-1-2');

INSERT INTO el_courses (school_id, name, description, url, image_url, level, sections, sort_order)
SELECT s.id, 'ألحان إعدادي', NULL, 'al7an-e3dady', NULL, NULL, '["المنهج"]', 4
FROM el_schools s
WHERE s.url = 'al7an'
  AND NOT EXISTS (SELECT 1 FROM el_courses existing WHERE existing.url = 'al7an-e3dady');

-- Preflight after course inserts: this result must be empty before lesson inserts.
SELECT required.course_key AS missing_course FROM (SELECT 'taqs-primary-1-2' AS course_key UNION ALL SELECT 'taqs-e3dady' AS course_key UNION ALL SELECT 'coptic-primary-1-2' AS course_key UNION ALL SELECT 'al7an-e3dady' AS course_key) required LEFT JOIN el_courses c ON c.url = required.course_key WHERE c.id IS NULL;

INSERT INTO el_lessons (course_id, section_id, name, url, image_url, summary, content_path, media_url, pdf_path, outline, `references`, tags, social, counters, to_publish, publish_date, sort_order, estimated_minutes)
SELECT c.id, 'المنهج', 'أجيوس الحزايني', 'al7an-e3dady-agios-sorrowful', NULL, NULL, 'https://madraset-elshamamsa.com/al7an/php/Osbo3ElAlam/Agios.php', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 10, NULL
FROM el_courses c
WHERE c.url = 'al7an-e3dady'
  AND NOT EXISTS (SELECT 1 FROM el_lessons existing WHERE existing.url = 'al7an-e3dady-agios-sorrowful');

INSERT INTO el_lessons (course_id, section_id, name, url, image_url, summary, content_path, media_url, pdf_path, outline, `references`, tags, social, counters, to_publish, publish_date, sort_order, estimated_minutes)
SELECT c.id, 'المنهج', 'الحروف', 'coptic-primary-1-2-letters', NULL, NULL, 'elearning/coptic-primary-1-2/coptic-primary-1-2-letters.html', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 2, NULL
FROM el_courses c
WHERE c.url = 'coptic-primary-1-2'
  AND NOT EXISTS (SELECT 1 FROM el_lessons existing WHERE existing.url = 'coptic-primary-1-2-letters');

INSERT INTO el_lessons (course_id, section_id, name, url, image_url, summary, content_path, media_url, pdf_path, outline, `references`, tags, social, counters, to_publish, publish_date, sort_order, estimated_minutes)
SELECT c.id, 'المنهج', 'طقس تسبحة نصف الليل', 'taqs-e3dady-midnight-praise-rite', NULL, NULL, 'elearning/taqs-e3dady/taqs-e3dady-midnight-praise-rite.html', NULL, NULL, NULL, '[{"title":"كتاب (كنيستي الأورثذكسية .. ما أجملك)","url":"https://madraset-elshamamsa.com/manhag/References/%D9%83%D9%86%D9%8A%D8%B3%D8%AA%D9%89%20%D8%A7%D9%84%D8%A7%D8%B1%D8%AB%D9%88%D8%B0%D9%83%D8%B3%D9%8A%D8%A9%20%D9%85%D8%A7%20%D8%A7%D8%AC%D9%85%D9%84%D9%83%20-%20%D8%A7%D9%84%D9%82%D8%B3%20%D8%A8%D9%8A%D8%B4%D9%88%D9%8A%20%D8%AD%D9%84%D9%85%D9%8A.pdf"},{"title":"هنا","url":"https://madraset-elshamamsa.com/articles/wa3zat/Tasbe7a-Maximos.php"}]', NULL, NULL, NULL, 0, NULL, 3, NULL
FROM el_courses c
WHERE c.url = 'taqs-e3dady'
  AND NOT EXISTS (SELECT 1 FROM el_lessons existing WHERE existing.url = 'taqs-e3dady-midnight-praise-rite');

INSERT INTO el_lessons (course_id, section_id, name, url, image_url, summary, content_path, media_url, pdf_path, outline, `references`, tags, social, counters, to_publish, publish_date, sort_order, estimated_minutes)
SELECT c.id, 'المنهج', 'ليه الصليب؟', 'taqs-primary-1-2-why-the-cross', NULL, NULL, 'elearning/taqs-primary-1-2/taqs-primary-1-2-why-the-cross.html', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 1, NULL
FROM el_courses c
WHERE c.url = 'taqs-primary-1-2'
  AND NOT EXISTS (SELECT 1 FROM el_lessons existing WHERE existing.url = 'taqs-primary-1-2-why-the-cross');

-- Verification: expected four rows, all inactive.
SELECT l.url, c.url AS course_url, l.content_path, l.to_publish, l.publish_date FROM el_lessons l JOIN el_courses c ON c.id = l.course_id WHERE l.url IN ('al7an-e3dady-agios-sorrowful', 'coptic-primary-1-2-letters', 'taqs-e3dady-midnight-praise-rite', 'taqs-primary-1-2-why-the-cross') ORDER BY c.url, l.sort_order;

-- Commented rollback guidance (manual review required; do not run as part of this migration):
-- DELETE FROM el_lessons WHERE url IN ('al7an-e3dady-agios-sorrowful', 'coptic-primary-1-2-letters', 'taqs-e3dady-midnight-praise-rite', 'taqs-primary-1-2-why-the-cross') AND to_publish = 0;
-- DELETE FROM el_courses WHERE url IN ('taqs-primary-1-2', 'taqs-e3dady', 'coptic-primary-1-2', 'al7an-e3dady') AND NOT EXISTS (SELECT 1 FROM el_lessons WHERE el_lessons.course_id = el_courses.id);
