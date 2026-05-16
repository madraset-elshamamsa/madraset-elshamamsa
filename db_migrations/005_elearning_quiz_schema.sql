-- =============================================================
-- Migration 005: E-Learning Quiz V1
-- Adds MCQ quizzes tied to lessons.
-- Review before running.
-- =============================================================

CREATE TABLE IF NOT EXISTS el_quizzes (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    lesson_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    pass_percentage INT NOT NULL DEFAULT 70,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_quiz_lesson FOREIGN KEY (lesson_id) REFERENCES el_lessons(id) ON DELETE CASCADE,
    INDEX idx_quiz_lesson (lesson_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS el_quiz_questions (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    quiz_id INT NOT NULL,
    prompt TEXT NOT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    CONSTRAINT fk_quiz_question_quiz FOREIGN KEY (quiz_id) REFERENCES el_quizzes(id) ON DELETE CASCADE,
    INDEX idx_quiz_question_quiz (quiz_id, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS el_quiz_answers (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    question_id INT NOT NULL,
    answer_text TEXT NOT NULL,
    is_correct TINYINT(1) NOT NULL DEFAULT 0,
    sort_order INT NOT NULL DEFAULT 0,
    CONSTRAINT fk_quiz_answer_question FOREIGN KEY (question_id) REFERENCES el_quiz_questions(id) ON DELETE CASCADE,
    INDEX idx_quiz_answer_question (question_id, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS el_quiz_attempts (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    quiz_id INT NOT NULL,
    score_percentage INT NOT NULL,
    passed TINYINT(1) NOT NULL DEFAULT 0,
    answers_json JSON NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_quiz_attempt_quiz FOREIGN KEY (quiz_id) REFERENCES el_quizzes(id) ON DELETE CASCADE,
    INDEX idx_quiz_attempt_user (user_id, quiz_id, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
