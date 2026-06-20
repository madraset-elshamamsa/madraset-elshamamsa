# Assistant Observability

> Last updated: 2026-06-20 | Status: Active

## Summary

The assistant uses Cloudflare D1 as the first observability store. This keeps
chat telemetry close to the Worker that already owns retrieval, answer creation,
and feedback writes. MySQL is not used for v1 assistant observability, and
Braintrust remains deferred until beta data shows which traces and eval datasets
are worth formalizing.

## What Is Logged

The Worker writes one `assistant_query_events` row for every valid authenticated
message request. The row records:

- user identity: site `user_id` when PHP can identify it, otherwise `NULL` / `N/A`
- session and conversation identifiers from the beta browser client
- timestamp, page URL, page title, locale, raw query, and normalized query
- `answered`, `retrieved_references`, and `cited_references` booleans
- confidence, answer mode, failure reason, retrieval mode, and latency
- semantic domains, doc IDs, chunk IDs, and citation URLs as compact JSON arrays
- mirrored feedback rating when a matching thumbs up/down event arrives

Raw query text is kept for early beta debugging. Full answer text is not stored
in v1; the response metadata, source IDs, and feedback are enough to diagnose
most retrieval and answer-quality issues while avoiding unnecessary retention of
model output.

## Dashboard

The Worker exposes two admin surfaces protected by `ASSISTANT_ADMIN_TOKEN`:

- `GET /api/assistant/observability/summary?range=24h|7d|30d`
- `GET /admin/assistant/observability?range=7d&token=<ASSISTANT_ADMIN_TOKEN>`

The JSON endpoint accepts `x-assistant-admin-token`. The HTML dashboard also
accepts the token as a query parameter so it can be opened directly in a browser.
Treat that URL as sensitive because it may appear in browser history.

Dashboard v1 shows:

- total queries, answered count, retrieved-reference count, cited-reference count
- likes, dislikes, and neutral responses
- recent events with user ID or `N/A`
- unanswered queries grouped by failure reason
- semantic-domain aggregates
- source aggregates by doc ID JSON

## D1 Schema

The D1 migration is:

- `workers/assistant/migrations/0002_create_assistant_observability.sql`

Do not apply it remotely without explicit migration approval. The Worker logging
path is best-effort: if D1 is missing or the insert fails, the chat response still
returns to the user.

The existing feedback table remains the durable thumbs source. Feedback writes
also update the matching query event by `message_id` so dashboard reads do not
need to join tables for the common case.

## Rollout Checklist

1. Set `ASSISTANT_ADMIN_TOKEN` as a Worker secret before exposing the dashboard.
2. Apply the D1 migration after explicit migration approval.
3. Deploy the assistant Worker.
4. Send one beta chatbot query from a logged-in user and one from a logged-out
   browser session.
5. Open `/api/assistant/observability/summary?range=24h` with the
   `x-assistant-admin-token` header and confirm the new rows appear.
6. Open `/admin/assistant/observability?range=24h&token=<token>` for a manual
   dashboard check.
7. Like or dislike one answer and confirm the summary count updates.

## Braintrust Decision

Braintrust is useful later for searchable traces, online scoring, and eval
dataset growth. It is intentionally not part of this v1 implementation because
D1 now covers the immediate product questions:

- What are users asking?
- Which questions are unanswered?
- Are references being retrieved and cited?
- Which semantic domains and sources are producing downvotes?
- How does answer performance change over time?

Revisit Braintrust when real beta logs are large enough to seed curated evals or
when D1 aggregates are no longer enough to debug prompt/retrieval/model spans.

## Related Files

- `workers/assistant/src/observability.ts`
- `workers/assistant/src/index.ts`
- `workers/assistant/src/feedback.ts`
- `workers/assistant/migrations/0002_create_assistant_observability.sql`
- `madraset-elshamamsa.com/chatbot/ai-beta.php`
- `madraset-elshamamsa.com/chatbot/ai-beta.js`
- `docs/features/agentic-chatbot-architecture.md`
- `docs/features/agentic-chatbot-implementation-plan.md`

## Open Questions / Risks

- Token-in-query dashboard access is convenient but sensitive. Prefer the JSON
  endpoint with the admin header for automation.
- D1 JSON arrays are good enough for v1 aggregates, but deeper source/domain
  analytics may eventually need normalized child tables or an external analytics
  warehouse.
- Add retention/deletion policy after beta usage volume is clearer.
