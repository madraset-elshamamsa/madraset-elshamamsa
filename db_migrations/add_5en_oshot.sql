-- Add خين أوشوت: REVIEW ONLY. Human execution, section by section.
-- Target: the production site database corresponding to 2169291_shamamsa.sql.
-- Confirm DATABASE() and take a fresh Al7an backup before any write.
-- MyISAM is not transactional. Stop on errors or unexpected row counts.
-- Impact: 1 unpublished hymn INSERT; later 1 narrow publication UPDATE.
-- Existing hymns, category records and order values remain unchanged.
-- Source: خين أوشوت.docx, nine Coptic/pronunciation/Arabic rows.
-- Preserve Avva_Shenouda encoding and whitespace; OOXML paragraph/manual breaks become <br>.
-- Hazzat: original attached PNG, no caption/comment, also used for preview.
-- Page: /al7an/php/Tasbe7a/5en-oshot.php, hymn ID 179.
-- SoundCloud: https://soundcloud.com/shamamsa-mef/5en-oshot-1
-- Existing player appends -1 for multiple recordings; no shared-player change required.
-- Owner creates SoundCloud recording after CDN upload, before publication.
-- CDN inventory: 4 unchanged objects; individual aws s3 cp only; deleted 0.
-- audio/al7an/5en-oshot-1.ogg: 298535 bytes, audio/ogg, SHA256 1cd6bb7a13eb7a57540388565cb49bbd71fef3f3241f6a0e88e2dbea4d42caaa
-- audio/al7an/5en-oshot-2.ogg: 748594 bytes, audio/ogg, SHA256 f8da72b0cb80ae76cb026871c3da6138191cb0ebc38594433d015991b60420be
-- audio/al7an/5en-oshot-damg.ogg: 399168 bytes, audio/ogg, SHA256 77cad5055ea9b6482999b049b9b34fda190af63d827290f9a33760b1ea0ef81b
-- images/al7an/5en-oshot-hazzat.png: 691541 bytes, image/png
-- SHA256 b3ab493d866736d080337e445996c7bc51957c6c08ff784e4fdffd337eaf9af3
-- Stage under the same paths in ignored cdn/. Originals remain unchanged.
-- Bucket: site-assets; cache for every object: public, max-age=31536000.
-- Endpoint: https://da5d6373d31abff796e002a39f75bf00.r2.cloudflarestorage.com
-- Credentials: R2_ACCESS_KEY_ID and R2_SECRET_ACCESS_KEY from ignored local .env.
-- Uploaded after MIGRATION_APPROVED on 2026-11-03: 4 objects, deleted 0.
-- Public CDN verified: matching SHA256, MIME/length, one-year cache for every file.
-- All three audio recordings support seeking (HTTP 206). No overwrite/sync/prune/deletion.
-- 2026-11-03: all four keys absent; individual upload dry-runs reviewed.
-- Dry-run totals: planned 4, uploaded 0, deleted 0.
-- SQL review: SELECT/SET low risk; guarded INSERT and narrow UPDATE medium risk.
-- Multi-statement MyISAM operation high risk; commented rollback DELETE high risk.
-- Recommendation: human execution after backup and successful preflight;
-- publication only after deployment, CDN checks and SoundCloud availability.

-- SECTION 1: PREFLIGHT. Conflict result must be empty; Hos1 must remain at order 100.
SET NAMES utf8mb4;
SELECT DATABASE() AS target_database;
SELECT La7nID, La7nTitle, URL FROM Al7an
WHERE La7nID = 179 OR URL = 'https://madraset-elshamamsa.com/al7an/php/Tasbe7a/5en-oshot.php' OR La7nTitle = 'خين أوشوت';
SELECT La7nID, La7nTitle, OrderInSubCategory FROM Al7an
WHERE Monasba = 'التسبحة' AND SubCategory = 'من الهوس الأول إلى الهوس التاني'
ORDER BY OrderInSubCategory;
SET @khen_oshot_ready = (
  NOT EXISTS (SELECT 1 FROM Al7an WHERE La7nID = 179 OR URL = 'https://madraset-elshamamsa.com/al7an/php/Tasbe7a/5en-oshot.php' OR La7nTitle = 'خين أوشوت')
  AND NOT EXISTS (SELECT 1 FROM Al7an WHERE Monasba = 'التسبحة' AND SubCategory = 'من الهوس الأول إلى الهوس التاني' AND OrderInSubCategory > 100 AND OrderInSubCategory <= 150)
  AND EXISTS (SELECT 1 FROM Al7an WHERE La7nID = 143 AND Monasba = 'التسبحة'
    AND SubCategory = 'من الهوس الأول إلى الهوس التاني' AND OrderInSubCategory = 100
    AND URL = 'https://madraset-elshamamsa.com/al7an/php/Tasbe7a/Hos1.php')
  AND EXISTS (SELECT 1 FROM Al7anSubcategories WHERE subCatId = 8
    AND Monasba = 'التسبحة' AND SubCategory = 'من الهوس الأول إلى الهوس التاني')
);
SELECT @khen_oshot_ready AS must_be_1_before_proceeding;
-- STOP unless ready=1. Keep the same session and avoid concurrent hymn edits.

