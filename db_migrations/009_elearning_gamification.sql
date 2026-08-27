-- =============================================================
-- Migration 009: E-Learning Progress and Gamification V1
-- Date: 2026-08-24
-- Purpose: Add private weekly goals, learning-day snapshots, and badges.
-- Review-only artifact. Do not execute automatically.
-- Rollback: prepare a separately reviewed migration if reversal is required.
-- Expected impact before launch: five new tables and seven badge rows.
-- =============================================================

CREATE TABLE IF NOT EXISTS el_gamification_preferences (
    user_id                    INT        NOT NULL PRIMARY KEY,
    current_target_days        TINYINT UNSIGNED NOT NULL DEFAULT 3,
    pending_target_days        TINYINT UNSIGNED NULL,
    pending_effective_on       DATE       NULL,
    created_at                 DATETIME   NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at                 DATETIME   NOT NULL DEFAULT CURRENT_TIMESTAMP
                                          ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_gamification_pending (pending_effective_on),
    CONSTRAINT chk_gamification_current_target CHECK (current_target_days BETWEEN 1 AND 7),
    CONSTRAINT chk_gamification_pending_target CHECK (
        pending_target_days IS NULL OR pending_target_days BETWEEN 1 AND 7
    )
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS el_learning_days (
    user_id          INT       NOT NULL,
    activity_date    DATE      NOT NULL,
    first_lesson_id  INT       NULL,
    created_at       DATETIME  NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (user_id, activity_date),
    CONSTRAINT fk_learning_day_lesson
        FOREIGN KEY (first_lesson_id) REFERENCES el_lessons(id) ON DELETE SET NULL,
    INDEX idx_learning_days_date (activity_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS el_weekly_progress (
    user_id       INT       NOT NULL,
    week_start    DATE      NOT NULL,
    target_days   TINYINT UNSIGNED NOT NULL,
    active_days   TINYINT UNSIGNED NOT NULL DEFAULT 0,
    achieved_at   DATETIME  NULL,
    updated_at    DATETIME  NOT NULL DEFAULT CURRENT_TIMESTAMP
                              ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (user_id, week_start),
    INDEX idx_weekly_progress_achieved (user_id, achieved_at),
    CONSTRAINT chk_weekly_target CHECK (target_days BETWEEN 1 AND 7),
    CONSTRAINT chk_weekly_active_days CHECK (active_days BETWEEN 0 AND 7)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS el_badge_definitions (
    code            VARCHAR(64)   NOT NULL PRIMARY KEY,
    name_ar         VARCHAR(100)  NOT NULL,
    description_ar  VARCHAR(255)  NOT NULL,
    icon_class      VARCHAR(100)  NOT NULL,
    sort_order      INT           NOT NULL DEFAULT 0,
    is_active       TINYINT(1)    NOT NULL DEFAULT 1,
    created_at      DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_badge_display (is_active, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS el_user_badges (
    user_id      INT          NOT NULL,
    badge_code   VARCHAR(64)  NOT NULL,
    earned_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    source_type  VARCHAR(32)  NULL,
    source_id    INT          NULL,

    PRIMARY KEY (user_id, badge_code),
    CONSTRAINT fk_user_badge_definition
        FOREIGN KEY (badge_code) REFERENCES el_badge_definitions(code),
    INDEX idx_user_badges_earned (user_id, earned_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO el_badge_definitions
    (code, name_ar, description_ar, icon_class, sort_order)
VALUES
    ('first_lesson', 'أول خطوة', 'كمّلت أول درس في رحلتك.', 'fas fa-shoe-prints', 10),
    ('five_lessons', 'بداية قوية', 'كمّلت خمسة دروس.', 'fas fa-book-open', 20),
    ('weekly_goal', 'أسبوع ناجح', 'حققت هدفك الأسبوعي لأول مرة.', 'fas fa-calendar-check', 30),
    ('four_week_streak', 'ثابت في التعلّم', 'حققت هدفك أربعة أسابيع متتالية.', 'fas fa-fire', 40),
    ('first_quiz_pass', 'مستكشف المعرفة', 'نجحت في أول اختبار.', 'fas fa-compass', 50),
    ('perfect_quiz', 'إجابة كاملة', 'حصلت على الدرجة النهائية في اختبار.', 'fas fa-star', 60),
    ('first_course', 'أكملت الكورس', 'كمّلت كل الدروس المنشورة في كورس.', 'fas fa-award', 70);
