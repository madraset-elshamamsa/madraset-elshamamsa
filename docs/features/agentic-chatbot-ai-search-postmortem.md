# Agentic Chatbot AI Search Postmortem

  Last updated: 2026-06-07 | Status: Draft

## Summary

Cloudflare AI Search is not suitable as the primary P0 retrieval backend for the
agentic chatbot in its current form.

The product is attractive because it offers hosted ingestion, embeddings,
hybrid search, reranking, and generation in one Cloudflare-managed surface. For
this project, the critical requirements are stricter:

- Stable `chunk_id` identity for every retrieved result.
- Retrieval over normalized `search_text`.
- Answer context and citations hydrated from original `text`.
- Reliable Arabic and Egyptian-dialect retrieval.
- Feedback joins in D1 by `chunk_id` and `doc_id`.

The experiments showed that AI Search did not meet the P0 retrieval gate. More
importantly, the failures were structural rather than simple setting mistakes:
the keyword side returned no results, hybrid search effectively collapsed to
vector-only behavior, and returned IDs were opaque rather than the original
application chunk IDs.

This does not mean AI Search is bad generally. It means it is the wrong primary
control layer for this citation-bound Arabic assistant at P0.

## Decision

Do not use Cloudflare AI Search as the primary P0 retrieval backend.

Keep the reports and raw responses as evidence. Proceed toward a controlled
retrieval stack:

1. Direct semantic retrieval where vector ID equals `chunk_id`.
2. Hydration from our own lookup store using original `text`.
3. Explicit lexical retrieval for exact Arabic, Coptic, transliterated, title,
   author, and liturgical terms.
4. Fusion and reranking measured against the same eval set.

Follow-up result:

- The controlled Worker retrieval stack passed P0.3 on the 40-question Wa3zat
  core eval.
- Expected source in top 5: `39/40` (`98%`).
- Expected source at rank 1: `33/40` (`83%`).
- Invariant failures: `0`.
- Report:
  `analysis/assistant-ingest/wa3zat-assistant-worker-retrieval-eval-results.md`.

## P0 Retrieval Requirements

This assistant is not a generic chat-over-docs demo. It is a religious education
assistant where citation correctness is load-bearing.

The retrieval backend must preserve these invariants:

| Requirement             | Why It Matters                                                                  |
| ----------------------- | ------------------------------------------------------------------------------- |
| Stable `chunk_id`       | Enables hydration, citation tracking, and D1 feedback joins.                    |
| Dual text surfaces      | `search_text` is normalized for retrieval; `text` is original user-facing text. |
| Original text hydration | The model must not answer from normalized retrieval text.                       |
| Low empty-response rate | Empty retrieval leads directly to refusals or hallucination risk.               |
| Arabic dialect support  | Egyptian dialect, spelling variants, morphology, and religious vocabulary vary. |
| Eval-first selection    | Backend choice must be based on our Wa3zat eval, not vendor defaults.           |

## Experiments

All Cloudflare AI Search runs used the same 40-question core Wa3zat eval set.
The P0 retrieval gate is expected source in top 5 at 80% or better.

| Variant                  | Input Shape / Mode                                           | Result                                                         | Status |
| ------------------------ | ------------------------------------------------------------ | -------------------------------------------------------------- | ------ |
| Local lexical baseline   | Local JSONL over generated `search_text`                     | Top-5 `37/40`, rank-1 `33/40`                                  | Pass   |
| AI Search A              | One large `wa3zat.json` array                                | Top-5 `6/40`, empty `25/40`                                    | Fail   |
| AI Search per-chunk JSON | One JSON file per generated chunk                            | Split `text` and `search_text` into separate Cloudflare chunks | Fail   |
| AI Search B, hybrid      | One Markdown file per chunk, `retrieval_type=hybrid`, top 10 | Top-10 `15/40`, rank-1 `14/40`, empty `24/40`                  | Fail   |
| AI Search B, keyword     | Same Markdown files, `retrieval_type=keyword`, top 10        | Top-10 `0/40`, empty `40/40`                                   | Fail   |
| AI Search B, vector      | Same Markdown files, `retrieval_type=vector`, top 10         | Top-10 `15/40`, rank-1 `15/40`, empty `25/40`                  | Fail   |

The move from top 5 to top 10 did not improve recall. That ruled out the simple
explanation that correct chunks were just below the cutoff.

## What Did Not Work

### JSONL Upload

JSONL was not accepted as an AI Search upload format in this workflow. The UI
reported `unable_to_determine_file_content_type`.

