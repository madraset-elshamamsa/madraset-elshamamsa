# Personal learning journey

> Last updated: 2026-10-23 | Status: Local implementation; visual review and database acceptance pending

The eLearning homepage follows approved concept B.2: a personal road through
school stages, with separate طقس، ألحان، وقبطي lesson paths. There is no combined
subject tab. Every published course remains available to browse. The interface
uses existing MDB components, Cairo typography, category colors and existing
day/night journey artwork.

## Learner rules

- Learners explicitly choose their home stage. It is saved to their account,
  independent of birthdays, staff rosters and the stage currently being browsed.
- Browsing another stage never changes that preference. The return action takes
  the learner back to their saved stage; changing it requires the save action.
- The five curriculum groups are حضانة، أولى وثانية ابتدائي، ثالثة ورابعة
  ابتدائي، خامسة وسادسة ابتدائي، وإعدادي وثانوي. Published course names may still
  use إعدادي for the final combined group.
- Course/lesson ordering comes from the existing canonical catalog. Only
  published lessons are shown; quizzes remain separate from lesson completion.
- Completing all currently published lessons across a stage's mapped courses
  earns one permanent stage achievement. A stage with no published lessons cannot
  award completion. There is no core/optional lesson distinction.
- Adding a new lesson updates live completion counts without deleting the earned
  achievement. Finishing a stage offers the next one without changing the saved
  home stage or resetting earlier progress.

## Files and API

- [Homepage](../../madraset-elshamamsa.com/elearning/index.php) includes the shared
  [view](../../madraset-elshamamsa.com/elearning/Dashboard/learning-home.php).
- [Stage registry](../../madraset-elshamamsa.com/elearning/journeys/learning-stages.php)
  maps explicit subject/course keys, with reviewed legacy Arabic-name fallbacks.
  It never guesses a stage from course order, numeric IDs or a learner's age.
- [Artwork fallbacks](../../madraset-elshamamsa.com/elearning/journeys/lesson-artwork.php)
  reuse illustrations from the published lesson content when no lesson thumbnail
  is configured. Explicit lesson images take priority, followed by a matching
  lesson ID/name fallback, then course/school artwork. No runtime page scraping
  is performed. Review the fallback when renaming or replacing lesson content.
  Missing or failed images use the subject icon; artwork is decorative beside
  the lesson title. Shared school/subject color tokens are reused by the home UI.
- [Service](../../madraset-elshamamsa.com/php/elearning/LearningJourneyService.php)
  projects canonical lessons/progress, reconciles awards and validates stage keys.
- [Repository](../../madraset-elshamamsa.com/php/elearning/PdoLearningJourneyRepository.php)
  owns prepared reads and account-scoped writes. Preference and award writes lock
  the owning BasicInfo row; account deletion takes that lock before deleting the
  new records. BasicInfo must be InnoDB for this lifecycle protection.
- `GET /api/index.php/elearning/journey?stage=primary-1-2&subject=taqs` is public.
  Authenticated responses include only the current session's personal state.
  All responses use `private, no-store` and vary by Cookie.
- `POST` to the same route accepts `{ "stage_key": "primary-1-2", "subject": "taqs" }`.
  The session supplies the user ID; the existing `elearning-progress` CSRF token
  is mandatory. It never accepts a target account from the request.
- The dashboard exposes `journey` alongside existing fields. Lesson completion
  reconciles stage achievements only after canonical completion succeeds;
  reconciliation failure cannot turn a successful completion into a failure.
- GET reconciliation follows the existing dashboard badge-reconciliation pattern:
  it may insert an earned award, but never changes the home-stage preference.

Unmapped courses stay accessible in the full catalog and are excluded from stage
requirements. Review and extend the explicit registry when adding or renaming a
course. The live catalog was inspected during planning; no database content was
rewritten by this implementation.

## Presentation and failure states

The five navigation tabs—رحلتي، كل المناهج، اختباراتي، إنجازاتي، والمحفوظات—replace content
in the same position; only the selected panel is visible. Search and the school
catalog live in the [catalog view](../../madraset-elshamamsa.com/elearning/Dashboard/learning-catalog.php).
Tabs expose their selected state and use a single keyboard tab stop, RTL arrow
navigation, and Home/End. Direct panel hashes reopen the appropriate tab.
Quiz history expands within the journey tab; its existing deep links still work.
Teacher tools use their existing authorization and remain reachable on mobile
as well as desktop.

