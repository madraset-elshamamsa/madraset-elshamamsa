# Course-wide quiz reports implementation plan

> Last updated: 2026-10-25 | Learner and Staff revisions verified locally; release pending

## Approved Staff experience revision — 2026-10-25

The teacher design was approved for production implementation. The existing Staff
shell now presents `فصلي` and `متعلمو المنهج`, MDB tables on larger screens and
cards on phones. Name filters explicitly search loaded results; paging remains
available and the UI says when the complete selected report has loaded. Existing
coordinator setup and roster correction tools remain available in disclosures.

Course submitters can be added to a permitted class through an explicit academic
year and class confirmation. `class_roster` POST action `admit` accepts
`class_year_id`, `course_id`, and `account_id`. The transaction locks and rechecks
the actor's current class and course permissions, checks that the class contains
the course and the account has a saved course quiz attempt, derives the name from
the server account, rejects an existing class link, and inserts the linked roster
entry together with `roster.admit` audit evidence. Existing roster tables and
unique links are reused; no migration is required for this action. Online learning
and quiz access remain independent of teacher admission; no public admission badge
or learner rejection state is introduced.

The client guards double submission, stale scopes, expired authorization, and
uncertain network outcomes. An uncertain admission requires reviewing the roster
after refreshing rather than retrying blindly. Scope and privacy tests use
ignored fictional fixtures. Browser checks cover 320px, 390px, 768px and desktop,
including search, confirmation and saved-attempt detail. Service and client tests
pass; PDO concurrency has been reviewed structurally, without a live DB test.
The final connected UI has been shown for publishing approval. Deployment status
must be established by the release workflow, not this implementation record.

Migration 015 was verified in production on the earlier rollout; the record below
describes the original reporting implementation.

Goal: authorized course teachers see every account submitting a course quiz,
without roster linking. Coordinators keep all-course access and may use a teacher
presentation without impersonation. Existing annual class reports remain intact.

## Contract and tasks

- [x] Add course staff context and explicit course grants. Missing course storage
  yields `course_reporting.available=false` in staff context; old class routes keep
  working. No inferred grants from class assignment. Coordinator retains authority.
- [x] Add read-only course report/list/student/questions routes. Require active
  staff and a current course grant (or coordinator role) on every request. Validate
  course/quiz/account/attempt/year together. Default scope is all time; optional
  existing academic-year IDs use Cairo inclusive/exclusive boundaries. Page 50.
- [x] Query canonical attempts, grouping by account; no account with zero scoped
  submissions appears. First/latest order uses attempt IDs. Preserve lifetime cap,
  evidence projection, retraction and first-attempt definition groups. Bound legacy
  detail and summaries; no silent truncation.
- [x] Add audited coordinator course grant/revoke through existing staff mutation
  protection; lock actor, target staff and grant rows. Do not change actor identity.
- [x] Add course → quiz report UI with optional year filter, mobile cards, saved
  evidence and course permissions. Keep roster UI under a separate class mode.
  Teacher preview changes presentation only; all API checks use real session role.
- [x] Add meaningful ignored PHP service/authorization cases before implementation,
  then UI/endpoint checks. Run PHP lint, existing gamification tests, asset build,
  and browser RTL/mobile/light/dark checks. Keep all new verification cases ignored.
- [x] Update platform/pilot docs with implementation and precise pending rollout
  boundaries. SQL preparation was initially withheld, then separately approved.
  No database execution, production grant, upload, merge or deployment is included.

## Files

Website PHP: create CourseReportService.php, PdoCourseReportRepository.php and
CourseStaffService.php under php/elearning; modify StaffAuthorization.php,
PdoClassRepository.php and ClassRosterService.php. API: create course_reports.php;
modify router.php, staff_common.php and manage_staff.php. UI: modify
elearning/Staff/index.php and elearning/js/elearning-staff.js. Documentation:
this plan, existing Phase 3/product/pilot records and acceptance checklist.
The subsequent SQL_APPROVED scope adds `db_migrations/015_elearning_course_access.sql`
and its registry entry, for review only.

