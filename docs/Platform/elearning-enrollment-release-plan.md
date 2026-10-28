# Course enrollment and learner/Staff refinement

## Coordinator workspace revision — 2026-10-27

`ARCHITECTURE_APPROVED`; final UI approved for release on 2026-10-28. The
separate preview search input was removed at review; the teacher dropdown stays.
Coordinators may
select an existing active teacher by name and inspect their actual assigned
classes and curriculum grants. This is a read-only, request-local report identity,
not a login/session switch. Each request revalidates coordinator authority and the
target teacher. Unsupported routes and writes reject the preview selector.
Changing or leaving preview clears private rows, details and pending responses.

Class setup, teacher assignments and historical reports have separate coordinator
sections. The searchable directory shows teacher names and both grant types;
changes require a named confirmation. Class access is explicit and independent
of curriculum access. Teacher report/history/question reads require an assigned
class that includes the requested curriculum, derive its academic year and reject
conflicting years. Coordinators retain their authorized broad historical reports.
Online curriculum enrollment and admission to a tracked class remain separate.

Saved eLearning lessons have one home at `/elearning/#home-saved`. My Account's
duplicate lessons tab is removed, old saved-lesson fragments/query links redirect,
and the starring toast targets the eLearning tab. No grades, saved lessons,
enrollments, permissions or schema are migrated or deleted. Existing role/grant
writes retain their CSRF, audit and session identity behavior.

Validation (2026-10-28): PHP/JS syntax, Vite build/manifest and the 11 existing
journey/gamification contracts pass. Ignored checks cover 51 preview/authorization
cases, gradebook aggregates, named account lookup before permission writes,
changed-input/session races, scope resets, pagination and legacy saved links.
Independent security review found no P0/P1 blockers within this scope. Local
browser review covers 320px and 390px phones, desktop RTL and both themes.
Production account-specific verification remains part of release testing.

New teacher activation resolves the account name before the confirmation; unknown
accounts and stale/changed form inputs never submit a permission write. The
existing audited POST path is reused. Local preview data and all new checks remain
ignored and outside release inputs. No live grants or database changes have been
performed. Course submission history remains course/year-wide after valid class
and course authorization, preserving the distinction from admission to a roster.

## Gradebook matrix revision — 2026-10-27

`PLAN_APPROVED`; final preview and publishing approval remain pending. The
**فصلي** default is a horizontally scrollable gradebook: students in rows, class
admission immediately after the sticky name, and a column for each available
lesson quiz. A lesson filter narrows the columns. Score cells retain the existing
attempt-history and saved-answer view.

Best score per student/quiz is the default; first score is selectable. Both use
the selected academic year. Student averages weight each attempted quiz equally,
not each attempt. Unattempted quizzes show **—**, are excluded from averages,
and remain visible in attempted/total coverage. A zero score is included. Lesson
averages include every matching enrolled student with an attempt, across all
pages, under the current name/admission/lesson filters. No comparison across
unrelated course or class scopes is introduced.

The `staff_enrollments` endpoint adds a read-only `view=gradebook` projection;
legacy report consumers remain compatible. Current course/class authorization,
snapshot reads, private-response reset rules, reversible admission and existing
quiz evidence routes remain authoritative. No migration, permissions change or
new write is required. Custom CSS is limited to the sticky RTL table name,
readable lesson-column widths and touch-sized score controls, which MDB's generic
table utilities do not supply.

Files: `StaffEnrollmentService.php`, `PdoStaffEnrollmentRepository.php`,
`staff_enrollments.php`, shared `Staff/staff-view.php`, Staff JavaScript/CSS,
both entry-point cache versions, and this document. Fictional multi-lesson
fixtures and verification probes stay ignored and outside release inputs.

