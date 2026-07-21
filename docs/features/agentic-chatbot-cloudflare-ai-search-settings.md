# Agentic Chatbot Cloudflare AI Search Settings

  Last updated: 2026-06-07 | Status: Historical diagnostic

## Summary

This document records the Cloudflare AI Search settings and failure analysis
from the P0 assistant retrieval proof of concept. AI Search is no longer the
primary P0.3 retrieval backend; it is retained as historical diagnostic evidence
for why the project moved to controlled Worker retrieval.

Cloudflare AI Search is still changing quickly. Re-check the linked Cloudflare
docs before changing production settings.

## Context

The P0 assistant flow uses:

- `analysis/assistant-ingest/wa3zat.jsonl` for local retrieval checks.
- `analysis/assistant-ingest/wa3zat.json` or per-chunk JSON files for Cloudflare
  AI Search upload.
- `workers/assistant/` as the public API boundary.

The Worker should not use AI Search as the P0.3 primary retriever. The beta UI
should not call any AI Search public endpoint directly during P0, because the
Worker owns beta token validation, response shape, retrieval hydration, and
later model guardrails.

## Historical Settings Tested

| Area             | Setting                   | Recommendation                                                              | Justification                                                                                                                                                                               |
| ---------------- | ------------------------- | --------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Resources        | AI Gateway                | Keep `default`                                                              | Reasonable starting point for Cloudflare-hosted search/generation traffic.                                                                                                                  |
| Public URL       | Public access             | Disable for P0                                                              | Public endpoints do not require authentication. P0 requires the Worker beta token.                                                                                                          |
| Public URL       | Rate limits / CORS        | Configure only if public endpoint is enabled for manual testing             | Cloudflare public endpoints can expose `/search`, `/chat/completions`, and `/mcp`; lock allowed origins and request volume if enabled.                                                      |
| Custom Metadata  | Metadata fields           | Add `content_type`, `library`, `language`, `source_kind`, `source_ref`      | Enables filtering and later boosting while staying within Cloudflare's maximum of 5 custom fields.                                                                                          |
| Embedding        | Embedding model           | Keep `@cf/qwen/qwen3-embedding-0.6b`                                        | Supported AI Search embedding model with 1,024 dimensions and 4,096 input-token support. Good first choice for Arabic/multilingual retrieval testing.                                       |
| Embedding        | Chunk size                | Keep `1024 tokens` for initial POC                                          | Reasonable default, but only if upload structure preserves meaningful content boundaries.                                                                                                   |
| Embedding        | Chunk overlap             | Keep disabled for pre-chunked corpus                                        | The local generator already chunks semantically. Overlap can duplicate snippets and citations.                                                                                              |
| Hybrid search    | Enabled                   | Keep enabled                                                                | Hybrid search combines vector retrieval with BM25 keyword matching, useful for Arabic spelling variants, titles, Coptic, and transliterated terms.                                          |
| Hybrid search    | Fusion method             | Keep `Reciprocal Rank Fusion`                                               | Cloudflare documents `rrf` as the default and recommended option for most cases.                                                                                                            |
| Hybrid search    | Keyword match mode        | Keep `OR` for P0 evals                                                      | Increases recall while the corpus is small. Test `AND` later if irrelevant chunks dominate.                                                                                                 |
| Hybrid search    | Keyword tokenizer         | Keep `Character Trigram` for now, then test                                 | Trigrams can help partial matches and spelling variation, although Cloudflare describes Porter stemming as the natural-language default. Compare against evals before changing.             |
| Query rewrite    | Enabled                   | Disable for P0 retrieval evals                                              | Query rewriting can help conversation follow-ups, but may rewrite religious, Coptic, or liturgical terms in ways that make evaluation harder. The Worker currently disables it per request. |
| Retrieval        | Match threshold           | Keep `0.3` initially                                                        | Recall-first value. Raise only if manual checks show too many irrelevant chunks.                                                                                                            |
| Retrieval        | Maximum number of results | Use `5` for raw retrieval inspection; consider `6-8` for P0.4 answers       | The dashboard value can be overridden per request by the Worker. Fewer results are easier to inspect; more context can help answer synthesis.                                               |
| Retrieval        | Boost by                  | Leave unconfigured                                                          | Add boosting only after metadata fields exist and eval failures show a ranking problem.                                                                                                     |
| Reranking        | Enabled                   | Test both enabled and disabled                                              | Reranking can improve precision but adds latency. Use manual evals to decide.                                                                                                               |
| Reranking        | Model                     | Keep `@cf/baai/bge-reranker-base` if reranking is enabled                   | Cloudflare default reranking model.                                                                                                                                                         |
| Similarity cache | Cache strictness / TTL    | Use off, weak, or short TTL during eval iteration; use stronger cache later | Strong 48-hour caching can hide indexing and setting changes while tuning retrieval.                                                                                                        |
| Generation       | Generation model          | Not important for P0.3 `/search` usage                                      | P0.3 returns raw retrieval results. P0.4 should use the Worker-owned model path and grounding prompt.                                                                                       |
| Generation       | System prompt             | Do not rely on the default for beta answers                                 | The default prompt is not strict enough for liturgical refusal and citation rules.                                                                                                          |
| General          | Sync interval             | Keep `6 hours` for website/R2 sources; irrelevant for built-in upload       | Cloudflare docs state built-in storage is indexed immediately, while external sources sync on jobs.                                                                                         |
| General          | Namespace                 | Keep `default`                                                              | One namespace is enough for the Wa3zat P0 pivot corpus.                                                                                                                                     |

