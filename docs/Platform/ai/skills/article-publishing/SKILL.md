---
name: article-publishing
description: Make an already published Madraset El Shamamsa article discoverable in the sitemap, Algolia, and Ask Zico. Start with the library and article title.
---

# Publish article discovery updates

Use the root [AGENTS.md](../../../../../AGENTS.md) approval workflow. Verify the public article before changing discovery data. Use [hymn-library-onboarding](../hymn-library-onboarding/SKILL.md) when the hymn itself still needs to be published.

## Resolve the article

Match the title against published records in the requested library. Normalize Unicode and trim whitespace when matching. Use the record's URL and objectID as stored by the exporter. Resolve a duplicate title within that library with the user before editing. Open the canonical URL and check that the expected title and body render. A successful HTTP status by itself can also be a placeholder page.

## Sitemap and search

1. Parse [sitemap.xml](../../../../../madraset-elshamamsa.com/sitemap.xml) as XML and compare decoded `loc` values against the canonical URL. Add an escaped `loc` in a new `url` element only if absent. Preserve unrelated edits and confirm the URL appears once. Check the live sitemap after the normal site release.
2. Choose the owning exporter under [php/algolia](../../../../../madraset-elshamamsa.com/php/algolia/). Most use `export_<library>_records.php`. The exceptions include `bible-summary` → `export_bible_records.php`, `aqwal` → `export_quotes_records.php`, and `kotob` → `export_book_records.php` (writes `kotob_records.json`). Use `export_taqs_records.php` for `taqs_records.json`. `export_all_articles.php` writes a legacy Taqs-only file.
3. Run the exporter against an approved published source in an isolated PHP run. These scripts write beside themselves, so stage a copy under ignored `analysis/` and configure the PHP document root for the approved read-only database connection or published-row snapshot. Select the single record by canonical URL. Update or append it by objectID in the checked-in library JSON and preserve every unrelated record. Write a one-element JSON array to ignored `analysis/` for the import and confirm its objectID, title, and URL.
4. Validate the payload with `node scripts/upload-algolia-records.mjs --input <single-record.json>`. Import it using the authenticated dashboard or the same helper with `--execute true` and credentials supplied through the environment. Confirm the application and index against [search.php](../../../../../madraset-elshamamsa.com/search.php) before writing. The current index is `shamamsaMEF`. Verify completion by searching for the title and confirming the exact URL.

## Ask Zico

Read the [operations runbook](../../../ask-zico-operations.md) and [rag-ingestion](../rag-ingestion.md). Confirm the library's metadata and source paths in [generate-rag-jsonl.mjs](../../../../../scripts/generate-rag-jsonl.mjs). For Al7an, the Algolia export supplies metadata and the source is a slug-matched MDX file under `madraset-elshamamsa-content/content/blog/al7an`. Read [rag-library-onboarding](../rag-library-onboarding.md) when a durable source is missing. The [Al7an MDX generator](../../../../../scripts/generate-al7an-mdx.mjs) requires the exported records and published rows to match by title and count. For one hymn, supply a one-record metadata array and one published row. Compare the resulting MDX to the full published text and preserve source material the generator omits or the Algolia exporter truncates.

Run the RAG generator with the owning library, an explicit metadata path and source directory, and an ignored output directory. Confirm the generated chunks cite the canonical URL and retain the expected library, semantic domain, and readable source text. Feed the generated `chunk-lookup/<library>.json` to both `prepare-vectorize-embeddings.mjs` and `prepare-assistant-kv-bulk.mjs`. Build shared lexical entries from the active Worker's current KV shards with the article merged in by chunk ID. Recheck the affected shards before writing to preserve concurrent changes and confirm all unrelated entries are retained. Production corpus upload requires explicit approval under the ingestion workflow.

Follow [rag-eval](../rag-eval.md) to check that a title-specific question retrieves the article in the top five and that the answer cites the canonical URL. Report sitemap, Algolia, and Ask Zico status independently, including the exact pending dependency for any incomplete step. On retry, check existing state and reuse the canonical objectID and generated chunk IDs.
