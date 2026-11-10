-- Private production handoff for lesson 1101. Operator-run in phpMyAdmin.
-- Verify a current backup and coordinate quiz writers. Run as one UTF-8 batch.
-- Two scoped inserts, at most one inactive quiz and one private version-1 key.
-- A retry retains existing rows. Inspect the final match before any publication.
-- To stop the release, retain the inactive quiz and key.

SELECT l.id AS lesson_id, l.url, l.content_path, l.to_publish AS lesson_published,
       c.url AS course_url, c.to_publish AS course_published, s.url AS school_url,
       q.id AS existing_quiz_id, q.content_key, q.is_published AS quiz_published,
       (SELECT COUNT(*) FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = '2169291_shamamsa' AND TABLE_NAME = 'el_quiz_attempts'
          AND COLUMN_NAME = 'score_percentage' AND DATA_TYPE = 'decimal'
          AND NUMERIC_SCALE >= 1 AND NUMERIC_PRECISION - NUMERIC_SCALE >= 3) AS decimal_score_ready
FROM `2169291_shamamsa`.el_lessons AS l
JOIN `2169291_shamamsa`.el_courses AS c ON c.id = l.course_id
JOIN `2169291_shamamsa`.el_schools AS s ON s.id = c.school_id
LEFT JOIN `2169291_shamamsa`.el_quizzes AS q ON q.lesson_id = l.id
WHERE l.id = 1101;

INSERT INTO `2169291_shamamsa`.el_quizzes
    (lesson_id, title, pass_percentage, content_key, content_version, content_hash, is_published)
SELECT l.id, _utf8mb4'اختبار كلمات متقاطعة · مقارنة بين القداسات', 60, 'taqs-primary-5-6-liturgies-comparison-crossword-v1', 1, '760527fa6b9d21b561afafcb5805a40b3f2fbcf102d6579c51844ca9cba6ab96', 0
FROM `2169291_shamamsa`.el_lessons AS l
JOIN `2169291_shamamsa`.el_courses AS c ON c.id = l.course_id
JOIN `2169291_shamamsa`.el_schools AS s ON s.id = c.school_id
WHERE l.id = 1101 AND CAST(l.url AS BINARY) = CAST('taqs-primary-5-6-liturgies-comparison' AS BINARY)
  AND CAST(c.url AS BINARY) = CAST('taqs-primary-5-6' AS BINARY) AND CAST(s.url AS BINARY) = CAST('taqs' AS BINARY)
  AND CAST(l.content_path AS BINARY) = CAST('elearning/taqs-primary-5-6/taqs-primary-5-6-liturgies-comparison.html' AS BINARY)
  AND l.to_publish = 1
  AND (l.publish_date IS NULL OR l.publish_date <= NOW())
  AND EXISTS (
      SELECT 1 FROM information_schema.COLUMNS
      WHERE TABLE_SCHEMA = '2169291_shamamsa' AND TABLE_NAME = 'el_quiz_attempts'
        AND COLUMN_NAME = 'score_percentage' AND DATA_TYPE = 'decimal'
        AND NUMERIC_SCALE >= 1 AND NUMERIC_PRECISION - NUMERIC_SCALE >= 3
  )
  AND NOT EXISTS (SELECT 1 FROM `2169291_shamamsa`.el_quizzes AS other WHERE other.lesson_id = l.id)
  AND NOT EXISTS (SELECT 1 FROM `2169291_shamamsa`.el_quizzes AS other WHERE other.content_key = 'taqs-primary-5-6-liturgies-comparison-crossword-v1');
SELECT ROW_COUNT() AS inserted_quizzes;

