-- Add اللي كينين كيهك: REVIEW ONLY. Human execution, section by section.
-- Target: production site database corresponding to 2169291_shamamsa.sql.
-- Confirm DATABASE() and take a fresh Al7an backup before any write.
-- MyISAM is not transactional: stop on any error or unexpected row count.
-- Impact: one unpublished hymn INSERT, then one publication UPDATE after release checks.
-- Source hymn 82 and all category/order records remain unchanged.
-- Text: exact last two rows of Tawzi3KeyahkSari3, including spaces, case and <br>.
-- Page: /al7an/php/Keyahk/ally-kenin-keyahk.php. Reserved ID: 178.
-- SoundCloud: https://soundcloud.com/shamamsa-mef/ally-kenin-keyahk
-- The owner will create the SoundCloud recording after CDN upload, before publication.
-- CDN inventory (2 objects, deleted 0; local files are ignored by Git):
-- cdn/audio/al7an/ally-kenin-keyahk.mp3 -> audio/al7an/ally-kenin-keyahk.mp3
--   3,283,339 bytes; audio/mpeg; SHA256 cbdf31b50739eeb376eecf21c3157739b813c6b20dc1694b9fc66234830cf620
-- cdn/images/al7an/AllyKeninHazzat.png -> images/al7an/AllyKeninHazzat.png
--   116,635 bytes; image/png; SHA256 da98e6fd53f1fdbfa991858c75f5278012b8ad0c4eb9ffc1ca894c6b29977ff2
-- Bucket: site-assets; cache for both: public, max-age=31536000.
-- Endpoint: https://da5d6373d31abff796e002a39f75bf00.r2.cloudflarestorage.com
-- Credentials: R2_ACCESS_KEY_ID and R2_SECRET_ACCESS_KEY from the local ignored .env.
-- Uploaded after MIGRATION_APPROVED on 2026-10-12: 2 objects, deleted 0.
-- Public CDN verified: HTTP 200, matching SHA256, correct MIME and one-year cache.
-- MP3 seeking verified with HTTP 206. No overwrite, sync, prune or deletion.
-- 2026-10-12: both keys absent; individual aws s3 cp --dryrun checks passed.
-- Dry-run result: planned 2, uploaded 0, deleted 0.
-- SQL review: SELECT/SET low risk; one guarded INSERT and narrow UPDATE medium risk.
-- Overall migration high risk because MyISAM writes cannot be rolled back transactionally.
-- Commented rollback DELETE is high risk and requires separate human review.
-- Recommendation: human execution only after backup, empty conflicts, source checks,
-- deployed page, CDN checks and SoundCloud availability.

-- SECTION 1: PREFLIGHT. Conflict results must be empty; placement must be 82=800, 81=900.
SET NAMES utf8mb4;
SELECT DATABASE() AS target_database;
SELECT La7nID, La7nTitle, URL FROM Al7an
WHERE La7nID = 178 OR URL = 'https://madraset-elshamamsa.com/al7an/php/Keyahk/ally-kenin-keyahk.php' OR La7nTitle = 'اللي كينين كيهك';
SELECT La7nID, La7nTitle, OrderInSubCategory FROM Al7an
WHERE Monasba = 'كيهك' AND SubCategory = 'القداس و رفع بخور'
  AND OrderInSubCategory BETWEEN 800 AND 900 ORDER BY OrderInSubCategory;
