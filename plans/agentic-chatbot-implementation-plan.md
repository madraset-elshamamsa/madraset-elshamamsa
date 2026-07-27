# Agentic Chatbot Implementation Plan

> Last updated: 2026-07-26 | Status: Draft

## Summary

Implement the chatbot in strict phases so a solo developer can reach a real
private beta without building the whole assistant platform upfront.

P0 is intentionally thin: prove that public Arabic content can be extracted,
retrieved, and used to answer questions with citations. P1 adds the operational
platform pieces after private beta feedback. P2 adds AR/EN interface
localization and message-language answers over the canonical Arabic corpus.

After the Wa3zat beta is working, the next product-risk milestone is not a new
chat feature. It is proving that the same extraction, retrieval, and grounded
answer loop works across the other public libraries. Treat this as P0.6: a
controlled corpus expansion and eval phase before wider productization.

## P0: Thin Private Beta

Goal: let trusted users ask real Arabic questions and receive grounded Arabic
answers with citations.

Operational meaning of private beta:

- The beta page is unlisted and shared by direct link.
- The Worker endpoint is still publicly reachable, so P0 should require a
  simple beta access token — a strong random secret stored in the Worker as an
  environment variable and included as a request header by the beta JS widget.
  This prevents casual public access and accidental model spend. A determined
  user could extract the token from the network tab, but the beta audience is
  trusted people invited by direct link, so this threat model is proportionate
  for P0.
- Add basic Worker-side rate limiting from the start. Cloudflare dashboard
  rules are enough for P0; custom abuse controls can wait.
- Do not rely on obscurity alone to protect model spend.
- Revisit auth hardening in P1 when the endpoint gains wider exposure.

Cut from P0:

- Model escalation.
- Contact prefill and email tools.
- Separate `show_search_results` tool.
- Full incremental indexing and source-hash change detection.
- Full Braintrust integration.
- Intent router.
- Account-aware or logged-in features.

Keep in P0:

- Public-only content extraction.
- Dual text fields: `text` (original) and `search_text` (normalized).
- Arabic query normalization.
- `content_type` metadata.
- Retrieval quality checks before indexing.
- One model, configurable by environment.
- Minimal grounding guardrails: answer from retrieved chunks, cite sources,
  refuse when retrieval is weak.
- Liturgical refusal guardrail: the system prompt must weight refusal over
  speculation for rites, fast dates, hymn timing, and sacramental details.
- Private beta UI.
- Simple feedback storage in D1.

P0 pivot corpus:

- Start with one pivot library, not the whole site.
- Use `Wa3zat` as the first extraction target, as it has the cleanest
  available Markdown/HTML source at implementation time.
- Add a small lesson subset if the lesson content is already available as clean
  Markdown.
- Add hymns after the extractor handles ordinary article/lesson content well,
  because hymn text, Coptic, transliteration, and liturgical metadata need more
  careful chunking.

## P0.1 Content Extraction First

Purpose:

- Build a clean corpus before touching Vectorize or the chat UI.

Likely files:

- `tools/assistant-ingest/`
- `tools/assistant-ingest/src/`
- Generated JSONL output under an ignored generated directory.

Implementation:

- Read existing Algolia export JSON files as the metadata spine.
- Extract full article and lesson body text for the P0 pivot corpus first.
- Strip navigation, footers, sidebars, scripts, styles, contact forms, and page
  chrome.
- Produce two text fields for every chunk:
  - `text`: the original, correctly formatted Arabic with tashkeel and proper
    letters intact. This is what the LLM receives and what appears in citation
    snippets shown to users.
  - `search_text`: the normalized version used for embedding and search. Apply
    the following transformations to `search_text` only:
    - Strip tashkeel.
    - Normalize alef variants (أ إ آ → ا).
    - Normalize ya/alef maqsura (ى → ي).
    - Normalize ta marbuta where appropriate for search.
