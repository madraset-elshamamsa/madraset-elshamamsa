-- Decimal score storage proposal, reviewed 2026-11-03. NEVER AUTO-EXECUTE.
-- Conditional human decision, NOT self-guarding SQL; do not batch with other proposals.
-- HIGH RISK: implicit commit and possible table rebuild/lock. This is not transactional.
-- Run manually only after the preflight confirms the exact target and existing column:
-- INT NOT NULL, no default, scores 0..100, all expected keys/constraints, verified backup.
-- If already DECIMAL with scale >=1 and sufficient precision, skip this statement.
-- Do not run against an unexpected column definition; preserve its attributes by separate review.
ALTER TABLE el_quiz_attempts
    MODIFY COLUMN score_percentage DECIMAL(4,1) NOT NULL;
-- Postflight (read only): verify keys/constraints/engine remain unchanged and row count preserved.
SHOW CREATE TABLE el_quiz_attempts;
SELECT COUNT(*) AS attempt_rows, MIN(score_percentage) AS minimum_score,
       MAX(score_percentage) AS maximum_score
FROM el_quiz_attempts;
-- Rollback: disable new quiz activation and retain DECIMAL plus every saved attempt.
-- Do not convert back to INT: that would lose already recorded fractional scores.
-- Target environment, current row count, backup and maintenance window remain unconfirmed.
