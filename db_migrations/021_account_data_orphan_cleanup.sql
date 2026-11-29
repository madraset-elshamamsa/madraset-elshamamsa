-- Review only, 2026-11-29. Remove rows with no BasicInfo account before migration 021.
-- Do not execute this file as a batch. Follow the README review and recovery steps.
-- Production target: AwardSpace, 2169291_shamamsa. Rehearse on an isolated restore.
-- Keep writes paused and foreign_key_checks enabled. Require a restorable backup.
-- Re-run the read-only preflight immediately before execution. The counts below
-- are the observed baseline. Stop for review if orphan counts differ in any of
-- the 19 tables. Use fresh total counts to verify the actual before/after delta.
-- Run each DELETE and its ROW_COUNT() read together in the same connection.
-- Stop after any unexpected row count, warning, or error. Check live DELETE
-- triggers and inbound references to each child table before applying any block.
-- The statements qualify rows by missing account, and target only the child alias.

-- MyISAM: 21 expected deletions across six tables. Changes commit immediately.
-- LikedAl7an: 5 expected from 877 observed rows.
DELETE child
FROM `LikedAl7an` AS child
LEFT JOIN BasicInfo AS account ON account.UserID = child.UserID
WHERE account.UserID IS NULL;
SELECT ROW_COUNT() AS deleted_rows;

-- LikedArticles: 1 expected from 871 observed rows.
DELETE child
FROM `LikedArticles` AS child
LEFT JOIN BasicInfo AS account ON account.UserID = child.UserID
WHERE account.UserID IS NULL;
SELECT ROW_COUNT() AS deleted_rows;

-- LearntAl7an: 10 expected from 6280 observed rows.
DELETE child
FROM `LearntAl7an` AS child
LEFT JOIN BasicInfo AS account ON account.UserID = child.UserID
WHERE account.UserID IS NULL;
SELECT ROW_COUNT() AS deleted_rows;

-- LearntCopticLessons: 1 expected from 432 observed rows.
DELETE child
FROM `LearntCopticLessons` AS child
LEFT JOIN BasicInfo AS account ON account.UserID = child.UserID
WHERE account.UserID IS NULL;
SELECT ROW_COUNT() AS deleted_rows;

-- QuestionsAnswers: 2 expected from 391 observed rows.
DELETE child
FROM `QuestionsAnswers` AS child
LEFT JOIN BasicInfo AS account ON account.UserID = child.UserID
WHERE account.UserID IS NULL;
SELECT ROW_COUNT() AS deleted_rows;

-- QuestionsAnswersFeb20192: 2 expected from 354 observed rows.
DELETE child
FROM `QuestionsAnswersFeb20192` AS child
LEFT JOIN BasicInfo AS account ON account.UserID = child.UserID
WHERE account.UserID IS NULL;
SELECT ROW_COUNT() AS deleted_rows;

-- InnoDB: six expected deletions across six tables. Use a single persistent
-- connection. Begin a transaction manually, run and verify these six pairs, and
-- rerun the orphan checks before manually committing. Roll back on any mismatch.
-- Keep subsequent ALTER TABLE statements out of this transaction.
-- el_user_progress: 1 expected from 167 observed rows.
DELETE child
FROM `el_user_progress` AS child
LEFT JOIN BasicInfo AS account ON account.UserID = child.user_id
WHERE account.UserID IS NULL;
SELECT ROW_COUNT() AS deleted_rows;

-- el_course_enrollments: 1 expected from 9 observed rows.
DELETE child
FROM `el_course_enrollments` AS child
LEFT JOIN BasicInfo AS account ON account.UserID = child.user_id
WHERE account.UserID IS NULL;
SELECT ROW_COUNT() AS deleted_rows;

-- el_gamification_preferences: 1 expected from 4 observed rows.
DELETE child
FROM `el_gamification_preferences` AS child
LEFT JOIN BasicInfo AS account ON account.UserID = child.user_id
WHERE account.UserID IS NULL;
SELECT ROW_COUNT() AS deleted_rows;

-- el_learning_days: 1 expected from 15 observed rows.
DELETE child
FROM `el_learning_days` AS child
LEFT JOIN BasicInfo AS account ON account.UserID = child.user_id
WHERE account.UserID IS NULL;
SELECT ROW_COUNT() AS deleted_rows;

-- el_weekly_progress: 1 expected from 19 observed rows.
DELETE child
FROM `el_weekly_progress` AS child
LEFT JOIN BasicInfo AS account ON account.UserID = child.user_id
WHERE account.UserID IS NULL;
SELECT ROW_COUNT() AS deleted_rows;

-- el_user_badges: 1 expected from 11 observed rows.
DELETE child
FROM `el_user_badges` AS child
LEFT JOIN BasicInfo AS account ON account.UserID = child.user_id
WHERE account.UserID IS NULL;
SELECT ROW_COUNT() AS deleted_rows;