-- SECTION 2: PREPARE. Exactly one unpublished INSERT; no original hymn changes.
INSERT INTO Al7an (La7nID, La7nTitle, DifficultyLevel, Monasba, SubCategory,
  OrderInSubCategory, URL, Keywords, Tasgil, Audio, la7nText, hazzatAndComments,
  la7nCard, imageURL, la7nTa2amol, la7nSocial, pdfPaths, toPublish, publishDate, TaqsArticleID)
SELECT 179, 'خين أوشوت', 2, 'التسبحة', 'من الهوس الأول إلى الهوس التاني', 150,
  'https://madraset-elshamamsa.com/al7an/php/Tasbe7a/5en-oshot.php',
  'خين أوشوت، خين اوشوت، قطعاً انقطع ماء البحر، ألحان تسبحة نصف الليل، الهوس الأول',
  'المعلم عماد معلم كنيسة السيدة العذراء بالدقي',
  '{"AudioMemebers":[{"ServerFile":"5en-oshot-1.ogg","Description":"الربع الأول","RenameString":"خين_أوشوت_الربع_الأول.ogg"},{"ServerFile":"5en-oshot-2.ogg","Description":"الربع التاني للآخر","RenameString":"خين_أوشوت_الربع_التاني_للآخر.ogg"},{"ServerFile":"5en-oshot-damg.ogg","Description":"دمج","RenameString":"خين_أوشوت_دمج.ogg"}],"VideoMembers":[]}',
  '{"la7nCoptic":["Qen ov2wt a42wt:<br>`nge pimwov `nte `fiom:<br>ovoh `fnovn et23k:<br>a42wpi `novma`mmo2i","Ovkahi `na0ovwnh:<br>a`fr3i 2ai higw4:<br>ovmwit `natcini:<br>avmo2i hiwt4","Ovmwov e4b3l `ebol:<br>a4`ohi `erat4:<br>qen ovhwb `n`2f3ri:<br>`mparado7on","Fara`w nem ne4harma:<br>avwmc `epec3t:<br>nen23ri `mP=c=l:<br>averginior `m`fiom","`Ena4hwc qagwov pe:<br>`nge Mw`vc3c pi`prof3t3c:<br>2a`nte4sitov `eqovn:<br>hi `p2a4e `nCina","`Enavhwc `eF5:<br>qen tai hwd3 `mberi:<br>ge marenhwc `ePu:<br>ge qen ov`wov jar a4si`wov","Hiten nievx3:<br>`nte Mw`vc3c piarx3 `prof3t3c:<br>Pu ari`hmot nan:<br>`mpixw `ebol `nte nennobi","Hiten niprecbia:<br>`nte 50e`otokoc =e=0=v Maria:<br>Pu ari`hmot nan:<br>`mpixw `ebol `nte nennobi","Tenovw2t `mmok `w P=x=c:<br>nem Pekiwt `n`aja0oc:<br>nem P=p=n=a =e=0=v:<br>ge ak`i akcw5 `mmon"],"la7nMo3arrab":["خين أوشوت أفشوت:<br>إنجي بى مؤو إنتي إفيوم: أووه إفنون إتشيك:<br>أفشوبى إنؤما إمموشى","أوكاهى إن أؤوونه:<br>آ إفرى شاى هيجوف:<br>أو مويت إن أتسينى:<br>أف موشى هيوتف","أومؤو إف فيل إيفول:<br>أفؤهى إيراتف:<br>خين أوهوب إن إشفيرى:<br>إمباراذوكسون","فاراؤو نيم نيف هارما:<br>أفؤمس إيبيسيت:<br>نين شيرى إمبى إسرائيل:<br>أفئير جينيور إم إفيوم","إيناف هوس خاجؤو بي:<br>إنجي مويسيس بى إبروفيتيس:<br><br>شا إنتيف إتشى تو إيخون:<br>هى إبشافي إنسينا","إيناف هوس إي إفنوتى:<br>خين طاى هوذى إمفيرى:<br>جي مارين هوس إي إبشويس:<br>جيه خين أوأوأو غار أفتشى أوأو","هيتين نى إفشى:<br>إنتي مويسيس بى أرشى إبروفيتيس:<br>إبشويس آرى إهموت نان:<br>إمبيكو إيفول إنتي نين نوفى","هيتين نى إبريسفيا:<br>إنتي تى ثيؤطوكوس إثؤواب ماريا:<br>إبشويس آرى إهموت نان: إمبيكو إيفول إنتي نين نوفى","تين أؤوشت إمموك أو بيخرستوس:<br>نيم بيك يوت إن أغاثوس:<br>نيم بى إبنيفما إثؤواب:<br>جي أكئى أكسوتى إممون"],"la7nArabic":["قطعاً انقطع:<br>ماء البحر:<br>و العمق العميق:<br>صار مسلكاً","أرض غير ظاهرة:<br>أشرقت الشمس عليها:<br>و طريق غير مسلوكة:<br>مشوا عليها","ماء مُنحَلّ:<br>وقف:<br>بفعل عجيب:<br>معجز","غرق فرعون:<br>و مركباته:<br>و عَبَرَ:<br>بنو إسرائيل البحر","و كان موسى النبي:<br>يُسبح قدامهم:<br><br>حتى أدخلهم:<br>بريَة سيناء","و كانوا يسبحون اللَه:<br>بهذه التسبحة الجديدة:<br>قائلين فلنسبح الرب:<br>لأنه بالمجد تمجًّد","بصلوات:<br>موسى رئيس الأنبياء:<br><br>يا رب أنعم لنا:<br>بمغفرة خطايانا","بشفاعات:<br>والدةِ الإله القديسة مريم:<br><br>يار ب أنعم لنا:<br>بمغفرة خطايانا","نسجد لك أيها المسيح:<br><br>مع أبيك الصالح:<br>و الروح القدس:<br>لأنك أتيت وخلصتنا"],"OtherLanguage":null}',
  '{"Hazzat":["https://assets.madraset-elshamamsa.com/images/al7an/5en-oshot-hazzat.png"],"Comments":[]}',
  '{"LoghetElLa7n":"اللحن بيتقال بالقبطي","Byet2alEmta":["بعد الهوس الأول في تسبحة نصف الليل"],"MeenBey2olElLa7n":"المعلم و الشمامسة","MostawaSo3obetElLa7n":"2","CommentOnMostawaSo3obetElLa7n":""}',
  'https://assets.madraset-elshamamsa.com/images/al7an/5en-oshot-hazzat.png', '',
  '{"nbFb":0,"nbLikes":0,"nbTwitter":0,"nbDownload":0,"nbWhatsapp":0}',
  '{"Full":"","Kalam":""}', 0, '2026-11-03', 0
