# Assistant Worker

Cloudflare Worker for the launched Ask Zico service. The pre-launch design and experiment record is indexed in `docs/features/ask-zico-history.md`.

This Worker intentionally exposes only:

- `GET /health`
- `POST /api/assistant/message`

It classifies Arabic and English messages, translates English retrieval queries
to Arabic, retrieves candidate chunks through a controlled boundary, hydrates
original source text by stable `chunk_id`, and asks the grounded answer model to
answer directly in the message language. Direct Google Gemini is the primary
model provider; OpenRouter Gemini is the provider-failure fallback. The model
returns only `cited_chunk_ids`, and the Worker hydrates public citation objects
from retrieved chunks. Weak retrieval, missing configuration, provider failure,
wrong-language output, or citations outside the retrieved set produce a
conservative handoff rather than an unsupported answer.

## Retrieval Direction

Cloudflare AI Search is no longer the primary P0.3 retrieval backend. The
[post-mortem](../../docs/features/agentic-chatbot-ai-search-postmortem.md) showed
that AI Search did not preserve the P0 identity and recall requirements.

The current Worker expects controlled retrieval components instead:

- `ASSISTANT_AI`: embedding binding for the normalized query.
- `ASSISTANT_VECTORIZE`: Vectorize index where each vector ID is the original
  `chunk_id`.
- `ASSISTANT_CHUNKS`: JSON lookup store keyed by `chunk_id`, plus a
  `lexical:wa3zat` entry for the lexical fallback corpus.

The response must surface hydrated `text`, never normalized `search_text`.

## Answer Generation

P0.4 uses direct Google Gemini as the primary answer provider. When `ASSISTANT_GEMINI_QUOTA_ROUTING_ENABLED=true`, D1 minute/day quota windows choose the first configured Gemini model with available RPM/RPD capacity before OpenRouter is considered. OpenRouter Gemini 2.5 Flash-Lite is only used after the direct Gemini pool is exhausted or unavailable because of provider-layer failures such as `429`, transient HTTP failure, fetch error, or malformed/empty provider content.

The answer call is deterministic (`temperature: 0`) and retries once when the
model response is not parseable JSON or when the answer appears cut off. Direct
Gemini provider failures are retried separately before the OpenRouter fallback is
used. Model-level answers such as `NOT_FOUND_IN_BATCH`, invalid answer JSON, or
missing citations do not trigger OpenRouter fallback.

Non-secret settings:

- `ASSISTANT_GEMINI_MODEL`: direct Gemini model ID when no ladder/quota routing is configured. Defaults to
  `gemini-3.1-flash-lite`.
- `ASSISTANT_GEMINI_MODEL_LADDER`: optional comma-separated direct Gemini
  provider-failure ladder, for example
  `gemini-3.1-flash-lite,gemini-2.5-flash-lite,gemini-3-flash-preview,gemini-3.5-flash,gemini-2.5-flash`. When set, each listed model is
  tried once, in order, before OpenRouter fallback. Model-level unsupported
  answers such as `NOT_FOUND_IN_BATCH` do not advance the ladder.
- `ASSISTANT_GEMINI_MODEL_QUOTAS`: optional comma-separated quota config in
  `model:rpm:rpd:tpm` form. Current free-tier operating config is
  `gemini-3.1-flash-lite:15:500:250000,gemini-2.5-flash-lite:10:20:250000,gemini-3-flash-preview:5:20:250000,gemini-3.5-flash:5:20:250000,gemini-2.5-flash:5:20:250000`.
- `ASSISTANT_GEMINI_QUOTA_ROUTING_ENABLED`: set to `true` to reserve Gemini
  minute/day quota windows in D1 before each direct Gemini API call.
- `ASSISTANT_GEMINI_BASE_URL`: optional Gemini API base URL. Defaults to
  `https://generativelanguage.googleapis.com/v1beta`.
- `ASSISTANT_GEMINI_MAX_ATTEMPTS`: bounded direct Gemini attempts. Defaults to
  `3` and is capped at `3`.
