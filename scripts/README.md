# Scripts

## RAG JSONL Generation

Generate a local JSONL corpus and Cloudflare-compatible JSON export for the
assistant RAG pipeline:

```powershell
node scripts\generate-rag-jsonl.mjs --library wa3zat
```

Default output goes to:

- `analysis/assistant-ingest/wa3zat.jsonl`
- `analysis/assistant-ingest/wa3zat.json`
- `analysis/assistant-ingest/cloudflare-json/wa3zat/*.json`
- `analysis/assistant-ingest/cloudflare-json/wa3zat-manifest.json`
- `analysis/assistant-ingest/cloudflare-search-docs/wa3zat/*.md`
- `analysis/assistant-ingest/cloudflare-search-docs/wa3zat-manifest.json`
- `analysis/assistant-ingest/chunk-lookup/wa3zat.json`
- `analysis/assistant-ingest/wa3zat-report.md`

The `analysis/` directory is ignored by Git, so generated corpus files stay
local unless intentionally moved elsewhere.

Use the `.jsonl` file for local retrieval checks and eval scripts. Use the
retrieval-oriented Markdown files under `cloudflare-search-docs/<library>/` for
the next Cloudflare AI Search bake-off. These files include stable `chunk_id`
headers and normalized `search_text`, while original citation text stays in
`chunk-lookup/<library>.json` for Worker hydration.

The per-chunk `.json` files under `cloudflare-json/<library>/` are retained for
inspection and fallback experiments, but they are not the preferred AI Search
upload shape. Cloudflare treats JSON fields as document content and may split
one generated chunk into separate returned chunks for `text` and `search_text`.
The single `.json` array is retained as a fallback/debug artifact, but early
Cloudflare evals showed weak retrieval when the full corpus was uploaded as one
large JSON file. Cloudflare recognizes `.json` as `application/json` but may
reject `.jsonl` with `unable_to_determine_file_content_type`.

Do not upload manifest files; they are audit files, not assistant source
content.

Run local retrieval sanity checks:

```powershell
node scripts\run-rag-retrieval-eval.mjs `
  --corpus analysis\assistant-ingest\wa3zat.jsonl `
  --eval scripts\evals\wa3zat-retrieval-eval.jsonl `
  --out analysis\assistant-ingest\wa3zat-retrieval-eval-results.md `
  --tier core --top 5
```

For mixed-domain corpora, enable the same semantic-domain routing shape used by
the Worker before scoring:

```powershell
node scripts\run-rag-retrieval-eval.mjs `
  --corpus analysis\assistant-ingest\assistant-combined.jsonl `
  --eval scripts\evals\assistant-mixed-domain-retrieval-eval.jsonl `
  --out analysis\assistant-ingest\assistant-mixed-domain-retrieval-eval-results.md `
  --tier core --top 5 --routeDomains true
```

Run the focused Bible deep regression set after changing Bible routing,
normalization, or lexical scoring:

```powershell
node scripts\run-rag-retrieval-eval.mjs `
  --corpus analysis\assistant-ingest\assistant-combined.jsonl `
  --eval scripts\evals\bible-summary-deep-retrieval-eval.jsonl `
  --out analysis\assistant-ingest\bible-summary-deep-local-retrieval-eval-results.md `
  --tier core --top 5 --routeDomains true
```

This eval intentionally contains broad natural questions. Retrieval changes
should generalize through normalization, routing, metadata, or source-backed
aliases; do not inject expected source names, per-character routing terms, or
story-specific shortcuts only to satisfy this file.

Bible-domain ingestion can emit source-backed enrichment fields (`entities`,
`events`, `symbols`, `themes`, `aliases`, `enriched_terms`). The local and Worker
lexical scorers may boost those fields only for explicit Bible-intent queries,
so Bible metadata does not dominate unrelated teaching questions.

The generator currently defaults to the Wa3zat pivot corpus:

- metadata: `madraset-elshamamsa.com/php/algolia/wa3zat_records.json`
- source MDX: `C:/Users/Yoga/OneDrive/Desktop/madraset-elshamamsa-content/content/blog/wa3zat`
- fallback HTML: `cdn/content/articles/wa3zat`