The mobile banner provides the current lesson action immediately. The full
multi-stage road expands on request; previous completed steps can also be
expanded. The bottom learning navigation and existing floating assistants have
separate space. Keyboard focus, descriptive links, live status messages and
reduced-motion behavior are retained.

MDB does not supply the connected curriculum road, illustrated banner crop or
fixed mobile learning navigation. Those exceptions and subject-color mappings
are isolated in [elearning-home.css](../../madraset-elshamamsa.com/elearning/css/elearning-home.css).
The existing course journey and shared site styles are not replaced.

If migration 017 is absent or the account/journey tables are not InnoDB, catalog browsing and canonical lesson progress still
work. Saving the stage returns 503 and the UI explains that stage storage is
unavailable. It does not claim a device-only save is an account save. Award
processing and unavailable-schema messages do not overwrite the existing lesson
completion state.

## SQL review and manual acceptance

[Migration 017](../../db_migrations/017_elearning_learning_journey.sql) is a
review-only proposal. No SQL was executed. It creates `el_journey_preferences`
and `el_stage_achievements`, each initially empty, without changing existing rows.

Both statements are additive CREATE TABLE statements, Medium risk individually.
The multi-statement migration is High risk under the repo SQL-review protocol.
The reviewer recommendation is conditional approval after a human confirms:

- target database/environment and a usable backup;
- existing canonical tables and signed INT account IDs;
- BasicInfo's transactional InnoDB engine, and CHECK-constraint support;
- column/index/constraint compatibility if either proposed table already exists.

`IF NOT EXISTS` does not validate an existing table's shape. The account/stage
primary key makes awards idempotent; the positive lesson-count constraint excludes
empty awards. Timestamps are written explicitly in Africa/Cairo time.

Rollback is application-first: revert the feature and retain the new tables and
earned records. Any removal of data or tables needs separate review. A maintainer
must apply the reviewed migration in a test database before verifying real
cross-device persistence, account deletion races and publication races.

### Staging preflight recorded 2026-10-23

The ignored local database dump contains the canonical eLearning tables, but
`BasicInfo` uses **MyISAM**, with a signed INT `UserID`. The two migration-017
tables are absent. This is evidence about the local dump only; the live/staging
database engine is unverified. Docker is stopped and has not been started,
because first startup automatically imports that dump. No SQL was executed.

Runtime readiness now requires `BasicInfo`, `el_journey_preferences`, and
`el_stage_achievements` to use InnoDB before saving preferences or reconciling
awards. Missing or incompatible storage leaves public browsing available.
This protects the account-owner transaction assumption rather than relying
on documentation alone. See MySQL's [locking documentation](https://dev.mysql.com/doc/refman/8.0/en/internal-locking.html).

Before database-backed acceptance, a maintainer must confirm the chosen test
environment and backup, inspect its actual schema, and resolve any MyISAM
account table through a separately reviewed conversion or locking design.
Migration 017 does not convert existing account tables. Do not treat applying
017 alone to the current dump as sufficient for real-account acceptance.

On the confirmed test database, the maintainer can inspect (read-only):

```sql
SELECT DATABASE() AS selected_database, VERSION() AS server_version;
SELECT TABLE_NAME, ENGINE FROM information_schema.TABLES
WHERE TABLE_SCHEMA=DATABASE()
  AND TABLE_NAME IN ('BasicInfo','el_schools','el_courses','el_lessons',
                    'el_user_progress','el_journey_preferences','el_stage_achievements');
SHOW CREATE TABLE BasicInfo;
```

Review existing journey-table definitions if present; do not rely on
`IF NOT EXISTS` to verify their shape. The runtime metadata SELECT is read-only
and Low risk. Migration 017 remains conditional and manually executed only.

Once schema prerequisites and migration 017 are verified, use two disposable
test accounts and two independent browser sessions for these acceptance steps:

1. Choose a home stage in the first session; reopen the same account in the
   second session and confirm that stage appears. Browse another stage without
   saving; neither session's persisted preference should change.
