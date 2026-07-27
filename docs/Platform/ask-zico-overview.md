# Ask Zico Technical Overview

> Last updated: 2026-07-26 | Status: Active

## Summary

Ask Zico is the public, Arabic-and-English, citation-bound assistant for Madraset El Shamamsa. It answers from retrieved public site material, returns structured citations for supported answers, and returns a conservative source or handoff state when evidence is not strong enough. Arabic remains the sole corpus and source-metadata language.

The product launched on 2026-07-18, with the public announcement following on 2026-07-19. This document is the current maintenance entry point; historical design and experiment records remain available separately.

## Product Boundary

```text
Browser -> /chatbot/ask-zico-message.php -> Assistant Worker -> retrieval and answer providers
```

The PHP endpoint is the public boundary. It validates the site context, derives privacy-preserving quota identities, and keeps Worker credentials out of the browser. The Cloudflare Worker owns message-language detection, English-to-Arabic retrieval translation, query normalization, semantic-domain routing, retrieval, evidence hydration, answer generation, citation validation, feedback, and observability.

The browser does not call the Worker directly. The Worker accepts only cited `chunk_id` values from the retrieved set, then constructs public citation objects itself.

`POST /api/assistant/message` keeps `locale` as the interface locale and accepts
only `ar` or `en`. It is independent from message-language detection. Public
responses add:

| Field | Values | Meaning |
|---|---|---|
| `detected_language` | `ar`, `en`, `unsupported` | Language classification of the current message |
| `answer_language` | `ar`, `en` | Required language of the answer or fallback |

Proxy callers cannot supply `retrieval_query`, request evaluator debug, or see
translation-provider diagnostics. Those controls remain internal/evaluator-only.

## Retrieval and Grounding Contract

- `search_text` may be normalized for Arabic and Egyptian-dialect retrieval.
- Arabic messages reach retrieval directly. English messages first produce an
  internal Arabic `retrieval_query`; retrieval never receives English.
- Original readable `text` is the only source used for answer context and user-facing citations.
- Vectorize candidates retain the application-owned `chunk_id`; lexical candidates and semantic-domain routing supplement vector retrieval.
- Weak retrieval, invalid citations, unavailable answer capacity, or provider failure return a conservative fallback rather than an unsupported answer.
- The grounded answer call writes Arabic or English directly according to
  `answer_language`; there is no output-translation call.
- Coptic terms, hymn titles, names, and quoted terms are preserved exactly.

Semantic domains are internal routing and evaluation labels. Current routes cover Bible, rites (`taqs`), hymns (`al7an`), and teaching/content (`ta3lim`); answer coverage remains bounded by the indexed public corpus available to the selected route.

## Current Runtime Surface

The Worker exposes `GET /health`, message and feedback endpoints, a quota-status endpoint, and protected observability endpoints. Public PHP traffic uses the proxy caller role; evaluation tooling uses a separate evaluator role. Rate limits, daily quota reservation, and model-provider quota routing are product controls, not optional UI behavior.

## Multilingual Behavior

The interface and message languages are limited to Arabic and English. Browser
`Accept-Language` chooses the first UI locale; a saved explicit switcher choice
takes precedence. The selected locale controls interface copy, document `lang`
and `dir`, and the request `locale`. Each answer still follows the language of
its message.

For English messages, direct Gemini translates only the retrieval query to
Arabic. Existing OpenRouter configuration is used as resilience fallback for
translation provider failures. Missing configuration or failure of both
providers stops before retrieval and returns English retry guidance with
`detected_language: "en"` and `answer_language: "en"`. Unsupported message
languages also stop before retrieval and any model call, returning Arabic
guidance with `detected_language: "unsupported"` and `answer_language: "ar"`.

Citation cards do not follow the UI locale. Their titles, snippets, and original
URLs remain canonical Arabic in both Arabic and English interfaces. Article and
metadata translation, an output-translation call, and a translated corpus are
out of scope.

Proposed migration
[`0010_add_assistant_language_observability.sql`](../../workers/assistant/migrations/0010_add_assistant_language_observability.sql)
adds UI locale, detected language, answer language, translation status, and
translation latency to query events. It does not store a second translated-text
copy. The migration is review-only until it is applied manually after explicit
approval; Worker deployment does not execute it.

The bilingual retrieval gate is
[`assistant-bilingual-retrieval-eval.jsonl`](../../scripts/evals/assistant-bilingual-retrieval-eval.jsonl).
It contains exactly 25 AR/EN pairs; both sides must retrieve their shared Arabic
source in the top five. It covers Coptic, hymn titles, proper names, weak
retrieval, and liturgical-refusal prompts.

## Where To Start

- [Ask Zico Operations](ask-zico-operations.md) for local work, rollout, evals, triage, and verification.
- [Ask Zico Security and Quotas](ask-zico-security.md) for caller roles, identity, rate limits, and rollout security.
- [Assistant Worker README](../../workers/assistant/README.md) for endpoints, configuration, and local Worker commands.
- [Ask Zico Historical Record](../features/ask-zico-history.md) for the original private-beta plan, AI Search diagnostic, and early eval evidence.

## Maintenance Rule

Treat current Worker code, `wrangler.jsonc`, the security guide, and evaluated corpus artifacts as sources of truth for operational claims. Update this overview when a public boundary, retrieval contract, caller role, supported corpus, or production rollout state changes.
