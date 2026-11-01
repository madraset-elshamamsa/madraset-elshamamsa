# eLearning development and operations

> Last updated: 2026-11-01 | Status: Navigation to current workflows; commands retain their original prerequisites and approval boundaries

## Choose the owning repo first

| Change | Owning source | Start with |
| --- | --- | --- |
| Learner home, reader, account progress, quizzes or staff UI/API | Website repo | [Local development](../local-dev-setup.md), [contribution workflow](../contributor-workflows.md) |
| Teaching text, canonical interactive presentation, narration or lesson rendering | Content repo | [Content README](../../../../madraset-elshamamsa-content/README.md), [interactive lessons](../../../../madraset-elshamamsa-content/INTERACTIVE-LESSONS.md) |
| Lesson extraction/review/promotion/publication handoff | Content repo with website integration | [Pipeline](../elearning-content-pipeline.md), [lesson-pipeline skill](../ai/skills/elearning-lesson-pipeline.md) |
| CMS authoring behavior | Website CMS subsystem | [CMS design and current gates](../content-management-design.md) |
| Assistant runtime or ingestion | Ask Zico / consuming integration | [Website integration](../ask-zico-integration.md); preserve release pin and privacy boundary |
| Handbook presentation or selection | Handbook repo | Its README, `sources.json` and `docs/plans/handbook-roadmap.md` |

## Local work

Use the website's existing Docker-based setup when changing application behavior. Optional account, database and Worker requirements are documented in [local development](../local-dev-setup.md) and [secrets handling](../secrets-and-local-files.md). The handbook itself needs only Node and the sibling source clones.

For website frontend changes, the established asset check is `npm run build` inside `madraset-elshamamsa.com/`. For content changes, run the content repo's validation/build/tests and the applicable [eLearning checklist](../elearning-test-checklist.md). Choose checks for the actual slice; do not equate a successful asset build with real grading, authentication, database or teaching acceptance.

For a documentation-only update, run `npm run docs:sync` from the handbook repo and `npm run docs:build`. Inspect the relevant page, source links, Mermaid and search. No application/content tests were rerun merely to author this documentation.

## Acceptance and release

1. Identify exact behavior, source identity/version, affected lesson/account scope and environment.
2. Complete the relevant local checks and record their limits.
3. Obtain educator/media/Coptic acceptance where teaching changes.
4. Follow the reviewed database, publication and deployment processes for that exact slice.
5. Verify the target learner/staff flow and record evidence before updating the status ledger.

The [Phase 4 pilot runbook](../elearning-phase4-l2-taqs-pilot.md) is the entry point for current quiz classroom acceptance. It separates public tab/content release from durable graded import/activation and teacher acceptance. The [website CI/CD runbook](../ci-cd-runbook.md) governs website release; lesson publication has its own manifests and no-delete rules.

## Troubleshoot by boundary

| Symptom | Inspect first |
| --- | --- |
| Wrong lesson destination or missing catalog entry | Canonical identity, publication flag and library/reader routing |
| An activity differs from reviewed source | Canonical interactive HTML, postprocessing and output guard; do not patch both copies independently |
| Quiz unavailable or submission rejected | Session, CSRF, current published definition, attempt cap, submission identity and schema prerequisites |
| Staff cannot see a class or sees incorrect participation | Fresh staff/class-year grants, roster/account link, report scope and saved evidence |
| Avatar/stage save fails | Optional schema readiness and engine/transaction prerequisites recorded by the journey guidance |
| Search differs from Ask Zico or Algolia | Identify which catalog/index/corpus is involved; they are separate discovery paths |
| Handbook looks stale | Edit the authoritative source and sync again; generated imports are disposable |

Use private evidence for identity or grading incidents. Never reset attempts, change account ownership or expose private answer-key material to make a check pass. Historical commands in linked runbooks do not authorize replaying old migrations or upload inventories.

## Maintain the handbook

Update the [status ledger](implementation-status.md) with dated, scoped evidence when behavior changes. Update the [roadmap](roadmap.md) when a workstream is accepted or its dependency changes. Keep the Google planning source linked, with any later disagreements recorded as open decisions rather than silently overwritten.
