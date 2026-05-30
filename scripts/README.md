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