SET @ally_kenin_ready = (
  NOT EXISTS (SELECT 1 FROM Al7an WHERE La7nID = 178 OR URL = 'https://madraset-elshamamsa.com/al7an/php/Keyahk/ally-kenin-keyahk.php' OR La7nTitle = 'اللي كينين كيهك')
  AND NOT EXISTS (SELECT 1 FROM Al7an WHERE Monasba = 'كيهك' AND SubCategory = 'القداس و رفع بخور' AND OrderInSubCategory > 800 AND OrderInSubCategory <= 850)
  AND EXISTS (SELECT 1 FROM Al7anSubcategories WHERE Monasba = 'كيهك' AND SubCategory = 'القداس و رفع بخور')
  AND EXISTS (SELECT 1 FROM Al7an WHERE La7nID = 81 AND Monasba = 'كيهك' AND SubCategory = 'القداس و رفع بخور' AND OrderInSubCategory = 900)
  AND EXISTS (SELECT 1 FROM Al7an WHERE La7nID = 82 AND Monasba = 'كيهك' AND SubCategory = 'القداس و رفع بخور' AND OrderInSubCategory = 800
      AND URL = 'https://madraset-elshamamsa.com/al7an/php/Keyahk/Tawzi3KeyahkSari3.php'
      AND JSON_LENGTH(la7nText, '$.la7nArabic') = 8
      AND JSON_LENGTH(la7nText, '$.la7nCoptic') = 8
      AND JSON_LENGTH(la7nText, '$.la7nMo3arrab') = 8
      AND BINARY JSON_UNQUOTE(JSON_EXTRACT(la7nText, '$.la7nCoptic[6]')) = BINARY ' Ke nvn ke `a`I ke ictovc `ew`nac twn `ewnwn am3n =A=l  <br> =al =al do7aci o )eoc `mmon =A=l  '
      AND BINARY JSON_UNQUOTE(JSON_EXTRACT(la7nText, '$.la7nCoptic[7]')) = BINARY ' =al =al piwov fa pennov5 pe =A=l <br> I=3c P=x=c `P23ri `Mf5 cwtem eron ovoh nai nan '
      AND BINARY JSON_UNQUOTE(JSON_EXTRACT(la7nText, '$.la7nMo3arrab[6]')) = BINARY 'كى نين كى أ إى: كى استوس : اى اوناستون : اى اونون أمين الليلويا<br> الليلويا الليلويا ذوكصاصى اوثي اوس ايمون  الليلويا'
      AND BINARY JSON_UNQUOTE(JSON_EXTRACT(la7nText, '$.la7nMo3arrab[7]')) = BINARY 'الليلويا الليلويا بى اوفا بينوتى الليلويا<br> ايسوس بى اخريستوس ابشيري ام افنوتي سوتيم ايرون اووه ناي نان'
      AND BINARY JSON_UNQUOTE(JSON_EXTRACT(la7nText, '$.la7nArabic[6]')) = BINARY 'الان وكل اوان والى دهر الدهور آمين  هلليلويا<br> الليلويا الليلويا المجد لإلهنا  هلليلويا'
      AND BINARY JSON_UNQUOTE(JSON_EXTRACT(la7nText, '$.la7nArabic[7]')) = BINARY 'الليلويا الليلويا المجد لإلهنا  هلليلويا<br> يسوع المسيح ابن الله اسمعنا وارحمنا')
);
SELECT @ally_kenin_ready AS must_be_1_before_proceeding;
-- STOP unless ready=1. Keep this session open. No concurrent hymn edits during preparation.

-- SECTION 2: PREPARE. Exactly one INSERT; never update source hymn 82.
INSERT INTO Al7an (La7nID, La7nTitle, DifficultyLevel, Monasba, SubCategory,
  OrderInSubCategory, URL, Keywords, Tasgil, Audio, la7nText, hazzatAndComments,
  la7nCard, imageURL, la7nTa2amol, la7nSocial, pdfPaths, toPublish, publishDate, TaqsArticleID)
