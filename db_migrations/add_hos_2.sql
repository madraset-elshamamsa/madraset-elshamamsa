-- Add الهوس التاني. REVIEW ONLY: human execution, one section at a time.
-- Target: production site database. Confirm DATABASE() and back up Al7an and Al7anSubcategories.
-- MyISAM is not transactional. Avoid concurrent hymn edits and stop on errors or unexpected row counts.
-- Impact: one subcategory INSERT, one unpublished hymn INSERT, two subcategory order UPDATEs,
-- and one separate publication UPDATE. No changes to existing hymn records.
-- Source: user-provided الهوس التاني.docx (28 rows); Avva_Shenouda Coptic retained.
-- CDN: site-assets/audio/al7an/hos-2.m4a, 3780568 bytes, audio/mp4, public max-age=31536000.
-- SHA256: 346c9a356bfdee1535c19082b54e886bea96c5fb0ec2e4929469ad4287b59a55
-- AAC packet hash matches the supplied MP4.
-- 2026-11-07: uploaded after MIGRATION_APPROVED (1 object, 0 deleted).
-- Public CDN verified: matching SHA256, audio/mp4, expected length and one-year cache.
-- The player URL returns HTTP 206 for byte-range requests.
-- R2 endpoint and credentials: existing R2_ENDPOINT and R2 keys from ignored local .env.
-- 2026-11-06: key absent and dry-run passed; planned 1, uploaded 0, deleted 0.
-- Deploy /al7an/43.php and /al7an/php/Tasbe7a/hos-2.php before publication.
-- Deploy the category page before Section 2: navigation can show the category while the hymn is unpublished.
-- SoundCloud: https://soundcloud.com/shamamsa-mef/hos-2 (owner publishes separately).
-- Review: SELECT/session settings low risk; guarded INSERTs and narrow UPDATEs medium risk.
-- Combined MyISAM writes and commented rollback DELETEs require careful human review.

-- 1. Preflight. Both conflict results must be empty; ready must be 1.
SET NAMES utf8mb4;
SELECT DATABASE() AS target_database;
SELECT La7nID, La7nTitle, URL FROM Al7an WHERE La7nID = 180 OR URL = 'https://madraset-elshamamsa.com/al7an/php/Tasbe7a/hos-2.php' OR La7nTitle IN ('الهوس التاني', 'الهوس الثاني', 'الهوس الثانى');
SELECT subCatId, SubCategory, OrderOfSubCat FROM Al7anSubcategories
WHERE subCatId = 43 OR (Monasba = 'التسبحة' AND SubCategory = 'من الهوس التاني للهوس التالت');
SELECT subCatId, SubCategory, OrderOfSubCat FROM Al7anSubcategories
WHERE Monasba = 'التسبحة' ORDER BY OrderOfSubCat, subCatId;
SET @hos2_ready = (
  NOT EXISTS (SELECT 1 FROM Al7an WHERE La7nID = 180 OR URL = 'https://madraset-elshamamsa.com/al7an/php/Tasbe7a/hos-2.php' OR La7nTitle IN ('الهوس التاني', 'الهوس الثاني', 'الهوس الثانى'))
  AND NOT EXISTS (SELECT 1 FROM Al7anSubcategories WHERE subCatId = 43 OR (Monasba = 'التسبحة' AND SubCategory = 'من الهوس التاني للهوس التالت'))
  AND (SELECT COUNT(*) FROM Al7anSubcategories WHERE Monasba = 'التسبحة' AND OrderOfSubCat >= 3) = 3
  AND (SELECT COUNT(*) FROM Al7anSubcategories WHERE Monasba = 'التسبحة' AND (
    (subCatId = 8 AND OrderOfSubCat = 3 AND SubCategory = 'من الهوس الأول إلى الهوس التاني') OR
    (subCatId = 9 AND OrderOfSubCat = 4 AND SubCategory = 'من الهوس الثالث إلى الهوس الرابع') OR
    (subCatId = 10 AND OrderOfSubCat = 5 AND SubCategory = 'من الهوس الرابع إلى الختام'))) = 3
);
SELECT @hos2_ready AS must_be_1_before_writes;

