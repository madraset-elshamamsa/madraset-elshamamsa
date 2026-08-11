# Assistant Observability

  Last updated: 2026-07-24 | Status: Active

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
- Worker JS CPU timing: `worker_cpu_ms`, `worker_cpu_over_budget`, and `worker_cpu_phases_json`

Raw query text is kept for early beta debugging. Grounded responses store only a
1,200-character answer preview and an explicit truncation flag; full answer text
is never stored. A daily Worker cron clears previews after 90 days while retaining
the non-text telemetry needed for historical aggregates.

## Dashboard

The Worker exposes two admin surfaces protected by `ASSISTANT_ADMIN_TOKEN`:

- `GET /api/assistant/observability/summary?range=24h|7d|30d&topic=<domain>&answer_state=all|answered|unanswered&feedback=all|up|down|unrated`
- `GET /admin/assistant/observability?range=7d&token=<ASSISTANT_ADMIN_TOKEN `

The JSON endpoint accepts `x-assistant-admin-token`. The HTML dashboard also
accepts the token as a query parameter so it can be opened directly in a browser.
Treat that URL as sensitive because it may appear in browser history.

The dashboard uses bookmarkable URL filters, quick views for unanswered and thumbs-down events, and a native collapsible filter sheet on phones. Expanding a recent event reveals its escaped answer preview, reason, topic, rating, and timing.

Dashboard shows:

- total queries, answered count, retrieved-reference count, cited-reference count
- likes, dislikes, and neutral responses
- recent events with user ID or `N/A` and expandable answer previews
- unanswered queries grouped by failure reason
- semantic-domain aggregates
- source aggregates by doc ID JSON
- Worker CPU over-budget count, percentage, recent over-budget events, and worst recorded phase

## D1 Schema

The D1 migration is:

- `worker/migrations/0002_create_assistant_observability.sql` in the standalone Ask Zico repository
- `worker/migrations/0005_add_assistant_cpu_observability.sql` in the standalone Ask Zico repository
- `worker/migrations/0009_add_assistant_answer_preview.sql` in the standalone Ask Zico repository

Do not apply migrations remotely without explicit migration approval. Migration `0005` adds the CPU budget columns used by the dashboard; migration `0009` adds answer-preview fields. The Worker logging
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
6. Open `/admin/assistant/observability?range=24h&token=<token ` for a manual
   dashboard check.
7. Like or dislike one answer and confirm the summary count updates.
8. Open the dashboard on desktop and a phone width; test duration, topic, answer state, and feedback filters.
9. Confirm the daily `17 3 * * *` Worker schedule clears previews older than 90 days without deleting telemetry.


## Cost Controls And Alerts

The assistant has optional economic controls for public launch. They are disabled
unless configured on the Worker:

- `ASSISTANT_COMPACT_CONTEXT_ENABLED=true` with `ASSISTANT_CONTEXT_TOP_K=5` is
  the recommended prompt-cost setting after eval approval.
- `ASSISTANT_ACTOR_DAILY_MODEL_LIMIT`, `ASSISTANT_NETWORK_DAILY_MODEL_LIMIT`, `ASSISTANT_GLOBAL_DAILY_MODEL_LIMIT`,
  and `ASSISTANT_GLOBAL_MONTHLY_MODEL_LIMIT` cap model calls before Gemini or OpenRouter.
- `ASSISTANT_MONTHLY_BUDGET_USD` and `ASSISTANT_ESTIMATED_MODEL_COST_USD`
  provide an app-level spend estimate for the admin dashboard and alerts.
- `ASSISTANT_FALLBACK_ONLY_MODE=true` disables model calls and keeps source-card
  fallback available.

When a quota or storage gate blocks a model-capable request, the Worker skips retrieval and model access and returns a friendly retrieval-only response with source links and the
site search link. This protects OpenRouter spend without turning the assistant
into a hard error.

Budget alerts are app-level D1 alerts, not provider billing alerts. The Worker
records daily/monthly usage in `assistant_usage_counters` and sends a threshold
alert once per period/metric/threshold using `assistant_budget_alerts`. Alert
email is sent through the protected PHP endpoint:

- `madraset-elshamamsa.com/php/resend/send-assistant-alert.php`

Required Worker settings for email alerts:

- `ASSISTANT_ALERT_WEBHOOK_URL`
- `ASSISTANT_ALERT_WEBHOOK_SECRET`
- `ASSISTANT_ALERT_EMAIL_TO`
- `ASSISTANT_ALERT_THRESHOLDS=80,90,100`

Cloudflare Notifications can still be used for account-level notifications, but
it may not express this app-specific rule: "assistant model answers consumed".
OpenRouter exposes a credits endpoint for provider-side balance checks, which is
useful later for scheduled external monitoring. D1 counters remain the source of
truth for product behavior because fallback responses do not spend OpenRouter
credits.

## Public Proxy And Prompt Limits

The browser-facing Ask Zico page posts to `madraset-elshamamsa.com/chatbot/ask-zico-message.php`, not directly to the Worker. PHP keeps `ASSISTANT_PROXY_TOKEN` server-side, ignores browser-provided quota IDs, and forwards only server-derived actor/network identities. Evaluation scripts use a separate `ASSISTANT_EVAL_TOKEN` and separate provider credentials.

Prompt limits are enforced in both layers:

- current user message: 800 characters
- follow-up previous user message: 1200 characters
- follow-up previous assistant answer: 1200 characters
- follow-up cited chunk IDs: 4 IDs

The frontend also sets `maxlength="800"` and shows the remaining character count near the textarea.

## Worker CPU Budget

The Worker records lightweight synchronous-phase timing in `debug.worker_cpu`. The target is normal Worker JS CPU below 8 ms per invocation, excluding remote I/O waits where practical. The measured phases include parse/validation, normalization/routing, vector hydration, lexical/metadata scoring, answer context/response build, and observability scheduling.

Requests with `worker_cpu_ms   8` are flagged in D1 and surfaced in the admin dashboard. Use this as an operational signal; retrieval quality should be checked with evals before changing ranker behavior to reduce CPU.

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

- [Standalone Ask Zico repository](https://github.com/madraset-elshamamsa/ask-zico)
- `.local/ask-zico/worker/src/observability.ts` in a bootstrapped local checkout
- `.local/ask-zico/worker/src/index.ts` in a bootstrapped local checkout
- `.local/ask-zico/worker/src/feedback.ts` in a bootstrapped local checkout
- `madraset-elshamamsa.com/chatbot/ask-zico-page.php`
- `madraset-elshamamsa.com/chatbot/ai-beta.js`
- `madraset-elshamamsa.com/chatbot/ask-zico-message.php`
- `scripts/rate_limit_probe.py`
- `docs/features/agentic-chatbot-architecture.md`
- `docs/features/agentic-chatbot-implementation-plan.md`

## Open Questions / Risks

- Token-in-query dashboard access is convenient but sensitive. Prefer the JSON
  endpoint with the admin header for automation.
- D1 JSON arrays are good enough for v1 aggregates, but deeper source/domain
  analytics may eventually need normalized child tables or an external analytics
  warehouse.
- Add retention/deletion policy after beta usage volume is clearer.