## Retrieval Bake-Off Result

AI Search was rejected as the primary P0.3 retrieval backend. The controlled
Worker retrieval stack using Direct Vectorize, lexical fallback, fusion/rerank,
and lookup hydration passed the P0 gate.

| Variant            | Input Shape                                                                        | What It Tests                                                                            | Status                                        |
| ------------------ | ---------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------- | --------------------------------------------- |
| AI Search A        | One large `wa3zat.json` array                                                      | Whether uploaded JSON arrays preserve usable chunk identity                              | Failed: `6/40` Top-5, `25/40` empty responses |
| AI Search B        | One retrieval-oriented `.md` file per original chunk via Items or built-in storage | Whether atomic files preserve stable `chunk_id` while keeping AI Search hybrid retrieval | Deferred; no longer required for P0.3         |
| Direct Vectorize C | `chunk_id` as vector ID, embedding generated from `search_text`                    | Whether explicit vector IDs plus hydration outperform AI Search control issues           | Selected control path                         |

P0.3 accepted the controlled Worker path after the 40-question Wa3zat eval
returned top-5 `39/40`, rank-1 `33/40`, and invariant failures `0`. AI Search
can be revisited later only if it can preserve stable original `chunk_id`
semantics and beat the controlled retriever on the same eval set.

## Upload Shape

Do not upload JSONL to AI Search. Cloudflare recognizes JSON as
`application/json`, while JSONL may fail with
`unable_to_determine_file_content_type`.

Historical AI Search upload guidance:

1. Retrieval-oriented Markdown files from
   `analysis/assistant-ingest/cloudflare-search-docs/wa3zat/` for AI Search B.
   These files contain stable IDs and normalized retrieval text only.
2. Keep `analysis/assistant-ingest/chunk-lookup/wa3zat.json` as the source of
   truth for hydration. The Worker should return original `text` from this
   lookup, not snippets from AI Search.
3. The per-chunk JSON files under `analysis/assistant-ingest/cloudflare-json/`
   are useful for inspection, but they are not the preferred AI Search upload
   shape because Cloudflare treats JSON fields as document content.
4. Do not upload manifest files; they are audit files, not retrieval content.

The current single-file `wa3zat.json` upload is not good enough for P0. On
2026-06-04, the Cloudflare public `/search` eval returned:

