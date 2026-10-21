-- Migration 015: explicit course-wide teacher access | 2026-10-21
-- REVIEW ONLY. SQL_APPROVED authorizes preparation/review, never agent execution.
-- Adds one empty table; grants no privileges, copies no class grants, and touches
-- no accounts, attempts, saved evidence, completion, badges or existing tables.
--
-- Human prerequisites: confirm the target environment/database (the pilot selected
-- production; expected production name: 2169291_shamamsa), restorable backup,
-- maintenance timing and actual 014 staff schema plus 003/005/013 report contracts.
-- Verify referenced INT types/sign, InnoDB engines, FK/index/CHECK support and
-- existing constraint names. Migration 009 gamification remains an independent check.
-- Read the complete file and the implementation record before human staging.
--
-- Use a fresh session with no unrelated open transaction: CREATE TABLE can cause
-- implicit commits. DDL cannot be made rollback-safe by wrapping this in BEGIN.
-- Inspect preflight results BEFORE continuing to CREATE. Stop on any mismatch,
-- error, unexpected existing table or warning; do not continue-on-error or --force.
-- Do not import the whole file as an unattended batch. Run/inspect preflight,
-- then manually select CREATE, then postflight. Expected staff marker: id=1/version=1.
-- Run once. No IF NOT EXISTS: an existing table must not silently pass as ready.
-- There is no automatic partial-run repair, schema-marker bump or privilege seed.

SELECT DATABASE() AS target_database, VERSION() AS server_version;
SHOW CREATE TABLE el_staff_accounts;
SHOW CREATE TABLE el_courses;
SHOW CREATE TABLE el_staff_audit;
SHOW CREATE TABLE el_staff_schema;
SELECT id,version FROM el_staff_schema WHERE id=1;
SELECT TABLE_NAME,ENGINE FROM information_schema.TABLES
    WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='el_teacher_course_access';
SELECT COUNT(*) AS attempts_before FROM el_quiz_attempts;

-- HIGH: additive structural change; may wait for metadata locks and commits DDL.
-- Match actual referenced types before execution; never alter them automatically.
-- No ON DELETE/UPDATE CASCADE. PHP rechecks active staff roles and course grants.
-- Default inactive is intentional; the audited application explicitly sets active.
CREATE TABLE el_teacher_course_access (
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    active TINYINT(1) NOT NULL DEFAULT 0,
    PRIMARY KEY (user_id,course_id),
    INDEX idx_course_teacher (course_id,active,user_id),
    CONSTRAINT fk_course_access_staff FOREIGN KEY (user_id) REFERENCES el_staff_accounts(user_id),
    CONSTRAINT fk_course_access_course FOREIGN KEY (course_id) REFERENCES el_courses(id),
    CHECK (active IN (0,1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SHOW CREATE TABLE el_teacher_course_access;
SHOW INDEX FROM el_teacher_course_access;
SELECT COUNT(*) AS initial_course_grants FROM el_teacher_course_access;
SELECT COUNT(*) AS attempts_after FROM el_quiz_attempts;

-- Expected: one new table, zero course grants, zero writes to existing data.
-- The attempt counts are observations, not a rewrite/integrity proof. They may
-- increase under normal traffic; compare exact equality only in a quiesced test.
-- Rollback: restore the prior application release, retain the additive table and
-- any later grants/audit history. No DROP/DELETE or automatic grant revocation.
-- A coordinator retains coordinator authority; no role or identity is changed.
-- After separate release approval, verify current coordinator/teacher sessions.
-- Course grants require their own exact account/course review and audited action.
