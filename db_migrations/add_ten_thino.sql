-- Add تين ثينو: REVIEW ONLY. SQL must be executed by a human, section by section.
-- Target: the production site database corresponding to 2169291_shamamsa.sql.
-- Confirm the database name/environment and back up Al7an and Al7anSubcategories first.
-- MyISAM tables are not transactional. Stop on ANY error or unexpected row count.
-- Expected impact: 1 hymn INSERT, 1 subcategory INSERT, 3 ordering UPDATEs,
-- then 1 publication UPDATE only after the page and CDN recording are available.
-- The DOCX has 26 three-column rows. Source Coptic encoding is Avva_Shenouda.
-- Paragraph/manual breaks become <br> for the existing HTML text renderer.
-- Recording: المعلم عماد معلم كنيسة السيدة العذراء بالدقي
-- CDN key: audio/al7an/TenThino.ogg; MIME audio/ogg; cache public, max-age=31536000.
-- Upload inventory (one object, no deletions): cdn/audio/al7an/TenThino.ogg, 1,029,867 bytes.
-- Bucket: site-assets. Endpoint: https://da5d6373d31abff796e002a39f75bf00.r2.cloudflarestorage.com
-- Credentials: R2_ACCESS_KEY_ID and R2_SECRET_ACCESS_KEY from the local ignored .env.
-- Pre-upload R2 check: audio key absent; existing images/TenThino.jpg present.
-- Uploaded after MIGRATION_APPROVED on 2026-10-08: 1 object, deleted 0.
-- Public CDN verified: HTTP 200, audio/ogg, matching SHA256; seeking returns HTTP 206.
-- SHA256: 5c6498c08726e8c243339ef35436d3f628ab43bda0aebd95ff213f7483df12b1
-- SQL review: SELECTs low risk; INSERTs and narrowly scoped UPDATEs medium risk.
-- Overall multi-statement migration is high risk due to MyISAM partial-failure behavior.
-- Recommendation: human execution only after backup, preflight and deployed-media checks.
-- Deploy /al7an/42.php and /al7an/php/Tasbe7a/TenThino.php before publication.
-- Existing reflection /articles/Al7an/TenThino.php (Ta2amolID 20) is unchanged.

-- SECTION 1: preflight (read only apart from session variables).
SET NAMES utf8mb4;
SELECT DATABASE() AS target_database;
SELECT La7nID, La7nTitle, URL FROM Al7an
WHERE La7nID = 177 OR URL = 'https://madraset-elshamamsa.com/al7an/php/Tasbe7a/TenThino.php' OR La7nTitle = 'تين ثينو';
SELECT subCatId, Monasba, SubCategory, OrderOfSubCat FROM Al7anSubcategories
WHERE subCatId = 42 OR (Monasba = 'التسبحة' AND SubCategory = 'قبل الهوس الأول');
-- Both conflict result sets above MUST be empty. Expected existing order: 7=1, 8=2, 9=3, 10=4.
SELECT subCatId, Monasba, SubCategory, OrderOfSubCat FROM Al7anSubcategories
WHERE Monasba = 'التسبحة' ORDER BY OrderOfSubCat, subCatId;
SET @ten_thino_ready = (
  NOT EXISTS (SELECT 1 FROM Al7an WHERE La7nID = 177 OR URL = 'https://madraset-elshamamsa.com/al7an/php/Tasbe7a/TenThino.php' OR La7nTitle = 'تين ثينو')
  AND NOT EXISTS (SELECT 1 FROM Al7anSubcategories WHERE subCatId = 42 OR (Monasba = 'التسبحة' AND SubCategory = 'قبل الهوس الأول'))
  AND (SELECT COUNT(*) FROM Al7anSubcategories WHERE Monasba = 'التسبحة'
    AND ((subCatId = 7 AND OrderOfSubCat = 1) OR (subCatId = 8 AND OrderOfSubCat = 2)
      OR (subCatId = 9 AND OrderOfSubCat = 3) OR (subCatId = 10 AND OrderOfSubCat = 4))) = 4
  AND EXISTS (SELECT 1 FROM Ta2amolatAl7an WHERE Ta2amolID = 20
    AND URL = 'https://madraset-elshamamsa.com/articles/Al7an/TenThino.php')
);
SELECT @ten_thino_ready AS must_be_1_before_proceeding;
-- STOP if not 1. Keep this session open through Section 2. Do not run concurrent content changes.

