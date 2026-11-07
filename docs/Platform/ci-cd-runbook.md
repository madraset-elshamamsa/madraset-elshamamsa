# CI/CD Runbook

> Last updated: 2026-10-31 | Status: Manual release gate implemented locally, uncommitted and undeployed; hosted behavior not freshly audited

The readiness branch contains the approved build/plan/promote flow below. It is
not yet main or production behavior. The last observed deployed workflow still
automatically uploads on matching main pushes; current live configuration and
marker have not been rechecked. Local implementation approval authorizes no
commit, push, merge, workflow dispatch, hosted connection, R2 operation or SQL.
The [CMS hosted runbook](cms-hosted-access-runbook.md) retains its separate
backup/recovery and hosted acceptance gates.

## Production environment

The workflows use a GitHub Environment named `production`. Do not infer a
reviewer pause from its name: the October 31 inspection returned no protection
rules or branch policy. Environment/credential changes need their own approval.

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

## Local manual release gate — not deployed

The approved change affects all site releases, not only CMS. Once separately
reviewed and integrated, matching main pushes run **Build production release**
(`deploy.yml`) and retain paired site/Vite artifacts for 90 days, without calling
the deployment workflow. Existing PR checks remain in place. Build success is
not successful deployment evidence.

All new manual entry points run only on `main` and share the production
concurrency group. **Review and promote production release** (`release.yml`)
provides two separate actions. There is no automatic upload after preparation
and no dependency on an assumed environment-reviewer pause.

### Prepare a plan

Only after separate authorization for hosted read-only preparation, dispatch
`release.yml` on main with:

- `action: prepare`, `intent: release` or `rollback`.
- `source_run_id`: successful main push build from `.github/workflows/deploy.yml`.
- `target_sha`: that build's full commit SHA.
- `prior_deployment_run_id`: `0` for a normal release or a historical build with
  a successful actual deployment job; for a later rollback, the successful
  manual promotion run that retained its deployment record.

Preparation verifies repository/main/event/status/commit/run-attempt provenance,
requires exactly one unexpired site and build artifact, downloads by immutable
artifact ID and explicitly checks ZIP SHA-256 against API metadata. Missing
digests fail rather than weakening validation. Extraction rejects traversal,
links, duplicate paths and nonregular entries; archive expansion is limited to
1 GiB. Originals remain separate from the validated derived site. The narrow
[recovery compatibility rule](cms-hosted-access-runbook.md#earlier-local-recovery-adapter-implementation--2026-10-31)
applies to the exact reviewed historical artifact pairs listed there.

The job reads the hosted marker over SFTP and prepares the exact delta. A missing,
invalid or unavailable-in-Git marker stops planning; there is no full-upload
fallback through this gate. A target equal to the marker also stops: partial-write
repair requires actual host-state reconciliation, not a manifest-only rollback.

The `release-plan-<run-id>-<attempt>` artifact contains only `plan.json`,
`plan.sha256` and `review.md`. The canonical JSON records source artifact IDs and
digests, source run/attempt/commit, deployment-script commit and file hashes,
the observed marker, a destination-setting fingerprint, complete payload hashes,
exact SFTP uploads/deletions and R2 keys/cache/type policies. It includes no source
file bodies or credentials. Review the full lists, not only the summary/counts.
Destination fingerprints cover R2 endpoint/bucket, SFTP host/port/directory and
public/CDN URLs; infrastructure values are not printed in the report.

Preparation performs no R2/SFTP mutation, but reads production over SFTP and
retains a GitHub artifact. Its use of the `production` environment grants secret
access and can create GitHub environment activity; that is not proof of a site
deployment. Fresh backup, host-only override inventory, recovery ownership and
any content/migration decisions remain separate release requirements.

### Approve and execute

After explicit approval of the concrete production/R2 scope, dispatch the same
workflow on main with `action: deploy`, matching `intent`,
`approved_plan_run_id` and the exact reviewed `approved_plan_sha256`. An agent
must obtain the applicable repository approval keywords before dispatch; entering
fields or having workflow access is not consent from the maintainer.

The reusable `deploy-release.yml` accepts only those approval inputs and intent;
there is no commit/run-ID upload input. It validates the successful preparation
run and immutable approval artifact, checks the exact plan hash, re-fetches the
source artifacts with full provenance and ZIP-digest verification, re-reads the
hosted marker, and reproduces the derived site and complete plan. Script revision,
artifact attempt/identity/bytes, destination, marker or delta differences stop
before the first upload and require a new plan. No rebuild occurs during promotion.

Only the verified payload proceeds through R2 assets, SFTP delta/deletions,
manifest verification, smoke checks and marker update. The workflow then retains
`deployment-record-<run-id>-<attempt>` for 90 days. That record binds source
run/attempt, target, both artifact IDs/digests and approved plan hash. A record is
usable as later rollback evidence only with a successful actual promotion run.

### Rollback and remaining boundaries

Prepare a new plan with `intent: rollback` and review its full reverse delta.
Historical successful deployment jobs or the matching manual deployment record
must establish that the exact source artifacts were previously deployed. A
successful build-only run is rejected as rollback proof. Execute through the
same manual promotion flow or **Roll back production**, now accepting only
`approved_plan_run_id` and `approved_plan_sha256`, with rollback intent enforced.
The earlier single `deployment_run_id` interface is removed locally.

All failures can leave partial writes after uploads begin. Even a matching marker
does not prove unchanged files; host-only changes and interrupted attempts need
their own inventory and approved reconciliation. Do not edit the marker to force
a fallback, delete unknown host files, prune CDN assets or restore the whole DB
over newer learner/session state. This gate is not transactional deployment.

Updating main cannot retroactively change historical workflow revisions. Old
automatic-deploy or rollback runs may still be rerunnable with old code and
credentials. Before relying on this gate for all production access, separately
review and approve environment/credential protections for those legacy paths.
No such settings change or live audit is part of the local implementation.

The new helpers are [prepare-release-plan.mjs](../../scripts/ci/prepare-release-plan.mjs)
and [verify-release-plan.mjs](../../scripts/ci/verify-release-plan.mjs). New local
checks remain ignored; the existing workflow regression test was updated for
approval-before-upload ordering. Windows Node 24 verification does not replace
Node 22 CI, a fresh complete release build or an authorized hosted exercise.

The Engineering Handbook already selects this source runbook. Edit this file,
not its generated imported copy. Refresh/build the handbook against the reviewed
source checkout; never copy these local changes over unrelated primary-checkout
work merely to refresh its preview. Source status must remain visibly undeployed.

## Previously deployed automatic release flow

This section describes the prior deployed flow, not the local gated workflow
above. It remains relevant to legacy run history and reruns until separately
controlled. No fresh production inspection occurred in this implementation.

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

## Previous automatic rollback interface

The former **Roll back production** interface accepted the run ID of a successful **Deploy
production** workflow. The rollback validates the selected run and passes its
retained artifacts to the same reusable deployment workflow. The same
`.deploy-sha` comparison makes rollback incremental in the reverse direction,
including explicit removal of tracked files that do not exist in the selected
release.
