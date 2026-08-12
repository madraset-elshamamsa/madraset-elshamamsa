# CI/CD Runbook

> Last updated: 2026-08-11 | Status: Active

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
- `SFTP_REMOTE_DIR`: `/home/www/madraset-elshamamsa.com/`

AwardSpace documents `/home/www/<domain>/` as the website directory and `/` or
`/home/www/` as valid FTP starting directories. Confirm the directory with an
SFTP listing before the first production deployment.

## Release flow

Protect `main`, require CI, and configure production approval as needed. A push
to `main` deploys only when the site, deployment scripts, or deployment workflow
changes. The workflow builds once and retains the site and Vite artifacts for
90 days.

Both normal deployment and rollback call `deploy-release.yml`. That reusable
workflow owns the protected `production` Environment, uploads immutable Vite
assets to R2, uploads the matching site through SFTP, and runs smoke checks.
The scripts under `scripts/ci/` contain the operational commands. SFTP uploads
do not delete existing hosting files.

## Rollback

Run **Roll back production** with the run ID of a successful **Deploy
production** workflow. The rollback validates the selected run and passes its
retained artifacts to the same reusable deployment workflow.
