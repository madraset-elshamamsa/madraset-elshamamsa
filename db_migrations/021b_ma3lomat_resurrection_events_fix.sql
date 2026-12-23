-- REVIEW ONLY, run by hand on production. Completes migration 021:
-- the Articles row (ArticleID 246) exists but the Ma3lomat3amma row was not inserted.
-- Inserts ONE unpublished row (toPublish=0). Safe to rerun: inserts nothing if the row exists.
SET NAMES utf8mb4;
SELECT DATABASE() AS target_database;

INSERT INTO Ma3lomat3amma
(ArticleID, Ma3lomaTitle, Category, Ma3lomaAuthor, URL, Tags, Summary, imageURL,
 ArticleOutline, ArticleBody, ArticleReferences, text, ma3lomaSocial, ma3lomaCounters,
 publishDate, pdfPath, isRecommended, toPublish, readingTime)
SELECT 246, 'ترتيب أحداث القيامة', 'معلومة كتابية',
 '{"author":["خدام مدرسة مار إفرام السرياني"]}', 'https://madraset-elshamamsa.com/articles/Ma3lomat/ResurrectionEvents.php',
 'القيامة، أحداث القيامة، ظهورات المسيح، القبر الفارغ، مريم المجدلية، عمواس، توما، بحر طبرية، الصعود، البشائر الأربعة',
 'من فجر الأحد لحد الصعود… أحداث القيامة بالترتيب، وآيات البشائر الأربعة جنب بعض.',
 'https://assets.madraset-elshamamsa.com/images/articles/Ma3lomat/ResurrectionEvents/cover.png',
 NULL, NULL,
 '{"References":[{"Title":"الكتاب المقدس — ترجمة فاندايك (eBible.org)","URL":"https://ebible.org/find/details.php?id=arb-vd"},{"Title":"شبهات حول القيامة — الأنبا بيشوي (الفصل الثاني)","URL":"https://st-takla.org/books/anba-bishoy/resurrection-doubts/second.html"},{"Title":"شبهات حول القيامة — الأنبا بيشوي (الفصل الخامس)","URL":"https://st-takla.org/books/anba-bishoy/resurrection-doubts/fifth.html"},{"Title":"أحداث قيامة الرب في الأناجيل الأربعة — مجلة مرقس، دير القديس أنبا مقار","URL":"https://www.stmacariusmonastery.org/old/st_mark/sm050504.htm"},{"Title":"الاتفاق بين الأناجيل، الكتاب الثالث (24–25) — القديس أغسطينوس","URL":"https://www.newadvent.org/fathers/1602324.htm"},{"Title":"تفسير إنجيل يوحنا 20 — القمص تادرس يعقوب ملطي","URL":"https://st-takla.org/pub_Bible-Interpretations/Holy-Bible-Tafsir-02-New-Testament/Father-Tadros-Yacoub-Malaty/04-Enjeel-Youhanna/Tafseer-Engeel-Yohanna__01-Chapter-20.html"},{"Title":"تفسير إنجيل يوحنا، الكتاب 12 — القديس كيرلس الكبير","URL":"https://www.tertullian.org/fathers/cyril_on_john_12_book12.htm"},{"Title":"تفسير إنجيل لوقا، الكتاب العاشر — القديس أمبروسيوس","URL":"https://www.documentacatholicaomnia.eu/02m/0339-0397,_Ambrosius,_Expositio_Evangelii_Secundum_Lucam_Libris_X_Comprehensa,_MLT.pdf"},{"Title":"أسئلة وأجوبة في الأناجيل: إلى مارينوس — يوسابيوس القيصري","URL":"https://www.roger-pearse.com/weblog/wp-content/uploads/2015/12/Eusebius_Gospel_problems_and_solutions_2010.pdf"}]}', '',
 '{"nbFb":0,"nbLikes":0,"nbTwitter":0,"nbDownload":0,"nbWhatsapp":0}',
 '{"nbViews":0}', '2026-12-06', '', 0, 0, 15
WHERE DATABASE() = '2169291_shamamsa'
  AND (SELECT COUNT(*) FROM Articles WHERE ArticleID = 246 AND URL = 'https://madraset-elshamamsa.com/articles/Ma3lomat/ResurrectionEvents.php') = 1
  AND (SELECT COUNT(*) FROM Ma3lomat3amma WHERE URL = 'https://madraset-elshamamsa.com/articles/Ma3lomat/ResurrectionEvents.php') = 0;
SELECT ROW_COUNT() AS inserted_ma3lomat_rows;

SELECT Ma3lomaID, ArticleID, Ma3lomaTitle, URL, toPublish
FROM Ma3lomat3amma WHERE URL = 'https://madraset-elshamamsa.com/articles/Ma3lomat/ResurrectionEvents.php';
