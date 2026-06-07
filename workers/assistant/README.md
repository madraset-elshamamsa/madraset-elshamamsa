# Assistant Worker

Cloudflare Worker POC for P0.3 of the agentic chatbot plan.

This Worker intentionally exposes only:

- `GET /health`
- `POST /api/assistant/message`

It validates a private-beta token, normalizes the Arabic query, retrieves
candidate chunks through a controlled retrieval boundary, hydrates original
source text by stable `chunk_id`, and returns the final assistant response
envelope. P0.3 returns raw retrieval results with an empty `answer`; model
answering is a P0.4 concern.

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

## Local Setup

Install dependencies:

```powershell
npm install
```

Create local secrets:

```powershell
Copy-Item .dev.vars.example .dev.vars
```

Then edit `.dev.vars` and set a strong random `BETA_ACCESS_TOKEN`.

Run tests:

```powershell
npm test
```

Type-check:

```powershell
npm run typecheck
```

Run the Worker with remote bindings. This is required for Vectorize; otherwise
Wrangler can fail with `Binding ASSISTANT_VECTORIZE needs to be run remotely`.

```powershell
cd C:\Users\Yoga\OneDrive\Desktop\MadrasetElShamamsa-2021\workers\assistant
npm run dev
```

With the Worker running, run the P0.3 retrieval eval from the repo root:

```powershell
node scripts\run-assistant-worker-retrieval-eval.mjs `
  --endpoint http://localhost:8787/api/assistant/message `
  --token <BETA_ACCESS_TOKEN> `
  --tier core `
  --top 5
```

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

Deploy when bindings are configured:

```powershell
npx wrangler deploy
```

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
  "answer": "",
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
  "confidence": "retrieval_only",
  "retrieved_chunks": [],
  "debug": {
    "query": "إيه معنى الطريق الداخلي؟",
    "normalized_query": "ايه معني الطريق الداخلي",
    "retrieval_mode": "controlled_hybrid"
  }
}
```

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
