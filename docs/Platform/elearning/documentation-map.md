# eLearning documentation map

> Last updated: 2026-11-01 | Status: Consolidated reading order and source ownership

## Start with the current entry pages

Read [overview](overview.md), [architecture](architecture.md), [how it works](how-it-works.md), [implementation status](implementation-status.md), [roadmap](roadmap.md), [development and operations](development-and-operations.md), and [assets and references](assets-and-references.md). These pages explain the project and link to detailed contracts rather than duplicating every implementation note.

The [Design Library and lesson tracker](template-tracker.md) is the author-facing visual index for recipes, all catalog lessons, suggestions and experiment outcomes. Its dated evidence reconciles later P04/P05/P06 decisions.

## Where existing material belongs

| Existing source | Role in the handbook | Treatment |
| --- | --- | --- |
| [Google Status and ToDo](https://docs.google.com/document/d/132lO65KgzhPsHvo1QZTuZADSKdTDE79dflGcZ2YDKN0/edit) | Goals and roadmap input | Original unchanged; traceability in the roadmap; no status inferred from emoji |
| [Original platform plan](../../content/elearning-platform.md) | Historical product baseline | Keep its context and link forward; do not use its old backlog as a present-state checklist |
| P0 core/auth/reader/progress/dashboard plans under `docs/content/elearning-platform/` | Original implementation intentions | Deep historical references; compare with current source before using as a contract |
| [P1 quiz and class follow-up design](../../content/elearning-platform/P1-Lesson%20Quizzes%20and%20Class%20Follow-up.md) | Detailed assessment contract and phase history | Read section dates: pre-Phase-1 findings are explicitly historical |
| [Phase 3 rosters/reports](../elearning-phase3-rosters-and-reports.md) | Current staff/data contracts with evidence limits | Detailed reference; migration reports are not target verification |
| [Phase 4 L2 Taqs pilot](../elearning-phase4-l2-taqs-pilot.md) | Readiness, classroom acceptance and feedback | Current pilot entry; no classroom result manufactured by consolidation |
| [Journey](../elearning-learning-journey.md), [search/social](../elearning-search-and-social.md), [Coptic writing](../elearning-coptic-writing.md) | Local capability records | Link from status/roadmap; preserve pending database/publication gates |
| [Pattern catalog](../elearning-pattern-library.md), [pilot briefs](../elearning-pattern-pilots.md), [reference research](../elearning-pattern-references.md) | Lesson design and reuse | Separate existing examples, local gallery and proposed patterns |
| [Pipeline](../elearning-content-pipeline.md), content-repo README and interactive lesson contract | Authoring/publication source of truth | Keep near owning tooling; summarize workflow and link to exact contract |
| [Acceptance checklist](../elearning-test-checklist.md) | Detailed verification recipes and dated records | Preserve existing checkboxes/results; this task does not mark them complete |
| Activity records and revision-specific release inventories | Per-lesson teaching/media/release evidence | Link when relevant; retain history outside primary navigation |
| [CMS design](../content-management-design.md) | Separate authoring subsystem and integration direction | Cross-link from eLearning; retain gated implementation status |
| [eLearning glossary](../../../CONTEXT.md) | Domain terminology | Reuse existing definitions; no second conflicting glossary |

## Ownership and editing

The website repo owns these eLearning entry pages because it owns the product runtime. The content repo owns its publishing/tooling guidance; Ask Zico owns its runtime and ingestion contracts. The handbook repo owns shared cross-project guides, navigation, theme, selection and the handbook improvement backlog.

When code or teaching contracts change, update the owning detailed reference and the affected entry/status/roadmap pages in the same review. Then sync and build the handbook. Imported pages are disposable, never the place to fix the source.

## Consolidation decisions and remaining gaps

- This milestone introduces a clear reading order without deleting original plans or rewriting dated approvals.
- Existing guidance is selectively imported under grouped references. Historical plans remain accessible through source links rather than competing with current entry pages in search.
- The status ledger is a source-based snapshot, not a live audit. Missing target evidence remains visible.
- Small source changes should not cause every overview to repeat the same procedure; link to its owner instead.
- Owners, recurring review cadence, controlled screenshots and automatic freshness checks remain handbook tasks. See `docs/plans/handbook-roadmap.md` in the handbook repo.

If the Google planning source and a later implementation differ, record which claim differs and what decision/evidence is needed. Do not silently update the external document or assume that newer prose proves a live rollout.
