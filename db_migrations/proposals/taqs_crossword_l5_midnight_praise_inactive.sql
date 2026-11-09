-- Private production handoff for lesson 1004. Operator-run in phpMyAdmin.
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
WHERE l.id = 1004;

INSERT INTO `2169291_shamamsa`.el_quizzes
    (lesson_id, title, pass_percentage, content_key, content_version, content_hash, is_published)
SELECT l.id, _utf8mb4'اختبار كلمات متقاطعة · طقس تسبحة نصف الليل', 60, 'taqs-e3dady-midnight-praise-rite-crossword-v1', 1, '0a1e11474db8791969a0844403727c14e77a3358a9df28694c78cdfe70a0aa5d', 0
FROM `2169291_shamamsa`.el_lessons AS l
JOIN `2169291_shamamsa`.el_courses AS c ON c.id = l.course_id
JOIN `2169291_shamamsa`.el_schools AS s ON s.id = c.school_id
WHERE l.id = 1004 AND CAST(l.url AS BINARY) = CAST('taqs-e3dady-midnight-praise-rite' AS BINARY)
  AND CAST(c.url AS BINARY) = CAST('taqs-e3dady' AS BINARY) AND CAST(s.url AS BINARY) = CAST('taqs' AS BINARY)
  AND CAST(l.content_path AS BINARY) = CAST('elearning/taqs-e3dady/taqs-e3dady-midnight-praise-rite.html' AS BINARY)
  AND l.to_publish = 1
  AND (l.publish_date IS NULL OR l.publish_date <= NOW())
  AND EXISTS (
      SELECT 1 FROM information_schema.COLUMNS
      WHERE TABLE_SCHEMA = '2169291_shamamsa' AND TABLE_NAME = 'el_quiz_attempts'
        AND COLUMN_NAME = 'score_percentage' AND DATA_TYPE = 'decimal'
        AND NUMERIC_SCALE >= 1 AND NUMERIC_PRECISION - NUMERIC_SCALE >= 3
  )
  AND NOT EXISTS (SELECT 1 FROM `2169291_shamamsa`.el_quizzes AS other WHERE other.lesson_id = l.id)
  AND NOT EXISTS (SELECT 1 FROM `2169291_shamamsa`.el_quizzes AS other WHERE other.content_key = 'taqs-e3dady-midnight-praise-rite-crossword-v1');
SELECT ROW_COUNT() AS inserted_quizzes;

