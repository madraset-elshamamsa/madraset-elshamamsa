-- Production handoff. Private answer key. Run manually in phpMyAdmin.
-- Verify a current backup and coordinate quiz writers before running.
-- Step 1. Create the table, then inspect SHOW CREATE before running Step 2.
CREATE TABLE IF NOT EXISTS `2169291_shamamsa`.`el_quiz_answer_keys` (
    quiz_id INT NOT NULL,
    content_version INT NOT NULL,
    answer_key_json JSON NOT NULL,
    PRIMARY KEY (quiz_id, content_version),
    CONSTRAINT fk_quiz_answer_key_quiz FOREIGN KEY (quiz_id)
        REFERENCES `2169291_shamamsa`.`el_quizzes` (id)
) ENGINE=InnoDB;

SHOW CREATE TABLE `2169291_shamamsa`.`el_quiz_answer_keys`;

-- Step 2. Seed only the reviewed unpublished quiz and only once.
-- Import this file as UTF-8.
INSERT INTO `2169291_shamamsa`.`el_quiz_answer_keys`
    (quiz_id, content_version, answer_key_json)
SELECT q.id, q.content_version, _utf8mb4'{
  "type": "crossword",
  "policy": "coptic-words-v1",
  "title": "اختبار كلمات متقاطعة · الأرقام — الصيغ والعدد المركب",
  "version": 1,
  "pass_percentage": 60,
  "lesson_id": 1061,
  "level": "L5",
  "source": "L5-E3dady.docx · الأرقام · ص 31–32",
  "support": "none",
  "cells": {
    "0,0": "ⲙ",
    "1,0": "ⲏ",
    "2,0": "ϯ",
    "3,0": "ⲟ",
    "4,0": "ⲩ",
    "5,0": "ⲓ̀",
    "0,1": "ⲏ",
    "0,2": "ⲧ",
    "0,3": "ⲥ̀",
    "0,4": "ⲛ",
    "0,5": "ⲁ",
    "0,6": "ⲩ",
    "3,1": "ⲩ",
    "3,2": "ⲓ̀",
    "-1,4": "ⲥ̀",
    "1,4": "ⲟ",
    "2,4": "ⲩ",
    "3,4": "ϯ",
    "2,-3": "ϣ",
    "2,-2": "ⲟ",
    "2,-1": "ⲙ",
    "-1,2": "ϥ̀",
    "1,2": "ⲉ",
    "0,-3": "ϣ",
    "1,-3": "ⲁ",
    "3,-3": "ϥ",
    "4,-3": "ⲓ",
    "4,-7": "ϣ̀",
    "4,-6": "ⲙ",
    "4,-5": "ⲏ",
    "4,-4": "ⲛ"
  },
  "prefills": [],
  "words": [
    {
      "id": "w7",
      "number": 1,
      "direction": "down",
      "clue": "العدد ثمانية بالصيغة المؤنثة.",
      "answer": "ϣ̀ⲙⲏⲛⲓ",
      "cells": [
        "4,-7",
        "4,-6",
        "4,-5",
        "4,-4",
        "4,-3"
      ]
    },
    {
      "id": "w6",
      "number": 2,
      "direction": "across",
      "clue": "العدد سبعة بالصيغة المؤنثة.",
      "answer": "ϣⲁϣϥⲓ",
      "cells": [
        "0,-3",
        "1,-3",
        "2,-3",
        "3,-3",
        "4,-3"
      ]
    },
    {
      "id": "w4",
      "number": 3,
      "direction": "down",
      "clue": "العدد ثلاثة بالصيغة المؤنثة.",
      "answer": "ϣⲟⲙϯ",
      "cells": [
        "2,-3",
        "2,-2",
        "2,-1",
        "2,0"
      ]
    },
    {
      "id": "w0",
      "number": 4,
      "direction": "across",
      "clue": "العدد أحد عشر بالصيغة المؤنثة، في كلمة واحدة.",
      "answer": "ⲙⲏϯⲟⲩⲓ̀",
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
      "id": "w1",
      "number": 4,
      "direction": "down",
      "clue": "العدد اثنا عشر بالصيغة المذكرة، في كلمة واحدة.",
      "answer": "ⲙⲏⲧⲥ̀ⲛⲁⲩ",
      "cells": [
        "0,0",
        "0,1",
        "0,2",
        "0,3",
        "0,4",
        "0,5",
        "0,6"
      ]
    },
    {
      "id": "w2",
      "number": 5,
      "direction": "down",
      "clue": "العدد واحد بالصيغة المؤنثة.",
      "answer": "ⲟⲩⲓ̀",
      "cells": [
        "3,0",
        "3,1",
        "3,2"
      ]
    },
    {
      "id": "w5",
      "number": 6,
      "direction": "across",
      "clue": "العدد أربعة بالصيغة المؤنثة.",
      "answer": "ϥ̀ⲧⲉ",
      "cells": [
        "-1,2",
        "0,2",
        "1,2"
      ]
    },
    {
      "id": "w3",
      "number": 7,
      "direction": "across",
      "clue": "العدد اثنان بالصيغة المؤنثة.",
      "answer": "ⲥ̀ⲛⲟⲩϯ",
      "cells": [
        "-1,4",
        "0,4",
        "1,4",
        "2,4",
        "3,4"
      ]
    }
  ]
}'
FROM `2169291_shamamsa`.`el_quizzes` AS q
WHERE q.id = 6 AND q.lesson_id = 1061 AND q.content_version = 1
  AND q.is_published = 0 AND q.pass_percentage = 60
  AND q.content_key = 'coptic-e3dady-numbers-crossword-v1'
  AND q.content_hash = '99a3a5b622e6fb5d711ea1bc07bbaf7fb7f123c2e57e28d4b468e97185037141'
  AND NOT EXISTS (
      SELECT 1 FROM `2169291_shamamsa`.`el_quiz_answer_keys` AS existing
      WHERE existing.quiz_id = q.id AND existing.content_version = q.content_version
  );

SELECT ROW_COUNT() AS inserted_keys;
SELECT k.quiz_id, k.content_version, q.lesson_id, q.is_published,
       JSON_TYPE(k.answer_key_json) AS definition_type
FROM `2169291_shamamsa`.`el_quiz_answer_keys` AS k
JOIN `2169291_shamamsa`.`el_quizzes` AS q ON q.id = k.quiz_id
WHERE k.quiz_id = 6 AND k.content_version = 1;
