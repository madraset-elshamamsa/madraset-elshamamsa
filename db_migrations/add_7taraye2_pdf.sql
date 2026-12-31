-- Link the PDF of ال7 طرايق (hymn 182). REVIEW ONLY: human execution.
-- Impact: one UPDATE of one row, only while its PDF link is empty. It does not publish the hymn.
-- CDN: downloads/al7an/Monasbat/لحن ال7 طرايق _ مدرسة الشمامسة _ كنيسة السيدة العذراء بالدقي.pdf, 5552012 bytes, SHA256 4d19e4e8557770ce7652d6cdd5ea840054d7d4e84f95b0498d49dde1052f9309, uploaded 2026-12-29.
SET NAMES utf8mb4;
UPDATE Al7an SET pdfPaths = JSON_SET(pdfPaths, '$.Full', 'https://assets.madraset-elshamamsa.com/downloads/al7an/Monasbat/%D9%84%D8%AD%D9%86%20%D8%A7%D9%847%20%D8%B7%D8%B1%D8%A7%D9%8A%D9%82%20_%20%D9%85%D8%AF%D8%B1%D8%B3%D8%A9%20%D8%A7%D9%84%D8%B4%D9%85%D8%A7%D9%85%D8%B3%D8%A9%20_%20%D9%83%D9%86%D9%8A%D8%B3%D8%A9%20%D8%A7%D9%84%D8%B3%D9%8A%D8%AF%D8%A9%20%D8%A7%D9%84%D8%B9%D8%B0%D8%B1%D8%A7%D8%A1%20%D8%A8%D8%A7%D9%84%D8%AF%D9%82%D9%8A.pdf')
WHERE La7nID = 182 AND URL = 'https://madraset-elshamamsa.com/al7an/php/Monasbat/7taraye2.php' AND JSON_UNQUOTE(JSON_EXTRACT(pdfPaths, '$.Full')) = '';
SELECT ROW_COUNT() AS pdf_linked_must_be_1;
SELECT La7nID, La7nTitle, toPublish, pdfPaths FROM Al7an WHERE La7nID = 182 AND URL = 'https://madraset-elshamamsa.com/al7an/php/Monasbat/7taraye2.php';

-- Rollback:
-- UPDATE Al7an SET pdfPaths = JSON_SET(pdfPaths, '$.Full', '') WHERE La7nID = 182 AND URL = 'https://madraset-elshamamsa.com/al7an/php/Monasbat/7taraye2.php';
