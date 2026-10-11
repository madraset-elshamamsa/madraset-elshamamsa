# P1: Progress and Gamification V1

## Goal

Encourage children and teens to build a steady learning habit through private
weekly goals, forgiving weekly streaks, visible course progress, and milestone
badges. The experience remains calm, Arabic-first, and appropriate for church
education.

## Learner Experience

- The default target is three learning days in each Saturday–Friday week.
- Completing at least one unique lesson on a Cairo calendar date makes that an
  active learning day. The approved quiz extension also counts a recorded quiz
  submission, regardless of score. More lessons or quiz submissions on the same
  date do not inflate the weekly-day count. Quiz submission alone does not mark
  a lesson complete or increase course completion.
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

Quiz badges recognize a qualifying result on any allowed attempt, including a
perfect score after feedback. A learner's first score remains visible in teacher
follow-up, but is not an official school grade. See the
[lesson quiz and class follow-up design](P1-Lesson%20Quizzes%20and%20Class%20Follow-up.md).

Phase 2 implements quiz learning-day reconciliation locally. It combines canonical
lesson completion and recorded quiz timestamps before inserting learning days.
The unique `(user_id, activity_date)` key counts each Cairo date once across lessons
and quizzes, regardless of score. Replaying a submission on a later date does not
create activity on that later date. Recorded quiz activity survives quiz retraction.
This implementation record does not confirm deployed behavior or migration status.

New quiz attempts explicitly store Cairo wall time in `created_at`, matching the
lesson completion convention. Legacy attempts used the database default timestamp;
their actual timezone must be confirmed during human preflight before rollout.
History serializes these Cairo timestamps with their date-specific UTC offset.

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
