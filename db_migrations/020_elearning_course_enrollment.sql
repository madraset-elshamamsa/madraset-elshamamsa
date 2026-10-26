-- Migration 020: explicit course enrollment and reversible class admission
-- 2026-10-25 | REVIEW ONLY. Human execution after target/schema/backup review.
-- Requires canonical 003, 013 and 014 schemas; verify 015 Staff course grants.
-- Impact: two additive InnoDB tables, plus grandfathered membership pairs from
-- existing quiz participation and linked annual class rosters. No fake seed data.
-- No existing table ALTER, progress/grade/trophy edit, deletion or role grant.
-- CREATE TABLE is structural/high risk and implicitly commits on MySQL.
-- Do not treat this entire script as an atomic transaction. Inspect any partial
-- installation before retrying. IF NOT EXISTS does not validate an old schema.
-- Existing inactive memberships are NOT reactivated by rerunning the backfill.
-- User IDs follow existing INT conventions; account validity is checked by PHP.
-- Legacy membership dates are the first recorded quiz time or roster-year start,
-- not a claim that the learner explicitly clicked Join at that historical time.
-- Application membership/state writes use explicit Africa/Cairo timestamps.
-- Rollback: revert application first; retain enrollment/state and earned history.
-- No table or data removal is authorized by this proposal.

SELECT DATABASE() AS selected_database, VERSION() AS database_version;
SHOW CREATE TABLE BasicInfo;
SHOW CREATE TABLE el_courses;
SHOW CREATE TABLE el_lessons;
SHOW CREATE TABLE el_quizzes;
SHOW CREATE TABLE el_quiz_attempts;
SHOW CREATE TABLE el_class_roster;
SHOW CREATE TABLE el_class_years;
SHOW CREATE TABLE el_class_year_courses;
SHOW CREATE TABLE el_academic_years;

-- Stop here until the database/environment, restorable backup, INT key types,
-- engines, restrictive FKs, utf8mb4 and Cairo legacy-date convention are verified.
CREATE TABLE IF NOT EXISTS el_course_enrollments (
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    active TINYINT(1) NOT NULL DEFAULT 1,
    enrolled_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    PRIMARY KEY (user_id, course_id),
    INDEX idx_enrollment_course_active_user (course_id, active, user_id),
    CONSTRAINT fk_enrollment_course FOREIGN KEY (course_id) REFERENCES el_courses(id),
    CONSTRAINT chk_enrollment_active CHECK (active IN (0,1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS el_class_admission_state (
    roster_id INT NOT NULL PRIMARY KEY,
    active TINYINT(1) NOT NULL DEFAULT 1,
    updated_at DATETIME NOT NULL,
    actor_id INT NOT NULL,
    CONSTRAINT fk_admission_state_roster FOREIGN KEY (roster_id) REFERENCES el_class_roster(id),
    CONSTRAINT chk_admission_state_active CHECK (active IN (0,1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SHOW CREATE TABLE el_course_enrollments;
SHOW CREATE TABLE el_class_admission_state;
SELECT COUNT(*) AS memberships_before FROM el_course_enrollments;

-- Read-only impact estimate: review this count before executing the INSERT.
-- These are distinct existing account/course pairs, not browsing-derived joins.
SELECT COUNT(*) AS legacy_membership_candidates
FROM (
    SELECT qa.user_id, l.course_id
    FROM el_quiz_attempts qa
    JOIN el_quizzes q ON q.id=qa.quiz_id
    JOIN el_lessons l ON l.id=q.lesson_id
    JOIN BasicInfo b ON b.UserID=qa.user_id
    JOIN el_courses c ON c.id=l.course_id
    UNION
    SELECT r.account_id, cc.course_id
    FROM el_class_roster r
    JOIN BasicInfo b ON b.UserID=r.account_id
    JOIN el_class_year_courses cc ON cc.class_year_id=r.class_year_id
    JOIN el_courses c ON c.id=cc.course_id
) legacy_pairs;

-- Bounded by the reviewed existing candidate set above. Inspect SHOW WARNINGS:
-- INSERT IGNORE can suppress errors other than duplicate membership pairs.
INSERT IGNORE INTO el_course_enrollments
    (user_id, course_id, active, enrolled_at, updated_at)
SELECT source_rows.user_id, source_rows.course_id, 1,
       MIN(source_rows.first_at), MIN(source_rows.first_at)
FROM (
    SELECT qa.user_id, l.course_id, MIN(qa.created_at) AS first_at
    FROM el_quiz_attempts qa
    JOIN el_quizzes q ON q.id=qa.quiz_id
    JOIN el_lessons l ON l.id=q.lesson_id
    GROUP BY qa.user_id, l.course_id
    UNION ALL
    SELECT r.account_id, cc.course_id, CONCAT(y.starts_on, ' 00:00:00') AS first_at
    FROM el_class_roster r
    JOIN el_class_years cy ON cy.id=r.class_year_id
    JOIN el_academic_years y ON y.id=cy.academic_year_id
    JOIN el_class_year_courses cc ON cc.class_year_id=r.class_year_id
    WHERE r.account_id IS NOT NULL
) source_rows
JOIN BasicInfo b ON b.UserID=source_rows.user_id
JOIN el_courses c ON c.id=source_rows.course_id
WHERE source_rows.first_at IS NOT NULL
GROUP BY source_rows.user_id, source_rows.course_id;
SHOW WARNINGS;

SELECT COUNT(*) AS memberships_after FROM el_course_enrollments;
SELECT COUNT(*) AS admission_overrides_after FROM el_class_admission_state;
-- Expect zero admission overrides on a first installation. Absent override rows
-- preserve existing roster admission. New removal/reactivation is audited by PHP.