Bible summaries have built-in defaults as the second P0.6 corpus:

```powershell
node scripts\generate-rag-jsonl.mjs --library bible-summary --maxChars 7000
```

Default Bible output uses:

- metadata: `madraset-elshamamsa.com/php/algolia/bible_records.json`
- source MDX: `C:/Users/Yoga/OneDrive/Desktop/madraset-elshamamsa-content/content/blog/bible-summary`
- output prefix: `analysis/assistant-ingest/bible-summary.*`

Ma3lomat has a repeatable durable-MDX step before JSONL ingestion. It uses the
public metadata inventory, reads `2169291_shamamsa.sql` as text only, and pulls
body fragments from `cdn/content/articles/Ma3lomat`:

```powershell
node scripts\generate-ma3lomat-mdx.mjs
node scripts\generate-rag-jsonl.mjs --library ma3lomat --maxChars 7000
```

Default Ma3lomat output uses:

- metadata: `madraset-elshamamsa.com/php/algolia/ma3lomat_records.json`
- source MDX: `C:/Users/Yoga/OneDrive/Desktop/madraset-elshamamsa-content/content/blog/ma3lomat`
- output prefix: `analysis/assistant-ingest/ma3lomat.*`

The MDX generator includes targeted extractors for Ma3lomat pages that render
their article content through interactive JavaScript or structured HTML tables.
Those extractors currently preserve Adra gallery data, Apostles preaching map
data, ElSom timeline/card spacing, and static HTML tables such as BoulesSummary.

Run the focused local Ma3lomat retrieval eval before any remote upload:

```powershell
node scripts\run-rag-retrieval-eval.mjs `
  --corpus analysis\assistant-ingest\ma3lomat.jsonl `
  --eval scripts\evals\ma3lomat-retrieval-eval.jsonl `
  --out analysis\assistant-ingest\ma3lomat-local-retrieval-eval-results.md `
  --tier core --top 5
```

Verse records have a repeatable durable-MDX step before JSONL ingestion. The
source inventory is `madraset-elshamamsa.com/php/algolia/verse_records.json`,
and the full verse/reflection/prayer body is read from `2169291_shamamsa.sql`
as text only; do not execute the SQL dump.

```powershell
node scripts\generate-verse-mdx.mjs
node scripts\generate-rag-jsonl.mjs --library verse --maxChars 7000
node scripts\run-rag-retrieval-eval.mjs `
  --corpus analysis\assistant-ingest\verse.jsonl `
  --eval scripts\evals\verse-retrieval-eval.jsonl `
  --out analysis\assistant-ingest\verse-local-retrieval-eval-results.md `
  --tier core --top 5
```

Verse chunks use `semanticDomain: bible`, `content_type: verse`, and the
`verse` facet. KV bulk preparation stores verse lexical hints under
`lexical:facet:verse`, not `lexical:domain:bible`, so the Worker can load
verse fallback only for verse-like queries.

Override paths when adding another library:

```powershell
node scripts\generate-rag-jsonl.mjs `
  --library taqs `
  --metadata madraset-elshamamsa.com\php\algolia\taqs_records.json `
  --mdxDir C:\path\to\source\taqs `
  --htmlDir cdn\content\articles\taqs
```

Each emitted chunk includes:

- `text`: original text for LLM context and citation snippets
- `search_text`: normalized Arabic text for matching/search
- metadata from Algolia such as title, URL, category, authors, and summary
- `content_type`, `section`, `source_kind`, and `source_ref`

## Assistant KV Bulk Preparation

Prepare the generated chunk lookup for Cloudflare Workers KV:

```powershell
node scripts\prepare-assistant-kv-bulk.mjs
```

Default input:

- `analysis/assistant-ingest/chunk-lookup/wa3zat.json`

Default output:

- `analysis/assistant-ingest/kv/wa3zat-kv-bulk.json`

The script writes one KV entry per `chunk_id` and lean lexical fallback shards:

- `wa3zat:<source>:<index>` -> full original chunk JSON
- `lexical:domain:<semanticDomain>` -> compact metadata-only searchable records

