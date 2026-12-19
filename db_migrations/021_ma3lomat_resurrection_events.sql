-- REVIEW ONLY. Never run automatically or through application startup.
-- Purpose: register the Ma3lomat article "ترتيب أحداث القيامة" (ResurrectionEvents.php).
-- Date: 2026-12-06. Pattern: 011_ma3lomat_exodus_journey.sql.
-- Target: 2169291_shamamsa (confirm DATABASE() below).
-- Both target tables are MyISAM with AUTO_INCREMENT primary keys and no unique URL.
-- Not transactional: take a backup of BOTH tables and use a client that stops on error.
-- Expected: one Articles row + one UNPUBLISHED Ma3lomat3amma row, or zero on rerun.
-- No schema change, deletion or counter reset. The page looks its row up by URL,
-- so the allocated IDs never need to be copied into PHP.
-- The article body is rendered from PHP (resurrection-events-body.php); ArticleBody stays NULL.
-- Prerequisite before activation: cover.png uploaded to
--   https://assets.madraset-elshamamsa.com/images/articles/Ma3lomat/ResurrectionEvents/cover.png

SET NAMES utf8mb4;
SELECT DATABASE() AS target_database;
SET @re_target_ok = (DATABASE() = '2169291_shamamsa');
SET @re_url = 'https://madraset-elshamamsa.com/articles/Ma3lomat/ResurrectionEvents.php';
SET @re_title = 'ترتيب أحداث القيامة';

-- WRITE locks serialize ID allocation/duplicate checks on these non-transactional tables.
-- If any statement fails: stop, UNLOCK TABLES, inspect both URL rows before retrying.
LOCK TABLES Articles WRITE, Ma3lomat3amma WRITE;

SELECT COUNT(*), MIN(ArticleID) INTO @re_article_count, @re_article_id
FROM Articles WHERE URL = @re_url;
SELECT COUNT(*) INTO @re_local_count
FROM Ma3lomat3amma WHERE URL = @re_url;
SELECT COUNT(*) INTO @re_matching_article
FROM Articles WHERE URL = @re_url AND Title = @re_title AND Category = 'معلومات عامة';

-- Never overwrite an existing identity or guess the next numeric ID.
INSERT INTO Articles (Title, Category, URL)
SELECT @re_title, 'معلومات عامة', @re_url
WHERE @re_target_ok = 1 AND @re_article_count = 0 AND @re_local_count = 0;
SET @re_inserted_article = ROW_COUNT();
SET @re_resolved_article = IF(@re_inserted_article = 1, LAST_INSERT_ID(),
    IF(@re_article_count = 1 AND @re_matching_article = 1, @re_article_id, NULL));

INSERT INTO Ma3lomat3amma
(ArticleID, Ma3lomaTitle, Category, Ma3lomaAuthor, URL, Tags, Summary, imageURL,
 ArticleOutline, ArticleBody, ArticleReferences, text, ma3lomaSocial, ma3lomaCounters,
 publishDate, pdfPath, isRecommended, toPublish, readingTime)
SELECT @re_resolved_article, @re_title, 'معلومة كتابية',
 '{"author":["خدام مدرسة مار إفرام السرياني"]}', @re_url,
 'القيامة، أحداث القيامة، ظهورات المسيح، القبر الفارغ، مريم المجدلية، عمواس، توما، بحر طبرية، الصعود، البشائر الأربعة',
 'من فجر الأحد لحد الصعود… أحداث القيامة بالترتيب، وآيات البشائر الأربعة جنب بعض.',
 'https://assets.madraset-elshamamsa.com/images/articles/Ma3lomat/ResurrectionEvents/cover.png',
 NULL, NULL,
 '{"References":[{"Title":"الكتاب المقدس — ترجمة فاندايك (eBible.org)","URL":"https://ebible.org/find/details.php?id=arb-vd"},{"Title":"شبهات حول القيامة — الأنبا بيشوي (الفصل الثاني)","URL":"https://st-takla.org/books/anba-bishoy/resurrection-doubts/second.html"},{"Title":"شبهات حول القيامة — الأنبا بيشوي (الفصل الخامس)","URL":"https://st-takla.org/books/anba-bishoy/resurrection-doubts/fifth.html"},{"Title":"أحداث قيامة الرب في الأناجيل الأربعة — مجلة مرقس، دير القديس أنبا مقار","URL":"https://www.stmacariusmonastery.org/old/st_mark/sm050504.htm"},{"Title":"الاتفاق بين الأناجيل، الكتاب الثالث (24–25) — القديس أغسطينوس","URL":"https://www.newadvent.org/fathers/1602324.htm"},{"Title":"تفسير إنجيل يوحنا 20 — القمص تادرس يعقوب ملطي","URL":"https://st-takla.org/pub_Bible-Interpretations/Holy-Bible-Tafsir-02-New-Testament/Father-Tadros-Yacoub-Malaty/04-Enjeel-Youhanna/Tafseer-Engeel-Yohanna__01-Chapter-20.html"},{"Title":"تفسير إنجيل يوحنا، الكتاب 12 — القديس كيرلس الكبير","URL":"https://www.tertullian.org/fathers/cyril_on_john_12_book12.htm"},{"Title":"تفسير إنجيل لوقا، الكتاب العاشر — القديس أمبروسيوس","URL":"https://www.documentacatholicaomnia.eu/02m/0339-0397,_Ambrosius,_Expositio_Evangelii_Secundum_Lucam_Libris_X_Comprehensa,_MLT.pdf"},{"Title":"أسئلة وأجوبة في الأناجيل: إلى مارينوس — يوسابيوس القيصري","URL":"https://www.roger-pearse.com/weblog/wp-content/uploads/2015/12/Eusebius_Gospel_problems_and_solutions_2010.pdf"}]}', '',
 '{"nbFb":0,"nbLikes":0,"nbTwitter":0,"nbDownload":0,"nbWhatsapp":0}',
 '{"nbViews":0}', '2026-12-06', '', 0, 0, 15
WHERE @re_target_ok = 1 AND @re_resolved_article IS NOT NULL AND @re_local_count = 0;
SET @re_inserted_local = ROW_COUNT();

SELECT @re_inserted_article AS inserted_article_rows, @re_inserted_local AS inserted_ma3lomat_rows;
SELECT ArticleID, Title, Category, URL FROM Articles WHERE URL = @re_url;
SELECT Ma3lomaID, ArticleID, Ma3lomaTitle, Category, URL, toPublish, publishDate
FROM Ma3lomat3amma WHERE URL = @re_url;
UNLOCK TABLES;

-- STOP FOR HUMAN REVIEW: exactly one row per table, matching ArticleID, toPublish=0.
-- The page renders by URL even while toPublish=0, so it can be checked on production
-- before it is listed on General.php.

-- ACTIVATION (NOT part of this migration): after the PR is deployed and cover.png returns 200.
-- UPDATE Ma3lomat3amma SET toPublish=1, publishDate=CURRENT_DATE()
-- WHERE URL='https://madraset-elshamamsa.com/articles/Ma3lomat/ResurrectionEvents.php' AND toPublish=0;
-- Expect exactly ONE changed row. Then run the article-publishing skill (sitemap, Algolia, Ask Zico).

-- ROLLBACK / UNPUBLISH (manual review only, preserves identity, likes and counters):
-- UPDATE Ma3lomat3amma SET toPublish=0
-- WHERE URL='https://madraset-elshamamsa.com/articles/Ma3lomat/ResurrectionEvents.php' AND toPublish=1;
-- Expect exactly ONE changed row. No DELETE or DROP is needed.