SET @taqs_midnight_praise_key = _utf8mb4'{
  "type": "crossword",
  "policy": "arabic-words-v1",
  "title": "اختبار كلمات متقاطعة · طقس تسبحة نصف الليل",
  "version": 1,
  "pass_percentage": 60,
  "lesson_id": 1004,
  "level": "L5",
  "source": "L5-E3dady.docx · طقس تسبحة نصف الليل · ص 8",
  "support": "none",
  "cells": {
    "0,0": "ا",
    "0,1": "ل",
    "0,2": "إ",
    "0,3": "ب",
    "0,4": "ص",
    "0,5": "ا",
    "0,6": "ل",
    "0,7": "ي",
    "0,8": "ا",
    "0,9": "ت",
    "3,7": "ا",
    "2,7": "ل",
    "1,7": "ث",
    "-1,7": "ئ",
    "-2,7": "و",
    "-3,7": "ت",
    "-4,7": "و",
    "-5,7": "ك",
    "-6,7": "ي",
    "-7,7": "ا",
    "-8,7": "ت",
    "3,9": "ا",
    "2,9": "ل",
    "1,9": "ف",
    "-1,9": "ي",
    "-2,9": "ة",
    "-6,-2": "ا",
    "-6,-1": "ل",
    "-6,0": "ذ",
    "-6,1": "ك",
    "-6,2": "ص",
    "-6,3": "و",
    "-6,4": "ل",
    "-6,5": "و",
    "-6,6": "ج",
    "-6,8": "ا",
    "-6,9": "ت",
    "-8,8": "ي",
    "-8,9": "ن",
    "-8,10": "ث",
    "-8,11": "ي",
    "-8,12": "ن",
    "-8,13": "و",
    "-2,1": "ا",
    "-3,1": "ل",
    "-4,1": "ش",
    "-5,1": "ا",
    "-7,1": "ر",
    "-8,1": "ي",
    "-9,1": "ن",
    "2,6": "ا",
    "2,8": "خ",
    "2,10": "ي",
    "2,11": "ق",
    "2,12": "ة",
    "6,1": "إ",
    "5,1": "س",
    "4,1": "ر",
    "3,1": "ا",
    "2,1": "ئ",
    "1,1": "ي"
  },
  "prefills": [],
  "words": [
    {
      "id": "w8",
      "number": 1,
      "direction": "down",
      "clue": "أكمل اسم محطة تذكار القديسين في الدرس: المجمع و... .",
      "answer": "الذكصولوجيات",
      "cells": [
        "-6,-2",
        "-6,-1",
        "-6,0",
        "-6,1",
        "-6,2",
        "-6,3",
        "-6,4",
        "-6,5",
        "-6,6",
        "-6,7",
        "-6,8",
        "-6,9"
      ]
    },
    {
      "id": "w6",
      "number": 2,
      "direction": "down",
      "clue": "ما اسم القطع الخاصة باسم الرب يسوع في ترتيب التسبحة؟",
      "answer": "الإبصاليات",
      "cells": [
        "0,0",
        "0,1",
        "0,2",
        "0,3",
        "0,4",
        "0,5",
        "0,6",
        "0,7",
        "0,8",
        "0,9"
      ]
    },
    {
      "id": "w4",
      "number": 3,
      "direction": "across",
      "clue": "الهوس الأول ولبشه يذكران خروج بني ... من أرض مصر.",
      "answer": "إسرائيل",
      "cells": [
        "6,1",
        "5,1",
        "4,1",
        "3,1",
        "2,1",
        "1,1",
        "0,1"
      ]
    },
    {
      "id": "w2",
      "number": 4,
      "direction": "across",
      "clue": "اسم تسبحة الهوس الثاني ولبشه في الدرس: تسبحة ... .",
      "answer": "الشاكرين",
      "cells": [
        "-2,1",
        "-3,1",
        "-4,1",
        "-5,1",
        "-6,1",
        "-7,1",
        "-8,1",
        "-9,1"
      ]
    },
    {
      "id": "w3",
      "number": 5,
      "direction": "down",
      "clue": "يدعو الهوس الثالث ... كلها أن تبارك الرب.",
      "answer": "الخليقة",
      "cells": [
        "2,6",
        "2,7",
        "2,8",
        "2,9",
        "2,10",
        "2,11",
        "2,12"
      ]
    },
    {
      "id": "w7",
      "number": 6,
      "direction": "across",
      "clue": "ما اسم القطع التي تأتي بعد الإبصاليات، وتشرح التجسد والفداء؟",
      "answer": "الثيئوتوكيات",
      "cells": [
        "3,7",
        "2,7",
        "1,7",
        "0,7",
        "-1,7",
        "-2,7",
        "-3,7",
        "-4,7",
        "-5,7",
        "-6,7",
        "-7,7",
        "-8,7"
      ]
    },
    {
      "id": "w1",
      "number": 7,
      "direction": "down",
      "clue": "اللحن الذي يبدأ به ترتيب الرحلة، ومعناه قوموا يا بني النور.",
      "answer": "تين ثينو",
      "cells": [
        "-8,7",
        "-8,8",
        "-8,9",
        "-8,10",
        "-8,11",
        "-8,12",
        "-8,13"
      ]
    },
    {
      "id": "w5",
      "number": 8,
      "direction": "across",
      "clue": "أكمل: «اسمو إبتشويس» و«تينين» من تسبحة الثلاثة ... .",
      "answer": "الفتية",
      "cells": [
        "3,9",
        "2,9",
        "1,9",
        "0,9",
        "-1,9",
        "-2,9"
      ]
    }
  ],
  "cell_variants": {
    "-6,-2": [
      "ا",
      "أ",
      "إ"
    ],
    "-6,8": [
      "ا",
      "أ",
      "إ"
    ],
    "0,0": [
      "ا",
      "أ",
      "إ"
    ],
    "0,2": [
      "إ",
      "ا",
      "أ"
    ],
    "0,5": [
      "ا",
      "أ",
      "إ"
    ],
    "0,8": [
      "ا",
      "أ",
      "إ"
    ],
    "6,1": [
      "إ",
      "ا",
      "أ"
    ],
    "3,1": [
      "ا",
      "أ",
      "إ"
    ],
    "-2,1": [
      "ا",
      "أ",
      "إ"
    ],
    "-5,1": [
      "ا",
      "أ",
      "إ"
    ],
    "2,6": [
      "ا",
      "أ",
      "إ"
    ],
    "3,7": [
      "ا",
      "أ",
      "إ"
    ],
    "-3,7": [
      "ت",
      "ط"
    ],
    "-7,7": [
      "ا",
      "أ",
      "إ"
    ],
    "3,9": [
      "ا",
      "أ",
      "إ"
    ]
  }
}';