-- 2. Prepare unpublished. Run one statement at a time and check each count.
INSERT INTO Al7anSubcategories (subCatId, Monasba, SubCategory, OrderOfSubCat)
SELECT 43, 'التسبحة', 'من الهوس التاني للهوس التالت', 4 WHERE @hos2_ready = 1;
SELECT ROW_COUNT() AS category_inserted_must_be_1;

INSERT INTO Al7an (La7nID, La7nTitle, DifficultyLevel, Monasba, SubCategory, OrderInSubCategory, URL, Keywords, Tasgil, Audio, la7nText, hazzatAndComments, la7nCard, imageURL, la7nTa2amol, la7nSocial, pdfPaths, toPublish, publishDate, TaqsArticleID)
SELECT 180, 'الهوس التاني', 1, 'التسبحة', 'من الهوس التاني للهوس التالت', 100,
  'https://madraset-elshamamsa.com/al7an/php/Tasbe7a/hos-2.php', 'الهوس التاني، الهوس الثاني، مزمور 135، اشكروا الرب، تسبحة نصف الليل',
  'الشماس ماثيو بطرس',
  '{"AudioMemebers":[{"ServerFile":"hos-2.m4a","Description":"بالقبطي","RenameString":"الهوس_التاني.m4a"}],"VideoMembers":[]}',
  '{"la7nCoptic":["Ovwnh `ebol `mPu:<br>ge ovxr3ctoc ov`aja0oc pe all3lovi`a:<br>ge pe4nai 2op 2a `eneh","Ovwnh `ebol `mF5 `nte ninov5 =a=l:<br>ge pe4nai 2op 2a `eneh","Ovwnh `ebol `mPu `nte niu =a=l:<br>ge pe4nai 2op 2a `eneh","F3et`iri `nhanni25 `n`2f3ri `mmavat4 =a=l:<br>ge pe4nai 2op 2a `eneh","F3eta40ami`o `nnif3ov`i qen ovka5 =a=l:<br>ge pe4nai 2op 2a `eneh","F3et4tagro `mpikahi higen nimwov =a=l:<br>ge pe4nai 2op 2a `eneh","F3eta40ami`o `nhanni25 `nre4 erovwini `mmavat4 =a=l:<br>ge pe4nai 2op 2a `eneh","`Fr3 `eover2i2i `nte pi`ehoov =a=l:<br>ge pe4nai 2op 2a `eneh","Piioh nem niciov ev`e7ovci`a `nte pi`egwrh =a=l:<br>ge pe4nai 2op 2a `eneh","F3eta42ari `ena X3mi nem nov2amici =a=l:<br>ge pe4nai 2op 2a `eneh","Ovoh a4`ini `mP=c=l `ebol qen tovm35 =a=l:<br>ge pe4nai 2op 2a `eneh","Qen ovgig ec`amahi nem ov2wb2 e4soci =a=l:<br>ge pe4nai 2op 2a `eneh","F3eta4fwrg `m`fiom `n2ari qen han fwrg =a=l:<br>ge pe4nai 2op 2a `eneh","Ovoh a4`ini `mP=c=l `em3r qen te4m35 =a=l:<br>ge pe4nai 2op 2a `eneh","Ovoh a4borber `mFara`w nem te4gom t3rc:<br>`e`fiom `n2ari =a=l:<br>ge pe4nai 2op 2a `eneh","F3eta4`ini `mpe4laoc `ebol `n`hr3i hi `p2a4e =a=l:<br>ge pe4nai 2op 2a `eneh","F3eta4`ini `novmwov `ebol qen ovpetra `nkoh `n2wt =a=l:<br>ge pe4nai 2op 2a `eneh","F3eta42ari `ehanni25 `novrwov =a=l:<br>ge pe4nai 2op 2a `eneh","Ovoh a4qwteb `nhanovrwov evoi `n`2f3ri =a=l:<br>ge pe4nai 2op 2a `eneh","C3wn `povro `nte Niamorreoc =a=l:<br>ge pe4nai 2op 2a `eneh","Nem Wj `povro `nte `)bacan =a=l:<br>ge pe4nai 2op 2a `eneh","A45 `mpovkahi ev`kl3ronomi`a =a=l:<br>ge pe4nai 2op 2a `eneh","Ev`kl3ronomia `mpe4bwk Pi=c=l =a=l:<br>ge pe4nai 2op 2a `eneh","` N`hr3i qen pen0ebio a4erpenmev`i `nge Pu =a=l:<br>ge pe4nai 2op 2a `eneh","Ovoh a4cotton `ebol qen nengig `nte nengagi =a=l:<br>ge pe4nai 2op 2a `eneh","F3et5 `qre `ncar7 niben etonq =a=l:<br>ge pe4nai 2op 2a `eneh","Ovwnh `ebol `mF5 `nte `tfe =a=l:<br>ge pe4nai 2op 2a `eneh","Ovwnh `ebol `mPu `nte niu ge ovxr3ctoc ovaja0oc pe =a=l:<br>ge pe4nai 2op 2a `eneh"],"la7nMo3arrab":["أوؤنه إيفول إم إبشويس:<br>جي أوإخريستوس أوآغاثوس بي الليلويا:<br><br>جي بيف ناى شوب شا إينيه","أوؤنه إيفول إم إفنوتى إنتي نينوتى الليلويا:<br>جي بيف ناى شوب شا إينيه","أوؤنه إيفول إم إبشويس إنتي نيشويس الليلويا:<br>جي بيف ناى شوب شا إينيه","فى إتئيرى إنهان نيشتى إن إشفيرى إممافاطف الليلويا:<br>جي بيف ناى شوب شا إينيه","فى إيطاف ثاميو إن نيفيؤيى خين أو كاتى الليلويا:<br>جي بيف ناى شوب شا إينيه","فى إيطاف طاجرو إمبى كاهى هيجين نيمؤو الليلويا:<br>جي بيف ناى شوب شا إينيه","فى إيطاف ثاميو إن هان نيشتى إنريف إير أؤوينى إممافاطف الليلويا:<br>جي بيف ناى شوب شا إينيه","إفرى إيه او إيرشيشى إنتيه بى إيهوؤ الليلويا:<br>جي بيف ناى شوب شا إينيه","بيّو نيم نيسيّو إف إكسوسيّا إنتي بى إيجوره الليلويا:<br><br>جي بيف ناى شوب شا إينيه","فى إيطاف شارى إينا كيمى نيم نو شاميسى الليلويا:<br>جي بيف ناى شوب شا إينيه","أووه أفئينى إمبى إسرائيل إيفول خين توميتى الليلويا:<br>جي بيف ناى شوب شا إينيه","خين أوجيح إيس آماهى نيم أوشوبش إفتشوسى الليلويا:<br>جي بيف ناى شوب شا إينيه","فى إيطاف فورج إم إفيوم إنشارى خين هان فورج الليلويا:<br><br>جي بيف ناى شوب شا إينيه","أووه أفئينى إمبى إسرائيل إيمير خين تيف ميتى الليلويا:<br>جي بيف ناى شوب شا إينيه","أووه أف فورفير إم فاراؤو نيم تيف جوم تيرس:<br><br>إيه إفيوم إنشارى الليلويا:<br>جي بيف ناى شوب شا إينيه","فى إيطاف إينى إمبيف لاؤس إيفول إن إهرى هى إبشافيه الليلويا:<br>جي بيف ناى شوب شا إينيه","فى إيطاف إينى إنؤمؤو إيفول خين أوبيترا إنكوه إن شوت الليلويا:<br>جي بيف ناى شوب شا إينيه","فى إيطاف شارى إيهان نيشتى إن أورؤو الليلويا:<br>جي بيف ناى شوب شا إينيه","أووه أفخوتيب إنهان أورؤو إفؤى إن إشفيرى الليلويا:<br><br>جي بيف ناى شوب شا إينيه","سيون إبؤرو إنتيه نى آموريؤس الليلويا:<br>جي بيف ناى شوب شا إينيه","نيم أوج إبؤرو إنتيه إثفاسان الليلويا:<br>جي بيف ناى شوب شا إينيه","أفتى إمبو كاهى إف إكليرونوميا الليلويا:<br>جي بيف ناى شوب شا إينيه","إف إكليرونوميا إم بيف فوك بى إسرائيل الليلويا:<br>جي بيف ناى شوب شا إينيه","إن إهرى خين بين ثيفيو أفئير بين ميفئى إنجي إبشويس الليلويا:<br>جي بيف ناى شوب شا إينيه","أووه أفسوت تين إيفول خين نين جيج إنتي نين جاجى الليلويا:<br><br>جي بيف ناى شوب شا إينيه","في إيتي إخرى إنساركس نيفين إتؤنخ الليلويا:<br>جي بيف ناى شوب شا إينيه","أؤونه إيفول إم إفنوتى إنتي إتفي الليلويا:<br>جي بيف ناى شوب شا إينيه","أؤونه إيفول إم إبشويس إنتي نى شويس جي أو إخرستوس أو آغاثوس بي الليلويا:<br>جي بيف ناى شوب شا إينيه"],"la7nArabic":["اشكروا الرب:<br>لأنه صالح وخيرّ الليلويا:<br><br><br>لأن إلى الأبد رحمته","اشكروا إله الآلهة الليلويا:<br><br>لأن إلى الأبد رحمته","اشكروا رب الأرباب الليلويا:<br><br>لأن إلى الأبد رحمته","الصانع العجائب العظام وحده الليلويا:<br>لأن إلى الأبد رحمته","الذي خلق السموات بفهم الليلويا:<br>لأن إلى الأبد رحمته","الذي ثبّت الأرض على المياه الليلويا:<br>لأن إلى الأبد رحمته","الذي خلق نَيّرين عظيمين وحده الليلويا:<br><br>لأن إلى الأبد رحمته","الشمس لحكم النهار الليلويا:<br><br>لأن إلى الأبد رحمته","القمر و النجوم لحكم الليل<br>الليلويا:<br><br>لأن إلى الأبد رحمته","الذي ضرب المصريين مع أبكارهم الليلويا:<br>لأن إلى الأبد رحمته","وأخرج إسرائيل مَن وسطهم الليلويا:<br>لأن إلى الأبد رحمته","بيدٍ عزيزة وذراعٍ عالية الليلويا:<br><br>لأن إلى الأبد رحمته","الذي شقّ البحر الأحمر إلى أقسام الليلويا:<br><br>لأن إلى الأبد رحمته","و أجاز إسرائيل في وسطه الليلويا:<br>لأن إلى الأبد رحمته","وطرح فرعون وكل قوته:<br><br><br>في البحر الأحمر الليلويا:<br>لأن إلى الأبد رحمته","الذي أخرج شعبه إلى البرية الليلويا:<br><br>لأن إلى الأبد رحمته","الذي أخرج ماء من صخرة صمّاء الليلويا:<br><br>لأن إلى الأبد رحمته","الذي ضرب ملوكاٌ عظماء الليلويا:<br>لأن إلى الأبد رحمته","وقتَل ملوكاٌ عجيبين الليلويا:<br><br><br>لأن إلى الأبد رحمته","سيحون ملك الأموريين الليلويا:<br><br>لأن إلى الأبد رحمته","وعوج ملك باشان الليلويا:<br><br>لأن إلى الأبد رحمته","أعطي أرضَهم ميراثاٌ الليلويا :<br><br>لأن إلى الأبد رحمته","ميراثاٌ لعبدِه إسرائيل الليلويا :<br><br>لأن إلى الأبد رحمته","في تواضعنا ذََكَرَنا الرب الليلويا :<br><br><br>لأن إلى الأبد رحمته","و خلَّصَنا من أيدي أعدائنا الليلويا:<br><br>لأن إلى الأبد رحمته","الذي يعطى طعاماٌ لكل جسد حي الليلويا:<br>لأن إلى الأبد رحمته","احمدوا إله السماء الليلويا :<br><br>لأن إلى الأبد رحمته","احمدوا ربَ الأرباب لأنه طيب و صالح الليلويا :<br><br>لأن إلى الأبد رحمته"],"OtherLanguage":null}',
  '{"Hazzat":[],"Comments":[]}',
  '{"LoghetElLa7n":"اللحن بيتقال بالقبطي و ممكن بالعربي","Byet2alEmta":["في تسبحة نصف الليل بعد الهوس الأول"],"MeenBey2olElLa7n":"المعلم و الشمامسة","MostawaSo3obetElLa7n":"1","CommentOnMostawaSo3obetElLa7n":""}', '', '',
  '{"nbFb":0,"nbLikes":0,"nbTwitter":0,"nbDownload":0,"nbWhatsapp":0}', '{"Full":"","Kalam":""}', 0, '2026-11-06', 0
