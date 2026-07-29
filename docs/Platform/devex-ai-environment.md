# AI Environment Recommendations

## Goal

Define an AI setup that is actually useful for this repository: safe on legacy code, strong on docs and migration work, and able to help with content, assets, deployment, and review without creating noise.

## Recommended Baseline Framework

Use `AGENTS.md` and the committed repo-local skills as the required shared baseline. `obra/superpowers` is a recommended optional enhancement for individual Codex or Claude users, not a contributor prerequisite.

Why:

- It already provides a structured agent workflow built around skills, planning, review, and subagent execution
- It explicitly supports Codex installation and native skill discovery
- It already includes multi-agent patterns, planning workflows, and review discipline that match the direction this repo needs

However, it should be treated as a foundation, not the full solution.

This repository still needs repo-local additions on top of Superpowers:

- Skills that understand `madraset-elshamamsa.com/`, `content/`, `manhag/`, `others/`, and `docs/`
- Guardrails specific to R2 migration, SQL updates, deploy workflow edits, and large path rewrites
- Content-sensitive rules for Markdown, PDFs, lesson files, and asset-heavy folders

Recommended approach:

1. Read `AGENTS.md` and use the committed repo-local skills as the shared workflow layer.
2. Contributors may install `obra/superpowers` or other personal skills locally, but repository workflows must not depend on them.
3. Reuse its planning, review, and multi-agent patterns, but adapt them to this repo's operational risks.
4. Treat strict TDD-oriented flows as strongest for code changes, while allowing lighter verification patterns for docs, content, and migration planning tasks.

### Windows / Codex Notes

Because this machine is Windows-based, the Codex guidance for Superpowers is especially relevant:

- Use the Codex install flow from the project docs
- Prefer a junction under `~/.agents/skills/` on Windows if symlinks are inconvenient
- Enable Codex multi-agent support if we want to use its subagent-oriented skills

## What The Repository Suggests

From the current workspace, the AI environment should be designed for a repo that is:

- Hybrid, not single-stack:
  - Website code under `madraset-elshamamsa.com/`
  - Vite-based asset workflow via `madraset-elshamamsa.com/package.json`
  - Python utilities for Cloudflare R2 migration and sync
  - SQL migration/update scripts
  - Markdown-heavy documentation under `docs/`
- Content-heavy and asset-heavy:
  - `content/`, `manhag/`, and `others/` contain text, images, PDFs, and office files
  - Large binary/content areas should not be edited casually by AI
- In transition:
  - R2 migration is active
  - DevEx improvements are already being tracked
  - Deployment exists in GitHub Actions, but deeper verification and AI-assisted workflows are still light
- Operationally sensitive:
  - Deployment, asset URLs, SQL updates, and path rewrites can affect production quickly

This means the AI setup should optimize for safe navigation, scoped edits, repo understanding, migration support, and clear review boundaries.

## Recommended End State

The AI environment should behave like a cautious staff engineer plus operations/documentation assistant.

It should be able to:

1. Build repo context fast.
2. Identify the right subsystem before editing.
3. Split independent work across focused agents.
4. Refuse risky bulk changes without validation.
5. Leave behind docs, checklists, and verification notes, not only code edits.

## Recommended AI Superpowers

These are the capabilities worth intentionally designing for.

### 1. Repo Map Superpower

The AI should know:

- Which folders are source code vs content vs assets vs legacy storage
- Which commands are safe and useful in each area
- Which files are high-risk: deployment workflows, SQL scripts, asset path rewrites, production config
- Which docs explain current architecture and migration plans

Recommended support:

- A short `docs/Platform/repo-map.md`
- A machine-readable inventory such as `docs/Platform/repo-map.json` or `docs/Platform/repo-map.yaml`
- A "where to edit what" section for code, docs, content, assets, and scripts

### 2. Migration Operator Superpower

This repo already has R2 migration work, so AI should be excellent at:

- Detecting asset/path patterns
- Proposing dry-run migration steps
- Reviewing Python upload/sync scripts
- Updating docs after migration changes
- Flagging where content, code, and CDN concerns are still mixed together

Recommended support:

- A dedicated R2/CDN skill
- Dry-run checklists for path updates and upload scripts
- A canonical source of truth for CDN URL conventions

### 3. Content Steward Superpower

Because the repo contains Markdown, learning material, documents, and media, AI should help with:

- Summarizing and restructuring content
- Turning raw content into cleaner Markdown
- Generating metadata/checklists for lessons or curriculum files
- Spotting duplicated or inconsistent naming

But it should not silently rewrite source-of-truth content in bulk.

### 4. Safety Reviewer Superpower

The AI should be opinionated about risk in:

- SQL changes
- Path rewrites
- Deployment workflow edits
- Large search/replace operations
- Asset deletion or movement

Recommended behavior:

- Default to review mode first for risky changes
- Show impacted files or categories before broad edits
- Require a verification step for deploy- or migration-adjacent work