Validation: ignored SQLite repository/service checks cover first/best scores,
zero/missing values, publication and historical redaction, both authorization
grants, filtering and full-population aggregates beyond 50 students. Ignored
client checks cover pagination, admission, correct quiz drilldown and private
session/focus/restoration races. Existing 11 journey/gamification contracts pass.
Browser checks cover 320px, 390px, tablet and desktop, RTL and both themes;
only the table scrolls horizontally. PHP/JS syntax and the production asset build
are checked locally. Production MySQL execution is not part of this local pass.
Independent review's historical-quiz regression was fixed and rechecked.

## Follow-up UX revision — 2026-10-26

`PLAN_APPROVED` for a local final preview; publishing awaits review of this
revision. The teacher tab is named **فصلي**, as explicitly requested.

- Default an unsaved journey to level one (`nursery`), preserving a saved level
  and explicit browsing URLs. Never infer prior completion.
- Replace reader header enrollment and repeated login/quiz prompts with one MDB
  invitation after lesson content: login for guests, join for nonmembers, hidden
  for members. Reader never offers leaving; authenticated lesson progress remains
  available independently of enrollment. Add join/leave to the current journey.
- Improve nested-tab spacing and create a third account tab **الدروس** alongside
  **مكتبتي** and **بياناتي**. Move saved-lesson hooks there, remove the external
  quiz shortcut and the eLearning profile's account-settings link.
- Embed an inert shared Staff view as a role-only **فصلي** home tab. Preserve
  `/elearning/Staff/` as a standalone entry. Show assigned course buttons and clear
  year/optional-lesson controls; auto-select the latest valid assigned year.
  Keep enrollment/admission permissions unchanged. Student results remain lazy
  until the tab is opened; missing assignments have explicit empty states.
- Clear private Staff data on account/session resets. Standalone focus and
  bfcache restoration revalidate permission scope, hiding old data immediately
  and queuing refresh during an in-flight admission write.

Files: `LearningJourneyService.php`; learner home/profile and reader templates;
homepage/enrollment/reader/Staff scripts and scoped styles; `myAccount.php`;
`Staff/index.php` and shared `Staff/staff-view.php`; asset versions and this doc.
No SQL, schema, role grants or new persistence operations are introduced.
Fixtures, mock account data, screenshots and new verification probes remain local
and excluded from release inputs.

Validation: PHP/JS syntax, Vite build and manifest, 11 existing journey and
gamification contracts, plus ignored level-default, reader invitation, enrollment,
guest-startup and Staff lifecycle/scope checks pass. Browser previews verify the
reader's single CTA and join-to-quiz flow, separate account panels, guest-only
level-one default, role-only Staff tab, and 390px/320px layouts. The Staff results
scroll horizontally without widening the page. Independent review's standalone
focus-restoration privacy finding was fixed and rechecked. Final UI review and
publishing remain pending.

Review refinements: name the Staff lesson selector **نتائج اختبار الدرس** so the
first/best score, attempt history and saved answers are discoverable. The local
reader fixture now supplies public star statistics; the production social GET
already returns counts for signed-out visitors (verified without credentials).
Saving a like still requires authentication. Match the invitation and completion
controls to the rendered lesson width with a resize observer, preserving each
interactive activity's existing width and readable typography. Desktop and phone
geometry checks confirm identical widths and horizontal offsets.

## Published enrollment release

> 2026-10-26 | ARCHITECTURE_APPROVED SQL_APPROVED | Approved for production release

Last checked: 2026-10-26. Enrollment, Staff scope/pagination/admission, session
identity/stale-response and level-preference regression probes pass locally.
PHP/JS syntax and the Vite production build pass. All applicable PR CI checks
passed for implementation commit `4d6941a`. On 2026-10-26 the user confirmed that
migration 020 was executed, accepted the final preview, and requested publishing.
The migration was run by the user, not by the application or agent.

Production smoke testing found an initial signed-out session reset could advance
the journey request generation before any journey existed, suppressing its first
public load. The follow-up preserves the initial generation when there is no
private journey to clear, while retaining stale-response rejection and resets
for hydrated accounts. The ignored guest startup regression failed before the
fix and passed afterward; the homepage script cache version was incremented.

## Approved behavior

