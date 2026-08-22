-- Migration 007: eLearning pilot reusable hymn lesson correction (review only)
-- Generated from the approved post-deployment review. Do not auto-execute.
-- Expected impact: exactly one existing lesson row.

-- Preflight: expect one row whose content_path is either the generated fragment
-- or the canonical URL used by the first production correction.
SELECT id, url, content_path, to_publish
FROM el_lessons
WHERE url = 'al7an-e3dady-agios-sorrowful';

UPDATE el_lessons
SET content_path = 'al7an:46'
WHERE url = 'al7an-e3dady-agios-sorrowful'
  AND content_path IN (
    'elearning/al7an-e3dady/al7an-e3dady-agios-sorrowful.html',
    'https://madraset-elshamamsa.com/al7an/php/Osbo3ElAlam/Agios.php'
  );

-- Verification: expect one row with content_path = 'al7an:46'.
SELECT id, url, content_path, to_publish
FROM el_lessons
WHERE url = 'al7an-e3dady-agios-sorrowful';

-- Manual rollback, if required after review:
-- UPDATE el_lessons
-- SET content_path = 'https://madraset-elshamamsa.com/al7an/php/Osbo3ElAlam/Agios.php'
-- WHERE url = 'al7an-e3dady-agios-sorrowful'
--   AND content_path = 'al7an:46';
