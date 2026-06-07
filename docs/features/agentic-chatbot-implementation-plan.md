# Agentic Chatbot Implementation Plan

> Last updated: 2026-05-19 | Status: Draft

## Summary

Implement the chatbot in strict phases so a solo developer can reach a real
private beta without building the whole assistant platform upfront.

P0 is intentionally thin: prove that public Arabic content can be extracted,
retrieved, and used to answer questions with citations. P1 adds the operational
platform pieces after private beta feedback. P2 adds translation and broader
agentic capabilities.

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

Likely files:

- A new Worker project under `workers/assistant/` or `cloudflare/assistant/`.
- `wrangler.jsonc`
- `src/index.ts`

Implementation:

- Use TypeScript, Wrangler, and Hono.
- Add only `POST /api/assistant/message` and a health endpoint.
- Validate request JSON and the beta access token on every request.
- Use the final response envelope from day one, even while returning raw
  retrieval results during development. This avoids breaking the beta UI later.
- Treat Cloudflare AI Search as a candidate, not the final retrieval choice.
  Test three retrieval variants:
  - AI Search A: one large `wa3zat.json` array upload. This has already failed
    the P0 gate and is kept only as a documented negative result.
  - AI Search B: one retrieval-oriented Markdown file per generated chunk,
    uploaded through AI Search Items or built-in storage. The file key and body
    must include `chunk_id`, and the Worker must hydrate original text from a
    separate lookup.
  - Direct Vectorize C: vector ID is `chunk_id`, embeddings are generated from
    `search_text`, and the Worker hydrates original text from a lookup store.
- Configure the AI Search instance using the P0 guidance in
  `docs/features/agentic-chatbot-cloudflare-ai-search-settings.md`. Keep public
  AI Search endpoints disabled for beta traffic; the Worker remains the
  access-control and response-contract boundary.
- For all variants, retrieval results must be mappable to stable `chunk_id`
  values. The Worker must return hydrated original `text`, not normalized
  `search_text`.
- If Direct Vectorize wins, add an explicit lexical fallback plan, likely
  Algolia or a small local lexical index plus Worker-side RRF fusion, because
  vector-only retrieval may miss exact Coptic, transliterated, and liturgical
  terms.
- Retrieve top chunks for an Arabic query using query normalization on the
  query side where the backend requires it.
- Return raw retrieved chunks inside the final response shape first, then fill
  the `answer` field once model answering is added.
- Keep PHP out of model calls. The PHP page should only render the shell; the
  browser JS should call the Worker endpoint directly.

Acceptance criteria:

- One retrieval variant meets the P0 retrieval gate against the 40-question
  Wa3zat eval set, or the phase stops for retrieval redesign.
- Worker can return relevant chunks from the selected retrieval backend.
- Retrieved chunks surface `text`, not `search_text`, in the response.
- Retrieved chunks have stable `chunk_id` values suitable for citation
  hydration and later D1 feedback joins.
- Secrets stay in Worker configuration, not browser or PHP.
- The JSON contract is stable before the PHP/JS beta UI is built.
- No feedback endpoint or tool execution is required yet.

Verification:

- Local Worker dev request.
- Deployed private request with sample Arabic queries.
- Manual comparison against flat-file retrieval results.

## P0.4 One-Model Grounded Answer

Purpose:

- Prove the complete minimum loop: query, retrieve, answer, cite.

Implementation:

- Use OpenRouter with one configurable low-cost model.
- Start with a candidate such as Gemini Flash Lite, but keep the model name in
  config because model pricing and availability change.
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

## P1: Productize After Beta Signal

Goal: add operational discipline after the thin loop proves useful.

P1 components:

- Braintrust evals and trace logging.
- Feedback endpoint connected to traces.
- Dataset growth from real beta questions.
- Model escalation for known failure categories.
- Contact prefill tool.
- Better search-style answers for broad discovery queries.
- Cloudflare rate limits, budget alerts, and rollout checklist.
- Hardened beta auth if the endpoint gains wider exposure.

Braintrust plan:

- Start with the P0 manual set, then grow toward 100 Arabic eval questions.
- Add scorers for retrieval relevance, citation precision, groundedness,
  refusal behavior, and link validity.
- Log redacted traces with query, retrieved chunks, answer, citations, model,
  latency, and feedback.

Escalation plan:

- Add escalation only when traces show repeated cases where the cheap model
  fails despite good retrieval.
- Keep escalation reasons explicit: low confidence, conflicting sources,
  sensitive topic, or structured-output failure.

Feedback plan:

- Add `POST /api/assistant/feedback`.
- Store thumbs, optional reason, citation clicks, and trace ID.
- Convert negative feedback and low-confidence traces into eval cases.
- Use D1 aggregate queries on `doc_id` to identify chunks that consistently
  produce downvoted answers.

Acceptance criteria:

- Braintrust or equivalent evals run before wider public placement.
- Feedback can be tied to a specific response.
- Public rollout has rate limits and a rollback path.

## P2: Translation And Multilingual Answers

Goal: support users who ask in English or other languages while keeping Arabic
content as the source of truth.

Design:

1. Detect the user's language.
2. If the message is not Arabic, translate or rewrite the query into Arabic for
   retrieval.
3. Retrieve from the Arabic corpus using `search_text`.
4. Generate the answer in the user's language, using `text` as LLM input.
5. Cite the original Arabic source pages.
6. Optionally show original Arabic snippets alongside translated summaries.

Do not create a separate translated knowledge base in P2. That would double
maintenance and risk content drift. Arabic remains the canonical source; answer
localization happens at query and response time.

Implementation:

- Add `detected_language` and `answer_language` fields to the assistant API.
- Add query-translation prompts or a small translation model step.
- Add eval cases where English questions should retrieve Arabic sources.
- Add UI text for language-aware refusals and citations.
- Consider curated translated pages only later for high-value content.

Acceptance criteria:

- English questions retrieve the same Arabic sources as equivalent Arabic
  questions.
- Answers in English cite Arabic pages clearly.
- Arabic terms, Coptic terms, hymn titles, and proper names are not distorted.

Verification:

- 20 to 30 bilingual eval pairs: Arabic question and English equivalent.
- Manual review by someone comfortable with the domain vocabulary.

## P3: Rich Agentic Features

Goal: add higher-value behavior after the assistant has real usage data.

Candidate features:

- Learning path recommendations.
- Seasonal guide for feasts, fasts, hymns, rites, articles, and lessons.
- Confirmed email sending.
- Logged-in lesson-progress-aware help.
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
4. Stand up Worker + Cloudflare AI Search retrieval.
5. Add one-model grounded answer generation, passing `text` to the LLM.
6. Run 30 to 40 manual Arabic questions including liturgical refusal cases.
7. Add private beta UI.
8. Collect trusted-user feedback in D1.
9. Add Braintrust, feedback endpoint, escalation, and richer tools only after
   beta signal.

## Open Questions / Risks

- Decide the exact Worker project location before implementation.
- Confirm whether Cloudflare AI Search is sufficient or whether direct
  Vectorize control is needed. Test both against the same Arabic eval set
  before committing.
- Inspect hymn page source structure before writing the hymn chunker. If
  Coptic, Arabic, and transliteration are interleaved line by line, paragraph-
  based chunking will produce incoherent chunks.
- Budget real time for content cleanup; bad chunks are the highest-risk blocker.
- Keep pricing assumptions out of the plan until implementation time because
  Cloudflare, OpenRouter, and model pricing can change.
