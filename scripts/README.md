# Scripts

## RAG JSONL Generation

Generate a local JSONL corpus for the assistant RAG pipeline:

```powershell
node scripts\generate-rag-jsonl.mjs --library wa3zat
```

Default output goes to:

- `analysis/assistant-ingest/wa3zat.jsonl`
- `analysis/assistant-ingest/wa3zat-report.md`

The `analysis/` directory is ignored by Git, so generated corpus files stay
local unless intentionally moved elsewhere.

The generator currently defaults to the Wa3zat pivot corpus:

- metadata: `madraset-elshamamsa.com/php/algolia/wa3zat_records.json`
- source MDX: `C:/Users/Yoga/OneDrive/Desktop/madraset-elshamamsa-content/content/blog/wa3zat`
- fallback HTML: `cdn/content/articles/wa3zat`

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