2. Complete published lessons through the normal reader. Check canonical
   progress, stage counts and one permanent stage award after the last lesson.
   Completing a stage must not automatically change the saved stage.
3. In the test curriculum only, add another published lesson. The stage count
   gains an unfinished lesson while the earned award remains. Empty stages
   cannot award completion.
4. Verify the second account sees only its own preferences, progress and awards.
   Guest browsing works; anonymous POST fails with 401 and invalid/missing CSRF
   fails with 403. Responses are private/no-store and vary by Cookie.
5. With disposable accounts only, test deletion concurrent with a stage save
   and award reconciliation. No journey records may survive for the deleted
   account. This is pending real database verification, not covered by doubles.
6. Show the real-account desktop/mobile UI in both themes for the user's review.
   Publishing remains a separate approval after these checks.

## Verification boundary

Local policy checks use an in-memory repository. The browser preview renders the
actual production homepage with the actual service and a public catalog snapshot
(15 courses, 157 published lessons, captured 2026-10-23), plus clearly labeled
simulated learner progress; it does not connect to a database. Temporary checks and preview
files live in ignored `.local/native-dev/`, outside release inputs.

Review desktop/mobile and both themes before publishing. Build or local preview
success does not imply that the migration has been applied, database integration
has passed, or the user has approved publishing.

## Account onboarding and discovery (2026-10-24)

Architecture approval was explicitly renewed on 2026-10-24. One website account
represents one learner. Website login precedes personalization; visitors can
browse and use discovery without choosing a stage or portrait. Existing learners
with a saved stage are not forced to repeat onboarding. Native radio cards ask
for an explicit stage; the portrait is optional. Copy stays brief.

The portrait registry is `elearning/journeys/learner-avatars.php`. Six stable IDs
refer to the approved younger Egyptian cartoon heads in a shared WebP atlas
(about 176 KB). Captions can change without invalidating saved choices. This is
an eLearning preference and does not overwrite the website account image.

GET journey adds `avatar_key` and `avatar_storage_available`. POST journey may
include `avatar_key` (registered ID or null) together with `stage_key`. Stage and
portrait then save in one transaction under the account owner lock. A stage-only
POST preserves the existing portrait. Session identity and the existing CSRF
contract still apply; no request-supplied account ID is accepted. Missing 018
never partially saves a combined stage/portrait request. The UI can still save a
stage without an avatar when only 017 is ready.

Migration 018 is a manual, review-only CREATE TABLE proposal: Medium risk,
conditional on target/backup/ID/engine/CHECK preflight. It does not convert the
legacy account table. No SQL was executed. Account deletion removes optional
profile rows under the same account lock; missing optional tables are tolerated.
The MyISAM incompatibility in the local dump remains unresolved until a human
reviews/applies the LOCAL conversion and migrations. The isolated local instance
configuration and operator instructions live in ignored
`.local/native-dev/journey-db/`; no database service was initialized or started.

The profile appears inside achievements. Avatar/stage edits preserve choices on
failure, support cancellation, and restore focus to the visible destination.
First-time automatic onboarding defers to explicit quiz-history/lesson-road links.
Quiz history displays actual best/first scores and recorded attempt feedback;
no illustrative score is substituted for a missing real result. Existing quiz
attempt limits and scoring are unchanged. Reading trophies remain clearly linked
to website account trophies rather than merged with permanent stage awards.

The public courses endpoint is GET `/api/index.php/elearning/courses`. It supports
`q`, `page`, `school` (taqs/al7an/coptic) and `level` (a registered stage key).
Blank course queries list courses; lesson search still requires a query. Both
course discovery and lesson search support subject/stage filters, Arabic query
normalization and 20-item pagination. Course links preserve canonical course IDs.
No combined subject tab is added. Browsing or filtering never changes home stage.

Both existing PDO connection paths accept validated optional DB_PORT, defaulting
to 3306. The prepared isolated local acceptance environment uses 127.0.0.1:3308
and explicit environment precedence; it does not start Docker or auto-import SQL.

The integrated browser preview renders these production fragments and scripts
with public catalog data and simulated session-owned preferences. It intercepts
login/account PHP pages rather than executing production PHP or database secrets.
Real account authentication, email delivery, database transactions and concurrency
remain pending manual local setup. Temporary verification cases remain ignored.

