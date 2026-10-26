-- Migration 019: Hybrid badge families and subject achievements
-- Date: 2026-10-25
-- REVIEW ONLY: no SQL is executed automatically.
-- Requires manually verified migration 009 tables and their canonical schema.
-- One medium-risk INSERT IGNORE; expected impact: 0..12 new definition rows.
-- Existing seven definitions and all earned records remain unchanged.
-- No schema changes, learner writes, or award backfill are part of this proposal.
-- Before manual application: confirm target environment, restorable backup,
-- utf8mb4 connection, code uniqueness and existing rows for these twelve codes.
-- Inspect warnings: INSERT IGNORE may suppress errors beyond duplicate keys.
-- Rollback: revert application support and retain definitions/earned history.
-- Removal or deactivation requires a separate human-reviewed SQL proposal.

INSERT IGNORE INTO el_badge_definitions
    (code, name_ar, description_ar, icon_class, sort_order)
VALUES
    ('fifteen_lessons', 'تعلّم متقدّم', 'كمّلت خمسة عشر درسًا.', 'fas fa-book-open', 21),
    ('thirty_lessons', 'رحلة معرفة', 'كمّلت ثلاثين درسًا.', 'fas fa-book-open', 22),
    ('eight_week_streak', 'استمرار مميّز', 'حققت هدفك الأسبوعي ثمانية أسابيع متتالية.', 'fas fa-fire', 41),
    ('twelve_week_streak', 'استمرار راسخ', 'حققت هدفك الأسبوعي اثني عشر أسبوعًا متتاليًا.', 'fas fa-fire', 42),
    ('three_quiz_passes', 'معرفة متقدّمة', 'نجحت في ثلاثة اختبارات مختلفة.', 'fas fa-compass', 51),
    ('five_quiz_passes', 'معرفة راسخة', 'نجحت في خمسة اختبارات مختلفة.', 'fas fa-compass', 52),
    ('three_perfect_quizzes', 'إتقان متقدّم', 'حصلت على الدرجة النهائية في ثلاثة اختبارات مختلفة.', 'fas fa-star', 61),
    ('five_perfect_quizzes', 'إتقان راسخ', 'حصلت على الدرجة النهائية في خمسة اختبارات مختلفة.', 'fas fa-star', 62),
    ('first_taqs_course', 'رحلة في الطقس', 'كمّلت أول منهج طقس.', 'fas fa-church', 80),
    ('first_al7an_course', 'رحلة في الألحان', 'كمّلت أول منهج ألحان.', 'fas fa-music', 81),
    ('first_coptic_course', 'رحلة في القبطي', 'كمّلت أول منهج قبطي.', 'fas fa-language', 82),
    ('three_subject_explorer', 'مستكشف المواد', 'كمّلت درسًا في كل مادة: طقس وألحان وقبطي.', 'fas fa-map', 90);
