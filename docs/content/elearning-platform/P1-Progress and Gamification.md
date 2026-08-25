# P1: Progress and Gamification V1

## Goal

Encourage children and teens to build a steady learning habit through private
weekly goals, forgiving weekly streaks, visible course progress, and milestone
badges. The experience remains calm, Arabic-first, and appropriate for church
education.

## Learner Experience

- The default target is three learning days in each Saturday–Friday week.
- Completing at least one unique lesson on a Cairo calendar date makes that an
  active learning day. More lessons on the same date improve course progress
  without inflating the weekly-day count.
- Learners may choose a target from one to seven days. The latest change takes
  effect on the next Saturday strictly after the request.
- The current streak counts consecutive successful weeks. It remains visible
  while the current week is still open, increments when the current target is
  met, and resets only after an unsuccessful week closes.
- The best streak and all earned badges are permanent.
- Weekly progress, target settings, streaks, and achievements appear on the
  existing e-learning dashboard. Lesson and quiz actions may show a small,
  accessible celebration when they unlock an achievement.
- V1 has no XP, public rankings, virtual currency, group challenges,
  notifications, certificates, streak freezes, or collectible artwork.

## Initial Badges

| Code | Arabic name | Requirement |
| --- | --- | --- |
| `first_lesson` | أول خطوة | Complete the first lesson |
| `five_lessons` | بداية قوية | Complete five lessons |
| `weekly_goal` | أسبوع ناجح | Meet the weekly target once |
| `four_week_streak` | ثابت في التعلّم | Meet the target for four consecutive weeks |
| `first_quiz_pass` | مستكشف المعرفة | Pass the first quiz |
| `perfect_quiz` | إجابة كاملة | Score 100% on a quiz |
| `first_course` | أكملت الكورس | Complete every currently published lesson in one course |

Empty or unpublished courses cannot award completion. A badge is never revoked
if curriculum content changes later.

## Architecture

The current progress and quiz tables remain canonical. A focused PHP
`GamificationService` derives and reconciles motivation state after lesson and
quiz writes and during authenticated dashboard loading.

Migration `009_elearning_gamification.sql` adds:

- learner target preferences, including a pending target and effective date;
- one unique learning-day row per user and Cairo date;
- weekly target snapshots and achievement state;
- stable Arabic badge definitions; and
- an idempotent learner-badge award ledger.

The dashboard JSON gains a `gamification` object. Successful completion and quiz
responses gain `new_badges` and refreshed habit data without changing existing
fields. A new authenticated, CSRF-protected endpoint accepts
`{"target_days": 1..7}` and schedules the target for the next Saturday.

Canonical progress or quiz writes commit before gamification evaluation. If the
evaluator fails, the action remains successful, the failure is logged, and the
next dashboard load reconciles the missing derived records.

## Verification

- Policy tests cover Cairo dates, Saturday boundaries, goal changes, same-day
  deduplication, streak continuation/reset, badge thresholds, and published
  course completion.
- API tests cover authentication, CSRF, target validation, compatible JSON,
  duplicate requests, and evaluator failure.
- Frontend checks cover a new learner at `0/3`, three distinct active days,
  accessible celebrations, RTL/mobile layout, keyboard operation, and reduced
  motion.
- PHP lint, Node tests, and `npm run build` must pass.

## Operational Boundaries

The platform is unreleased and has no learner progress, so there is no backfill.
The SQL migration is a review-only artifact and must never be executed
automatically.