- Preserve Coptic and transliterated hymn text in `text`. Apply normalization
  to the Arabic portions of `search_text` only; do not strip or alter Coptic
  script or transliterated terms.
- Add cheap metadata from day one:
  - `content_type`: `hymn`, `article`, `lesson`, `quote`, `bible_summary`, or
    `unknown`.
  - `library`, `title`, `url`, `section`, `language`.
- Chunk by semantic section where possible. For hymns and liturgical material,
  inspect the source structure before writing the chunker — hymn pages may
  interleave Coptic, Arabic, and transliteration line by line, in which case
  naive paragraph-based chunking will produce semantically incoherent chunks.
  Keep tightly coupled hymn text, occasion notes, and explanations together.
- Produce a JSONL corpus file and a small human-readable sample report.
- Do a full re-index on deploy for now. Do not build incremental hash-based
  syncing until re-index time becomes a real problem.

Acceptance criteria:

- Internal docs, SQL, migrations, deployment config, and private data are absent
  from the corpus.
- Sample chunks are readable Arabic in the `text` field and do not contain
  nav/footer/contact noise.
- The `search_text` field is normalized; the `text` field is not altered.
- Every chunk has a public URL and enough metadata to show citations.
- Coptic/transliterated content is preserved without mojibake.
- The pivot corpus is documented in the sample report.

Verification:

- Run extractor on 2 or 3 representative libraries first.
- Manually inspect at least 50 chunks, checking both `text` and `search_text`.
- Search the JSONL for common noise terms from nav/footer/contact sections.
- Inspect at least 5 hymn chunks to confirm Coptic and transliteration are
  intact and not split across unrelated chunks.

## P0.2 Flat-File Retrieval Check

Purpose:

- Discover extraction and chunking failures before building Cloudflare indexing.

Implementation:

- Build a local retrieval script over the JSONL corpus.
- Use `search_text` for query matching; display results using `text`.
- Start simple: lexical search and/or local embeddings if convenient.
- Test 30 to 40 Arabic questions manually across hymns, rites, Coptic,
  articles, Bible summaries, and e-learning.
- Track whether the right source appears in the top 5.
- Fix chunking and cleanup issues before indexing.

Acceptance criteria:

- The right page appears in top 5 for most manual test questions.
- Failure categories are written down before moving to Worker/Vectorize.
- Retrieval problems caused by dirty extraction are fixed at the source.

Verification:

- Manual retrieval report with query, expected source, top results, and notes.

## P0.3 Retrieval Backend Bake-Off And Worker POC

Purpose:

- Decide the retrieval backend with evidence, then stand up the smallest
  deployed backend that can retrieve and return hydrated citation chunks.

Status:

- Completed for the Wa3zat pivot corpus.
- Cloudflare AI Search was rejected as the primary P0 retrieval backend after
  failing the P0 gate.
- Controlled Worker retrieval passed the 40-question Wa3zat eval.

Implemented files:

- `workers/assistant/`
- `workers/assistant/src/index.ts`
- `workers/assistant/src/retrieval.ts`
- `workers/assistant/src/response.ts`
- `workers/assistant/src/types.ts`
- `scripts/prepare-assistant-kv-bulk.mjs`
- `scripts/prepare-vectorize-embeddings.mjs`
- `scripts/run-assistant-worker-retrieval-eval.mjs`

Implemented architecture:

- TypeScript Cloudflare Worker with Hono.
- `GET /health`.
- `POST /api/assistant/message`.
- Beta token validation on message requests.
- Arabic query normalization before retrieval.
- Direct Vectorize semantic retrieval where vector ID equals `chunk_id`.
- KV/lookup hydration from stable chunk records using original `text`.
- Lexical fallback over normalized `search_text`.
- Fusion/reranking by stable `chunk_id`.
- Final response envelope preserved for P0.4, with empty `answer` during
  retrieval-only mode.
- PHP remains out of model and retrieval calls.

Eval result:

| Metric                    |                   Result |
| ------------------------- | -----------------------: |
| Eval set                  | 40 Wa3zat core questions |
| Expected source in top 5  |              39/40 (98%) |
| Expected source at rank 1 |              33/40 (83%) |
| Invariant failures        |                        0 |
| P0.3 status               |                     PASS |

Evidence:

- `analysis/assistant-ingest/wa3zat-assistant-worker-retrieval-eval-results.md`
- `scripts/run-assistant-worker-retrieval-eval.mjs`
- `docs/features/agentic-chatbot-ai-search-postmortem.md`

Acceptance criteria:

- One retrieval variant meets the P0 retrieval gate against the 40-question
  Wa3zat eval set. **Met: controlled Worker retrieval reached 39/40 top 5.**
- Worker can return relevant chunks from the selected retrieval backend. **Met.**
- Retrieved chunks surface `text`, not `search_text`, in the response. **Met.**
- Retrieved chunks have stable `chunk_id` values suitable for citation
  hydration and later D1 feedback joins. **Met.**
- Secrets stay in Worker configuration, not browser or PHP. **Met for P0.3.**
- The JSON contract is stable before the PHP/JS beta UI is built. **Met for
  retrieval-only response.**
- No feedback endpoint or tool execution is required yet. **Still deferred.**

Verification:

- `npx.cmd wrangler dev --remote`.
- `node scripts\run-assistant-worker-retrieval-eval.mjs --endpoint http://localhost:8787/api/assistant/message --token <BETA_ACCESS_TOKEN  --tier core --top 5`.
- `npm.cmd test`, `npm.cmd run typecheck`, and `npm.cmd run build` under
  `workers/assistant/`.

## P0.4 One-Model Grounded Answer

Purpose:

- Prove the complete minimum loop: query, retrieve, answer, cite.

Implementation:

- Use direct Google Gemini API as the primary answer provider.
- Start with Gemini 2.5 Flash-Lite, but keep the direct Gemini and OpenRouter
  fallback model names configurable because pricing, availability, and free-tier
  terms can change.
- Retry direct Gemini up to three times for `429`, quota exceeded,
  timeout/fetch failure, transient provider errors, or malformed/empty provider
  content. If it still fails at the provider layer, fall back to OpenRouter
  Gemini 2.5 Flash-Lite. Do not fall back to OpenRouter for model-level
  unsupported answers such as `NOT_FOUND_IN_BATCH`, invalid answer JSON, missing
  citations, or incomplete answers.
- Pass the `text` field of retrieved chunks to the model, not `search_text`.
- System prompt must instruct the model to:
  - Answer only from the provided chunks.
  - Refuse to answer if the chunks do not explicitly support the claim.
  - For religious and liturgical questions specifically, never synthesize an
    answer from general knowledge — return the handoff message instead.
  - Preserve Coptic terms, hymn titles, and transliterated text exactly as they
    appear in the source.
  - Add a “Voice and Tone Contract” to the system prompt. Example conceptually:
    - Speak in Egyptian Arabic.
    - Sound friendly and encouraging.
    - Avoid overly formal MSA unless quoting sources.
    - Preserve religious respectfulness.
    - Keep answers concise and conversational.
    - Do not invent slang.
    - Cite sources naturally.
    - Preserve quoted liturgical terminology exactly.
    - Add few shot examples for the model from our answers to learn the style
- Return:
  - `answer`
  - `citations` (each citation URL must correspond to the chunk the answer
    was drawn from, not a co-retrieved chunk)
  - `suggested_links`
  - `confidence`
- Refuse or suggest browsing source pages when retrieval is weak.
- Do not add escalation logic in P0.

Acceptance criteria:

- Normal answer includes citations from retrieved chunks.
- Cited URLs match the chunks the answer was drawn from.
- Weak retrieval produces a conservative refusal or source-page suggestion.
- Liturgical and rite questions that lack explicit chunk support return the
  handoff message, not a synthesized answer.
- Model can be swapped without code edits.

Verification:

