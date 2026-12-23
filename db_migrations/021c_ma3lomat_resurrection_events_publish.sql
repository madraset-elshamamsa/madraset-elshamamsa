-- REVIEW ONLY. Run by hand on production (2169291_shamamsa).
-- Publishes the Resurrection events article and links its PDF.
SET NAMES utf8mb4;
SELECT DATABASE() AS target_database;

UPDATE Ma3lomat3amma
SET pdfPath = 'https://assets.madraset-elshamamsa.com/downloads/articles/Ma3lomat/%D8%AA%D8%B1%D8%AA%D9%8A%D8%A8%20%D8%A3%D8%AD%D8%AF%D8%A7%D8%AB%20%D8%A7%D9%84%D9%82%D9%8A%D8%A7%D9%85%D8%A9%20_%20%D9%85%D8%AF%D8%B1%D8%B3%D8%A9%20%D8%A7%D9%84%D8%B4%D9%85%D8%A7%D9%85%D8%B3%D8%A9%20_%20%D9%83%D9%86%D9%8A%D8%B3%D8%A9%20%D8%A7%D9%84%D8%B3%D9%8A%D8%AF%D8%A9%20%D8%A7%D9%84%D8%B9%D8%B0%D8%B1%D8%A7%D8%A1%20%D8%A8%D8%A7%D9%84%D8%AF%D9%82%D9%8A.pdf',
    toPublish = 1,
    publishDate = CURRENT_DATE()
WHERE URL = 'https://madraset-elshamamsa.com/articles/Ma3lomat/ResurrectionEvents.php'
  AND toPublish = 0;
-- Expect exactly ONE changed row.

SELECT Ma3lomaID, ArticleID, toPublish, publishDate, pdfPath
FROM Ma3lomat3amma
WHERE URL = 'https://madraset-elshamamsa.com/articles/Ma3lomat/ResurrectionEvents.php';
