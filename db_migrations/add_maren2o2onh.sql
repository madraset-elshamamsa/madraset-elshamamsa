-- Add مارين أوأونه. REVIEW ONLY: human execution, one section at a time.
-- Target: production site database corresponding to 2169291_shamamsa.sql.
-- Confirm DATABASE() and take a fresh Al7an backup before writes.
-- Al7an uses MyISAM. Avoid concurrent hymn edits and stop on errors or unexpected row counts.
-- Expected writes: one unpublished hymn INSERT and, at release, one narrow UPDATE.
-- Source: مارين أوأونه.docx, 12 rows in each language. Paragraph breaks become <br>.
-- CDN: stage the supplied مارين أوأونه.m4a at cdn/audio/al7an/maren2o2onh.m4a.
-- Bucket/key: site-assets/audio/al7an/maren2o2onh.m4a (2,976,811 bytes, audio/mp4).
-- Cache-Control: public, max-age=31536000.
-- SHA256: 34eb191f024cc5f9387e41a6d0223201c1aead419e33e2a406c0e2a830c4473f.
-- R2 endpoint and credentials: R2_ENDPOINT, R2_ACCESS_KEY_ID and R2_SECRET_ACCESS_KEY from ignored .env.
-- 2026-11-18: uploaded one approved object with overwrite protection.
-- Public CDN verified: matching SHA256, MIME type, length, cache policy and HTTP 206 for the player URL.
-- SoundCloud: https://soundcloud.com/shamamsa-mef/maren2o2onh

-- 1. Preflight in the same session used for the insert. Conflicts must be empty and ready must be 1.
SET NAMES utf8mb4;
SELECT DATABASE() AS target_database;
SET @maren_url = CONVERT('https://madraset-elshamamsa.com/al7an/php/Tasbe7a/maren2o2onh.php' USING utf8mb3) COLLATE utf8mb3_unicode_ci;
SET @maren_title = CONVERT('مارين أوأونه' USING utf8mb3) COLLATE utf8mb3_unicode_ci;
SET @maren_monasba = CONVERT('التسبحة' USING utf8mb3) COLLATE utf8mb3_unicode_ci;
SET @maren_category = CONVERT('من الهوس التاني للهوس التالت' USING utf8mb3) COLLATE utf8mb3_unicode_ci;
SELECT La7nID, La7nTitle, URL FROM Al7an
WHERE La7nID = 181 OR URL = @maren_url OR La7nTitle = @maren_title;
SELECT La7nID, La7nTitle, OrderInSubCategory, toPublish FROM Al7an
WHERE Monasba = @maren_monasba AND SubCategory = @maren_category
ORDER BY OrderInSubCategory, La7nID;
SET @maren_ready = (
  NOT EXISTS (SELECT 1 FROM Al7an WHERE La7nID = 181 OR URL = @maren_url OR La7nTitle = @maren_title)
  AND EXISTS (SELECT 1 FROM Al7anSubcategories WHERE subCatId = 43
    AND Monasba = @maren_monasba AND SubCategory = @maren_category)
  AND EXISTS (SELECT 1 FROM Al7an WHERE La7nID = 180
    AND URL = 'https://madraset-elshamamsa.com/al7an/php/Tasbe7a/hos-2.php'
    AND Monasba = @maren_monasba AND SubCategory = @maren_category AND OrderInSubCategory = 100)
  AND NOT EXISTS (SELECT 1 FROM Al7an WHERE Monasba = @maren_monasba
    AND SubCategory = @maren_category AND La7nID <> 180 AND OrderInSubCategory BETWEEN 100 AND 150)
);
SELECT @maren_ready AS must_be_1_before_insert;

-- 2. Prepare one unpublished hymn. The NOT NULL publishDate receives a placeholder until release.
INSERT INTO Al7an (La7nID, La7nTitle, DifficultyLevel, Monasba, SubCategory,
  OrderInSubCategory, URL, Keywords, Tasgil, Audio, la7nText, hazzatAndComments,
  la7nCard, imageURL, la7nTa2amol, la7nSocial, pdfPaths, toPublish, publishDate, TaqsArticleID)