- Top-5 expected source: `6/40`
- Rank-1 expected source: `6/40`
- Empty responses: `25/40`
- Status: `FAIL`

The result chunks were keyed as `wa3zat.json`, and snippets contained fragments
of the JSON array including `search_text`. This indicates that AI Search is
chunking the uploaded JSON array as one large source document rather than
preserving the local corpus chunk boundaries.

Per-chunk JSON is necessary but insufficient. A user-observed per-chunk JSON
upload still split a single generated chunk into separate Cloudflare chunks,
including one chunk for the original `text` field and another for normalized
`search_text`. That means JSON fields are not reliable app-level metadata in AI
Search, and user-facing citation text must be hydrated from our own chunk
lookup.

## Hydration Requirement

The dual-field corpus contract is load-bearing:

- `search_text` is optimized for retrieval and may be normalized.
- `text` is the original Arabic/Coptic/transliterated source text used for model
  context and user-facing citations.

Every retrieval backend must return or preserve a stable `chunk_id`. The Worker
then hydrates:

1. Retrieve hits from AI Search or Vectorize.
2. Extract `chunk_id` from file key, returned metadata, or vector ID.
3. Load the full record from `chunk-lookup/<library .json` in P0, or R2/KV/D1 in
   a deployed setup.
4. Return hydrated original `text`, `title`, `url`, `section`, and
   `content_type`.

The selected P0.3 Worker path implements this requirement with semantic
Vectorize hits plus local lexical hits, merged and reranked in the Worker by
stable `chunk_id`, then hydrated from the chunk lookup.

## Historical AI Search Eval Checklist

After any Cloudflare setting or upload-shape change:

1. Run the local baseline:

   ```powershell
   node scripts\run-rag-retrieval-eval.mjs --tier core --top 5
   ```

2. Query Cloudflare AI Search with the same core questions.
3. Record whether the expected source appears in the top 5.
4. Confirm returned snippets display original `text`, not normalized
   `search_text`.
5. Inspect at least 10 retrieval misses before changing thresholds or tokenizer
   settings.
6. Re-test with reranking enabled and disabled before deciding whether the
   added latency is worth it.

## Related Files

- `docs/features/agentic-chatbot-implementation-plan.md`
- `docs/features/agentic-chatbot-architecture.md`
- `docs/features/agentic-chatbot-wa3zat-eval.md`
- `scripts/generate-rag-jsonl.mjs`
- `scripts/run-rag-retrieval-eval.mjs`
- `workers/assistant/README.md`

## Cloudflare References

- [AI Search configuration overview](https://developers.cloudflare.com/ai-search/configuration/)
- [Hybrid search](https://developers.cloudflare.com/ai-search/configuration/indexing/hybrid-search/)
- [Keyword search](https://developers.cloudflare.com/ai-search/configuration/indexing/keyword-search/)
- [Chunking](https://developers.cloudflare.com/ai-search/configuration/indexing/chunking/)
- [Metadata](https://developers.cloudflare.com/ai-search/configuration/indexing/metadata/)
- [Result filtering](https://developers.cloudflare.com/autorag/configuration/retrieval-configuration/)
- [Reranking](https://developers.cloudflare.com/ai-search/configuration/retrieval/reranking/)
- [System prompt](https://developers.cloudflare.com/ai-search/configuration/retrieval/system-prompt/)
- [Public endpoint settings](https://developers.cloudflare.com/ai-search/configuration/retrieval/public-endpoint/)
- [Supported models](https://developers.cloudflare.com/ai-search/configuration/models/supported-models/)

## Open Questions / Risks

- AI Search may chunk one large JSON array differently from the local generator.
  If so, per-chunk JSON files or direct Vectorize will be more reliable.
- Metadata fields are limited to 5 custom fields and text values are limited to
  500 characters, so full source text should not be treated as custom metadata.
- Some settings, such as the embedding model, are not editable after instance
  creation. If model choice becomes a blocker, create a new instance for a
  retrieval bake-off rather than mutating the active P0 instance blindly.


