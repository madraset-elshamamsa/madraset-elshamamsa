-- DOCX eLearning curriculum manifest (review only)
-- Generated from the approved content manifest. Do not auto-execute.
-- Purpose: create 6 inactive subject-grade courses and 12 inactive reviewed lessons.
-- Rollback guidance (commented): remove the 12 lesson URLs first, then remove empty course URLs.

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
SELECT s.id, 'قبطي إعدادي', NULL, 'coptic-e3dady', NULL, NULL, '["المنهج"]', 4
FROM el_schools s
WHERE s.url = 'coptic'
  AND NOT EXISTS (SELECT 1 FROM el_courses existing WHERE existing.url = 'coptic-e3dady');

INSERT INTO el_courses (school_id, name, description, url, image_url, level, sections, sort_order)
SELECT s.id, 'ألحان أولى وثانية ابتدائي', NULL, 'al7an-primary-1-2', NULL, NULL, '["المنهج"]', 5
FROM el_schools s
WHERE s.url = 'al7an'
  AND NOT EXISTS (SELECT 1 FROM el_courses existing WHERE existing.url = 'al7an-primary-1-2');

INSERT INTO el_courses (school_id, name, description, url, image_url, level, sections, sort_order)
SELECT s.id, 'ألحان إعدادي', NULL, 'al7an-e3dady', NULL, NULL, '["المنهج"]', 6
FROM el_schools s
WHERE s.url = 'al7an'
  AND NOT EXISTS (SELECT 1 FROM el_courses existing WHERE existing.url = 'al7an-e3dady');

-- Preflight after course inserts: this result must be empty before lesson inserts.
SELECT required.course_key AS missing_course FROM (SELECT 'taqs-primary-1-2' AS course_key UNION ALL SELECT 'taqs-e3dady' AS course_key UNION ALL SELECT 'coptic-primary-1-2' AS course_key UNION ALL SELECT 'coptic-e3dady' AS course_key UNION ALL SELECT 'al7an-primary-1-2' AS course_key UNION ALL SELECT 'al7an-e3dady' AS course_key) required LEFT JOIN el_courses c ON c.url = required.course_key WHERE c.id IS NULL;

INSERT INTO el_lessons (course_id, section_id, name, url, image_url, summary, content_path, media_url, pdf_path, outline, `references`, tags, social, counters, to_publish, publish_date, sort_order, estimated_minutes)
SELECT c.id, 'المنهج', 'كي ايبيرتو', 'al7an-e3dady-ke-eperto', NULL, NULL, 'al7an:156', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 1, NULL
FROM el_courses c
WHERE c.url = 'al7an-e3dady'
  AND NOT EXISTS (SELECT 1 FROM el_lessons existing WHERE existing.url = 'al7an-e3dady-ke-eperto');

INSERT INTO el_lessons (course_id, section_id, name, url, image_url, summary, content_path, media_url, pdf_path, outline, `references`, tags, social, counters, to_publish, publish_date, sort_order, estimated_minutes)
SELECT c.id, 'المنهج', 'أجيوس الحزايني', 'al7an-e3dady-agios-sorrowful', NULL, NULL, 'https://madraset-elshamamsa.com/al7an/php/Osbo3ElAlam/Agios.php', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 10, NULL
FROM el_courses c
WHERE c.url = 'al7an-e3dady'
  AND NOT EXISTS (SELECT 1 FROM el_lessons existing WHERE existing.url = 'al7an-e3dady-agios-sorrowful');

INSERT INTO el_lessons (course_id, section_id, name, url, image_url, summary, content_path, media_url, pdf_path, outline, `references`, tags, social, counters, to_publish, publish_date, sort_order, estimated_minutes)
SELECT c.id, 'المنهج', 'أجيوس السنوي', 'al7an-primary-1-2-agios-annual', NULL, NULL, 'al7an:167', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 3, NULL
FROM el_courses c
WHERE c.url = 'al7an-primary-1-2'
  AND NOT EXISTS (SELECT 1 FROM el_lessons existing WHERE existing.url = 'al7an-primary-1-2-agios-annual');

INSERT INTO el_lessons (course_id, section_id, name, url, image_url, summary, content_path, media_url, pdf_path, outline, `references`, tags, social, counters, to_publish, publish_date, sort_order, estimated_minutes)
SELECT c.id, 'المنهج', 'أدوات التعريف و التنكير', 'coptic-e3dady-definite-indefinite-articles', NULL, NULL, 'elearning/coptic-e3dady/coptic-e3dady-definite-indefinite-articles.html', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 5, NULL
FROM el_courses c
WHERE c.url = 'coptic-e3dady'
  AND NOT EXISTS (SELECT 1 FROM el_lessons existing WHERE existing.url = 'coptic-e3dady-definite-indefinite-articles');

