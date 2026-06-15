# Skill: rag-ingestion

## When To Use

- Regenerating assistant RAG corpus artifacts for any supported library.
- Adding a new MDX-backed library after `rag-library-onboarding` has produced source files.
- Changing chunk size, chunking behavior, metadata, or lexical fallback behavior.
- Preparing Worker KV and Vectorize artifacts for the assistant.
- Cleaning stale assistant chunks or vectors before re-uploading.

## Scope And Risk

Subsystem: `scripts/`, `analysis/assistant-ingest/`, `workers/assistant`

Risk: High for remote cleanup. Deleting KV keys or Vectorize vectors temporarily
breaks assistant retrieval until the upload finishes. Require explicit approval
before remote deletion.

Remote upload, Vectorize index replacement, KV deletion, and production Worker
deploys are operational changes. Do not perform them as part of local ingestion
unless the user explicitly approves that step.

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

- Supported libraries include `wa3zat` and `bible-summary`
- Chunk target: `--maxChars 7000`
- Embedding model: `@cf/baai/bge-m3`
- Current Vectorize index: `madraset-assistant-wa3zat`
- Worker config: `workers/assistant/wrangler.jsonc`
- KV binding: `ASSISTANT_CHUNKS`
- KV namespace id is defined in `workers/assistant/wrangler.jsonc`

## Library Model

The assistant should not require users to know whether an answer lives in a
sermon, Bible summary, article, hymn, or ritual source. Internal libraries are
implementation details.

Use libraries for ingestion ownership and source provenance. Use the v1 semantic
domain taxonomy in `docs/features/assistant-semantic-domain-taxonomy.md` for
retrieval routing and lexical shard labels:

- `al7an`
- `taqs`
- `tari5`
- `saints`
- `coptic`
- `bible`
- `ta3lim`
- `school`

Do not over-split domains. Too many user-visible or routing categories will hurt
recall and make the assistant feel like a menu instead of a question-answering
system. Prefer a small set of semantic domains, with one or more source
libraries inside each domain. `Other` is a fallback state, not an indexed
domain.

## Workflow

Run from repo root unless stated otherwise.

1. Confirm the source library has durable MDX files and metadata.

For new or legacy-derived libraries, use `rag-library-onboarding` first. The RAG
pipeline should consume clean MDX, not raw PHP, SQL, HTML fragments, or scraped
page chrome.

2. Regenerate corpus.

Examples:

```bat
node scripts\generate-rag-jsonl.mjs --library wa3zat --maxChars 7000
node scripts\generate-rag-jsonl.mjs --library bible-summary --maxChars 7000
```

Chunks should be semantic packed chunks:

- Keep the full document as one chunk if it fits under `--maxChars`.
- If splitting is needed, split at the coarsest useful heading level.
- Pack adjacent heading sections together until the size limit is reached.
- Recurse only when one heading section alone is too large.
- Avoid tiny fragments unless the source section itself is small.

3. Inspect generated reports and representative chunks.

Expected generated paths:

```text
analysis/assistant-ingest/<library>.jsonl
analysis/assistant-ingest/<library>.json
analysis/assistant-ingest/chunk-lookup/<library>.json
analysis/assistant-ingest/<library>-report.md
```

Check that:

- `text` is readable original content.
- `search_text` is normalized/enriched for retrieval and is never returned to users.
- Metadata useful for questions is present, such as title, category, author,
  occasion, tags, summary, book, testament, or semantic domain.
- Generated chunks are large enough to be meaningful and small enough for the
  embedding/model budget.

4. Prepare KV bulk.

```bat
node scripts\prepare-assistant-kv-bulk.mjs --input analysis\assistant-ingest\chunk-lookup\wa3zat.json,analysis\assistant-ingest\chunk-lookup\bible-summary.json --out analysis\assistant-ingest\kv\assistant-kv-bulk.json --lexicalKey lexical:domain
```

The KV bulk output contains full chunk records and lean domain lexical shard
keys such as `lexical:domain:bible`. KV is good for hydrating chunks by
`chunk_id`; it is not a scalable search engine. Keep lexical records lean and do
not store full chunk text or full `search_text` inside lexical arrays. Use a
combined KV bulk file when multiple libraries share a semantic domain, otherwise
separate uploads can overwrite the same lexical shard key.

5. Prepare Vectorize embeddings.

```bat
node --env-file=.env scripts\prepare-vectorize-embeddings.mjs --input analysis\assistant-ingest\wa3zat.jsonl --out analysis\assistant-ingest\vectorize\wa3zat-embeddings.ndjson --batchSize 1 --maxRetries 6 --retryDelayMs 1500
node --env-file=.env scripts\prepare-vectorize-embeddings.mjs --input analysis\assistant-ingest\bible-summary.jsonl --out analysis\assistant-ingest\vectorize\bible-summary-embeddings.ndjson --batchSize 1 --maxRetries 6 --retryDelayMs 1500
```

6. Review local artifacts before any remote action.

Confirm:

- Chunk IDs are namespaced by library, such as `wa3zat:<slug>:0` or
  `bible-summary:<book>:0`.
- Vector IDs equal `chunk_id`.
- Full text is stored in KV chunk records and not exposed through `search_text`.
- Eval files exist or are updated for the library.

7. Upload only after explicit approval.

Remote KV bulk upload:

```bat
npx wrangler kv bulk put analysis\assistant-ingest\kv\<library>-kv-bulk.json --config workers\assistant\wrangler.jsonc --binding ASSISTANT_CHUNKS --remote --env-file .env
```

Vectorize insert/upsert:

```bat
npx wrangler vectorize insert madraset-assistant-wa3zat --file analysis\assistant-ingest\vectorize\<library>-embeddings.ndjson --config workers\assistant\wrangler.jsonc --env-file .env
```

Do not delete or replace remote vectors or KV keys without explicit migration or
indexing approval. If deletion is approved, delete only keys or vector IDs for
the intended library namespace.

## Retrieval Architecture Guidance

One Vectorize index can hold multiple libraries when all vectors use the same
embedding model and dimension. At the current corpus size, Vectorize capacity is
not the limiting factor.

The main scaling risk is loading and scanning large lexical arrays from KV
inside the Worker request. If remote requests return `503 Worker exceeded
resource limits`, inspect lexical loading first.

Preferred direction:

- Use Vectorize as the primary scalable retrieval path.
- Use KV to hydrate selected chunks by `chunk_id`.
- Keep lexical fallback lean, sharded, or query-gated.
- Route retrieval by broad semantic domain, not by requiring users to choose a
  library.
- If one shared index causes cross-domain contamination, add metadata filtering
  or use separate indexes per broad semantic domain, not per tiny content type.

## Verification

Run `rag-eval` after ingestion. Retrieval eval should pass before answer eval.

Minimum gates for a new library:

- Corpus generation produces expected record count.
- Representative chunks are manually inspected.
- Existing Wa3zat eval does not regress materially.
- New library retrieval top-5 meets the agreed threshold.
- Remote Worker eval has no broad request errors or resource-limit failures.