## Release scope — 2026-10-24

The saved-lessons tab uses the reader saving endpoint merged into main in PR 165.
It requires the separately reviewed 016 social schema; unavailable storage shows
an honest retry state. No SQL is executed by deployment. Account personalization remains unavailable until a human applies
the reviewed 017/018 proposals after the documented engine/schema preflight.

## Approved catalog presentation — 2026-10-24

Courses use a responsive MDB card grid; lesson matches use illustrated horizontal
rows. Native radio controls select result type and subject, with a native stage
selector. Search cancellation, canonical destinations, pagination and Arabic
normalization are preserved. Explicit query filters never select a personal stage.

Public catalog metadata includes exact registry stage labels, subject keys and
existing image URLs. Dedicated course covers take priority, then the first
published lesson with configured/reviewed artwork, then the school image. Lesson
art uses its configured image before the exact-ID/name reviewed fallback. No
lesson body, quiz content, fabricated duration, rating or learner progress is
returned. Missing or broken images use a subject icon. Images are contained to
preserve complete illustrations. The browser accepts same-origin or the existing
HTTPS site/asset hosts for images and navigation.

The additional scoped CSS covers the illustrated header, image geometry,
responsive result grid, line clamping and radio states that MDB does not supply.
All spacing, forms, cards and theme surfaces reuse MDB and homepage tokens. This
is a local preview pending the user's final visual review; no SQL change is needed.

## Five-tab navigation and shared contact form — 2026-10-24

The user approved a visible اختباراتي tab alongside رحلتي، كل المناهج، إنجازاتي،
والمحفوظات. Current #home-quizzes and legacy #my-quizzes links select the quiz
panel, with the same existing results, attempts and feedback components. Native
RTL arrow/Home/End navigation includes all five tabs. The mobile bar keeps each
target at least 44px tall and fits the five labels at 320px.

The homepage now includes common/contact-us-form.php with eLearning-specific
introductory copy, reusing existing validation, CSRF hydration and submission.
No email was sent for verification. The isolated preview suppresses submission.
The news title starts hidden and follows the existing announcement container's
loading/content/hidden state; its sibling chatbot stays available. Shared form,
announcement-feed and email handler sources are unchanged.

The unfiltered catalog defaults to كل المراحل. Explicit level links retain their
requested filter; course counts show درس without منشور.

## Production follow-up — 2026-10-24

Live read-only inspection confirmed migration017/018 tables are present and
InnoDB, while the legacy BasicInfo account table remains MyISAM. The saving guard
therefore correctly disables stage/avatar persistence. An engine-only conversion
has been reviewed for a human operator after a consistent backup and maintenance
preflight; no DDL or data writes were executed by the agent.

Announcements now use the site's standard common/announcement.php include once,
immediately below the breadcrumb; the separate news heading/observer is removed.
Saved lessons use an MDB striped/hover table with subject-specific colors/icons,
exact stage labels where available, and accessible lesson links. Mobile moves
subject/stage metadata into the title cell instead of widening the page. Loading,
empty, error and pagination states retain their prior behavior. Success shows a
count rather than repeating the introductory description.

The user-approved station artwork is encoded as world-day-stations-v1.webp for
homepage/catalog decoration in both themes. Original course-road artwork remains
available for lesson-node overlays. The new file is within the existing narrow
pilot WebP packaging allowance. No new broad media rule is introduced.

A compact quiz design is an ignored local preview only, awaiting visual approval;
production quiz presentation, scoring, feedback and attempt limits are unchanged.

## Discovery, cabinet and motion follow-up — 2026-10-25

The user confirmed avatar saving works after their BasicInfo engine conversion.
No database writes or migrations are part of this follow-up.

Saved lessons accept optional `q`, `school` and `level` filters across all saved
published metadata before paging, using LessonCatalog's Arabic normalization and
stage registry. Unfiltered account callers keep their existing response shape.
The home UI resets paging and discards stale responses when filters change.

