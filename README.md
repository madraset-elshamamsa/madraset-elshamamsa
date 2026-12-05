# Madraset El Shamamsa

Source repository for the Madraset El Shamamsa website, deployment notes, CDN/R2 tooling, curated content, and project documentation.

## Repository Layout

- `madraset-elshamamsa.com/` - main PHP site and Vite-managed frontend asset workflow.
- `cdn/` - Cloudflare R2/CDN documentation and upload/download scripts. Heavy CDN assets are excluded from Git.
- `content/` - curated source content that is safe to version.
- `db_migrations/` - reviewed database migration notes/scripts. Raw database dumps are not stored here.
- `docs/` - architecture, platform, migration, and DevEx documentation.
- `.github/workflows/` - GitHub Actions workflows.

## Local Development

Install frontend dependencies and build the Vite assets from the site folder:

```bash
cd madraset-elshamamsa.com
npm ci
npm run build
```

For the Docker-based local environment:

```bash
docker compose up
```

Without Docker, see [Local Preview Without Docker](docs/Platform/local-preview.md).

See [CONTRIBUTING.md](CONTRIBUTING.md) for pull-request expectations and
[Contributor Workflows](docs/Platform/contributor-workflows.md) for safe
area-specific development guidance. See [Secrets and Local Files](docs/Platform/secrets-and-local-files.md) for Bitwarden and private-file handling.

## Deployment Status

GitHub deployment is intentionally not treated as production-ready yet. The current goal is to get the private GitHub repository online safely first, then enable CI/CD through later reviewed PRs.

The existing deployment target is AwardSpace, and static assets are moving toward Cloudflare R2 via `assets.madraset-elshamamsa.com`.

## Secrets Policy

Never commit production secrets.

Local/server-only files are ignored by Git:

- `.env`
- `.env.*`
- `madraset-elshamamsa.com/php/secrets.php`

Use these tracked examples as templates:

- `.env.example`
- `madraset-elshamamsa.com/php/secrets.example.php`
- `workers/assistant/.dev.vars.example`

Before pushing to GitHub, rotate any DB, R2, OneSignal, or Resend key that has ever been committed, shared, or pasted outside a private local context.

## Intentionally Excluded

- `manhag/` - curriculum/media files; store externally unless curated intentionally.
- `madraset-elshamamsa.com/node_modules/` and `madraset-elshamamsa.com/build/`.
- Heavy CDN assets under `cdn/`; keep only `cdn/README.md` and `cdn/scripts/`.

## AI Workflow

Read `AGENTS.md` before making non-trivial changes. This repo requires a plan-first approval workflow for feature work, deployment changes, SQL, R2 operations, and broad content edits.
