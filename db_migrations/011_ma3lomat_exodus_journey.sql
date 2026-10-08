-- REVIEW ONLY. Never run automatically or through application startup.
-- Target: 2169291_shamamsa (confirm DATABASE() below); dump reviewed 2026-10-08.
-- Both target tables are MyISAM with AUTO_INCREMENT primary keys and no unique URL.
-- Not transactional: take a backup of BOTH tables and use a client that stops on error.
-- Run alone in a short maintenance window. LOCK TABLES needs explicit privilege.
-- Expected: one Articles row + one unpublished Ma3lomat3amma row, or zero on rerun.
-- No schema change, deletion, counter reset, CDN upload or immediate publication.

SET NAMES utf8mb4;
SELECT DATABASE() AS target_database;
SET @exodus_target_ok = (DATABASE() = '2169291_shamamsa');
SET @exodus_url = 'https://madraset-elshamamsa.com/articles/Ma3lomat/ExodusJourney.php';
SET @exodus_title = 'محطات رحلة خروج بني إسرائيل';

-- WRITE locks serialize ID allocation/duplicate checks on these non-transactional tables.
-- If any statement fails: stop, UNLOCK TABLES, inspect both URL rows before retrying.
LOCK TABLES Articles WRITE, Ma3lomat3amma WRITE;

SELECT COUNT(*), MIN(ArticleID) INTO @exodus_article_count, @exodus_article_id
FROM Articles WHERE URL = @exodus_url;
SELECT COUNT(*), MIN(Ma3lomaID) INTO @exodus_local_count, @exodus_local_id
FROM Ma3lomat3amma WHERE URL = @exodus_url;
SELECT COUNT(*) INTO @exodus_matching_article
FROM Articles WHERE URL = @exodus_url AND Title = @exodus_title AND Category = 'معلومات عامة';

-- Never overwrite an existing identity or guess the next numeric ID.
INSERT INTO Articles (Title, Category, URL)
SELECT @exodus_title, 'معلومات عامة', @exodus_url
WHERE @exodus_target_ok = 1 AND @exodus_article_count = 0 AND @exodus_local_count = 0;
SET @exodus_inserted_article = ROW_COUNT();
SET @exodus_resolved_article = IF(@exodus_inserted_article = 1, LAST_INSERT_ID(),
    IF(@exodus_article_count = 1 AND @exodus_matching_article = 1, @exodus_article_id, NULL));

INSERT INTO Ma3lomat3amma
(ArticleID, Ma3lomaTitle, Category, Ma3lomaAuthor, URL, Tags, Summary, imageURL,
 ArticleOutline, ArticleBody, ArticleReferences, text, ma3lomaSocial, ma3lomaCounters,
 publishDate, pdfPath, isRecommended, toPublish, readingTime)
SELECT @exodus_resolved_article, @exodus_title, 'معلومة كتابية',
 '{"author":["خدام مدرسة مار إفرام السرياني"]}', @exodus_url,
 'رحلة الخروج، محطات بني إسرائيل، سفر الخروج، سفر العدد، العدد ٣٣، موسى',
 'من رعمسيس إلى عربات موآب… محطات في المكان، وذكريات لرعاية ربنا طول الطريق.',
 'https://assets.madraset-elshamamsa.com/images/articles/Ma3lomat/ExodusJourney/map.svg',
 NULL, '{"PicturesData":[{"Picture":"","Description":"ExodusJourney/All.txt"}]}',
 '{"References":[{"Title":"العدد ٣٣","URL":"https://st-takla.org/Bibles/BibleSearch/showChapter.php?book=4&chapter=33"},{"Title":"تبسيط سفر العدد، الأصحاح ٣٣: إدارة الحياة (المذكرات) — أبونا لوقا ماهر","URL":"https://www.youtube.com/watch?v=2EH4PlKjudQ&list=PLQ2-BTI8z3FPLEIIYtwd98qkoEiNrKnj5&index=6"},{"Title":"ملخص سفر الخروج — مدرسة الشمامسة","URL":"https://madraset-elshamamsa.com/articles/Ketab/Exodus.php"},{"Title":"ملخص سفر العدد — مدرسة الشمامسة","URL":"https://madraset-elshamamsa.com/articles/Ketab/Numbers.php"},{"Title":"بانوراما سفر الخروج (أبونا لوقا ماهر)","URL":"https://www.youtube.com/watch?v=eCxEbOjNVeQ"}]}', '',
 '{"nbFb":0,"nbLikes":0,"nbTwitter":0,"nbDownload":0,"nbWhatsapp":0}',
 '{"nbViews":0}', '2026-10-08', '', 0, 0, 12
WHERE @exodus_target_ok = 1 AND @exodus_resolved_article IS NOT NULL AND @exodus_local_count = 0;
SET @exodus_inserted_local = ROW_COUNT();

SELECT @exodus_inserted_article AS inserted_article_rows, @exodus_inserted_local AS inserted_ma3lomat_rows;
SELECT ArticleID, Title, Category, URL FROM Articles WHERE URL = @exodus_url;
SELECT Ma3lomaID, ArticleID, Ma3lomaTitle, Category, URL, toPublish, publishDate
FROM Ma3lomat3amma WHERE URL = @exodus_url;
UNLOCK TABLES;

-- STOP FOR HUMAN REVIEW: exactly one row per table, matching ArticleID, toPublish=0.
-- A duplicate URL, mismatched title/category or orphan identity must be repaired manually.
-- Re-running after a partial failure reuses a sole matching Articles row; no metadata updates.

-- ACTIVATION (NOT part of this migration): after both PRs and all 21 release objects
-- are deployed/verified, a human may review this narrowly targeted statement.
-- Replace <Ma3lomaID> / <ArticleID> with the actual IDs reported above.
-- UPDATE Ma3lomat3amma SET toPublish=1, publishDate=CURRENT_DATE()
-- WHERE Ma3lomaID=<Ma3lomaID> AND ArticleID=<ArticleID>
--   AND URL='https://madraset-elshamamsa.com/articles/Ma3lomat/ExodusJourney.php' AND toPublish=0;
-- Expect exactly ONE changed row. Refresh General.php and search metadata after activation.

-- ROLLBACK / UNPUBLISH (manual review only, preserves identity, likes and counters):
-- UPDATE Ma3lomat3amma SET toPublish=0
-- WHERE Ma3lomaID=<Ma3lomaID> AND ArticleID=<ArticleID>
--   AND URL='https://madraset-elshamamsa.com/articles/Ma3lomat/ExodusJourney.php' AND toPublish=1;
-- Expect exactly ONE changed row. Keep assets; no DELETE or DROP is needed.
