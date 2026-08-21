-- Migration 007: eLearning pilot canonical lesson correction (review only)
-- Generated from the approved post-deployment review. Do not auto-execute.
-- Expected impact: exactly one existing lesson row.

-- Preflight: expect one row whose content_path is the generated eLearning fragment.
SELECT id, url, content_path, to_publish
FROM el_lessons
WHERE url = 'al7an-e3dady-agios-sorrowful';

UPDATE el_lessons
SET content_path = 'https://madraset-elshamamsa.com/al7an/php/Osbo3ElAlam/Agios.php'
WHERE url = 'al7an-e3dady-agios-sorrowful'
  AND content_path = 'elearning/al7an-e3dady/al7an-e3dady-agios-sorrowful.html';

-- Verification: expect one row with the canonical HTTPS library URL.
SELECT id, url, content_path, to_publish
FROM el_lessons
WHERE url = 'al7an-e3dady-agios-sorrowful';

-- Manual rollback, if required after review:
-- UPDATE el_lessons
-- SET content_path = 'elearning/al7an-e3dady/al7an-e3dady-agios-sorrowful.html'
-- WHERE url = 'al7an-e3dady-agios-sorrowful'
--   AND content_path = 'https://madraset-elshamamsa.com/al7an/php/Osbo3ElAlam/Agios.php';
