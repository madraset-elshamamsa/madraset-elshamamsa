-- Add ال7 طرايق and make it لحن الشهر for January 2027. REVIEW ONLY: human execution, one section at a time.
-- Target: production site database. Confirm DATABASE() and back up Al7an, Al7anSubcategories and La7nElShahr.
-- MyISAM is not transactional. Avoid concurrent hymn edits and stop on errors or unexpected row counts.
-- Impact: one subcategory INSERT, one unpublished hymn INSERT, then separately one publication UPDATE
-- and one La7nElShahr INSERT. One UPDATE of hymn 107: a single misprinted word in verse 10
-- (ⲛ̀ⲣⲉϥⲉⲣⲟⲓⲕⲟⲛⲟⲙⲓⲛ becomes ⲡⲓⲣⲉϥⲉⲣⲟⲓⲕⲟⲛⲟⲙⲓⲛ, approved by Emad 2026-12-29).
-- Text, picture and reflection are copied from hymn 107 (Bi2o2oiny.php) after that fix, as requested.
-- CDN (bucket site-assets, all new keys, public max-age=31536000):
--   audio/al7an/7taraye2.mp3, 6153547 bytes, audio/mpeg
--   SHA256: 92a4f0df01a53026ca361e32821d294a0d4384817668891b26f9bc50369bee0e
--   images/al7an/hazzat/7taraye2-1-89a0abcf10f1.jpg
--   images/al7an/hazzat/7taraye2-2-f2efdf0f974b.jpg
--   images/al7an/hazzat/7taraye2-3-ca506c92982b.jpg
-- Hazzat: الألحان بالهزات, Deacon Osama Lotfy, pages 548-558, first two verses of ways 1 to 6.
-- 2026-12-29: CDN files uploaded after MIGRATION_APPROVED (4 new objects, 0 replaced or deleted), public SHA256 verified.
-- Deploy /al7an/44.php and /al7an/php/Monasbat/7taraye2.php before Section 2, and publish soon after it:
-- the category menu shows the new category while its hymn is still unpublished.

-- 1. Preflight. Both conflict results must be empty; ready must be 1.
SET NAMES utf8mb4;
SELECT DATABASE() AS target_database;
SELECT La7nID, La7nTitle, URL FROM Al7an WHERE La7nID = 182 OR URL = 'https://madraset-elshamamsa.com/al7an/php/Monasbat/7taraye2.php' OR La7nTitle = 'ال7 طرايق';
SELECT subCatId, SubCategory, OrderOfSubCat FROM Al7anSubcategories
WHERE subCatId = 44 OR (Monasba = 'المناسبات' AND (SubCategory = 'الأعياد السيدية الكبرى' OR OrderOfSubCat >= 3));
SELECT ID, DateMilady, La7nID FROM La7nElShahr WHERE DateMilady BETWEEN '2027-01-01' AND '2027-01-31';
SET @ways7_ready = (
  NOT EXISTS (SELECT 1 FROM Al7an WHERE La7nID = 182 OR URL = 'https://madraset-elshamamsa.com/al7an/php/Monasbat/7taraye2.php' OR La7nTitle = 'ال7 طرايق')
  AND NOT EXISTS (SELECT 1 FROM Al7anSubcategories WHERE subCatId = 44 OR (Monasba = 'المناسبات' AND (SubCategory = 'الأعياد السيدية الكبرى' OR OrderOfSubCat >= 3)))
  AND NOT EXISTS (SELECT 1 FROM La7nElShahr WHERE DateMilady BETWEEN '2027-01-01' AND '2027-01-31')
  AND (SELECT COUNT(*) FROM Al7an WHERE La7nID = 107 AND URL LIKE '%/Tasbe7a/Bi2o2oiny.php'
    AND JSON_LENGTH(la7nText, '$.la7nCoptic') = 22 AND JSON_LENGTH(la7nText, '$.la7nMo3arrab') = 22
    AND JSON_LENGTH(la7nText, '$.la7nArabic') = 22) = 1
);
SELECT @ways7_ready AS must_be_1_before_writes;

