# AGENTS.md

## First Read

Use this file as the repo-local entry point for AI work in this project.

For deeper guidance, also read:

- `docs/Platform/devex-ai-environment.md`

## Human-in-the-Loop Protocol (REQUIRED)

**All non-trivial tasks require a plan-first, wait-for-approval workflow.**

Before making any code, config, or content changes, the AI MUST:

1. **Produce a written plan** that includes:
   - What the task is and what area of the repo it affects
   - A list of files it intends to create, edit, or delete
   - Any risks, side effects, or uncertainties
   - Any questions that need answering before proceeding
2. **Stop and wait** for the user to respond with an approval keyword.
3. **Only proceed** once the appropriate keyword is received.

### Approval Keywords

| Keyword                 | Meaning                                                         |
| :---------------------- | :-------------------------------------------------------------- |
| `PLAN_APPROVED`         | Proceed with the implementation as planned.                     |
| `ARCHITECTURE_APPROVED` | Approved for structural, config, or cross-cutting changes.      |
| `MIGRATION_APPROVED`    | Approved for R2, CDN, or path-rewrite operations.               |
| `SQL_APPROVED`          | Approved to review or propose SQL changes (never auto-execute). |
| `SKIP_PLAN`             | Skip planning for trivial, low-risk tasks (e.g., typo fixes).   |

### When This Applies

- Any feature addition, refactor, or multi-file change
- Any task in a high-risk area (see section below)
- Any task that is ambiguous or cross-cutting

### When This Can Be Skipped (`SKIP_PLAN`)

- Single-line typo or text fixes
- Updating a single clearly-scoped value (e.g., a version number)
- The user has explicitly said to proceed without a plan

> **Default behavior: plan first, wait for approval, then implement.**

## Public Repository Rules (REQUIRED)

This repository is public. Everything committed, and every issue, pull request,
review comment and commit message, can be read by anyone and stays in history.

- Never commit secrets, tokens, passwords, production hostnames with
  credentials, `.env`/`.dev.vars`/`secrets.php` files or database dumps.
- Graded quiz definitions, answer keys and SQL that inserts graded questions or
  answers belong in the private `madraset-elshamamsa/elearning-private`
  repository. The `private-data` CI job blocks them here.
- No learner or account data in fixtures, screenshots, logs or PR text: no
  names, emails, phone numbers, answers or scores of real people.
- Never concatenate request or database values into SQL. Use `db_query()` on the
  legacy mysqli connection or prepared statements on PDO.
- Security problems are reported and discussed privately (see `SECURITY.md`),
  never in public issues or PRs, until they are fixed and deployed.
- If something private is pushed by mistake, stop and tell the owner: rotate the
  secret first, then clean history. Deleting the file in a new commit is not enough.

## Repo Map

- `madraset-elshamamsa.com/`: main site code and Vite-based asset workflow
- `docs/`: architecture, platform, UI/UX, migration, and planning docs
- `content/`: Markdown/content source material
- `manhag/`: curriculum assets, PDFs, images, and lesson-related files
- `others/`: legacy/supporting material; inspect carefully before editing
- root `*.py` and `*.sql`: operational tooling and migration/update scripts
- `.github/workflows/`: deployment automation and CI/CD behavior

## High-Risk Areas

Treat these as review-first areas:

- `.github/workflows/`
- `*.sql`
- `upload_to_r2.py`
- `download_from_r2.py`
- bulk asset/path rewrites
- large edits under `content/`, `manhag/`, and `others/`

## Working Rules

- **Follow the Human-in-the-Loop protocol** (see above) before any non-trivial edit.
- **UI changes: preview first.** Do not open (or update) a PR that changes anything a user sees until you have shown the owner a local preview (screenshots or a local page, on phone and desktop sizes) and received their feedback.
- Identify the owning subsystem before editing.
- Keep changes scoped; avoid broad cleanup passes unless explicitly requested.
- Do not mass-edit binary or media-heavy folders blindly.
- Do not edit `node_modules/`.
- Use MDB styles, utilities, and components for frontend design. Add custom styles only when MDB cannot express the required behavior; keep each exception minimal and document why it is needed.
- Do not commit or upload agent-created TDD or verification test cases (including new files under `tests/` and `*.spec.mjs`) unless the user explicitly requests them as deliverables. Keep temporary checks in an ignored local directory outside release inputs. Preserve existing repository tests.
- Keep documentation aligned with migration, deployment, or structural changes.
- Prefer diff/review mode before risky operational changes.
- When adding Arabic/Coptic text fixtures or docs, write the real UTF-8 characters directly. Do not commit mojibake markers such as `Ø...`, `Ù...`, or `Ã...`, question-mark replacement text, or `\uXXXX` escapes for readable content.

## Skill Registry

Repo-local skills live in `docs/Platform/ai/skills/`. Use the right skill for the task:

| Skill                    | Use when                                          |
| ------------------------ | ------------------------------------------------- |
| `repo-onboarding`        | Start of session, or task scope is unclear        |
| `php-site-maintainer`    | Editing anything under `madraset-elshamamsa.com/` |
| [`hymn-library-onboarding`](docs/Platform/ai/skills/hymn-library-onboarding/SKILL.md) | Adding hymn text, recordings, hazzat, reviewed SQL, CDN inventory, and library pages |
| [`article-publishing`](docs/Platform/ai/skills/article-publishing/SKILL.md) | Updating the sitemap, Algolia, and Ask Zico for one published article |
| `r2-migration-operator`  | R2 scripts, CDN paths, asset URL rewrites         |
| `sql-change-reviewer`    | Reviewing or proposing any `.sql` file            |
| `docs-architect`         | Creating or updating docs under `docs/`           |
| `content-ops`            | Editing `content/`, `manhag/`, or `others/`       |
| `frontend-polish`        | Vite/UI work and visual cleanup                   |
| `elearning-lesson-pipeline` | DOCX lesson selection, review, promotion, handoff, and publishing |
| `rag-library-onboarding` | Creating durable MDX for a new assistant library  |
| `rag-ingestion`          | Regenerating assistant RAG corpus, KV, Vectorize  |
| `rag-eval`               | Running assistant retrieval/answer evals          |

## Verification Recipes

| Area              | Command                                                 |
| ----------------- | ------------------------------------------------------- |
| Frontend / assets | `cd madraset-elshamamsa.com && npm run build`           |
| Local environment | `docker compose up`                                     |
| R2 scripts        | `python upload_to_r2.py --dry-run`                      |
| SQL changes       | Review via `sql-change-reviewer` skill; no auto-execute |
| Docs / links      | Manual spot-check before merging                        |
| eLearning lessons | Complete `docs/Platform/elearning-test-checklist.md` and run content-repo validation/build/tests |

## AI Setup

- `AGENTS.md` and the committed repo-local skills are the shared AI policy for this repo
- `obra/superpowers`, Impeccable, and other personal AI tools are optional local enhancements; do not require them from contributors or CI
- Strict test-driven-development skills (for example from `obra/superpowers`) apply only to PHP/JS logic and SQL changes. Docs, content, curriculum, and visual/UI work use the verification recipes above instead; the rule against committing agent-created tests still applies.
- Repo-local skills: `docs/Platform/ai/skills/`
- Root guidance: this file + `docs/Platform/devex-ai-environment.md`
- Use multi-agent workflows only with clear file ownership
- Use a reviewer pass for SQL, deployment, migration, or mass-edit tasks