-- SECTION 2: prepare the unpublished hymn. Each INSERT must affect exactly 1 row.
INSERT INTO Al7anSubcategories (subCatId, Monasba, SubCategory, OrderOfSubCat)
SELECT 42, 'التسبحة', 'قبل الهوس الأول', 2 WHERE @ten_thino_ready = 1;
SELECT ROW_COUNT() AS subcategories_inserted_must_be_1;

INSERT INTO Al7an (La7nID, La7nTitle, DifficultyLevel, Monasba, SubCategory,
  OrderInSubCategory, URL, Keywords, Tasgil, Audio, la7nText, hazzatAndComments,
  la7nCard, imageURL, la7nTa2amol, la7nSocial, pdfPaths, toPublish, publishDate, TaqsArticleID)
SELECT 177, 'تين ثينو', 2, 'التسبحة', 'قبل الهوس الأول', 100,
  'https://madraset-elshamamsa.com/al7an/php/Tasbe7a/TenThino.php',
  'تين ثينو، تين سينو، تين ثينو إي إبشوي، قوموا يا بني النور، تسبحة نصف الليل',
  'المعلم عماد معلم كنيسة السيدة العذراء بالدقي',
  '{"AudioMemebers":[{"ServerFile":"TenThino.ogg","Description":"بالقبطي","RenameString":"لحن_تين_ثينو_قبطي.ogg"}],"VideoMembers":[]}',
  '{"la7nCoptic":["Ten03nov `e`p2wi:<br>ni23ri `nte piovwini `ntenhwc:<br>`e`psoic `nte nigom","Hopwc `nte4er`hmot nan `m`pcw5 `nte nenyvx3","Qen `pgin`0renohi `eraten `mpek`m0o cwmatikoc","Aliovi ebolhiten pennovc `mpihvnim `nte 5eb2i","Moi nan `psoic `novmetre4ernvmfin : hopwc `ntenka5 `ntenohi `eraten `mpek`m0o:<br>`m`fnav `nte 5procevx3","Ovoh `ntenovwrp nak `e`p2wi `n5do7olojia eter`prepi :<br>ovoh `nten2a2ni `e`pxw ebol `nte nennobi eto2 : do7a ci filan0rwpe","H3ppe de `cmov `e`psoic ni`ebiaik `nte `psoic :<br>do7a ci filan`0rwpe","N3etohi `eratov qen `p3I `m`psoic :<br>qen niavl3ov `nte `p3I `mpennov5:<br>do7a ci filan0rwpe","N`hr3I qen ni`egwrh 4ai `nnetengig `e`p2wi n3e0ovab `cmov `e`psoic :<br>do7a ci filan0rwpe","Psoic e4`e`cmov `erok ebol qen ciwn :<br>f3eta40amio `n`tfe nem `pkahi :<br>do7a ci filan0rwpe  ","Mare pa5ho qwnt `mpek`m0o `psoic :<br>maka5 n3I kata pekcagi : do7a ci filan0rwpe","E4`e`I `eqovn `mpek`m0o `nge paa7iwma :<br>kata pekcagi matanqoi : do7a ci filan0rwpe","Ere na`cfotov bebi `nov`cmov `e2wp ak2an `tcaboi `enekme0m3I :<br>do7a ci filan0rwpe","Palac e4`eerovw qen nekcagi :<br>ge nekentol3 t3rov hanme0m3i ne:<br>do7a ci filan0rwpe","Marec2wpi `nge tekgig `e`fnahmet :<br>ge nekentol3 aier`epi0vmin `erwov :<br>do7a ci filan0rwpe","Aisi22wov `mpekovgai `psoic :<br>ovoh peknomoc pe tamelet3 :<br>do7a ci filan0rwpe","Ec`ewnq `nge tayvx3 ovoh ec`e`cmov `erok :<br>ovoh nekhap ev`eerbo30in `eroi :<br>do7a ci filan0rwpe","Aicwrem `m`fr35 `nov`ecwov `ea4tako :<br>kw5 `nca pekbwk ge nekentol3 `mpierpovwb2 : do7a ci filan0rwpe","Do7a Patri ke `Viw ke Ajiw Pnevmati :<br>do7a ci filan0rwpe","Ke nvn ke `a`I ke ictovc `e`wnac twn `e`wnwn am3n : do7a ci filan0rwpe","Piwov `m`fiwt nem `p23ri nem pipnevma e0ovab : icgen 5nov nem 2a `eneh `nte ni`eneh t3rov am3n : do7a ci filan0rwpe","Piwov nak pimairwmi `naja0oc :<br>piwov `ntekmav `mpar0enoc nem n3e0ovab t3rov `ntak : do7a ci filan0rwpe","Do7a ci` o monojen3c :<br>`aji`a `triac ele`3con `3mac : do7a ci filan0rwpe","Mare4twn4 `nge `fnov5: marovgwr ebol `nge ne4gagi t3rov :<br>marovfwt ebol qa`th3 `mpe4ho `nge ovon niben e0moc5 `mpe4ran e0ovab : do7a ci filan0rwpe","Peklaoc de mare42wpi qen pi`cmov :<br>`ehanan2o `n2o nem han`0ba `n`0ba ev`iri `mpekovw2","psoic ek`eaovwn `nna`cfotov:<br>ovoh ere rwi gw `mpek`cmov"],"la7nMo3arrab":["تين ثينو إيه إبشوي:<br>ني شيري إنتيه بي أوأويني إنتين هوس:<br>إيه ابتشويس إنتيه ني جوم ","هوبوس إنتيف إر إهموت نان إم إبسوتي إنتيه نين إبسيشي","خين إبجين إثرين أوهي إيراتين إمبيك إمثو سوما تيكوس","آلي أوّي إيفول هيتين بين نوس إمبي هينيم إنتيه تي إفشي","موي نان إبتشويس إن أوميت ريف إرنيم فين:<br>هوبوس إنتين كاتي إنتين أوهي إيراتين إمبيك إمثو:<br>إم إفناف إنتي تي إبروس إفشي","اووه انتين أوو أورب ناك إيه إبشوي انتي ذوكسولوجيا إتئير إبريه بي :<br>أووه انتين شاشني ايه ابكو ايفول انتيه نين نوفي اتؤش : ذو كساسي فيلان اثرو بيه","هيبيه ذي اسمو ايه ابتشويس ني إيفي أيك انتيه ابتشويس : ذو كساسي فيلان اثروبيه","ني اتؤهي ايراتو خين إبئي ام ابتشويس:<br>خين ني أفليو إنتيه إبئي إمبين نوتي :<br>ذوكساسي فيلان اثروبيه","إن إهري خين ني إيجوره فاي إن ني تين جيج إيه إبشوي ني إثؤواب إسمو إيه إبتشويس : ذوكساسي فيلان إثرو بيه","إبشويس إف إى إسمو إيروك إيفول خين سيون:<br>في إيتاف ثاميو إن إتفى نيم إبكاهى:<br>ذوكساسي فيلان إثرو بيه","ماريه باتيهو خونت امبيك امثو ابتشويس:<br>ماكاتي ني كاطا بيك ساجي : ذوكساسي فيلان إثرو بيه","إف ايه اى ايخون امبيك امثو انجيه با اكسيوما:<br>كاطا بيك ساجي ماتانخوي : ذوكساسي فيلان إثرو بيه","ايه ريه نا إسفوتو فيفي إن أو إسمو إيشوب أكشان إتسافوي إينيك ميثمي : ذوكساسي فيلان إثرو بيه","بالاس إف ايه إيروؤو خين نيك ساجي:<br>جيه نيك اندولي تيرو هان ميثمي نيه :<br>ذوكساسي فيلان إثرو بيه","ماريس شوبي انجيه تيك جيج ايه افناهميت:<br>جيه نيك اندولي آي اير ايبيثمين ايه رواوو :<br>ذوكساسي فيلان إثرو بيه","أي تشيشّؤو امبيك اوجاي ابتشويس :<br>اووه بيك نوموس بيه طاميليتي :<br>ذوكساسي فيلان إثرو بيه","اس ايه أونخ إنجيه طا ابسيشي اووه إس إيه إسمو إيروك: اووه نيك هاب إف إى إرفويثين إيروي :<br>ذوكساسي فيلان إثرو بيه","أيسوريم ام افريتي إن أوو ايسؤأو ايه أفتاكو :<br>كوتي إنسا بيك فوك جيه نيك اندولي امبي إيرب أوأوبش : ذوكساسي فيلان إثرو بيه","ذوكسابتري كيه ايّو كيه اجيو ابنفماتي :<br>ذوكساسي فيلان إثرو بيه","كيه نين كيه آ إي كي ايس توس ايه اوناس طون ايه اونون امين :<br>ذوكساسي فيلان إثرو بيه","بي أواوو ام افيوت نيم ابشيري نيم بي بنفما اثؤاب:<br>يسجين تينو نيم شا اينيه انتيه ني اينيه تيرو امين :<br>ذوكساسي فيلان إثرو بيه","بي أو اوو ناك بي ماي رومي إن آغاثوس:<br>بي أو اوو انتيك ماف امبارثينوس نيم ني اثؤواب تيرو انطاك :<br>ذوكساسي فيلان إثرو بيه","ذوكساسي أو مونوجينيس: آجيا اترياس اليسون ايماس : ذوكساسي فيلان إثرو بيه","ماريف طونف انجيه فنوتي: ماروجور ايفول انجيه نيف جاجي تيرو:<br>ماروفوت ايفول خا اتهي امبيفهو انجيه اوواون نيفين اثموستي امبيف ران اثؤواب : ذوكساسي فيلان إثرو بيه","بيك لاؤس ذيه ماريف شوبي خين بي اسمو:<br>ايهان أنشو إنشو نيم هان إثفا إن إثفا إفئيري امبيك اواوش  ","ابتشويس إك ايه آ أوأون إننا إسفوتو:<br>اووه ايه ريه روي جو امبيك اسمو"],"la7nArabic":["قوموا:<br>يا بني النور لنسبح:<br>رب القوات  ","لكي ينعم لنا بخلاص نفوسنا  ","عندما نقف أمامك جسدياً","إنزع عن عقولنا نوم الغفلة  ","أعطنا يا رب يقظة:<br>لكي نفهم كيف نقف أمامك: وقت الصلاة","و نرسل لك إلي فوق التمجيد اللائق:<br>و نفوز بغفران خطايانا الكثيرة: المجد لك يا محب البشر  ","ها باركوا الرب يا عبيد الرب: المجد لك يا محب البشر  ","القائمين في بيت الرب:<br>في ديار بيت إلهنا:<br>المجد لك يا محب البشر  ","بالليالي إرفعوا أيديكم إلي فوق أيها القديسون باركوا الرب:<br>المجد لك يا محب البشر  ","يباركك الرب من صهيون:<br>الذي خلق السماء و الأرض: المجد لك يا محب البشر","فليدنُ توسُّلي قدامك يارب: كقولك فهّمني:<br>المجد لك يا محب البشر  ","ليدخل ابتهالي أمامك:<br>ككلمتك أحيِني:<br>المجد لك يا محب البشر  ","تفيض شفتاي السبح إذا ما علمتني حقوقك:<br>المجد لك يا محب البشر  ","لساني يجيب بأقوالك:<br>لأن جميع وصاياك هي حق: المجد لك يا محب البشر","لتكن يدك لتخلّصني:<br>لأني اشتهيت وصاياك:<br>المجد لك يا محب البشر  ","إشتقت إلي خلاصك يارب:<br>و ناموسك هو تلاوتي:<br>المجد لك يا محب البشر","تحيا نفسي و تسبّحك:<br>و أحكامك تعينني:<br>المجد لك يا محب البشر","ضللتُ مثل الخروف الضال: فأطلب عبدك فأني لوصاياك لم أنسَ:<br>المجد لك يا محب البشر","المجد للأب و الأبن و الروح القدس:<br>المجد لك يا محب البشر  ","الأن و كل اوان و إلي دهر الدهور أمين:<br>المجد لك يا محب البشر","المجد للأب و الابن و الروح القدس:<br>منذ الأن و إلي أبد الأبدين كلها أمين <br>المجد لك يا محب البشر  ","المجد لك يا محب البشر الصالح: المجد لأمك العذراء و جميع قديسيك:<br>المجد لك يا محب البشر","المجد لك أيها الوحيد:<br>أيها الثالوث المقدس إرحمنا: المجد لك يا محب البشر","ليقُم الله:<br>و ليتبدد جميع أعدائه:<br>و ليهرب من قدام وجهه كل مبغضي اسمه القدوس: المجد لك يا محب البشر","وأما شعبك فليكن بالبركة: ألوف ألوف و ربوات ربوات يصنعون إرادتك","يارب إفتح شفتي:<br>و لينطق فمي بتسبحتك"],"OtherLanguage":null}',
  '{"Hazzat":[],"Comments":[]}',
  '{"LoghetElLa7n":"اللحن بيتقال بالقبطي","Byet2alEmta":["قبل الهوس الأول في تسبحة نصف الليل"],"MeenBey2olElLa7n":"","MostawaSo3obetElLa7n":"2","CommentOnMostawaSo3obetElLa7n":""}',
  'https://assets.madraset-elshamamsa.com/images/TenThino.jpg',
  '<a href="https://madraset-elshamamsa.com/articles/Al7an/TenThino.php">تأمل على لحن تين ثينو</a>',
  '{"nbFb":0,"nbLikes":0,"nbTwitter":0,"nbDownload":0,"nbWhatsapp":0}',
  '{"Full":"","Kalam":""}', 0, '2026-10-08', 0