Learners freely browse lessons. An explicit course join permits new recorded quiz
attempts; leaving a course preserves progress, saved lessons, earned achievements,
attempt history and lifetime attempt limits. Rejoining never resets those limits.
Changing a preferred level does not complete lessons or earn a stage trophy.

The existing learner navigation contains My Courses and searchable/filterable
saved lessons inside `دروسي`. Catalog controls reuse cached metadata responses
without stale results or page scrolling. The greeting uses the saved avatar and
the title `رحلة في أساسيات عالم الشمامسة`. Remove the requested quiz-count/helper
copy and the separate reading-trophies promotion. Actual reader links replace the
public prototype's sample lesson.

Staff primarily selects course, academic year and lesson. The table contains
student, class admission, and selected-lesson quiz results; it scrolls horizontally
on phones while preserving the student name. No invented Sunday class label is
introduced. Existing permission scope IDs remain authoritative; ambiguous multiple
class IDs must never be silently merged. Admit/remove affects class tracking, not
the learner's enrollment or access. Learners without submissions remain visible.

## Persistence contract

Migration 020 is review-only and human-executed. Add `el_course_enrollments`
(`user_id`, `course_id`, `active`, `enrolled_at`, `updated_at`), primary key
`(user_id,course_id)`, course/active/user index. Application dates are Cairo time.
Add `el_class_admission_state` (`roster_id`, `active`, `updated_at`, `actor_id`),
primary key `roster_id`. An absent state row preserves an existing roster entry
as admitted. Deactivation retains the roster row and its identity; reactivation
retains the same row. Existing roster revisions and Staff audit protect changes.
No existing table is dropped or altered.

The SQL proposal also explicitly backfills legacy memberships from recorded quiz
participation and linked annual rosters/course assignments, validating accounts
and courses. It does not infer membership from browsing or infer level completion.
The human reviews expected counts, actual schema, target and backup before use.
No seed/fake rows are deployed. No application bootstrap executes SQL.

## Integration and validation

Learner endpoint `enrollments`: authenticated GET own memberships (optionally one
course), CSRF-protected POST `course_id` and `action=join|leave`. Missing storage
returns a clear setup-unavailable state. Server-side quiz retrieval/submission
enforces active membership. Historical read-only results remain accessible.

Staff endpoint `staff_enrollments`: authenticated current course/class grants,
selected course/class/year/lesson, paginated enrolled learners and class admissions
with nullable results. The existing admission POST gains reversible state and
requires genuine course membership rather than a prior quiz submission. Preserve
the old coordinator tools and historical question evidence contracts.

Files: learner/Staff templates, scripts and styles; new enrollment services,
repositories and handlers; quiz, roster and report services/repositories; API
router; migration 020 and registry; these platform docs. Fake fixtures, prototype
exports, screenshots and temporary tests remain ignored outside release inputs.

Run meaningful ignored service/client tests for membership, leaving/rejoining,
attempt limits/idempotency, stale requests, authorization, admission rollback and
level preference changes. Verify PHP/JS syntax, existing contracts, Vite build,
and responsive RTL/light/dark UI at 320px, 390px, tablet and desktop. Review SQL
and security independently. Show the final real UI and hand off migration 020;
deploy only after the human migration and final UI review, then smoke-test live.

## Motion and private session behavior

The homepage uses existing palette tokens for banner, level-road and cabinet
gradients. Short panel arrivals, pointer hover lifts and a single current-level
halo add feedback without delaying interaction. All movement is restricted to
`prefers-reduced-motion: no-preference`; the existing reduced-motion override
disables transitions and animations. These scoped exceptions cover decoration
that MDB does not supply.

Session revalidation on restored pages and window focus clears account-specific
state and rejects stale private responses. Session responses use private,
no-store headers. Reader reset removes quiz content, progress indicators and
celebrations. A course membership denial on submission is HTTP 409, preserving a
valid login while requiring the quiz allowance to be refreshed. HTTP 401/403 still
invalidate private state for authentication/CSRF failures.