WHERE @hos2_ready = 1 AND EXISTS (SELECT 1 FROM Al7anSubcategories
  WHERE subCatId = 43 AND Monasba = 'التسبحة' AND SubCategory = 'من الهوس التاني للهوس التالت');
SELECT ROW_COUNT() AS hymn_inserted_must_be_1;

UPDATE Al7anSubcategories SET OrderOfSubCat = CASE subCatId WHEN 9 THEN 5 WHEN 10 THEN 6 END
WHERE @hos2_ready = 1 AND Monasba = 'التسبحة'
  AND ((subCatId = 9 AND OrderOfSubCat = 4) OR (subCatId = 10 AND OrderOfSubCat = 5))
  AND EXISTS (SELECT 1 FROM Al7an WHERE La7nID = 180 AND URL = 'https://madraset-elshamamsa.com/al7an/php/Tasbe7a/hos-2.php' AND toPublish = 0);
SELECT ROW_COUNT() AS categories_shifted_must_be_2;

-- 3. Publish only after deploying pages, checking CDN and confirming SoundCloud.
-- Replace NULL with the actual Cairo release date. Unchanged import never publishes.
SET @hos2_release_date = NULL;
UPDATE Al7an SET toPublish = 1, publishDate = @hos2_release_date
WHERE La7nID = 180 AND URL = 'https://madraset-elshamamsa.com/al7an/php/Tasbe7a/hos-2.php' AND toPublish = 0
  AND @hos2_release_date IS NOT NULL
  AND (SELECT COUNT(*) FROM Al7anSubcategories WHERE Monasba = 'التسبحة' AND (
    (subCatId = 43 AND OrderOfSubCat = 4 AND SubCategory = 'من الهوس التاني للهوس التالت') OR
    (subCatId = 9 AND OrderOfSubCat = 5) OR (subCatId = 10 AND OrderOfSubCat = 6))) = 3;