-- 2. Fix the misprint, then prepare unpublished. Run one statement at a time and check each count.
UPDATE Al7an SET la7nText = JSON_REPLACE(la7nText, '$.la7nCoptic[9]', REPLACE(JSON_UNQUOTE(JSON_EXTRACT(la7nText, '$.la7nCoptic[9]')), 'ⲛ̀ⲣⲉϥⲉⲣⲟⲓⲕⲟⲛⲟⲙⲓⲛ', 'ⲡⲓⲣⲉϥⲉⲣⲟⲓⲕⲟⲛⲟⲙⲓⲛ'))
WHERE La7nID = 107 AND @ways7_ready = 1 AND INSTR(JSON_UNQUOTE(JSON_EXTRACT(la7nText, '$.la7nCoptic[9]')), 'ⲛ̀ⲣⲉϥⲉⲣⲟⲓⲕⲟⲛⲟⲙⲓⲛ') > 0;
SELECT ROW_COUNT() AS hymn_107_fixed_must_be_1;

INSERT INTO Al7anSubcategories (subCatId, Monasba, SubCategory, OrderOfSubCat)
SELECT 44, 'المناسبات', 'الأعياد السيدية الكبرى', 3 WHERE @ways7_ready = 1;
SELECT ROW_COUNT() AS category_inserted_must_be_1;

INSERT INTO Al7an (La7nID, La7nTitle, DifficultyLevel, Monasba, SubCategory, OrderInSubCategory, URL, Keywords, Tasgil, Audio, la7nText, hazzatAndComments, la7nCard, imageURL, la7nTa2amol, la7nSocial, pdfPaths, toPublish, publishDate, TaqsArticleID)
SELECT 182, 'ال7 طرايق', 3, 'المناسبات', 'الأعياد السيدية الكبرى', 100,
  'https://madraset-elshamamsa.com/al7an/php/Monasbat/7taraye2.php',
  'ال7 طرايق، السبع طرايق، السبع طرائق، السبعة طرق، بي أوأويني انطا افمي، أيها النور الحقيقي، الأعياد السيدية الكبرى، رفع بخور باكر',
  'شمامسة كنيسة السيدة العذراء بالدقي',
  '{"AudioMemebers": [{"ServerFile": "7taraye2.mp3", "Description": "بالقبطي", "RenameString": "لحن_ال7_طرايق.mp3"}], "VideoMembers": []}',
  la7nText,
  '{"Hazzat": ["https://assets.madraset-elshamamsa.com/images/al7an/hazzat/7taraye2-1-89a0abcf10f1.jpg", "https://assets.madraset-elshamamsa.com/images/al7an/hazzat/7taraye2-2-f2efdf0f974b.jpg", "https://assets.madraset-elshamamsa.com/images/al7an/hazzat/7taraye2-3-ca506c92982b.jpg"], "Comments": ["* الهزات من كتاب (الألحان بالهزات) للدياكون أسامة لطفي", "* الطريقة السابعة هي لحن <a href=\\"https://madraset-elshamamsa.com/al7an/php/Monasbat/Eb2oroFaray7y.php\\">ابؤورو الفرايحي</a>"]}',
  '{"LoghetElLa7n": "اللحن بيتقال بالقبطي", "Byet2alEmta": ["في رفع بخور باكر الأعياد السيدية الكبرى (بعد أوشية المرضى)"], "MeenBey2olElLa7n": "الشمامسة", "MostawaSo3obetElLa7n": "3", "CommentOnMostawaSo3obetElLa7n": "ممكن يلخبط شوية في البدايات (النقل بين الألحان) و التركيب"}',
  imageURL, la7nTa2amol,
  '{"nbFb":0,"nbLikes":0,"nbTwitter":0,"nbDownload":0,"nbWhatsapp":0}', '{"Full":"","Kalam":""}', 0, '2027-01-01', 0
