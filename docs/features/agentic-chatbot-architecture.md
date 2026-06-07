# Agentic Chatbot Architecture

> Last updated: 2026-05-19 | Status: Draft

## Summary

Build a private-beta, Arabic-first, cite-bound public guide for
`madraset-elshamamsa.com`.

The first version should answer questions from public site content, cite trusted
pages, suggest next links, and optionally prefill contact handoff text. It should not send emails, access user accounts, or replace the existing site-wide menu chatbot until private-beta evaluation is strong enough for rollout.

NotebookLM or similar tools can help with internal exploration, but they should
not be treated as the production website assistant. They do not provide the
site-owned UX, safe tools, telemetry, model routing, and evaluation workflow
needed here.

## Context

The current site already has:

- A PHP/MySQL application hosted behind Cloudflare.
- Static/media delivery through Cloudflare and Cloudflare R2.
- An Algolia-backed public search page.
- Resend email integration for transactional messages.
- A legacy `madraset-elshamamsa.com/chatbot/` menu chatbot that returns canned
  HTML and navigation URLs.

The chatbot should therefore start as an additive private-beta surface instead
of replacing existing UX. The first release should prove retrieval quality,
grounded answers, citations, and safe handoff behavior before becoming
site-wide.

## Architecture

Use a workflow-first RAG service rather than a free-form multi-agent system.

Component diagram:

```mermaid
flowchart TD
    User[Website user] --> Widget[Private beta chat UI]
    Widget --> API[Cloudflare Worker Assistant API]

    API --> BetaAccess[Beta token and request validation]
    BetaAccess --> RateLimit[Cloudflare rate limits]
    RateLimit --> Router[Intent router and workflow controller]

    Router --> Retriever[Retriever]
    Retriever --> AISearch[Cloudflare AI Search / Vectorize]
    Retriever --> Metadata[Algolia export metadata]
    Retriever --> Corpus[Public content chunks]

    Router --> LLM[OpenRouter model router]
    LLM --> Cheap[Cheap default model]
    LLM --> Strong[Escalation model]

    Router --> Guardrails[Grounding and action guardrails]
    Guardrails --> Response[Answer with citations and suggested actions]
    Response --> Widget

    Widget --> Feedback[Thumbs, citation clicks, optional reason]
    Feedback --> Braintrust[Braintrust traces, evals, online scoring]

    Ingest[Deploy-time ingestion job] --> Metadata
    Ingest --> Corpus
    Ingest --> AISearch

    PublicSources[Public articles, lessons, HTML, JSON] --> Ingest
```

P0 request flow:

1. Browser sends the user message, optionally the current page context, and beta access token to the assistant API.
2. API validates the beta token and request shape.
3. API normalizes the Arabic query.
4. Retrieval searches public site content.
5. The answer model writes a concise Arabic response using only retrieved
   evidence.
6. Minimal guardrails check source coverage and citation validity.
7. API returns the answer, citations, suggested links, and confidence.

Later phases add intent routing, full feedback logging, Braintrust traces,
model escalation, and tool-specific workflows.

Recommended runtime:

- Cloudflare Worker for `POST /api/assistant/message`.
- Private beta route, such as `/chatbot/ai-beta`.
- Run a P0 retrieval bake-off before locking the retrieval layer. Cloudflare AI
  Search remains a candidate because it provides hybrid semantic and keyword
  retrieval. Direct Vectorize remains a candidate because it gives explicit
  `chunk_id` control for citation hydration and feedback joins.
- OpenRouter for a configurable low-cost model in P0, with escalation deferred
  until real beta traces show where it is needed.
- Manual evals first, then Braintrust for offline evals, online scoring, and
  feedback-driven datasets after the thin loop is proven.

Upstash Vector remains a contingency if Cloudflare retrieval quality,
metadata filtering, or ingestion ergonomics are not good enough. Algolia remains
the metadata/search spine and likely lexical fallback, but Algolia summaries
alone are probably too shallow for reliable cite-bound answers.

## Knowledge Sources

