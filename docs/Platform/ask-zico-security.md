# Ask Zico Security and Quotas

> Last updated: 2026-08-09 | Status: Active

## Summary

Ask Zico is launched. Its public endpoint is PHP; browsers never call the Worker directly:

```text
Browser -> /chatbot/ask-zico-message.php -> Assistant Worker -> model provider
```

PHP owns caller identity and keeps Worker credentials server-side. Evaluations use a separate Worker credential, quota, and provider credentials.

## Caller roles

| Caller | Worker header | Capabilities |
| --- | --- | --- |
| PHP proxy | `x-assistant-proxy-token` | Public messages, feedback, quota status |
| Evaluation scripts | `x-assistant-eval-token` | Answer evals, retrieval-only, debug and custom retrieval queries |

The Worker rejects ambiguous credentials. Public CORS is disabled.

## Visitor identity

PHP ignores browser-provided user and device IDs for quota decisions.

- Authenticated visitors use the server-validated PHP user ID, HMACed before forwarding.
- Anonymous visitors receive a random signed `HttpOnly`, `Secure`, `SameSite=Lax` cookie.
- The secondary network guard is an HMAC of exact IPv4 or IPv6 `/64`.
- Raw IP addresses are never forwarded to the Worker or stored in quota counters.
- `CF-Connecting-IP` is used only when the direct peer is in Cloudflare's published proxy ranges.

Normal visitors see no challenge. Turnstile loads only after a suspicious network burst; its short-lived verification cookie does not override daily limits.

## Limits

Before retrieval, Worker Rate Limiting bindings enforce burst protection:

- Actor: 6 requests per minute.
- Network: 30 requests per minute.

Before any model-capable request, conditional D1 writes reserve exact daily capacity:

- Public actor: 50/day.
- Anonymous network: 150/day.
- Public global: 650/day.
- Evaluation global: 250/day.

D1 and provider-quota storage errors fail closed to search-only fallback. Evaluation provider credentials and provider quota windows are separate from public traffic.

## Required configuration

PHP secrets:

- `ASSISTANT_PROXY_TOKEN`
- `ASSISTANT_IDENTITY_SECRET`
- `ASSISTANT_TURNSTILE_SITE_KEY`
- `ASSISTANT_TURNSTILE_SECRET_KEY`
- `ASSISTANT_TURNSTILE_HOSTNAME`

Worker secrets:

- `ASSISTANT_PROXY_TOKEN`
- `ASSISTANT_EVAL_TOKEN`
- `ASSISTANT_EVAL_GEMINI_API_KEY`
- `ASSISTANT_EVAL_OPENROUTER_API_KEY`
- `ASSISTANT_ADMIN_TOKEN` only for protected observability administration

Evaluation scripts read `ASSISTANT_EVAL_TOKEN`.

## Repository-boundary verification

1. Pin a reviewed standalone Ask Zico tag and full SHA.
2. Run the deterministic contract integration for message, quota, feedback, negative, unavailable-upstream, and contract-version paths.
3. Verify anonymous/authenticated browser calls, retrieval-only evals, quotas, and fallback behavior before production rollout.
4. Keep the removed beta token and duplicate Worker path absent; rotate proxy/evaluation tokens independently.
5. Monitor burst denials, D1 quota denials, Turnstile failures, and provider reservations.

## Related files

- `madraset-elshamamsa.com/chatbot/ask-zico-message.php`
- `madraset-elshamamsa.com/php/assistant_security.php`
- [Standalone authentication](https://github.com/madraset-elshamamsa/ask-zico/blob/main/worker/src/auth.ts)
- [Standalone quota reservation](https://github.com/madraset-elshamamsa/ask-zico/blob/main/worker/src/quota-reservation.ts)
- [Standalone burst limits](https://github.com/madraset-elshamamsa/ask-zico/blob/main/worker/src/burst-limit.ts)
- `.local/ask-zico/worker/wrangler.jsonc` (ignored local deployment configuration)

## Open risks

- Turnstile widget creation and production secret provisioning are operational steps and are not completed by source changes alone.
- The website and Worker repositories require coordinated tag/SHA and contract-version review until cross-repository CI is introduced.