Prepare combined Wa3zat + Bible Summary + Ma3lomat KV artifacts without
uploading. Use a combined file when multiple libraries share a semantic domain;
otherwise later uploads can overwrite the same `lexical:domain:<domain>` shard.

```powershell
node scripts\prepare-assistant-kv-bulk.mjs `
  --input analysis\assistant-ingest\chunk-lookup\wa3zat.json,analysis\assistant-ingest\chunk-lookup\bible-summary.json,analysis\assistant-ingest\chunk-lookup\ma3lomat.json `
  --out analysis\assistant-ingest\kv\assistant-kv-bulk.json `
  --lexicalKey lexical:domain `
  --manifestOut analysis\assistant-ingest\kv\assistant-kv-manifest.json
```

For repeated uploads, generate a smaller delta payload from the previous
manifest:

```powershell
node scripts\prepare-assistant-kv-bulk.mjs `
  --input analysis\assistant-ingest\chunk-lookup\wa3zat.json,analysis\assistant-ingest\chunk-lookup\bible-summary.json,analysis\assistant-ingest\chunk-lookup\ma3lomat.json `
  --out analysis\assistant-ingest\kv\assistant-kv-bulk.json `
  --lexicalKey lexical:domain `
  --previousManifest analysis\assistant-ingest\kv\assistant-kv-manifest.json `
  --manifestOut analysis\assistant-ingest\kv\assistant-kv-manifest.next.json `
  --deltaOut analysis\assistant-ingest\kv\assistant-kv-delta.json `
  --deletedOut analysis\assistant-ingest\kv\assistant-kv-deleted-keys.json
```

Upload `assistant-kv-delta.json` when it exists and has entries. Deleted keys
are reported separately and must not be removed remotely without explicit
migration approval.

When `--lexicalKey lexical:domain` is used, chunks with the `sermon` facet are
also written to `lexical:facet:sermon`. Domain shards stay lean, while this
small overlay keeps sermon body `search_text` available for teaching fallback
without loading the full Bible domain shard.

When domain lexical shards are present in KV, configure the Worker to route by
domain:

```text
ASSISTANT_LEXICAL_KEYS=lexical:domain
```

Upload the generated file to the configured Worker KV binding:

```powershell
cd workers\assistant
npx wrangler kv bulk put ..\..\analysis\assistant-ingest\kv\assistant-kv-bulk.json --binding ASSISTANT_CHUNKS
```

If the binding is not configured yet, upload by namespace ID:

```powershell
npx wrangler kv bulk put ..\..\analysis\assistant-ingest\kv\assistant-kv-bulk.json --namespace-id <KV_NAMESPACE_ID>
```

Verify a chunk and the lexical fallback key:

```powershell
npx wrangler kv key get "wa3zat:ElTariqElDa5ely:0" --binding ASSISTANT_CHUNKS
npx wrangler kv key get "lexical:domain:ta3lim" --binding ASSISTANT_CHUNKS
```

## Vectorize Embedding Preparation

Prepare Vectorize embeddings from the generated chunk lookup:

```powershell
$env:CLOUDFLARE_ACCOUNT_ID="your-account-id"
$env:CLOUDFLARE_API_TOKEN="your-api-token"
node scripts\prepare-vectorize-embeddings.mjs --batchSize 2 --maxRetries 4 --retryDelayMs 1000
```

Default input:

- `analysis/assistant-ingest/chunk-lookup/wa3zat.json`

Default output:

- `analysis/assistant-ingest/vectorize/wa3zat-embeddings.ndjson`

The script sends each chunk's normalized `search_text` to Workers AI using
`@cf/baai/bge-m3`. It writes Vectorize NDJSON where each vector `id` is the
original `chunk_id`. Do not embed original `text`; original text is hydrated
from KV after retrieval. Vector metadata includes `semanticDomain` and compact
comma-separated `facets` for future filtering.

Prepare Bible summary vectors without uploading:

```powershell
node --env-file=.env scripts\prepare-vectorize-embeddings.mjs `
  --input analysis\assistant-ingest\chunk-lookup\bible-summary.json `
  --out analysis\assistant-ingest\vectorize\bible-summary-embeddings.ndjson `
  --batchSize 1 --maxRetries 6 --retryDelayMs 1500
```

