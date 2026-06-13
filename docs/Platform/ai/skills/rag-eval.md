# Skill: rag-eval

## When To Use

- Running assistant retrieval or answer evaluations.
- Comparing results after chunking, retrieval, prompt, or model changes.
- Producing a concise report from eval output and raw JSON.

## Inputs

- Worker dev endpoint, usually `http://localhost:8787/api/assistant/message`
- Beta token from `workers/assistant/.dev.vars`
- Eval dataset: `scripts/evals/wa3zat-retrieval-eval.jsonl`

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

## Workflow

1. Start Worker dev from `workers/assistant`.

```bat
cd workers\assistant
npx wrangler dev --remote --env-file ..\..\.env --env-file .dev.vars
```

2. Run retrieval eval from repo root.

```bat
node scripts\run-assistant-worker-retrieval-eval.mjs --endpoint http://localhost:8787/api/assistant/message --token <BETA_ACCESS_TOKEN> --tier core --top 5
```

3. Review retrieval output.

Primary report:

```text
analysis/assistant-ingest/wa3zat-assistant-worker-retrieval-eval-results.md
```

Do not run answer eval if retrieval has broad failures, request errors, missing
original text, or `search_text` leakage.

4. Run answer eval from repo root.

```bat
node scripts\run-assistant-worker-answer-eval.mjs --endpoint http://localhost:8787/api/assistant/message --token <BETA_ACCESS_TOKEN> --tier core --top 5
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

Inspect watch-list IDs from raw JSON with a small Node snippet:

```bat
node -e "const fs=require('fs');const rows=JSON.parse(fs.readFileSync('analysis/assistant-ingest/wa3zat-assistant-worker-answer-eval-responses.json','utf8'));for(const id of ['wa3zat-core-009','wa3zat-core-014','wa3zat-core-019','wa3zat-core-026','wa3zat-core-036']){const r=rows.find(x=>x.id===id);console.log('\n--- '+id+' ---');console.log(JSON.stringify({query:r?.query,error:r?.error,answer:r?.response?.answer,cited_urls:r?.cited_urls,expected_source_in_retrieved_top_k:r?.expected_source_in_retrieved_top_k,expected_source_cited:r?.expected_source_cited,debug:r?.answer_debug},null,2));}"
```

## Interpretation Rules

- `HTTP 400 Invalid Workers Preview configuration` means the Worker preview was
  not ready; rerun after restarting dev.
- `401 Unauthorized` on every row usually means Worker dev was started without
  `workers/assistant/.dev.vars`; restart with both `--env-file` flags above.
- Retrieval failures are not answer-model failures.
- Citation failures with expected source retrieved usually mean answer selection
  or prompt issues.
- Good counts do not replace manual review for theological/source fidelity.
