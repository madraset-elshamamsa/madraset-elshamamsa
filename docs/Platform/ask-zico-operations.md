# Ask Zico Operations

> Last updated: 2026-07-20 | Status: Active

## Summary

This runbook covers safe maintenance of the launched Ask Zico service: the PHP integration, Assistant Worker, corpus artifacts, evaluation tools, and observability loop.

## Local Development

Use Docker Compose for the integrated PHP and Worker environment:

```powershell
docker compose up
```

Open `http://localhost:8080/chatbot/ask-zico-page.php`. The Worker is reachable at `http://localhost:8787`; see [Local Development Setup](local-dev-setup.md) and the Worker README for remote-binding credentials.

Before changing Worker behavior, run from `workers/assistant`:

```powershell
npm test
npm run typecheck
```

## Caller Roles and Secrets

The PHP proxy uses `ASSISTANT_PROXY_TOKEN`. Evaluation scripts use `ASSISTANT_EVAL_TOKEN`. `BETA_ACCESS_TOKEN` is temporary legacy rollout compatibility and must not be introduced in new integrations. Never put these values, provider keys, or D1 credentials in tracked files, screenshots, or portfolio evidence.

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

## Observability and Feedback Triage

Use the protected observability summary and dashboard to inspect request volume, failure reasons, retrieval modes, provider routing, Worker CPU, quota blocks, and feedback. Turn reproducible downvotes or fallbacks into evaluation cases before changing the Worker. Observability is diagnostic data, not a source for exposing user content or raw visitor identifiers.

## Related Files

- [Ask Zico Technical Overview](ask-zico-overview.md)
- [Ask Zico Security and Quotas](ask-zico-security.md)
- [Local Development Setup](local-dev-setup.md)
- [Assistant Worker README](../../workers/assistant/README.md)