Course context payload: `course_reporting` contains `available`, `courses`
(`id`,`name`), `years` (`id`,`label`,`starts_on`,`ends_before`) and coordinator-only
`assignments` (`user_id`,`course_id`,`active`). Existing context fields stay intact.
Routes `course_report`, `course_student`, `course_questions` use `course_id`,
`quiz_id`, optional `academic_year_id`, and `offset`. Without quiz, course_report
lists `items` with `quiz_id`,`lesson_id`,`name`,`title`,`available`. Student route
uses `account_id`, optional `attempt_id`. Report scope contains course/lesson/quiz
labels, `year_label` (كل الوقت by default), bounds/timezone. Rows contain
`account_id`,`name`,`first_score`,`best_score`,`scope_attempts`,`last_submission`,
`lifetime_attempts_used`,`attempts_remaining`. Totals: `submitted`,`attempts`.
Summary basis: `first_attempt_per_submitting_account`. Mutation:
staff_authorization action `course`, `account_id`, `course_id`, boolean `active`.

Required storage contract for later human SQL review: el_teacher_course_access
with unique (user_id,course_id), active flag and index supporting active grants;
existing audit table records course IDs in before/after JSON with null class ID.
Migration 015 is linked below and was subsequently applied manually by the user;
see the production verification record. All-course coordinator reporting fails
closed when that contract is absent, avoiding partial feature rollout.

## SQL review: migration 015 — 2026-10-21

The user subsequently supplied `SQL_APPROVED MIGRATION_APPROVED` for the proposed
next step. [Migration 015](../../db_migrations/015_elearning_course_access.sql) and
its [registry entry](../../db_migrations/README.md) are prepared for review only.
No exact upload inventory, production SQL execution or live permission grant is
authorized by these artifacts. MIGRATION_APPROVED is recorded; it is not an SQL
execution instruction or approval of an unspecified release inventory.

The complete file contains thirteen statements, classified individually below.
The multi-statement migration is high risk overall because CREATE TABLE is DDL.

| # | Statement | Risk and effect |
| --- | --- | --- |
| 1 | SELECT DATABASE(), VERSION() | Low; identify actual selected target/version |
| 2 | SHOW CREATE TABLE el_staff_accounts | Low; inspect staff key/type/engine |
| 3 | SHOW CREATE TABLE el_courses | Low; inspect course key/type/engine |
| 4 | SHOW CREATE TABLE el_staff_audit | Low; inspect existing audit compatibility |
| 5 | SHOW CREATE TABLE el_staff_schema | Low; inspect readiness marker schema |
| 6 | SELECT id,version WHERE id=1 | Low; expect existing staff marker 1/1 |
| 7 | SHOW TABLE STATUS WHERE Name='el_teacher_course_access' | Low; exact-name check within the selected application database, without navigating information_schema |
| 8 | SELECT COUNT(*) FROM el_quiz_attempts | Low; preflight observation, may scan historical attempts |
| 9 | CREATE TABLE el_teacher_course_access | High; one new InnoDB table, composite primary key, inactive default, course/active/user index, two restrictive FKs, active-value CHECK; metadata-lock/implicit-commit risk |
| 10 | SHOW CREATE TABLE el_teacher_course_access | Low; inspect actual created schema, constraints, engine and collation |
| 11 | SHOW INDEX FROM el_teacher_course_access | Low; inspect actual primary/access indexes |
| 12 | SELECT COUNT(*) FROM el_teacher_course_access | Low; expect zero initial grants |
| 13 | SELECT COUNT(*) FROM el_quiz_attempts | Low; postflight observation, not proof of unchanged individual evidence |

Expected impact: **one new empty table; zero grant, staff-role, attempt, completion,
badge or existing-table writes**. Existing class grants are not copied. PHP still
requires an active teacher and explicit course grant on reads; coordinators retain
their role without a seed row. Default inactive makes omitted active values deny
access; the audited application sets them explicitly. Grant revocation does not
require teacher reactivation.

At proposal review, the following assumptions were unconfirmed. The production
record below supersedes only the items explicitly observed or human-confirmed:

- [ ] Operator confirms target environment and exact selected database. Production
  was selected for the pilot; the observed production database name is
  `2169291_shamamsa`. Use the intended staging database for rehearsal, never guess.
- [ ] A restorable backup and restore procedure exist; maintenance timing is agreed.
- [ ] Actual staff marker is 1/1; 014 and 003/005/013 prerequisite contracts are
  compatible. Verify 009 independently for gamification, not as a new FK dependency.