Lesson: do not assume JSONL is accepted by managed ingestion products. Keep JSONL
for local eval and direct indexing pipelines, but use upload formats the target
service explicitly recognizes.

### One Large JSON Array

Uploading one large `wa3zat.json` array caused Cloudflare to treat the array as a
large source document. Returned snippets contained fragments of serialized JSON,
including normalized `search_text`.

This failed the core identity contract: local chunks were no longer the same
units as remote chunks.

Lesson: managed document ingestion may re-chunk structured files as text unless
the product explicitly supports preserving item-level records.

### Per-Chunk JSON

Per-chunk JSON was better than one large JSON array, but it still did not solve
the problem. Cloudflare could split fields from a single chunk into separate
retrieval chunks, including separate surfaces for original `text` and normalized
`search_text`.

That is dangerous for this assistant because the answer context must be original
Arabic text, not normalized search text.

Lesson: JSON fields are not equivalent to application metadata. If the backend
treats fields as document content, the app still needs a separate hydration
layer.

### Per-Chunk Markdown

Per-chunk Markdown gave the best AI Search result, but it still failed:

- Hybrid top-10 was only `15/40`.
- Empty responses remained `24/40`.
- Returned IDs were Cloudflare opaque IDs, not application `chunk_id` values.
- Hydration required parsing `chunk_id:` from returned text.

This proved that atomic files helped identity somewhat, but not retrieval
quality enough for P0.

Lesson: preserving a visible `chunk_id` in text is a fallback, not a strong
identity guarantee.

### Keyword Search

Keyword-only search returned no chunks:

- Top-10 `0/40`.
- Empty `40/40`.
- Raw responses showed `keyword_result_count: 0`.

Hybrid responses also showed `keyword_result_count: 0`, so the hybrid path did
not provide meaningful lexical recall for this corpus.

Lesson: never assume a managed "hybrid search" label means both sides are
working for your language, tokenizer, corpus shape, and upload format. Test
keyword, vector, and hybrid separately.

### Threshold And Top-K Tuning

Lowering the match threshold to the lowest UI option and increasing requested
results to top 10 did not improve recall. Empty responses remained nearly the
same.

Lesson: if top-k and threshold changes do not move recall, the problem is likely
indexing, scoring, language/tokenization, response filtering, or backend fit.

## Why It Failed For This Project

The exact internal cause is Cloudflare-specific and not fully observable, but
the evidence points to several practical causes.

1. AI Search did not preserve our chunk IDs as first-class retrieval IDs.
2. JSON ingestion treated fields as content, not durable app metadata.
3. Keyword retrieval did not index or match this Arabic/Egyptian corpus
   effectively.
4. Hybrid retrieval behaved like vector retrieval because keyword result counts
   were zero.
5. Vector retrieval alone was far below the P0 gate.
6. Managed re-chunking conflicted with our local chunking and hydration design.

These are not small tuning issues. They affect the assistant's ability to cite,
debug, and learn from feedback.

## What We Learned

### 1. Retrieval Quality Is Not The Only Criterion

A backend can return some relevant snippets and still be unsuitable if it cannot
preserve application identity.

For this assistant, a mediocre retriever with stable IDs is easier to improve
than a black-box retriever with opaque chunks and weak observability.

### 2. Original Text Hydration Is Non-Negotiable

The corpus has two text surfaces:

- `search_text`: normalized for retrieval.
- `text`: original source for answers and citations.

Any backend that mixes these surfaces requires a hydration layer. The model
should receive original formatted text, not normalized retrieval text.

### 3. Arabic And Egyptian Dialect Need Explicit Handling

Arabic retrieval is affected by morphology, spelling variation, dialectal terms,
and inconsistent orthography. Egyptian dialect adds another layer of variation.

Research on dialectal Arabic NLP notes that noisy spelling, lexical variation,
and morpho-syntactic differences increase sparsity and hurt model accuracy.
Research on Arabic RAG also points toward sentence-aware chunking, strong
multilingual embeddings, and reranking rather than a one-size-fits-all pipeline.

### 4. Hybrid Search Must Be Proved, Not Assumed

Hybrid retrieval is still the right target shape, but it must be our controlled
hybrid:

- semantic candidates from vector search,
- lexical candidates from a keyword index,
- fusion by stable `chunk_id`,
- reranking over hydrated candidate text.

The managed AI Search hybrid setting did not deliver lexical candidates for this
corpus.

### 5. Raw Responses Should Be Captured Early

The raw responses made the failure obvious:

- keyword result counts were zero,
- hybrid search methods showed vector behavior,
- returned chunk IDs were opaque,
- empty responses were true empty chunk lists, not parser mistakes.