Remote KV upload, Vectorize insertion, index replacement, or index deletion are
separate operational migration steps and should not be run as part of local
corpus generation.

Workers AI can occasionally return transient `408`, `429`, or `5xx` responses.
The script retries those responses with linear backoff. If timeouts continue,
lower the batch size:

```powershell
node scripts\prepare-vectorize-embeddings.mjs --batchSize 1 --maxRetries 6 --retryDelayMs 1500
```

Upload the generated vectors:

```powershell
npx wrangler vectorize insert madraset-assistant-wa3zat --file=analysis\assistant-ingest\vectorize\wa3zat-embeddings.ndjson
```

If you are already inside the pinned `.local/ask-zico/worker`, use:

```powershell
npx wrangler vectorize insert madraset-assistant-wa3zat --file=..\..\analysis\assistant-ingest\vectorize\wa3zat-embeddings.ndjson
```

Verify the index after upload:

```powershell
npx wrangler vectorize info madraset-assistant-wa3zat
```

```mermaid
flowchart TD

  A["Parse CLI args<br/>+ DEFAULTS"] --> B

  B["Read metadata JSON<br/>(Algolia export)"] --> C

  C["For each record<br/>slugFromUrl"] --> D

  D{"loadSource<br/>slug"} -->|MDX found| E
  D -->|HTML found| F
  D -->|not found| MISS["Add to missing[ ]"]

  E["parseFrontmatter<br/>extract body<br/>mdxToPlainText<br/>(all # levels preserved)"] --> K
  F["findHtmlSource<br/>directory walker<br/>(.txt / .html / .md)<br/>htmlToPlainText<br/>(h1–h5 → # markers)"] --> K

  K["buildChunks<br/>splitLongText on fullText"] --> L

  L{"splitFromLevel<br/>whole article ≤ maxChars?"}
  L -->|yes| N
  L -->|no, try h1| L1{"h1 splits?"}
  L1 -->|yes| L1C["h1 chunks<br/>(recurse on each)"]
  L1 -->|no, try h2| L2{"h2 splits?"}
  L2 -->|yes| L2C["h2 chunks<br/>(recurse on each)"]
  L2 -->|no, try h3–h5| L3["h3 / h4 / h5<br/>(same pattern)"]
  L3 --> L4["splitByParagraphs<br/>then sentences"]

  L1C --> N
  L2C --> N
  L3 --> N
  L4 --> N

  N["Build chunk object<br/>extractChunkHeading · text<br/>search_text · metadata"] --> O

  O["Collect chunks[ ]"] --> P & Q

  P["writeJsonl<br/>library.jsonl"]
  Q["writeReport<br/>library-report.md"]
```

## Flat-File Retrieval Check

Run a simple lexical search over the generated JSONL before indexing into
Cloudflare:

```powershell
node scripts\search-rag-jsonl.mjs --query "أبانا الذي" --top 5
```

This is only a local smoke-test helper. It is useful for catching dirty
extraction, bad chunking, or missing metadata before building the Vectorize /
AI Search index.

```mermaid
flowchart TD
    A([main]) --> B[parseArgs\nprocess.argv.slice2]

    B -->|bad/missing args| ERR1([throw Error])
    B -->|missing --query| ERR2([throw Error: Usage])

    B --> C[loadJsonl\nargs.corpus]
    C --> D[fs.readFileSync\n→ split lines → JSON.parse each]

    D --> E[normalizeArabicForSearch\nquery]
    E --> F[NFKC normalize\nstrip diacritics\nunify Arabic letters]

    F --> G[tokenize\nquery]
    G --> H[normalize → split on whitespace\n→ filter tokens length > 1]

    H --> I[rows.map → scoreChunk\nchunk, queryTokens, normalizedQuery]

    I --> SC1[+20 if title contains full query]
    I --> SC2[+12 if search_text contains full query]
    I --> SC3[+10 if section contains full query]
    I --> SC4[+8 per token in title\n+4 per token in section\n+3 per token in summary]
    I --> SC5[+1–8 per token occurrences in text\ncapped at 8 each]

    SC1 & SC2 & SC3 & SC4 & SC5 --> J

    J[filter: score > 0] --> K[sort: descending by score]
    K --> L[slice: 0 to args.top]

    L --> M{hits.length > 0?}

    M -->|yes| OUT1[console.log each hit\ntitle / section / score\nurl, chunk_id, text snippet]
    M -->|no| OUT2([No hits.])
```

