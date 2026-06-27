# Assistant Worker

Cloudflare Worker POC for P0.4 of the agentic chatbot plan.

This Worker intentionally exposes only:

- `GET /health`
- `POST /api/assistant/message`

It validates a private-beta token, normalizes the Arabic query, retrieves
candidate chunks through a controlled retrieval boundary, hydrates original
source text by stable `chunk_id`, sends the original `text` fields to one
configurable OpenAI-compatible chat model, and returns a grounded answer with
validated citations. The model returns only `cited_chunk_ids`; the Worker
hydrates public citation objects from retrieved chunks. If retrieval is weak,
model configuration is missing, the model call fails, or the model cites chunks
that were not retrieved, the Worker returns a conservative handoff answer.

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

P0.4 uses one configurable low-cost model. The default configuration targets an
OpenRouter-compatible endpoint, but the code is intentionally generic enough for
another OpenAI-compatible gateway.

The answer call is deterministic (`temperature: 0`) and retries once when the
model response is not parseable JSON or when the answer appears cut off.

Non-secret settings:

- `ASSISTANT_CHAT_MODEL`: model ID, for example `google/gemini-2.5-flash-lite`.
- `ASSISTANT_LLM_BASE_URL`: optional API base URL. Defaults to
  `https://openrouter.ai/api/v1`.
- `ASSISTANT_LLM_PROVIDER_SORT`: optional OpenRouter provider sort value:
  `price`, `throughput`, or `latency`.

Secret setting:

- `ASSISTANT_LLM_API_KEY`: preferred generic secret name.
- `OPENROUTER_API_KEY`: accepted compatibility alias.

Set one secret locally in `.dev.vars` or remotely through Wrangler. Do not put
the secret in `wrangler.jsonc`.

The prompt requires the model to:

- answer only from retrieved chunks;
- refuse or hand off when chunks do not explicitly support the claim;
- strongly prefer refusal over speculation for rites, fast dates, hymn timing,
  sacramental details, and church practice;
- preserve Coptic terms, hymn titles, and transliterated text exactly;
- answer in concise, friendly, respectful Egyptian Arabic;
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
BETA_ACCESS_TOKEN=<strong random beta token>
ASSISTANT_LLM_API_KEY=<OpenRouter or compatible API key>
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
  --token <BETA_ACCESS_TOKEN> `
  --tier core `
  --top 5
```

With the Worker running and model secrets configured, capture P0.4 answer
responses from the same eval dataset:

```powershell
node scripts\run-assistant-worker-answer-eval.mjs `
  --endpoint http://localhost:8787/api/assistant/message `
  --token <BETA_ACCESS_TOKEN> `
  --tier core `
  --top 5 `
  --limit 2
```

Omit `--limit` for the full core set. The runner writes:

- `analysis/assistant-ingest/wa3zat-assistant-worker-answer-eval-results.md`
- `analysis/assistant-ingest/wa3zat-assistant-worker-answer-eval-responses.json`

## Public PHP Proxy

The public beta page should call `madraset-elshamamsa.com/chatbot/ai-beta-message.php`. That PHP endpoint owns public prompt sanitization, keeps `ASSISTANT_BETA_ACCESS_TOKEN` server-side, forwards `assistant_device_id`, `session_id`, and resolved `user_id`, and preserves successful quota/fallback responses from the Worker.

Direct Worker calls still require `x-assistant-beta-token` and keep the same validation limits so the PHP layer cannot be bypassed for oversized prompts.

## CPU Budget And Observability

The free-plan target is normal Worker JS CPU below 8 ms per invocation. Responses include `debug.worker_cpu` with `cpu_ms`, `over_budget`, and per-phase timings. D1 observability stores the same fields after migration `0005_add_assistant_cpu_observability.sql`, and the admin dashboard shows the over-budget count, percentage, recent over-budget events, and worst phase.

Apply the D1 migration manually only after explicit `SQL_APPROVED`; do not rely on Worker deployment to mutate the production schema.

## Cloudflare Configuration

`wrangler.jsonc` intentionally does not bind AI Search. Before deployment, add
real bindings for:

- Workers AI as `ASSISTANT_AI`
- Vectorize as `ASSISTANT_VECTORIZE`
- a chunk lookup store as `ASSISTANT_CHUNKS`

The Vectorize index must use `chunk_id` as the vector ID. The lookup store must
return full chunk records with original `text` by `chunk_id`.

Set the beta token secret:

```powershell
npx wrangler secret put BETA_ACCESS_TOKEN
```

Set the model API secret:

```powershell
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
x-assistant-beta-token: <BETA_ACCESS_TOKEN>
content-type: application/json
```

```json
{
  "conversation_id": "optional-client-id",
  "message": "إيه معنى الطريق الداخلي؟",
  "locale": "ar"
}
```

## Response Shape

```json
{
  "message_id": "uuid",
  "conversation_id": "optional-client-id",
  "answer": "short grounded Arabic answer, or conservative handoff message",
  "citations": [
    {
      "title": "الطريق الداخلي",
      "url": "https://madraset-elshamamsa.com/articles/wa3zat/ElTariqElDa5ely.php",
      "snippet": "original source text"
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
  "retrieved_chunks": [],
  "debug": {
    "query": "إيه معنى الطريق الداخلي؟",
    "normalized_query": "ايه معني الطريق الداخلي",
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