SELECT 181, @maren_title, 2, @maren_monasba, @maren_category, 150, @maren_url,
  'مارين أوأونه، فلنشكر المسيح إلهنا، الهوس التاني، تسبحة نصف الليل، تمجيد القديسين',
  'المعلم عماد و شمامسة كنيسة السيدة العذراء بالدقي',
  '{"AudioMemebers":[{"ServerFile":"maren2o2onh.m4a","Description":"","RenameString":"مارين_أوأونه.m4a"}],"VideoMembers":[]}',
  '{"la7nCoptic":["Marenovwnh `ebol:<br>`mPi`xr3ctoc Pennov5:<br>nem pieroyalt3c:<br>David pi`prof3t3c","Ge a40amio `nnif3ov`i:<br>nem novdvnamic:<br>a4hicen5 `mpikahi:<br>higen nimwov","Nai ni25 `mfwct3r:<br>pir3 nem piioh:<br>a4xav ev`erovwini:<br>qen pi`ctere`wma","A4`ini `nhan03ov:<br>`ebolqen ne4`ahwr:<br>a4ni4i `nca ni`223n:<br>2a`ntovfiri `ebol","A4hwov `novmovnhwov:<br>higen `pho `m`pkahi:<br>2a`nte4rwt `e`p2wi:<br>`nte45 `mpe4ovtah","A4`ini `novmwov:<br>`ebolqen ovpetra:<br>a4`tco `mpe4laoc:<br>`n`hr3i hi `p2a4e","A40amio `mpirwmi:<br>kata pe4`ini:<br>nem te4hikwn:<br>e0re4`cmov `ero4","Marenhwc `ero4:<br>tensici `mpe4ran:<br>tenovwnh na4 `ebol:<br>ge pe4nai 2op 2a `eneh","Hiten nievx3:<br>`nte piieroyalt3c David:<br>Pu `ari`hmot nan:<br>`mpixw `ebol `nte nennobi","Hiten ni`precbi`a:<br>`nte 50e`otokoc =e=0v Mari`a:<br>Pu `ari`hmot nan:<br>`mpixw `ebol `nte nennobi","Hiten ni`precbi`a:<br>`nte `pxoroc t3r4 `nte niajjeloc:<br>Pu `ari`hmot nan:<br>`mpixw `ebol `nte nennobi","`K`cmarwovt `al30wc:<br>nem Pekiwt `n`aja0oc:<br>nem Pi=p=na =e=0v:<br>ge ak`i akcw5 `mmon"],"la7nMo3arrab":["مارين أوأونه إيفول:<br>إم بيخريستوس بينوتي:<br>نيم بي ايروبسالتيس:<br>دافيد بي ابروفيتيس","جى أف ثاميو إن نيفيؤوي:<br>نيم نوذيناميس:<br>أفهي سينتي امبي كاهي:<br>هيجين ني موأو","ناي نيشتي إم فوستير:<br>بيري نيم بيوه:<br>أفكاف إف إيرأوأويني:<br>خين بيستير اوما","أفئيني إن هان ثيّو:<br>إيفول خين نيف أهور:<br>أفنيفي إنسا ني إششين:<br>شا إنتو فيري إيفول","أفهوأو إنؤمون هؤو:<br>هيجين إبهو إم إبكاهي:<br>شا إنتيف روت إإبشوى:<br>إنتيفتي إمبيف أوطاه","أفئيني ان أوموؤو:<br>إيفول خين أو بيترا:<br>أف إتسو إمبيف لاؤس:<br>إن إهري هي إبشافى","أفثاميو إمبي رومي:<br>كاطا بيف إيني:<br>نيم تيف هيكون:<br>إثريف إسمو إيروف","مارين هوس إيروف:<br>تين إتشيسي إم بيف ران:<br>تين أؤونه ناف إيفول:<br>جى بيف ناي شوب شا اينيه","هيتين ني إفشي:<br>إنتى بي يروبسالتيس دافيد:<br>إبتشويس أري إهموت نان:<br>إمبيكو إيفول إنتى نين نوفي","هيتين ني إبريسفيا:<br>إنتى تي ثيؤطوكوس اثؤواب ماريا:<br>إبتشويس أري إهموت نان:<br>إمبيكو إيفول إنتى نين نوفي","هيتين ني إبريسفيا:<br>إنتى إبخوروس تيرف إنتى ني أنجيلوس:<br>إبتشويس أري إهموت نان:<br>إمبيكو إيفول إنتى نين نوفي","إك إسماروؤوت أليثوس:<br>نيم بيك يوت إن أغاثوس:<br>نيم بي بنيفما إثؤواب:<br>جى أك إى أك سوتى إممون"],"la7nArabic":["فلنشكر:<br>المسيح إلهنا:<br>مع المرتل:<br>داود النبي","لأنه خلق السماوات:<br>و جنودها:<br>و أسس الأرض:<br>على المياه","هذان الكوكبان العظيمان:<br>الشمس و القمر:<br>جعلهما ينيران:<br>في الفَلَك","أخرَجَ الرياح:<br>من خباياها:<br>نفخ في الأشجار:<br>حتى أزهرت","أمطر مطراً:<br>على وجه الأرض:<br>حتى أنبتت:<br>و أعطت ثمرها","أخرجَ ماءً:<br>من صخرةٍ:<br>و سقى شعبه:<br>في البرية","صنع الإنسان:<br>كشبهه:<br>و صورته:<br>لكي يباركه","فلنسبحه:<br>و نرفع اسمه:<br>ونشكره:<br>لأن رحمته إلى الأبد","بصلوات:<br>المرتل داود:<br><br>يا رب انعم لنا:<br>بمغفرة خطايانا","بشفاعات:<br>والدة الإله القديسة مريم:<br>يا رب انعم لنا:<br>بمغفرة خطايانا","بشفاعات:<br>كل صفوف الملائكة:<br>يا رب انعم لنا:<br>بمغفرة خطايانا","مبارك أنت بالحقيقة:<br>مع أبيك الصالح:<br>و الروح القدس:<br>لأنك أتيت وخلصتنا"],"OtherLanguage":null}',
  '{"Hazzat":["https://assets.madraset-elshamamsa.com/images/al7an/maren-1.jfif","https://assets.madraset-elshamamsa.com/images/al7an/maren-2.png"],"Comments":[]}',
  '{"Byet2alEmta":["يُصلى في تسبحة نصف الليل بعد الهوس التاني ","في دورات تمجيد القديسين"],"LoghetElLa7n":"اللحن بيتقال بالقبطي و ممكن بالدمج يتركب عربي","MeenBey2olElLa7n":"الشمامسة و الشعب","MostawaSo3obetElLa7n":"2","CommentOnMostawaSo3obetElLa7n":"لحن مشهور و هزاته معروفة لكن محتاج ظبط للطبقة"}',
  'https://assets.madraset-elshamamsa.com/images/articles/SefrSummary/Samuel2/KingDavid.jpg', '',
  '{"nbFb":0,"nbLikes":0,"nbTwitter":0,"nbDownload":0,"nbWhatsapp":0}',
  '{"Full":"","Kalam":""}', 0, '2026-11-18', 0