- Run the same 30 to 40 manual questions through the Worker.
- Manually check citation URL accuracy for a sample of answers.
- Include at least 5 liturgical questions in the manual set to verify refusal
  behavior.
- Read every answer before beta exposure.

## P0.5 Private Beta UI

Purpose:

- Let a small trusted group test real questions without replacing the existing
  menu chatbot.

Likely files:

- `madraset-elshamamsa.com/chatbot/ai-beta.php`
- `madraset-elshamamsa.com/chatbot/ai-beta.js`
- `madraset-elshamamsa.com/chatbot/ai-beta.css`

Implementation:

- Build a lightweight Arabic-first page using existing PHP/MDB/vanilla JS.
- Send browser requests directly to the Worker endpoint, including the beta
  access token as a request header.
- Render answer, citations, suggested links, loading, error, and refusal states.
- Show thumbs up/down in the UI.
- Write P0 feedback to a Cloudflare D1 table with at minimum:
  `session_id`, `message_id`, `rating`, `created_at`.
  D1 is preferred over KV because feedback is write-heavy per event, and SQL
  aggregate queries make it easy to identify which `doc_id` values produce
  poor answers. Do not leave thumbs as UI-only state.
- Keep `chatbot.php` and the site-wide floating chatbot unchanged.

Acceptance criteria:

- Trusted users can ask questions on a private URL.
- Answers and citations are readable on mobile and desktop.
- Thumbs up/down persist to D1.
- Existing chatbot behavior is unchanged.

Verification:

- Manual browser test.
- `cd madraset-elshamamsa.com && npm run build` if Vite-managed assets are
  touched.

## P0.6 Multi-Library Corpus Expansion And Eval

Purpose:

- Expand beyond the Wa3zat pivot corpus without losing the retrieval and answer
  quality proven in P0.3 through P0.5.
- Validate the real product risk: whether the controlled Worker retrieval stack
  generalizes to lessons, other article libraries, hymns, Coptic,
  transliteration, and liturgical content.

Status:

- Bible Summary completed as the first P0.6 expansion library.
- The deployed assistant now runs Wa3zat and Bible Summary together through the
  same Worker retrieval stack.
- Source libraries remain ingestion/provenance units. Retrieval routing uses
  internal semantic domains documented in
  `docs/features/assistant-semantic-domain-taxonomy.md`.
- The current physical retrieval shape is one shared Vectorize index plus
  `semanticDomain` metadata filtering, lean KV lexical shards keyed as
  `lexical:domain:<semanticDomain `, and KV hydration by stable `chunk_id`.

P0.6 Bible Summary outcome:

| Metric                         | Result |
| ------------------------------ | -----: |
| Published Bible records parsed |     83 |
| Bible Summary chunks           |    236 |
| Wa3zat chunks in combined KV   |     51 |
| Shared Vectorize vectors       |    299 |
| Bible remote top-5 eval        |  31/38 |
| Wa3zat remote regression       |  34/40 |
| Mixed-domain remote eval       |  12/12 |
| Remote invariant failures      |      0 |
| Worker resource-limit failures |      0 |

Scope:

- Add new libraries incrementally, not as one site-wide indexing pass.
- Prefer cleaner article and lesson-style libraries first.
- Add hymns, rites, Coptic, and transliterated content only after inspecting the
  source structure and defining chunking rules that keep related lines and notes
  together.
- Keep Wa3zat in the eval set as a regression guard while expanding the corpus.

Completed Bible Summary implementation notes:

- Durable Bible Summary MDX files were generated in the content repo from the
  SQL dump, Algolia metadata, and legacy `SefrSummary` body fragments.
- The repo RAG generator supports `--library bible-summary` and emits
  `content_type: "bible_summary"`.
- Assistant KV bulk preparation supports combined multi-library inputs so
  libraries sharing a semantic domain do not overwrite each other's lexical
  shards.
- Vectorize embedding preparation includes `semanticDomain` metadata for
  filtering.
