# L5 Numbers 1061: manual crossword quiz handoff

> Last updated: 2026-11-03 | Status: prepared proposals; operator preflight not run; official quiz not deployed or activated.

## Scope and present evidence

This handoff prepares the next graded activity for lesson **1061**, L5 Numbers. `PLAN_APPROVED` and `SQL_APPROVED` cover preparation/review of these proposals, never agent execution. No SQL, including SELECT/SHOW, was executed for this handoff. An operator must run the read-only preflight and return its results before a decision about changes. Do not paste all three files into a database client together.

Practice in lesson 1009 is already deployed; the current audio assets are JS4/CSS5. That release does not establish quiz readiness. The saved export and migration 005 show `score_percentage INT NOT NULL` without a default; this is historical evidence, **not current production schema proof**. The private registry has not been installed. Database identity, live schema, quiz inventory, backups and persistence remain unconfirmed. L3/L4 and lesson publication are outside this handoff.

| Binding | Required value |
| --- | --- |
| School/course | `coptic` / `coptic-e3dady` |
| Lesson | `1061` / `coptic-e3dady-numbers` |
| Content path | `elearning/coptic-e3dady/coptic-e3dady-numbers.html` |
| Content key/version | `coptic-e3dady-numbers-crossword-v1` / integer `1` |
| Title | اختبار كلمات متقاطعة · الأرقام — الصيغ والعدد المركب |
| Pass percentage | integer `60` (does not alter MCQ defaults) |
| Canonical SHA-256 | `99a3a5b622e6fb5d711ea1bc07bbaf7fb7f123c2e57e28d4b468e97185037141` |
| New row state | `is_published=0`; quiz ID assigned by database, never guessed |

## Operator sequence and results to return

1. Confirm the environment and intended database/server privately. Use an existing authorized operator connection; no credentials belong in this document or chat. Run **Phase A only** of [preflight](../../db_migrations/proposals/coptic_crossword_preflight.sql), stopping after the score-column metadata query. Return the database/version result, all seven SHOW CREATE TABLE outputs, engine metadata and the score-column output. Redact infrastructure secrets if necessary without hiding types, defaults, indexes, foreign keys or publication fields. Any missing table/field or query error is a stop condition, not permission to apply migration 013 automatically.
2. Review Phase A against [005](../../db_migrations/005_elearning_quiz_schema.sql) and [013](../../db_migrations/013_elearning_quiz_foundation.sql). Confirm InnoDB, JSON capability/fields, foreign keys, actual defaults and column attributes, unique `content_key`, and unique `(user_id,quiz_id,submission_key)` replay protection. Confirm all fields referenced in Phase B exist. The migration files describe intended structure; their presence does not prove installation. Only then run **Phase B**. Return every result: attempt count/min/max/out-of-range count; quiz/question/answer counts; all matching lesson bindings; and quiz metadata with question/attempt counts. No learner identities, answers, definition JSON or feedback are requested.
3. Stop for review of these outputs. Require exact ID plus school/course/lesson slug and content-path agreement, publication eligibility, and no existing quiz of any status for 1061 or the content key. Examine 1009 rows as a preservation baseline; an existing 1009 MCQ is not permission to replace it or a reason to delete it. Duplicate slug bindings or unexpected lesson rows require investigation. Empty aggregate min/max and out-of-range SUM are NULL when there are no attempts; interpret this alongside count=0, rather than treating NULL as a measured zero.
4. If decimal storage is needed, confirm a current schema/data backup with a tested restore path, actual row counts, dependent code/exports, and an approved maintenance window with quiz writes coordinated. Rehearse on an authorized staging copy. Review [decimal proposal](../../db_migrations/proposals/coptic_crossword_decimal_scores.sql) separately. Its ALTER is conditional on a human decision: it is **not self-guarding SQL**. Run only when the live column is exactly the reviewed `INT NOT NULL`, no default or other attributes requiring preservation, with every score in 0..100. An already compatible DECIMAL with at least one fractional digit and at least three integer digits requires **skipping** ALTER. FLOAT/DOUBLE, nullable, generated, defaulted or otherwise unexpected shapes require a revised proposal. No ALTER is authorized by this document alone.
5. If the operator separately applies the ALTER, immediately capture its SHOW CREATE TABLE and score aggregate outputs and repeat the preflight baseline. Compare keys, foreign keys, engine, counts and existing values against backup/staging evidence. Keep writes quiescent for an exact comparison; otherwise explain concurrent deltas. Return the operator's timing, backup/restore evidence, schema comparison and persistence results. Never cast saved fractional scores back to INT.
6. Independently verify the private definition/hash below, then review [inactive insertion](../../db_migrations/proposals/coptic_crossword_l5_numbers_inactive.sql) against the now-current preflight. Coordinate **all quiz writers** during this narrow application window. Only after separate operator authorization, apply the INSERT and its immediate `SELECT ROW_COUNT()` in the same connection, without an intervening statement. Expect exactly **one** inserted row on first application. Zero may mean an existing row or a failed guard: stop and diagnose; it is not success. A later deliberate rerun should insert zero; do not retry blindly after an ambiguous result. Return the affected-row result and complete final metadata result, including the actual new quiz ID and `is_published=0`. Preserve all existing quizzes, questions, answers and attempts.
7. Leave the row inactive. Runtime integration, private installation, real persistence/security checks and a separately reviewed publication proposal remain required. No activation SQL is included here.

