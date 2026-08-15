# CI/CD Runbook

> Last updated: 2026-08-14 | Status: Active

## Production environment

Create a protected GitHub Environment named `production`.

Secrets:

- `R2_ACCESS_KEY_ID`
- `R2_SECRET_ACCESS_KEY`
- `SFTP_USERNAME` (`2169291`)
- `SFTP_PASSWORD` (the AwardSpace password for account `2169291`)

Variables:

- `R2_ENDPOINT`: the private R2 S3 endpoint
- `R2_BUCKET`: the production asset bucket
- `ASSET_BASE_URL`: `https://assets.madraset-elshamamsa.com/static-js-css`
- `PUBLIC_SITE_URL`: `https://madraset-elshamamsa.com`
- `SFTP_HOST`: `p24-preview.awardspace.net`
- `SFTP_PORT`: `221`
- `SFTP_REMOTE_DIR`: `/madraset-elshamamsa.com/`

The AwardSpace SFTP account is jailed at `/`; its root directly contains the
hosted domain directories. This path was confirmed with `pwd` and `ls` over
SFTP before the first production deployment.

## Release flow

Protect `main`, require CI, and configure production approval as needed. A push
to `main` deploys only when the site, deployment scripts, or deployment workflow
changes. The workflow builds once and retains the site and Vite artifacts for
90 days.

Both normal deployment and rollback call `deploy-release.yml`. That reusable
workflow owns the protected `production` Environment, uploads immutable Vite
assets to R2, uploads the matching site through SFTP, and runs smoke checks.
The scripts under `scripts/ci/` contain the operational commands.

AwardSpace stores the last successfully deployed Git commit in
`/madraset-elshamamsa.com/.deploy-sha`. Each deployment compares that commit
with its requested commit and uploads only added, modified, type-changed, or
renamed deployable site files. A deleted or renamed tracked file is removed by
an explicit path-specific SFTP command. The deployment never enables broad
mirror deletion, so untracked server-managed files are preserved.

The marker advances only after the production manifest and all assets it
references pass smoke checks. If the marker is missing, malformed, or no longer
available in Git history, the workflow performs a full safe upload without
remote deletion and establishes the marker after verification. Therefore, the
first deployment after enabling incremental uploads is expected to be a full
bootstrap upload.

The homepage check uses a browser-like user agent. An HTTP 403 returned only to
the GitHub-hosted runner is logged as a warning because AwardSpace or Cloudflare
may filter automated runner traffic. The deployed manifest and every referenced
R2 asset remain strict checks and must all succeed.

## Rollback

Run **Roll back production** with the run ID of a successful **Deploy
production** workflow. The rollback validates the selected run and passes its
retained artifacts to the same reusable deployment workflow. The same
`.deploy-sha` comparison makes rollback incremental in the reverse direction,
including explicit removal of tracked files that do not exist in the selected
release.