MVP source scope:

- Public article pages.
- [Optionally] Public e-learning lesson pages.
- Public search metadata from existing Algolia export files.
- Public page titles, URLs, libraries, sections, summaries, and extracted body
  text.

Excluded from the public index:

- Internal docs and platform plans.
- SQL files and migration notes.
- Deployment configuration.
- Private account/session data.
- Repo-only operational scripts.

Indexing should start with a hybrid approach:

1. Use Algolia exports as the canonical metadata spine.
2. Enrich high-value public libraries with full extracted text from HTML, JSON,
   or source files.
3. Chunk text by article section where possible.
4. Add `content_type` metadata such as `hymn`, `article`, `lesson`, `quote`,
   or `bible_summary`.
5. Store both a `text` field (original, formatted Arabic with tashkeel intact)
   and a `search_text` field (normalized: tashkeel stripped, alef/ya/ta marbuta
   variants standardized). Feed `search_text` to the embedding model and search
   index for high recall. Feed `text` to the LLM and surface it in citation
   snippets so responses contain readable, correctly formatted Arabic.

The first indexing cadence should be full re-index on deploy. Incremental
hash-based syncing should wait until full re-indexing becomes too slow.

## API Shape

Assistant message endpoint:

```http
POST /api/assistant/message
```

Input:

```json
{
  "conversation_id": "uuid-or-client-token",
  "message": "user message",
  "page_context": {
    "url": "https://madraset-elshamamsa.com/search.php",
    "title": "optional current page title"
  },
  "locale": "ar"
}
```

Output:

```json
{
  "message_id": "assistant message id",
  "answer": "short Arabic answer",
  "citations": [
    {
      "title": "source page title",
      "url": "https://madraset-elshamamsa.com/...",
      "snippet": "short supporting snippet"
    }
  ],
  "suggested_actions": [
    {
      "type": "navigate_to_url",
      "label": "open source page",
      "url": "https://madraset-elshamamsa.com/..."
    }
  ],
  "confidence": "high", // can be replaced by confidence = retrieval_score + citation_coverage + chunk_consensus
  "trace_id": "optional trace id after feedback logging exists"
}
```

P0 feedback endpoint:

```http
POST /api/assistant/feedback
```

Input:

```json
{
  "session_id": "beta session id",
  "message_id": "assistant message id",
  "rating": "up",
  "created_at": "ISO timestamp"
}
```

P0 feedback should be stored in a small Cloudflare D1 table. D1 is preferred
over KV because feedback is write-heavy per event and rarely read by the
application runtime, and SQL aggregate queries (such as counting downvotes per
`doc_id`) make it straightforward to identify which chunks produce poor or
hallucinated answers. Braintrust trace linkage is a P1 addition.

Chunk schema:

```json
{
  "doc_id": "stable document id",
  "chunk_id": "stable chunk id",
  "url": "public URL",
  "title": "page title",
  "library": "content library",
  "content_type": "hymn",
  "section": "optional section heading",
  "language": "ar",
  "source_hash": "hash of source text",
  "text": "original chunk text with tashkeel and correct Arabic letters intact",
  "search_text": "normalized chunk text for embedding and search",
  "updated_at": "ISO timestamp"
}
```

## Tools

Allowed P0 behavior:

- `navigate_to_url`: return a link or browser action for the user to click.

Deferred tools:

- `show_search_results`: fold broad discovery into citations and suggested
  links until real usage shows this needs a separate tool.
- `prefill_contact_message`: add after basic RAG works.

Disallowed P0 tools:

- Direct email sending.
- Account or progress access.
- Database writes.
- Content mutation.
- Admin-only lookups.
- Anything that uses private repo docs as public answer evidence.

Later versions can add confirmed email sending, logged-in learning help,
translation, and lesson-progress-aware recommendations after public RAG behavior
is stable.

## Guardrails

