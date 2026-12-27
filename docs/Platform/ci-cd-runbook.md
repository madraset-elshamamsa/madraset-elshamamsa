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
- `SFTP_HOST`: the AwardSpace SFTP host shown in the hosting control panel
- `SFTP_PORT`: `221`
- `SFTP_REMOTE_DIR`: `/madraset-elshamamsa.com/`

The AwardSpace SFTP account is jailed at `/`; its root directly contains the
hosted domain directories. This path was confirmed with `pwd` and `ls` over
SFTP before the first production deployment.

## Release flow

Protect `main`, require CI, and configure production approval as needed. A push
to `main` deploys only when the site, deployment scripts, or deployment workflow
changes. The workflow builds once with a maximum artifact lifetime of 90 days.
Pull request CI builds and validates Vite assets without uploading an artifact.

### Production artifact retention

After a successful protected deployment, the production workflow keeps the
current site and Vite artifact pair, the 11 most recent prior successful
production runs with both artifacts available, and production artifacts
created within the last seven days. It removes eligible older artifacts from
completed main-branch production runs. Cleanup runs within the same
concurrency group as deployment and rollback, after the new deployed marker
has been verified. A cleanup error is reported separately from the
successful deployment. Cleanup runs on the first workflow attempt so a
cleanup-only rerun of an older deployment cannot prune the active release
after a rollback.

Use this read-only preview from the repository root with an authenticated
GitHub CLI. It assumes the latest 12 complete successful runs are protected
and writes its candidate list to stdout.

```bash
node scripts/ci/prune-production-artifacts.mjs madraset-elshamamsa/madraset-elshamamsa
```

