# Skill: rag-ingestion

## When To Use

- Regenerating assistant RAG corpus artifacts for any supported library.
- Adding a new MDX-backed library after `rag-library-onboarding` has produced source files.
- Changing chunk size, chunking behavior, metadata, or lexical fallback behavior.
- Preparing Worker KV and Vectorize artifacts for the assistant.
- Cleaning stale assistant chunks or vectors before re-uploading.

## Scope And Risk

Subsystem: `scripts/`, `analysis/assistant-ingest/`, and the pinned `.local/ask-zico/worker`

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
- `.local/ask-zico/worker/.dev.vars` contains local Worker runtime secrets:
  - `ASSISTANT_EVAL_TOKEN`
  - `ASSISTANT_LLM_API_KEY` or `OPENROUTER_API_KEY`

Use `node --env-file=.env ...` for Node scripts that call Cloudflare APIs.
Use `--env-file .env` for Wrangler commands run from repo root.

## Current Parameters

- Supported libraries include `wa3zat` and `bible-summary`
- Planned Bible-domain libraries include `verse` and `cartoon`, but do not
  generate or upload those corpora unless the user explicitly asks for that
  library onboarding step.
- Chunk target: `--maxChars 7000`
- Embedding model: `@cf/baai/bge-m3`
- Current Vectorize index: `madraset-assistant-wa3zat`
- Worker config: `.local/ask-zico/worker/wrangler.jsonc`
- KV binding: `ASSISTANT_CHUNKS`
- KV namespace id is defined in `.local/ask-zico/worker/wrangler.jsonc`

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

`cartoon` belongs to the internal `bible` semantic domain. When it is onboarded
later, use `madraset-elshamamsa.com/php/algolia/cartoon_records.json` as the
canonical metadata source, preserve stable `chunk_id`s, and add the `cartoon`
facet. Treat cartoon records as Bible-story/navigation metadata unless a
separate durable body/transcript source is identified; do not infer full Bible
text or a video transcript from title/category/image metadata alone.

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
- Bible-domain chunks may include source-backed enrichment fields such as
  `entities`, `events`, `symbols`, `themes`, `aliases`, and `enriched_terms`.
  These fields must be derived from the source text or metadata, not from
  expected eval answers or target source shortcuts.
  Human-reviewed Bible Summary annotations live under
  `scripts/rag/annotations/bible-summary/`. Files marked `needs_review` are
  stubs only; they should not be treated as curated retrieval facts until a
  human adds source-backed terms. Use
  `node scripts\generate-rag-annotation-candidates.mjs` to populate
  `_candidates` for review; candidate values are review scaffolding, not trusted
  ingestion data.
  Use `aliases` only for compact canonical-name variants that normalization
  cannot recover, such as a maintained alternate Arabic spelling for a name
  actually present in the source. Do not add spacing-only variants, common
  typos, broad character dictionaries, or eval-specific query expansions.
  `enriched_terms` should add compact residual concepts only; do not duplicate
  terms already stored in `entities`, `events`, `symbols`, or `themes`.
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

For repeated uploads, also write a manifest and delta file:

```bat
node scripts\prepare-assistant-kv-bulk.mjs --input analysis\assistant-ingest\chunk-lookup\wa3zat.json,analysis\assistant-ingest\chunk-lookup\bible-summary.json --out analysis\assistant-ingest\kv\assistant-kv-bulk.json --lexicalKey lexical:domain --previousManifest analysis\assistant-ingest\kv\assistant-kv-manifest.json --manifestOut analysis\assistant-ingest\kv\assistant-kv-manifest.next.json --deltaOut analysis\assistant-ingest\kv\assistant-kv-delta.json --deletedOut analysis\assistant-ingest\kv\assistant-kv-deleted-keys.json
```

Upload the delta payload when only a few keys changed. The full bulk file remains
the fallback. The delta process uploads changed chunk keys plus affected lexical
shards. Removed keys are reported separately and must not be deleted remotely
without explicit migration approval.

When generating `lexical:domain` shards, sermon chunks are also copied to
`lexical:facet:sermon`. Keep the domain shards lean; the sermon overlay may keep
`search_text` because it is much smaller than the full mixed corpus and protects
Wa3zat-style teaching recall without forcing the Worker to load the whole Bible
domain shard for non-Bible teaching questions.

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

8. Deploy only after local verification.

Before deploying Worker retrieval changes:

- Run the relevant script tests for corpus/KV/Vectorize generation.
- Run `npm.cmd test -- --run`, `npm.cmd run build`, and `npm.cmd run typecheck`
  under `.local/ask-zico/worker/`.
- Confirm generated KV and Vectorize artifacts match the intended corpus version.
- Record the deployed Worker version ID in the task notes or implementation doc.

## Optional Library Keys

Optional libraries must carry `source_library` in chunk and Vectorize metadata.
Use dedicated metadata keys and gated overlays:

- `lexical:metadata:aqwal` + `lexical:facet:fathers`
- `lexical:metadata:coptic` + `lexical:domain:coptic`
- `lexical:metadata:about` + `lexical:domain:school`
- `lexical:metadata:cartoon` + `lexical:facet:cartoon`
- `lexical:metadata:seneksar` + `lexical:facet:seneksar`

Before deploying the Worker filter, create a Vectorize string metadata index for
`source_library` and re-upsert existing vectors with this field.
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
- Keep lexical fallback lean, sharded, and query-gated. Prefer Vectorize-first
  retrieval and load lexical shards only for weak vector results or exact lookup
  queries.
- Route retrieval by broad semantic domain, not by requiring users to choose a
  library.
- If one shared index causes cross-domain contamination, add metadata filtering
  or use separate indexes per broad semantic domain, not per tiny content type.

Worker resource guardrails:

- Retrieval-only eval/debug requests should not write D1 observability events.
  They can be high-volume and are not real beta traffic.
- Non-critical observability for real chat responses should be scheduled with
  `executionCtx.waitUntil(...)` where the runtime supports it. Keep a local-test
  fallback if the test harness lacks an execution context.
- Do not load global metadata or large lexical shards on every request. Gate
  metadata fallback by routed domains and weak vector scores.
- Keep `lexical:domain:<semanticDomain>` shards lean. Avoid full `text` and full
  `search_text` in broad lexical arrays; use narrow overlay shards only when a
  specific recall problem justifies them.
- If remote requests start returning `503 Worker exceeded resource limits`, do
  not tune content or routing first. Inspect per-request work: D1 writes,
  lexical shard size, metadata fallback, response payload size, and repeated
  eval cadence.

## Verification

Run `rag-eval` after ingestion. Retrieval eval should pass before answer eval.

Minimum gates for a new library:

- Corpus generation produces expected record count.
- Representative chunks are manually inspected.
- Existing Wa3zat eval does not regress materially.
- New library retrieval top-5 meets the agreed threshold.
- Remote Worker eval has no broad request errors or resource-limit failures.