- Answer only from retrieved public sources.
- Cite 2 to 4 source pages for normal answers.
- Refuse or hand off when sources are insufficient. For religious and
  liturgical content — rites, fast dates, hymn timing, sacramental details —
  the system prompt must weight refusal heavily over speculation. If retrieved
  chunks do not explicitly support an answer, the model must default to the
  handoff message rather than synthesize a plausible-sounding answer from
  pre-training knowledge. A wrong answer about a rite or fast is categorically
  worse than "I don't know" on a religious education site.
- Preserve Coptic, hymn, and transliterated terms rather than over-translating
  them.
- Never present generated religious or educational claims as site facts without
  citations.
- Strip unsafe HTML and scripts during ingestion.
- Keep all model, vector, Braintrust, and email keys server-side.
- Rate-limit assistant API routes through Cloudflare.
- Redact emails, phone numbers, and obvious names from logs where possible.

## Model Strategy

Use OpenRouter with one configurable low-cost model in P0:

- Start with one candidate model, but keep the model name configurable because
  model pricing and availability change.
- Do not add escalation until private-beta traces show repeated cases where the
  default model fails despite good retrieval.
- Track model, provider, latency, and token use once trace logging exists.

This avoids building routing complexity before the retrieval and chunking
quality is proven.

## Recommended Components

| Area                          | Recommendation                                      | Notes                                                                                                                                                                                                                                                      |
| ----------------------------- | --------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Worker runtime                | Cloudflare Workers with TypeScript and Wrangler     | Generate runtime/binding types with `wrangler types` so Vectorize, AI, and future bindings stay typed against the actual Worker configuration.                                                                                                             |
| Worker routing                | Hono                                                | Small Worker-native router. Use it for `/api/assistant/message`, health checks, and later feedback/scheduled ingestion hooks.                                                                                                                              |
| Retrieval                     | P0 bake-off: AI Search vs direct Vectorize          | AI Search provides hybrid retrieval, but uploaded content is still chunked by Cloudflare and may not preserve app-level `chunk_id` semantics. Direct Vectorize gives explicit vector IDs but needs a lexical fallback/fusion plan for exact terms. |
| Vector fallback               | Direct Cloudflare Vectorize first; Upstash as contingency | Direct Vectorize keeps the stack on Cloudflare and lets the Worker hydrate by `chunk_id`. Upstash remains a contingency if Cloudflare retrieval quality or operations are not good enough. |
| LLM routing                   | OpenRouter                                          | Use OpenRouter's OpenAI-compatible API or SDK. Configure provider routing and data-policy settings; keep all keys server-side.                                                                                                                             |
| Streaming / structured output | Defer Vercel AI SDK decision                        | It may simplify streaming, structured outputs, and Braintrust tracing, but should be proven inside Cloudflare Workers with OpenRouter before becoming a hard dependency.                                                                                   |
| Observability and evals       | Manual eval first, then Braintrust TypeScript SDK   | Start with 30 to 40 manual Arabic questions. Add Braintrust for offline evals, trace logging, online scoring, and feedback-driven dataset growth after the thin loop works.                                                                                |
| UI                            | Custom lightweight PHP/MDB/vanilla JS beta UI first | Fits the current site and avoids introducing React for a private beta. Reconsider `assistant-ui` only if the chatbot becomes a rich standalone React surface.                                                                                              |
| HTML extraction               | Node script with an HTML parser                     | Prefer structured parsing over regex. Extract article body, headings, title, URL, library, and summary while dropping nav/footer/scripts. Produce both `text` and `search_text` fields during extraction.                                                  |

Useful ready-made options:

- Cloudflare Workers and Wrangler provide the deployment/runtime base.
- Hono provides routing without a large framework.
- Cloudflare AI Search provides hybrid retrieval without manual fusion code if
  atomic per-chunk uploads preserve stable chunk identity.
- Direct Vectorize gives stable IDs but requires separate lexical retrieval or
  manual fusion for exact Coptic, transliterated, and liturgical terms.
- OpenRouter provides multi-model routing behind one API.
- Braintrust provides the eval and trace loop.
- `assistant-ui` is a good React chat component library, but it is not the
  right default for the current PHP/MDB private beta unless we choose a
  separate React app.

