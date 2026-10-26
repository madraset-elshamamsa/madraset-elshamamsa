# eLearning follow-ups — approved 2026-10-25

Last updated: 2026-10-25. Local implementation; awaiting final UI review.

Scope: saved-lesson discovery, a quiz overview with compact result details, the
eLearning achievement cabinet, the existing Zico widget on lesson readers, and
small accessible motion. The user approved this scope with PLAN_APPROVED.

## Implementation sequence

- [x] Saved lessons: extend LessonSocialService and PdoLessonSocialRepository with
  optional query, subject and stage filters; filter the whole saved collection
  before pagination using LessonCatalog's Arabic normalization and stage registry.
  Preserve the default response for existing account-page callers. Add labelled
  controls to Dashboard/learning-home.php and reset paging on filter changes.
- [x] Quiz overview: extend PdoQuizRepository and QuizHistoryService with an opt-in
  published-quiz catalog. Retain historical attempted quizzes, including unavailable
  entries, without revealing unpublished titles or question keys. Update
  get_quiz_history.php, quiz-history-panel.php and elearning-quiz-history.js to show
  rows with subject, attempted state and best score. Open one compact result at a
  time; retain owned-attempt feedback and pagination. A check means attempted only.
- [x] Cabinet: update gamification-panel.php, elearning-dashboard.js and the stage
  award renderer in elearning-home.js. Use existing badges/requirements and
  permanent stage awards, with clear earned/upcoming text and empty states.
- [x] Zico: include the existing shared announcement/widget on Lessons/reader.php,
  matching other site pages. Check there is exactly one widget and that it clears
  sidebar, quiz and mobile controls. Do not change assistant behavior.
- [x] Motion: scoped elearning-home.css transitions for panels and controls;
  a brief one-time achievement presentation, with prefers-reduced-motion disabling
  movement. No automatic replay celebrations on data refresh, timers, parallax,
  continuously moving reading content or animation dependencies.
- [x] Update index.php asset cache versions and feature documentation. Minimal
  custom CSS is reserved for cabinet shelves, subject/theme tokens and motion;
  forms, tables, cards, buttons and spacing use existing MDB components.

## Verification and review

Keep temporary checks and preview fixtures under ignored .local, outside release
inputs. Verify full-collection filtering and Arabic normalization, stale requests,
pagination, quiz privacy/null scores, existing service contracts and syntax. Run
the frontend build. Capture RTL mobile (including 320px), tablet and desktop in
both themes; inspect reduced motion and keyboard controls. Show final local UI
and screenshots to the user before publishing. No DB migration or production
write is part of this plan.

Risks: personal-data fetches must not retain stale authenticated content; search
must not filter only the loaded page; quiz metadata must preserve publication and
ownership checks; cabinet styling must remain readable in dark mode; floating
Zico must not obscure lesson controls. Small catalog metadata reads in PHP follow
the existing LessonCatalog approach and avoid DB-specific Arabic collation.

## Approved compact-board revision

The user approved five stage tabs, three subject columns, recorded pass/retry/new
status buttons and the retained detail view. The board filters full metadata
before paging. Unknown-stage or unavailable quizzes remain in an archive
disclosure; unavailable metadata stays redacted. Main navigation selects only its
own tabs, so nested stage keyboard navigation does not change the home view.

The user also approved earned/upcoming filters and truthful progress for existing
badge rules. GamificationPolicy projects current/target/unit using the same rule
thresholds; the service passes already-calculated stats. Earned progress remains
complete even if published curriculum changes. No eligibility rules or schema
were changed. A malformed saved-subject option was corrected and verified.

## Expanded trophy concept — subsequently approved

The user prefers a hybrid: standalone stage-completion trophies and upgradeable
medals for repeatable accomplishments. The ignored `/elearning/trophy-concepts/`
preview proposes bronze/silver/gold targets for distinct lessons (5/15/30),
distinct passed quizzes (1/3/5), distinct perfect quizzes (1/3/5), and consecutive
achieved weekly goals (4/8/12). It also proposes first-course subject badges and
a three-subject exploration badge. Optional cumulative-week encouragement is
separate from streaks. The hybrid catalog was subsequently approved and implemented
locally, except for the optional cumulative-week award.
Higher quiz tiers require enough published quizzes before activation. Existing
earned awards remain permanent; stage completion never requires perfect scores.

The concept uses [Duolingo's levelled achievements](https://blog.duolingo.com/achievement-badges/)
as a design reference. The additive definition proposal is
[migration 019](../../db_migrations/019_elearning_badge_levels.sql); it has not
been executed. Missing definitions safely skip new awards. Existing earned
awards remain available.

## Final approved revision

Quiz tabs now use short neutral level names with padded controls. A single
authenticated board response primes all five levels; switching levels uses
existing panels without page scrolling or another request. Refresh and pagination
are serialized, and authentication loss clears personal results.

Journey contains an expandable profile section, separate from the trophy cabinet.
The saved-lessons navigation label is `دروسي`. Medal families show the highest
earned tier and progress toward the next available tier. Earned trophies offer
WhatsApp, copy, and supported native sharing with public achievement text only.

The separately approved Staff draft is ignored local code at
`.local/native-dev/probe/staff-design-preview.php`, served at
`/elearning/staff-design-preview/`. Fictional class rosters and course submissions
demonstrate private teacher admission while online learning remains independent.
The draft remains preserved as a design reference. The user subsequently approved
the connected Staff implementation; see
[the course reports plan](elearning-course-reports-plan.md). Existing authorization
boundaries remain unchanged; private class admission is independent of learning.

A separate public Sites review demo was approved on 2026-10-25. Its sources live
under ignored `.local/elearning-review-site/`; it reuses exported public curriculum
metadata and UI with fictional browser-local state. It has no production API or
database connection. The offline feedback pack preserves screenshots and an
explicit allowlist of local preview sources, excluding sessions, logs, secrets and
verification cases. Neither demo files nor the feedback ZIP are release inputs.

Implementation and verification details are maintained in
[the learning journey documentation](elearning-learning-journey.md).