INSERT INTO `2169291_shamamsa`.el_quiz_answer_keys (quiz_id, content_version, answer_key_json)
SELECT q.id, q.content_version, @taqs_midnight_praise_key
FROM `2169291_shamamsa`.el_quizzes AS q
JOIN `2169291_shamamsa`.el_lessons AS l ON l.id = q.lesson_id
JOIN `2169291_shamamsa`.el_courses AS c ON c.id = l.course_id
JOIN `2169291_shamamsa`.el_schools AS s ON s.id = c.school_id
WHERE l.id = 1004 AND CAST(l.url AS BINARY) = CAST('taqs-e3dady-midnight-praise-rite' AS BINARY)
  AND CAST(c.url AS BINARY) = CAST('taqs-e3dady' AS BINARY) AND CAST(s.url AS BINARY) = CAST('taqs' AS BINARY)
  AND CAST(l.content_path AS BINARY) = CAST('elearning/taqs-e3dady/taqs-e3dady-midnight-praise-rite.html' AS BINARY)
  AND l.to_publish = 1
  AND (l.publish_date IS NULL OR l.publish_date <= NOW())
  AND EXISTS (
      SELECT 1 FROM information_schema.COLUMNS
      WHERE TABLE_SCHEMA = '2169291_shamamsa' AND TABLE_NAME = 'el_quiz_attempts'
        AND COLUMN_NAME = 'score_percentage' AND DATA_TYPE = 'decimal'
        AND NUMERIC_SCALE >= 1 AND NUMERIC_PRECISION - NUMERIC_SCALE >= 3
  )
  AND q.is_published = 0 AND q.content_version = 1 AND q.pass_percentage = 60
  AND CAST(q.title AS BINARY) = CAST(_utf8mb4'اختبار كلمات متقاطعة · طقس تسبحة نصف الليل' AS BINARY)
  AND q.content_key = 'taqs-e3dady-midnight-praise-rite-crossword-v1' AND q.content_hash = '0a1e11474db8791969a0844403727c14e77a3358a9df28694c78cdfe70a0aa5d'
  AND NOT EXISTS (
      SELECT 1 FROM `2169291_shamamsa`.el_quiz_answer_keys AS old_key
      WHERE old_key.quiz_id = q.id AND old_key.content_version = q.content_version
  );
SELECT ROW_COUNT() AS inserted_keys;

SELECT l.id AS lesson_id, q.id AS quiz_id, q.is_published AS quiz_published,
       q.content_key, q.content_version, q.content_hash,
       k.answer_key_json = CAST(@taqs_midnight_praise_key AS JSON) AS definition_matches
FROM `2169291_shamamsa`.el_lessons AS l
LEFT JOIN `2169291_shamamsa`.el_quizzes AS q ON q.lesson_id = l.id
LEFT JOIN `2169291_shamamsa`.el_quiz_answer_keys AS k
    ON k.quiz_id = q.id AND k.content_version = q.content_version
WHERE l.id = 1004
ORDER BY q.id;
