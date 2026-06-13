# Skill: rag-ingestion

## When To Use

- Regenerating assistant RAG corpus artifacts.
- Changing Wa3zat chunk size or chunking behavior.
- Rebuilding Worker KV and Vectorize data for the assistant.
- Cleaning stale assistant chunks or vectors before re-uploading.

## Scope And Risk

Subsystem: `scripts/`, `analysis/assistant-ingest/`, `workers/assistant`

Risk: High for remote cleanup. Deleting KV keys or Vectorize vectors temporarily
breaks assistant retrieval until the upload finishes. Require explicit approval
before remote deletion.

## Environment

- Top-level `.env` must contain Cloudflare API values:
  - `CLOUDFLARE_ACCOUNT_ID`
  - `CLOUDFLARE_API_TOKEN` or `CLOUDFLARE_AUTH_TOKEN`
- `workers/assistant/.dev.vars` contains local Worker runtime secrets:
  - `BETA_ACCESS_TOKEN`
  - `ASSISTANT_LLM_API_KEY` or `OPENROUTER_API_KEY`

Use `node --env-file=.env ...` for Node scripts that call Cloudflare APIs.
Use `--env-file .env` for Wrangler commands run from repo root.

## Current Parameters

- Library: `wa3zat`
- Chunk size experiment: `--maxChars 7000`
- Embedding model: `@cf/baai/bge-m3`
- Vectorize index: `madraset-assistant-wa3zat`
- Worker config: `workers/assistant/wrangler.jsonc`
- KV binding: `ASSISTANT_CHUNKS`
- KV namespace id is defined in `workers/assistant/wrangler.jsonc`

## Workflow

Run from repo root unless stated otherwise.

1. Back up current generated artifacts.

```bat
copy analysis\assistant-ingest\wa3zat.json analysis\assistant-ingest\wa3zat.before-7000.json
copy analysis\assistant-ingest\wa3zat.jsonl analysis\assistant-ingest\wa3zat.before-7000.jsonl
copy analysis\assistant-ingest\chunk-lookup\wa3zat.json analysis\assistant-ingest\chunk-lookup\wa3zat.before-7000.json
copy analysis\assistant-ingest\vectorize\wa3zat-embeddings.ndjson analysis\assistant-ingest\vectorize\wa3zat-embeddings.before-7000.ndjson
```

2. Regenerate corpus.

```bat
node scripts\generate-rag-jsonl.mjs --library wa3zat --maxChars 7000
```

3. Inspect fragile documents.

```bat
node -e "const fs=require('fs');const lookup=JSON.parse(fs.readFileSync('analysis/assistant-ingest/chunk-lookup/wa3zat.json','utf8'));for(const slug of ['RagolElMwagha','ElTha3alebElSaghira']){const chunks=Object.values(lookup).filter(c=>c.doc_id==='wa3zat:'+slug);console.log(slug,chunks.map(c=>({id:c.chunk_id,chars:c.text.length,section:c.section})));}"
```

4. Prepare KV bulk.

```bat
node scripts\prepare-assistant-kv-bulk.mjs
```

5. Prepare Vectorize embeddings.

```bat
node --env-file=.env scripts\prepare-vectorize-embeddings.mjs --batchSize 1 --maxRetries 6 --retryDelayMs 1500
```

6. Delete existing remote KV keys.

List keys:

```bat
npx wrangler kv key list --config workers\assistant\wrangler.jsonc --binding ASSISTANT_CHUNKS --remote --env-file .env
```

Delete all keys beginning with `wa3zat:` plus `lexical:wa3zat`. Prefer scripted
deletion in small batches using Wrangler key delete. Do not delete unrelated KV
keys from the same namespace.

7. Upload KV bulk.

```bat
npx wrangler kv bulk put analysis\assistant-ingest\kv\wa3zat-kv-bulk.json --config workers\assistant\wrangler.jsonc --binding ASSISTANT_CHUNKS --remote --env-file .env
```

8. Delete existing remote Vectorize vectors.

List vector ids:

```bat
npx wrangler vectorize list-vectors madraset-assistant-wa3zat --count 1000 --json --config workers\assistant\wrangler.jsonc --env-file .env
```

Delete listed ids in batches with:

```bat
npx wrangler vectorize delete-vectors madraset-assistant-wa3zat --ids <id1> <id2> --config workers\assistant\wrangler.jsonc --env-file .env
```

9. Upsert regenerated vectors.

```bat
npx wrangler vectorize upsert madraset-assistant-wa3zat --file analysis\assistant-ingest\vectorize\wa3zat-embeddings.ndjson --config workers\assistant\wrangler.jsonc --env-file .env
```

10. Restart Worker dev from `workers/assistant`.

```bat
npm run dev
```

## Verification

Run `rag-eval` after ingestion. Retrieval eval should be clean before answer eval.