## Retrieval Eval

Run the validated Wa3zat retrieval eval set against the generated JSONL:

```powershell
node scripts\run-rag-retrieval-eval.mjs --tier core --top 5
```

Inputs:

- `scripts/evals/wa3zat-retrieval-eval.jsonl`
- `analysis/assistant-ingest/wa3zat.jsonl`

Default output:

- `analysis/assistant-ingest/wa3zat-retrieval-eval-results.md`

The eval runner uses the same intentionally simple lexical scoring as
`search-rag-jsonl.mjs`. It is not the production RAG retriever. Its job is to
catch obvious extraction, chunking, and metadata failures before moving to
semantic vector retrieval.

## Assistant Worker Retrieval Eval

Run the same Wa3zat eval set against the actual P0.3 Worker endpoint. Start the
Worker with remote bindings first:

```powershell
cd C:\Users\Yoga\OneDrive\Desktop\MadrasetElShamamsa-2021\workers\assistant
npm run dev
```

Then run the eval from the repo root:

```powershell
node scripts\run-assistant-worker-retrieval-eval.mjs `
  --endpoint http://localhost:8787/api/assistant/message `
  --token <ASSISTANT_EVAL_TOKEN> `
  --tier core `
  --top 5
```

Default output:

- `analysis/assistant-ingest/wa3zat-assistant-worker-retrieval-eval-results.md`

Optional raw response output:

```powershell
node scripts\run-assistant-worker-retrieval-eval.mjs `
  --endpoint http://localhost:8787/api/assistant/message `
  --token <ASSISTANT_EVAL_TOKEN> `
  --tier core `
  --top 5 `
  --rawOut analysis\assistant-ingest\wa3zat-assistant-worker-retrieval-raw.json
```

The Worker eval checks the same P0 retrieval gate as the local eval:

- expected source appears in top 5 at or above 80%
- every returned chunk has stable `chunk_id`, `doc_id`, URL, and original `text`
- `search_text` does not leak into the API response

## Cloudflare AI Search Eval

Cloudflare AI Search evals are now historical diagnostics, not the primary P0.3
path. The [post-mortem](../docs/features/agentic-chatbot-ai-search-postmortem.md)
records why AI Search failed the P0 gate: opaque IDs, weak recall, keyword
returning zero results, and no reliable first-class `chunk_id` hydration.

Run the same Wa3zat retrieval eval set against the Cloudflare AI Search public
`/search` endpoint only when reproducing or extending those diagnostics:

```powershell
node scripts\run-cloudflare-ai-search-eval.mjs `
  --endpoint https://<INSTANCE_ID>.search.ai.cloudflare.com/search `
  --tier core `
  --top 5 `
  --retrievalType hybrid
```

Default output:

- `analysis/assistant-ingest/wa3zat-cloudflare-ai-search-eval-results.md`
- Optional raw response output with `--rawOut <path>`

The script sends OpenAI-style `messages` requests to `/search`, disables query
rewrite by default, and records whether the expected source appears in the top
results. Use `--retrievalType hybrid|keyword|vector` to isolate whether misses
come from hybrid fusion, lexical matching, or vector matching.

For P0.3 implementation, prefer the controlled retrieval boundary in the standalone
Ask Zico Worker: Vectorize IDs must equal `chunk_id`, lexical fallback must
return stable chunk IDs, fusion happens by `chunk_id`, and final citations are
hydrated from the chunk lookup store using original `text`.

Final AI Search diagnostic commands:

```powershell
node scripts\run-cloudflare-ai-search-eval.mjs `
  --endpoint https://<INSTANCE_ID>.search.ai.cloudflare.com/search `
  --tier core `
  --top 10 `
  --retrievalType hybrid `
  --out analysis\assistant-ingest\wa3zat-cloudflare-ai-search-eval-hybrid.md `
  --rawOut analysis\assistant-ingest\wa3zat-cloudflare-ai-search-raw-hybrid.json