## Evaluation

Start with manual evals, then add Braintrust after the thin private-beta loop is
working.

P0 manual dataset:

- 30 to 40 Arabic questions.
- Cover hymns, rites, Coptic, Bible summaries, sermons, cartoons, e-learning,
  search/navigation, and contact handoff.
- Include negative tests for missing content, private/account requests, and
  sensitive unsupported claims.
- Track failures by category
  | Category | Example |
  | -------------------- | ---------------------- |
  | exact title lookup | hymn title |
  | semantic explanation | “يعني ايه…” |
  | procedural | “أقول لحن امتى” |
  | comparative | “فرق بين…” |
  | navigation | “فين ألاقي…” |
  | ambiguous | short vague questions |
  | transliterated | Coptic/Franco |
  | typo-heavy Arabic | user spelling mistakes |

P1 Braintrust dataset:

- Grow toward at least 100 Arabic questions using real private-beta failures and
  repeated user questions.
- Add automated scorers for retrieval relevance, citation precision,
  groundedness, refusal behavior, and link validity.

Launch gates before wider public placement:

| Metric                       | Target |
| ---------------------------- | ------ |
| Relevant source in top 5     | >= 85% |
| Citation precision           | >= 90% |
| Grounded answer pass rate    | >= 90% |
| Refusal or handoff pass rate | >= 95% |
| Tool suggestion validity     | >= 95% |

For citation precision checks: manually verify that the cited URL matches the
chunk the answer was actually drawn from, not a different chunk that happened to
be retrieved alongside it.

Private-beta feedback should collect:

- Thumbs up/down stored durably in D1.
- Optional short reason if the UI can capture it cheaply.
- Citation clicks once feedback logging exists.

Negative feedback and low-confidence traces become candidates for future eval
cases and content improvements.

## Rollout

Phase 1: Private beta

- Build private beta UI and Worker endpoint.
- Ingest a hybrid public-content corpus.
- Run 30 to 40 manual Arabic eval questions before exposing the beta URL.
- Share the beta as an unlisted direct link protected by a simple beta token.
- Keep the existing menu chatbot unchanged.

Phase 2: Limited public placement

- Add the assistant to search/chatbot pages only.
- Compare feedback, citation clicks, and unresolved questions against beta
  results.
- Keep conservative refusal behavior.

Phase 3: Site-wide rollout

- Replace or complement the current floating chatbot only after quality gates,
  cost limits, and support workflows are proven.

Phase 4: Added-value features

- Translation and multilingual answers.
- Learning path suggestions.
- Seasonal guide for feasts, fasts, hymns, rites, articles, and lessons.
- Support triage and recurring content-gap reports.
- Logged-in learning help and quiz practice.

## Related Files

- `madraset-elshamamsa.com/chatbot/chatbot.php`
- `madraset-elshamamsa.com/chatbot/chatbot.js`
- `madraset-elshamamsa.com/search.php`
- `madraset-elshamamsa.com/php/algolia/`
- `madraset-elshamamsa.com/php/resend/send-mail.php`
- `docs/about/architecture.md`
- `docs/about/security.md`
- `docs/Platform/devex-ai-environment.md`
- `docs/features/agentic-chatbot-implementation-plan.md`

## Open Questions / Risks

- Cloudflare AI Search and direct Vectorize should be tested against the same
  Arabic eval set before the retrieval decision is final. AI Search must prove
  stable `chunk_id` hydration through atomic per-chunk uploads; Vectorize must
  prove that vector-only retrieval plus a lexical fallback can handle exact
  Coptic, transliterated, and liturgical keywords.
- Full-content extraction needs careful HTML cleanup so chunks do not include
  navigation, footer, scripts, or unrelated page chrome.
- PHP should not own model calls. The Worker handles all model, retrieval, and
  rate-limiting concerns; PHP only renders the page shell.
- Public rollout should wait until grounded answer quality, citation precision,
  and refusal behavior meet the launch gates.
