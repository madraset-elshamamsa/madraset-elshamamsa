-- =============================================================
-- Migration 004: E-Learning MVP Seed Content
-- Adds a minimal published course and lesson set for testable MVP flow.
--
-- Safe to re-run: all statements use INSERT IGNORE with stable IDs.
-- No DROP, TRUNCATE, DELETE, or destructive UPDATE statements.
--
-- Run manually after reviewing this file:
--   SOURCE db_migrations/004_elearning_seed_content.sql;
-- =============================================================

-- Add Coptic school (id=3) — needed because elearning/coptic/index.php exists
INSERT IGNORE INTO el_schools (id, name, description, url, sort_order) VALUES
    (3, 'Coptic', 'Learn Coptic language foundations through structured lessons.', 'coptic', 3);

-- Add a starter Taqs course (id=101) attached to the existing Taqs school (id=1)
INSERT IGNORE INTO el_courses (
    id, school_id, instructor_id, name, description, url, image_url, level, sections, sort_order
) VALUES
    (
        101,
        1,
        NULL,
        'Taqs Foundations',
        'A starter course used to validate the e-learning platform flow.',
        'taqs-foundations',
        NULL,
        1,
        JSON_ARRAY('Foundation'),
        1
    );

-- Add a single published lesson (id=1001) in the starter course
INSERT IGNORE INTO el_lessons (
    id, course_id, section_id, name, url, image_url, summary, content_path,
    media_url, pdf_path, outline, `references`, tags, to_publish, publish_date,
    sort_order, estimated_minutes
) VALUES
    (
        1001,
        101,
        'Foundation',
        'Introduction to Taqs',
        'introduction-to-taqs',
        NULL,
        'A stable first lesson for validating the e-learning MVP.',
        'elearning/taqs/introduction-to-taqs.html',
        NULL,
        NULL,
        JSON_ARRAY(JSON_OBJECT('title', 'Introduction'), JSON_OBJECT('title', 'Learning Goals')),
        JSON_ARRAY(),
        'taqs,foundation,mvp',
        1,
        NOW(),
        1,
        5
    );
