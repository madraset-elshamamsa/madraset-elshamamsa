-- REVIEW ONLY. Kids review quiz for lesson 1132 (مبنى الكنيسة), course 113. INACTIVE install.
-- Teacher review of the wording is still pending. Operator-run in phpMyAdmin after a backup;
-- never run by an agent. Contains the answers: keep out of public/, out/ and CDN uploads.
-- Text and order must equal review.questions in elearning/kids-lessons/taqs-kg-church-building.json,
-- otherwise the kids lesson does not record results. Pass mark 80, as in the other KG reviews.
-- Insert-only: if the lesson or the content key already has a quiz, nothing is inserted.
-- Run as one batch in one session (it uses session variables).
SET NAMES utf8mb4;

SELECT l.id AS lesson_id, l.url, l.course_id, l.content_path, l.to_publish,
       q.id AS existing_quiz_id, q.content_key, q.is_published
FROM `2169291_shamamsa`.el_lessons AS l
LEFT JOIN `2169291_shamamsa`.el_quizzes AS q ON q.lesson_id = l.id
WHERE l.id = 1132;

START TRANSACTION;

INSERT INTO `2169291_shamamsa`.el_quizzes
    (lesson_id, title, pass_percentage, content_key, content_version, content_hash, is_published)
SELECT l.id, _utf8mb4'مراجعة الدرس: مبنى الكنيسة', 80, 'taqs-kg-church-building-v1', 1,
       '0a62b26389a5d10fefd7e674f2cc61a5098c664b296295789030288bf1854ee2', 0
FROM `2169291_shamamsa`.el_lessons AS l
WHERE l.id = 1132 AND CAST(l.url AS BINARY) = CAST('taqs-kg-church-building' AS BINARY)
  AND l.course_id = 113 AND CAST(l.content_path AS BINARY) = CAST('elearning/taqs-kg/taqs-kg-church-building.html' AS BINARY)
  AND l.to_publish = 1
  AND NOT EXISTS (SELECT 1 FROM `2169291_shamamsa`.el_quizzes AS other
                  WHERE other.lesson_id = l.id OR other.content_key = 'taqs-kg-church-building-v1');
SET @quiz_new := ROW_COUNT();
SET @quiz_id := IF(@quiz_new = 1, LAST_INSERT_ID(), NULL);

INSERT INTO `2169291_shamamsa`.el_quiz_questions (quiz_id, prompt, sort_order, source_key, explanation, media_json)
SELECT @quiz_id, _utf8mb4'لو بصّينا للكنيسة من فوق، ممكن نلاقيها على شكل؟', 0, 'church-building-q1',
       _utf8mb4'ممكن نلاقيها على شكل صليب أو دايرة أو سفينة ✝️', NULL
FROM DUAL WHERE @quiz_new = 1;
SET @question_id := IF(@quiz_new = 1, LAST_INSERT_ID(), NULL);
INSERT INTO `2169291_shamamsa`.el_quiz_answers (question_id, answer_text, is_correct, sort_order, source_key, media_json)
SELECT @question_id, _utf8mb4'صليب', 1, 0, 'church-building-q1-a1', NULL FROM DUAL WHERE @quiz_new = 1;
INSERT INTO `2169291_shamamsa`.el_quiz_answers (question_id, answer_text, is_correct, sort_order, source_key, media_json)
SELECT @question_id, _utf8mb4'مثلث', 0, 1, 'church-building-q1-a2', NULL FROM DUAL WHERE @quiz_new = 1;

INSERT INTO `2169291_shamamsa`.el_quiz_questions (quiz_id, prompt, sort_order, source_key, explanation, media_json)
SELECT @quiz_id, _utf8mb4'شكل الصليب بيفكّرنا بإيه؟', 1, 'church-building-q2',
       _utf8mb4'الكنيسة جسد المسيح المصلوب، وبتجذب كل الناس لربنا', NULL
FROM DUAL WHERE @quiz_new = 1;
SET @question_id := IF(@quiz_new = 1, LAST_INSERT_ID(), NULL);
INSERT INTO `2169291_shamamsa`.el_quiz_answers (question_id, answer_text, is_correct, sort_order, source_key, media_json)
SELECT @question_id, _utf8mb4'فلك نوح', 0, 0, 'church-building-q2-a1', NULL FROM DUAL WHERE @quiz_new = 1;
INSERT INTO `2169291_shamamsa`.el_quiz_answers (question_id, answer_text, is_correct, sort_order, source_key, media_json)
SELECT @question_id, _utf8mb4'ربنا يسوع اللي اتصلب علشانا', 1, 1, 'church-building-q2-a2', NULL FROM DUAL WHERE @quiz_new = 1;

INSERT INTO `2169291_shamamsa`.el_quiz_questions (quiz_id, prompt, sort_order, source_key, explanation, media_json)
SELECT @quiz_id, _utf8mb4'الدايرة ملهاش أول ولا آخر، زي الكنيسة اللي…؟', 2, 'church-building-q3',
       _utf8mb4'الدايرة ملهاش أول ولا آخر، زي الكنيسة اللي هتفضل على طول ⭕', NULL