### 5. Documentation Synthesizer Superpower

This repo already uses docs as a planning surface. AI should continuously improve that by:

- Converting discussions into docs
- Keeping migration docs aligned with scripts
- Writing implementation plans before complex work
- Producing concise change summaries after edits

## Recommended Skills

These should be layered on top of `obra/superpowers`, not treated as a replacement for it.

These repo-local skills should stay small, opinionated, and specific to this codebase.

### Core Skills

#### 1. `repo-onboarding`

Purpose:

- Explain the folder layout
- Identify active initiatives
- Point to the most important docs
- Tell the agent which areas are safe to edit directly

Expected inputs:

- "What part of the repo handles X?"
- "Where should I put Y?"
- "What is the safest way to change Z?"

#### 2. `php-site-maintainer`

Purpose:

- Handle edits inside `madraset-elshamamsa.com/`
- Respect existing structure and legacy patterns
- Avoid broad refactors unless explicitly requested
- Encourage verification through local preview/build where possible

#### 3. `r2-migration-operator`

Purpose:

- Review or extend `upload_to_r2.py`, `download_from_r2.py`, and related docs/scripts
- Audit URL/path rewrites
- Generate migration checklists
- Catch risks around missing assets, wrong prefixes, and accidental production rewrites

#### 4. `sql-change-reviewer`

Purpose:

- Review `.sql` files for safety and reversibility
- Call out destructive statements
- Require assumptions to be documented
- Encourage backups and narrow targeting

#### 5. `docs-architect`

Purpose:

- Create or update docs in a consistent structure
- Turn repo observations into implementation guidance
- Maintain decision records, rollout plans, and glossary-style docs

#### 6. `content-ops`

Purpose:

- Help with Markdown/content cleanup
- Suggest naming conventions for lessons/assets
- Organize curriculum or lesson content without over-editing binaries

#### 7. `frontend-polish`

Purpose:

- Handle Vite/UI work and visual cleanup
- Ensure premium design standards and RTL compliance
- Manage modern assets under `frontend/`

### Optional Nice-To-Have Skills

- `workflow-reviewer`: for GitHub Actions, deploy checks, and release guardrails
- `release-scribe`: for PR summaries, changelogs, and deployment notes
- `asset-hygiene`: for duplicate detection, naming consistency, and media inventory work

## Recommended Tooling

The best tools here are the ones that increase confidence, not just speed.

### Search And Discovery

- `rg` / ripgrep for fast repo search
- A saved set of common search commands for:
  - Asset URL references
  - Legacy hostnames
  - R2/CDN paths
  - SQL table references
  - Docs mentioning the same initiative
- A lightweight repo-map generator script for folders, commands, and ownership

### Editing And Review

- Diff-first workflows for risky edits
- Markdown linting for docs
- SQL formatting/linting if introduced later
- Optional structural search tools such as `ast-grep` or `comby` for safer code rewrites

### Verification

- `npm run build` under `madraset-elshamamsa.com/` for asset verification
- `docker compose up` for local environment checks where applicable
- Basic link and path validation for docs/content
- Dry-run mode for R2-related scripts if not already present

### Browser / Visual Tooling

- A browser automation tool for UI review and screenshots
- Visual diff support for frontend or content page changes
- Image metadata inspection for large media inventories

### AI-Native Helper Tools

- PR diff summarizer
- CI log summarizer
- "changed files to docs updates" assistant
- "search results to action plan" assistant
- content inventory generator for large folders

## Multi-Agent Recommendations

Multiple agents are most useful here when work can be split by responsibility, not when everyone edits the same area.

### Good Parallel Patterns

- One agent maps the repo area; one agent drafts docs; one agent reviews risk
- One agent handles Python migration scripts; another reviews docs and rollout notes
- One agent inspects deployment workflow; another validates content/path assumptions

### Suggested Agent Roles

#### 1. Planner

- Clarifies scope
- Identifies affected folders
- Defines the safe order of work

#### 2. Implementer

- Makes scoped code or doc edits
- Owns a clearly bounded file set

#### 3. Reviewer

- Looks for regressions, risky assumptions, and missing verification

#### 4. Content Specialist

- Handles Markdown/content transformations and naming consistency

#### 5. Release/Operations Specialist

- Reviews deployment, CDN, and workflow impact

### Rules For Multiple Agents

- Split by file ownership whenever possible
- Do not let multiple agents edit the same migration script or workflow simultaneously
- Use a reviewer agent for SQL, deploy, or mass path changes
- Merge findings before editing shared docs
- Prefer one planner plus several scoped workers over many general-purpose agents

## Operating Guidelines

These guidelines matter more than model choice.

### Safety Rules

- Never bulk-edit binary/content-heavy folders blindly
- Treat deployment workflows, SQL scripts, and migration utilities as high-risk
- Require previews or samples before mass path rewrites
- Prefer dry-run, diff, or review modes for operational changes
- Do not assume `others/` is safe legacy junk; inspect before touching

