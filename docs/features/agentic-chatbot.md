# Agentic Website Chatbot Architecture

## Summary

Build a **private-beta, Arabic-first, cite-bound public guide** for `madraset-elshamamsa.com`. The first version should answer questions from public site content, cite trusted pages, suggest next links, and prefill contact handoff text. It should not send emails, access user accounts, or replace the existing site-wide menu chatbot until beta evals pass.

NotebookLM is useful for internal exploration, but not as the production chatbot: it is source/notebook oriented, has source/query limits, and does not give us website UX, safe tools, telemetry, routing, or Braintrust eval control.

## Architecture

- Use a **workflow-first RAG service**, not a free-form multi-agent system:
  1. Normalize Arabic query and classify intent.
  2. Retrieve public content.
  3. Generate a short Arabic answer with citations.
  4. Validate citation/grounding confidence.
  5. Return suggested links or contact-form prefill action.
  6. Log redacted trace and feedback hooks.

- Runtime: **Cloudflare Worker** behind a private beta route, e.g. `/chatbot/ai-beta` and `/api/assistant/message`.
- Vector/search: **Cloudflare AI Search / Vectorize primary**.
  - Use Algolia exports as metadata spine.
  - Enrich with full text from high-value public article/lesson pages and structured JSON/HTML sources.
  - Keep Upstash Vector as fallback only if Cloudflare fails Arabic retrieval quality, metadata filtering needs, or ingestion ergonomics.
- LLMs: **OpenRouter cheap + escalation**.
  - Cheap model handles normal answers.
  - Escalate when retrieval is weak, citation confidence is low, topic is sensitive, or user asks for nuanced explanation.
  - Use `require_parameters`, structured outputs where needed, and provider data-policy controls.
- Observability/evals: **Braintrust baseline from day one**.
  - Offline evals before deploy.
  - Online scoring on sampled beta traces.
  - User feedback feeds future eval datasets.

## Interfaces

- `POST /api/assistant/message`
  - Input: `conversation_id`, `message`, `page_context`, `locale="ar"`.
  - Output: `answer`, `citations[]`, `suggested_actions[]`, `confidence`, `trace_id`.
- `POST /api/assistant/feedback`
  - Input: `trace_id`, `rating`, optional reason, clicked citations.
- RAG chunk schema:
  - `doc_id`, `chunk_id`, `url`, `title`, `library`, `section`, `language`, `source_hash`, `text`, `updated_at`.
- Allowed MVP actions:
  - `navigate_to_url`
  - `show_search_results`
  - `prefill_contact_message`
- Disallowed MVP actions:
  - Sending emails directly
  - Account/session tools
  - SQL/admin/content mutation
  - Answers from internal repo docs

## Guardrails

- Answer only from retrieved public sources; refuse or hand off when evidence is insufficient.
- Show 2-4 citations for normal answers.
- Preserve Coptic/hymn terms instead of over-translating them.
- Strip scripts/unsafe HTML from indexed content.
- Redact emails, phone numbers, and names from logged traces where possible.
- Rate-limit beta API through Cloudflare; keep all model/vector keys server-side.
- Keep existing chatbot untouched until beta passes launch gates.

## Added-Value Roadmap

- Learning-path suggestions: “اقرأ بعد كده…” based on public content relationships.
- Seasonal guide: fast/feast/occasion-aware links to hymns, rites, articles, and lessons.
- Support triage: cluster unanswered questions and negative feedback into content gaps.
- Search improvement: use common user questions to improve Arabic synonyms and page metadata.
- Later authenticated mode: lesson progress-aware help and quiz practice, after public RAG is stable.

## Test Plan

- Create Braintrust dataset with at least 100 Arabic questions across hymns, rites, Coptic, Bible summaries, sermons, cartoons, and e-learning.
- Score:
  - Retrieval relevance: relevant source in top 5 >= 85%.
  - Citation precision >= 90%.
  - Grounded answer pass >= 90%.
  - Refusal/handoff pass >= 95% for missing, private, or sensitive questions.
  - Tool suggestion validity >= 95%.
- Private beta launch gate: grounded answers are the strongest criterion, ahead of speed/cost.
- Verification later: Worker tests, ingestion dry run, Braintrust eval run, and site build where frontend files change.

## Implementation Files Later

Likely files after approval:
- New architecture doc under `docs/Platform/`.
- New Worker project under a dedicated `cloudflare/` or `workers/` folder.
- New private beta UI files under `madraset-elshamamsa.com/chatbot/`.
- New ingestion/eval scripts for public content extraction and Braintrust datasets.

Implementation should wait for the repo approval keyword, likely `ARCHITECTURE_APPROVED` because this introduces a new runtime and cross-cutting AI architecture.

## References Checked

- [Cloudflare AI Search](https://developers.cloudflare.com/ai-search/)
- [Cloudflare Vectorize](https://developers.cloudflare.com/vectorize/get-started/intro/)
- [Upstash Vector filtering](https://upstash.com/docs/vector/features/filtering)
- [Upstash hybrid indexes](https://upstash.com/docs/vector/features/hybridindexes)
- [OpenRouter provider routing](https://openrouter.ai/docs/features/provider-routing)
- [Braintrust evaluations](https://www.braintrust.dev/docs/evaluate)
- [NotebookLM source limits](https://support.google.com/notebooklm/answer/16215270)
