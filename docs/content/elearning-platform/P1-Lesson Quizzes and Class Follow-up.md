# P1: Lesson Quizzes and Class Follow-up

> Last updated: 2026-10-21 | Status: Phases 1–3 merged; course-wide reporting verified locally; live pilot gates pending

## Purpose and approval

Provide a simple, professional, enjoyable quiz experience that helps learners
check their understanding and helps teachers follow up on classroom teaching.
These quizzes measure participation and understanding after feedback; they are
not formal annual school grades or evidence of independent mastery.

The user confirmed the design and authorized the initial documentation with
`PLAN_APPROVED` on 2026-10-11, then approved the scoped Phase 1 implementation
with `ARCHITECTURE_APPROVED`, `SQL_APPROVED`, and `PLAN_APPROVED`. Phase 1 code and
review-only SQL artifacts are implemented locally. These approvals do not execute
SQL or authorize content publication, R2 uploads, or deployment. Later phases
need their own scoped file plans and applicable approvals.

The first pilot is L2 Taqs, covering three to five reviewed lesson quizzes.
The user acts as coordinator and will bring feedback from the pilot teacher.

## Repository state before Phase 1

The website already has a graded MCQ scaffold, not a complete quiz platform:

- The [reader](../../../madraset-elshamamsa.com/elearning/Lessons/reader.php)
  and [reader JavaScript](../../../madraset-elshamamsa.com/elearning/js/elearning-reader.js)
  present text-only single-answer MCQs and immediate submission results.
- [Quiz retrieval](../../../madraset-elshamamsa.com/api/endpoints/elearning/get_quiz.php)
  currently selects one quiz per lesson. It does not expose multimedia,
  question-bank selection, or difficulty tiers.
- [Quiz submission](../../../madraset-elshamamsa.com/api/endpoints/elearning/submit_quiz.php)
  authenticates, validates CSRF, grades on the server, and records attempts.
  The inspected implementation has no retry cap.
- Lesson completion is separate from grading. Preserve that boundary.
- The inspected dashboard has no learner quiz-history surface or class reports.
  A working teacher authorization and class-enrollment system was not found.
- The My Account grades tab is commented out. Its remaining annual `Grades`
  query is not a suitable assumed model for per-lesson attempts.
- Existing quiz achievements use results achieved on any attempt. Quiz
  submissions do not currently record an active learning day.

These were local source findings, not verification of deployed behavior or
production records. Migration 005 and the new review-only migration 013 have now
been inspected; actual deployed columns, populated quizzes, and existing attempts
still require human preflight before rollout. No database was connected or changed.

## Architecture and ownership

Extend the existing same-domain PHP/MySQL system. Reuse website accounts,
lesson identity, session protection, and gamification. Avoid introducing a
second account system or competing grade store.

