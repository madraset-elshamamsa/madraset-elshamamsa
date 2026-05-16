-- =============================================================
-- Migration 003: E-Learning Platform Schema
-- Creates all LMS tables with proper charset, indexes and FKs.
-- Run ONCE on the production database after 002_add_email_verification.sql
-- =============================================================

-- -------------------------------------------------------
-- el_instructors
-- Faculty / Sho5dam who contribute to courses.
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS el_instructors (
    id           INT          NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_id      INT          NULL     COMMENT 'Optional link to BasicInfo.UserID for future account integration',
    name         VARCHAR(255) NOT NULL,
    bio          TEXT         NULL,
    image_url    VARCHAR(500) NULL,
    contact_info JSON         NULL     COMMENT 'Optional: {"email": "...", "phone": "..."}',
    created_at   DATETIME     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------
-- el_schools
-- Top-level learning branches (e.g., Taqs, Al7an, Coptic).
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS el_schools (
    id          INT          NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(255) NOT NULL,
    description TEXT         NULL,
    url         VARCHAR(255) NOT NULL UNIQUE COMMENT 'URL slug, e.g. "taqs"',
    image_url   VARCHAR(500) NULL,
    library_url VARCHAR(500) NULL     COMMENT 'Optional link to this school library section on the main website',
    sort_order  INT          NOT NULL DEFAULT 0,
    created_at  DATETIME     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------
-- el_topics
-- Master topic/tag list shared by courses and lessons.
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS el_topics (
    id    INT          NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name  VARCHAR(255) NOT NULL UNIQUE COMMENT 'e.g. "History", "Rituals"'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------
-- el_courses
-- A specific curricular unit within a school.
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS el_courses (
    id             INT          NOT NULL AUTO_INCREMENT PRIMARY KEY,
    school_id      INT          NULL     COMMENT 'NULL = not assigned to a school yet',
    instructor_id  INT          NULL,
    name           VARCHAR(255) NOT NULL,
    description    TEXT         NULL,
    url            VARCHAR(255) NOT NULL UNIQUE COMMENT 'URL slug, e.g. "taqs-year-1"',
    image_url      VARCHAR(500) NULL,
    level          INT          NULL     COMMENT '1 = Beginner, 2 = Intermediate, 3 = Advanced',
    sections       JSON         NULL     COMMENT 'Ordered list of section names for grouping lessons',
    sort_order     INT          NOT NULL DEFAULT 0,
    created_at     DATETIME     DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_course_school
        FOREIGN KEY (school_id) REFERENCES el_schools(id) ON DELETE SET NULL,
    CONSTRAINT fk_course_instructor
        FOREIGN KEY (instructor_id) REFERENCES el_instructors(id) ON DELETE SET NULL,

    INDEX idx_course_school (school_id),
    INDEX idx_course_sort   (sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------
-- el_course_topics  (N-N pivot)
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS el_course_topics (
    course_id INT NOT NULL,
    topic_id  INT NOT NULL,
    PRIMARY KEY (course_id, topic_id),
    CONSTRAINT fk_ct_course FOREIGN KEY (course_id) REFERENCES el_courses(id) ON DELETE CASCADE,
    CONSTRAINT fk_ct_topic  FOREIGN KEY (topic_id)  REFERENCES el_topics(id)  ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------
-- el_lessons
-- Individual lessons inside a course.
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS el_lessons (
    id                INT          NOT NULL AUTO_INCREMENT PRIMARY KEY,
    course_id         INT          NULL     COMMENT 'NULL = not assigned to a course yet',
    section_id        VARCHAR(100) NULL     COMMENT 'Matches a key from el_courses.sections JSON',
    name              VARCHAR(255) NOT NULL,
    url               VARCHAR(255) NOT NULL UNIQUE COMMENT 'URL slug, e.g. "dawret-el-bokhor"',
    image_url         VARCHAR(500) NULL,
    summary           TEXT         NULL     COMMENT 'Short summary / teaser shown in listings',
    content_path      VARCHAR(500) NULL     COMMENT 'CDN path or existing article ID/URL',
    media_url         VARCHAR(500) NULL     COMMENT 'URL to associated media (audio, video)',
    pdf_path          VARCHAR(500) NULL     COMMENT 'Path to attached PDF if any',
    outline           JSON         NULL     COMMENT 'Structured outline of the lesson e.g. [{"title":"..."}]',
    `references`      JSON         NULL     COMMENT 'List of references/sources e.g. [{"title":"...", "url":"..."}]',
    tags              VARCHAR(500) NULL     COMMENT 'Comma-separated keywords for search',
    social            JSON         NULL     COMMENT '{"nbLikes":0,"nbFb":0,"nbTwitter":0,"nbWhatsapp":0,"nbDownload":0}',
    counters          JSON         NULL     COMMENT '{"nbViews":0,"nbListens":0}',
    to_publish        TINYINT(1)   NOT NULL DEFAULT 0,
    publish_date      DATETIME     NULL,
    sort_order        INT          NOT NULL DEFAULT 0,
    estimated_minutes INT          NULL,
    created_at        DATETIME     DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_lesson_course
        FOREIGN KEY (course_id) REFERENCES el_courses(id) ON DELETE SET NULL,

    INDEX idx_lesson_course (course_id),
    INDEX idx_lesson_sort   (sort_order),
    INDEX idx_lesson_pub    (to_publish, publish_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------
-- el_lesson_topics  (N-N pivot)
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS el_lesson_topics (
    lesson_id INT NOT NULL,
    topic_id  INT NOT NULL,
    PRIMARY KEY (lesson_id, topic_id),
    CONSTRAINT fk_lt_lesson FOREIGN KEY (lesson_id) REFERENCES el_lessons(id) ON DELETE CASCADE,
    CONSTRAINT fk_lt_topic  FOREIGN KEY (topic_id)  REFERENCES el_topics(id)  ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------
-- el_user_progress
-- Tracks per-user lesson state (in_progress / completed).
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS el_user_progress (
    user_id      INT         NOT NULL,
    lesson_id    INT         NOT NULL,
    status       ENUM('in_progress', 'completed') NOT NULL DEFAULT 'in_progress',
    completed_at DATETIME    NULL,
    updated_at   DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP
                             ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (user_id, lesson_id),

    CONSTRAINT fk_progress_lesson
        FOREIGN KEY (lesson_id) REFERENCES el_lessons(id) ON DELETE CASCADE,

    -- Note: FK to BasicInfo(UserID) omitted to avoid cross-charset issues;
    --       user_id is validated at the application layer via SessionManager.
    INDEX idx_progress_user   (user_id),
    INDEX idx_progress_status (status),
    INDEX idx_progress_updated (user_id, updated_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================
-- Seed Data  (safe to re-run – INSERT IGNORE)
-- =============================================================

-- Schools
INSERT IGNORE INTO el_schools (id, name, description, url, sort_order) VALUES
    (1, 'طقس', 'تعلّم الطقس الكنسي القبطي',    'taqs',  1),
    (2, 'ألحان', 'تعلّم الألحان الكنسية القبطية', 'al7an', 2);