SELECT ROW_COUNT() AS released_must_be_1_on_publication_only;

-- 4. Verify: three text arrays with 28 rows, one audio, no hazzat or reflection.
SELECT La7nID, La7nTitle, DifficultyLevel, Tasgil, toPublish, publishDate,
  JSON_LENGTH(la7nText, '$.la7nCoptic') AS coptic_rows,
  JSON_LENGTH(la7nText, '$.la7nMo3arrab') AS pronunciation_rows,
  JSON_LENGTH(la7nText, '$.la7nArabic') AS arabic_rows,
  JSON_LENGTH(Audio, '$.AudioMemebers') AS recordings,
  JSON_LENGTH(hazzatAndComments, '$.Hazzat') AS hazzat_count, la7nTa2amol
FROM Al7an WHERE La7nID = 180 AND URL = 'https://madraset-elshamamsa.com/al7an/php/Tasbe7a/hos-2.php';
SELECT subCatId, SubCategory, OrderOfSubCat FROM Al7anSubcategories
WHERE Monasba = 'التسبحة' ORDER BY OrderOfSubCat, subCatId;

-- Rollback: human review only. Unpublish the exact hymn first. Back up the added rows
-- and check likes, learned records, eLearning references, and new hymns in the category.
-- UPDATE Al7an SET toPublish = 0 WHERE La7nID = 180 AND URL = 'https://madraset-elshamamsa.com/al7an/php/Tasbe7a/hos-2.php';
-- DELETE FROM Al7an WHERE La7nID = 180 AND URL = 'https://madraset-elshamamsa.com/al7an/php/Tasbe7a/hos-2.php';
-- DELETE FROM Al7anSubcategories WHERE subCatId = 43 AND Monasba = 'التسبحة' AND SubCategory = 'من الهوس التاني للهوس التالت';
-- After reviewing the backup and confirming no later order changes, restore the shifted rows:
-- UPDATE Al7anSubcategories SET OrderOfSubCat = CASE subCatId WHEN 9 THEN 4 WHEN 10 THEN 5 END
-- WHERE Monasba = 'التسبحة' AND ((subCatId = 9 AND OrderOfSubCat = 5) OR (subCatId = 10 AND OrderOfSubCat = 6));
