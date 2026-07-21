# Agentic Chatbot Publication Plan

  Last updated: 2026-06-29 | Status: Draft

## Summary

Publish the assistant work as a practical, evidence-backed technical case study
after v1 is integrated into the website and the launch evidence is ready.

The recommended posture is publish-after-completion: prepare the material while
building, but publish the full series only when v1 has a working website
integration, screenshots or demo clips, current eval evidence, and current cost
evidence.

The useful contribution is not a generic chatbot template. It is the applied
engineering around Arabic and Egyptian-dialect retrieval, stable chunk identity,
original-text hydration, semantic-domain routing, eval-first backend selection,
conservative citation-bound answers for religious education content, UX rollout,
observability, and economics.

## Publication Strategy

Use the portfolio website as the canonical home for the full technical series,
and use LinkedIn for distribution and launch storytelling.

Recommended public materials after v1 is done:

- A 9-part technical article series for engineers and builders.
- Short LinkedIn posts that summarize each article and link back to the
  canonical version.
- A final LinkedIn launch post after v1 is integrated into the website.
- Short sanitized snippets that explain the architecture without exposing
  production configuration, private corpus data, or site-specific operational
  assumptions.

Publishing channels:

- Portfolio site: publish the full articles under
  `C:\Users\Yoga\projects\portfolio-website`. This should be the durable source
  of truth for diagrams, screenshots, code snippets, cost tables, and future
  corrections.
- LinkedIn articles or posts: use as shorter distribution pieces. Each should
  carry one clear lesson and link to the full portfolio article.
- GitHub or public repo: defer until reusable scripts are separated and
  sanitized.

Defer a reusable open-source package until after v1 if the ingestion, eval, and
retrieval scripts become cleanly separable from this repository.

## Open Source Guidance

Do not open-source the full chatbot stack for v1.

Good candidates for sanitized snippets:

- Arabic search normalization.
- Public chunk schema shape with `text`, `search_text`, `doc_id`, `chunk_id`,
  `semanticDomain`, and citation metadata.
- Eval result format and scoring shape.
- Semantic-domain routing sketch.
- Controlled hybrid retrieval pseudocode.
- Prompt/context compaction examples, using fabricated content.
- Budget-gating and fallback flow diagrams without production thresholds if
  those thresholds are still changing.
- Citation validation and weak-retrieval checks.
- Small excerpts from ingestion, retrieval, or eval scripts after removing
  project-specific paths and content assumptions.

Do not publish yet:

- Worker configuration, bindings, tokens, environment variable names that expose
  deployment shape, or private infrastructure details.
- Generated corpus files, KV bulk files, Vectorize upload payloads, raw private
  beta traces, or source content extracts.
- Site-specific scripts that still assume internal paths, legacy data shapes, or
  deployment conventions.
- Any content that could imply the assistant is an authoritative religious
  source without the citation and refusal constraints.

If a public repo is created later, it should be a small reusable extraction/eval
toolkit or reference implementation, not a mirror of this production assistant.

## Article Series

### 1. Idea, Demo, Architecture, And Website Integration

Explain what was built and why it exists:

- Arabic-first public guide for the school website.
- Public-only content and citation-bound answers.
- Conservative refusal for unsupported rites, fast dates, hymn timing, and other
  liturgical or sacramental claims.
- Why the assistant starts as a private beta instead of replacing the existing
  menu chatbot.
- v1 demo, screenshots, and where the assistant is integrated in the website.
- High-level architecture: website UI, Cloudflare Worker, retrieval stack,
  OpenRouter answer generation, feedback, and eval loop.

Use the architecture diagram and phased rollout from
`docs/features/agentic-chatbot-architecture.md` as the internal source.

### 2. Design Alternatives And Choices

Explain the major choices and rejected alternatives:

- LLM/provider strategy: OpenRouter first, model configurability, reasoning
  controls, and why model choice must be eval-driven.
- Reranking strategy: direct vector retrieval is not enough; the production
  shape uses controlled fusion, deterministic signals, and hydration by stable
  IDs.
- Cloudflare stack: Worker, Vectorize, KV, D1, and why PHP should not own model
  or retrieval calls.
- Why not use Cloudflare AI Search directly: summarize the postmortem evidence,
  including opaque IDs, weak keyword behavior, empty results, and managed
  re-chunking conflicts.