- Worker retrieval routes queries to one or more semantic domains, loads only
  selected lean lexical shards, queries Vectorize with domain metadata filtering
  where available, and hydrates final chunks from KV.
- Remote deployment used the existing `madraset-assistant-wa3zat` Vectorize
  index. No remote index deletion or recreation was performed.

Tari5 P0.6 status:

- Tari5 is onboarded as an incremental P0.6 article library, with durable MDX
  generation scripted from `tari5_records.json`, read-only `Tari5Kenisa` SQL
  rows, and CDN fragments under `cdn/content/articles/Tari5Kenisa`.
- The RAG generator supports `--library tari5`, emits
  `content_type: "article"`, and assigns `semanticDomain: "saints"` for
  the `قديسين` category and `semanticDomain: "tari5"` otherwise.
- R2 download for `content/articles/Tari5Kenisa` completed locally: 44 files
  mapped directly into `cdn/content/articles/Tari5Kenisa` with no duplicated
  prefix nesting.
- Durable Tari5 MDX generation completed in the external content repo: 17 MDX
  files under `content/blog/tari5`; `Mola5asElMagame3.mdx` also includes the
  legacy `articles/Mola5asElMagame3/ملخص.php` summary data rendered from
  `magma3Card.Characters`.
- Local RAG corpus generation emitted 23 chunks across 17 documents after the
  Mola5as legacy summary special case, with `semanticDomain` split as `tari5`
  for history/council/faith-hero content and `saints` for the `قديسين`
  category.
- Local evals passed: Tari5 focused retrieval 8/8 top-5, Wa3zat regression above
  threshold, and routed mixed-domain P0.6 eval with Tari5 16/16 top-5.
- After approval, Tari5 embeddings were generated and inserted into the existing
  `madraset-assistant-wa3zat` Vectorize index, the combined P0.6 KV payload was
  uploaded, and the Worker was deployed as version
  `ae40aa9d-8d56-4365-ba21-8ad82115713f`. No remote index deletion or
  recreation was performed.
- Remote retrieval verification passed when run in resource-safe batches:
  Tari5 8/8 top-5, Wa3zat 40/40 top-5 across four 10-question batches,
  mixed-domain 16/16 top-5 across two 8-question batches, and the Dioskoros
  title-alias check (`بطل الأرثوذكسية` / `مصباح الأرثوذكسية`) 2/2 top-5 and
  2/2 rank-1. Full single-run remote
  evals can hit Cloudflare Worker resource limits, so retrieval-only eval runs no
  longer write observability events and longer suites should remain batched.

Implementation:

- For each new library, repeat the P0 extraction discipline:
  - Generate JSONL chunks with both `text` and `search_text`.
  - Inspect sample chunks manually for readability, noise, mojibake, metadata,
    and citation URLs.
  - Run local retrieval checks before indexing.
  - Index only after extraction quality is acceptable.
  - Run Worker retrieval evals against both the new library and the existing
    Wa3zat core set.
  - Run grounded answer evals before exposing the new library in beta.
- Build per-library eval sets instead of relying only on broad manual testing.
- Record failure categories by library so content cleanup, chunking, or
  retrieval tuning can be targeted.
- Do not add a separate translated corpus during this phase.

Acceptance criteria:

- New libraries can be added one at a time without breaking Wa3zat retrieval
  quality.
- Each added library has a documented extraction sample report and retrieval
  eval result.
- The assistant answers from the expanded corpus with citations that point to
  the actual supporting chunks.
- Hymn, Coptic, and transliterated content is preserved and chunked coherently
  before it is allowed into beta.

Verification:

- Run the Wa3zat regression eval after each new library is added.
- Run a focused retrieval eval for each newly added library.
- Run mixed-domain retrieval evals whenever a new library overlaps existing
  user intent or semantic domains.
- Manually inspect answer quality for representative questions from each
  library before beta exposure.