- `ASSISTANT_OPENROUTER_MODEL`: OpenRouter fallback model ID. Defaults to
  `google/gemini-2.5-flash-lite`.
- `ASSISTANT_CHAT_MODEL`: compatibility fallback for the OpenRouter model ID.
- `ASSISTANT_LLM_BASE_URL`: optional OpenRouter-compatible API base URL.
  Defaults to `https://openrouter.ai/api/v1`.
- `ASSISTANT_LLM_PROVIDER_SORT`: optional OpenRouter provider sort value:
  `price`, `throughput`, or `latency`.

Secret settings:

- `ASSISTANT_GEMINI_API_KEY`: direct Gemini API key for the primary path.
- `ASSISTANT_LLM_API_KEY`: OpenRouter fallback key.
- `OPENROUTER_API_KEY`: accepted compatibility alias for the fallback key.

Set secrets locally in `.dev.vars` or remotely through Wrangler. Do not put
secrets in `wrangler.jsonc`.

The prompt requires the model to:

- answer only from retrieved chunks;
- refuse or hand off when chunks do not explicitly support the claim;
- strongly prefer refusal over speculation for rites, fast dates, hymn timing,
  sacramental details, and church practice;
- preserve Coptic terms, hymn titles, and transliterated text exactly;
- answer in concise, friendly, respectful Arabic or English according to
  `answer_language`;
- use only a constrained Markdown subset in `answer`: paragraphs, bullet lists,
  and bold text. Raw HTML, tables, headings, images, and model-generated source
  links are not allowed;
- prefer chunks whose title or section best matches the user's requested topic
  when retrieved chunks discuss nearby but different events;
- avoid confusing remedies, protections, or safeguards with the thing the user
  asks to identify;
- return only retrieved `chunk_id` values in `cited_chunk_ids`, with no model
  generated citation objects.

## Local Setup

Install dependencies:

```powershell
npm install
```

Create local secrets:

```powershell
Copy-Item .dev.vars.example .dev.vars
```

Then edit `.dev.vars` and set:

```text
ASSISTANT_PROXY_TOKEN=<strong random PHP proxy token>
ASSISTANT_EVAL_TOKEN=<strong random evaluation token>
BETA_ACCESS_TOKEN=<temporary legacy rollout token>
ASSISTANT_GEMINI_API_KEY=<public Google Gemini API key>
ASSISTANT_EVAL_GEMINI_API_KEY=<evaluation Google Gemini API key>
ASSISTANT_LLM_API_KEY=<public OpenRouter fallback API key>
ASSISTANT_EVAL_OPENROUTER_API_KEY=<evaluation OpenRouter API key>
```

Run tests:

```powershell
npm test
```

Type-check:

```powershell
npm run typecheck
```

Run the Worker locally with remote bindings. The Worker code runs locally, while
the bindings marked `remote: true` in `wrangler.jsonc` connect to the configured
Cloudflare AI, Vectorize, KV, and D1 resources.

```powershell
cd C:\Users\Yoga\OneDrive\Desktop\MadrasetElShamamsa-2021\workers\assistant
npm run dev
```

When running through the repo root Docker Compose stack, use the Docker-oriented
script instead. It binds Wrangler to all container interfaces so the PHP
container and your browser can reach `http://localhost:8787`.

The Docker container does not automatically share host `wrangler login`
credentials. Set `CLOUDFLARE_ACCOUNT_ID` and `CLOUDFLARE_API_TOKEN` in the
ignored repo root `.env` file when using this path.

```powershell
docker compose up assistant-worker
```

With the Worker running, run the P0.3 retrieval eval from the repo root:

```powershell
node scripts\run-assistant-worker-retrieval-eval.mjs `
  --endpoint http://localhost:8787/api/assistant/message `
  --token <ASSISTANT_EVAL_TOKEN> `
  --tier core `
  --top 5
```

With the Worker running and model secrets configured, capture P0.4 answer
responses from the same eval dataset:

```powershell
node scripts\run-assistant-worker-answer-eval.mjs `
  --endpoint http://localhost:8787/api/assistant/message `
  --token <ASSISTANT_EVAL_TOKEN> `
  --tier core `
  --top 5 `
  --limit 2
```

