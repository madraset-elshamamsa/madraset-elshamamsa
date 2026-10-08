-- REVIEW ONLY: manual cover-image update after the approved PNG is uploaded/verified.
-- Target database: 2169291_shamamsa. Confirm DATABASE() and the one row below first.
-- Expected impact: exactly one column on one Ma3lomat3amma row (Ma3lomaID 21).
-- Take a backup of that row before manual execution. MyISAM: no transaction rollback.
-- No publication flag, counters, article identity, content or schema is changed.

SELECT DATABASE() AS target_database;
SELECT Ma3lomaID, Ma3lomaTitle, URL, imageURL, toPublish
FROM Ma3lomat3amma
WHERE Ma3lomaID = 21
  AND URL = 'https://madraset-elshamamsa.com/articles/Ma3lomat/ExodusJourney.php';

-- Proceed only after overview-light.png returns HTTP 200 with the approved hash.
UPDATE Ma3lomat3amma
SET imageURL = 'https://assets.madraset-elshamamsa.com/images/articles/Ma3lomat/ExodusJourney/overview-light.png'
WHERE DATABASE() = '2169291_shamamsa'
  AND Ma3lomaID = 21
  AND URL = 'https://madraset-elshamamsa.com/articles/Ma3lomat/ExodusJourney.php'
  AND imageURL = 'https://assets.madraset-elshamamsa.com/images/articles/Ma3lomat/ExodusJourney/map.svg';
SELECT ROW_COUNT() AS changed_rows;

SELECT Ma3lomaID, imageURL, toPublish
FROM Ma3lomat3amma
WHERE Ma3lomaID = 21
  AND URL = 'https://madraset-elshamamsa.com/articles/Ma3lomat/ExodusJourney.php';

-- changed_rows=1: updated; 0: already updated, different target DB, or old value mismatch.
-- Inspect the SELECT results; do not broaden the WHERE clause to force a change.
-- Rollback (review manually; the corrected standalone SVG remains available):
-- UPDATE Ma3lomat3amma
-- SET imageURL = 'https://assets.madraset-elshamamsa.com/images/articles/Ma3lomat/ExodusJourney/map.svg'
-- WHERE Ma3lomaID = 21
--   AND URL = 'https://madraset-elshamamsa.com/articles/Ma3lomat/ExodusJourney.php'
--   AND imageURL = 'https://assets.madraset-elshamamsa.com/images/articles/Ma3lomat/ExodusJourney/overview-light.png';
