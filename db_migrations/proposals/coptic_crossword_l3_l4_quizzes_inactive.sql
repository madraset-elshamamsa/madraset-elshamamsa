-- Private, production-only, operator-run handoff for the paired Coptic quizzes.
-- Confirm a current backup, exact lesson bindings and exclusive quiz writers.
-- Review all statements before running together in a single phpMyAdmin SQL batch.
-- Two medium-risk INSERT statements per lesson. All rows start unpublished.
-- Reruns preserve existing rows. A partial run can be resumed after diagnosis.
-- No DDL. For rollback, retain the unpublished rows and keys.
-- Stop if either final row is missing, already published, or has a key mismatch.

-- Lesson 1166, version 1. Import as UTF-8.
INSERT INTO `2169291_shamamsa`.el_quizzes
    (lesson_id, title, pass_percentage, content_key, content_version, content_hash, is_published)
SELECT l.id, _utf8mb4'اختبار كلمات متقاطعة · الأرقام — مجموعة جديدة', 60, 'coptic-primary-3-4-numbers-crossword-v1', 1, '991a958893a46f3d6dcf472505b46bb5eb3e521469b497f83d523fd57e7a35a3', 0
FROM `2169291_shamamsa`.el_lessons AS l
JOIN `2169291_shamamsa`.el_courses AS c ON c.id = l.course_id
JOIN `2169291_shamamsa`.el_schools AS s ON s.id = c.school_id
WHERE l.id = 1166 AND BINARY l.url = BINARY 'coptic-primary-3-4-numbers'
  AND BINARY c.url = BINARY 'coptic-primary-3-4' AND BINARY s.url = BINARY 'coptic'
  AND BINARY l.content_path = BINARY 'elearning/coptic-primary-3-4/coptic-primary-3-4-numbers.html'
  AND l.to_publish = 0 AND c.to_publish = 1
  AND NOT EXISTS (SELECT 1 FROM `2169291_shamamsa`.el_quizzes AS existing WHERE existing.lesson_id = l.id)
  AND NOT EXISTS (SELECT 1 FROM `2169291_shamamsa`.el_quizzes AS existing WHERE existing.content_key = 'coptic-primary-3-4-numbers-crossword-v1')
  AND EXISTS (
      SELECT 1 FROM information_schema.COLUMNS
      WHERE TABLE_SCHEMA = '2169291_shamamsa' AND TABLE_NAME = 'el_quiz_attempts'
        AND COLUMN_NAME = 'score_percentage' AND DATA_TYPE = 'decimal'
        AND NUMERIC_SCALE >= 1 AND NUMERIC_PRECISION - NUMERIC_SCALE >= 3
  );
SELECT ROW_COUNT() AS inserted_quiz_1166;

SET @crossword_key_1166 = _utf8mb4'{
  "type": "crossword",
  "policy": "coptic-words-v1",
  "title": "اختبار كلمات متقاطعة · الأرقام — مجموعة جديدة",
  "version": 1,
  "pass_percentage": 60,
  "lesson_id": 1166,
  "level": "L3",
  "source": "L3-Primary-3&4.docx · الأرقام · ص 59–60",
  "support": "none",
  "cells": {
    "0,0": "ⲥ",
    "1,0": "ⲟ",
    "2,0": "ⲟ",
    "3,0": "ⲩ",
    "1,-3": "ⲙ",
    "1,-2": "ⲏ",
    "1,-1": "ⲧ",
    "1,1": "ⲩ",
    "1,2": "ⲁ",
    "1,3": "ⲓ",
    "0,3": "Ⲯ",
    "2,3": "ⲧ",
    "3,-3": "ⲧ̀",
    "3,-2": "ⲓ",
    "3,-1": "ⲟ"
  },
  "prefills": [],
  "words": [
    {
      "id": "w3",
      "number": 1,
      "direction": "down",
      "clue": "اكتب العدد أحد عشر بالصيغة المذكرة، في كلمة واحدة.",
      "answer": "ⲙⲏⲧⲟⲩⲁⲓ",
      "cells": [
        "1,-3",
        "1,-2",
        "1,-1",
        "1,0",
        "1,1",
        "1,2",
        "1,3"
      ]
    },
    {
      "id": "w0",
      "number": 2,
      "direction": "down",
      "clue": "اكتب العدد خمسة بالصيغة المذكرة.",
      "answer": "ⲧ̀ⲓⲟⲩ",
      "cells": [
        "3,-3",
        "3,-2",
        "3,-1",
        "3,0"
      ]
    },
    {
      "id": "w1",
      "number": 3,
      "direction": "across",
      "clue": "اكتب العدد ستة بالصيغة المذكرة.",
      "answer": "ⲥⲟⲟⲩ",
      "cells": [
        "0,0",
        "1,0",
        "2,0",
        "3,0"
      ]
    },
    {
      "id": "w2",
      "number": 4,
      "direction": "across",
      "clue": "اكتب العدد تسعة بالصيغة المذكرة.",
      "answer": "Ⲯⲓⲧ",
      "cells": [
        "0,3",
        "1,3",
        "2,3"
      ]
    }
  ]
}';

