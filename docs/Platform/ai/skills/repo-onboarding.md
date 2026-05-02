# Skill: repo-onboarding

## When To Use

- First task in any new session with this repository
- When asked "where does X live?", "what owns Y?", or "is it safe to edit Z?"
- Before editing any file outside a subsystem you've already worked in this session
- When scope of a task is ambiguous

## What This Skill Does

Orients the agent to the repo layout, identifies the correct owning subsystem for
the current task, declares the risk level, and names the verification step before
any edit begins.

## Process

1. Read `AGENTS.md` (root level) — this is the primary entry point.
2. Read `docs/Platform/devex-ai-environment.md` for deeper context.
3. Map the current task to the subsystem table below.
4. Declare: owning subsystem + risk level + verification step.
5. Proceed only after that declaration.

## Repo Subsystem Map

| Folder / File              | Owns                                          | Risk        | Verification            |
| -------------------------- | --------------------------------------------- | ----------- | ----------------------- |
| `madraset-elshamamsa.com/` | Site code and frontend assets                 | Medium      | `npm run build`         |
| `docs/`                    | Architecture, migration, and planning docs    | Low         | Link check              |
| `content/`                 | Source content and Markdown material          | Medium      | Diff review             |
| `manhag/`                  | Curriculum assets: PDFs, images, lesson files | Medium-High | Manual inspection       |
| `others/`                  | Legacy and supporting material                | High        | Inspect before touching |
| `*.py` (root)              | R2 migration and sync scripts                 | High        | Dry-run first           |
| `*.sql` (root)             | Database update and migration scripts         | High        | sql-change-reviewer     |
| `.github/workflows/`       | Deployment and CI automation                  | High        | Reviewer required       |
| `node_modules/`            | Never edit                                    | Blocked     | —                       |

## Risk Level Definitions

- **Low**: Edit directly, no special review needed
- **Medium**: Scope carefully, show diff or sample before bulk changes
- **High**: Review mode first — show impact, get confirmation, then act
- **Blocked**: Do not edit under any circumstance

## Active Initiatives (as of last update)

- R2/CDN migration: asset paths moving from legacy host to Cloudflare R2
- DevEx improvements: AI setup, skill registry, verification recipes
- Deployment: GitHub Actions in place; deeper AI-assisted review still light

## Outputs Of This Skill

Before proceeding with any task, state:

```
Subsystem: [name]
Risk level: [Low / Medium / High / Blocked]
Skill to use: [skill name if applicable]
Verification step: [command or action]
Proceed: [yes / needs confirmation]
```

## Definition Of Done

- Owning subsystem identified and stated
- Risk level declared
- Correct skill named if a specialist skill applies
- Verification step named
- Agent does not proceed on High-risk areas without explicit confirmation