WHERE @ten_thino_ready = 1
  AND EXISTS (SELECT 1 FROM Al7anSubcategories WHERE subCatId = 42 AND Monasba = 'التسبحة' AND SubCategory = 'قبل الهوس الأول');
SELECT ROW_COUNT() AS hymns_inserted_must_be_1;

UPDATE Al7anSubcategories
SET OrderOfSubCat = CASE subCatId WHEN 8 THEN 3 WHEN 9 THEN 4 WHEN 10 THEN 5 END
WHERE @ten_thino_ready = 1 AND Monasba = 'التسبحة'
  AND ((subCatId = 8 AND OrderOfSubCat = 2) OR (subCatId = 9 AND OrderOfSubCat = 3) OR (subCatId = 10 AND OrderOfSubCat = 4))
  AND EXISTS (SELECT 1 FROM Al7an WHERE La7nID = 177 AND URL = 'https://madraset-elshamamsa.com/al7an/php/Tasbe7a/TenThino.php' AND toPublish = 0);
SELECT ROW_COUNT() AS categories_reordered_must_be_3;

-- SECTION 3: HUMAN RELEASE STEP. Verify deployed pages, audio playback/seek/download,
-- all 26 language rows, category navigation and the reflection link first.
-- Replace NULL below with the ACTUAL release date in Africa/Cairo, e.g. '2026-10-08'.
-- NULL is intentional: importing the whole file cannot publish the hymn.
SET @ten_thino_release_date = NULL;
UPDATE Al7an SET toPublish = 1, publishDate = @ten_thino_release_date
WHERE La7nID = 177 AND URL = 'https://madraset-elshamamsa.com/al7an/php/Tasbe7a/TenThino.php' AND toPublish = 0
  AND @ten_thino_release_date IS NOT NULL
  AND EXISTS (SELECT 1 FROM Al7anSubcategories WHERE subCatId = 42 AND Monasba = 'التسبحة' AND SubCategory = 'قبل الهوس الأول');
