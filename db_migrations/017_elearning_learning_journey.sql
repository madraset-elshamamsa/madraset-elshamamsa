-- REVIEW-ONLY PROPOSAL. Never execute automatically.
-- Date: 2026-10-23. Requires existing canonical eLearning schema (003).
-- Target database/environment and backup must be confirmed by a human first.
-- Impact: two additive tables, no changes to existing rows or progress.
-- User IDs intentionally follow existing eLearning INT user_id conventions.
-- earned_at is written explicitly in Africa/Cairo time by the application.
-- Rollback: revert application changes first; retain these tables and earned
-- records. Any later removal requires a separate reviewed backup/removal plan.

CREATE TABLE IF NOT EXISTS el_journey_preferences (
    user_id INT NOT NULL PRIMARY KEY,
    stage_key VARCHAR(32) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT chk_journey_stage CHECK (stage_key IN
        ('nursery','primary-1-2','primary-3-4','primary-5-6','preparatory-secondary'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS el_stage_achievements (
    user_id INT NOT NULL,
    stage_key VARCHAR(32) NOT NULL,
    lesson_count INT UNSIGNED NOT NULL,
    earned_at DATETIME NOT NULL,
    PRIMARY KEY (user_id,stage_key),
    CONSTRAINT chk_achievement_stage CHECK (stage_key IN
        ('nursery','primary-1-2','primary-3-4','primary-5-6','preparatory-secondary')),
    CONSTRAINT chk_achievement_lessons CHECK (lesson_count > 0),
    INDEX idx_stage_achievements_earned (user_id,earned_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