INSERT INTO `2169291_shamamsa`.el_quiz_answer_keys (quiz_id, content_version, answer_key_json)
SELECT q.id, q.content_version, @crossword_key_1166
FROM `2169291_shamamsa`.el_quizzes AS q
JOIN `2169291_shamamsa`.el_lessons AS l ON l.id = q.lesson_id
JOIN `2169291_shamamsa`.el_courses AS c ON c.id = l.course_id
JOIN `2169291_shamamsa`.el_schools AS s ON s.id = c.school_id
WHERE l.id = 1166 AND BINARY l.url = BINARY 'coptic-primary-3-4-numbers'
  AND BINARY c.url = BINARY 'coptic-primary-3-4' AND BINARY s.url = BINARY 'coptic'
  AND BINARY l.content_path = BINARY 'elearning/coptic-primary-3-4/coptic-primary-3-4-numbers.html'
  AND l.to_publish = 0 AND c.to_publish = 1
  AND q.is_published = 0 AND q.content_version = 1 AND q.pass_percentage = 60
  AND BINARY q.title = BINARY _utf8mb4'اختبار كلمات متقاطعة · الأرقام — مجموعة جديدة'
  AND q.content_key = 'coptic-primary-3-4-numbers-crossword-v1' AND q.content_hash = '991a958893a46f3d6dcf472505b46bb5eb3e521469b497f83d523fd57e7a35a3'
  AND NOT EXISTS (
      SELECT 1 FROM `2169291_shamamsa`.el_quiz_answer_keys AS existing
      WHERE existing.quiz_id = q.id AND existing.content_version = q.content_version
  )
  AND EXISTS (
      SELECT 1 FROM information_schema.COLUMNS
      WHERE TABLE_SCHEMA = '2169291_shamamsa' AND TABLE_NAME = 'el_quiz_attempts'
        AND COLUMN_NAME = 'score_percentage' AND DATA_TYPE = 'decimal'
        AND NUMERIC_SCALE >= 1 AND NUMERIC_PRECISION - NUMERIC_SCALE >= 3
  );
SELECT ROW_COUNT() AS inserted_key_1166;

-- Lesson 1175, version 1. Import as UTF-8.
INSERT INTO `2169291_shamamsa`.el_quizzes
    (lesson_id, title, pass_percentage, content_key, content_version, content_hash, is_published)
