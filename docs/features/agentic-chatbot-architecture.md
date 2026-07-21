# Ask Zico Architecture

> Last updated: 2026-07-21 | Status: Active

## Summary

Ask Zico is the launched Arabic-first, citation-bound assistant for
`madraset-elshamamsa.com`. The browser talks only to a site-owned PHP proxy.
That proxy establishes trusted caller and quota identities, then calls a
Cloudflare Worker that owns retrieval, model routing, citation validation,
fallback behavior, feedback, and observability.

This document describes the production architecture. The original private-beta
design, rejected Cloudflare AI Search experiment, and early evaluation records
remain indexed in [Ask Zico Historical Record](ask-zico-history.md).

## Product Boundary

The public PHP application owns the page, session context, Turnstile challenge,
and server-to-server Worker credential. The browser never receives a Worker
credential and cannot select evaluator-only controls or provide trusted quota
identities.

The Assistant Worker owns:

- caller-role authorization and capability checks;
- actor and network burst limits;
- exact model-quota reservation;
- Arabic normalization and semantic-domain routing;
- controlled vector, lexical, and metadata retrieval;
- hydration of original source text by stable `chunk_id`;
- answer-provider routing and server-side citation validation;
- conservative source-card, search, or handoff fallback;
- feedback, query events, provider attempts, quota outcomes, and CPU timing.

## Production Architecture

```mermaid
flowchart TB
    subgraph site["Madraset El Shamamsa"]
        visitor["Website visitor"] --> ui["Ask Zico Arabic UI"]
        ui --> proxy["PHP proxy<br/>session, identity, Turnstile"]
    end

    subgraph worker["Cloudflare Assistant Worker"]
        proxy --> access["Caller role and capability checks"]
        access --> limits["Burst limits and exact quota reservation"]
        limits --> route["Normalize Arabic and route semantic domains"]
        route --> retrieve["Controlled hybrid retrieval"]
        retrieve --> context["Hydrate original text by stable chunk ID"]
        context --> answer["Grounded answer provider router"]
        answer --> validate["Validate cited IDs against retrieved context"]
        validate --> outcome["Answer, source cards, site search, or handoff"]
    end

    subgraph evidence["Evidence plane"]
        sources["Public site content"] --> ingest["Deploy-time extraction and chunking"]
        ingest --> vector["Workers AI embeddings + Vectorize"]
        ingest --> kv["KV lexical shards + hydrated chunks"]
        vector --> retrieve
        kv --> retrieve
    end

    subgraph providers["Answer providers"]
        answer --> gemini["Quota-aware direct Gemini model ladder"]
        gemini -->|"provider failure or no capacity"| openrouter["OpenRouter fallback"]
        gemini --> answer
        openrouter --> answer
    end

    subgraph operations["Operational state"]
        limits --> d1["D1 quotas, feedback, query events, provider attempts"]
        validate --> d1
        d1 --> admin["Protected observability summary and dashboard"]
    end

    outcome --> proxy
    proxy --> ui
```

The runtime is workflow-first RAG, not a free-form multi-agent system. Each
request crosses explicit application-owned boundaries, and an unsupported
answer cannot bypass retrieval or citation validation.

## Caller Roles And Public Proxy

The Worker distinguishes callers by server-held credentials:

- `proxy`: public traffic forwarded by
  `madraset-elshamamsa.com/chatbot/ask-zico-message.php`;
- `eval`: retrieval and answer evaluation tooling with separate credentials and
  separate provider capacity;
- legacy beta access: temporary migration compatibility only.

The PHP proxy derives a privacy-preserving actor ID and network ID from trusted
server context. It ignores browser attempts to supply evaluator controls or
trusted identities. It also handles Turnstile verification when the network
burst limit requires a challenge.

Evaluator-only capabilities include retrieval-only responses, custom normalized
queries, and detailed retrieval debugging. The public proxy role cannot enable
them.

## Runtime Request Flow

For a normal public message:

1. The browser posts the message and optional follow-up context to the PHP
   proxy.
2. PHP validates and sanitizes the request, resolves the trusted client network,
   derives actor/network identities, and forwards the request with the private
   proxy token.
3. The Worker authenticates the caller, rejects disallowed capabilities, and
   enforces actor/network burst limits.
4. D1 atomically reserves the applicable actor, network, evaluator, and global
   model-quota windows before model work. A failed or unavailable reservation
   returns the configured non-model fallback.
5. The Worker normalizes the Arabic query, routes semantic domains, retrieves
   candidates, and hydrates original source text.
6. The answer provider receives a compact context built only from hydrated
   evidence.
7. The model returns prose plus cited chunk IDs. The Worker accepts only IDs
   present in the supplied context and constructs public citation objects from
   stored metadata.
8. The response returns through PHP to the browser. Query events and usage are
   scheduled for D1 without changing the user-facing response contract.

Follow-up questions retrieve again. Previously cited IDs may be hydrated to
preserve context, but a previous answer is never promoted into evidence.

## Retrieval And Evidence Contract

Retrieval uses application-owned stable identifiers throughout:

1. Normalize the query for Arabic and Egyptian-dialect search.
2. Route one or more internal semantic domains.
3. Generate the query embedding through the `ASSISTANT_AI` binding.
4. Query Vectorize with domain filtering when supported.
5. Run lean KV lexical and metadata fallback when the query or vector result
   requires exact-term support.
6. Fuse candidates by stable `chunk_id` and apply deterministic ranking rules.
7. Hydrate the selected records from `ASSISTANT_CHUNKS`.