Google Forms and Kahoot were considered as external alternatives. The selected
approach keeps account identity, lesson navigation, personal history, and yearly
class reports together, and builds on the existing scaffold. See the external
[Google Forms quiz documentation](https://support.google.com/docs/answer/7032287)
and [Kahoot player identifier documentation](https://support.kahoot.com/hc/en-us/articles/360036178314-Player-identifier).

```mermaid
flowchart TB
    subgraph Content[Content repository]
        Q[Reviewed questions, media and explanations]
        V[Validation and controlled publication]
        Q --> V
    end
    subgraph Website[Existing website]
        A[Website account and session]
        L[Lesson reader and quiz experience]
        P[My quizzes in learner dashboard]
        T[Teacher dashboard]
        API[PHP grading, history and reporting APIs]
        DB[(MySQL quizzes, attempts and enrollment)]
        G[Existing gamification]
        A --> L
        A --> P
        A --> T
        L --> API
        P --> API
        T --> API
        API --> DB
        API --> G
    end
    V --> DB
    L --> M[Published images and audio]
```

The content repository owns reviewed quiz source alongside reviewed lessons.
The website owns published grading definitions, authorization, attempts, history,
and reports. Public media can use the existing reviewed asset workflow. Answer
keys must never be placed in public lesson HTML, CDN quiz files, or the learner's
pre-submission API response. Feedback is returned after a recorded submission.

The [Study Companion plan](../../../plans/plan-elearning-companion.md) also
keeps PHP/MySQL authoritative for graded attempts. Future companion integration
must use the same authority; it is outside this pilot.

## Agreed quiz behavior

| Decision | Pilot behavior |
| --- | --- |
| Availability | Optional after each covered lesson; never gates the next lesson |
| Coverage | One reviewed core quiz per lesson, based on the book |
| Length | Five questions for L2; general format supports five to ten |
| Question type | Single-answer MCQ with text, pictures, or audio |
| Presentation | One question at a time; answers revisitable before submission |
| Timing | No timer or speed-based scoring |
| Attempts | Three recorded submissions per learner and quiz |
| Feedback | Percentage and answer explanations after whole-quiz submission |
| History | Preserve every recorded attempt; show first and best scores |
| Progression | Quiz submission or passing does not mark the lesson complete |
| Motivation | Encouraging completion/improvement feedback and small celebrations |

Use percentage correct for the equally weighted pilot questions. Any existing
pass threshold used by badges must be checked before implementation and shown
consistently; this design introduces no new formal pass requirement.

The attempt cap belongs to the account and quiz, not to the class enrollment.
Changing a roster link or academic year does not replenish attempts on the same
quiz. Failed validation, failed recording, and duplicate retries of one request
must not consume extra attempts. Concurrent submissions must not bypass the cap.

```mermaid
flowchart LR
    L[Read lesson] --> C{Choose next action}
    C --> N[Continue to next lesson]
    C --> Q[Take optional quiz]
    Q --> A[Answer and review selections]
    A --> S[Submit]
    S --> H[Record attempt and learning activity]
    H --> R[Score, explanations and encouragement]
    R --> T{Attempts remaining?}
    T -->|Yes| Q
    T -->|No| N
    R --> N
```

The diagram describes a successful submission. Feedback that depends on grading
is shown only once the attempt has been recorded; retrying a network request
returns the same result rather than creating a second attempt.

## Learner experience and profile

Use MDB components and utilities first. Any custom styling must be minimal and
document why MDB cannot express the required behavior. The experience is Arabic
first, RTL, usable on phones, keyboard accessible, and compatible with reduced
motion. Audio uses explicit playback controls; pictures have reviewed meaningful
alt text. Keep answer targets large and progress visible.

Add **My quizzes** to the eLearning dashboard and link it from My Account.
Organize results by course and lesson, emphasizing best score, attempts used,
and expandable attempt history. The lesson itself shows quiz status and remaining
attempts. Personal history covers the account's recorded attempts; class reports
explicitly show their academic-year scope.

Each learner has their own website account, including siblings using a shared
phone. Adult assistance is acceptable for young learners; the pilot does not
attempt to certify independent work or require an assistance declaration.
No separate family-account model is introduced.

## Course-wide teacher results

The user selected course-wide visibility on 2026-10-20 to remove roster/linking
setup from the default teacher flow. Implementation and architecture were approved;
the [implementation record](../../Platform/elearning-course-reports-plan.md) records
local verification and the separate SQL/storage/release gates.

Any signed-in learner can submit a published quiz and retain personal results.
An active teacher explicitly authorized for the course sees every account submitting
its quiz, including public learners outside a classroom. The coordinator can see
all courses and manage those grants. Course → lesson/quiz is the default staff
flow, with all time selected and an optional Cairo academic-year filter. These
reports show submitters only; they cannot identify children who never submitted.

The coordinator's teacher-interface preview preserves the real account and authority;
it is not account impersonation or proof of a different teacher's access. Course
grants do not reset attempts or alter saved evidence. New trophies remain a separate
scope. The earlier annual roster features below remain available as an optional
classroom view, including manual stable-ID linking and non-submitter/unlinked rows.

## Optional class enrollment and access

```mermaid
erDiagram
    WEBSITE_ACCOUNT ||--o{ QUIZ_ATTEMPT : submits
    LESSON ||--o{ QUIZ : has
    QUIZ ||--o{ QUIZ_ATTEMPT : records
    CLASS_YEAR ||--o{ ROSTER_ENTRY : contains
    WEBSITE_ACCOUNT o|--o{ ROSTER_ENTRY : linked_to
    WEBSITE_ACCOUNT ||--o{ TEACHER_CLASS_ACCESS : receives
    CLASS_YEAR ||--o{ TEACHER_CLASS_ACCESS : authorizes
```

This is a conceptual relationship diagram, not an approved SQL schema. A lesson
may eventually have several quizzes, but the pilot exposes one core quiz.

- The coordinator explicitly authorizes teacher accounts and their class access.
  Public registration cannot grant staff permissions.
- Teachers provide yearly rosters and manually link students using stable account
  IDs. Do not automatically match names or email addresses.
- An account can have enrollments in multiple classes or years. Prevent linking
  one account to two different children on the same class roster.
- Teachers manage links and view results only for assigned classes. The
  coordinator manages all classes and yearly rosters.
- Unlinked roster students remain visible. Linking an account includes relevant
  submissions made earlier within that academic year.
- Correcting a link changes report association, never attempt ownership.
- New academic years have separate enrollment records; personal history persists.
- Public learners may solve quizzes and view their own results without enrollment.

A class year has explicit date boundaries. Report scores and attempt counts are
computed from relevant quiz submissions within those boundaries, while the
three-attempt allowance remains account/quiz-wide. Report labels must distinguish
year-scoped counts from lifetime attempts used.

Teachers communicate quiz links and follow-up dates outside the website, such
as through WhatsApp. The pilot has no assignment, deadline, overdue, or notification
system. The website does not send these messages.

## Teacher reporting

Select academic year, class, and lesson. Start from the full roster, not the list
of submissions. Show:

| Field | Meaning |
| --- | --- |
| Student | Name on the teacher's roster |
| Status | Submitted, not submitted, or account not linked |
| First score | Earliest submission score within the academic-year scope |
| Best score | Highest submission score within that scope |
| Attempts | Recorded submissions within that scope |
| Last submission | Most recent submission time within that scope |

An unlinked account is not evidence of non-participation. A student detail view
shows attempts, selected answers, and mistakes. A question summary helps identify
common misunderstandings. Use first-attempt answers per linked student for the
default class question summary so retries do not overrepresent one child; label
the scope and exclude unlinked or non-submitting students from that denominator.

Formal grade aggregation, rankings, and spreadsheet export are outside the pilot.

## Question review and publication

The new content-repository validator and private manifest command define a small
structured format and controlled website handoff. The existing lesson publication
commands remain unchanged. Quiz validation is not permission to publish.

The format needs stable lesson/quiz/question/option identifiers, prompts, optional
reviewed picture/audio references, one correct option per question, and feedback
explanations. Validate length, references, unique identifiers, and answer-key
consistency. Resolve site database IDs during handoff rather than embedding them
in canonical lesson source.

Educators review book coverage, answers, explanations, age suitability, media,
and accessibility before publication. A maintainer handles the pilot's publishing;
there is no teacher authoring editor. Preserve a lightweight version reference or
snapshot sufficient to explain historical grades. Do not silently rewrite saved
attempts when source wording changes. An answer-key error gets a separately
reviewed correction; a full version-management/regrading interface is deferred.

## Gamification integration

A recorded quiz submission counts as activity on that Cairo date, regardless of
score. Count each date once across lessons and quizzes. Repeated submissions must
not multiply learning days or award the same badge twice.

Retain existing ever-achieved quiz badge semantics: a qualifying result on any
allowed attempt can award the badge. Best-score presentation is consistent with
this. First score remains visible to teachers, not an official school grade.
Failures in derived gamification must not undo an already recorded attempt; the
existing reconciliation approach should repair missing activity and achievements.

## Phased implementation plan

Before each implementation phase, inspect the relevant subsystem, propose exact
files and checks, and obtain the applicable approval. The files below are targets
for later plans, not authorization to modify code in this documentation task.

### Phase 1: Quiz foundation and publishing contract

Implemented locally. The following tasks describe the scope; the rollout and
live database checks below remain pending.

1. Verify deployed quiz behavior, existing publication rules, and relevant schema
   after obtaining `SQL_APPROVED` for SQL review. Confirm the content repository's
   current tools before choosing source paths or publication commands.
2. Design the minimal validated quiz source and private grading handoff. Review
   separately any schema changes, content publication, or asset uploads.
3. Extend quiz retrieval with media while keeping answer keys private. Align fetch
   and submit publication checks; reject invalid or empty quiz definitions.
4. Enforce three recorded attempts, server-side validation, duplicate-request
   handling, and concurrency safety. Preserve explanation/history evidence.

Website targets: `api/endpoints/elearning/get_quiz.php`,
`api/endpoints/elearning/submit_quiz.php`, and focused helpers under
`php/elearning/`. Content repository paths and database migration filenames are
selected in the separately approved implementation plan.

Acceptance: correct grades; unpublished quizzes inaccessible; keys absent before
submission; invalid definitions rejected; duplicate/failed requests do not consume
extra attempts; a fourth or concurrent excess attempt is rejected.

### Phase 2: Learner experience, history, and habits

1. Extend the reader with the agreed one-question flow, multimedia, results,
   explanations, remaining attempts, and accessible celebrations.
2. Add authenticated personal quiz history and the dashboard's My quizzes area;
   link it from My Account without reviving the annual Grades model.
3. Integrate quiz submissions into existing learning-day reconciliation and
   achievements without changing lesson-completion semantics.

Website targets: `elearning/Lessons/reader.php`,
`elearning/js/elearning-reader.js`, `elearning/js/elearning-dashboard.js`,
`api/endpoints/elearning/get_dashboard_stats.php`, `myAccount.php`,
`php/elearning/GamificationService.php`, and focused history API/UI files identified
in the implementation plan. Follow existing router and asset-build conventions.

Acceptance: mobile/RTL/keyboard flow works; feedback waits for recorded submission;
history and remaining attempts agree with the backend; navigation remains optional;
same-day lesson and quiz activity count once; later dashboard reconciliation repairs
derived activity after an evaluator failure.

### Phase 3: Annual roster and teacher reports

1. Add explicit coordinator provisioning, teacher authorization, and class scope.
2. Add yearly rosters and manual account linking, including correction of links.
3. Build the full-roster report, student answer details, and first-attempt question
   summary, with clear academic-year filters.

New staff UI, authorization helpers, roster/report endpoints, and router changes
require a precise structural file plan. Database review and migration proposals
remain separately gated. Do not treat the existing unused role helper as a working
staff authorization system.

Acceptance: unauthorized access is rejected server-side; teachers cannot view or
modify other classes; public users see only their own history; unlinked students
remain visible; late/corrected links and academic-year boundaries behave as defined.

### Phase 4: L2 Taqs classroom pilot

The [pilot runbook and acceptance/feedback record](../../Platform/elearning-phase4-l2-taqs-pilot.md)
tracks the current scope. On 2026-10-20 the user approved its four-file
documentation plan with `PLAN_APPROVED SQL_APPROVED MIGRATION_APPROVED
ARCHITECTURE_APPROVED`. This approval does not specify an SQL operation, quiz
activation or release inventory; those remain separately scoped gates.

Recommended first selection is **1021 البخور**, **1020 حامل الأيقونات**, and
**1029 كتب القراءات الكنسية**. Only Incense has recorded coordinator content
acceptance (2026-10-17); the pilot teacher's review and the other two approvals
remain pending. Six structured quizzes and five further review-table sets cover
55 drafted questions for 11 public course-102 lessons in the separate authoring
worktree. Do not duplicate that work or equate validation with educator approval.
Optional fourth/fifth candidates are 1005 and 1012 after the first rehearsal.

The authoring chat records today's website #154/content #37 tab/content release;
durable graded-quiz import and activation remain unverified. The user reports
Phase 3 migration completion, while prerequisite schema/settings and live staff,
roster, learner/history and reporting checks remain pending. None of the six
structured drafts includes audio. On 2026-10-20 the coordinator selected production
for rehearsal and explicitly deferred audio for the first text/image cohort.
This is a scoped exception to the picture/audio requirement below; later audio
coverage remains separately reviewed. Production selection does not authorize
activation, SQL or deployment. Disruptive acceptance fixtures remain staging-only.

1. Select three to five lessons with the coordinator and educator.
2. Review five questions per lesson, including picture and audio examples across
   the pilot. Verify book alignment and explanations before controlled publication.
3. Link the pilot roster, authorize the teacher, and verify real phone use.
4. Let the teacher share links and use the reports during class follow-up.
5. Collect feedback through the user, then review retry limits, linking effort,
   report usefulness, and sustainable authoring before expanding.

Acceptance: children can finish on their usual devices; teachers distinguish
unmatched accounts from non-submitters, see improvement and common mistakes, and
find linking/question maintenance manageable.

## Verification and operational boundaries

Documentation checks cover relative links, Mermaid structure, approved scope,
terminology, and preservation of pre-existing edits. Code verification later
includes PHP lint, existing relevant tests, meaningful grading/authorization/
concurrency checks, `npm run build` from `madraset-elshamamsa.com`, and mobile/RTL
review. Content validation/build/test commands must be confirmed in its own repo.

Agent-created verification cases stay in an ignored local directory outside
release inputs and are not committed or uploaded unless explicitly requested.
Preserve existing tests. No SQL is automatically executed. Database rollout,
R2/media publication, and deployment require their own applicable approvals.

## Phase 1 implementation record

### Runtime and private handoff

- [QuizDefinition](../../../madraset-elshamamsa.com/php/elearning/QuizDefinition.php)
  validates five to ten questions, numbered question/option lists, exactly one
  correct option, explanations, and trusted first-party HTTPS image/audio URLs.
  Its learner projection omits answer keys and explanations before submission.
- [QuizService](../../../madraset-elshamamsa.com/php/elearning/QuizService.php)
  enforces three recorded attempts, complete valid option selections, UUID request
  identity, and replay of saved results. Failed validation does not write attempts.
- [PdoQuizRepository](../../../madraset-elshamamsa.com/php/elearning/PdoQuizRepository.php)
  serializes submissions with an InnoDB quiz-row lock and commits the canonical
  attempt before derived gamification. The pilot lock serializes all submissions
  to a quiz, including different learners; optimize only if measured load requires.
- Retrieval and submission require a learner session and an explicitly published
  quiz on a published, non-future lesson. Personal responses use `private, no-store`.
  Submissions also require CSRF, bounded JSON, and a matching learner account ID.
- A replay uses saved feedback even if current questions/media have since become
  invalid. A retracted quiz/lesson remains inaccessible, including replay; retraction
  deliberately takes precedence over displaying a previous result.
- The reader retains pending identity and original answers in account-scoped
  tab storage, restores them after refresh, and permits replay of a pending third
  submission even when the attempt allowance is exhausted. Cache version is now 8.
  This is transport compatibility, not the Phase 2 multimedia presentation.
- `scripts/elearning/lib/quizzes.mjs` in the content repository validates reviewed
  quiz source against lesson identity. `npm run manifest:quizzes -- <source.json>
  <lesson-manifest.json>` writes only `.generated/elearning/private-quizzes.json`.
  The ordinary lesson loader reads MDX only and does not publish these JSON keys.
- [The website handoff generator](../../../scripts/elearning-quiz-handoff.php)
  validates the private manifest again and emits private, insert-only SQL. It
  inserts inactive quizzes only, resolves lesson/course identities, and never
  connects to a database. Existing quiz content is never replaced. A conflicting
  key or existing lesson quiz yields no insertion; inspect that outcome manually.

No actual pilot questions have been authored or published in Phase 1. Temporary
Arabic/media test fixtures remain in an ignored local verification directory.
The existing gamification contract test was retained and updated to follow the
publication query's helper location and reader cache version; no new repository
test cases were added.

### Verification evidence and limits

Passing checks: PHP lint for the new helpers, endpoints, reader template and
handoff script; dependency-free content validation; local grading/replay/cap and
hostile-input checks; private manifest/handoff generation; actual reader retry
behavior; isolated localhost endpoint method/authentication/CSRF/account/body-limit
checks; existing gamification policy/service and four contract tests; website
`npm run build`; content `npm run validate:elearning`.

The broader content test suite ran with 25 passing checks and six failures because
`jszip` and `fast-xml-parser` were unavailable to that checkout's test process.
No dependencies were installed or `node_modules` edited. The content production
build passed, including static export and postprocessing of 15 lessons and 84
assets; it emitted existing broad-file-pattern and metadata-base warnings.
Database integration, actual InnoDB concurrent
requests, deployed schema compatibility, and production media availability were
not exercised: this work executes no SQL and connects to no database.

### Phase 1 release checklist

Completed locally:

- [x] Validate five-to-ten-question definitions and exactly one correct answer.
- [x] Confirm learner payloads omit answer keys/explanations before submission.
- [x] Check grading, invalid/foreign answers, three-attempt limits and saved-result replay.
- [x] Check network retry identity and account isolation in the reader.
- [x] Exercise method/session/CSRF/account/body-limit checks using isolated PHP endpoints.
- [x] Generate a private, inactive, insert-only handoff; reject hostile object keys.
- [x] Run PHP lint, existing gamification policy/service/contract tests, and diff checks.
- [x] Build the website and content projects and validate existing content review records.

Required before enabling a real pilot:

- [ ] Confirm target database, backup and restore procedure, InnoDB engines, and current columns/indexes.
- [ ] Manually review/apply migration 013 in staging and check retained historical attempts.
- [ ] Run simultaneous submissions against staging MySQL; verify at most three recorded attempts.
- [ ] Replay a committed request after a simulated lost response; verify no extra attempt.
- [ ] Confirm unpublished/future lessons and inactive quizzes cannot be retrieved or submitted.
- [ ] Resolve missing content-test dependencies and rerun the broader content suite.
- [ ] Review real L2 Taqs question sets, answer explanations and image/audio accessibility.
- [ ] Manually inspect/commit the private handoff and separately approve quiz activation/media publication.
- [ ] Deploy the migration-dependent backend and versioned reader together; check stale page caches.

Portable existing checks: `node --test madraset-elshamamsa.com/tests/elearning-gamification-contract.test.mjs`,
`php madraset-elshamamsa.com/tests/elearning-gamification-policy.test.php`, and
`php madraset-elshamamsa.com/tests/elearning-gamification-service.test.php`.
The coordinator can review captured local outputs; temporary verification cases
and logs remain ignored and are not PR deliverables. No staging/production checkbox
above is completed by creating or merging a PR.
### SQL review and human rollout

Migration [013](../../../db_migrations/013_elearning_quiz_foundation.sql) is an
additive, run-once proposal requiring migration 005 and InnoDB/JSON support:

| Statements | Classification | Effect |
| --- | --- | --- |
| Six `SHOW CREATE TABLE`, two `SELECT COUNT` | Low | Read-only preflight/postflight |
| Four `ALTER TABLE` | High | Add publication/content metadata, media/explanations, and receipt/evidence fields; may lock or rebuild tables |
| Unique indexes within those alterations | High | Enforce content-key and per-account/quiz/submission uniqueness; review storage/collation compatibility |

Existing quizzes default to inactive after migration 013. Existing attempts remain
intact and count toward the allowance, including legacy attempts without receipt
fields. Existing definitions must be reviewed before explicitly publishing them.
The retained 70% default is a learning-feedback/badge threshold, not a formal grade.

Generated handoffs use `SELECT` (low), `SET` for session/local variables (low),
`START TRANSACTION` (medium operational scope), and bounded conditional `INSERT`
(medium). They contain no updates, deletes, schema changes, activation, or commit.
Expected new records per quiz: one quiz, five to ten questions, and the reviewed
option count (two to six per question). A duplicate/conflict inserts zero records.
SQL text values use UTF-8 hex literals to avoid SQL-mode/quoting ambiguities.

Before manual rollout, confirm target environment and actual schema, row counts,
backup/restore readiness, and a maintenance window. Review migration 013 in staging,
then apply it manually before deploying dependent PHP/reader assets together. Run
one reviewed content handoff at a time, inspect mappings and inserted definitions,
and explicitly commit or roll back in the same manual session. Activation of the
reviewed quiz is a separate narrow SQL action; media uploads retain their R2 gate.

All future writers that edit active definitions must acquire the same quiz-row
lock first. No automatic active-definition editor is implemented here. Rollback
means reverting application files while retaining additive columns and historical
attempt evidence; any destructive schema rollback needs a separate review/backup.
If reverting to the legacy runtime, account for its lack of publication flags and
retry caps rather than assuming it enforces this design.

## Phase 2 implementation record

The user approved the exact Phase 2 file plan on 2026-10-11 with `PLAN_APPROVED`,
`ARCHITECTURE_APPROVED`, and `SQL_APPROVED`. Website PR
[#134](https://github.com/madraset-elshamamsa/madraset-elshamamsa/pull/134) and content
PR [#29](https://github.com/madraset-elshamamsa/madraset-elshamamsa-content/pull/29)
were confirmed merged. The main worktree was fast-forwarded to `2e0a2b9` after
preserving all tracked/untracked local work in named stash `79512c8`; ignored files
were untouched. Phase 2 extends that base on `codex/elearning-quiz-phase2`.

### Learner flow and history

The reader uses MDB/native radio groups, one question at a time, previous/next
navigation and an editable whole-quiz review. Images have alternatives and audio
has explicit controls without autoplay. A recorded submission shows its score,
saved explanations and remaining attempts. Another attempt requires an explicit
action. Existing account-scoped tab receipts preserve UUID and original answers
across uncertain responses and allow replay of a pending third submission.
New attempts and definitive invalid-answer responses reload the current quiz
definition and allowance, so replaced questions cannot trap a learner in stale
selections. Account/session conflicts request a refresh rather than silently
making a new submission. Reduced motion, keyboard focus and live announcements
are retained.

```mermaid
flowchart LR
    Reader[Optional lesson quiz] --> Question[One question and media]
    Question --> Review[Review and change selections]
    Review --> Submit[Phase 1 recorded submission]
    Submit --> Result[Score and saved explanations]
    Result --> Retry[Explicit new attempt if available]
    Retry --> Question
    Result --> History[Dashboard My quizzes]
    Account[My Account] --> History
```

The [history service](../../../madraset-elshamamsa.com/php/elearning/QuizHistoryService.php)
and [endpoint](../../../madraset-elshamamsa.com/api/endpoints/elearning/get_quiz_history.php)
derive ownership exclusively from the session. `GET /api/index.php/elearning/quiz_history`
lists quizzes with first/best score and lifetime allowance; `?quiz_id=<id>` lists
owned attempts; `?attempt_id=<id>` projects one owned attempt's saved evidence.
Lists return up to 20 items and a nullable `next_offset`; `offset` is bounded.
Attempt order and first/latest result selection use recording IDs so Cairo's
repeated autumn hour cannot reverse the first and later attempts.
Foreign detail IDs return 404. Responses use `private, no-store`.

My Account links to `/elearning/#my-quizzes`. The dashboard keeps Continue Learning
ahead of the history section. Native disclosure controls load attempts and their
feedback on demand. Legacy/corrupt evidence keeps the recorded score but reports
that saved explanations are unavailable. Current answer keys never reconstruct
old grades. Retraction removes question/media/answer detail access and lesson
links; historical score metadata remains visible under generic labels.

Only scoped reader CSS exceptions handle minimum answer targets, bounded media,
focus outlines, wrapping and reduced motion. Other components use MDB utilities.
PurgeCSS now scans `elearning/js/**/*.js`, so dynamic MDB utility classes survive
production builds. Reader JS cache version is 9, reader CSS is 10, dashboard JS
is 3, and the new history JS is 1. Existing test cache assertions follow those
versions; no new verification cases are committed.

### Learning days and recovery

```mermaid
flowchart TD
    Attempt[(Committed quiz attempts)] --> Reconcile[Existing evaluator reconciliation]
    Lesson[(Canonical lesson completion)] --> Reconcile
    Dashboard[Later dashboard evaluation] --> Reconcile
    Reconcile --> Date[Original Cairo activity date]
    Date --> Days[(Unique learner and date)]
    Days --> Habits[Weekly goals, streaks and badges]
```

Reconciliation unions recorded quizzes and published lesson completions in
chronological order before `INSERT IGNORE` into the existing unique learning-day
ledger. Quiz activity is independent of score and retained after retraction.
Replays evaluate the original dates; a later recovery does not create today's
activity. The canonical attempt commits before derived gamification and survives
an evaluator outage. Existing ever-achieved quiz badge semantics remain intact.
No quiz path writes lesson completion.

New attempt timestamps are explicitly written as Cairo wall time, following
canonical lesson completion. Legacy attempts relied on `CURRENT_TIMESTAMP` in
the database: their actual storage timezone remains a human preflight requirement.
No global database timezone setting or legacy timestamp rewrite was introduced.

### Schema review and rollout limits

Read-only file review covered migrations 005, 009 and 013. Migration 005 proposes
four quiz tables; 009 proposes five derived-state tables and an idempotent badge
insert. These are structural creation operations requiring manual environment,
backup and compatibility checks; the badge insert is a bounded medium-risk write.
Migration 013 has eight low-risk `SHOW`/`SELECT` pre/postflight statements and
four high-risk `ALTER TABLE` operations that can lock/rebuild tables and add unique
indexes. Existing quizzes default to inactive. None of these statements was run.

No new SQL artifact or content-repository change is needed for Phase 2. Migration
013 is not assumed applied. Missing columns yield a 503 for quiz/history; dashboard
quiz summary errors are isolated from ordinary progress. Target environment, live
row counts, backup/restore readiness, engines, deployed columns and legacy date
timezone are unconfirmed. Human staging/schema preflight, concurrency checks and
coordinated backend/assets rollout remain pending. Rollback retains additive
columns and attempt evidence; destructive rollback needs separate review.

### Local verification

PHP lint, existing gamification policy/service/contract checks and the website
asset build passed using the installed Vite 8.0.10 runtime; the declared version
is 8.2.1 and no dependencies were changed. An independent code review found and
rechecked stale-definition recovery; new-attempt/400 refresh checks passed.
Isolated endpoint checks cover method, session, ownership, bounded input, private
caching and unavailable-schema responses. Ignored checks also cover history ownership, saved
snapshots, legacy/corrupt feedback, retraction, explicit Cairo timestamp writes,
same-day lesson/quiz deduplication, original-date recovery after a derived outage,
reader navigation and answer changes, stable retry payloads, pending third-attempt
replay, account isolation and safe history rendering. Reader/history captures cover
360/768/1280px RTL layouts in light and dark themes with reduced motion.

New verification files and captures are under ignored
`.worktrees/quiz-phase2-verification/` because `.codex/` is read-only in this host.
Browser checks use local mock data and rendered PHP views without a database.
Database integration, real InnoDB concurrency, production media and legacy timezone
compatibility were not exercised. Nothing was published, uploaded or deployed.

## Phase 3 implementation record

The user approved the exact Phase 3 plan with `PLAN_APPROVED`,
`ARCHITECTURE_APPROVED`, and `SQL_APPROVED`. Phase 2 PR
[#135](https://github.com/madraset-elshamamsa/madraset-elshamamsa/pull/135)
was verified merged at `8fce3c4`; the main worktree was fast-forwarded onto `main`
before creating isolated branch `codex/elearning-quiz-phase3`. Unrelated work is
preserved. See the [Phase 3 architecture and SQL review](../../Platform/elearning-phase3-rosters-and-reports.md)
for exact routes, schema, authorization boundaries, diagrams and human preflight.

Explicit database staff authorization replaces any assumption that the unused
session-role helper grants teacher access. Coordinator provisioning is an offline,
review-only SQL proposal for a specified account ID. Coordinators manage years,
class course scope and teacher grants; teachers manage rosters and reports only
within assigned class years. Public learners retain only their own history.

Academic years have immutable Cairo date boundaries, with inclusive start and
exclusive end. Each class year owns an independent roster. Account links use
stable IDs, existence checks and explicit human confirmation; names are not matched.
Unique class/account links, transactional audits and revision checks protect
corrections. Linking includes earlier submissions within the year. No correction
changes attempt ownership or replenishes the lifetime three-attempt allowance.

Full-roster reports include submitted, not-submitted and unlinked students, with
year-scoped first/best scores, attempts and last submission. Lifetime used/remaining
counts are separate. Student details reuse saved evidence through
`QuizAttemptEvidence`; missing evidence retains score metadata, and retraction
continues to suppress question details. Question summaries default to each linked
student's first year-scoped attempt and separate different saved definitions.

The Arabic/RTL staff page uses MDB, responsive mobile student rows, desktop tables
and native disclosures. Dashboard staff-entry initialization is contained in the
new staff script rather than changing the existing dashboard script. Personal
quiz history now hides its entire section after a successful empty result; failures
retain retry feedback. History script cache version is 2; staff script is 1.
No custom stylesheet, dependency or content-repository change is required.

Migration 014 proposes eight additive tables and one readiness marker. It
provisions no staff and rewrites no historical data. Migrations 005, 009 and 013
are not assumed applied. No SQL was executed, including for local verification.
Live schema, legacy timestamp timezone, backup/restore, real uniqueness/concurrency
and report performance remain human staging prerequisites. No publication, upload,
merge or deployment was performed.

Local PHP lint, existing gamification checks, asset build, roster/evidence/report
checks, 24 isolated endpoint cases with real CSRF, and browser checks pass.
Browser checks cover manual link confirmation/correction, unlinked students,
saved answers, summaries, hostile names, stale requests, authorization/failure
states and 360/768/1280px RTL layouts in both themes. Review findings about CSRF
rotation, body-size validation order and lesson-option loading races were fixed
and rechecked. New verification cases/captures remain ignored under
`.worktrees/quiz-phase3-verification/`; existing tests are preserved.

## Deferred scope and risks

Defer advanced/reference quizzes, random question banks, invitation codes, a
teacher editor, assignments/deadlines, notifications, exports, public rankings,
speech grading, and a full correction/regrading interface. Multiple quizzes per
lesson remain a future direction, not a pilot content workload.

The main risks are incorrect account links, missing staff authorization, ambiguous
year filtering, duplicate submissions, exposed answer keys, broken media, and an
unsustainable review workload. These are addressed by the scoped checks above.
Production state and content tooling remain implementation prerequisites, not
unanswered product-design questions.

## Related files

- [Domain glossary](../../../CONTEXT.md)
- [eLearning platform plan](../elearning-platform.md)
- [Progress and gamification](P1-Progress%20and%20Gamification.md)
- [Dashboard and profile plan](P0-Dashboard%20and%20Profile%20UI.md)
- [Content pipeline](../../Platform/elearning-content-pipeline.md)
- [eLearning lesson checklist](../../Platform/elearning-test-checklist.md)
- [Repository approval policy](../../../AGENTS.md)