WHERE @maren_ready = 1;
SELECT ROW_COUNT() AS hymns_inserted_must_be_1;

-- 3. Verify the staged row: 12 rows per text array, 1 recording and 2 hazzat.
SELECT La7nID, La7nTitle, OrderInSubCategory, DifficultyLevel, Tasgil, imageURL, la7nTa2amol,
  JSON_LENGTH(la7nText, '$.la7nCoptic') AS coptic_rows,
  JSON_LENGTH(la7nText, '$.la7nMo3arrab') AS pronunciation_rows,
  JSON_LENGTH(la7nText, '$.la7nArabic') AS arabic_rows,
  JSON_LENGTH(Audio, '$.AudioMemebers') AS recordings,
  JSON_LENGTH(hazzatAndComments, '$.Hazzat') AS hazzat_count,
  toPublish, publishDate
FROM Al7an WHERE La7nID = 181 AND URL = @maren_url;

-- 4. Human release after deployment and checks of category order, CDN playback/download,
-- both hazzat images, cover and SoundCloud. Confirm hymn 180 is published in the category listing.
-- The unpublished flag hides the hymn from listings. The deployed PHP URL can render the staged row directly.
-- Re-run SET NAMES and the four @maren metadata SET statements in a new session.
-- Replace NULL with the actual release date in Africa/Cairo. NULL leaves the row unpublished.
SET @maren_release_date = NULL;
UPDATE Al7an SET toPublish = 1, publishDate = @maren_release_date
WHERE La7nID = 181 AND URL = @maren_url AND La7nTitle = @maren_title AND toPublish = 0
  AND Monasba = @maren_monasba AND SubCategory = @maren_category AND OrderInSubCategory = 150
  AND @maren_release_date IS NOT NULL;
SELECT ROW_COUNT() AS published_must_be_1_on_release_only;

-- Rollback (human review): unpublish the exact row first.
-- UPDATE Al7an SET toPublish = 0 WHERE La7nID = 181 AND URL = 'https://madraset-elshamamsa.com/al7an/php/Tasbe7a/maren2o2onh.php' AND La7nTitle = 'مارين أوأونه';
-- Before any removal, back up the row and review likes, learned records and content references.
-- DELETE FROM Al7an WHERE La7nID = 181 AND URL = 'https://madraset-elshamamsa.com/al7an/php/Tasbe7a/maren2o2onh.php' AND La7nTitle = 'مارين أوأونه' AND toPublish = 0;