INSERT INTO el_lessons (course_id, section_id, name, url, image_url, summary, content_path, media_url, pdf_path, outline, `references`, tags, social, counters, to_publish, publish_date, sort_order, estimated_minutes)
SELECT c.id, 'المنهج', 'أبانا الذي', 'coptic-e3dady-our-father', NULL, NULL, 'elearning/coptic-e3dady/coptic-e3dady-our-father.html', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 17, NULL
FROM el_courses c
WHERE c.url = 'coptic-e3dady'
  AND NOT EXISTS (SELECT 1 FROM el_lessons existing WHERE existing.url = 'coptic-e3dady-our-father');

INSERT INTO el_lessons (course_id, section_id, name, url, image_url, summary, content_path, media_url, pdf_path, outline, `references`, tags, social, counters, to_publish, publish_date, sort_order, estimated_minutes)
SELECT c.id, 'المنهج', 'الحروف', 'coptic-primary-1-2-letters', NULL, NULL, 'elearning/coptic-primary-1-2/coptic-primary-1-2-letters.html', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 2, NULL
FROM el_courses c
WHERE c.url = 'coptic-primary-1-2'
  AND NOT EXISTS (SELECT 1 FROM el_lessons existing WHERE existing.url = 'coptic-primary-1-2-letters');

INSERT INTO el_lessons (course_id, section_id, name, url, image_url, summary, content_path, media_url, pdf_path, outline, `references`, tags, social, counters, to_publish, publish_date, sort_order, estimated_minutes)
SELECT c.id, 'المنهج', 'كلمات للمحادثة', 'coptic-primary-1-2-conversation-words', NULL, NULL, 'elearning/coptic-primary-1-2/coptic-primary-1-2-conversation-words.html', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 3, NULL
FROM el_courses c
WHERE c.url = 'coptic-primary-1-2'
  AND NOT EXISTS (SELECT 1 FROM el_lessons existing WHERE existing.url = 'coptic-primary-1-2-conversation-words');

INSERT INTO el_lessons (course_id, section_id, name, url, image_url, summary, content_path, media_url, pdf_path, outline, `references`, tags, social, counters, to_publish, publish_date, sort_order, estimated_minutes)
SELECT c.id, 'المنهج', 'طقس القداس', 'taqs-e3dady-divine-liturgy-rite', NULL, NULL, 'elearning/taqs-e3dady/taqs-e3dady-divine-liturgy-rite.html', NULL, NULL, NULL, '[{"title":"كتاب (كنيستي الأورثذكسية .. ما أجملك)","url":"https://madraset-elshamamsa.com/manhag/References/%D9%83%D9%86%D9%8A%D8%B3%D8%AA%D9%89%20%D8%A7%D9%84%D8%A7%D8%B1%D8%AB%D9%88%D8%B0%D9%83%D8%B3%D9%8A%D8%A9%20%D9%85%D8%A7%20%D8%A7%D8%AC%D9%85%D9%84%D9%83%20-%20%D8%A7%D9%84%D9%82%D8%B3%20%D8%A8%D9%8A%D8%B4%D9%88%D9%8A%20%D8%AD%D9%84%D9%85%D9%8A.pdf"},{"title":"هنا","url":"https://madraset-elshamamsa.com/articles/Taqs/Odas.php"},{"title":"هنا","url":"https://soundcloud.com/shamamsa-mef/sets/taqs-odas"},{"title":"رفع بخور عشية و باكر","url":"https://madraset-elshamamsa.com/articles/Taqs/Raf3B5or.php"},{"title":"لبس التونية و المزامير","url":"https://madraset-elshamamsa.com/articles/Taqs/Este3dadMazamir.php"},{"title":"تقديم الحمل","url":"https://madraset-elshamamsa.com/articles/Taqs/Ta2dimEl7amal.php"},{"title":"قداس الموعوظين","url":"https://madraset-elshamamsa.com/articles/Taqs/OdasMaw3ozin.php"},{"title":"صلاة الصلح","url":"https://madraset-elshamamsa.com/articles/Taqs/SalatElSol7.php"},{"title":"الأنافورا","url":"https://madraset-elshamamsa.com/articles/Taqs/Anafora.php"},{"title":"قدوس","url":"https://madraset-elshamamsa.com/articles/Taqs/Agios.php"},{"title":"تجسد و تأنس","url":"https://madraset-elshamamsa.com/articles/Taqs/TagasadWTa2anas.php"},{"title":"التقديس","url":"https://madraset-elshamamsa.com/articles/Taqs/Taqdis.php"},{"title":"الأواشي و الطلبات","url":"https://madraset-elshamamsa.com/articles/Taqs/AwashyOdas.php"},{"title":"المجمع و الترحيم","url":"https://madraset-elshamamsa.com/articles/Taqs/Magma3Tar7im.php"},{"title":"القسمة","url":"https://madraset-elshamamsa.com/articles/Taqs/Esma.php"},{"title":"الاعتراف","url":"https://madraset-elshamamsa.com/articles/Taqs/E3teraf.php"}]', NULL, NULL, NULL, 0, NULL, 1, NULL
FROM el_courses c
WHERE c.url = 'taqs-e3dady'
  AND NOT EXISTS (SELECT 1 FROM el_lessons existing WHERE existing.url = 'taqs-e3dady-divine-liturgy-rite');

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

