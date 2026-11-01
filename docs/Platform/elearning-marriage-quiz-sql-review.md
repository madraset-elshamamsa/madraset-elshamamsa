# Lesson 1093 quiz and cover SQL review

Last updated: 2026-11-01. Status: review-only; SQL_APPROVED received; no database execution.

The lesson owner requested moving the earlier eight practice questions into the existing native graded quiz. The newer eight remain ungraded practice. Source content is in the content repository's `migration/elearning/marriage-quiz-draft.json`; educator/media acceptance remains pending. The original cover image request is prepared separately as migration 022.

## 021 — inactive quiz seed

[Migration 021](../../db_migrations/021_elearning_marriage_quiz.sql) requires manually verified 005/013 and InnoDB. The source payload SHA-256 is `22e77eb20fa3035578390b8960ada68a673cf5d7a738826b9b411478bef2a270` (JSON.stringify of the quiz object).

The independent reviewer read all 55 statements and decoded every hex literal. All eight question keys/prompts/explanations/media/order and 24 answer keys/text/correctness/order match the private source. The migration creates 1 inactive quiz, 8 questions and 24 answers, or zero rows on a content-key/lesson conflict. It never overwrites existing quizzes or attempts.

| Statement group | Count | Risk |
| --- | ---: | --- |
| Session SET | 11 | Low; encoding and generated-ID variables |
| SHOW CREATE TABLE | 4 | Low; prerequisite shape inspection |
| Ordinary SELECT | 5 | Low; identity, engine and count checks |
| SELECT FOR UPDATE | 1 | Locking read; holds the exact lesson row until transaction ends |
| START TRANSACTION | 1 | Transaction control |
| Gated INSERT | 33 | Medium; one quiz, eight questions, 24 answers |

Overall classification: high risk under the SQL-review skill because it is a multi-statement migration. No DDL, UPDATE, DELETE, activation or COMMIT is included. The existing production handoff gate remains unchanged: this explicitly inactive seed can be reviewed while the JSON is still a draft, but educator approval must precede publication. No approval identity or date is invented in the source.

## 022 — requested lesson cover

[Migration 022](../../db_migrations/022_elearning_marriage_cover.sql) contains session SETs, read-only identity/schema/postflight SELECT/SHOW checks, one exact-identity locking SELECT, transaction control, and one medium-risk UPDATE. It targets only lesson ID 1093 with the exact marriage slug and course key. Expected changed rows: one, or zero when already set. The previous value is exposed for the maintainer's rollback record. No COMMIT or automatic rollback/update to any other lesson is included.

## Required before manual application

- Confirm the actual target database/environment, prerequisite table shapes, JSON support and InnoDB engines.
- Confirm a restorable backup and record the cover's existing value.
- For 021, inspect all existing quizzes on this lesson and any matching content key. A conflict needs a separate correction plan; the seed deliberately does nothing.
- Inspect all question/answer rows and the requested media before educator approval/publication.
- Apply in an explicitly controlled session, stop on the first error, inspect counts and warnings, and explicitly choose COMMIT or ROLLBACK. Close the transaction promptly to release locks.

Before commit, ROLLBACK restores the transaction. After a committed inactive quiz insert, retain rows and attempt history; there is no destructive rollback. A later published quiz can be withdrawn only through a separately reviewed operation. Restore a committed cover only using the recorded previous value in a separately reviewed exact-identity update.

## Local verification limits

The actual `elearning-reader.js` quiz UI is exercised with the private source through an ignored localhost-only fixture: original eight prompts, one-at-a-time navigation, answer review, incomplete submission guard, hidden pre-submission answer keys, server-fixture grading and all eight explanations. One intentional wrong answer yields 88%. This verifies presentation and contract shape; it does not execute SQL, verify MySQL behavior, authenticate a real learner, or save a real attempt. The preview explicitly labels this distinction. Native database integration and publication remain manual acceptance checks.


## Corrected rings media, 2026-11-01

The owner corrected the groom’s left arm: it remains under the cope and only the hand emerges through the central open front. Active rings media is v6. The private quiz source and unexecuted migration021 were regenerated for the new image URLs/hash only; independent review again decoded all8 questions/24 answers and confirmed exact source equivalence, unchanged55 statements, guarded inactive inserts, and no activation/update/delete/COMMIT. No SQL executed.
