-- Migration 016: independent reader-lesson likes and share counters | 2026-10-22
-- REVIEW ONLY. Never auto-execute. Apply before merging the lesson-social site PR.
-- Prerequisite: verify migration 003, SHOW CREATE TABLE el_lessons, and the
-- account identity contract (BasicInfo.UserID is INT). el_lessons must be
-- InnoDB with id INT PRIMARY KEY. The legacy account table may be MyISAM, so
-- user_id intentionally has no foreign key; PHP derives it from the session.
-- Confirm the target database/environment, backup, and restore procedure.
-- Both tables are new and expected to start with zero rows. CREATE TABLE is
-- structural/high risk; a partial application must be inspected before retry.
-- Rollback: revert the website feature first. Retain these additive tables and
-- their data; any later removal needs a separate reviewed migration and backup.

CREATE TABLE el_lesson_likes (
    user_id INT NOT NULL,
    lesson_id INT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, lesson_id),
    INDEX idx_lesson_likes_saved (user_id, created_at, lesson_id),
    INDEX idx_lesson_likes_lesson (lesson_id, user_id),
    CONSTRAINT fk_lesson_likes_lesson
        FOREIGN KEY (lesson_id) REFERENCES el_lessons(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE el_lesson_shares (
    lesson_id INT NOT NULL,
    channel ENUM('fb', 'twitter', 'whatsapp') NOT NULL,
    share_count BIGINT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (lesson_id, channel),
    CONSTRAINT fk_lesson_shares_lesson
        FOREIGN KEY (lesson_id) REFERENCES el_lessons(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