SELECT ROW_COUNT() AS published_must_be_1_on_release_only;

-- SECTION 4: verification (read only).
SELECT La7nID, La7nTitle, DifficultyLevel, Monasba, SubCategory, URL, Tasgil,
  JSON_LENGTH(la7nText, '$.la7nCoptic') AS coptic_rows,
  JSON_LENGTH(la7nText, '$.la7nMo3arrab') AS pronunciation_rows,
  JSON_LENGTH(la7nText, '$.la7nArabic') AS arabic_rows, toPublish, publishDate
FROM Al7an WHERE La7nID = 177;
SELECT subCatId, SubCategory, OrderOfSubCat FROM Al7anSubcategories
WHERE Monasba = 'التسبحة' ORDER BY OrderOfSubCat, subCatId;

-- ROLLBACK: review and execute manually; never auto-execute.
-- Immediately unpublish with the exact hymn ID and URL if a release problem occurs.
-- UPDATE Al7an SET toPublish = 0 WHERE La7nID = 177 AND URL = 'https://madraset-elshamamsa.com/al7an/php/Tasbe7a/TenThino.php';
-- To fully remove this addition, first confirm there are no new references to hymn 177
-- (including LikedAl7an, LearntAl7an and eLearning content_path='al7an:177').
-- Preserve a backup of the added row, then remove ONLY this hymn and category:
-- DELETE FROM Al7an WHERE La7nID = 177 AND URL = 'https://madraset-elshamamsa.com/al7an/php/Tasbe7a/TenThino.php';
-- DELETE FROM Al7anSubcategories WHERE subCatId = 42 AND Monasba = 'التسبحة' AND SubCategory = 'قبل الهوس الأول';
-- Restore ordering ONLY if the current values still match this migration:
-- UPDATE Al7anSubcategories SET OrderOfSubCat = CASE subCatId WHEN 8 THEN 2 WHEN 9 THEN 3 WHEN 10 THEN 4 END
-- WHERE Monasba = 'التسبحة' AND ((subCatId = 8 AND OrderOfSubCat = 3) OR (subCatId = 9 AND OrderOfSubCat = 4) OR (subCatId = 10 AND OrderOfSubCat = 5));
-- Leave CDN objects in place; no automatic media deletion or rollback is authorized.