SELECT l.id, _utf8mb4'اختبار كلمات متقاطعة · الفارق بين الكلمات القبطية واليونانية', 60, 'coptic-primary-5-6-coptic-greek-words-crossword-v1', 1, 'fa055434879b14263c1c3c01bacc75ad7ce5aaf5befc1aff650473f16fe1e4d6', 0
FROM `2169291_shamamsa`.el_lessons AS l
JOIN `2169291_shamamsa`.el_courses AS c ON c.id = l.course_id
JOIN `2169291_shamamsa`.el_schools AS s ON s.id = c.school_id
WHERE l.id = 1175 AND BINARY l.url = BINARY 'coptic-primary-5-6-coptic-greek-words'
  AND BINARY c.url = BINARY 'coptic-primary-5-6' AND BINARY s.url = BINARY 'coptic'
  AND BINARY l.content_path = BINARY 'elearning/coptic-primary-5-6/coptic-primary-5-6-coptic-greek-words.html'
  AND l.to_publish = 0 AND c.to_publish = 1
  AND NOT EXISTS (SELECT 1 FROM `2169291_shamamsa`.el_quizzes AS existing WHERE existing.lesson_id = l.id)
  AND NOT EXISTS (SELECT 1 FROM `2169291_shamamsa`.el_quizzes AS existing WHERE existing.content_key = 'coptic-primary-5-6-coptic-greek-words-crossword-v1')
  AND EXISTS (
      SELECT 1 FROM information_schema.COLUMNS
      WHERE TABLE_SCHEMA = '2169291_shamamsa' AND TABLE_NAME = 'el_quiz_attempts'
        AND COLUMN_NAME = 'score_percentage' AND DATA_TYPE = 'decimal'
        AND NUMERIC_SCALE >= 1 AND NUMERIC_PRECISION - NUMERIC_SCALE >= 3
  );
SELECT ROW_COUNT() AS inserted_quiz_1175;

SET @crossword_key_1175 = _utf8mb4'{
  "type": "crossword",
  "policy": "coptic-words-v1",
  "title": "اختبار كلمات متقاطعة · الفارق بين الكلمات القبطية واليونانية",
  "version": 1,
  "pass_percentage": 60,
  "lesson_id": 1175,
  "level": "L4",
  "source": "L4-Primary-5&6.docx · الفارق بين الكلمات القبطية و اليونانية · ص 60–61",
  "support": "none",
  "cells": {
    "0,0": "Ϩ",
    "1,0": "ⲓ",
    "2,0": "ⲣ",
    "3,0": "ⲏ",
    "4,0": "ⲛ",
    "5,0": "ⲏ",
    "0,1": "ⲱ",
    "0,2": "ⲇ",
    "0,3": "ⲏ",
    "3,-3": "ⲝ",
    "3,-2": "ⲟ",
    "3,-1": "ⲙ",
    "5,-3": "Ⲁ",
    "5,-2": "ⲛ",
    "5,-1": "ⲍ",
    "5,1": "ⲃ",
    "1,-3": "ⲗ",
    "2,-3": "ⲓ",
    "6,-3": "ⲅ",
    "7,-3": "ⲓ",
    "8,-3": "ⲁ"
  },
  "prefills": [],
  "words": [
    {
      "id": "w1",
      "number": 1,
      "direction": "across",
      "clue": "كلمة ستارة، من أمثلة وجود حرف إكسي في كلمة قبطية.",
      "answer": "ⲗⲓⲝ",
      "cells": [
        "1,-3",
        "2,-3",
        "3,-3"
      ]
    },
    {
      "id": "w5",
      "number": 2,
      "direction": "down",
      "clue": "كلمة مسطرة، من الأمثلة اليونانية في الجدول.",
      "answer": "ⲝⲟⲙⲏ",
      "cells": [
        "3,-3",
        "3,-2",
        "3,-1",
        "3,0"
      ]
    },
    {
      "id": "w0",
      "number": 3,
      "direction": "down",
      "clue": "كلمة مدرسة، من الأمثلة الاستثنائية في الدرس.",
      "answer": "Ⲁⲛⲍⲏⲃ",
      "cells": [
        "5,-3",
        "5,-2",
        "5,-1",
        "5,0",
        "5,1"
      ]
    },
    {
      "id": "w4",
      "number": 3,
      "direction": "across",
      "clue": "جذر كلمة القديسة بعد حذف أداة التعريف، حسب مثال الدرس.",
      "answer": "ⲁⲅⲓⲁ",
      "cells": [
        "5,-3",
        "6,-3",
        "7,-3",
        "8,-3"
      ]
    },
    {
      "id": "w2",
      "number": 4,
      "direction": "across",
      "clue": "كلمة سلام، من أمثلة علامة التنفس الهائي.",
      "answer": "Ϩⲓⲣⲏⲛⲏ",
      "cells": [
        "0,0",
        "1,0",
        "2,0",
        "3,0",
        "4,0",
        "5,0"
      ]
    },
    {
      "id": "w3",
      "number": 4,
      "direction": "down",
      "clue": "كلمة تسبحة، من أمثلة علامة التنفس الهائي.",
      "answer": "Ϩⲱⲇⲏ",
      "cells": [
        "0,0",
        "0,1",
        "0,2",
        "0,3"
      ]
    }
  ]
}';