`search_text` is normalized for retrieval. Original readable `text` is the only
text passed as answer evidence and surfaced in citation snippets. Vector IDs,
lexical records, follow-up citations, and KV lookup keys all use the same
application-owned `chunk_id`.

Current semantic-domain routes include Bible material, rites, hymns, history,
saints, and teaching/content. Feature flags can keep optional libraries quiet
until their ingestion and evaluation gates pass.

## Answer And Citation Contract

The answer layer is deterministic and evidence-bound:

- Direct Gemini is the primary provider path.
- D1 model-quota windows select the first configured Gemini model with available
  capacity.
- A provider-layer failure or exhausted direct-provider capacity can advance
  the Gemini ladder and then reach OpenRouter.
- A valid model-level unsupported result, invalid citation set, or missing
  evidence does not call another provider in search of a more confident answer.
- The model returns only `cited_chunk_ids`; it cannot construct trusted citation
  URLs, titles, or snippets.
- The Worker validates cited IDs against the exact answer context before
  constructing the response.

Provider model names and quota limits remain configuration, not architecture.
See `workers/assistant/wrangler.jsonc` and the ignored/secret environment for the
active deployment values.

## Conservative Fallback

The system fails closed when any required boundary cannot be satisfied:

- no sufficiently useful retrieved evidence;
- unavailable or unsafe quota reservation;
- missing provider configuration;
- exhausted provider capacity or provider failure;
- model-level unsupported answer;
- invalid, missing, or out-of-context citation IDs.

Depending on the failure and configured public mode, the response contains
retrieved source cards, a site-search action, or a concise handoff answer. An
unsupported answer is never returned merely because another model sounds more
confident.

## Feedback, Quotas, And Observability

The public page uses the same PHP proxy for messages, quota-status checks, and
thumbs feedback. The Worker stores feedback and query events in D1 and links
them by message/conversation identifiers where available.

D1 also records quota attempts, answer state, retrieval state, citation state,
semantic domains, source IDs, provider/model attempts, fallback reason, latency,
and Worker CPU phases. Protected endpoints expose an aggregate JSON summary and
an administrative dashboard. Evaluation traffic uses a separate caller role and
provider credentials so it does not silently consume public capacity.

## Ingestion

Ingestion is a deploy-time/offline workflow, not part of the public request:

1. Library generators extract public source material into citation-ready JSONL.
2. Records retain original `text` and create normalized `search_text`.
3. KV preparation builds full chunk lookup records, lean domain lexical shards,
   and metadata records.
4. Embedding preparation creates Vectorize records whose vector IDs equal
   `chunk_id`.
5. Retrieval and answer evals verify each library before feature flags expose it
   to public routing.

The indexed corpus excludes private account/session data, operational secrets,
repo-only plans, deployment configuration, and internal scripts.

## Runtime Endpoints

| Endpoint | Caller | Purpose |
| --- | --- | --- |
| `GET /health` | operational | Worker health |
| `POST /api/assistant/message` | proxy, eval | Retrieval and grounded response |
| `POST /api/assistant/quota-status` | proxy, eval | Current caller quota state |
| `POST /api/assistant/feedback` | proxy, eval | Message-linked thumbs feedback |
| `POST /debug/retrieval` | eval/legacy only | Detailed retrieval diagnostics |
| `GET /api/assistant/observability/summary` | admin | Protected aggregate events |
| `GET /admin/assistant/observability` | admin | Protected dashboard |

## Current Deployment Status

Ask Zico launched publicly on 2026-07-18 and was announced on 2026-07-19. The
private-beta architecture is historical context; the PHP proxy is now the
public boundary, while the Worker remains the single owner of retrieval,
grounding, quotas, feedback, and operational behavior.

## Sources Of Truth

Treat these as authoritative for current behavior:

- [Ask Zico Technical Overview](../Platform/ask-zico-overview.md)
- [Ask Zico Operations](../Platform/ask-zico-operations.md)
- [Ask Zico Security and Quotas](../Platform/ask-zico-security.md)
- [`workers/assistant/src/index.ts`](../../workers/assistant/src/index.ts)
- [`workers/assistant/src/retrieval.ts`](../../workers/assistant/src/retrieval.ts)
- [`workers/assistant/src/answer.ts`](../../workers/assistant/src/answer.ts)
- [`workers/assistant/wrangler.jsonc`](../../workers/assistant/wrangler.jsonc)
- [`madraset-elshamamsa.com/chatbot/ask-zico-message.php`](../../madraset-elshamamsa.com/chatbot/ask-zico-message.php)
- [`scripts/generate-rag-jsonl.mjs`](../../scripts/generate-rag-jsonl.mjs)
- [`scripts/prepare-assistant-kv-bulk.mjs`](../../scripts/prepare-assistant-kv-bulk.mjs)
- [`scripts/prepare-vectorize-embeddings.mjs`](../../scripts/prepare-vectorize-embeddings.mjs)

## Open Questions And Risks

- Broader libraries remain gated by ingestion quality, retrieval evaluation, and
  answer/citation evaluation rather than by code availability alone.
- Provider model names, quotas, and prices are volatile deployment settings and
  must not be treated as permanent architectural constants.
- Exact quota reservation depends on the current D1 migrations being applied;
  deployment does not apply production SQL automatically.
- The legacy beta-token path should remain temporary and be removed after every
  supported caller has migrated to role-specific credentials.
- This document must be refreshed when the public proxy boundary, caller roles,
  retrieval contract, supported corpus, or provider/fallback policy changes.