- Include liturgical refusal and weak-retrieval cases when the expanded corpus
  includes rites, hymn timing, fast dates, or sacramental details.

## P1: Productize After Beta Signal

Goal: add operational discipline after the thin loop proves useful and the
multi-library corpus expansion shows the approach can generalize.

P1 components:

- D1 query observability and a small admin dashboard. **Implemented in v1.**
- Braintrust evals and trace logging after D1 data shows the trace/eval need.
- Dataset growth from real beta questions.
- Model escalation for known failure categories.
- Contact prefill tool.
- Better search-style answers for broad discovery queries.
- Small beta UI enhancements that reduce friction without replacing the
  lightweight PHP/MDB beta page.
- Follow-up or re-prompt support if traces show users need clarification or
  corrected phrasing after an answer.
- FAQ-style answer caching only after real traces show stable repeated
  questions with stable answers.
- Cloudflare rate limits, budget alerts, and rollout checklist.
- Hardened beta auth if the endpoint gains wider exposure.

Observability plan:

- Store every valid assistant query in D1 with optional site user ID, timestamp,
  page context, answer state, reference retrieval state, citation state, semantic
  domains, source IDs, confidence, answer failure reason, latency, and mirrored
  thumbs rating.
- Expose a protected Worker dashboard and JSON summary endpoint for 24h, 7d, and
  30d ranges.
- Keep raw query text for early beta debugging, but do not store full answer text
  in v1.
- Defer Braintrust until real beta logs show which trace spans, scorers, and eval
  datasets are worth maintaining.
- When Braintrust is added, start with the P0 manual set, then grow toward 100
  Arabic eval questions with scorers for retrieval relevance, citation precision,
  groundedness, refusal behavior, and link validity.

Escalation plan:

- Add escalation only when traces show repeated cases where the cheap model
  fails despite good retrieval.
- Keep escalation reasons explicit: low confidence, conflicting sources,
  sensitive topic, or structured-output failure.

Feedback plan:

- `POST /api/assistant/feedback` stores thumbs in D1 and mirrors the rating onto
  the matching query event by `message_id`.
- Add optional reason, citation clicks, and trace ID only when the UI and trace
  backend need them.
- Convert negative feedback, unanswered queries, and low-confidence events into
  eval candidates.
- Use D1 aggregate queries on `doc_id`, `chunk_id`, and semantic domains to
  identify sources that consistently produce downvoted or unanswered results.

Answer context compaction plan:

- Keep prompt-token optimization gated behind configuration so baseline answer
  behavior remains available.
- Default to full retrieved chunk text unless `ASSISTANT_COMPACT_CONTEXT_ENABLED=true`.
- When enabled, retrieve broadly but send only compact evidence excerpts to the
  model using short evidence IDs such as `C1`, `C2`, and `C3`.
- Tune with `ASSISTANT_CONTEXT_TOP_K`, `ASSISTANT_CONTEXT_EXCERPT_CHARS`,
  and `ASSISTANT_CONTEXT_MAX_OUTPUT_TOKENS`.
- Before rollout, run the same answer eval with compact mode off and on, then
  compare answer success, citation validity, handoff behavior, and context-size
  reduction.
- Accept compact mode only if answer quality and citation behavior do not
  materially regress.

FAQ/cache plan:

- Do not cache generative answers during early beta just because a question
  looks common.
- Use traces and feedback to identify genuinely repeated, stable questions.
- Cache only answers that are grounded, reviewed, and safe to reuse.
- Keep cache invalidation tied to source corpus versioning or chunk IDs so stale
  answers do not survive content changes.

Follow-up/re-prompt plan:

- Start with lightweight follow-up support before building full chat memory.
- Send the previous user question, assistant answer, and cited chunk IDs when
  the user asks a clarification.
- Keep retrieval active for every follow-up; do not answer from conversation
  history alone.
- Defer long-term saved history until account-aware or privacy-aware product
  decisions are made.

Acceptance criteria:

- D1 observability dashboard can show query volume, answer rate, reference
  retrieval rate, citation rate, semantic-domain distribution, and feedback over
  time.
- Braintrust or equivalent evals run before wider public placement when trace
  scoring is needed.
- Feedback can be tied to a specific response.
- Public rollout has rate limits and a rollback path.

## P2: Translation And Multilingual Answers

Goal: add Arabic and English interface localization and message-language answers
without translating or duplicating the Arabic corpus.

Scope and contracts:

- The interface supports `ar` and `en` only. First paint uses the best supported
  `Accept-Language` value unless a saved explicit AR/EN choice exists. The
  switcher persists that choice and updates document `lang` and `dir`.
- `POST /api/assistant/message` keeps `locale` as the UI locale (`ar` or `en`).
  The public response adds `detected_language` (`ar`, `en`, or `unsupported`)
  and `answer_language` (`ar` or `en`). The language of each message, not the
  browser locale, selects the answer language.
- Proxy callers cannot provide `retrieval_query`. Arabic messages pass through
  to retrieval. English messages are translated to an internal Arabic
  `retrieval_query` before retrieval. Translation diagnostics and the translated
  query are restricted to internal/evaluator paths.
- Unsupported message languages stop before retrieval and before any model call,
  returning Arabic guidance to retry in Arabic or English.
- Direct Gemini is the first translation provider. Existing OpenRouter
  configuration is used only as the resilience fallback for provider failures.
  Missing configuration or failure of both providers returns a conservative
  translation-unavailable response and does not retrieve.
- The existing grounded answer call produces English directly when
  `answer_language` is `en`; there is no output-translation call. The prompt and
  answer validation require the selected language.
- Retrieval and answer context remain canonical Arabic `text`. Citation IDs must
  be retrieved `chunk_id` values. Source-card titles, snippets, and URLs remain
  the original Arabic metadata in both UI locales. Coptic terms, hymn titles,
  names, and quoted terms must be preserved exactly.
- UI localization covers page chrome, onboarding, placeholders, controls,
  quota/error/refusal states, feedback, and citation-section labels. It does not
  translate articles or citation metadata.
- Migration `0010_add_assistant_language_observability.sql` proposes fields for
  UI locale, detected language, answer language, translation status, and
  translation latency. It does not store a second copy of translated text and
  must be reviewed and applied manually; deployment never executes it.

Fallbacks:

- Arabic retrieval and answer behavior retain the established conservative
  weak-retrieval, invalid-citation, quota, and provider fallbacks.
- English answer fallbacks are English when the message was detected as English.
  Translation failure occurs before retrieval, returns English retry guidance
  with `detected_language: "en"` and `answer_language: "en"`, and does not
  expose the internal query or provider diagnostics.
- Unsupported languages always receive the Arabic retry message with
  `detected_language: "unsupported"` and `answer_language: "ar"`.

Test gates:

- Worker unit and integration tests cover Arabic pass-through, English
  translation before retrieval, English grounded answers from Arabic chunks,
  translator provider fallback, missing/failed translation, unsupported-language
  short-circuiting, answer-language enforcement, and citation-ID validation.
- The bilingual retrieval suite contains exactly 25 AR/EN pairs. Both members
  must retrieve the same expected Arabic source in the top five. Coverage
  includes Coptic, hymn titles, proper names, weak retrieval, and
  liturgical-refusal prompts.
- PHP/client static tests cover `Accept-Language` first paint, saved-language
  precedence, switcher persistence and accessibility, AR/EN `lang`/`dir`, all
  localized UI states, per-request UI locale, and unchanged Arabic citation
  metadata.
- Release verification runs `npm.cmd test`, `npm.cmd run typecheck`, and
  `npm.cmd run build` in `workers/assistant`; the site static tests and
  `npm.cmd run build` in `madraset-elshamamsa.com`; and manual RTL/LTR checks on
  mobile and desktop.

Risks and rollout notes:

