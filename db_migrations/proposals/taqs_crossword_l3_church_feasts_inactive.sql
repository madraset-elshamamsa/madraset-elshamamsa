-- Private production handoff for lesson 1091. Operator-run in phpMyAdmin.
-- Verify a current backup and coordinate quiz writers. Run as one UTF-8 batch.
-- Two scoped inserts, at most one inactive quiz and one private version-1 key.
-- A retry retains existing rows. Inspect the final match before any publication.
-- To stop the release, retain the inactive quiz and key.

INSERT INTO `2169291_shamamsa`.el_quizzes
    (lesson_id, title, pass_percentage, content_key, content_version, content_hash, is_published)
SELECT l.id, _utf8mb4'اختبار كلمات متقاطعة · أعياد الكنيسة', 60, 'taqs-primary-3-4-church-feasts-crossword-v1', 1, 'a768a502ab6f9ffbb27aaf703d2bf67c696efc50320e0250830ff8a965116461', 0
FROM `2169291_shamamsa`.el_lessons AS l
JOIN `2169291_shamamsa`.el_courses AS c ON c.id = l.course_id
JOIN `2169291_shamamsa`.el_schools AS s ON s.id = c.school_id
WHERE l.id = 1091 AND CAST(l.url AS BINARY) = CAST('taqs-primary-3-4-church-feasts' AS BINARY)
  AND c.url = 'taqs-primary-3-4' AND s.url = 'taqs'
  AND CAST(l.content_path AS BINARY) = CAST('elearning/taqs-primary-3-4/taqs-primary-3-4-church-feasts.html' AS BINARY)
  AND l.to_publish = 1 AND c.to_publish = 0
  AND (l.publish_date IS NULL OR l.publish_date <= NOW())
  AND EXISTS (
      SELECT 1 FROM information_schema.COLUMNS
      WHERE TABLE_SCHEMA = '2169291_shamamsa' AND TABLE_NAME = 'el_quiz_attempts'
        AND COLUMN_NAME = 'score_percentage' AND DATA_TYPE = 'decimal'
        AND NUMERIC_SCALE >= 1 AND NUMERIC_PRECISION - NUMERIC_SCALE >= 3
  )
  AND NOT EXISTS (SELECT 1 FROM `2169291_shamamsa`.el_quizzes AS other WHERE other.lesson_id = l.id)
  AND NOT EXISTS (SELECT 1 FROM `2169291_shamamsa`.el_quizzes AS other WHERE other.content_key = 'taqs-primary-3-4-church-feasts-crossword-v1');
SELECT ROW_COUNT() AS inserted_quizzes;

SET @taqs_church_feasts_key = _utf8mb4'{
  "type": "crossword",
  "policy": "arabic-words-v1",
  "title": "اختبار كلمات متقاطعة · أعياد الكنيسة",
  "version": 1,
  "pass_percentage": 60,
  "lesson_id": 1091,
  "level": "L3",
  "source": "L3-Primary-3&4.docx · أعياد الكنيسة · ص 30–32",
  "support": "none",
  "cells": {
    "0,0": "ا",
    "-1,0": "ل",
    "-2,0": "غ",
    "-3,0": "ط",
    "-4,0": "ا",
    "-5,0": "س",
    "0,1": "ل",
    "0,2": "ت",
    "0,3": "ج",
    "0,4": "ل",
    "0,5": "ي",
    "-4,1": "ل",
    "-4,2": "ب",
    "-4,3": "ش",
    "-4,4": "ا",
    "-4,5": "ر",
    "-4,6": "ة",
    "1,4": "ا",
    "-1,4": "م",
    "-2,4": "ي",
    "-3,4": "ل",
    "-5,4": "د"
  },
  "prefills": [],
  "words": [
    {
      "id": "w2",
      "number": 1,
      "direction": "across",
      "clue": "العيد الذي نتذكر فيه معمودية السيد المسيح وظهور الثالوث القدوس.",
      "answer": "الغطاس",
      "cells": [
        "0,0",
        "-1,0",
        "-2,0",
        "-3,0",
        "-4,0",
        "-5,0"
      ]
    },
    {
      "id": "w3",
      "number": 1,
      "direction": "down",
      "clue": "العيد السيدي الصغير في 13 مسرى.",
      "answer": "التجلي",
      "cells": [
        "0,0",
        "0,1",
        "0,2",
        "0,3",
        "0,4",
        "0,5"
      ]
    },
    {
      "id": "w0",
      "number": 2,
      "direction": "down",
      "clue": "العيد السيدي الكبير في 29 برمهات، قبل الميلاد بتسعة شهور.",
      "answer": "البشارة",
      "cells": [
        "-4,0",
        "-4,1",
        "-4,2",
        "-4,3",
        "-4,4",
        "-4,5",
        "-4,6"
      ]
    },
    {
      "id": "w1",
      "number": 3,
      "direction": "across",
      "clue": "العيد السيدي الكبير في 29 كيهك.",
      "answer": "الميلاد",
      "cells": [
        "1,4",
        "0,4",
        "-1,4",
        "-2,4",
        "-3,4",
        "-4,4",
        "-5,4"
      ]
    }
  ]
}';