FROM DUAL WHERE @quiz_new = 1;
SET @question_id := IF(@quiz_new = 1, LAST_INSERT_ID(), NULL);
INSERT INTO `2169291_shamamsa`.el_quiz_answers (question_id, answer_text, is_correct, sort_order, source_key, media_json)
SELECT @question_id, _utf8mb4'هتفضل على طول', 1, 0, 'church-building-q3-a1', NULL FROM DUAL WHERE @quiz_new = 1;
INSERT INTO `2169291_shamamsa`.el_quiz_answers (question_id, answer_text, is_correct, sort_order, source_key, media_json)
SELECT @question_id, _utf8mb4'هتخلص بسرعة', 0, 1, 'church-building-q3-a2', NULL FROM DUAL WHERE @quiz_new = 1;

INSERT INTO `2169291_shamamsa`.el_quiz_questions (quiz_id, prompt, sort_order, source_key, explanation, media_json)
SELECT @quiz_id, _utf8mb4'شكل السفينة بيفكّرنا بإيه؟', 3, 'church-building-q4',
       _utf8mb4'بيفكّرنا بفلك نوح، اللي كانوا جوّاه نجوا من الطوفان ⛵', NULL
FROM DUAL WHERE @quiz_new = 1;
SET @question_id := IF(@quiz_new = 1, LAST_INSERT_ID(), NULL);
INSERT INTO `2169291_shamamsa`.el_quiz_answers (question_id, answer_text, is_correct, sort_order, source_key, media_json)
SELECT @question_id, _utf8mb4'سفينة صيد', 0, 0, 'church-building-q4-a1', NULL FROM DUAL WHERE @quiz_new = 1;
INSERT INTO `2169291_shamamsa`.el_quiz_answers (question_id, answer_text, is_correct, sort_order, source_key, media_json)
SELECT @question_id, _utf8mb4'فلك نوح', 1, 1, 'church-building-q4-a2', NULL FROM DUAL WHERE @quiz_new = 1;

INSERT INTO `2169291_shamamsa`.el_quiz_questions (quiz_id, prompt, sort_order, source_key, explanation, media_json)
SELECT @quiz_id, _utf8mb4'المنارة جوّاها إيه؟', 4, 'church-building-q5',
       _utf8mb4'عندنا المنارة و جوّاها الجرس 🔔', NULL
FROM DUAL WHERE @quiz_new = 1;
SET @question_id := IF(@quiz_new = 1, LAST_INSERT_ID(), NULL);
INSERT INTO `2169291_shamamsa`.el_quiz_answers (question_id, answer_text, is_correct, sort_order, source_key, media_json)
SELECT @question_id, _utf8mb4'الجرس', 1, 0, 'church-building-q5-a1', NULL FROM DUAL WHERE @quiz_new = 1;
INSERT INTO `2169291_shamamsa`.el_quiz_answers (question_id, answer_text, is_correct, sort_order, source_key, media_json)
SELECT @question_id, _utf8mb4'المذبح', 0, 1, 'church-building-q5-a2', NULL FROM DUAL WHERE @quiz_new = 1;

INSERT INTO `2169291_shamamsa`.el_quiz_questions (quiz_id, prompt, sort_order, source_key, explanation, media_json)
SELECT @quiz_id, _utf8mb4'جوّه الهيكل فيه إيه؟', 5, 'church-building-q6',
       _utf8mb4'عندنا الهيكل و جوّاه المذبح و حضن الآب ✨', NULL
FROM DUAL WHERE @quiz_new = 1;
SET @question_id := IF(@quiz_new = 1, LAST_INSERT_ID(), NULL);
INSERT INTO `2169291_shamamsa`.el_quiz_answers (question_id, answer_text, is_correct, sort_order, source_key, media_json)
SELECT @question_id, _utf8mb4'الجرس', 0, 0, 'church-building-q6-a1', NULL FROM DUAL WHERE @quiz_new = 1;
INSERT INTO `2169291_shamamsa`.el_quiz_answers (question_id, answer_text, is_correct, sort_order, source_key, media_json)
SELECT @question_id, _utf8mb4'المذبح', 1, 1, 'church-building-q6-a2', NULL FROM DUAL WHERE @quiz_new = 1;

COMMIT;

-- Expected: one row, is_published = 0, questions = 6, answers = 12, correct_answers = 6.
SELECT q.id AS quiz_id, q.is_published, q.content_hash, COUNT(DISTINCT x.id) AS questions,
       COUNT(a.id) AS answers, SUM(a.is_correct) AS correct_answers
FROM `2169291_shamamsa`.el_quizzes AS q
LEFT JOIN `2169291_shamamsa`.el_quiz_questions AS x ON x.quiz_id = q.id
LEFT JOIN `2169291_shamamsa`.el_quiz_answers AS a ON a.question_id = x.id
WHERE q.content_key = 'taqs-kg-church-building-v1'
GROUP BY q.id, q.is_published, q.content_hash;