When artifact uploads hit quota, review the preview and check that the
currently deployed release and the intended rollback releases have both of
their artifacts before deleting anything manually. A rollback may have
restored an older release, so cross-check the deployed marker. GitHub can
take 6–12 hours to reflect freed storage. Retry the blocked workflow after
capacity returns.
[GitHub Actions storage accounting](https://docs.github.com/en/billing/concepts/product-billing/github-actions)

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
in Git history, the workflow performs a full upload and establishes the marker
after verification. In this case any deletions come from known incomplete
attempts in the deployment journal. The first deploy after enabling
incremental uploads is expected to be a full bootstrap upload.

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

The site build injects the Workbox precache into the classic
`/OneSignalSDKWorker.js`. The site artifact records SHA-256 hashes for the
worker, required shell files and content-addressed reader scripts. The
workflow verifies origin bytes over SFTP and checks public dependency URLs
before uploading the worker. It then checks the worker over SFTP and public
HTTP, including its JavaScript MIME and revalidation policy. The successful
marker advances after these checks and the remaining smoke checks pass.

Earlier files under `/pwa/versioned/` remain available after forward and
reverse deltas. The existing CDN upload retains earlier hashed Vite assets.
Runner access to the worker and dependencies is required. Check whether
Cloudflare or AwardSpace blocks the runner or returns stale bytes before
rollout. A blocked, redirected or stale PWA response fails verification.
Apply the [worker cache rule](../references/cloudflare_cache_rules.md#offline-pwa-release-assets)
before approving the production job. The origin supplies explicit MIME types
for the PWA scripts, WebP icon and Cairo WOFF2 fonts. It sends `no-transform`
for the offline HTML so its public bytes match the precache integrity hash.

The workflow records each SFTP attempt in `.deploy-pending/` before the site
upload. The next run compares the target to the last good commit and every
recorded attempt, so it can restore changed files and remove tracked paths
introduced by a failed attempt. It clears the journal after verifying the
new `.deploy-sha`. See the [offline PWA plan](pwa-offline-plan.md) and
[root worker decision](decisions/pwa-root-service-worker.md).

If the pre-worker HTTPS check fails after SFTP verification, the site files
may already be updated while the root worker and `.deploy-sha` still identify
the previous release. Compare the reported hashes and response headers with
the retained artifact. If the CDN is serving old MIME headers, purge only
the affected URLs after the origin has the corrected headers. After an edge
correction, an authorized retry can use the same artifact. After a repository
fix, use the new deployment run so it includes the corrected artifact. If
the site needs immediate recovery, use the last successful run below.

### PWA install media

The root `/manifest.json` references four versioned PNGs under `/pwa/install/`.
The full site artifact and the incremental SFTP release both include them.
Before approving deployment, validate the packaged manifest and PNG dimensions,
check the forward delta includes all four images, and check that rollback to a
pre-install release removes the four paths. On production, fetch the root
manifest and each PNG. Check the image MIME type and compare the bytes with the
retained artifact. Install artwork is separate from the startup images and the
offline worker precache. When replacing artwork, update its versioned filename
in both the manifest and the full package copy list.

## Rollback

Run **Roll back production** with the run ID of a successful **Deploy
production** workflow. The rollback validates the selected run and passes its
retained artifacts to the same reusable deployment workflow. The same
`.deploy-sha` comparison makes rollback incremental in the reverse direction,
including explicit removal of tracked files that do not exist in the selected
release.

For a worker-only incident, choose the same successful deployment run and
enable **Activate push-only recovery for the selected release**. The root
registration keeps the original URL and OneSignal import. The recovery
worker activates promptly and deletes the site's five offline caches.
Device-local reading history and unrelated browser data remain available.
Eligible pre-PWA archives automatically use the recovery worker after their
push bootstrap is verified against Git. To restore offline support, select a
verified Phase 2 run with the push-only option cleared.

### Actual-website PWA acceptance

Use an approved HTTPS staging release when one is available. Otherwise,
confirm the production approval gate, record the last successful run with
retained artifacts and test an existing push subscription before rollout.
Run the live checks immediately after the authorized worker publication.

For an install-experience release, record the device, OS, browser, and visual
evidence for these checks:

- On Android Chrome and desktop Chromium, open and dismiss the install prompt
  from a site control. Confirm the controls withdraw, then use a fresh eligible
  visit or profile to verify installation and the homepage and learning overview
  screenshots.
- On iPhone and iPad Safari, open and close the Arabic instructions. Install
  through the Share menu and enable Open as Web App when offered. Confirm that
  the installed window hides the controls and that an unsupported browser
  without a manual path keeps them hidden.
- Fully close the installed app and start it from its icon. Confirm the launch
  destination and the portrait splash on a supported iPhone. Repeat in airplane
  mode before and after prefetch, then check reconnect and an existing push
  subscription alongside the offline checks below.
- Check the current Vite app bundle and install controls on the home page, a
  library landing, a cached public article such as
  `/articles/Al7an/3aginetElBashareya.php`, and the hymn reader. Check that the
  notifications page has the updated Apple instructions. If Cloudflare still
  serves previous HTML, get approval for a URL-scoped HTML purge or a targeted
  cache-rule correction and recheck the normal URLs. Use a fresh browser
  profile to check the edge independently of an older browser copy, which may
  be cached for up to two hours.

1. At the public hostname, check the worker for HTTP 200, JavaScript MIME,
   artifact byte equality, and revalidation at Apache and Cloudflare. Check
   every dependency in `build/pwa-release.json` from the retained artifact
   and a versioned reader URL from the preceding release. Confirm runner
   access to the same public URLs.
2. Start on a public article with notification permission denied and the
   OneSignal page script blocked. Verify root registration, first-visit
   offline reading and background prefetch. Block a precache dependency and
   the worker-side import in separate runs and check online reading and
   survival of the previous active worker.
3. On desktop, Android and an eligible iOS Home Screen install, launch in
   airplane mode before and after prefetch. Check the shell, all 16 landings,
   RTL/Coptic text, filtered mobile history, a hymn, a non-hymn article and
   a standalone page. Reconnect and exercise reload, correction and
   authoritative withdrawal.
4. Visit signed in, then sign out and switch accounts. Check stored copies
   for public content only. Verify local history, starred pages, cache
   limits, online account actions and quiz submissions.
5. Exercise delivery and notification clicks with subscriptions created
   before rollout. Include an open tab, a browser tab, an installed app and
   a client that skipped a release. Check that routine upgrades wait,
   push-only recovery activates promptly, versioned assets survive and
   unrelated browser data and local history remain available.
6. On a throttled connection, compare normal reading and added background
   requests with the previous release. Verify normal online actions during
   background failures.
