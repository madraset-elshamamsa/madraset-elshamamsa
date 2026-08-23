# Ask Zico Operations

> Last updated: 2026-08-23 | Status: Active

## Summary

This runbook covers safe maintenance of the launched Ask Zico service: the PHP integration, Assistant Worker, corpus artifacts, evaluation tools, and observability loop.

## Local Development

Use Docker Compose for the integrated PHP and Worker environment:

```powershell
docker compose --profile ask-zico-worker up
```

Open `http://localhost:8080/chatbot/ask-zico-page.php`. The Worker is reachable from the host at `http://localhost:8787` and from PHP at `http://assistant-worker:8787`; see [Repository Integration](ask-zico-integration.md) and [Local Development Setup](local-dev-setup.md).

Before changing Worker behavior, bootstrap the reviewed standalone pin and run from `.local/ask-zico/worker`:

```powershell
npm test
npm run typecheck
```

## Caller Roles and Secrets

The PHP proxy uses `ASSISTANT_PROXY_TOKEN`. Evaluation scripts use a separate `ASSISTANT_EVAL_TOKEN`. The removed beta token/header must not be reintroduced. Never put these values, provider keys, or D1 credentials in tracked files, screenshots, or portfolio evidence.

See [Ask Zico Security and Quotas](ask-zico-security.md) before changing caller identity, rate limits, quota policy, CORS, or an endpoint exposed by PHP.

## Safe Change Sequence

1. Make the smallest scoped code, corpus, or configuration change.
2. Run Worker tests and type-checking.
3. Run the relevant retrieval evaluation before changing answer behavior.
4. Run answer evaluation when retrieval, prompts, context assembly, model routing, or citation validation changes.
5. Review fallback, citation, and quota behavior in the integrated local page.
6. Deploy only after required secrets and bindings exist; schema work separately requires `SQL_APPROVED`.

The Worker deployment must not mutate the D1 schema. Apply D1 migrations manually through the approved SQL review path.

## Evaluation

Run retrieval checks against the local Worker with the evaluator credential:

```powershell
node scripts\run-assistant-worker-retrieval-eval.mjs `
  --endpoint http://localhost:8787/api/assistant/message `
  --token <ASSISTANT_EVAL_TOKEN> `
  --tier core `
  --top 5
```

When model secrets are configured, run `scripts\run-assistant-worker-answer-eval.mjs` with the same endpoint, evaluator token, tier, and top-k setting. Record the corpus, tier, date, result count, and evaluation definition beside any release or public claim.

For the v1.1 multilingual release, run the 25-pair bilingual retrieval evaluation from the
standalone Ask Zico repository after the D1 migration and Worker deployment. Each English
question must retrieve the same expected canonical Arabic source in the top five as its
Arabic equivalent. Run with at least 1500 ms between requests to protect shared limits.

## Multilingual rollout checkpoint

1. Apply the reviewed language-observability migration manually; deploying the Worker must
   not apply SQL.
2. Deploy Ask Zico `v1.1.0-rc.1`, then verify `/health` reports contract `1.1.0`.
3. Run the bilingual retrieval and grounded-answer gates with evaluator credentials.
4. Deploy the website consumer only after those gates pass.
5. Roll out gradually and monitor translation failures, translation latency and model usage,
   provider fallback rate, quota failures, and Arabic/English retrieval parity.

Stop or roll back if the contract header differs, translation failure rises materially,
English retrieval misses its Arabic paired source, citations reference anything outside the
retrieved set, or latency/cost exceeds the agreed release threshold.

## Observability and Feedback Triage

Use the protected observability summary and dashboard to inspect request volume, failure reasons, retrieval modes, provider routing, Worker CPU, quota blocks, and feedback. Turn reproducible downvotes or fallbacks into evaluation cases before changing the Worker. Observability is diagnostic data, not a source for exposing user content or raw visitor identifiers.

## Related Files

- [Ask Zico Technical Overview](ask-zico-overview.md)
- [Ask Zico Security and Quotas](ask-zico-security.md)
- [Local Development Setup](local-dev-setup.md)
- [Repository Integration](ask-zico-integration.md)
- [Standalone Worker README](https://github.com/madraset-elshamamsa/ask-zico)
