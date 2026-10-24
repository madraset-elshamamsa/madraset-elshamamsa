-- REVIEW-ONLY PROPOSAL: never execute automatically.
-- Human must confirm target, backup, existing schema and CHECK support first.
-- Requires 017 and InnoDB BasicInfo for transactional account-owner locking.
-- Impact: one initially empty table; existing account images are untouched.
-- Rollback: revert application support first; retain this table and choices.
CREATE TABLE IF NOT EXISTS el_learner_profiles (
    user_id INT NOT NULL PRIMARY KEY,
    avatar_key VARCHAR(24) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT chk_learner_avatar CHECK (avatar_key IS NULL OR avatar_key IN
        ('calm','curious','music','reader','creative','kind'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
