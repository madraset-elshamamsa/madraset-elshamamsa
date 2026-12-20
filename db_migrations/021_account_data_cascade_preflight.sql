-- Review only, 2026-11-29. Read-only preflight and postflight for migration 021.
-- Select the intended database explicitly in the client before running these checks.
-- Run metadata first. Run individual count statements only for verified existing
-- tables and columns. A missing table requires checking its feature/migration status.

SELECT DATABASE() AS target_database, VERSION() AS server_version,
       @@SESSION.sql_mode AS sql_mode, @@SESSION.foreign_key_checks AS foreign_key_checks;

SELECT t.TABLE_NAME, t.ENGINE, t.DATA_LENGTH, t.INDEX_LENGTH, c.COLUMN_TYPE,
       c.IS_NULLABLE, c.COLUMN_KEY, s.INDEX_NAME, s.NON_UNIQUE
FROM information_schema.TABLES AS t
JOIN information_schema.COLUMNS AS c
  ON c.TABLE_SCHEMA = t.TABLE_SCHEMA AND c.TABLE_NAME = t.TABLE_NAME
LEFT JOIN information_schema.STATISTICS AS s
  ON s.TABLE_SCHEMA = c.TABLE_SCHEMA AND s.TABLE_NAME = c.TABLE_NAME
 AND s.COLUMN_NAME = c.COLUMN_NAME AND s.SEQ_IN_INDEX = 1
WHERE t.TABLE_SCHEMA = DATABASE()
  AND (
    (c.COLUMN_NAME = 'UserID' AND t.TABLE_NAME IN (
        'BasicInfo',
        'LikedAl7an',
        'LikedArticles',
        'LikedCartoon',
        'LikedQuotes',
        'LikedSeneksar',
        'LikedVerses',
        'LikedWa3zat',
        'LearntAl7an',
        'LearntCopticLessons',
        'QuestionsAnswers',
        'QuestionsAnswersFeb20192',
        'eLearning_Liked_Taqs_Lessons'
    ))
    OR (c.COLUMN_NAME = 'user_id' AND t.TABLE_NAME IN (
        'el_user_progress',
        'el_quiz_attempts',
        'el_course_enrollments',
        'el_gamification_preferences',
        'el_learning_days',
        'el_weekly_progress',
        'el_user_badges'
    ))
  )
ORDER BY t.TABLE_NAME, s.INDEX_NAME;

SELECT k.TABLE_SCHEMA, k.TABLE_NAME, k.COLUMN_NAME, k.CONSTRAINT_NAME,
       k.REFERENCED_TABLE_SCHEMA, k.REFERENCED_TABLE_NAME,
       k.REFERENCED_COLUMN_NAME, r.DELETE_RULE
FROM information_schema.KEY_COLUMN_USAGE AS k
JOIN information_schema.REFERENTIAL_CONSTRAINTS AS r
  ON r.CONSTRAINT_SCHEMA = k.CONSTRAINT_SCHEMA
 AND r.TABLE_NAME = k.TABLE_NAME AND r.CONSTRAINT_NAME = k.CONSTRAINT_NAME
WHERE (k.REFERENCED_TABLE_SCHEMA = DATABASE() AND k.REFERENCED_TABLE_NAME = 'BasicInfo')
   OR (k.TABLE_SCHEMA = DATABASE() AND (
    LEFT(k.CONSTRAINT_NAME, 6) = 'fk_ad_'
    OR k.TABLE_NAME IN (
        'LikedAl7an',
        'LikedArticles',
        'LikedCartoon',
        'LikedQuotes',
        'LikedSeneksar',
        'LikedVerses',
        'LikedWa3zat',
        'LearntAl7an',
        'LearntCopticLessons',
        'QuestionsAnswers',
        'QuestionsAnswersFeb20192',
        'eLearning_Liked_Taqs_Lessons',
        'el_user_progress',
        'el_quiz_attempts',
        'el_course_enrollments',
        'el_gamification_preferences',
        'el_learning_days',
        'el_weekly_progress',
        'el_user_badges'
    )
  ))
ORDER BY k.TABLE_SCHEMA, k.TABLE_NAME, k.CONSTRAINT_NAME, k.ORDINAL_POSITION;

-- Account row count before and after DDL should match while writes are paused.
SELECT COUNT(*) AS account_rows FROM BasicInfo;

-- No user values are returned. Any orphan rows stop this proposal for review.
SELECT 'LikedAl7an' AS table_name, COUNT(*) AS total_rows,
       COUNT(CASE WHEN account.UserID IS NULL THEN 1 END) AS orphan_rows
FROM LikedAl7an AS child
LEFT JOIN BasicInfo AS account ON account.UserID = child.UserID;

SELECT 'LikedArticles' AS table_name, COUNT(*) AS total_rows,
       COUNT(CASE WHEN account.UserID IS NULL THEN 1 END) AS orphan_rows
FROM LikedArticles AS child
LEFT JOIN BasicInfo AS account ON account.UserID = child.UserID;

SELECT 'LikedCartoon' AS table_name, COUNT(*) AS total_rows,
       COUNT(CASE WHEN account.UserID IS NULL THEN 1 END) AS orphan_rows
