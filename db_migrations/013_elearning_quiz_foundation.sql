-- Migration 013: Lesson quiz foundation | Created: 2026-10-11
-- REVIEW ONLY. Never executed by an agent or the quiz handoff generator.
-- Requires migration 005, MySQL JSON support, and InnoDB on all quiz tables.
-- HIGH RISK: four ALTER TABLE statements can lock/rebuild tables; run ONCE only
-- in a separately authorized maintenance window after backup and staging review.
-- Existing attempts remain intact and count toward the three-attempt allowance.
-- Existing quizzes become inactive until their definitions are reviewed/published.
-- Read-only preflight: inspect current columns/indexes and row counts first.
SHOW CREATE TABLE el_quizzes;
SHOW CREATE TABLE el_quiz_questions;
SHOW CREATE TABLE el_quiz_answers;
SHOW CREATE TABLE el_quiz_attempts;
SELECT COUNT(*) AS quizzes FROM el_quizzes;
SELECT COUNT(*) AS attempts FROM el_quiz_attempts;

ALTER TABLE el_quizzes
    ADD COLUMN content_key VARCHAR(80) CHARACTER SET ascii COLLATE ascii_bin NULL,
    ADD COLUMN content_version INT NOT NULL DEFAULT 1,
    ADD COLUMN content_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NULL,
    ADD COLUMN is_published TINYINT(1) NOT NULL DEFAULT 0,
    ADD UNIQUE INDEX uq_quiz_content_key (content_key);

ALTER TABLE el_quiz_questions
    ADD COLUMN source_key VARCHAR(80) CHARACTER SET ascii COLLATE ascii_bin NULL,
    ADD COLUMN explanation TEXT NULL,
    ADD COLUMN media_json JSON NULL;

ALTER TABLE el_quiz_answers
    ADD COLUMN source_key VARCHAR(80) CHARACTER SET ascii COLLATE ascii_bin NULL,
    ADD COLUMN media_json JSON NULL;

ALTER TABLE el_quiz_attempts
    ADD COLUMN submission_key CHAR(36) CHARACTER SET ascii COLLATE ascii_bin NULL,
    ADD COLUMN request_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NULL,
    ADD COLUMN quiz_version INT NULL,
    ADD COLUMN definition_json JSON NULL,
    ADD COLUMN feedback_json JSON NULL,
    ADD UNIQUE INDEX uq_quiz_submission (user_id,quiz_id,submission_key);

-- Read-only postflight: verify additive fields and unique index.
SHOW CREATE TABLE el_quizzes;
SHOW CREATE TABLE el_quiz_attempts;
-- Rollback: roll application back first and retain these additive columns/records.
-- Restore explicit publication settings only after reviewing old quiz definitions.
-- Dropping columns/indexes would destroy evidence and needs a separate plan/backup.
-- Target environment, actual row counts, backup, and rollout timing remain unconfirmed.
