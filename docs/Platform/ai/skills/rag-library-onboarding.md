# Skill: rag-library-onboarding

## When To Use

- Adding a new assistant library from legacy site pages, SQL dumps, JSON exports,
  CDN fragments, or existing content folders.
- Turning raw source material into durable MDX before RAG ingestion.
- Updating an existing library's source extraction when important content is
  missing or poorly formatted.

Use this before `rag-ingestion`. The ingestion pipeline should read clean MDX
and metadata, not scrape rendered pages or parse raw legacy files directly.

## Scope And Risk

Subsystems: external content repositories, `content/`, legacy PHP/SQL/JSON
inputs, generated MDX, and assistant corpus metadata.

Risk: Medium to high. Library onboarding can mass-create content files and can
accidentally drop meaningful text from included fragments, SQL fields, side
tables, or metadata. Always inspect representative outputs before ingestion.

Never execute SQL dumps. Treat SQL files as read-only source text unless the
user gives separate `SQL_APPROVED` permission for SQL review.

## Process

1. Inventory the source.

Identify:

- Canonical public records and expected count.
- Raw content source, such as SQL table rows, PHP wrappers, JSON metadata, or CDN
  text fragments.
- Included or delegated body fragments.
- Legacy wrapper pages that render DB fields or JSON fields into additional
  content sections. Inspect these even when the main body appears to come from
  CDN fragments; do not assume wrapper PHP is only page chrome.
- Existing routes, slugs, public URLs, and publication flags.
- Metadata users may ask about, such as category, author, occasion, tags,
  testament, book, section, date, or source collection.

For the future cartoon library, use
`madraset-elshamamsa.com/php/algolia/cartoon_records.json` as the public record
inventory. It should be labeled as `semanticDomain: bible` with a `cartoon`
facet during ingestion, but do not create local cartoon MDX/corpus artifacts
unless that onboarding task is explicitly approved.

2. Build a generator instead of hand-editing output.

Create or update a repeatable script that:

- Reads source files without executing them.
- Joins metadata and body content deterministically.
- Includes delegated fragments, such as legacy PHP/text body includes.
- Recreates source-backed wrapper-rendered sections from read-only source data
  when a PHP page outputs DB/JSON fields that are not present in the fragment
  files.
- Converts HTML to clean Markdown or MDX.
- Converts `ul`/`ol`/nested lists to Markdown lists.
- Removes navbar, footer, contact forms, generated page chrome, scripts, and
  unrelated links.
- Preserves meaningful headings, emphasis, quotes, references, and images when
  they are part of the content.
- Emits stable slugs and stable frontmatter.

3. Preserve rich frontmatter.

Frontmatter is useful for retrieval, filtering, citation display, future static
site regeneration, and user questions such as "sermons about Nativity".

Include all meaningful metadata available from the source, for example:

- `title`
- `slug`
- `library`
- `semanticDomain`
- `contentType`
- `sourceUrl`
- `category`
- `authors`
- `speaker`
- `occasion`
- `tags`
- `summary`
- `keywords`
- source-specific fields such as `book`, `testament`, `part`, or `order`
- for cartoon/story-navigation records, preserve `imageUrl`, `videoUrl` when
  available, story category, source URL, and keywords, while avoiding invented
  transcripts or full Bible text
- `semanticDomain` and `facets` when the source is already labeled according to
  `docs/features/assistant-semantic-domain-taxonomy.md`

Do not hide important metadata only in generated prose. Store it in frontmatter
and, when useful for readers, render it in the Markdown body too.

4. Make the MDX rich enough to regenerate pages later.

Prefer clean Markdown structure over plain text dumps:

- One clear `#` title.
- Meaningful `##` and `###` sections.
- Markdown lists instead of HTML lists.
- Tables only when the source is naturally tabular.
- Short metadata sections when they help future page rendering.
- No page chrome or duplicated title clutter.

Keep HTML only when Markdown cannot represent the content safely.

5. Validate generated content.

Before handing off to RAG ingestion:

- Confirm generated file count equals published record count.
- Manually inspect representative files across normal, long, multi-part, and
  edge-case records.
- Search for mojibake markers, page chrome terms, broken include markers, and
  missing fragment warnings.
- Compare special legacy wrapper pages against generated MDX when they render
  content from source fields outside the normal body path.
- Run the content repo typecheck/build if MDX is compiled there.
- Re-run the generator after fixing extraction so output remains reproducible.

## Hand-Off To RAG Ingestion

After MDX generation is stable:

- Add or update `scripts/generate-rag-jsonl.mjs` library configuration.
- Ensure `content_type`, library, semantic domain, source URL, and metadata are
  present in generated JSONL.
- Add a retrieval eval dataset for the new library.
- Run `rag-ingestion` to generate JSONL, KV, Vectorize, and reports.
- Run `rag-eval` for the new library and existing regression libraries.

## Definition Of Done

- The library has a repeatable generator or clear source update path.
- Generated MDX contains all meaningful source body content and metadata.
- Representative files are clean, readable, and free of page chrome.
- Content build/typecheck passes when applicable.
- The RAG ingestion owner can regenerate corpus artifacts without revisiting raw
  legacy parsing decisions.
