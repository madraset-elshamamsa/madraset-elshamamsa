# Skill: rag-eval

## When To Use

- Running assistant retrieval or answer evaluations.
- Comparing results after chunking, retrieval, prompt, or model changes.
- Producing a concise report from eval output and raw JSON.
- Verifying a new assistant library and checking existing library regressions.
- Diagnosing Worker resource-limit failures during retrieval.

## Inputs

- Worker endpoint, usually `http://localhost:8787/api/assistant/message` locally
  or the deployed Worker URL remotely.
- Evaluation token from `.local/ask-zico/worker/.dev.vars`
- Eval datasets such as:
  - `scripts/evals/wa3zat-retrieval-eval.jsonl`
  - `scripts/evals/bible-summary-retrieval-eval.jsonl`
  - `scripts/evals/bible-summary-deep-retrieval-eval.jsonl`

## Baselines

Recent P0 Wa3zat answer baseline after answer hardening:

- Successful requests: `40/40`
- Handoff answers: `0/40`
- Responses with citations: `40/40`
- Known watch-list IDs:
  - `wa3zat-core-009`: incomplete/cut-off answer
  - `wa3zat-core-014`: duplicate public citation URL
  - `wa3zat-core-019`: wrong Elijah source/event ordering
  - `wa3zat-core-026`: vague or wrong small-foxes extraction
  - `wa3zat-core-036`: retrieval miss accepted by reviewer

Recent local retrieval gates after P0.6 Bible work:

- Wa3zat local retrieval: expected to remain near the established top-5
  baseline and should not materially regress.
- Bible Summary local retrieval: target at least 80% top-5 before remote upload.
- Bible Summary deep local retrieval tracks harder broad person, event, verse,
  and cross-book questions. It is a regression set for natural Bible questions,
  not a license to inject expected book names, per-character routing terms, or
  story-specific shortcuts into retrieval.
- Mixed-domain local retrieval should use `--routeDomains true` so the check
  matches Worker semantic-domain routing. Current routed mixed baseline:
  `11/12` top-5 and `11/12` rank-1.
- Remote eval should have no broad `503 Worker exceeded resource limits`
  failures.
- For remote Cloudflare evals, prefer resource-safe batches of 8-10 questions
  with request delay and cooldown between batches. A single long remote run can
  measure Worker/account resource pressure instead of retrieval quality.

## Workflow

1. Bootstrap the reviewed Ask Zico pin, then start Worker dev from `.local/ask-zico/worker` when running local Worker evals.

```bat
cd workers\assistant
npx wrangler dev --remote --env-file ..\..\.env --env-file .dev.vars
```

2. Run retrieval eval from repo root.

```bat
node scripts\run-assistant-worker-retrieval-eval.mjs --endpoint http://localhost:8787/api/assistant/message --token <ASSISTANT_EVAL_TOKEN> --tier core --top 5
```

For deployed Cloudflare Worker evals, split larger suites before running them
remotely:

- Use 8-10 questions per batch.
- Use `--delayMs 1500` or higher.
- Cool down between batches when a prior batch triggered resource limits.
- Keep the full-suite local eval as the canonical retrieval-quality check; use
  remote batches to verify deployed wiring and runtime behavior.

For Bible Summary, pass the Bible eval dataset if the script supports an explicit
dataset option. If not, update the eval script before relying on Bible results.

3. Review retrieval output.

Primary report:

```text
analysis/assistant-ingest/wa3zat-assistant-worker-retrieval-eval-results.md
```

Do not run answer eval if retrieval has broad failures, request errors, missing
original text, or `search_text` leakage.

4. Run answer eval from repo root.

```bat
node scripts\run-assistant-worker-answer-eval.mjs --endpoint http://localhost:8787/api/assistant/message --token <ASSISTANT_EVAL_TOKEN> --tier core --top 5
```

Outputs:

```text
analysis/assistant-ingest/wa3zat-assistant-worker-answer-eval-results.md
analysis/assistant-ingest/wa3zat-assistant-worker-answer-eval-responses.json
```

## Report Checklist

Summarize:

- Successful requests
- Non-empty answers
- Handoff count
- Citation count
- Expected source in retrieved top 5
- Expected source cited
- Any request errors
- Watch-list ID status
- Whether failures are concentrated in one semantic domain or spread across all
  libraries
- Whether expected results are missing because of retrieval, metadata, or answer
  selection

Inspect watch-list IDs from raw JSON with a small Node snippet:

```bat
node -e "const fs=require('fs');const rows=JSON.parse(fs.readFileSync('analysis/assistant-ingest/wa3zat-assistant-worker-answer-eval-responses.json','utf8'));for(const id of ['wa3zat-core-009','wa3zat-core-014','wa3zat-core-019','wa3zat-core-026','wa3zat-core-036']){const r=rows.find(x=>x.id===id);console.log('\n--- '+id+' ---');console.log(JSON.stringify({query:r?.query,error:r?.error,answer:r?.response?.answer,cited_urls:r?.cited_urls,expected_source_in_retrieved_top_k:r?.expected_source_in_retrieved_top_k,expected_source_cited:r?.expected_source_cited,debug:r?.answer_debug},null,2));}"
```

## Interpretation Rules

- `HTTP 400 Invalid Workers Preview configuration` means the Worker preview was
  not ready; rerun after restarting dev.
- `401 Unauthorized` on every row usually means Worker dev was started without
  `.local/ask-zico/worker/.dev.vars`; restart with the documented local env files.
- `503 Worker exceeded resource limits` usually means the Worker is doing too
  much per request. For the assistant retrieval path, inspect lexical fallback
  first: large KV lexical arrays, full `search_text` stored in lexical records,
  or loading too many libraries per request.
- A cascade of `503 Worker exceeded resource limits` in a long remote eval is
  not a retrieval miss. Re-run one failed row after cooldown, then run the suite
  in batches before changing retrieval logic.
- Do not score or tune rows that failed with HTTP errors. Separate request
  errors, invariant failures, and expected-source misses from the raw JSON first.
- If an individual failed row succeeds after cooldown, suspect eval cadence,
  blocking observability writes, large response payloads, or repeated loading of
  lexical/metadata shards.
- Retrieval failures are not answer-model failures.
- Citation failures with expected source retrieved usually mean answer selection
  or prompt issues.
- Good counts do not replace manual review for theological/source fidelity.

## Eval-Driven Improvement Loop

Use failed natural questions to improve the RAG system, but fix the most general
layer that explains the failure.

For each failure:

- First confirm whether the answer exists in the corpus at all.
- If the source text is missing or poorly represented, fix library parsing,
  MDX structure, frontmatter, or source-backed enrichment.
- If the answer exists but is hidden by tiny fragments, fix chunking or semantic
  packing.
- If the right chunk is retrieved but not used, fix answer selection, prompt
  instructions, or citation handling.
- If the right chunk is not retrieved, inspect routing, Vectorize rank, lexical
  shard selection, and metadata/enrichment signals.
- If a broad query needs several sources, allow multi-source expected results
  and route to multiple semantic domains when justified.

Do not add per-eval shortcuts such as expected book names, one-off character
routes, or query expansions that inject the answer source. Acceptable retrieval
improvements are reusable rules derived from source text, metadata, morphology,
aliases, chunk structure, or broad domain routing.

After a fix, rerun:

- The new failing-question eval.
- The library eval for the affected source.
- Wa3zat regression when assistant retrieval changes.
- Mixed-domain eval when routing, domains, or lexical scoring changes.

## Multi-Library Evaluation Rules

Users ask natural questions without knowing whether the answer lives in Wa3zat,
Bible Summary, articles, hymns, or rituals. Evals should reflect that.

Maintain:

- Per-library evals to catch source-specific ingestion regressions.
- Regression evals for established libraries whenever a new corpus is added.
- Mixed-domain evals for user-facing behavior after retrieval routing exists.
  Local mixed evals should pass `--routeDomains true`; a flat all-corpus
  lexical run intentionally bypasses routing and is only a diagnostic.

When adding a library:

- Run the new library eval locally.
- Run Wa3zat regression locally.
- Run mixed-domain eval locally with `--routeDomains true` when the new library
  overlaps an existing semantic domain or user workflow.
- Prepare remote artifacts without upload first.
- After upload/deploy approval, run remote evals for the new library and
  existing regression libraries in resource-safe batches.
- If remote errors appear across both old and new libraries, suspect Worker
  resource usage, observability writes, eval cadence, or retrieval architecture
  before changing content.
- When a batch passes but the full remote suite fails with 503s, report the
  batched result as the retrieval verification and document the full-suite
  resource limitation.

## Retrieval Architecture Checks

If one shared Vectorize index is used, verify that retrieval does not let a large
or newly added library dominate unrelated questions. If contamination appears,
prefer semantic-domain routing or metadata filtering before exposing user-facing
library choices.

If separate Vectorize indexes are used, keep the split by broad semantic domain,
not by every small source type. The user experience should stay question-first.