- [ ] Both referenced keys are compatible signed INT primary/indexed keys, both
  parent tables are InnoDB, and engine/FK/CHECK support and names match the target.
- [ ] Course-access table is absent. If present or partially installed, stop and
  inspect it; do not DROP, replace, or use IF NOT EXISTS to hide schema drift.
- [ ] Operator uses a fresh connection without unrelated uncommitted work, runs
  preflight alone, reviews it, selects CREATE manually, then inspects postflight.
  Do not import the complete file unattended or continue past warnings/errors.

CREATE TABLE may implicitly commit; wrapping it in BEGIN does not provide a rollback
plan. Normal live submissions can increase before/after attempt counts, so equality
is meaningful only in a quiesced test. Roll application files back while retaining
the additive permission table and subsequent grant/audit history. No destructive
rollback or automatic revocation is proposed. Existing rows are never rewritten.
The two FKs have no cascading clauses; default restrictive behavior prevents parent
deletion through this schema. See MySQL's [implicit-commit rules](https://dev.mysql.com/doc/refman/8.0/en/implicit-commit.html)
and [foreign-key rules](https://dev.mysql.com/doc/refman/8.0/en/create-table-foreign-keys.html).

Static scope checks passed for all thirteen statements, exact primary/access keys,
two FKs, inactive default and no DML, destructive or ALTER commands. The
proposal had not yet been parsed or executed by MySQL at static review. Independent review and the
human prerequisites above are required; a checksum or static pass proves neither
actual compatibility nor execution. Recommendation: review-only proposal, conditional
on verified prerequisites before any human application.

Independent full-file SQL review of the original proposal completed: no correctness blocker found, and the
table matches the current PHP contract. The reviewer classified all thirteen
statements and rechecked the corrected approval/status documentation. Approval is
conditional on the human prerequisites above, not permission for agent execution.
Original reviewed file SHA-256 (superseded by the phpMyAdmin preflight revision below):
`0cfde13b5c0e2f521dfdc01ee01922c69ad70b010de5994bd8d166c6f1a721cd`.

### phpMyAdmin database-context correction — 2026-10-21

The user reported error 1109 for an unqualified el_quiz_attempts count in
information_schema. This establishes the wrong database context at that query,
not that the application table is absent. How the UI context changed was not
observed; do not infer that SELECT itself changed MySQL's default database.

The metadata preflight now uses `SHOW TABLE STATUS WHERE Name='el_teacher_course_access'`
in the selected application database. This avoids a cross-schema metadata result
and retains exact-name matching. The CREATE statement and all data/permission
behavior are unchanged. Current count: **five SELECT, seven SHOW, one CREATE**;
all twelve read statements remain low risk, CREATE/migration remains high risk.

Before retrying in production, manually select `2169291_shamamsa` in phpMyAdmin
and verify `SELECT DATABASE()` there. A schema-qualified read-only attempts count
can diagnose the table independently of the selected database. No query or DDL
has been executed by the agent. Complete preflight review before any CREATE.
The alternative is supported by MySQL's [SHOW TABLE STATUS syntax](https://dev.mysql.com/doc/refman/8.0/en/show-table-status.html).
Revised artifact SHA-256:
`c77619d7a6d30d599720349cb72474f6cf87cefd8496d3f69faab973cd4eb1f0`.
Independent full-file re-review confirmed this revision has no blocker and its
CREATE payload/scope is unchanged; human preflight conditions were pending at that review.

### Production application and postflight — 2026-10-21

The user confirmed a restorable backup, manually applied CREATE, and reported
"migration done". The agent inspected the user's phpMyAdmin results for
`2169291_shamamsa`; no migration statement was executed by the agent.

Preflight visibly confirmed staff marker id/version 1/1, absent course-access
table, and compatible signed INT primary keys on InnoDB staff/course parents.
Full definitions of staff accounts, courses, audit and schema marker were read.
This does not independently establish every 003/005/009/013 production contract,
backup restorability, maintenance timing or connection transaction state.

Postflight full SHOW CREATE matches the reviewed contract: signed INT keys,
inactive default, composite primary key, `(course_id,active,user_id)` index, both
restrictive foreign keys, active-value CHECK, InnoDB and utf8mb4_unicode_ci.
SHOW INDEX confirms the two indexes and their column order. Initial course grants
are **0**; observed attempts are **2 before and 2 after**. Equal counts alone do
not prove individual saved evidence integrity. No course grant, role change,
application upload, merge, deployment or quiz activation was performed here.

## Verification and review — 2026-10-21

PHP 8.3.30 lint passed all eleven changed/new PHP files; JavaScript syntax passed.
Ignored service checks cover course scope, all-time/year filtering, nested account
and attempt denial, coordinator authority, role/grant revocation, missing storage,
saved/legacy evidence and audited grant policy. A coordinator can revoke a dormant
grant without reactivating its teacher; inactive teachers cannot receive new grants.

All 46 fixture-backed localhost endpoint cases passed, including real staff CSRF,
private caching, malformed IDs/JSON/body limits and old class endpoints remaining
usable without course storage. Current-source roster, report and history regressions
passed. No database connection or query execution was used by these fixtures.

Browser checks passed course/year selection, paging, saved feedback, first-attempt
summary, stale responses, revocation, missing-storage fallback, class mode, coordinator
preview and course-grant payload/CSRF. Captures use real UTF-8 shell markup and the
locked build's CSS at 1280px and 360px in light/dark themes, waiting for theme
transitions to finish. They use synthetic accounts, not live classroom data.
The year-change-during-quiz-loading regression failed before its fix and passes now.
Withdrawn quiz score metadata remains selectable; retracted evidence stays hidden.

Existing gamification policy/service checks and four contract tests passed. Clean
locked dependency installation and Vite 8.2.1 build passed, with the existing plugin
timing advisory. No dependency manifests changed. Temporary checks/captures remain
ignored in `.worktrees/course-report-verification/` outside release inputs.
Independent read-only review identified the dormant-grant and loading-race issues;
both were fixed and rechecked, with no remaining blocker found in reviewed source.

### PR integration checks — 2026-10-21

The feature branch was rebased onto current main, preserving its newer quiz-tab,
reader and lesson-activity releases. PHP lint (11 files), JavaScript syntax,
course service/domain/history/report/roster fixtures, both existing gamification
PHP checks, 46 endpoint cases, mobile/light/dark UI checks, Vite production build
and seven manifest references passed again. New verification cases remain ignored.
The existing gamification JavaScript contract suite now passes 3 of 4 cases: its
reader assertion expects cache version `v=9`, while current main ships `v=10`.
Neither the reader nor that existing test is changed by this feature. The same
failure was reproduced from origin/main-only files in an ignored baseline copy;
it is recorded as a pre-existing integration limitation, not a passing check.

## Human rollout gates

Application releases use a pull request to `main`, followed by the existing
production CD workflow. The maintainer confirmed this route on 2026-10-21;
manual PHP uploads are not the release path. The locally prepared ZIP is unused
and ignored. This feature changes no deployment workflows. The PR must preserve
newer main-branch reader/content releases, include the reviewed migration as a
historical artifact (already applied manually), and exclude local verification
cases. Do not rerun migration 015 as part of CD. Live grants and quiz activation
remain separate reviewed actions.

- [x] Separately scoped SQL preparation approved; migration 015 and registry entry
  prepared and statically checked; agent did not execute migration SQL.
- [x] User manually applied migration 015 in production after confirming backup;
  actual created schema/indexes, zero grants and two attempts inspected above.
- [ ] Verify remaining prerequisite contracts and backup restore procedure;
  do not infer these from successful additive DDL or the staff marker alone.
- [ ] Verify actual MySQL parameterized queries, pagination/performance, year
  boundaries, concurrent grant changes and audit rollback on representative staging.
- [ ] Review exact release and grant scopes, deploy only with explicit authorization,
  then confirm cache version 3 and actual coordinator/teacher/ordinary-user behavior.
- [ ] Grant only reviewed teacher/course access; role preview is presentation only
  and cannot validate another teacher's privileges. No live grant occurred here.

The main checkout's reader changes and earlier pilot documents remain preserved.
Gamification trophy additions and educator/publication approval for additional
quizzes are separate work; this feature changes neither grading nor badge rules.