- Semantic domains: why internal routing labels such as `bible`, `taqs`,
  `al7an`, `saints`, and `ta3lim` are better than forcing user-facing filters.
- Tradeoff framing: this is a controlled workflow-first RAG system, not a
  free-form multi-agent assistant.

Use `docs/features/agentic-chatbot-ai-search-postmortem.md` and
`docs/features/assistant-semantic-domain-taxonomy.md` as internal sources.

### 3. Ingestion Pipeline

Explain the corpus design and scripts:

- Keep `text` as original readable Arabic, with Coptic and transliterated terms
  preserved.
- Use `search_text` only for normalized retrieval and embeddings.
- Preserve stable `doc_id` and `chunk_id` for citations, hydration, feedback,
  and debugging.
- Treat chunking as product work, not just preprocessing.
- Show the scripts and generated artifacts at a high level: source parsing,
  JSONL generation, chunk lookup output, lexical shard preparation, and manual
  sample inspection.
- Discuss Arabic challenges: tashkeel, spelling variants, alef/ya/ta marbuta
  normalization, Coptic/transliteration preservation, and avoiding page chrome
  pollution.

Include a small sanitized schema snippet and one fabricated example record.

### 4. Retrieval Pipeline

Explain the implemented retrieval shape and scripts:

- Direct Vectorize retrieval with vector IDs equal to stable `chunk_id` values.
- Lean lexical shards for exact Arabic titles, Coptic, transliterated terms, and
  liturgical vocabulary.
- Semantic-domain routing across internal domains.
- Fusion, reranking, and lookup-store hydration from original text.
- Why retrieval can stay broad while answer generation uses a smaller compact
  context.
- Which scripts prepare embeddings, KV bulk records, and retrieval eval inputs.

Use `docs/features/assistant-semantic-domain-taxonomy.md`, the Worker retrieval
code, and the implementation plan as internal references.

### 5. Grounded Answer Generation And Guardrails

Explain how retrieved evidence becomes an answer:

- Prompt contract: answer only from provided chunks, cite sources, and refuse or
  hand off when evidence is weak.
- Religious/liturgical safety: unsupported claims about rites, fasts, hymn
  timing, and sacraments should fail closed.
- Citation validation: the model chooses evidence IDs, and the server maps them
  back to real chunk IDs and URLs.
- Compact answer context: retrieve broadly, answer narrowly, send short
  evidence IDs, omit URLs from the model prompt, and trim query-focused
  excerpts.
- Reasoning and output-token controls should be configurable and measured
  against answer quality.

Use sanitized snippets only; do not publish production prompts verbatim if they
contain site-specific policy details that should remain internal.

### 6. Evaluation

Explain the evaluation loop:

- Manual Arabic evals before public exposure.
- Retrieval metrics such as expected source in top 5, rank 1, and invariant
  failures.
- Answer checks for groundedness, citation precision, refusal behavior, and link
  validity.
- Regression evals for Wa3zat, Bible Summary, mixed-domain questions, and any
  future libraries.
- Compact-context comparison: baseline answer eval versus compact answer eval,
  including prompt/context reduction and quality changes.
- Private-beta feedback as future eval data.

Use concrete numbers only after they are current for the v1 launch state.

### 7. UX

Explain the user-facing assistant experience:

- Private beta page first, then measured website integration.
- Arabic-first answer display, citations, suggested links, loading/error states,
  and refusal or handoff states.
- Fallback UX: search/library links when quota is exhausted, retrieval is weak,
  or the question is broad discovery rather than answer synthesis.
- Feedback controls: thumbs, optional reason, and citation clicks if available.
- Mobile readability, Arabic typography, and avoiding a site-wide floating
  replacement until quality gates pass.

This article should include screenshots or a short demo clip once the v1 UI is
ready.

### 8. Observability

Explain how the assistant is operated and improved:

- What to log: request class, retrieval metadata, selected chunks, answer mode,
  model, latency, token estimates, citations, and feedback.
- What to avoid logging: obvious PII, private data, and unnecessary raw user
  details.
- Failure categories: weak retrieval, wrong citation, unsupported answer,
  refusal too strict, broad query, model formatting failure, and content gap.