### Editing Rules

- Read nearby docs before changing architecture, deployment, or migration code
- Keep documentation updates close to the code or script changes they explain
- Favor small scoped commits over wide "cleanup" passes
- Preserve naming and language patterns unless the task is normalization

### Collaboration Rules

- The first agent pass should explain what area it believes owns the task
- The final pass should summarize what changed, what was verified, and what remains risky
- For ambiguous tasks, the AI should propose options instead of making a silent broad assumption

### Human-in-the-Loop (HITL) Rules

This is the most important operating rule. The AI should **never assume silent approval**.

#### Planning Phase (Before Any Edit)

Produce a written plan with the following structure:

```
## Plan: [Task Name]

**Scope:** [Which area / subsystem is affected]
**Skill:** [Which repo skill applies, e.g. frontend-polish, r2-migration-operator]

### Files to Change
- `path/to/file.ext` — reason
- `path/to/other.ext` — reason

### Files to Create
- `path/to/new.ext` — reason

### Files to Delete
- (none / list with reason)

### Risks & Side Effects
- Risk 1
- Risk 2

### Open Questions
- Question (if any)

---
Awaiting approval. Reply with `PLAN_APPROVED` to proceed, or provide feedback.
```

#### Approval Keywords

| Keyword | When to Use |
| :--- | :--- |
| `PLAN_APPROVED` | Proceed with implementation as planned |
| `ARCHITECTURE_APPROVED` | Approved for structural, config, or cross-cutting changes |
| `MIGRATION_APPROVED` | Approved for R2, CDN, or path-rewrite operations |
| `SQL_APPROVED` | Approved to review or propose SQL changes (never auto-execute) |
| `SKIP_PLAN` | Skip the plan step for trivial, low-risk edits |

#### When HITL Can Be Skipped

Only if the user explicitly says `SKIP_PLAN` or the change is:
- A single-line text or typo fix
- Updating a single clearly scoped value

All other tasks — especially those touching deployment, SQL, R2, or config — require a plan and explicit approval.

#### After Implementation

Always produce a short **Post-Change Summary** that covers:
- What was changed and in which files
- What was verified
- Any remaining risks or follow-up items

## Recommended Project Conventions To Support AI

### 1. Add A Repo-Local `AGENTS.md`

Create a short root-level `AGENTS.md` as the first AI entry point for the repository.

It should point to deeper docs such as `docs/Platform/devex-ai-environment.md` and contain:

- Repo map
- High-risk areas
- Local commands
- Active initiatives
- Editing dos and don'ts

This should become the first file an AI assistant reads in the repo.

If needed later, add a deeper companion such as `docs/Platform/ai-entrypoint.md` for longer project-specific guidance.

### 2. Add A Skill Registry

Create something like:

```text
docs/
  Platform/
    ai/
      skills/
        repo-onboarding.md
        php-site-maintainer.md
        r2-migration-operator.md
        sql-change-reviewer.md
        docs-architect.md
        content-ops.md
        frontend-polish.md
```

Each skill should define:

- When to use it
- Inputs it expects
- Safe/unsafe areas
- Verification steps
- Definition of done

### 3. Add Task Templates

Useful templates:

- Change request
- Risk review
- Migration plan
- Content cleanup pass
- Deployment checklist
- Post-change summary

### 4. Add Verification Recipes

Document a short command cookbook for:

- frontend build
- local container startup
- asset migration verification
- deploy workflow review
- docs/path validation

## Recommended First Wave

If this is implemented incrementally, the best order is:

### P0

- Fill this AI environment doc
- Document optional `obra/superpowers` installation for contributors who choose to use it
- Add root `AGENTS.md`
- Add `repo-onboarding` and `docs-architect` skills
- Add a short list of safe local commands

### P1

- Document optional multi-agent workflows for contributors who use Superpowers
- Add `r2-migration-operator` and `sql-change-reviewer`
- Add verification recipes for build, deploy, and migration work
- Add a lightweight repo map

### P2

- Add multi-agent playbooks
- Add CI/PR summarization helpers
- Add content inventory and asset hygiene helpers

## Success Criteria

The AI environment is working well when:

- A new agent can understand the repo in a few minutes
- Risky changes are reviewed before they are executed
- Docs stay aligned with migrations and deployment changes
- Multi-agent work reduces time without increasing conflicts
- Content, assets, and code are handled with different levels of caution

## Bottom Line

For this repository, the best AI setup is a shared, committed policy plus repo-specific skills, repo mapping, migration awareness, content sensitivity, and operational guardrails. Personal tools such as `obra/superpowers` can strengthen an individual workflow but are not required.

The most valuable next step is to turn AI behavior into explicit repo assets: `AGENTS.md`, skills, verification recipes, and role-based multi-agent workflows.
