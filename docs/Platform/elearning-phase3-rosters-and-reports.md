# Phase 3: Annual rosters and class reports

> Last updated: 2026-10-21 | Status: Phase 3 merged; course-wide extension verified locally; database/release gates pending

The user approved Phase 3 with `PLAN_APPROVED ARCHITECTURE_APPROVED SQL_APPROVED`.
The base is main commit `8fce3c4`, the verified merge of website PR
[#135](https://github.com/madraset-elshamamsa/madraset-elshamamsa/pull/135).
Original implementation was isolated on `codex/elearning-quiz-phase3`; main and unrelated local work
were preserved. Approval does not authorize SQL execution, publication, merge,
deployment, account provisioning, or production requests.

Update for Phase 4 preparation (2026-10-20): local history confirms PR #137 merged
and later staff changes are present. The user reports completing the Phase 3 SQL
migration and manually testing/uploading staff fixes. This records that report;
it does not independently verify the target schema, prerequisites or production
settings. Do not reapply migration 014 without inspecting actual state. Historical
implementation/test evidence below retains its original scope. Use the
[Phase 4 pilot runbook](elearning-phase4-l2-taqs-pilot.md) for current readiness
gates and the classroom acceptance record.

## Course-wide extension — 2026-10-21

The user selected course-wide visibility for every submitting account and approved
implementation/architecture. [The implementation record](elearning-course-reports-plan.md)
contains the exact scope, checks and pending rollout gates. SQL preparation was
subsequently approved; [migration 015](../../db_migrations/015_elearning_course_access.sql)
and its registry entry are review-only proposals, not executed database changes.

The staff page defaults to **تقارير اختبارات المنهج**: choose course, quiz and
optional academic year; the default period is **كل الوقت**. Active teachers need
explicit course grants; class access never implies course-wide access. Coordinators
can read all courses after course storage is ready and manage teacher/course grants
through audited staff POST actions. Teacher authorization remains coordinator-only.
The existing coordinator account needs no demotion or impersonation: **عرض واجهة
المدرّس بحسابي الحالي** hides management controls and labels the actual role. APIs
always use the real session identity and current database permissions.

Reports start from canonical attempt owners and include submitters only; they make
no claim about absent children. First/best score, attempt count and latest recording
are scoped to all time or the selected Cairo year, while the lifetime allowance is
unchanged. Per-account saved details and first-attempt summaries reuse the existing
evidence/retraction/version contract. Roster corrections have no effect on this view.
Page size is 50; legacy details are bounded to 100 attempts and summaries to 5,000
submitters, returning unavailable rather than silently truncating excess history.

GET routes `course_report`, `course_student`, `course_questions` use `course_id`,
`quiz_id`, optional `academic_year_id`; details add `account_id`/`attempt_id`.
Every route checks role and course authorization, then course/quiz/account/attempt
and date scope together. `staff_authorization` action `course` writes only grants
and audit records, never attempts or roles. Revoking dormant grants is allowed
without reactivating a teacher; granting requires an active teacher.

The required course-grant storage is `el_teacher_course_access`. Missing table or
columns yields `course_reporting.available=false` in staff context and safe 503s
for course routes. Class/roster reports remain available through **الفصل وقائمة
الطلاب** and retain the original contracts below. Staff asset cache version is 3.
All implementation checks are fixture/local only; no database, live grant, SQL
file preparation, upload, merge or deployment was performed.

## Runtime and ownership

Authentication reuses the website's database-backed `SessionManager`. Staff roles
are read from `el_staff_accounts` on every request; legacy cookie IDs and
`Auth::hasRole()` do not authorize this subsystem. The existing UTF-8 database
helper throws connection failures, so staff responses do not print diagnostics.

The coordinator can create academic years and class years, add course scope,
authorize teacher accounts, grant/revoke class access, and manage all rosters.
Teachers need both active authorization and an active class-year assignment.
Public learners retain their own quiz history without needing enrollment.
New public accounts never receive staff access automatically.

```mermaid
flowchart TD
    Session[Validated website session] --> Roles[DB staff authorization]
    Roles --> Coordinator[Coordinator: all classes]
    Roles --> Teacher[Teacher: assigned class years]
    Coordinator --> Manage[Years, classes, course scope and teacher grants]
    Coordinator --> Roster[Annual roster and manual links]
    Teacher --> Roster
    Coordinator --> Reports[Class reports and saved evidence]
    Teacher --> Reports
    Roster --> Reports
    Attempts[(Account-owned immutable attempts)] --> Reports
    Session --> OwnHistory[Existing own-account history]
```

Years store explicit Cairo calendar boundaries: `starts_on` is inclusive and
`ends_before` is exclusive. Boundary values are immutable through the UI/API.
Class-year rows and their rosters are independent between years. A class year
can cover multiple existing courses; course additions are additive and audited.
The pilot does not introduce a course-removal or roster-deletion interface.

```mermaid
erDiagram
    WEBSITE_ACCOUNT ||--o| STAFF_ACCOUNT : provisioned
    ACADEMIC_YEAR ||--o{ CLASS_YEAR : contains
    CLASS_YEAR ||--o{ CLASS_COURSE : covers
    COURSE ||--o{ CLASS_COURSE : included
    STAFF_ACCOUNT ||--o{ TEACHER_CLASS_ACCESS : assigned
    CLASS_YEAR ||--o{ TEACHER_CLASS_ACCESS : authorizes
    CLASS_YEAR ||--o{ ROSTER_ENTRY : contains
    WEBSITE_ACCOUNT o|--o{ ROSTER_ENTRY : manually_linked
    WEBSITE_ACCOUNT ||--o{ QUIZ_ATTEMPT : owns
    CLASS_YEAR ||--o{ STAFF_AUDIT : records_changes
```

Roster linking accepts an explicit `BasicInfo.UserID`, validates existence and
returns only account ID and name for confirmation. There is no name matching,
email matching or account directory. A class/account unique key prevents two
children on the same roster from sharing a link; multiple unlinked rows are valid.
An account may appear in multiple classes/years. Correcting a link changes only
the report association. Earlier attempts within the year are included immediately.

Writes lock the actor's staff/access records, recheck authorization within the
transaction, lock the class/roster row, and append an audit record. Roster revision
checks reject stale edits. A uniqueness conflict returns 409; a failed audit rolls
the write back. No roster/report path updates or deletes quiz attempts.

## Report contract

Reports use a repeatable-read snapshot and start from the full roster. Each row
has `submitted`, `not_submitted`, or `unlinked` status. First/best score,
`year_attempts`, and `last_submission` include only submissions inside the selected
year. MIN/MAX attempt IDs select first/latest recording order, following Phase 2
when Cairo's autumn hour repeats. `lifetime_attempts_used` and
`attempts_remaining` are separate account/quiz values. Zero submissions do not
produce an invented zero score, and an unlinked student has no lifetime count.

Lesson/quiz selection is limited to the class's explicit course scope. Student
detail checks class, roster ID, current account link, quiz and year together.
`QuizAttemptEvidence` is shared with personal history; only saved definitions and
feedback project answers, explanations and media. Missing/corrupt legacy evidence
keeps recorded scores. Retraction hides saved question details and uses generic
quiz labels, preserving Phase 2 behavior.

Question summaries use each linked student's first recorded attempt in the year.
Retries do not multiply denominators. Missing evidence is counted explicitly.
Different saved definitions are grouped by version and definition fingerprint;
each group/question has its own denominator. Unlinked and non-submitting students
are excluded. Current answer keys do not reconstruct old results.

Roster/report lists page at 50 rows. Student detail is bounded to 100 legacy
attempts; question summaries are bounded to 5,000 submitted students. Larger
historical data yields an unavailable response rather than silently truncating.
Real MySQL query performance and constraints require manual staging verification.

## API and UI

All routes below use `/api/index.php/elearning/`. GET responses are
`private, no-store`. POST uses bounded JSON (16 KiB), an authenticated actor,
and the separate `elearning-staff` CSRF scope. No actor ID from the body is trusted.

| Route | Method | Contract |
| --- | --- | --- |
| `staff_context` | GET | Role, authorized class scope and staff CSRF; coordinator management options |
| `staff_authorization` | POST | Coordinator-only teacher state and class assignment |
| `class_years` | POST | Coordinator-only year/class creation and additive course scope |
| `class_roster` | GET/POST | Scoped roster pagination, exact-ID account lookup, add/edit/link/unlink |
| `class_report` | GET | Class quiz options or year-scoped full-roster report |
| `class_student` | GET | Current linked student's year attempts or a saved attempt |
| `class_questions` | GET | First-attempt summary grouped by saved definition |

The page `/elearning/Staff/` contains only a public shell; private data arrives
through authorized APIs. The dashboard staff link appears only after authorized
context loading. Arabic/RTL UI uses bundled MDB 8.2 styles without new CSS or
dependencies. Native disclosures expose evidence/link management. Names render
with `textContent`; media is restricted to existing trusted HTTPS hosts. Changing
scope clears private views and invalidates stale responses.

The dashboard's My quizzes section is hidden after a successful empty history
response, including its heading/counts. Unavailable history retains retry feedback.
At the original Phase 3 release, the changed history script had cache version 2
and staff code had version 1; these are historical values, not current release checks.
Staff-entry initialization lives in that script rather than modifying/versioning
the existing dashboard script; its gamification contract remains unchanged.

The later staff setup presents **١. السنة الدراسية → ٢. الفصل → ٣. المنهج**
in the main scope area. Coordinators select/create a year, then its class, then
add course 102 through **إضافة المنهج**. Teacher authorization remains under
**إدارة المنسّق: صلاحيات المدرّسين**. Teachers only see their assigned scope.
The [UI checklist](elearning-test-checklist.md#phase-3-ui-acceptance-checklist)
now follows these controls; verify the deployed UI before classroom use.

No notifications, exports, rankings, assignments/deadlines, formal grades,
attempt replenishment or lesson-completion changes are introduced.

## SQL proposals and human rollout

[Migration 014](../../db_migrations/014_elearning_class_rosters.sql) is review-only.
Every statement has been classified: 14 SHOW and two SELECT pre/postflight
statements are low-risk reads; eight CREATE TABLE statements are structural/high
risk as a migration; one schema-marker INSERT is a bounded medium-risk write.
DDL may partially commit; inspect partial runs before retry. The proposal changes
no existing quiz table and backfills no data. Account references follow the existing
LMS application-validation contract; internal FKs have no cascading deletion.

Expected impact is eight tables and one marker row. Migration presence must be
verified independently of source files. Do not assume 005, 009 or 013 are applied.
Reports require the 003/005/013 columns; gamification's 009 is a separate readiness
check. Missing staff marker/tables or report columns fail closed with safe errors.

[The coordinator proposal generator](../../scripts/elearning-coordinator-proposal.php)
accepts one positive account ID and prints SQL without connecting. Its three
SELECTs are low risk, transaction start is operational/medium, and the conditional
INSERT with narrow duplicate-role update is medium risk. It emits no COMMIT.
Check the selected account identity and existing role before human execution;
zero matching accounts must not be treated as success. Coordinator provisioning
and revocation remain separate manual actions, never public registration paths.

Before any human rollout:

- Confirm target database, backup/restore, MySQL/JSON/CHECK compatibility, engines,
  actual columns/indexes/account types and expected counts.
- Review legacy attempt timezone; no historical dates are rewritten here.
- Confirm actual 014 state and manually stage it only if needed after prerequisite
  schema compatibility review; do not assume a reported run should be repeated.
- Verify exact account identity, then separately review/provision a coordinator.
- Exercise real uniqueness, rollback/audit atomicity, simultaneous link edits,
  grant revocation and report boundaries with staging data.
- Verify report performance and full-roster pagination on representative data.
- Coordinate any separately authorized backend/assets release and cache checks.

Rollback reverts application files while retaining additive staff tables, attempt
evidence and audit history. Record/restore the prior coordinator role/state through
separately reviewed narrow SQL; destructive table/index rollback is not included.
No SQL, publication, upload, merge or deployment is performed by this implementation.

## Verification location and limits

Temporary cases and captures live in ignored `.worktrees/quiz-phase3-verification/`
outside release inputs. Existing repository tests are preserved. Verification
uses dependency-injected repositories and mocked browser APIs, not a database.
PHP lint, existing gamification checks, asset build, roster/service/evidence checks,
real-CSRF localhost endpoint checks and RTL/mobile browser checks are recorded
in the Phase 3 section of the [checklist](elearning-test-checklist.md).
Live schema compatibility, real MySQL execution/concurrency and production behavior
remain human staging/release requirements.

## Related files

- [Product plan](../content/elearning-platform/P1-Lesson%20Quizzes%20and%20Class%20Follow-up.md)
- [Approval policy](../../AGENTS.md)
- [Migration registry](../../db_migrations/README.md)
