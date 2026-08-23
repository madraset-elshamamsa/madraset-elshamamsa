# Ask Zico Technical Overview

> Last updated: 2026-08-23 | Status: Release candidate

## Summary

Ask Zico is the public, Arabic-and-English, citation-bound assistant for Madraset El Shamamsa. It answers from retrieved public site material, returns structured citations for supported answers, and returns a conservative source or handoff state when evidence is not strong enough. Arabic remains the sole corpus and source-metadata language.

The product launched on 2026-07-18, with the public announcement following on 2026-07-19. This document is the current maintenance entry point; historical design and experiment records remain available separately.

## Product Boundary

```text
Browser -> /chatbot/ask-zico-message.php -> Assistant Worker -> retrieval and answer providers
```

The PHP endpoint is the public boundary. It validates the site context, derives privacy-preserving quota identities, and keeps Worker credentials out of the browser. The Cloudflare Worker owns message-language detection, English-to-Arabic retrieval translation, query normalization, semantic-domain routing, retrieval, evidence hydration, answer generation, citation validation, feedback, and observability.

The browser does not call the Worker directly. The Worker accepts only cited `chunk_id` values from the retrieved set, then constructs public citation objects itself.

`POST /api/assistant/message` uses `locale` only for the interface locale (`ar` or `en`).
The response includes `detected_language` (`ar`, `en`, or `unsupported`) and
`answer_language` (`ar` or `en`). Message language, rather than interface locale, selects
the answer language. Proxy callers cannot supply the internal Arabic `retrieval_query` or
request translation diagnostics.

## Retrieval and Grounding Contract

- `search_text` may be normalized for Arabic and Egyptian-dialect retrieval.
- Arabic messages pass through to retrieval. English messages are translated to an internal
  Arabic retrieval query before retrieval; retrieval never receives English.
- Original readable `text` is the only source used for answer context and user-facing citations.
- Vectorize candidates retain the application-owned `chunk_id`; lexical candidates and semantic-domain routing supplement vector retrieval.
- Weak retrieval, invalid citations, unavailable answer capacity, or provider failure return a conservative fallback rather than an unsupported answer.
- The grounded answer call writes Arabic or English directly. There is no output-translation
  call, and Coptic terms, hymn titles, proper names, and quoted terms must remain exact.

Semantic domains are internal routing and evaluation labels. Current routes cover Bible, rites (`taqs`), hymns (`al7an`), and teaching/content (`ta3lim`); answer coverage remains bounded by the indexed public corpus available to the selected route.

## Current Runtime Surface

The Worker exposes `GET /health`, message and feedback endpoints, a quota-status endpoint, and protected observability endpoints. Public PHP traffic uses the proxy caller role; evaluation tooling uses a separate evaluator role. Rate limits, daily quota reservation, and model-provider quota routing are product controls, not optional UI behavior.

## Multilingual behavior

The interface and message languages are limited to Arabic and English. `Accept-Language`
chooses the initial interface locale. An explicit AR/EN selection is saved in browser storage
and takes precedence on later visits. The active locale controls visible chrome, document
`lang` and `dir`, and the request `locale`.

Direct Gemini translates English retrieval queries to Arabic. The configured OpenRouter
path is the provider-failure fallback. If translation is unavailable, processing stops before
retrieval and the user gets retry guidance. Unsupported languages also stop before retrieval
or model use and return Arabic guidance to retry in Arabic or English.

Citation cards intentionally remain canonical: Arabic titles, Arabic snippets, and original
URLs are shown in both interface locales. Article/metadata translation, a translated corpus,
and output translation are out of scope.

Worker v1.1 observability records UI locale, detected language, answer language, translation
status, and translation latency without storing a second copy of translated text. Its schema
migration and deployment are manual operational checkpoints owned by the standalone
[Ask Zico repository](https://github.com/madraset-elshamamsa/ask-zico).

## Where To Start

- [Ask Zico Operations](ask-zico-operations.md) for local work, rollout, evals, triage, and verification.
- [Ask Zico Security and Quotas](ask-zico-security.md) for caller roles, identity, rate limits, and rollout security.
- [Repository Integration](ask-zico-integration.md) for the pinned standalone checkout, contract tests, and ownership boundary.
- [Standalone Worker README](https://github.com/madraset-elshamamsa/ask-zico) for endpoints, configuration, deployment, and Worker commands.
- [Ask Zico Historical Record](../features/ask-zico-history.md) for the original private-beta plan, AI Search diagnostic, and early eval evidence.

## Maintenance Rule

Treat the pinned standalone Worker release, its OpenAPI contract, the security guide, and evaluated corpus artifacts as sources of truth for operational claims. Update this overview when a public boundary, retrieval contract, caller role, supported corpus, repository pin, or production rollout state changes.
