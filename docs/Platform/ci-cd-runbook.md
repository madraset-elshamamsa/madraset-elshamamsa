# CI/CD Runbook

> Last updated: 2026-11-15 | Status: Active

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

The marker advances only after the workflow downloads
`/build/manifest.json` over SFTP, verifies that it exactly matches the release
artifact, and confirms that every asset referenced by that manifest is
available from R2. If the marker is missing, malformed, or no longer available
in Git history, the workflow performs a full safe upload without remote
deletion and establishes the marker after verification. Therefore, the first
deployment after enabling incremental uploads is expected to be a full
bootstrap upload.

AwardSpace does not allow an SFTP rename to replace the existing marker. The
marker update therefore replaces `.deploy-sha` with `put -e` and reads it back
to verify the exact commit. If replacement is interrupted after the old marker
is removed, the next run sees no valid marker and falls back to a full safe
upload.

AwardSpace or Cloudflare can return HTTP 403 to GitHub-hosted runner addresses
even while the same public URLs work for normal visitors. The homepage and
public manifest checks use a browser-like user agent and log runner-only 403
responses as warnings. SFTP manifest equality and the concrete R2 asset URLs
remain strict deployment checks and must all succeed.

### iPhone startup images

The release packages the versioned PNGs from `pwa/startup/` and uploads the
entries listed in `site-cdn-assets.json` to `images/pwa/startup/` on the asset
CDN before deploying PHP. Incremental SFTP releases omit the PNGs. A full
SFTP fallback can also copy them as part of the complete release artifact.

Each PNG is cached for one year as immutable. When its artwork changes,
increment the filename version in the shared head and CDN manifest. Retain
earlier CDN objects for installed clients and rollbacks. After release, check
that the startup URLs serve the matching PNGs, then install the site from
Safari and cold-launch it from the Home Screen in portrait.

### Offline PWA rollout

The [approved offline PWA plan](pwa-offline-plan.md)
describes packaging and validation steps to add before enabling offline
support. The [worker decision](decisions/pwa-root-service-worker.md) records
why the public worker URL is part of the rollout and rollback contract.

## Rollback

Run **Roll back production** with the run ID of a successful **Deploy
production** workflow. The rollback validates the selected run and passes its
retained artifacts to the same reusable deployment workflow. The same
`.deploy-sha` comparison makes rollback incremental in the reverse direction,
including explicit removal of tracked files that do not exist in the selected
release.