FROM Al7an WHERE La7nID = 107 AND @ways7_ready = 1 AND INSTR(JSON_UNQUOTE(JSON_EXTRACT(la7nText, '$.la7nCoptic[9]')), 'ⲡⲓⲣⲉϥⲉⲣⲟⲓⲕⲟⲛⲟⲙⲓⲛ') > 0
  AND EXISTS (SELECT 1 FROM Al7anSubcategories WHERE subCatId = 44 AND Monasba = 'المناسبات' AND SubCategory = 'الأعياد السيدية الكبرى');
SELECT ROW_COUNT() AS hymn_inserted_must_be_1;

-- 3. Publish and assign to January. Run only after checking the page and the CDN files.
-- Replace NULL with the actual Cairo release date, such as '2027-01-01'. Unchanged import never publishes.
SET @ways7_release_date = NULL;
UPDATE Al7an SET toPublish = 1, publishDate = @ways7_release_date
WHERE La7nID = 182 AND URL = 'https://madraset-elshamamsa.com/al7an/php/Monasbat/7taraye2.php' AND toPublish = 0 AND @ways7_release_date IS NOT NULL;
SELECT ROW_COUNT() AS released_must_be_1_on_publication_only;

INSERT INTO La7nElShahr (DateMilady, La7nID, SeasonDescription, La7nDescription)
SELECT '2027-01-01', 182, 'يناير ... شهر البداية الجديدة للسنة و عيديّ الميلاد و الغطاس',
  'و اخترنا الشهر ده لحن مميز بيتقال في رفع بخور باكر الأعياد السيدية الكبرى'
FROM Al7an WHERE La7nID = 182 AND URL = 'https://madraset-elshamamsa.com/al7an/php/Monasbat/7taraye2.php' AND toPublish = 1
  AND NOT EXISTS (SELECT 1 FROM La7nElShahr WHERE DateMilady BETWEEN '2027-01-01' AND '2027-01-31');
SELECT ROW_COUNT() AS january_inserted_must_be_1_on_publication_only;

-- 4. Verify: three text arrays with 22 rows, one recording, three hazzat images.
SELECT La7nID, La7nTitle, DifficultyLevel, SubCategory, Tasgil, toPublish, publishDate,
  JSON_LENGTH(la7nText, '$.la7nCoptic') AS coptic_rows,
  JSON_LENGTH(la7nText, '$.la7nMo3arrab') AS pronunciation_rows,
  JSON_LENGTH(la7nText, '$.la7nArabic') AS arabic_rows,
  JSON_LENGTH(Audio, '$.AudioMemebers') AS recordings,
  JSON_LENGTH(hazzatAndComments, '$.Hazzat') AS hazzat_images
FROM Al7an WHERE La7nID = 182 AND URL = 'https://madraset-elshamamsa.com/al7an/php/Monasbat/7taraye2.php';
SELECT La7nID, JSON_UNQUOTE(JSON_EXTRACT(la7nText, '$.la7nCoptic[9]')) AS verse_10 FROM Al7an WHERE La7nID IN (107, 182);
SELECT subCatId, SubCategory, OrderOfSubCat FROM Al7anSubcategories
WHERE Monasba = 'المناسبات' ORDER BY OrderOfSubCat, subCatId;
SELECT * FROM La7nElShahr WHERE DateMilady >= '2026-12-01' ORDER BY DateMilady;

-- Rollback: human review only. Unpublish the exact hymn first. Back up the added rows
-- and check likes, learned records, eLearning references, and new hymns in the category.
-- DELETE FROM La7nElShahr WHERE DateMilady = '2027-01-01' AND La7nID = 182;
-- UPDATE Al7an SET toPublish = 0 WHERE La7nID = 182 AND URL = 'https://madraset-elshamamsa.com/al7an/php/Monasbat/7taraye2.php';
-- DELETE FROM Al7an WHERE La7nID = 182 AND URL = 'https://madraset-elshamamsa.com/al7an/php/Monasbat/7taraye2.php';
-- DELETE FROM Al7anSubcategories WHERE subCatId = 44 AND Monasba = 'المناسبات' AND SubCategory = 'الأعياد السيدية الكبرى';
-- The hymn 107 fix is a correction and stays.
