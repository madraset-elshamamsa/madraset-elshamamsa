-- Add email verification and OAuth columns to BasicInfo
ALTER TABLE BasicInfo
    ADD COLUMN IF NOT EXISTS email_verified TINYINT(1) DEFAULT 0,
    ADD COLUMN IF NOT EXISTS email_verification_token VARCHAR(128) NULL,
    ADD COLUMN IF NOT EXISTS email_verification_expires DATETIME NULL,
    ADD COLUMN IF NOT EXISTS oauth_provider VARCHAR(50) NULL,
    ADD COLUMN IF NOT EXISTS oauth_provider_id VARCHAR(255) NULL;