FROM LikedCartoon AS child
LEFT JOIN BasicInfo AS account ON account.UserID = child.UserID;

SELECT 'LikedQuotes' AS table_name, COUNT(*) AS total_rows,
       COUNT(CASE WHEN account.UserID IS NULL THEN 1 END) AS orphan_rows
FROM LikedQuotes AS child
LEFT JOIN BasicInfo AS account ON account.UserID = child.UserID;

SELECT 'LikedSeneksar' AS table_name, COUNT(*) AS total_rows,
       COUNT(CASE WHEN account.UserID IS NULL THEN 1 END) AS orphan_rows
FROM LikedSeneksar AS child
LEFT JOIN BasicInfo AS account ON account.UserID = child.UserID;

SELECT 'LikedVerses' AS table_name, COUNT(*) AS total_rows,
       COUNT(CASE WHEN account.UserID IS NULL THEN 1 END) AS orphan_rows
FROM LikedVerses AS child
LEFT JOIN BasicInfo AS account ON account.UserID = child.UserID;

SELECT 'LikedWa3zat' AS table_name, COUNT(*) AS total_rows,
       COUNT(CASE WHEN account.UserID IS NULL THEN 1 END) AS orphan_rows
FROM LikedWa3zat AS child
LEFT JOIN BasicInfo AS account ON account.UserID = child.UserID;

SELECT 'LearntAl7an' AS table_name, COUNT(*) AS total_rows,
       COUNT(CASE WHEN account.UserID IS NULL THEN 1 END) AS orphan_rows
FROM LearntAl7an AS child
LEFT JOIN BasicInfo AS account ON account.UserID = child.UserID;

SELECT 'LearntCopticLessons' AS table_name, COUNT(*) AS total_rows,
       COUNT(CASE WHEN account.UserID IS NULL THEN 1 END) AS orphan_rows
FROM LearntCopticLessons AS child
LEFT JOIN BasicInfo AS account ON account.UserID = child.UserID;

SELECT 'QuestionsAnswers' AS table_name, COUNT(*) AS total_rows,
       COUNT(CASE WHEN account.UserID IS NULL THEN 1 END) AS orphan_rows
FROM QuestionsAnswers AS child
LEFT JOIN BasicInfo AS account ON account.UserID = child.UserID;

SELECT 'QuestionsAnswersFeb20192' AS table_name, COUNT(*) AS total_rows,
       COUNT(CASE WHEN account.UserID IS NULL THEN 1 END) AS orphan_rows
FROM QuestionsAnswersFeb20192 AS child
LEFT JOIN BasicInfo AS account ON account.UserID = child.UserID;

SELECT 'eLearning_Liked_Taqs_Lessons' AS table_name, COUNT(*) AS total_rows,
       COUNT(CASE WHEN account.UserID IS NULL THEN 1 END) AS orphan_rows
FROM eLearning_Liked_Taqs_Lessons AS child
LEFT JOIN BasicInfo AS account ON account.UserID = child.UserID;

SELECT 'el_user_progress' AS table_name, COUNT(*) AS total_rows,
       COUNT(CASE WHEN account.UserID IS NULL THEN 1 END) AS orphan_rows
FROM el_user_progress AS child
LEFT JOIN BasicInfo AS account ON account.UserID = child.user_id;

SELECT 'el_quiz_attempts' AS table_name, COUNT(*) AS total_rows,
       COUNT(CASE WHEN account.UserID IS NULL THEN 1 END) AS orphan_rows
FROM el_quiz_attempts AS child
LEFT JOIN BasicInfo AS account ON account.UserID = child.user_id;

SELECT 'el_course_enrollments' AS table_name, COUNT(*) AS total_rows,
       COUNT(CASE WHEN account.UserID IS NULL THEN 1 END) AS orphan_rows
FROM el_course_enrollments AS child
LEFT JOIN BasicInfo AS account ON account.UserID = child.user_id;

SELECT 'el_gamification_preferences' AS table_name, COUNT(*) AS total_rows,
       COUNT(CASE WHEN account.UserID IS NULL THEN 1 END) AS orphan_rows
FROM el_gamification_preferences AS child
LEFT JOIN BasicInfo AS account ON account.UserID = child.user_id;

SELECT 'el_learning_days' AS table_name, COUNT(*) AS total_rows,
       COUNT(CASE WHEN account.UserID IS NULL THEN 1 END) AS orphan_rows
FROM el_learning_days AS child
LEFT JOIN BasicInfo AS account ON account.UserID = child.user_id;

SELECT 'el_weekly_progress' AS table_name, COUNT(*) AS total_rows,
       COUNT(CASE WHEN account.UserID IS NULL THEN 1 END) AS orphan_rows
FROM el_weekly_progress AS child
LEFT JOIN BasicInfo AS account ON account.UserID = child.user_id;

SELECT 'el_user_badges' AS table_name, COUNT(*) AS total_rows,
       COUNT(CASE WHEN account.UserID IS NULL THEN 1 END) AS orphan_rows
FROM el_user_badges AS child
LEFT JOIN BasicInfo AS account ON account.UserID = child.user_id;