INSERT INTO el_lessons (course_id, section_id, name, url, image_url, summary, content_path, media_url, pdf_path, outline, `references`, tags, social, counters, to_publish, publish_date, sort_order, estimated_minutes)
SELECT c.id, 'المنهج', 'الاستعداد لحضور القداس', 'taqs-primary-1-2-ready-for-liturgy', NULL, NULL, 'elearning/taqs-primary-1-2/taqs-primary-1-2-ready-for-liturgy.html', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 2, NULL
FROM el_courses c
WHERE c.url = 'taqs-primary-1-2'
  AND NOT EXISTS (SELECT 1 FROM el_lessons existing WHERE existing.url = 'taqs-primary-1-2-ready-for-liturgy');

INSERT INTO el_lessons (course_id, section_id, name, url, image_url, summary, content_path, media_url, pdf_path, outline, `references`, tags, social, counters, to_publish, publish_date, sort_order, estimated_minutes)
SELECT c.id, 'المنهج', 'ملابس الخدمة', 'taqs-primary-1-2-service-vestments', NULL, NULL, 'elearning/taqs-primary-1-2/taqs-primary-1-2-service-vestments.html', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 8, NULL
FROM el_courses c
WHERE c.url = 'taqs-primary-1-2'
  AND NOT EXISTS (SELECT 1 FROM el_lessons existing WHERE existing.url = 'taqs-primary-1-2-service-vestments');

-- Verification: expected 12 rows, all inactive.
SELECT l.url, c.url AS course_url, l.content_path, l.to_publish, l.publish_date FROM el_lessons l JOIN el_courses c ON c.id = l.course_id WHERE l.url IN ('al7an-e3dady-ke-eperto', 'al7an-e3dady-agios-sorrowful', 'al7an-primary-1-2-agios-annual', 'coptic-e3dady-definite-indefinite-articles', 'coptic-e3dady-our-father', 'coptic-primary-1-2-letters', 'coptic-primary-1-2-conversation-words', 'taqs-e3dady-divine-liturgy-rite', 'taqs-e3dady-midnight-praise-rite', 'taqs-primary-1-2-why-the-cross', 'taqs-primary-1-2-ready-for-liturgy', 'taqs-primary-1-2-service-vestments') ORDER BY c.url, l.sort_order;

-- Commented rollback guidance (manual review required; do not run as part of this migration):
-- DELETE FROM el_lessons WHERE url IN ('al7an-e3dady-ke-eperto', 'al7an-e3dady-agios-sorrowful', 'al7an-primary-1-2-agios-annual', 'coptic-e3dady-definite-indefinite-articles', 'coptic-e3dady-our-father', 'coptic-primary-1-2-letters', 'coptic-primary-1-2-conversation-words', 'taqs-e3dady-divine-liturgy-rite', 'taqs-e3dady-midnight-praise-rite', 'taqs-primary-1-2-why-the-cross', 'taqs-primary-1-2-ready-for-liturgy', 'taqs-primary-1-2-service-vestments') AND to_publish = 0;
-- DELETE FROM el_courses WHERE url IN ('taqs-primary-1-2', 'taqs-e3dady', 'coptic-primary-1-2', 'coptic-e3dady', 'al7an-primary-1-2', 'al7an-e3dady') AND NOT EXISTS (SELECT 1 FROM el_lessons WHERE el_lessons.course_id = el_courses.id);