Read-only preflight can establish the queried metadata and aggregate/binding state at the time of each query. `information_schema.TABLES.TABLE_ROWS` is approximate; the explicit COUNT queries are the baseline. Multiple statements are not a consistent snapshot during concurrent writes. Counts/ranges cannot prove every old value is unchanged, a backup is restorable, PHP preserves decimals, concurrency works, lesson prose is complete, or a private key cannot leak. Validate those separately with an authorized staging copy, backup comparison and application checks. SQL literal hash equality cannot authenticate a file on disk.

## Private definition and fail-closed registry

[Single reviewed definition](https://github.com/madraset-elshamamsa/elearning-private/blob/main/resources/elearning/coptic-crossword-1061-private-definition.json) contains the answer key. [Template collection](https://github.com/madraset-elshamamsa/elearning-private/blob/main/resources/elearning/coptic-crossword-quiz-templates.json) is a private review input indexed by **candidate lesson IDs**, not database quiz IDs; its L3/L4 entries are not approved release bindings. Both live in the private `elearning-private` repository. Neither belongs in this repository, under `madraset-elshamamsa.com/`, a public build directory, CDN/R2, browser bundle, public response or deployment artifact. Limit the next installation to the reviewed 1061 definition and keep file permissions restricted to the runtime/operator.

The authoritative candidate implementation is `CrosswordQuiz::definitionHash` on the earlier local feature branch, not yet integrated into this release. It removes root `id`, recursively sorts object keys using string ordering, preserves list order and encodes compact JSON with literal UTF-8 and unescaped slashes, then computes SHA-256. A raw file checksum is a different value. Recompute this canonical hash offline before insertion/installation. Validate all eight word/cell paths, prefills and the Unicode policy; verify the single definition exactly equals collection entry `1061`. Any definition change requires review, a version change and matching metadata/hash; do not silently retain this hash.

Proposed installation shape (illustrative, deliberately not valid JSON and not an installable registry):

```text
{
  "decimal_storage_ready": false,
  "quizzes": {
    "<ACTUAL_DATABASE_QUIZ_ID_FROM_OPERATOR_OUTPUT>": <FULL_REVIEWED_1061_DEFINITION_OBJECT>
  }
}
```

The definition's `lesson_id`, `version`, `title` and `pass_percentage` must match metadata exactly, and metadata `content_hash` must match the canonical hash. Configure `ELEARNING_CROSSWORD_REGISTRY` only in a separately authorized runtime installation, with an absolute private path outside the document root. Start with readiness **false** and keep the database row unpublished. A matching registration must reject service until readiness is true and every binding/hash check passes. False readiness is not an SQL storage detector; a human must establish decimal persistence first. Absence of configuration leaves the MCQ path in place; it is not a safe substitute for a valid registry once a crossword is published. Unpublish through separate reviewed instructions before removing its registration. Retain evidence readers and private definitions for saved attempts.

## Required runtime work and activation evidence

Read-only inventory of this release finds the existing MCQ path in `php/elearning/PdoQuizRepository.php` and `QuizService.php`; it does not contain the candidate `CrosswordQuiz.php` registry/grader integration. In particular, the current published-quiz query does not supply lesson/hash metadata to that registry. Do not copy the older feature branch wholesale: preserve newer enrollment, locking, dashboard and staff behavior. A future scoped runtime plan must cover the grader/registry, repository metadata, service submission/version policy, API handling, saved attempt evidence/history/staff reports, and official quiz UI/retry behavior. Existing practice code is not that implementation. No runtime files are changed by this handoff.

Before a separate activation decision, require evidence from authorized staging accounts and actual PDO/MySQL storage, not only in-memory grading:

- Submit all-correct, incorrect, pass-boundary and fractional cases, then compare immediate API score, raw persisted decimal value, replay, history, best/latest/first attempt, dashboard and staff projections. An eight-word quiz can produce `12.5` and `87.5`; use a separate authorized six-word fixture or repository check to prove `83.3` where needed, without changing this fixed definition or inserting production test attempts. Confirm existing integer MCQs still behave identically.
- Verify transaction/quiz-row locking, the three-attempt allowance, concurrent submissions, one stored attempt per submission UUID, identical lost-response replay and changed-payload conflict. A retry must retain its original UUID, answers and version; stale new submissions must reject, while saved original attempts replay with their frozen definition/feedback after later version changes. Preserve all attempts and prevent duplicate rewards.
- Exercise actual authenticated GET/POST flows, missing/invalid/expired CSRF, logged-out requests, learner/account switch, inactive enrollment and cross-learner/staff authorization. Confirm failures create no attempt, no score changes and no answer leakage. Exercise read-only history/report authorization and no-store response behavior.
- Inspect learner responses, HTML, browser network, built assets and public paths: before grading expose only coordinates/clues/givens, never private answer keys. Validate Coptic Unicode/marks, mobile entry, incomplete/invalid input handling, server score display and frozen correction practice without score mutation.
- Demonstrate fail-closed handling for readiness=false, mismatched lesson/title/pass/version/hash, missing/private-unreadable registry and malformed definitions. Review rollback with the row inactive, retained decimals/attempts, and no removal of existing MCQs. Complete the owning [eLearning checklist](elearning-test-checklist.md) for the future runtime release.

## SQL review: every statement

All three multi-statement proposals are high-risk as an operational sequence even where individual reads are low-risk. This is a review recommendation with conditions, **not execution approval**. Full source statements were read; none was executed.

| File / statements in order | Classification and conditions |
| --- | --- |
| Preflight Phase A: database/version SELECT; seven SHOW CREATE TABLE statements (attempts, quizzes, questions, answers, lessons, courses, schools); table-engine SELECT; score-column SELECT | All **Low**, read-only metadata. Stop for review before Phase B; errors must not be ignored. |
| Preflight Phase B: attempt aggregate SELECT; quiz/question/answer aggregate SELECT; lesson-binding SELECT; quiz-inventory SELECT with count/subquery reads | All **Low**, read-only; no identities or answer payloads selected. No row IDs are inferred from an export. |
| Decimal proposal: one ALTER TABLE MODIFY COLUMN | **High**: implicit commit, potential table rebuild/lock, affects storage for all existing/future attempts. No transaction can undo this DDL. Requires verified target, exact current attributes, score range, backup/restore and staging/maintenance evidence. Existing integers in 0..100 are exactly representable as DECIMAL(4,1). |
| Decimal proposal: SHOW CREATE TABLE; aggregate SELECT | Both **Low**, postflight metadata/count/range only; not proof of all values or PDO persistence. |
| Inactive proposal: one INSERT…SELECT, including NOT EXISTS and decimal-metadata subqueries | **Medium**: expected 0 or 1 row; success is exactly 1 new inactive quiz. Exact binary durable bindings and content path, lesson publication, no existing lesson quiz/content key and compatible decimal shape guard insertion. Confirm the unique key from Phase A. NOT EXISTS does not serialize a concurrent writer using a different content key; coordinate writers. Hash is a reviewed literal, not a database-side private-file check. |
| Inactive proposal: immediate ROW_COUNT SELECT; final quiz-metadata SELECT | Both **Low**; capture actual assigned ID, exact values and inactive state. A zero-row INSERT requires diagnosis. |

No UPDATE, DELETE, DROP, TRUNCATE, learner-attempt rewrite, question/answer insertion or activation is proposed. No schema changes outside the one score column are proposed. Missing foundation columns/indexes require a fresh review, never automatic application of old migrations.

Before **any write**, the human reviewer must record the exact target/environment, expected impact (all attempt rows for DDL; one inactive quiz for INSERT), backup and restore verification, maintenance/concurrency controls and acceptance of the rollback approach. These items remain pending. Safest current action is read-only preflight. Rollback retains DECIMAL and every attempt plus the inactive row; keep the graded feature unavailable. Deletion, restoring over new learner attempts or narrowing decimals back to integers needs separate review and is not an authorized rollback here.
