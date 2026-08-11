# Contributor Workflows

> Last updated: 2026-07-27 | Status: Active

## Summary

This guide explains the safe, normal path for contributors working on the PHP
site, frontend assets, content, Ask Zico, documentation, SQL, and R2-backed
assets. Start with [CONTRIBUTING.md](../../CONTRIBUTING.md) and use a pull
request for every change.

## Local Setup

Docker Compose is the default local environment. Follow
[Local Development Setup](local-dev-setup.md) to obtain the ignored local SQL
dump through approved private file storage and development secrets through Bitwarden, then run:

```powershell
docker compose up --build
```

Do not use production database credentials for normal development. The Ask Zico
Worker uses remote Cloudflare bindings during local development; see the local
setup guide before running requests that may write to shared resources.

## Change Areas

| Area | Normal workflow | Required check | Review boundary |
| --- | --- | --- | --- |
| PHP site | Change files under `madraset-elshamamsa.com/` in a small PR. Test the affected local page through Docker. | `php -l` for changed PHP files when available; manual local check. | Note any database, session, authentication, or deployment effect. |
| Frontend/static assets | Use Vite sources and imports; do not edit generated `build/` output. Run Docker Compose or the Vite dev server for local review. | `cd madraset-elshamamsa.com; npm run build` | Flag CDN/R2 implications and avoid adding large media to Git. |
| Content | Update curated, tracked source material only. Preserve Arabic/Coptic UTF-8 text and review the rendered/contextual result. | Diff review and relevant local page check. | Ask before broad edits or work in `manhag/` or `others/`. |
| Ask Zico | Read [Repository Integration](ask-zico-integration.md), [Ask Zico Operations](ask-zico-operations.md), and [Ask Zico Security and Quotas](ask-zico-security.md). Worker changes belong in the standalone repository; this repository owns PHP/UI and its pin. | Run `.\scripts\test-ask-zico-integration.ps1`; from `.local/ask-zico`, run `npm test` and `npm run typecheck`; run relevant corpus/evaluation checks. | Never expose tokens or provider keys. SQL/D1 work needs separate approval. |
| Documentation | Update the closest existing document, keep links relative, and record current behavior rather than intended behavior. | Check links and commands manually. | Keep migration, deployment, and operational claims aligned with source files. |
| SQL | Do not execute, add, or modify SQL casually. Describe the target schema and rollback/backup plan in the PR. | Review using `sql-change-reviewer`; manual application only after approval. | Requires `SQL_APPROVED`; deployment does not apply migrations. |
| R2/CDN assets | Inspect references first and use script dry-run or a small sample. Keep media external unless deliberately curated. | Dry-run relevant script and verify a sample of affected URLs. | Requires migration review/approval for uploads, rewrites, or bulk changes. |

## Pull Request Expectations

- Link the issue and explain the user-visible outcome.
- Include the validation performed and any checks not run.
- State whether the change affects deployment, secrets, data, R2/CDN paths, or
  Ask Zico operations.
- Do not include database exports, `.env` files, private keys, tokens, or
  production screenshots containing sensitive data.
- Keep unrelated formatting, generated output, and cleanup out of the PR.

## Approval Boundaries

The repository uses a plan-first workflow for non-trivial work. Before editing,
provide the intended files, risks, and verification plan; wait for the relevant
approval keyword:

| Work | Approval |
| --- | --- |
| Normal scoped change | `PLAN_APPROVED` |
| Structural, configuration, or cross-cutting change | `ARCHITECTURE_APPROVED` |
| R2/CDN migration or path rewrite | `MIGRATION_APPROVED` |
| SQL proposal or review | `SQL_APPROVED` |

See [AGENTS.md](../../AGENTS.md) for the complete policy.

## AI Assistance

`AGENTS.md`, the committed repo-local skills, and this contributor documentation
are the shared policy for AI-assisted work. Superpowers, Impeccable, and other
personal AI tools are optional local enhancements: contributors may use them,
but no pull request, CI check, or teammate may assume they are installed.
## Related Documentation

- [Local Development Setup](local-dev-setup.md)
- [Ask Zico Technical Overview](ask-zico-overview.md)
- [Ask Zico Operations](ask-zico-operations.md)
- [Ask Zico Security and Quotas](ask-zico-security.md)
- [R2 migration operator skill](ai/skills/r2-migration-operator.md)
- [Secrets and Local Files](secrets-and-local-files.md)