INSERT INTO `2169291_shamamsa`.el_quiz_answer_keys (quiz_id, content_version, answer_key_json)
SELECT q.id, q.content_version, @taqs_church_feasts_key
FROM `2169291_shamamsa`.el_quizzes AS q
JOIN `2169291_shamamsa`.el_lessons AS l ON l.id = q.lesson_id
JOIN `2169291_shamamsa`.el_courses AS c ON c.id = l.course_id
JOIN `2169291_shamamsa`.el_schools AS s ON s.id = c.school_id
WHERE l.id = 1091 AND CAST(l.url AS BINARY) = CAST('taqs-primary-3-4-church-feasts' AS BINARY)
  AND c.url = 'taqs-primary-3-4' AND s.url = 'taqs'
  AND CAST(l.content_path AS BINARY) = CAST('elearning/taqs-primary-3-4/taqs-primary-3-4-church-feasts.html' AS BINARY)
  AND l.to_publish = 1 AND c.to_publish = 0
  AND (l.publish_date IS NULL OR l.publish_date <= NOW())
  AND EXISTS (
      SELECT 1 FROM information_schema.COLUMNS
      WHERE TABLE_SCHEMA = '2169291_shamamsa' AND TABLE_NAME = 'el_quiz_attempts'
        AND COLUMN_NAME = 'score_percentage' AND DATA_TYPE = 'decimal'
        AND NUMERIC_SCALE >= 1 AND NUMERIC_PRECISION - NUMERIC_SCALE >= 3
  )
  AND q.is_published = 0 AND q.content_version = 1 AND q.pass_percentage = 60
  AND CAST(q.title AS BINARY) = CAST(_utf8mb4'اختبار كلمات متقاطعة · أعياد الكنيسة' AS BINARY)
  AND q.content_key = 'taqs-primary-3-4-church-feasts-crossword-v1' AND q.content_hash = 'a768a502ab6f9ffbb27aaf703d2bf67c696efc50320e0250830ff8a965116461'
  AND NOT EXISTS (
      SELECT 1 FROM `2169291_shamamsa`.el_quiz_answer_keys AS old_key
      WHERE old_key.quiz_id = q.id AND old_key.content_version = q.content_version
  );
SELECT ROW_COUNT() AS inserted_keys;

SELECT l.id AS lesson_id, q.id AS quiz_id, q.is_published AS quiz_published,
       q.content_key, q.content_version, q.content_hash,
       k.answer_key_json = CAST(@taqs_church_feasts_key AS JSON) AS definition_matches
FROM `2169291_shamamsa`.el_lessons AS l
LEFT JOIN `2169291_shamamsa`.el_quizzes AS q ON q.lesson_id = l.id
LEFT JOIN `2169291_shamamsa`.el_quiz_answer_keys AS k
    ON k.quiz_id = q.id AND k.content_version = q.content_version
WHERE l.id = 1091
ORDER BY q.id;
