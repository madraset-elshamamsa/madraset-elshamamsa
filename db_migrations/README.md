- raw DB dumps are not migrations
- migrations are reviewed manually
- SQL is never auto-executed by AI
- `content_foundation_proposal.sql` was manually installed by the user on production on 2026-10-26. Browser results show seven successful additive table creations, one marker insert, zero content items and zero editorial grants; Structure reports all new tables as InnoDB/utf8mb4 with only the marker populated. Preserve the unnumbered executed artifact and assign its durable migration identity at integration without rerunning it on production. Its historical review-only/not-installed header is superseded by [the dated installation record](../docs/Platform/content-management-design.md#current-environment-decision-and-next-manual-steps). On 2026-10-27, directly authorized isolated local checks passed 22 MySQL workflow assertions and 142 HTTP assertions across 41 requests, including revoke-first grant/session races; see [results and export-fidelity limits](../docs/Platform/content-management-design.md#authorized-isolated-mysql-execution-2026-10-27). Live phpMyAdmin definitions were compared with the proposal on 2026-10-27: the expected CMS keys, foreign keys, five checks and table options are present. The supplied export omits all five checks and four table option clauses; preserve it, but do not count it as a proven faithful recovery artifact. The approved local recovery run passed 153 assertions: all 84 tables/20,698 exported rows imported and the nine-table synthetic CMS snapshot recovered with matching normalized definitions and row digests. Supplied-backup fidelity failed: the whole export has fifteen table definitions missing options as well as the five missing CMS checks. A later full live-schema inspection found nineteen missing checks across those fifteen tables. On 2026-10-28, the separately approved schema-complete recovery package passed 340 assertions: 84 tables/20,698 rows, nineteen enforced checks and 33 validating foreign-key additions, with unchanged original INSERT bytes and no unexpected schema drift. The original export remains unchanged; the verified private package and provenance are ignored local artifacts. Different capture times limit current-live completeness claims; future routine exports need a verified structure-preserving process. Host HTTPS/browser/cache checks remain pending. Temporary test services are stopped; private scratch data/logs remain local and ignored. Keep `CONTENT_FOUNDATION_ENABLED` unset until the prerequisites and deployment decision are satisfied. Application rollback disables the feature and retains the new tables/history.
- `015_elearning_course_access.sql` is the review-only, additive course-report permission proposal. It creates one empty InnoDB table with a composite teacher/course key, inactive default, course-access index and non-cascading foreign keys to staff/course records. It grants no access and copies no class grants. Confirm actual 014 state, referenced types/engines, target database and restorable backup; stop if the table already exists. CREATE TABLE can implicitly commit, so use a clean session and inspect preflight separately. Roll application files back while retaining the additive table and audit history. See `docs/Platform/elearning-course-reports-plan.md` for statement classification and human gates. No SQL has been executed by the agent.
- `014_elearning_class_rosters.sql` proposes annual rosters, explicit staff authorization and audit history. It seeds only a readiness marker, never a coordinator. Verify 003/005/013 schema contracts and 009 status independently; use the offline `scripts/elearning-coordinator-proposal.php` only to generate a separately reviewed provisioning proposal. Human staging/application and backup checks are required; no SQL is run automatically.
- each migration needs purpose, rollback note, and date
- `006_elearning_curriculum_pilot.sql` is a generated review artifact. It keeps all pilot rows inactive and must not be executed as part of the pilot implementation.
- `009_elearning_gamification.sql` adds private weekly goals, learning-day snapshots, and milestone badges. It is review-only and must be applied manually before enabling the gamification UI. Number 008 is reserved for the separately planned curriculum batch 2 artifact.

## Personal learning journey — migration 017 (review only)

The proposed `017_elearning_learning_journey.sql` adds account-owned stage
preferences and permanent stage achievements. No SQL was executed by the agent.
See [the feature contract and SQL review](../docs/Platform/elearning-learning-journey.md).

Before manual application, confirm target environment, backup, canonical schema,
BasicInfo InnoDB/signed INT account IDs, CHECK support and existing-table shape.
The application tolerates missing journey tables while preserving browsing and
canonical lesson progress. Revert application code first for rollback; retain
award data. Table/data removal requires a separately reviewed plan.
### 018 — Optional learner portrait

`018_elearning_learner_avatar.sql` is a review-only additive proposal for
`el_learner_profiles`. Apply manually after 017 and the documented InnoDB/account
schema preflight. It stores an optional allowlisted portrait ID, separate from
existing account images. No existing rows are updated. Keep profile records when
rolling back application support; deletion requires separate review. See
[the journey contract](../docs/Platform/elearning-learning-journey.md).

## Lesson social prerequisite — migration 016

016_elearning_lesson_social.sql is the separately merged reader saving/share proposal.
It remains review-only; installation and verification are manual. See
docs/Platform/elearning-search-and-social.md.

## Hybrid trophy cabinet — migration 019 (review only, 2026-10-25)

`019_elearning_badge_levels.sql` proposes one medium-risk `INSERT IGNORE` for
0–12 new badge definitions. It requires migration 009's verified canonical schema.
It contains no DDL, existing-definition edits, earned-record edits, or backfill.
The original seven codes remain valid; bronze reuses `five_lessons`,
`first_quiz_pass`, `perfect_quiz`, and `four_week_streak`. Their silver/gold targets
are 15/30 lessons, 3/5 distinct passed quizzes, 3/5 distinct perfect quizzes,
and 8/12 consecutive met weekly goals. Standalone additions cover a first
non-empty completed course per subject and completing a lesson in all three subjects.

Before manual application, confirm the target database/environment, restorable
backup, utf8mb4 connection, schema, duplicate-code contents and expected row count.
Inspect database warnings after manual application: `INSERT IGNORE` can suppress
more than duplicate-key errors. No SQL has been executed by the agent.
Rollback application support first and retain definitions and permanent awards;
any removal/deactivation needs a separate reviewed proposal. Without 019, award
inserts select only existing active definitions, preserving normal progress writes.

API badge rows retain their existing fields and `progress: {current,target,unit}`.
They add `family_key` (`lessons`, `quiz_passes`, `perfect_quizzes`, `weekly_streak`,
or null), Arabic `family_label`, `tier` (`bronze`, `silver`, `gold`, or null),
`tier_rank` (1–3, standalone 0), and boolean `available`. Render one card per family
with its highest earned tier and next available unearned target; retain every
earned row. Unavailable locked higher quiz tiers are omitted until the reader's
published reachable quiz capacity meets their threshold. Earned tiers remain
visible even after quiz unpublication or definition deactivation. The five
separate stage awards are unchanged.

## Explicit enrollment and reversible admission — migration 020 (review only)

`020_elearning_course_enrollment.sql` requires human preflight and execution.
It adds `el_course_enrollments` and `el_class_admission_state` without altering or
deleting existing tables. Course membership is explicit; inactive membership
blocks new quiz attempts but preserves historical results, progress, saved lessons,
earned trophies and lifetime attempt limits. Teacher admission remains separate.

The proposed backfill grandfathers genuine existing quiz participants and linked
annual class/course rosters, validating accounts/courses. It never derives joins
or stage completion from browsing or a preferred level. Its dates are historical
evidence markers, not inferred explicit Join clicks. Reruns preserve inactive
memberships; inspect actual schema and warnings before retrying a partial run.

Preflight statements and count estimates are read-only/low risk; the two CREATE
statements are high-risk structural operations; the INSERT IGNORE is a medium-risk
write bounded by the reviewed historical candidate set. Confirm target, backup,
actual key types, engines, utf8mb4 and Cairo date conventions. Roll back application
support first and retain the additive state/history. No SQL has been executed by
the agent. See [the approved implementation plan](../docs/Platform/elearning-enrollment-release-plan.md).

## Account deletion cascades — migration 021 (review only, 2026-11-29)

When the account deletion handler removes a `BasicInfo` row, the proposed
foreign keys remove the corresponding favorites, legacy learning records,
lesson progress, quiz attempts, enrollments, and personal gamification data.
The proposal covers account-owned rows. Staff, roster, audit, and actor fields
require their own ownership and retention review. Sessions and the four
journey tables already handled in PHP are outside this migration.

### Preflight

- Run the [read-only preflight](021_account_data_cascade_preflight.sql)
  on the isolated restore and repeat the checks on the live database before
  any change. Confirm the intended database and inspect each live
  table definition, index, and relevant trigger. Confirm that `BasicInfo` uses
  InnoDB with a single-column signed `INT` primary key on `UserID`, as
  [previously observed on AwardSpace](../docs/Platform/content-management-design.md#current-environment-decision-and-next-manual-steps).
  Verify matching account column types, the child's ownership semantics, and
  the absence of conflicting inbound constraints or constraint-name collisions.
- Record exact row counts and require zero orphan rows for each selected
  table before adding foreign keys. If a table is absent,
  verify the feature's migration status and include the cascade in its future
  installation. Review any orphan rows against the cleanup baseline below.
  Keep foreign key checks enabled.
- Confirm the host can pause writes and has space for the old and rebuilt
  tables and indexes. Take a structure-and-data backup before production work
  and confirm it can be restored. Rehearse with the host's SQL mode and
  schema. Inspect any legacy columns or defaults that the rebuild could
  reject. MySQL cascades do not invoke child delete triggers.

### Existing orphan cleanup

The 2026-11-29 production preflight on AwardSpace database
`2169291_shamamsa` returned MySQL 8.0.32, enabled foreign-key checks, and
4,863 accounts. It found 27 rows without a matching account in 12 tables.
The other seven target tables had zero orphans. These are review baselines.

| Table | Engine | Observed rows | Orphans |
| --- | --- | ---: | ---: |
| `LikedAl7an` | MyISAM | 877 | 5 |
| `LikedArticles` | MyISAM | 871 | 1 |
| `LearntAl7an` | MyISAM | 6280 | 10 |
| `LearntCopticLessons` | MyISAM | 432 | 1 |
| `QuestionsAnswers` | MyISAM | 391 | 2 |
| `QuestionsAnswersFeb20192` | MyISAM | 354 | 2 |
| `el_user_progress` | InnoDB | 167 | 1 |
| `el_course_enrollments` | InnoDB | 9 | 1 |
| `el_gamification_preferences` | InnoDB | 4 | 1 |
| `el_learning_days` | InnoDB | 15 | 1 |
| `el_weekly_progress` | InnoDB | 19 | 1 |
| `el_user_badges` | InnoDB | 11 | 1 |

[The cleanup proposal](021_account_data_orphan_cleanup.sql) has 12 narrowly
scoped, high-risk `DELETE` statements. Each removes only rows in the named
child table whose account ID has no match in `BasicInfo`. Each `ROW_COUNT()`
statement is a low-risk read of the immediately preceding deletion count.
Inspect child delete triggers, inbound references, and related writes before
authorizing execution. Rehearse against a restored structure-and-data backup
and verify zero orphans and the expected per-table reduction. Review any
changes to the 19 orphan counts before production execution.

With writes paused, record fresh per-table totals, execute the MyISAM pairs
individually, and verify their counts. MyISAM changes take effect immediately
and can only be recovered from the tested backup. Run the InnoDB pairs in one
persistent session and transaction, and verify the counts before committing.
Use a persistent MySQL client for that transaction. Separate phpMyAdmin Go
requests do not guarantee the same connection. Record each deletion's warnings
and its immediate `ROW_COUNT()` result.
Roll back that transaction on an InnoDB mismatch. Treat any MyISAM mismatch as
a partial run and stop for recovery review. Confirm that the parent account
count is unchanged before proceeding to the cascade migration.

### Application, verification, and rollback

- The preflight statements are low-risk reads. Every `ALTER TABLE` in
  [021](021_account_data_cascade.sql) is high risk and can commit
  independently. A human reviews the concrete statements against the observed
  schema and runs them individually. Stop after any failure or unexpected
  warning and record which statements took effect.
- Before resuming writes, repeat preflight and verify InnoDB, matching row
  totals from the post-cleanup baseline, zero orphans, and the expected
  `ON DELETE CASCADE` constraint for
  each selected table. On the isolated restore, use two disposable accounts
  with representative data and confirm that deletion removes only the
  selected account and its rows. After an authorized production deployment,
  repeat the check through the website on a disposable account.
- For schema rollback, drop only constraints actually introduced by 021
  using separately reviewed statements. Keep successful InnoDB conversions
  unless a separate engine rollback is required. Dropping a constraint does
  not recover rows already deleted by a cascade. Use the tested backup for
  recovery of unintended losses and reconcile later writes and deletion
  requests before returning a restored database to service.
