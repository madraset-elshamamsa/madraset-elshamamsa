# Ask Zico Security and Quotas

> Last updated: 2026-07-20 | Status: Active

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
| Legacy rollout | `x-assistant-beta-token` | Temporary compatibility only; revoke after migration |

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
- `BETA_ACCESS_TOKEN` only during migration

Evaluation scripts read `ASSISTANT_EVAL_TOKEN`.

## Rollout

1. Provision the new Worker secrets and rate-limit bindings.
2. Deploy Worker compatibility support while the legacy token still works.
3. Deploy PHP with the proxy token and identity secret.
4. Switch evaluation environments to the eval token and eval provider credentials.
5. Verify anonymous/authenticated browser calls, retrieval-only evals, quotas, and fallback behavior.
6. Revoke `BETA_ACCESS_TOKEN`, remove the PHP fallback, and remove the legacy Worker path.
7. Monitor burst denials, D1 quota denials, Turnstile failures, and provider reservations.

## Related files

- `madraset-elshamamsa.com/chatbot/ask-zico-message.php`
- `madraset-elshamamsa.com/php/assistant_security.php`
- `workers/assistant/src/auth.ts`
- `workers/assistant/src/quota-reservation.ts`
- `workers/assistant/src/burst-limit.ts`
- `workers/assistant/wrangler.jsonc`

## Open risks

- Turnstile widget creation and production secret provisioning are operational steps and are not completed by source changes alone.
- Legacy-token compatibility remains intentionally permissive until the migration is verified; it must be revoked promptly.


