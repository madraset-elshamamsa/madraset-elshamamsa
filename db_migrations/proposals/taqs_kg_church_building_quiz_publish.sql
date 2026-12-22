-- REVIEW ONLY. Publishes the kids review quiz of lesson 1132 (مبنى الكنيسة).
-- Operator-run only after: a backup, teacher approval of the wording, the kids lesson being
-- live on the site, and the inactive install showing 6 questions, 12 answers, 6 correct.
-- Rollback: set is_published = 0 on the same quiz; keep all attempts.
SET NAMES utf8mb4;

UPDATE `2169291_shamamsa`.el_quizzes AS q
JOIN `2169291_shamamsa`.el_lessons AS l ON l.id = q.lesson_id
SET q.is_published = 1
WHERE l.id = 1132 AND CAST(l.url AS BINARY) = CAST('taqs-kg-church-building' AS BINARY)
  AND l.course_id = 113 AND CAST(l.content_path AS BINARY) = CAST('elearning/taqs-kg/taqs-kg-church-building.html' AS BINARY)
  AND l.to_publish = 1
  AND q.content_key = 'taqs-kg-church-building-v1' AND q.content_version = 1 AND q.pass_percentage = 80
  AND q.content_hash = '0a62b26389a5d10fefd7e674f2cc61a5098c664b296295789030288bf1854ee2'
  AND q.is_published = 0
  AND (SELECT COUNT(*) FROM `2169291_shamamsa`.el_quiz_questions AS x WHERE x.quiz_id = q.id) = 6
  AND (SELECT COUNT(*) FROM `2169291_shamamsa`.el_quiz_answers AS a
       JOIN `2169291_shamamsa`.el_quiz_questions AS x ON x.id = a.question_id WHERE x.quiz_id = q.id) = 12
  AND (SELECT SUM(a.is_correct) FROM `2169291_shamamsa`.el_quiz_answers AS a
       JOIN `2169291_shamamsa`.el_quiz_questions AS x ON x.id = a.question_id WHERE x.quiz_id = q.id) = 6;
SELECT ROW_COUNT() AS quizzes_published;

SELECT q.id AS quiz_id, q.lesson_id, q.title, q.content_key, q.is_published
FROM `2169291_shamamsa`.el_quizzes AS q
WHERE q.lesson_id = 1132;
