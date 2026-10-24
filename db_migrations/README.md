- raw DB dumps are not migrations
- migrations are reviewed manually
- SQL is never auto-executed by AI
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