SELECT 178, 'اللي كينين كيهك', 3, 'كيهك', 'القداس و رفع بخور', 850,
  'https://madraset-elshamamsa.com/al7an/php/Keyahk/ally-kenin-keyahk.php',
  'اللي كينين كيهك، ألي كينين، ألحان كيهك، توزيع القداس الكيهكي، كي نين كي آ إي',
  'المعلم عماد معلم كنيسة السيدة العذراء بالدقي',
  '{"AudioMemebers":[{"ServerFile":"ally-kenin-keyahk.mp3","Description":"بالقبطي","RenameString":"لحن_اللي_كينين_كيهك.mp3"}],"VideoMembers":[]}',
  '{"la7nCoptic":[" Ke nvn ke `a`I ke ictovc `ew`nac twn `ewnwn am3n =A=l  <br> =al =al do7aci o )eoc `mmon =A=l  "," =al =al piwov fa pennov5 pe =A=l <br> I=3c P=x=c `P23ri `Mf5 cwtem eron ovoh nai nan "],"la7nMo3arrab":["كى نين كى أ إى: كى استوس : اى اوناستون : اى اونون أمين الليلويا<br> الليلويا الليلويا ذوكصاصى اوثي اوس ايمون  الليلويا","الليلويا الليلويا بى اوفا بينوتى الليلويا<br> ايسوس بى اخريستوس ابشيري ام افنوتي سوتيم ايرون اووه ناي نان"],"la7nArabic":["الان وكل اوان والى دهر الدهور آمين  هلليلويا<br> الليلويا الليلويا المجد لإلهنا  هلليلويا","الليلويا الليلويا المجد لإلهنا  هلليلويا<br> يسوع المسيح ابن الله اسمعنا وارحمنا"],"OtherLanguage":null}',
  '{"Hazzat":["https://assets.madraset-elshamamsa.com/images/al7an/AllyKeninHazzat.png"],"Comments":["الهزات من كتاب (الألحان بالهزات) للدياكون أسامة لطفي"]}',
  '{"LoghetElLa7n":"اللحن بيتقال بالقبطي","Byet2alEmta":["بعد المزمور 150 في توزيع القداس الكيهكي"],"MeenBey2olElLa7n":"المعلم و الشمامسة","MostawaSo3obetElLa7n":"3","CommentOnMostawaSo3obetElLa7n":""}',
  'https://assets.madraset-elshamamsa.com/images/al7an/AllyKeninHazzat.png', '',
  '{"nbFb":0,"nbLikes":0,"nbTwitter":0,"nbDownload":0,"nbWhatsapp":0}',
  '{"Full":"","Kalam":""}', 0, '2026-10-12', 0
WHERE @ally_kenin_ready = 1;
SELECT ROW_COUNT() AS hymns_inserted_must_be_1;
-- STOP on any error or count other than 1. Do not retry an already inserted row.

-- SECTION 3: HUMAN RELEASE. Deploy the PHP page and upload both approved CDN objects.
-- Verify text/hazzat, credit, difficulty, order, playback, seeking, download and SoundCloud.
-- Replace NULL with the ACTUAL release date in Africa/Cairo, e.g. '2026-10-12'.
-- Importing this file unchanged cannot publish the hymn.
SET @ally_kenin_release_date = NULL;
UPDATE Al7an SET toPublish = 1, publishDate = @ally_kenin_release_date
WHERE La7nID = 178 AND URL = 'https://madraset-elshamamsa.com/al7an/php/Keyahk/ally-kenin-keyahk.php' AND toPublish = 0
  AND Monasba = 'كيهك' AND SubCategory = 'القداس و رفع بخور' AND OrderInSubCategory = 850
  AND @ally_kenin_release_date IS NOT NULL;
SELECT ROW_COUNT() AS published_must_be_1_on_release_only;

-- SECTION 4: VERIFY. The three text counts must each be 2; preview equals the hazzat image.
SELECT La7nID, La7nTitle, DifficultyLevel, Tasgil, URL, imageURL, la7nTa2amol,
  JSON_LENGTH(la7nText, '$.la7nCoptic') AS coptic_rows,
  JSON_LENGTH(la7nText, '$.la7nMo3arrab') AS pronunciation_rows,
  JSON_LENGTH(la7nText, '$.la7nArabic') AS arabic_rows, toPublish, publishDate
FROM Al7an WHERE La7nID = 178;
SELECT La7nID, La7nTitle, OrderInSubCategory FROM Al7an
WHERE Monasba = 'كيهك' AND SubCategory = 'القداس و رفع بخور' ORDER BY OrderInSubCategory;
SELECT La7nID, JSON_LENGTH(la7nText, '$.la7nArabic') AS original_rows_must_still_be_8
FROM Al7an WHERE La7nID = 82;

-- ROLLBACK: human review and execution only. Unpublish this exact row first:
-- UPDATE Al7an SET toPublish = 0 WHERE La7nID = 178 AND URL = 'https://madraset-elshamamsa.com/al7an/php/Keyahk/ally-kenin-keyahk.php';
-- Before deletion, preserve a backup and check new references (LikedAl7an, LearntAl7an,
-- and eLearning content_path='al7an:178'). Delete only the exact newly added row:
-- DELETE FROM Al7an WHERE La7nID = 178 AND URL = 'https://madraset-elshamamsa.com/al7an/php/Keyahk/ally-kenin-keyahk.php';
-- No original text, category ordering or CDN object should be deleted or restored.
