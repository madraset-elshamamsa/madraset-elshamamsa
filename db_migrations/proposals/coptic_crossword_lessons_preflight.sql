-- Review-only operator handoff. The agent must never execute this file.
-- Phase A: select the intended production database manually; return these schema results first.
SELECT DATABASE() AS selected_database, @@hostname AS server_host, VERSION() AS mysql_version;
SHOW CREATE TABLE el_schools;
SHOW CREATE TABLE el_courses;
SHOW CREATE TABLE el_lessons;
-- STOP if the schema does not match the existing curriculum contract.

-- Phase B: read-only identity/publication inventory. IDs are candidates, never proof of binding.
SELECT s.id AS school_id, s.url AS school_url, c.id AS course_id, c.url AS course_url,
       c.name AS course_name,
       l.id AS lesson_id, l.url AS lesson_url, l.name AS lesson_name,
       l.content_path, l.to_publish AS lesson_published, l.publish_date, l.sort_order
FROM el_courses c
JOIN el_schools s ON s.id=c.school_id
LEFT JOIN el_lessons l ON l.course_id=c.id
WHERE c.url IN ('coptic-primary-3-4','coptic-primary-5-6')
ORDER BY c.url,l.sort_order,l.id;

SELECT l.id, l.url, l.name, l.content_path, l.to_publish,
       c.url AS course_url, s.url AS school_url
FROM el_lessons l
JOIN el_courses c ON c.id=l.course_id
JOIN el_schools s ON s.id=c.school_id
WHERE l.id IN (1168,1177)
   OR l.url IN ('coptic-primary-3-4-definite-indefinite-articles','coptic-primary-5-6-conversation-words')
ORDER BY l.id;
-- Return all results. Stop on a candidate-ID/slug/course/school mismatch or duplicate.
-- Do not assume a course publication column; inspect Phase A and the current catalog rules.
-- A redirect from a public reader does not prove why it is unavailable.
-- No publication UPDATE, replacement, deletion or learner-data query is included.
