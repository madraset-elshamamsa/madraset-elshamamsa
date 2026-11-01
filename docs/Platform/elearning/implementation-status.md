# eLearning implementation status

> Last updated: 2026-11-01 | Status: Consolidated evidence ledger; no production or database checks performed for this documentation milestone

Read each row as a scoped evidence statement. This page reconciles the planning document, newer implementation records and selected code inspection. It does not upgrade historical test results or user reports into fresh verification.

## Reading the status

**Proposed** means a direction or design exists. **Implemented locally** means code/presentation exists with scoped local evidence. **Reported released** means a release or human report is recorded. **Verified in target** requires dated evidence for that exact environment and flow. These states are not interchangeable; different parts of a capability can be at different states.

The evidence dates below are dates in source records, not today's verification date. No real learner, teacher, database or production endpoint was exercised for this consolidation.

## Capability ledger

| Capability | Evidence and date | Present state / next acceptance |
| --- | --- | --- |
| Core catalog, reader and explicit progress | Current API/router and reader source inspected 2026-11-01; [pipeline](../elearning-content-pipeline.md) records earlier deliveries | Source implementation exists; this pass does not certify current production catalog or completion writes |
| Interactive lessons | [Conversation](../elearning-conversation-activity.md) says published and verified 2026-09-11; [Letters pipeline record](../elearning-content-pipeline.md) records lesson 1003 publication | Lesson-specific release evidence; do not generalize to every activity or later revision |
| Learning home, saved stage and gamification integration | [Journey](../elearning-learning-journey.md), 2026-10-23 and 2026-10-24 additions | Local implementation; real account/database/concurrency and visual acceptance pending |
| Optional avatars and account onboarding | Journey record, 2026-10-24 additions | Local preview includes simulated session-owned preferences; optional schema/engine acceptance pending |
| Lesson/course search and saved lessons | [Search/social](../elearning-search-and-social.md), 2026-10-22; later journey discovery notes | Local implementation evidence; persistence migration and target verification pending |
| Quiz submission, evidence and learner history | [Quiz design](../../content/elearning-platform/P1-Lesson%20Quizzes%20and%20Class%20Follow-up.md) reports Phases 1–3 merged, 2026-10-20; current QuizService inspected 2026-11-01 | Server-side implementation exists; published definitions, real schema and learner flow require target checks |
| Staff authorization, annual rosters and reports | [Phase 3](../elearning-phase3-rosters-and-reports.md), 2026-10-20 | Merge recorded; migration completion user-reported; fresh live authorization, linking and report acceptance pending |
| L2 Taqs classroom quiz pilot | [Phase 4 evidence table](../elearning-phase4-l2-taqs-pilot.md), 2026-10-20 | Preparation approved; classroom launch pending. Question drafts are not approved/published quizzes |
| Incense quiz release | Phase 4 records website/content release evidence and coordinator approval | Public tab/content release is reported; durable graded database import/activation and teacher acceptance are unverified |
| Coptic sentence writing | [Writing guidance](../elearning-coptic-writing.md), 2026-10-23 | Local implementation, not published; expanded tolerance or adult graded answers are not established |
| Pattern library and reuse pilots | [Design Library](template-tracker.md), consolidated 2026-11-01 from activity records and referenced chats | P04 builder release reported; P05 writing approved locally with deployment held for missing recordings; P06 local wording review pending. The tracker covers 191 dated catalog rows and clearly separates proposals |
| Liturgical Books lesson | [Activity record](../elearning-liturgical-books-activity.md) records teaching/media and release approvals, 2026-10-15 | Approval is documented; approval alone is not production success. Later portrait replacement has its own [release record](../elearning-liturgical-books-portrait-release.md) |
| CMS-assisted lesson authoring | [CMS design](../content-management-design.md), 2026-10-28 | Gated local workflow/recovery/Apache evidence; backend disabled by default and host acceptance pending |
| Automatic discovery/media/book synchronization | [Product planning source](https://docs.google.com/document/d/132lO65KgzhPsHvo1QZTuZADSKdTDE79dflGcZ2YDKN0/edit), read 2026-11-01 | Requested direction; no single verified end-to-end automation established by this review |

## Apparent contradictions and how to read them

- The original platform backlog lists capabilities as future work that newer records implement locally. Use this ledger and the linked newer contracts for present state; retain the original backlog as historical intent.
- The quiz design contains a section explicitly titled “Repository state before Phase 1.” Its old scaffold limitations are a baseline, not the current implementation. The later phase records and current service take precedence for current behavior.
- The original six briefs were proposals. Later evidence advances individual scopes: P04 released, P05 approved/held and P06 local. These do not establish new graded formats or broad cross-lesson reuse.
- “Tested with a fixture,” “merged,” “upload approved,” and “migration completed according to a user report” answer different questions. Record each without collapsing them into “done.”

## Next evidence to collect

Use the [Phase 4 runbook](../elearning-phase4-l2-taqs-pilot.md) and [existing acceptance checklist](../elearning-test-checklist.md) for exact prerequisites and scenarios. The [roadmap](roadmap.md) groups the remaining product work; it does not authorize the checks' operational side effects.

When updating this ledger, record capability, environment, source/commit or version, date, evidence reference and remaining limitations. Human acceptance needs an actual human result. Assign owners through team review rather than inventing them here.