- Translation adds latency, model calls, and fallback-provider cost. Record its
  status and latency in observability and include its calls in existing quota and
  economics monitoring before public rollout.
- Translation must not hide Arabic corpus gaps or weaken citation grounding.
  Review the bilingual eval misses and domain terminology manually.
- Curated translated articles or a translated corpus remain out of scope.

## P3: Rich Agentic Features

Goal: add higher-value behavior after the assistant has real usage data.

Candidate features:

- Learning path recommendations.
- Seasonal guide for feasts, fasts, hymns, rites, articles, and lessons.
- Confirmed email sending.
- Logged-in lesson-progress-aware help.
- Saved chat history, if the product has a clear privacy model and a reason for
  users to return to prior conversations.
- Richer follow-up flows, including editable re-prompts and regenerated answers,
  once groundedness and citation behavior are stable.
- Quiz practice.
- Maintainer reports for unanswered questions and content gaps.
- Rich React chat surface, possibly using `assistant-ui`, only if the UI needs
  outgrow the lightweight PHP/MDB beta page.

Each P3 feature should get its own plan and approval before implementation.

## Updated Sequencing

1. Extract and clean selected public content; produce both `text` and
   `search_text` fields.
2. Produce JSONL chunks and inspect them manually.
3. Test retrieval against the flat-file corpus using `search_text`.
4. Stand up controlled Worker retrieval with Vectorize, lexical fallback,
   `chunk_id` fusion, and lookup hydration.
5. Run the 40-question Wa3zat Worker retrieval eval.
6. Add one-model grounded answer generation, passing `text` to the LLM.
7. Run 30 to 40 manual Arabic answer-quality questions including liturgical
   refusal cases.
8. Add private beta UI.
9. Collect trusted-user feedback in D1.
10. Expand the corpus beyond Wa3zat one library at a time, with extraction
    inspection, retrieval evals, grounded answer evals, and Wa3zat regression
    checks for each library.
11. Add D1 observability and the protected dashboard for beta signal.
12. Add Braintrust, escalation, and richer tools only after D1 logs show the
    need.

## Related P1 Observability Files

- `docs/features/assistant-observability.md`
- `workers/assistant/src/observability.ts`
- `workers/assistant/migrations/0002_create_assistant_observability.sql`

## Open Questions / Risks

- P0.6 Bible Summary passed, including Wa3zat regression and mixed-domain
  remote evals. The next retrieval risk is whether the same controlled stack
  generalizes to hymns, lessons, Coptic, rites, and transliterated terms.
- Expanding the corpus too broadly at once could make retrieval failures harder
  to diagnose. Add libraries incrementally and keep per-library evals.
- Inspect hymn page source structure before writing the hymn chunker. If
  Coptic, Arabic, and transliteration are interleaved line by line, paragraph-
  based chunking will produce incoherent chunks.
- Translation, saved history, answer caching, and richer UI are useful product
  features, but they should not precede the corpus-generalization milestone
  unless beta feedback shows a blocking need.
- FAQ caching can preserve wrong answers if added before evals, trace data, and
  corpus versioning exist.
- Budget real time for content cleanup; bad chunks are the highest-risk blocker.
- Keep pricing assumptions out of the plan until implementation time because
  Cloudflare, OpenRouter, and model pricing can change.


Assistant cost-control implementation:

- Add compact-context evaluation and launch knobs with top-K 5 as the preferred
  cost setting after eval approval.
- Add disabled-by-default model-call gates for per-device daily quota, global
  daily quota, global monthly quota, monthly budget, and fallback-only mode.
- On quota or budget block, return retrieval-only source cards with the existing
  site search link instead of calling Gemini or OpenRouter.
- Track app-level estimates for model calls, fallback calls, retrieval calls,
  Vectorize dimensions, KV reads, D1 writes, direct-Gemini `$0` answers, and
  estimated OpenRouter fallback spend in D1 usage counters.
- Send one budget alert per period, metric, and threshold through the protected
  PHP Resend wrapper when configured.