Omit `--limit` for the full core set. The runner writes:

- `analysis/assistant-ingest/wa3zat-assistant-worker-answer-eval-results.md`
- `analysis/assistant-ingest/wa3zat-assistant-worker-answer-eval-responses.json`

## Public PHP Proxy

The public Ask Zico page calls `madraset-elshamamsa.com/chatbot/ask-zico-message.php`. PHP keeps `ASSISTANT_PROXY_TOKEN` server-side, ignores browser-provided quota identities, and derives a trusted actor key plus a privacy-preserving network key. The browser never calls the Worker directly.

Evaluation scripts call the Worker with `x-assistant-eval-token`. Debug, retrieval-only, and custom normalized-query controls are evaluator-only. `x-assistant-beta-token` remains temporary rollout compatibility and must be revoked after PHP and evaluation environments migrate.

`locale` is only the AR/EN interface locale. It does not select the answer
language and it is not a proxy for language detection. Proxy callers cannot
supply `retrieval_query`; translated retrieval queries and translation provider
diagnostics are restricted to internal/evaluator paths.

## CPU Budget And Observability

The free-plan target is normal Worker JS CPU below 8 ms per invocation. Responses include `debug.worker_cpu` with `cpu_ms`, `over_budget`, and per-phase timings. D1 observability stores the same fields after migration `0005_add_assistant_cpu_observability.sql`, model provider routing after migration `0006_add_assistant_provider_observability.sql`, and Gemini quota windows after migration `0007_add_assistant_model_quota_windows.sql`. Proposed migration `0010_add_assistant_language_observability.sql` adds UI locale, detected language, answer language, translation status, and translation latency. It deliberately does not add a translated-query column; the established normalized query remains the single stored retrieval representation. Translation attempts are included in provider-attempt and economics accounting.

Migration `0010` is proposed only. Review and apply D1 migrations manually after
explicit approval; Worker deployment never mutates the production schema.

## Cloudflare Configuration

`wrangler.jsonc` intentionally does not bind AI Search. Before deployment, add
real bindings for:

- Workers AI as `ASSISTANT_AI`
- Vectorize as `ASSISTANT_VECTORIZE`
- a chunk lookup store as `ASSISTANT_CHUNKS`

The Vectorize index must use `chunk_id` as the vector ID. The lookup store must
return full chunk records with original `text` by `chunk_id`.

Set the caller-role secrets (keep the beta token only during migration):

```powershell
npx wrangler secret put ASSISTANT_PROXY_TOKEN
npx wrangler secret put ASSISTANT_EVAL_TOKEN
npx wrangler secret put BETA_ACCESS_TOKEN
```

Set the direct Gemini key and OpenRouter resilience key:

```powershell
npx wrangler secret put ASSISTANT_GEMINI_API_KEY
npx wrangler secret put ASSISTANT_LLM_API_KEY
```

Deploy when bindings are configured:

```powershell
npm run build
npx wrangler deploy
```

Wrangler prints the deployed Worker URL after a successful deploy. With the
current Worker name, the default workers.dev URL has this shape:

```text
https://madraset-elshamamsa-assistant.<your-cloudflare-subdomain>.workers.dev
```

You can also find it in the Cloudflare dashboard under Workers & Pages,
`madraset-elshamamsa-assistant`, then Settings, Domains & Routes. Use that URL
as `ASSISTANT_WORKER_BASE_URL` in the PHP site's ignored `secrets.php` on
AwardSpace.

## Request

```http
POST /api/assistant/message
x-assistant-eval-token: <ASSISTANT_EVAL_TOKEN>
content-type: application/json
```

```json
{
  "conversation_id": "optional-client-id",
  "message": "What does the inner path mean?",
  "locale": "en"
}
```

Only `ar` and `en` are accepted as UI locale values. The PHP proxy does not
forward a caller-supplied `retrieval_query`.

## Response Shape

