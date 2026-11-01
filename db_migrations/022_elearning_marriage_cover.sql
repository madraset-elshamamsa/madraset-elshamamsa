-- Migration 022: Lesson 1093 requested cover image_url
-- REVIEW ONLY. SQL_APPROVED received 2026-10-31. No SQL executed.
-- Original requested lesson cover; no other lesson/course/artwork row is changed.
-- Confirm target DB, el_lessons InnoDB, and a restorable backup before application.
-- Record the preflight image_url verbatim for a separately reviewed post-commit rollback.
SET NAMES utf8mb4;
SELECT DATABASE() AS target_database;
SHOW CREATE TABLE el_lessons;
SELECT l.id,l.url,c.url AS course_key,l.image_url FROM el_lessons l JOIN el_courses c ON c.id=l.course_id
WHERE l.id=1093 AND l.url='taqs-primary-5-6-marriage' AND c.url='taqs-primary-5-6';
-- Expected identity: exactly one row. Stop on a missing/mismatched identity.
START TRANSACTION;
SET @marriage_previous_image := NULL;
SELECT l.image_url INTO @marriage_previous_image FROM el_lessons l JOIN el_courses c ON c.id=l.course_id
WHERE l.id=1093 AND l.url='taqs-primary-5-6-marriage' AND c.url='taqs-primary-5-6' FOR UPDATE;
UPDATE el_lessons l JOIN el_courses c ON c.id=l.course_id
SET l.image_url='https://assets.madraset-elshamamsa.com/images/elearning/marriage/box-closed-v1.webp'
WHERE l.id=1093 AND l.url='taqs-primary-5-6-marriage' AND c.url='taqs-primary-5-6'
AND (l.image_url <=> @marriage_previous_image);
SELECT ROW_COUNT() AS changed_rows,@marriage_previous_image AS previous_image_url;
SELECT id,url,image_url FROM el_lessons WHERE id=1093;
-- Expected change: 1 row, or 0 if the requested cover is already stored.
-- COMMIT intentionally omitted: inspect the result and explicitly COMMIT or ROLLBACK.
-- Before commit, ROLLBACK restores the previous value. No post-commit rollback is auto-run.
