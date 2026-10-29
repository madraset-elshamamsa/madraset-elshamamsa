# Phase 3 CMS handoff

> Last updated: 2026-10-29 | Status: Phase 2 exit verified; Phase 3 implementation plan and approval required

## Start here

Read [AGENTS.md](../../AGENTS.md), [AI environment guidance](devex-ai-environment.md), the [content management design](content-management-design.md) and [hosted access runbook](cms-hosted-access-runbook.md). The design's October 29 closeout supersedes its earlier pending/preparation checkpoints. Private ignored test/backup files are historical operational evidence, not dependencies for a new contributor.

Phase 2 implemented the native PHP content backend: semantic JSON in MySQL, immutable revisions, draft/review/approval/publication transitions, website-account authorization, audit and durable pending Git/Algolia/Ask Zico destination work. Production uses PHP 8.4.27 and MySQL 8.0.32. Hosted API propagation, real administrator access, private cache/cookie behavior and flag recovery are verified. There are no production CMS items and no editor UI or delivery runner. Public content still comes from existing legacy readers.

Production configuration baseline is commit `201ac9ff9c4764f14ef8bd7e86360cc287ba3390`, successful deploy `40916830550`. UserID 1 is the intended initial administrator. Do not provision another account or replay bootstrap SQL. The runbook records the original grant's retrospective audit repair and the explicit limits of the historical recovery package.

## Intended Phase 3 result

Build staged authoring and preview for one article and one aligned hymn using developer-maintained templates/design blocks and the existing design system. Editors use website credentials. Preserve semantic content independently of styling, existing IDs, URLs, anchors, metadata, multilingual alignment, media and links. Use MDB components/utilities first; document each necessary custom CSS exception. Publishing in the backend is not permission to switch public readers or start external delivery.

| Pilot | Identity | Reconciliation needed |
| --- | --- | --- |
| Article `ElTariqElDa5ely` | Existing sermon ID 47; `articles/wa3zat/ElTariqElDa5ely.php` | Compare legacy DB/reader, Markdown and exports; preserve sections, anchors, links/media and resolve author/category metadata meanings |
| Hymn `OsanaAnagil` | Existing `La7nID` 40; `al7an/php/Osbo3ElAlam/OsanaAnagil.php` | Reconcile Arabic, Coptic, pronunciation/translations and aligned passages; MDX lacks Coptic present in another source; human approval required |

Never substitute synthetic Coptic proof fixtures for reviewed real text. Preserve meaningful Unicode and combining marks exactly. Do not silently choose a winner among conflicting sources. A longer hymn exercising more than ten passages can be selected separately with the maintainer if needed; it is not an automatic migration expansion.

## First implementation slice to plan

1. Inspect the current PHP contracts and frontend entry/build conventions. Reconfirm pilot source differences without making production writes. Document exact source reconciliation questions for the maintainer.
2. Propose the smallest authenticated editor shell and staged preview slice, naming exact files and preview authorization boundaries. An article-first slice followed by aligned hymn editing is a reasonable sequence; confirm it in the plan.
3. Reuse server-side role/CSRF/version guards and revision contracts. Expose conflicts and validation errors clearly; never overwrite a newer revision silently. Previews must remain private/no-store and must not make unpublished material available through public endpoints/assets.
4. Preview through real site body/outline components with scoped adapters as needed, preserving page identity and compatibility consumers. Separate preview routing from any later public cohort switch.
5. Validate reviewed Arabic/Coptic/media/anchor round trips, roles, draft conflicts, preview access/cache and public-reader continuity. Keep new agent-created verification fixtures ignored unless explicitly requested as deliverables. Existing repository tests remain intact.
6. Obtain source/content acceptance for the two staged pilots and record remaining gaps before declaring Phase 3 complete. Production writes/deployments need an explicitly approved scope and a fresh complete backup; use isolated local fixtures for mutation/race checks.

The first plan must list exact proposed files, risks, side effects and unanswered decisions before edits. A structural/preview configuration change needs the appropriate architecture approval under AGENTS.md. The prior Phase 2 keywords are not blanket authorization for Phase 3 implementation, SQL or public release.

## Ownership and likely areas to inspect

- Backend: `madraset-elshamamsa.com/php/content/`; API: `madraset-elshamamsa.com/api/endpoints/content/` and the existing API router. Inspect actual interfaces before adding endpoints.
- Proposed authenticated UI boundary: `madraset-elshamamsa.com/manage/content/`, with lazy-loaded assets under the existing frontend workflow. These are planning locations, not an approved file list.
- Article reader integration candidates: `articles/wa3zat/wa3zaGeneration/wa3za-body.php`, `wa3za-outline.php`, `wa3za-scripts.php`.
- Hymn reader candidate: `al7an/la7nGeneration/la7n-text-only.php`; later shared lesson consumer: `elearning/hymn-lesson-content.php`.
- Consume existing session/CSRF/DB helpers through their interfaces; shared authentication changes are not assumed necessary.
- Read the guidance in sibling `madraset-elshamamsa-content` and `ask-zico` before any cross-repository changes. Phase 3 does not require implementing their delivery consumers.

## Hard boundaries

Legacy public readers and writers remain owners until a separately approved per-item switch. No valid production content POST, grant/revocation, SQL migration/restore, index regeneration, delivery runner, paid service or broad source rewrite is authorized by this handoff. Retain audit/revision history through recovery. Never restore a whole production DB over newer learner/session data.

A shared hymn withdrawal must never make dependent lesson bodies unavailable without the user's explicit approval for affected lessons. No withdrawal transition exists in the Phase 2 module; ordinary publishing grants do not authorize introducing a cascade.

Phase 4 owns reliable scheduled delivery and retries for Git/Markdown, Algolia and Ask Zico. Phase 5 owns the controlled public pilot. Search/cost experiments (MySQL full text, Arabic fuzzy matching, optional database vectors, direct PHP-to-Gemini) belong to Phase 7 and must be measured against host capability, quality and price. RAG sources remain website content only; document/PDF parsing is outside this scope. Digital-first eLearning and print export are later work.

Keep costs near the existing AwardSpace website+DB hosting and optional Workers baseline; do not introduce per-editor fees or a paid service silently. Managed solutions are preferred unless a VM's benefits are justified.

## Chat and worktree guidance

Use a fresh chat/worktree from current main for Phase 3 after the maintainer chooses that arrangement. Keep this chat as the coordination/history reference and this committed handoff as the implementation context. Do not copy private exports, tokens, cookies or credentials into the new chat/worktree. Ignored local runtime files will not automatically follow a worktree.

The new chat should start by reading these documents and producing the scoped Phase 3 plan, then wait for its applicable approval keyword. Use bounded subagents only when authorized or required by applicable guidance, with one owner per shared file. Reviews should report concrete findings and evidence. No new chat has been created by preparing this document.