- How traces and feedback become future eval cases.
- Braintrust or equivalent tooling can be introduced after the thin beta loop is
  proven.

Keep production dashboards, secrets, and raw traces private.

### 9. Economics

Explain the economics of keeping a public assistant sustainable:

- Cloudflare Free versus Paid decision points: Worker requests, KV reads,
  Vectorize queried dimensions, D1 writes, and the `$5/month` paid-worker base.
- Gemini/OpenRouter or direct-provider model pricing, with prices clearly dated
  because they change.
- Cost calculation sheet: assumptions for users/day, questions/user, input
  tokens, output tokens, model price, and Cloudflare usage.
- Cost optimizations: compact context, lower output cap, no unnecessary
  reasoning tokens, quotas, fallback-only mode, and search-first fallback when
  appropriate.
- Why existing Algolia/global search and library pages remain important as the
  non-expensive path.
- Budget gates: daily/user quota, global monthly cap, model-enabled switch, and
  fallback-only switch.

Keep concrete prices and model names time-boxed to the publication date because
pricing changes.

## LinkedIn Launch Post

Publish the LinkedIn launch post only after v1 is integrated into the website
and has evidence beyond architecture diagrams.

Recommended structure:

1. State the product outcome: an Arabic, citation-bound assistant for the school
   website.
2. Explain why the work was harder than a generic RAG demo.
3. Share 3 to 5 engineering lessons, including at least one productization or
   cost-control lesson.
4. Include evidence: eval metrics, screenshot or short demo, and one example of
   a failure that changed the implementation.
5. Invite practical feedback from builders working on Arabic search, RAG,
   education, or church technology.

Avoid positioning the assistant as a finished authority. Position it as a
carefully evaluated beta that answers from cited public sources and refuses when
supporting evidence is weak.

## Evidence Checklist

Collect or refresh this evidence before publishing:

- Current v1 retrieval eval numbers across all included libraries.
- Answer-quality eval results, not only retrieval results.
- Citation precision sample.
- Liturgical and weak-retrieval refusal examples.
- Screenshots or short screen recording of the integrated website beta UI.
- A small table showing what changed because of eval failures.
- Prompt/context size comparison before and after compact-context optimization.
- Current cost estimate using real trace token counts, not only assumptions.
- Current quota/fallback policy if the assistant is exposed beyond private beta.
- Redacted examples of trusted-user beta questions, if available and safe.
- Final list of libraries included in v1.
- Final publishing links for the portfolio articles and LinkedIn summaries.

Evidence already available internally:

- AI Search postmortem and failed managed-retrieval experiments.
- Wa3zat controlled retrieval results.
- Bible Summary expansion results.
- Mixed-domain retrieval evals.
- Semantic-domain taxonomy.
- Compact answer-context implementation and eval-report support.
- Productization cost planning discussion and estimates.
- Architecture and implementation plan docs.

## Assumptions

- The first audience is engineers and builders, not a broad marketing audience.
- The first public code should be sanitized snippets only.
- Full open source is deferred until reusable pieces can be separated from
  site-specific content, paths, and infrastructure.
- Publication waits until the product is done enough to show: website
  integration, v1 demo, current eval evidence, and current cost estimates.
- The portfolio website is the canonical publishing surface; LinkedIn is the
  distribution surface.
- The public story should be honest about failures and tradeoffs.
- Productization and cost-control details are part of the technical story, not a
  separate operations appendix.
- The LinkedIn launch post should wait until website integration and v1 evidence
  are ready.

## Related Files

- `docs/features/agentic-chatbot-architecture.md`
- `docs/features/agentic-chatbot-implementation-plan.md`
- `docs/features/agentic-chatbot-ai-search-postmortem.md`
- `docs/features/assistant-semantic-domain-taxonomy.md`
- `docs/Platform/ai/skills/rag-ingestion.md`
- `docs/Platform/ai/skills/rag-eval.md`

## Open Questions / Risks

- The full open-source boundary should be revisited only after v1, because the
  current scripts still contain project-specific assumptions.
- Public metrics must be refreshed before publication so old eval numbers do not
  imply a newer quality state than the launched system actually has.
- Pricing and provider comparisons must be rechecked on publication day.
- The writing should avoid overclaiming religious authority; the safer framing
  is a cited public-content assistant with conservative refusal behavior.


