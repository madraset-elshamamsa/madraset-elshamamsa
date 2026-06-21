# Agentic Chatbot Publication Plan

> Last updated: 2026-06-21 | Status: Draft

## Summary

Publish the assistant work as a practical, evidence-backed technical case study
after v1 is integrated into the website.

The recommended posture is notes first: write a builder-focused article series
with selected sanitized code snippets, then reconsider open-sourcing reusable
scripts after the v1 system and evidence are stable.

The useful contribution is not a generic chatbot template. It is the applied
engineering around Arabic and Egyptian-dialect retrieval, stable chunk identity,
original-text hydration, semantic-domain routing, eval-first backend selection,
and conservative citation-bound answers for religious education content.

## Publication Strategy

Start with technical notes and selected snippets instead of a full open-source
release.

Recommended initial public materials:

- A 6-part technical article series for engineers and builders.
- A LinkedIn launch post after v1 is integrated into the website.
- Short sanitized snippets that explain the architecture without exposing
  production configuration, private corpus data, or site-specific operational
  assumptions.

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

### 1. Why We Did Not Build A Generic Chatbot

Explain the product problem and constraints:

- Arabic-first public guide for the school website.
- Public-only content and citation-bound answers.
- Conservative refusal for unsupported rites, fast dates, hymn timing, and other
  liturgical or sacramental claims.
- Why the assistant starts as a private beta instead of replacing the existing
  menu chatbot.

Use the architecture diagram and phased rollout from
`docs/features/agentic-chatbot-architecture.md` as the internal source.

### 2. Building An Arabic RAG Corpus That Can Be Cited

Explain the corpus design:

- Keep `text` as original readable Arabic, with Coptic and transliterated terms
  preserved.
- Use `search_text` only for normalized retrieval and embeddings.
- Preserve stable `doc_id` and `chunk_id` for citations, hydration, feedback,
  and debugging.
- Treat chunking as product work, not just preprocessing.

Include a small sanitized schema snippet and one fabricated example record.

### 3. Why Managed RAG Was Not Enough

Turn the AI Search postmortem into a public technical lesson:

- Test keyword-only, vector-only, and hybrid retrieval separately.
- Measure empty result rates and top-k source recall.
- Stable application IDs matter as much as relevance scores in citation-bound
  systems.
- Vendor defaults are hypotheses, not architecture decisions.

Use `docs/features/agentic-chatbot-ai-search-postmortem.md` as the evidence
source, but publish only summarized metrics and non-sensitive examples.

### 4. Controlled Hybrid Retrieval For Arabic Content

Explain the implemented retrieval shape:

- Direct Vectorize retrieval with vector IDs equal to stable `chunk_id` values.
- Lean lexical shards for exact Arabic titles, Coptic, transliterated terms, and
  liturgical vocabulary.
- Semantic-domain routing across internal domains such as `bible`, `taqs`,
  `al7an`, `saints`, and `ta3lim`.
- Fusion, reranking, and lookup-store hydration from original text.

Use `docs/features/assistant-semantic-domain-taxonomy.md` and the implementation
plan as the internal references.

### 5. Productizing Without Letting Cost Control The Product

Explain the economic side of a real assistant, not just the retrieval design:

- Back-of-envelope cost modeling for Cloudflare reads, Vectorize queries,
  embeddings, and OpenRouter model calls.
- Why AI answer-per-question can become expensive at public scale.
- How to reduce prompt tokens without weakening retrieval: retrieve broadly,
  answer narrowly, send short evidence IDs, omit URLs from the model prompt, and
  trim query-focused excerpts.
- How quotas, fallback search links, and fallback-only mode protect budget while
  preserving a useful user experience.
- Why existing Algolia/global search and library pages remain important as the
  non-expensive path.

Keep concrete prices and model names time-boxed to the publication date because
pricing changes. Use the current implementation plan as the internal source for
gated cost optimizations, especially compact answer context and answer eval
comparison.

### 6. Evaluating A Citation-Bound Assistant Before Launch

Explain the evaluation loop:

- Manual Arabic evals before public exposure.
- Retrieval metrics such as expected source in top 5, rank 1, and invariant
  failures.
- Answer checks for groundedness, citation precision, refusal behavior, and link
  validity.
- Private-beta feedback as future eval data.

Use concrete numbers only after they are current for the v1 launch state.

## LinkedIn Launch Post

Publish the LinkedIn post only after v1 is integrated into the website and has
evidence beyond architecture diagrams.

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
- The public story should be honest about failures and tradeoffs.
- Productization and cost-control details are part of the technical story, not a
  separate operations appendix.
- The LinkedIn post should wait until website integration and v1 evidence are
  ready.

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
- The writing should avoid overclaiming religious authority; the safer framing
  is a cited public-content assistant with conservative refusal behavior.