INSERT INTO `2169291_shamamsa`.el_quiz_answer_keys (quiz_id, content_version, answer_key_json)
SELECT q.id, q.content_version, @crossword_key_1175
FROM `2169291_shamamsa`.el_quizzes AS q
JOIN `2169291_shamamsa`.el_lessons AS l ON l.id = q.lesson_id
JOIN `2169291_shamamsa`.el_courses AS c ON c.id = l.course_id
JOIN `2169291_shamamsa`.el_schools AS s ON s.id = c.school_id
WHERE l.id = 1175 AND BINARY l.url = BINARY 'coptic-primary-5-6-coptic-greek-words'
  AND BINARY c.url = BINARY 'coptic-primary-5-6' AND BINARY s.url = BINARY 'coptic'
  AND BINARY l.content_path = BINARY 'elearning/coptic-primary-5-6/coptic-primary-5-6-coptic-greek-words.html'
  AND l.to_publish = 0 AND c.to_publish = 1
  AND q.is_published = 0 AND q.content_version = 1 AND q.pass_percentage = 60
  AND BINARY q.title = BINARY _utf8mb4'اختبار كلمات متقاطعة · الفارق بين الكلمات القبطية واليونانية'
  AND q.content_key = 'coptic-primary-5-6-coptic-greek-words-crossword-v1' AND q.content_hash = 'fa055434879b14263c1c3c01bacc75ad7ce5aaf5befc1aff650473f16fe1e4d6'
  AND NOT EXISTS (
      SELECT 1 FROM `2169291_shamamsa`.el_quiz_answer_keys AS existing
      WHERE existing.quiz_id = q.id AND existing.content_version = q.content_version
  )
  AND EXISTS (
      SELECT 1 FROM information_schema.COLUMNS
      WHERE TABLE_SCHEMA = '2169291_shamamsa' AND TABLE_NAME = 'el_quiz_attempts'
        AND COLUMN_NAME = 'score_percentage' AND DATA_TYPE = 'decimal'
        AND NUMERIC_SCALE >= 1 AND NUMERIC_PRECISION - NUMERIC_SCALE >= 3
  );
SELECT ROW_COUNT() AS inserted_key_1175;

-- Expect two rows with publication flags 0 and definition_matches = 1.
SELECT l.id AS lesson_id, l.to_publish AS lesson_published, q.id AS quiz_id,
       q.is_published AS quiz_published, q.content_key, q.content_version, q.content_hash,
       CASE l.id
           WHEN 1166 THEN k.answer_key_json = CAST(@crossword_key_1166 AS JSON)
           WHEN 1175 THEN k.answer_key_json = CAST(@crossword_key_1175 AS JSON)
       END AS definition_matches
FROM `2169291_shamamsa`.el_lessons AS l
LEFT JOIN `2169291_shamamsa`.el_quizzes AS q ON q.lesson_id = l.id
LEFT JOIN `2169291_shamamsa`.el_quiz_answer_keys AS k
    ON k.quiz_id = q.id AND k.content_version = q.content_version
WHERE l.id IN (1166, 1175)
ORDER BY l.id, q.id;
