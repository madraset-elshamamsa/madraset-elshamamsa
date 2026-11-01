# eLearning roadmap

> Last updated: 2026-11-01 | Status: Consolidated open work; suggested sequencing for review, not new implementation or release approval

This roadmap joins the [Status and ToDo planning source](https://docs.google.com/document/d/132lO65KgzhPsHvo1QZTuZADSKdTDE79dflGcZ2YDKN0/edit) with repository evidence. Read [implementation status](implementation-status.md) first: many requests have partial or local implementations, so remaining work is often acceptance and integration rather than starting over.

## Workstreams and completion criteria

| ID | Workstream / remaining task | Dependencies | What would establish completion |
| --- | --- | --- | --- |
| EL-01 | Record lesson inventory and progress by subject, stage, narration and review status; continue reference research | Canonical lesson identities and reviewed source records | A maintained inventory with explicit gaps and teacher-reviewed coverage; no unsupported “all lessons” claim |
| EL-02 | Refine younger learners' Coptic/Taqs lesson flows, explanation and narration | Teaching review, media review, pattern selection | Observed learner/teacher acceptance for named lessons on ordinary phones |
| EL-03 | Define Al7an experiences by audience: children's video/gestures and adult video/hazzat | Recording rights/availability, canonical hymn links, teaching plan | Reviewed exemplar for each selected audience, with scoped publication evidence |
| EL-04 | Plan adult Coptic videos, word/sentence practice and adult Taqs deeper reference questions | Reference selection, existing writing/practice review | Agreed teaching flow and assessment boundaries; named acceptance examples |
| EL-05 | Complete learner quiz UX and expand reviewed quiz coverage gradually | Approved questions, private handoff, durable activation, attempt/history checks | Small classroom pilot accepted before five-quiz or whole-course expansion |
| EL-06 | Complete private staff UX, authorization, roster linking and useful reports | Actual schema/settings checks, coordinator and teacher roles | Teacher sees only assigned class years; reports distinguish unlinked/non-submitting learners; feedback recorded |
| EL-07 | Decide additional quiz formats | Learning objectives; current grading capability | Al7an kids/adults formats explicitly decided; child audio/picture single-choice reviewed; adult Coptic tolerance and adult Taqs reference questions specified before implementation |
| EL-08 | Finalize home, onboarding/login and progress experience | Real session/database acceptance; colleague feedback | Learners can find a course, choose a home stage, sign in and understand their own records without misleading enrollment language |
| EL-09 | Verify course/lesson search and saved/social behavior | Catalog routing, normalization, persistence prerequisites | Documented results for filters, empty/error/stale requests, canonical routes and account isolation |
| EL-10 | Validate trophies, goals and gamification meaning | Stable completion/attempt evidence and Cairo-day reconciliation | Rules are understandable; no fake scores, duplicate rewards or conflation of practice and official progress |
| EL-11 | Prepare announcement and discovery readiness | Selected lesson/quiz acceptance; intended public audience | Named release scope, operational readiness, tested lesson URLs, and verified Ask Zico/search/sitemap inclusion where required |
| EL-12 | Enable teacher-friendly authoring through the CMS direction | CMS gates, roles, versioning/recovery, source ownership decisions | A teacher can make a reviewed update with clear preview/publication status and recover from failure |
| EL-13 | Design reliable lesson/hymn synchronization, including SoundCloud | Canonical identity, source precedence, provider/media decisions | Contract for what syncs, when, retries/conflicts and manual recovery; scoped end-to-end evidence |
| EL-14 | Define book generation | Source fidelity, media/Coptic rules, print requirements | Reviewed generated sample and acceptance criteria; existing book-download links are not generation |
| EL-15 | Evaluate the six reusable lesson-pattern pilots | Local gallery, named lesson source, teaching/usability review | Each package meets reuse criteria; catalog presence alone is insufficient |

No delivery owner or date has been assigned by this documentation pass. The coordinator and maintainers should choose the next scoped slice, responsible person and acceptance environment before work starts.

## Suggested order

```mermaid
flowchart TD
    Evidence["Reconcile inventory and environment evidence"] --> Pilot["Accept small learner and staff quiz pilot"]
    Evidence --> UX["Accept home, search and motivation flows"]
    Pilot --> Expand["Expand reviewed lesson and quiz coverage"]
    UX --> Launch["Choose announcement scope and discovery checks"]
    Expand --> Launch
    CMS["CMS workflow and identity decisions"] --> Sync["Incremental synchronization and book generation"]
```

This is a recommendation for planning, not a newly committed priority order. Younger Coptic/Taqs remains the product's stated starting direction. Al7an, adult adaptations and reusable patterns can be explored in independent, reviewed slices.

## Planning-source traceability

The original planning source was read on 2026-11-01, tab `t.0`. Its stars and hourglasses are preserved as planning intent; they are not treated as verified release labels.

| Planning point | Destination |
| --- | --- |
| Research comparable lessons/platforms and record progress | EL-01, EL-15; [reference register](../elearning-pattern-references.md) |
| Start with younger Coptic/Taqs; age-specific explanation, games and narration | EL-02; [overview](overview.md) audience matrix |
| Children's Al7an videos/gestures; adults' video/hazzat | EL-03 |
| Adult Coptic videos; interactive adult Taqs illustrations/stations | EL-04 |
| Finalize student quiz experience and cover all lessons progressively | EL-05 |
| Simple private staff RBAC and staff experience | EL-06 |
| Al7an quiz formats marked TBD | EL-07; remains an open design decision |
| Children's audio/picture questions; adult Coptic completion/tolerance; adult reference-based Taqs questions | EL-07; distinguish desired formats from current graded single-choice support |
| Finalize home; enrollment/tracking; ask colleagues about login | EL-08; [glossary](../../../CONTEXT.md) distinguishes enrollment from registration |
| Test the search UI | EL-09 |
| Finalize meaningful trophies/gamification | EL-10 |
| Plan announcement and sync with Ask Zico, external search and sitemap | EL-11 |
| Colleague teachers update lessons | EL-12 |
| Add hymns from the Al7an library; sync lessons and SoundCloud | EL-13 |
| Book generation | EL-14 |
| Ongoing Ask Zico, search and sitemap synchronization | EL-11 initially; EL-13 for ongoing automation |

## Decisions still open

- Which local features and exact lesson/quiz set belong in the next public announcement?
- What are the Al7an assessment formats for children and adults?
- Which adult Coptic mistakes are acceptable, and which belong in ungraded practice?
- Which system owns identity and authoritative content during CMS transition, including recovery from sync conflicts?
- Does “book generation” mean curriculum books, lesson handouts, or both, and what media/Coptic fidelity is required?

The broader handbook backlog, including hosting and documentation for other pillars, lives in the handbook repo at `docs/plans/handbook-roadmap.md`.