Without raw response capture, we could have wasted time tuning settings.

## Implemented Follow-Up Architecture

P0.3 proceeded with the controlled retrieval stack recommended by this
postmortem.

```mermaid
flowchart TD
    Q["User Arabic / Egyptian query"] --  N["Normalize query"]
    N --  V["Semantic retrieval: Vectorize"]
    N --  L["Lexical retrieval: keyword index"]
    V --  F["Fuse by chunk_id"]
    L --  F
    F --  H["Hydrate original text"]
    H --  R["Rerank top candidates"]
    R --  A["Answer with citations"]
```

Implemented controlled version:

1. Embed `search_text`.
2. Store vector ID as `chunk_id`.
3. Retrieve top 30 to 50 semantic candidates.
4. Retrieve lexical candidates from normalized text.
5. Merge by `chunk_id` using reciprocal rank fusion or weighted scores.
6. Hydrate original `text`.
7. Rerank the merged candidate set, including deterministic title/section
   handling for the Wa3zat pivot corpus.
8. Evaluate against the same 40-question set.

## Evaluation Result For The Next Attempt

Direct Vectorize alone was not treated as the final retrieval design. The P0.3
Worker uses a controlled hybrid stack:

| Variant            | Purpose                                      |
| ------------------ | -------------------------------------------- |
| Vector-only        | Measures semantic retrieval quality.         |
| Lexical-only       | Measures exact-term/title/dialect matching.  |
| Hybrid fusion      | Measures combined recall.                    |
| Hybrid + reranking | Measures final top-5 precision and ordering. |

Promotion criteria and result:

- Top-5 expected source at or above 80%: **met, 39/40**.
- Low empty-response rate: **met for the eval set**.
- Every hit has stable `chunk_id`: **met**.
- Returned answer context is original `text`: **met**.
- Misses are explainable and actionable: **one miss remains for review before
  expanding beyond Wa3zat**.

## Shareable Lessons

- Do not upload a large JSON array to a managed RAG product unless it guarantees
  item-level identity preservation.
- JSON fields are not necessarily metadata. They may become searchable content.
- Test keyword-only, vector-only, and hybrid retrieval separately.
- Capture raw retrieval responses before tuning settings.
- For Arabic and dialectal content, plan for normalization, lexical retrieval,
  dense retrieval, fusion, and reranking.
- Treat vendor defaults as a starting hypothesis, not an architecture decision.
- In citation-bound systems, stable IDs and hydration are as important as
  relevance scores.

## Related Reports

- `analysis/assistant-ingest/wa3zat-retrieval-eval-results.md`
- `analysis/assistant-ingest/wa3zat-cloudflare-ai-search-eval-results.md`
- `analysis/assistant-ingest/wa3zat-cloudflare-ai-search-eval-hybrid.md`
- `analysis/assistant-ingest/wa3zat-cloudflare-ai-search-eval-keyword.md`
- `analysis/assistant-ingest/wa3zat-cloudflare-ai-search-eval-vector.md`
- `analysis/assistant-ingest/wa3zat-cloudflare-ai-search-raw-hybrid.json`
- `analysis/assistant-ingest/wa3zat-cloudflare-ai-search-raw-keyword.json`
- `analysis/assistant-ingest/wa3zat-cloudflare-ai-search-raw-vector.json`
- `analysis/assistant-ingest/wa3zat-assistant-worker-retrieval-eval-results.md`

## References

- [Cloudflare AI Search REST API](https://developers.cloudflare.com/ai-search/api/search/rest-api/)
- [Cloudflare AI Search public endpoint](https://developers.cloudflare.com/ai-search/api/search/public-endpoint/)
- [Cloudflare AI Search chunking](https://developers.cloudflare.com/ai-search/configuration/indexing/chunking/)
- [Cloudflare AI Search metadata](https://developers.cloudflare.com/ai-search/configuration/indexing/metadata/)
- [Optimizing RAG Pipelines for Arabic](https://arxiv.org/abs/2506.06339)
- [Exploring Retrieval Augmented Generation in Arabic](https://huggingface.co/papers/2408.07425)
- [Noise-Robust Morphological Disambiguation for Dialectal Arabic](https://aclanthology.org/N18-1087/)
- [Exploiting Dialect Identification in Automatic Dialectal Text Normalization](https://arxiv.org/abs/2407.03020)
- [MIRACL: Multilingual Information Retrieval Across a Continuum of Languages](https://arxiv.org/abs/2210.09984)
- [From BM25 to Corrective RAG](https://arxiv.org/abs/2604.01733)