SET @taqs_liturgies_comparison_key = _utf8mb4'{
  "type": "crossword",
  "policy": "arabic-words-v1",
  "title": "اختبار كلمات متقاطعة · مقارنة بين القداسات",
  "version": 1,
  "pass_percentage": 60,
  "lesson_id": 1101,
  "level": "L4",
  "source": "L4-Primary-5&6.docx · مقارنة بين القداسات · ص 35 وما بعدها",
  "support": "none",
  "cells": {
    "0,0": "ا",
    "0,1": "ل",
    "0,2": "ش",
    "0,3": "ا",
    "0,4": "ر",
    "0,5": "و",
    "0,6": "ب",
    "0,7": "ي",
    "0,8": "م",
    "-1,0": "ل",
    "-2,0": "ب",
    "-3,0": "ا",
    "-4,0": "س",
    "-5,0": "ي",
    "-6,0": "ل",
    "-7,0": "ي",
    "-3,1": "ل",
    "-3,2": "غ",
    "-3,3": "ر",
    "-3,4": "ي",
    "-3,5": "غ",
    "-3,6": "و",
    "-3,7": "ر",
    "-3,8": "ي",
    "-6,-1": "ا",
    "-6,1": "ك",
    "-6,2": "ي",
    "-6,3": "ر",
    "-6,4": "ل",
    "-6,5": "س",
    "-6,6": "ي",
    "-5,4": "ا",
    "-7,4": "ت",
    "-8,4": "ج",
    "-9,4": "س",
    "-10,4": "د",
    "-9,2": "ا",
    "-9,3": "ل",
    "-9,5": "ل",
    "-9,6": "ا",
    "-9,7": "م",
    "-9,8": "ة"
  },
  "prefills": [],
  "words": [
    {
      "id": "w3",
      "number": 1,
      "direction": "down",
      "clue": "القداس الذي تبدأ صلاة الصلح فيه: يا رئيس الحياة وملك الدهور. اكتب اسمه دون كلمة القداس.",
      "answer": "الكيرلسي",
      "cells": [
        "-6,-1",
        "-6,0",
        "-6,1",
        "-6,2",
        "-6,3",
        "-6,4",
        "-6,5",
        "-6,6"
      ]
    },
    {
      "id": "w6",
      "number": 2,
      "direction": "down",
      "clue": "طغمة الملائكة في العبارة: ... يسجدون لك، المذكورة في المقارنة.",
      "answer": "الشاروبيم",
      "cells": [
        "0,0",
        "0,1",
        "0,2",
        "0,3",
        "0,4",
        "0,5",
        "0,6",
        "0,7",
        "0,8"
      ]
    },
    {
      "id": "w1",
      "number": 2,
      "direction": "across",
      "clue": "القداس الذي تبدأ صلاة الصلح فيه: يا الله العظيم الأبدي. اكتب اسمه دون كلمة القداس.",
      "answer": "الباسيلي",
      "cells": [
        "0,0",
        "-1,0",
        "-2,0",
        "-3,0",
        "-4,0",
        "-5,0",
        "-6,0",
        "-7,0"
      ]
    },
    {
      "id": "w2",
      "number": 3,
      "direction": "down",
      "clue": "القداس الذي يخاطب الله الابن ويركز على التجسد والفداء. اكتب اسمه دون كلمة القداس.",
      "answer": "الغريغوري",
      "cells": [
        "-3,0",
        "-3,1",
        "-3,2",
        "-3,3",
        "-3,4",
        "-3,5",
        "-3,6",
        "-3,7",
        "-3,8"
      ]
    },
    {
      "id": "w5",
      "number": 4,
      "direction": "down",
      "clue": "أكمل: أوشية ... اللي بنصلّي فيها من أجل سلام الكنيسة.",
      "answer": "السلامة",
      "cells": [
        "-9,2",
        "-9,3",
        "-9,4",
        "-9,5",
        "-9,6",
        "-9,7",
        "-9,8"
      ]
    },
    {
      "id": "w4",
      "number": 5,
      "direction": "across",
      "clue": "أكمل: يركّز القداس الغريغوري في صلاة الصلح على ... والفداء.",
      "answer": "التجسد",
      "cells": [
        "-5,4",
        "-6,4",
        "-7,4",
        "-8,4",
        "-9,4",
        "-10,4"
      ]
    }
  ],
  "cell_variants": {
    "0,3": [
      "ا",
      "ي"
    ]
  }
}';

INSERT INTO `2169291_shamamsa`.el_quiz_answer_keys (quiz_id, content_version, answer_key_json)
SELECT q.id, q.content_version, @taqs_liturgies_comparison_key
FROM `2169291_shamamsa`.el_quizzes AS q
JOIN `2169291_shamamsa`.el_lessons AS l ON l.id = q.lesson_id
JOIN `2169291_shamamsa`.el_courses AS c ON c.id = l.course_id
JOIN `2169291_shamamsa`.el_schools AS s ON s.id = c.school_id
LEFT JOIN `2169291_shamamsa`.el_quizzes AS other_quiz ON other_quiz.lesson_id = q.lesson_id AND other_quiz.id <> q.id
WHERE l.id = 1101 AND CAST(l.url AS BINARY) = CAST('taqs-primary-5-6-liturgies-comparison' AS BINARY)
  AND CAST(c.url AS BINARY) = CAST('taqs-primary-5-6' AS BINARY) AND CAST(s.url AS BINARY) = CAST('taqs' AS BINARY)
  AND CAST(l.content_path AS BINARY) = CAST('elearning/taqs-primary-5-6/taqs-primary-5-6-liturgies-comparison.html' AS BINARY)
  AND l.to_publish = 1
  AND (l.publish_date IS NULL OR l.publish_date <= NOW())
  AND EXISTS (
      SELECT 1 FROM information_schema.COLUMNS
      WHERE TABLE_SCHEMA = '2169291_shamamsa' AND TABLE_NAME = 'el_quiz_attempts'
        AND COLUMN_NAME = 'score_percentage' AND DATA_TYPE = 'decimal'
        AND NUMERIC_SCALE >= 1 AND NUMERIC_PRECISION - NUMERIC_SCALE >= 3
  )
  AND other_quiz.id IS NULL
  AND q.is_published = 0 AND q.content_version = 1 AND q.pass_percentage = 60
  AND CAST(q.title AS BINARY) = CAST(_utf8mb4'اختبار كلمات متقاطعة · مقارنة بين القداسات' AS BINARY)
  AND q.content_key = 'taqs-primary-5-6-liturgies-comparison-crossword-v1' AND q.content_hash = '760527fa6b9d21b561afafcb5805a40b3f2fbcf102d6579c51844ca9cba6ab96'
  AND NOT EXISTS (
      SELECT 1 FROM `2169291_shamamsa`.el_quiz_answer_keys AS old_key
      WHERE old_key.quiz_id = q.id AND old_key.content_version = q.content_version
  );
SELECT ROW_COUNT() AS inserted_keys;

SELECT l.id AS lesson_id, q.id AS quiz_id, q.is_published AS quiz_published,
       q.content_key, q.content_version, q.content_hash,
       k.answer_key_json = CAST(@taqs_liturgies_comparison_key AS JSON) AS definition_matches
FROM `2169291_shamamsa`.el_lessons AS l
LEFT JOIN `2169291_shamamsa`.el_quizzes AS q ON q.lesson_id = l.id
LEFT JOIN `2169291_shamamsa`.el_quiz_answer_keys AS k
    ON k.quiz_id = q.id AND k.content_version = q.content_version
WHERE l.id = 1101
ORDER BY q.id;