Quiz history adds opt-in `view=catalog`: the first published quiz reachable from
each published lesson, plus personal historical attempts. Unavailable entries
retain scores while redacting lesson metadata/links. Course deletion preserves
history. Unattempted scores are null; recorded zero stays zero. The compact result
retains owned-attempt feedback and existing attempt limits. Below 360px, attempted
state moves under the lesson title so the table fits without horizontal scrolling.

The achievement cabinet uses existing badge criteria and permanent stage awards.
Earned/upcoming labels and the next badge's existing requirement remain explicit.
Site reading trophies stay separate. MDB provides forms, cards, tables and
controls; scoped CSS supplies shelves/medals, theme tokens and short motion.
Reduced-motion rules disable movement. Old awards do not replay celebrations.

The lesson reader includes the standard announcement/Zico markup. Its launcher
clears the mobile completion bar and does not pulse while reading. The shared
loader initializes the existing widget; assistant behavior is unchanged. Local
template checks confirmed one launcher/panel with working open/close.

Review fixtures and checks stay in ignored `.local`, outside release inputs.
Production templates were reviewed with sample learner data at phone/tablet/
desktop widths in both themes. Reduced-motion CSS rules were inspected; OS-level
emulation was not used. Real DB integration and notification services are outside
this isolated preview. Final visual approval is required before publication.

### Compact quiz board and trophy progress revision

Quiz history now uses five registry-backed stage tabs and three subject columns.
On phones the columns scroll horizontally inside their labelled region; the page
itself does not widen. Recorded `MAX(passed)` determines passed/retry/new status;
current score thresholds are not used to reinterpret historical attempts. Stage
filtering precedes pagination. Generations discard old-stage responses, and
session expiry clears all personal board/archive/detail entries. Details scroll
into view and return focus to their original button. Available quizzes outside
the stage registry and unavailable attempts remain in a separate disclosure.

Badge filters select all/earned/upcoming. Progress uses existing badge metrics
and thresholds; weekly-goal progress shows current-week active days until earned,
then the permanent awarded goal. Unknown badge rules receive no invented ratio.
The expanded hybrid trophy catalog is a local design proposal, not an eligibility
change; see `elearning-delight-followups-plan.md` for proposed targets and scope.

### Approved neutral-level, hybrid-cabinet and sharing implementation

Primary learner labels now use المستوى الأول through الخامس. Registry/payload
`level_label` and `short_level_label` are additive; year labels, exact course
matching, permanent stage keys and actual course titles stay compatible. The
school-year mapping is an optional Journey disclosure. Profile settings move to
native `#home-profile` details in Journey; avatar shortcuts and edit save/cancel
return there. The saved-lessons tab is named دروسي, with its existing hash/IDs.

Authenticated `quiz_history?view=board` primes all five levels in one metadata
read, preserving first-page/next-offset state per level. Tab switching uses that
page-local DOM/cache. Horizontal tab revelation never scrolls the document.
Returning from a lesson refreshes results; no personal cache enters localStorage.
Refresh and pagination are serialized, and session expiry clears all entries.

Hybrid badges reuse the seven legacy records and add twelve definition codes in
review-only SQL019. Families group bronze/silver/gold with highest earned and next
available target; distinct quiz IDs determine quiz milestones. Capacity hides
unreachable higher quiz targets, while earned awards remain permanent. Subject
awards require an actual completed, non-empty course; exploration requires a
completed lesson in each subject. Undefined/inactive definitions cannot be newly
awarded, so application rollout before manual019 keeps existing progress working.
SQL019 was inspected as one additive INSERT IGNORE with twelve unique codes, no
DDL or updates/removals. It has not been executed or validated against a live DB.

Earned badges and stage awards can open a native dialog styled with MDB controls.
The learner previews a message before choosing WhatsApp, Copy or supported system
sharing. Messages contain an achievement name and public eLearning URL, without
learner name, account identifiers, grades or private profile links. No automatic
posting or share telemetry is introduced. Native dialog is a documented small
exception that provides modal focus/Escape behavior without another initializer.

Staff remains a separate local design preview with fictional records. Production
staff authorization, enrollment and reporting are unchanged. Its proposed flow
separates online course participation from teacher-controlled class admission;
academic reporting years remain distinct from curriculum levels. It does not
gate online quizzes or expose admission/rejection to online-only learners.
