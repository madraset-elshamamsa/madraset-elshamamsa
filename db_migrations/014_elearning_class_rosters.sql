-- Migration 014: annual class rosters and explicit staff access | 2026-10-12
-- REVIEW ONLY. Never auto-execute. No coordinator is implicitly provisioned.
-- Requires verified 003/005/013 contracts, InnoDB and JSON support.
-- Migration 009 status must be checked separately; staff reports do not use it.
-- Confirm target, backup/restore, engines, actual column types, legacy Cairo
-- timestamp compatibility, and maintenance window BEFORE manual staging review.
-- Eight CREATE TABLE statements are HIGH-risk structural work. Marker INSERT
-- is a bounded medium-risk write. SHOW/SELECT statements are read-only/low risk.
-- Run once. A partial run must be inspected before retry; DDL is not atomic.
SHOW CREATE TABLE BasicInfo;
SHOW CREATE TABLE sessions;
SHOW CREATE TABLE el_courses;
SHOW CREATE TABLE el_lessons;
SHOW CREATE TABLE el_quizzes;
SHOW CREATE TABLE el_quiz_attempts;
SELECT COUNT(*) AS existing_attempts FROM el_quiz_attempts;

CREATE TABLE el_staff_accounts (
    user_id INT NOT NULL PRIMARY KEY,
    role ENUM('coordinator','teacher') NOT NULL,
    active TINYINT(1) NOT NULL DEFAULT 1,
    CHECK (active IN (0,1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE el_academic_years (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    label VARCHAR(200) NOT NULL UNIQUE,
    starts_on DATE NOT NULL,
    ends_before DATE NOT NULL COMMENT 'Exclusive Cairo calendar boundary',
    CHECK (starts_on < ends_before)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE el_class_years (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    academic_year_id INT NOT NULL,
    name VARCHAR(200) NOT NULL,
    revision INT NOT NULL DEFAULT 1,
    UNIQUE KEY uq_class_year_name (academic_year_id,name),
    CONSTRAINT fk_class_year_year FOREIGN KEY (academic_year_id) REFERENCES el_academic_years(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE el_class_year_courses (
    class_year_id INT NOT NULL,
    course_id INT NOT NULL,
    PRIMARY KEY (class_year_id,course_id),
    CONSTRAINT fk_class_course_class FOREIGN KEY (class_year_id) REFERENCES el_class_years(id),
    CONSTRAINT fk_class_course_course FOREIGN KEY (course_id) REFERENCES el_courses(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE el_teacher_class_access (
    user_id INT NOT NULL,
    class_year_id INT NOT NULL,
    active TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (user_id,class_year_id),
    INDEX idx_class_teacher (class_year_id,active,user_id),
    CONSTRAINT fk_access_staff FOREIGN KEY (user_id) REFERENCES el_staff_accounts(user_id),
    CONSTRAINT fk_access_class FOREIGN KEY (class_year_id) REFERENCES el_class_years(id),
    CHECK (active IN (0,1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE el_class_roster (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    class_year_id INT NOT NULL,
    name VARCHAR(200) NOT NULL,
    account_id INT NULL,
    revision INT NOT NULL DEFAULT 1,
    UNIQUE KEY uq_roster_class_account (class_year_id,account_id),
    INDEX idx_roster_class_id (class_year_id,id),
    CONSTRAINT fk_roster_class FOREIGN KEY (class_year_id) REFERENCES el_class_years(id)
    -- No FK to BasicInfo: existing LMS contract validates account IDs in PHP.
    -- Multiple NULL links are intentional. Names are NOT account identifiers.
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE el_staff_audit (
    id BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    actor_id INT NOT NULL,
    action VARCHAR(40) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    class_year_id INT NULL,
    before_json JSON NOT NULL,
    after_json JSON NOT NULL,
    created_at DATETIME NOT NULL,
    INDEX idx_staff_audit_class (class_year_id,id),
    CONSTRAINT fk_audit_class FOREIGN KEY (class_year_id) REFERENCES el_class_years(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE el_staff_schema (
    id TINYINT NOT NULL PRIMARY KEY,
    version INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO el_staff_schema (id,version) VALUES (1,1);

SHOW CREATE TABLE el_staff_accounts;
SHOW CREATE TABLE el_academic_years;
SHOW CREATE TABLE el_class_years;
SHOW CREATE TABLE el_class_year_courses;
SHOW CREATE TABLE el_teacher_class_access;
SHOW CREATE TABLE el_class_roster;
SHOW CREATE TABLE el_staff_audit;
SHOW CREATE TABLE el_staff_schema;
SELECT COUNT(*) AS retained_attempts FROM el_quiz_attempts;
-- Expected impact: eight new tables, one marker row, zero attempt changes.
-- Rollback: revert application files; retain additive tables and audit history.
-- Never DROP, DELETE or rewrite historical attempts as automatic rollback.
-- Target, live counts, timezone, backup and staging execution remain unconfirmed.