node scripts\run-cloudflare-ai-search-eval.mjs `
  --endpoint https://<INSTANCE_ID>.search.ai.cloudflare.com/search `
  --tier core `
  --top 10 `
  --retrievalType keyword `
  --out analysis\assistant-ingest\wa3zat-cloudflare-ai-search-eval-keyword.md `
  --rawOut analysis\assistant-ingest\wa3zat-cloudflare-ai-search-raw-keyword.json

node scripts\run-cloudflare-ai-search-eval.mjs `
  --endpoint https://<INSTANCE_ID>.search.ai.cloudflare.com/search `
  --tier core `
  --top 10 `
  --retrievalType vector `
  --out analysis\assistant-ingest\wa3zat-cloudflare-ai-search-eval-vector.md `
  --rawOut analysis\assistant-ingest\wa3zat-cloudflare-ai-search-raw-vector.json
```

Current P0 result for the single-file `wa3zat.json` upload:

- Top-5: `6/40`
- Empty responses: `25/40`
- Status: `FAIL`
- Report: `analysis/assistant-ingest/wa3zat-cloudflare-ai-search-eval-results.md`

Final AI Search diagnostic result for the retrieval-oriented Markdown upload:

- Hybrid top-10: `15/40`
- Keyword top-10: `0/40`
- Vector top-10: `15/40`
- Status: `FAIL`
- Reports:
  - `analysis/assistant-ingest/wa3zat-cloudflare-ai-search-eval-hybrid.md`
  - `analysis/assistant-ingest/wa3zat-cloudflare-ai-search-eval-keyword.md`
  - `analysis/assistant-ingest/wa3zat-cloudflare-ai-search-eval-vector.md`

```mermaid
flowchart TD
    A([Start]) --> B[Parse CLI args\n--corpus, --eval, --out, --tier, --top]
    B --> C{Valid args?}
    C -- No --> ERR1([Throw Error])
    C -- Yes --> D[Load corpus JSONL\nloadJsonl corpus]
    D --> E[Load eval JSONL\nloadJsonl eval]
    E --> F[Filter items\nby tier]
    F --> G{Any items\nfor tier?}
    G -- No --> ERR2([Throw Error])
    G -- Yes --> H[For each eval item...]

    H --> I[search rows, item.query, top]

    subgraph search [search Function]
        I --> J[normalizeArabicForSearch query]
        J --> K[tokenize query → queryTokens]
        K --> L[For each corpus chunk:\nscoreChunk chunk, queryTokens, normalizedQuery]

        subgraph score [scoreChunk Function]
            L --> M[Normalize title, section, summary]
            M --> N[+12 if text contains full query\n+20 if title matches\n+10 if section matches]
            N --> O[For each token:\n+8 title, +4 section,\n+3 summary, +1–8 text occurrences]
        end

        O --> P[Filter score > 0\nSort descending\nSlice top N]
    end

    P --> Q[Find expected source\nin top hits by source_ref slug]
    Q --> R{Expected source\nfound in hits?}
    R -- Yes --> S[pass = true\nrank = index + 1]
    R -- No --> T[pass = false\nrank = null]

    S --> U[Collect result]
    T --> U
    U --> V{More eval\nitems?}
    V -- Yes --> H
    V -- No --> W[renderReport\nresults, items, args]

    subgraph report [renderReport]
        W --> X[Compute pass count & top-1 count]
        X --> Y[Check threshold: passed / total ≥ 0.8]
        Y --> Z[Build markdown table\nID, Expected, Rank, Top Results, Notes]
        Z --> AA[List misses]
    end

    AA --> AB[Write report to --out path]
    AB --> AC[Print summary to stdout]
    AC --> AD([End])
```