```json
{
  "message_id": "uuid",
  "conversation_id": "optional-client-id",
  "answer": "A short grounded English answer, or a conservative handoff message.",
  "citations": [
    {
      "title": "الطريق الداخلي",
      "url": "https://madraset-elshamamsa.com/articles/wa3zat/ElTariqElDa5ely.php",
      "snippet": "حل مشاكل الحياة يبدأ من الداخل."
    }
  ],
  "suggested_actions": [
    {
      "type": "navigate_to_url",
      "label": "الطريق الداخلي",
      "url": "https://madraset-elshamamsa.com/articles/wa3zat/ElTariqElDa5ely.php"
    }
  ],
  "confidence": "high",
  "detected_language": "en",
  "answer_language": "en",
  "retrieved_chunks": [],
  "debug": {
    "query": "What does the inner path mean?",
    "normalized_query": "what does the inner path mean",
    "retrieval_mode": "controlled_hybrid"
  }
}
```

`answer` may contain constrained Markdown. Render citations from the structured
`citations` array rather than links embedded by the model.

If citation validation fails, the response uses `confidence: "low"` with no
citations or suggested actions and asks the user to review source pages or ask a
specialized servant.

## Corpus Notes

The P0 corpus is generated at `analysis/assistant-ingest/wa3zat.jsonl`, which is
ignored by Git. The chunk lookup artifact is generated at:

```text
analysis/assistant-ingest/chunk-lookup/wa3zat.json
```

Load that lookup into the configured chunk store so each `chunk_id` returns the
full original record. Load a lexical fallback entry at:

```text
lexical:wa3zat
```

That entry should contain a compact array of searchable chunk records with
`chunk_id`, `text`, `search_text`, title, URL, and citation metadata.

## Current documentation

For the current maintenance entry points, see [Ask Zico Technical Overview](../../docs/Platform/ask-zico-overview.md) and [Ask Zico Operations](../../docs/Platform/ask-zico-operations.md).

## Security and quotas

See [Ask Zico Security and Quotas](../../docs/Platform/ask-zico-security.md) for caller roles, trusted identity, burst limits, daily reservations, evaluation isolation, and rollout.

## Multilingual Boundary

Ask Zico accepts Arabic and English messages. Each public response reports
`detected_language` (`ar`, `en`, or `unsupported`) and `answer_language` (`ar`
or `en`). Arabic reaches retrieval without a translation call. English is
translated to an internal Arabic retrieval query using direct Gemini; existing
OpenRouter credentials are used only after a Gemini provider failure. If
translation configuration is missing or both providers fail, retrieval does not
run; an English message receives English retry guidance with
`detected_language: "en"` and `answer_language: "en"`. Unsupported languages
also stop before retrieval and any model call, then receive Arabic guidance with
`detected_language: "unsupported"` and `answer_language: "ar"`.

The grounded answer call produces the final English answer directly, so there is
no output-translation call. It still receives canonical Arabic `text` and may
cite only retrieved `chunk_id` values. Coptic terms, hymn titles, names, and
quoted terms must remain exact. Citation titles, snippets, and original URLs stay
Arabic in both interface locales; do not translate them in the Worker or client.

Run the static bilingual eval contract without credentials:

```powershell
node --test ..\..\scripts\run-assistant-worker-retrieval-eval.test.mjs
```

Run the 25-pair Worker retrieval gate against an evaluator-authorized endpoint:

```powershell
node ..\..\scripts\run-assistant-worker-retrieval-eval.mjs `
  --eval ..\..\scripts\evals\assistant-bilingual-retrieval-eval.jsonl `
  --endpoint http://localhost:8787/api/assistant/message `
  --token <ASSISTANT_EVAL_TOKEN> `
  --tier core `
  --top 5 `
  --out ..\..\analysis\assistant-ingest\assistant-bilingual-retrieval-eval-results.md
```

The report passes the bilingual gate only when both questions in every pair
retrieve their shared expected Arabic source in the top five. The
`liturgical_refusal` rows verify retrieval parity for prompts whose final answer
must use the established conservative rites refusal behavior.
