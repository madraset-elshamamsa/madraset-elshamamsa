-- MANUAL OPERATOR HANDOFF ONLY. The agent must never execute this file.
-- Target: reviewed production database 2169291_shamamsa, lesson 1177 only.
-- Run only after the approved L4 content/site deployment succeeds and its hashes pass.
-- Confirm a current backup/restore path and coordinate curriculum writers first.
-- Preserve the existing course, lesson content path, publish_date and all learner data.
-- Do NOT run the earlier inactive-insert proposal: both target lessons already exist.

-- Read first. Require exactly one row and matching bindings; course_published must be 1.
SELECT l.id AS lesson_id, l.url AS lesson_url, l.content_path,
       l.to_publish AS lesson_published, l.publish_date,
       c.id AS course_id, c.url AS course_url, c.to_publish AS course_published,
       s.id AS school_id, s.url AS school_url,
       (BINARY l.content_path = BINARY 'elearning/coptic-primary-5-6/coptic-primary-5-6-conversation.html') AS path_matches
FROM el_lessons l JOIN el_courses c ON c.id=l.course_id
JOIN el_schools s ON s.id=c.school_id
WHERE l.id=1177;
-- STOP if already published or any metadata/eligibility differs. Do not publish a course here.

-- Medium risk: exactly one unpublished lesson becomes visible; no other fields change.
UPDATE el_lessons l JOIN el_courses c ON c.id=l.course_id
JOIN el_schools s ON s.id=c.school_id
SET l.to_publish=1
WHERE l.id=1177 AND l.course_id=111 AND c.id=111 AND s.id=3
  AND BINARY s.url=BINARY 'coptic'
  AND BINARY c.url=BINARY 'coptic-primary-5-6' AND c.to_publish=1
  AND BINARY l.url=BINARY 'coptic-primary-5-6-conversation'
  AND BINARY l.content_path=BINARY 'elearning/coptic-primary-5-6/coptic-primary-5-6-conversation.html'
  AND l.sort_order=8 AND l.to_publish=0 AND l.publish_date IS NULL;
SELECT ROW_COUNT() AS published_lesson_rows;
-- Capture immediately in the same connection. Expect 1; zero is a stop for diagnosis.

SELECT l.id, l.url, l.content_path, l.to_publish, l.publish_date,
       c.id AS course_id, c.url AS course_url, c.to_publish AS course_published,
       s.id AS school_id, s.url AS school_url
FROM el_lessons l JOIN el_courses c ON c.id=l.course_id
JOIN el_schools s ON s.id=c.school_id WHERE l.id=1177;
-- Verify the real reader and exercise after publication. L3/L5 practices remain available; graded quizzes stay inactive.
-- Rollback, if required, is a separately reviewed guarded unpublish of this row only;
-- retain source objects, course, lesson and learner records. No rollback mutation is supplied.
