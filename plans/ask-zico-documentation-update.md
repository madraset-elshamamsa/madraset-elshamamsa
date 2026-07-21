# Ask Zico Documentation Refresh Plan

## Summary

Create a two-layer documentation system:

- **Internal:** current “Ask Zico” maintenance guidance, with the older `agentic-chatbot` work preserved as clearly labeled historical records.
- **External:** an evidence-led launch case study that introduces the now-live product and routes readers into the existing nine technical deep dives.

No historical documents will be deleted; legacy URLs and cross-links remain valid.

## Internal Documentation

- Create `docs/Platform/ask-zico-overview.md` as the current technical entry point: product boundary, PHP → Worker flow, supported libraries/domains, retrieval/grounding contract, current deployment status, and links to the runbook and historical decisions.
- Create `docs/Platform/ask-zico-operations.md` as the maintainer runbook: local setup, caller roles, safe deployment sequence, eval workflow, observability/feedback triage, quota behavior, and links to the Worker README and security guide.
- Update `docs/Platform/ask-zico-security.md`, `docs/Platform/local-dev-setup.md`, and `workers/assistant/README.md` so their terminology, routes, credentials, evaluation commands, and rollout language match the launched Ask Zico system.
- Create `docs/features/ask-zico-history.md` as an index to the original architecture plan, implementation plan, AI Search diagnostic, Wa3zat eval, publication plan, and observability notes.
- Update the six `docs/features/agentic-chatbot-*.md` files plus `docs/features/assistant-observability.md` with an explicit historical/superseded status banner, a short “what remains authoritative” note, and a link to the current Ask Zico overview. Preserve their original decisions and evidence rather than rewriting history.

## External Portfolio

- Add `content/articles/ask-zico/00-launch-case-study.mdx` as the series entry point. It will explain the real product outcome, its Arabic citation-bound problem space, live architecture, launch timeline, evidence, constraints, and links to the nine detailed articles.
- Update `content/projects/ask-zico.mdx` to feature the launch case study and position the technical series as supporting depth.
- Refresh Articles 1–9 in `content/articles/ask-zico/`:
  - Replace “beta,” future-tense, and planned-only language with dated production reality where applicable.
  - Keep each article’s narrow technical purpose; do not collapse the series.
  - Mark experiment results, pricing, model/provider choices, and eval figures as dated snapshots rather than permanent claims.
  - Add contextual links back to the launch hub and forward to related deep dives.
- Add 3–5 redacted, purpose-specific images under `public/ask-zico/`: live chat/citations, source-card or safe fallback state, observability view, evaluation snapshot, and quota/cost-control evidence. The launch article uses the strongest set; UX, evaluation, observability, and economics articles reuse only the relevant evidence.

## Evidence and Safety Rules

- Use aggregate, dated metrics only; include the evaluation sample/definition beside every reported result.
- Redact visitor data, identifiers, raw prompts where sensitive, secrets, internal endpoints, provider credentials, and private dashboard details.
- Treat the AI Search rejection as a project-specific historical decision, not a universal Cloudflare product claim.
- Capture screenshots from the launched product and operating views only after a privacy review; use diagrams where a real screen would expose sensitive information.

## Verification

- Trace every current internal claim to the Worker source, configuration, current security guide, deployment history, or reproducible eval artifact.
- Check internal links, historical banners, and old cross-references so they resolve to the new current-doc entry points.
- Build the portfolio site and visually review desktop/mobile image placement, captions, and MDX rendering.
- Perform a final public-readiness pass: no secrets, identifiable traffic, unsupported performance claims, stale “private beta” wording, or obsolete model/pricing claims.

## Assumptions

- Ask Zico’s July 18–19, 2026 deployment/announcement is the launch baseline.
- The public series remains nine technical deep dives plus the new launch hub.
- Curated proof means redacted screenshots and aggregate evidence, not raw operational data or a public repository extraction.