WHERE @khen_oshot_ready = 1;
SELECT ROW_COUNT() AS hymns_inserted_must_be_1;
-- STOP on any error or unexpected row count. Do not retry an existing row.

-- SECTION 3: HUMAN RELEASE. Deploy the PHP page first; use the existing player.
-- Upload four media objects after approval, and create the SoundCloud recording.
-- Verify all language rows, image without caption, labels, credit, order,
-- playback/seek/download for all three recordings, and the exact SoundCloud URL.
-- Replace NULL with the ACTUAL release date in Africa/Cairo, e.g. '2026-11-03'.
-- Importing this file unchanged cannot publish the hymn.
SET @khen_oshot_release_date = NULL;
UPDATE Al7an SET toPublish = 1, publishDate = @khen_oshot_release_date
WHERE La7nID = 179 AND URL = 'https://madraset-elshamamsa.com/al7an/php/Tasbe7a/5en-oshot.php' AND toPublish = 0
  AND Monasba = 'التسبحة' AND SubCategory = 'من الهوس الأول إلى الهوس التاني'
  AND OrderInSubCategory = 150 AND @khen_oshot_release_date IS NOT NULL;
SELECT ROW_COUNT() AS published_must_be_1_on_release_only;

-- SECTION 4: VERIFY. Text counts 9 each, audio count 3, hazzat count 1, comment count 0.
SELECT La7nID, La7nTitle, DifficultyLevel, Tasgil, URL, imageURL, la7nTa2amol,
  JSON_LENGTH(la7nText, '$.la7nCoptic') AS coptic_rows,
  JSON_LENGTH(la7nText, '$.la7nMo3arrab') AS pronunciation_rows,
  JSON_LENGTH(la7nText, '$.la7nArabic') AS arabic_rows,
  JSON_LENGTH(Audio, '$.AudioMemebers') AS recording_count,
  JSON_LENGTH(hazzatAndComments, '$.Hazzat') AS hazzat_count,
  JSON_LENGTH(hazzatAndComments, '$.Comments') AS comment_count, toPublish, publishDate
FROM Al7an WHERE La7nID = 179;
SELECT La7nID, La7nTitle, OrderInSubCategory FROM Al7an
WHERE Monasba = 'التسبحة' AND SubCategory = 'من الهوس الأول إلى الهوس التاني'
ORDER BY OrderInSubCategory;

-- ROLLBACK: human review/execution only. Unpublish the exact newly added row first:
-- UPDATE Al7an SET toPublish = 0 WHERE La7nID = 179 AND URL = 'https://madraset-elshamamsa.com/al7an/php/Tasbe7a/5en-oshot.php';
-- Before deletion, back up the row and check references in LikedAl7an, LearntAl7an,
-- and eLearning content_path='al7an:179'. Then remove only this new row if appropriate:
-- DELETE FROM Al7an WHERE La7nID = 179 AND URL = 'https://madraset-elshamamsa.com/al7an/php/Tasbe7a/5en-oshot.php';
-- No original text, category ordering or CDN object should be deleted or restored.
