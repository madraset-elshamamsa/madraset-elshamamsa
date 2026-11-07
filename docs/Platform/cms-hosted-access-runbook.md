# CMS hosted access runbook

> Last updated: 2026-10-31 | Status: Recovery adapter and manual release gate implemented locally; uncommitted, not deployed; Phase 3 hosted acceptance pending

## Phase 3 release preparation and hosted validation plan

Both staged pilot sources are accepted and isolated local checks passed; see the
[handoff](cms-phase-3-handoff.md#ci-closeout-and-next-scope--2026-10-31).
Commit `eaab76ec3ee6df6d37ce4852bc36fc3c7fffe3c4` passed
[PR CI run 41118922237](https://github.com/madraset-elshamamsa/madraset-elshamamsa/actions/runs/41118922237).
The maintainer closed PR #187 without merging; it remains a retained implementation,
not a deployed release. The successful Linux build/script checks supersede the
earlier CI-pending status, but did not create a complete site release. The latest
`ARCHITECTURE_APPROVED` scopes add the local recovery adapter and then the manual
release gate described below, after the local compatibility candidate. They do not merge
the Phase 3 application or authorize deployment.

The maintainer previously separately approved preparing
an ignored review package at `analysis/cms-phase-3/release-readiness/`.
It is an uncommitted worktree snapshot, not a release commit or Linux CI artifact.
The Node Windows packager translates pinned rsync exclusions, invokes the actual
site/Vite validators and records every packaged path/size/hash. Verification also
re-enumerates current inputs so additions/removals cannot pass against a stale
snapshot. Windows filter checks do not establish Linux rsync parity or CI success.

Preparation found that the existing package rule included website `tests/`.
The maintainer explicitly approved an anchored root exclusion in
[prepare-site-release.sh](../../scripts/ci/prepare-site-release.sh) and rejection
in [validate-site-release.mjs](../../scripts/ci/validate-site-release.mjs).
The maintainer then separately approved matching root-test exclusion in
[prepare-site-delta.mjs](../../scripts/ci/prepare-site-delta.mjs), so changed,
renamed or deleted source tests produce no test upload/deletion requests.
Existing source tests remain intact. This changes future artifact contents only;
it does not prove or remove any test files already present on a host. Check the
actual upload/deletion delta before any separately approved deployment; do not
invent cleanup deletions or probe executable test helpers in production.

The completed local package has 1,236 site files and 11 build files, totaling
10,652,658 bytes. Ten Vite manifest references validate. Its inventory SHA-256 is
`30cbb2ed59893637c8f9f5d5f63bb87c8d3bd08a258931f7f524006f96eb88ad`.
Both actual Node release validators passed, as did 18 filter controls, input-set
addition/removal controls, validator acceptance/rejection controls and all six
existing Node delta/workflow tests. A temporary synthetic delta verified test
add/modify/rename/delete exclusions while ordinary source/manifest uploads remain.
Git Bash syntax passed outside the sandbox; Linux rsync/CI was not executed.
Read-only review found no remaining blocker. No source test, workflow, deployment
or hosted/database state changed during this preparation. Re-run the ignored
packager's `--verify` before using the snapshot; any input-set or byte change
invalidates it. Inventory history records the reviewer-driven verification
refinement and subsequently approved delta-filter pin; no payload bytes changed.

This docs-only update does not install the Phase 3 implementation or test-filter
changes on main. References here to the proposed/current Phase 3 validator mean
the retained implementation at `eaab76ec3ee6df6d37ce4852bc36fc3c7fffe3c4`;
relative script links describe their owning paths. Recheck the selected release
versions before executing a future plan.

### Release identity and previously deployed behavior

The automatic deployment behavior in this section describes the last observed
deployed workflow, not the latest local gated files. The new local behavior is
recorded next; no main integration, hosted inspection or deployment ran here.

The [PR workflow](../../.github/workflows/ci.yml) uploads only
`vite-build-pr-187` with 14-day retention. The successful run's artifact was
observed unexpired on October 31; it has no paired `site-release-*` artifact.
The earlier local package is also a separate historical snapshot. Neither is a
ready input pair for the reusable production deployment workflow.

The [production workflow](../../.github/workflows/deploy.yml) builds on a matching
push to `main`, packages and validates the site on Linux, and retains
`site-release-<sha>` and `vite-build-<sha>` for 90 days. It then calls
[deploy-release.yml](../../.github/workflows/deploy-release.yml), which uses the
`production` environment. Do not assume an environment approval pause exists
without checking the repository's current settings. Reopening a PR does not
deploy it; merging these site/CI changes is a production-affecting action.

The reusable workflow validates the retained site release, uploads immutable
Vite assets and eligible Ask Zico page assets to R2, reads the hosted deployment
marker, prepares the site delta and explicit deletions, then uploads via SFTP.
It verifies the manifest, runs smoke checks and writes `.deploy-sha` only after
success. A failure may leave partial writes even if the marker did not advance.
This is broader than uploading only the new private editor files.

The workflow has no general pre-upload dry-run/review pause. Its normal delta
planning occurs after R2 uploads. Therefore separately review the current marker,
complete target diff, package rules and expected delta before authorizing the
merge; inspect the resulting deployment evidence as well. If a requirement is
to inspect the exact newly built production artifacts before any external write,
the current workflow does not supply that gate: stop and propose a separately
approved workflow change rather than promising a pause or dispatching rollback
as a way to deploy the PR build.

### Local exact-artifact release gate — 2026-10-31

After a further `ARCHITECTURE_APPROVED`, the readiness branch locally separates
build, read-only preparation and manual promotion for all releases. Main pushes
build/retain paired artifacts only; new `release.yml` prepares a canonical plan
or executes an approved plan. Both promotion and rollback require a successful
preparation run and the exact reviewed plan hash. The reusable workflow has no
direct target/artifact-run upload input. See the authoritative
[CI/CD runbook](ci-cd-runbook.md#local-manual-release-gate--not-deployed) for inputs,
provenance, verification, legacy-path limits and the future operational sequence.

Preparation binds trusted main build/run/attempt/commit, immutable artifact IDs
and verified ZIP digests, derived bytes, automation revision, destination settings,
actual marker and complete upload/deletion lists. Execution re-fetches and
recomputes that exact plan before the first R2 or SFTP write. Missing/invalid
markers stop rather than invoking the older planner's full-upload fallback.
Target-equals-marker attempts stop for host-state reconciliation. A changed
script revision, source artifact, destination, marker, intent, payload or delta
invalidates approval. Build-only success does not establish rollback eligibility;
later deployment records bind exact source attempts/artifact identities.

The gate uses the approved recovery adapter below and preserves original
artifacts and the strict validator. No application/editor, SQL, source candidate
or production setting changed. All new controls remain ignored; the existing
workflow test now checks approval-before-upload order. Ten local gate controls
and the eleven existing Node tests passed on Windows Node 24.21.0, including
safe ZIP extraction, digest rejection, metadata/rollback proof, marker and plan
invalidation, and altered payloads. Workflow YAML/entry-point checks passed.
Independent read-only code/workflow review found no actionable issues. Node 22
CI, Linux Node execution, fresh complete build and hosted exercise remain open.

No workflow was dispatched and no hosted marker/API/SFTP/R2 call was made.
Production environment activity, credential protection and actual acceptance
must not be inferred from local tests. Historical workflow reruns keep their old
definitions; separately approved environment/credential protections remain
necessary before treating those paths as controlled by the new gate. None was
changed here. Phase 3 remains incomplete pending hosted evidence or explicit
maintainer deferrals, with backup/host-only inventory/recovery ownership still
required before any separately approved release.

### Earlier local recovery adapter implementation — 2026-10-31

At this earlier checkpoint, after `ARCHITECTURE_APPROVED`, the readiness branch added the approved recovery
adapter and workflow wiring locally. All seven tracked files remain uncommitted:
this runbook, the handoff, `prepare-retained-site-release.mjs`, the reusable
deployment workflow, and the three root-test packaging/filter files copied
exactly from Phase 3 commit `eaab76ec3ee6df6d37ce4852bc36fc3c7fffe3c4`.
No editor/application files, other workflow, SQL or host configuration changed.

The reusable workflow downloads the site artifact into `release/original-site`
and its paired build into `release/build`. Before any external writes it validates
the Vite manifest, then invokes:

```text
node scripts/ci/prepare-retained-site-release.mjs <full-target-sha> release/original-site release/build release/site
```

The helper now requires distinct input/build/output directories and refuses an
existing output. It rejects links/nonregular entries, resolves ancestor junctions
when checking directory overlap, compares the paired manifests, and inventories
both inputs by path/size/SHA-256. It creates only the separate `release/site`
directory; every downstream site consumer uses that derived directory. Build
assets remain in the unchanged paired `release/build`. No original is rewritten.

Root tests are omitted only for a reviewed target and its complete paired inventory.

| Production run | Target commit | Paired inventory SHA-256 |
| --- | --- | --- |
| `40916830550` | `201ac9ff9c4764f14ef8bd7e86360cc287ba3390` | `b8d8d8ef5677e160d1010dab31fdfb7d93ab4198a7e0e8ba6f6be617399a8175` |
| `42074647308` | `4e9d96c14f577d4d6cbdc4ede5c819badb0df804` | `f3d03d48702daf1ef6a4f22ab4f5fac06d6c0e7288f9fa4f94549e04631a030d` |
| `42385280872` | `2687c637e07e891c7b4ad6aaad59fac342e2dc79` | `160be7996196ccd68c48d879e97b0e4d28c51286f01c689ad50f30a7d4e5d2ed` |

On November 7, both newly listed pairs passed provenance and ZIP digest checks.
The adapter prepared each locally, omitted exactly 29 root test files and verified
the remaining inventory. It rejected a mixed pair and an unknown target before
creating output. These checks establish artifact compatibility for draft PR #209.

An unexpected byte, extra path, different build or different test-bearing target
fails before output copying. Do not broaden this exception by date/ancestry or
silently repin the inventory. Normal test-free releases still pass the strict
validator. Missing `.htaccess` reconstruction retains the existing bounded Git
ancestry rule and exact historical bytes, but now writes only to the output.
The derived inventory must equal expected retained bytes plus that explicitly
permitted reconstruction, and repeated input inventories must remain unchanged.
The helper reports original/derived inventory hashes and omitted-file count.
Inventory digests are not GitHub ZIP-digest attestations.

Local verification accepted the actual retained pair, omitted exactly 29 test
files and produced a site inventory identical to the earlier independent
candidate. Its derived site-only inventory SHA-256 is
`379046ad445589fcac9b91c48f7a43bbbbc50d7090588fd9ade4a9372fda8d3b`;
the earlier `2478fda1...` digest below covers site and build together. Changed-test,
extra-file, changed-build and different-target controls all failed before output
creation. Ten ignored adapter controls and all eleven existing Node deployment
tests passed on Windows Node 24.21.0. Five existing shell regressions passed
under Git Bash with local transport/HTTP stubs; their production-looking output
does not represent hosted connections. The sixth, real-rsync packaging regression,
passed under WSL Linux, as did an extra root-test/nested-path control and Bash
syntax checks. A synthetic Git fixture confirmed root-test add/modify/rename/delete
exclusions while ordinary uploads and the manifest remain. Workflow YAML parsing
and upload-order checks passed. Independent read-only review found no actionable
issues in the five code/workflow files. New controls/evidence remain ignored.

WSL's installed Node 12.22.9 cannot run the Node test suite; no Linux Node adapter
run, Node 22 CI, fresh complete release build or hosted runtime check is claimed.
The prior independent candidate and originals were reverified unchanged. The
packet's `adapter-artifact-*/result.json` retains the successful actual-artifact
result and four mutation controls; its local check scripts retain the other
verification recipes. No application/fixture services, used MySQL fixture or CMS
acceptance suites were started/replayed. No commit, push, merge, dispatch or production action ran.

This resolved the reviewed package incompatibility in local implementation only.
The workflow wiring is unmerged/unexecuted and the general exact-artifact release
approval gate was still absent at that checkpoint. The later local gate above
supersedes that implementation gap. Same-marker partial-write recovery still requires
the host-state reconciliation below. At that checkpoint, merging those paths
would have triggered production uploads. The later gate changes the complete
local proposal to build-only main pushes; review/integration and any production
operation remain separately authorized actions.

### Earlier local recovery compatibility preparation — 2026-10-31

After `PLAN_APPROVED`, local preparation moved to isolated worktree
`.worktrees/cms-phase3-readiness`, branch `codex/cms-phase3-readiness`, based on
docs-only main `a59f4fcf54e63a4f902978adbe8b5acbb72b4529` (merged PR #188).
The retained Phase 3 worktree remains clean at `eaab76ec3ee6df6d37ce4852bc36fc3c7fffe3c4`.
The primary checkout's unrelated changes, old evidence and used/stopped MySQL
fixture were preserved. No acceptance suite or setup SQL was replayed.

The ignored `analysis/cms-phase-3/recovery-compatibility/` packet in the new
worktree contains a separate derivative of the previously downloaded production
run `40916830550` artifacts, release `201ac9ff9c4764f14ef8bd7e86360cc287ba3390`.
Originals remain under the old worktree's `recovery-review-20261031/` directory.
This step did not redownload them, attest GitHub ZIP digests or freshly check
remote retention, environment settings or the hosted marker.

Only the exact root `site/tests/` subtree was omitted from the derivative:
29 files, 190,704 bytes. The original site has 1,257 files; the candidate has
1,228 site files plus the unchanged eight-file Vite build, totaling 10,585,674
bytes. Every retained file matches its source path, size and SHA-256; both build
manifests are byte-identical. Before/after inventories show originals unchanged.
No host-file deletion is implied by this local omission.

Exact validator blobs were read from `eaab76ec3ee6df6d37ce4852bc36fc3c7fffe3c4`.
The unchanged original site still fails with `Website tests must not be included
in a release`. The candidate passes the same strict retained-release preparation,
with `reconstructed: false` (its original `.htaccess` is present); Vite validates
seven manifest references. No validator was relaxed. The inventory SHA-256 values
are local JSON-inventory identities, not GitHub artifact digests:

- Original site/build inventory: `b8d8d8ef5677e160d1010dab31fdfb7d93ab4198a7e0e8ba6f6be617399a8175`.
- Candidate site/build inventory: `2478fda1d1dd14bd2b65c5f040c884f140c99cc18de0568076069f36450b2433`.
- Omitted-file inventory: `947974b684354a3110d1da8ddfd99fc69034640b06dc7314360ec638c2bb5514`.

The packet README, full inventories, omitted-path list, pinned validators and
`result.json` retain provenance. Its ignored `prepare-candidate.mjs --verify`
mode rechecks original/candidate inventories and pinned Git blobs and reruns
validation without copying payloads or writing reports. Run it from this new
worktree with read access to the old evidence directory before further use.

**At this preparation checkpoint, recovery was not operationally resolved.** The candidate is an explicitly
labelled local derivative containing the old known-good code, not Phase 3.
At that point the rollback workflow downloaded the original paired artifacts
and had no input for this derivative. Under the Phase 3 validator that original
failed. A separate architecture-approved plan was required to select the compatibility
adapter or recovery transport, identity checks and exact payload before any
implementation or production use. The later local adapter above implements the
approved compatibility path; it remains unmerged and not production-authorized.
Do not replace a retained artifact under its
old name/digest, bypass validation or dispatch rollback to test this candidate.
Local success does not prove Linux packaging parity or hosted runtime behavior.

### Before deployment authorization

The earlier October 31 read-only readiness checkpoint recorded remote `main` as
`c0e6be9d951cfcd70c687e255f654d2851716a60`. Subsequent PR #188 merged only the
two handoff/runbook documents; the fetched `origin/main` used for local isolation
is `a59f4fcf54e63a4f902978adbe8b5acbb72b4529`. This is not a fresh remote-head or
hosted-state check. The latest successful production run observed at the earlier
GitHub checkpoint was
[40916830550](https://github.com/madraset-elshamamsa/madraset-elshamamsa/actions/runs/40916830550),
release `201ac9ff9c4764f14ef8bd7e86360cc287ba3390`. This is workflow history,
not a fresh hosted `.deploy-sha` read or host-only change inventory. GitHub's
`production` environment returned no protection rules and no deployment branch
policy; do not expect a required-reviewer pause on merge.

Both artifacts for that run were listed unexpired and downloaded to ignored
`analysis/cms-phase-3/recovery-review-20261031/`. The unchanged site copy failed
the current `prepare-retained-site-release.mjs` validation with
`Website tests must not be included in a release`; its root `tests/` is present.
The separate Vite build passed seven manifest references. At that point this run
was not an accepted recovery route under the proposed Phase 3 scripts. At that
checkpoint no artifact had been filtered or repackaged. The later approved local
derivative is recorded above; originals remain unchanged and nothing was uploaded
or dispatched. The later local adapter is recorded above; its successful local
check does not establish operational recovery readiness. Review the complete
recovery route before deployment authorization; do not bypass validation. Fresh complete database backup,
host-only override capture and actual hosted marker confirmation remain pending.
The maintainer subsequently stated that the database is unchanged and requested
worktree cleanup/synchronization first. This is a maintainer report, not a newly
captured backup or an independent inspection; cleanup makes no database changes.

1. Reconfirm current main, the retained Phase 3 head and any intervening changes;
   select the reviewed merge/release scope and integration method. Record the
   actual resulting release SHA and paired artifacts when the production build
   creates them. Do not label the PR head or PR artifact as that future release.
   Capture the actual deployed marker and review the expected upload/deletion
   list against the complete target. Missing/unavailable markers can trigger a
   full eligible-site upload without deletions; this needs scope review too.
   Local preparation grants no commit/push/merge, R2/SFTP upload or deployment
   authorization.
2. The maintainer must retain a fresh complete schema/data backup outside webroot
   and Git, including grants/audits and later learner/session state, plus host-only
   overrides and the current known-good code/artifact marker. Assign the recovery
   owner. Historical October backup/recovery evidence is not a current backup.
3. Capture anonymous public/login/API/pilot baselines and confirm the intended
   real account privately. Record numeric identity/role and cookie/token attribute
   presence only; never cookie/token values. Do not bootstrap grants or replay SQL.
4. Record the known-good successful production run/SHA, verify its paired artifacts
   are retained and usable, and review rollback against the current site's full
   delta and host-only overrides. Historical run IDs below are references, not a
   fresh recovery selection. Confirm the recovery owner and access before merge.
5. Obtain separate explicit deployment approval for the reviewed integration,
   expected production writes, recovery procedure and bounded hosted checks.
   Record exact release/artifact identities once built; any material scope change
   requires renewed review. No schema migration or production pilot import is
   required merely to deploy the private editor code; source acceptance is not
   import/publishing consent. If authenticated checks require a new login, include
   that normal session creation explicitly; GET-only checks are not zero DB writes.

### After a separately approved deployment — GET-only checks

| Request/client | Expected while enabled | Evidence to retain |
| --- | --- | --- |
| Anonymous GET both CMS listing URL forms | 401 | Status/private headers, no identity/token values |
| Existing granted account GET both listing forms | 200 and actual role/list | Role and token presence; do not assume the old empty listing is current |
| Anonymous GET `/manage/content/`, explicit `index.php`, preview selectors | 401 before selector validation | Private cache policy on errors |
| Granted account GET editor shell | 200 | Expected controls/assets; no Publish control or public-reader/statistics requests |
| Granted preview GET missing/malformed selectors | 422 | Private error, no source content |
| Granted preview GET valid nonexistent item/revision | 404 | Private error; no invented content |
| Unknown CMS/private path | 404 | Private/no-store even for routing errors |
| Prefix lookalikes outside exact CMS boundary | Existing public behavior | No accidental feature gate/private-path capture |

Require one private/no-store Cache-Control policy, no-cache Pragma, expired Expires
and no shared-cache HIT/Age on private responses. Inspect noindex, no-referrer and
the reviewed CSP on real preview HTML, plus Secure/HttpOnly/SameSite cookie attributes
in the normal login flow. Normal GET/session validation may refresh activity/expiry.
Do not change login security or cache rules to force a pass. A 503 is a stop for
runtime/schema investigation, not authorization to repair SQL or bypass access.

An empty production listing permits shell/error checks only. Exact saved-revision,
cross-item, font/media and source round trips require an existing approved staging
item or a later explicitly approved staging/import scope. Do not create a production
draft or copy local candidate/session fixtures merely to fill this checklist.
The local real-session and simulated-origin results remain separately labelled.

Compare unchanged public article/hymn/login/API baselines and existing statistics,
favorites, learned/progress, quiz and dependent lesson consumers without invoking
state-changing controls. No public reader switch, hymn withdrawal, publication,
destination indexing or delivery runner is part of hosted GET validation.

### Failure and rollback boundary

Stop if private cache/authentication, expected runtime or public baselines differ.
Use the Phase 3 shared-line gate recipe below, or the retained known-good code
release, only under explicit rollback authorization. A flag-disable/re-enable
exercise is a configuration write and is not part of a GET-only checklist.
Retain grants/content/revisions/audits. Never restore a whole historical database
over newer learner/session data as routine rollback, or delete host files based
only on a packaging exclusion. No production rollback action occurred in preparation.

The [rollback workflow](../../.github/workflows/rollback.yml) is a manual
`workflow_dispatch` accepting `deployment_run_id`. It requires a successful run
of `.github/workflows/deploy.yml` and reuses that run's paired artifacts through
the current reusable deployment workflow; a PR CI run is not a rollback source.
Check artifact availability and the complete reverse delta first. This operation
can upload/delete files beyond CMS, uploads CDN assets and performs no database
restore. It needs explicit authorization; do not dispatch it as a harmless check.
Keep failure evidence and inspect actual host state rather than assuming an old
marker means no files changed. See the [CI/CD runbook](ci-cd-runbook.md).

The retained-release preparation uses the current site validator. Before selecting
a recovery run, validate a local copy of its retained site artifact with the
current retained-release preparation/validator. A successful older release that
contains root `tests/` will now be rejected before upload. Stop and review a
compatible recovery package/route if validation fails; an old successful run is
not by itself a usable rollback target. Do not silently alter retained artifacts
or bypass validation.

If a failed deployment partially wrote site files while `.deploy-sha` still names
the prior good release, rolling back to that same SHA produces only a manifest
upload: the delta planner sees equal base and target commits. It will not repair
overwritten files or remove newly uploaded files from the failed attempt. Stop
for a reviewed host-state reconciliation and explicit recovery plan in this case;
the ordinary marker-based rollback is insufficient. Do not edit the marker or
delete host files merely to force a different delta.

### Recovery decision and release preparation gates

Do not treat a successful run ID or the local derivative as blanket rollback
approval. Prepare a recovery decision record against actual host state:

| Observed condition | Required review before any recovery write |
| --- | --- |
| Marker advanced to the attempted release and host files match that release | Review the complete reverse Git delta and target paired artifacts under the selected package rules; reconcile host-only overrides and every upload/deletion. Validate the accepted recovery package before external writes. Marker presence alone is insufficient proof of file alignment. |
| Marker still names the good release after attempted writes, or host files do not match the marker | Retain attempt logs and exact attempted payload/deletion lists. Compare affected live files against the good artifact and captured host-only overrides. List each overwritten/missing file to restore and each newly introduced file proposed for removal. Review ambiguous paths separately; equal-SHA rollback cannot repair this state. |
| Marker, target artifacts or host inventory cannot be established | Stop for inventory/recovery planning. Do not force a full upload by editing/removing the marker, infer deletions from packaging exclusions or assume an unchanged marker means unchanged files. |

These are review steps, not an executable recovery authorization. Preserve host
evidence before repair. Existing root host tests are outside cleanup scope;
retain immutable CDN objects rather than adding a cleanup operation. Do not
restore a whole database over newer learner/session activity for code recovery.

The local compatibility adapter and manual release gate above both have scoped
`ARCHITECTURE_APPROVED` and are implemented locally. Neither is integrated or
hosted-verified; the previous deployed workflow provides no such gate. Only after
the resulting release and recovery paths and legacy protections are concrete should the
maintainer approve production writes, including any separate R2 migration scope.

Before that approval, collect a fresh read-only hosted marker and host-only
override inventory, confirm the recovery owner/access, and establish a fresh
complete schema/data backup outside webroot/Git. It must cover current grants,
audits and learner/session data and retain the schema constraints/table options
omitted by the historical default export. Record capture time, checksums and
schema-completeness evidence privately. The database-unchanged report does not
replace this recovery point; no new export, SQL, database connection or restore
is part of the approved local preparation.

The separate release proposal must identify its integration base/result, full
site/CI diff, expected R2 and SFTP uploads/deletions, host overrides, recovery
path and bounded acceptance requests. If a new normal login is needed, explicitly
include session creation/activity effects. Carry forward physical-device
typography, desktop YouTube controls, download behavior and public-consumer
compatibility checks, recording results or explicit maintainer deferrals. An
empty listing still allows shell/error checks only, not a new production draft.

### Phase 3 closeout

Retain sanitized release/run/marker identities, backup and recovery ownership,
before/after public baselines, private status/cache/cookie/CSP observations and
all exceptions. Label checks that lacked an existing staged revision, physical
device or provider playback evidence; do not turn an empty production listing
into permission to import. Record remaining checks or explicit maintainer
deferrals before deciding Phase 3 is complete. Prepare the requested new-chat
handoff at that boundary, with Phase 4 delivery planning separate from deployment,
pilot import, publishing and public-reader switching.

## Last verified hosted baseline

The following records earlier Phase 2 checks; hosted state was not freshly
re-inspected during Phase 3 local release preparation.

PR #183 enabled the authenticated CMS API (commit `a4bb14e6758954c145b82c69414a35e19776d2de`, successful production run `40738361017`). UserID 1 has one active administrator grant and one attributed `role_change` audit. Real-account listing worked on both mounted and direct URLs with an empty item list and a scoped CSRF token; only token presence was recorded. There is no editor UI, public reader switch or delivery runner yet.

Anonymous listing is 401. Before the grant, the real website account received 403; after the grant it received 200. The maintainer confirmed authenticated `Cache-Control: private, no-store`, Cloudflare `DYNAMIC`, and Secure/HttpOnly/SameSite=Lax attributes for `session_id` and generated `PHPSESSID`. Session validation may refresh normal activity/expiry records. Never copy cookies or token values into logs or chat.

## Exact flag and recovery control

The deployed Phase 2 CMS boundary, before the local Phase 3 extension in
[the root .htaccess](../../madraset-elshamamsa.com/.htaccess), is:

```apache
SetEnvIf Request_URI "^/api/(index\.php/content|endpoints/content)(/|$)" IS_CONTENT_API=1 CONTENT_FOUNDATION_ENABLED=1
```

In the deployed Phase 2 baseline, only mounted `/api/index.php/content` and direct `/api/endpoints/content` paths receive this flag. Prefix lookalikes are excluded. [ContentConfiguration](../../madraset-elshamamsa.com/php/content/ContentConfiguration.php) requires exactly `1`; propagation to the hosted PHP handler is now demonstrated.

### Phase 3 local extension, not yet deployed

The approved worktree change separates the API marker from a shared private/gate
boundary covering both API forms and `/manage/content/` (including the directory
URL). The proposed shared line is:

```apache
SetEnvIf Request_URI "^/(api/(index\.php/content|endpoints/content)(/|$)|manage/content(/|$))" IS_CONTENT_PRIVATE=1 IS_PRIVATE=1 CONTENT_FOUNDATION_ENABLED=1
```

After a separately approved deployment, disable/restore by changing only this
shared line's `CONTENT_FOUNDATION_ENABLED` value. Keep `IS_CONTENT_PRIVATE`,
`IS_PRIVATE`, the separate API marker and all private header rules. The API marker
line alone no longer controls the gate. The API and UI share one private/no-store,
no-cache, expired-Expires policy on all response statuses, including unknown paths.
Do not apply the earlier Phase 2 flag-edit recipe to the wrong line after upgrade.

The proposed UI uses GET-only authenticated `/manage/content/index.php` and
`/manage/content/preview.php?itemId=…&revisionId=…`. Check missing/malformed selectors,
cross-item revision selection, ungranted/revoked accounts and exact saved-revision
rendering. Anonymous requests must return 401, ungranted accounts 403 and disabled
requests 404, all private. Prefix lookalikes such as `/manage/content-other` must
not gain the flag. Confirm same-origin authentication, cookies, no shared-cache
HIT/Age and no draft text in public assets, logs, indices or outbound integrations.
Compare the existing public baselines again. Local PHP tests cannot prove hosted
Apache/Cloudflare behavior; do not deploy or create a production draft merely to
complete this checklist without separate authorization and a fresh complete backup.

Before the Phase 3 upgrade, pause CMS access by changing only the Phase 2 line's
`CONTENT_FOUNDATION_ENABLED=1` to `0` through a reviewed deployment. After upgrade,
use the shared line described above. Preserve all markers and private cache rules.
Known endpoints return 404 with `Content module unavailable`; unknown CMS paths
keep their existing unknown-endpoint 404. New requests use the new flag; an
already-running request may finish under its prior configuration. Restore `1`
through another reviewed deployment. This control preserves grants, content and
audit history.

The approved October 29 exercise used PR #184 to disable (commit `785df031c4ebfbc5fa3b6c0c8baf748dc1499b16`, successful run `40819028907`) and PR #185 to restore (commit `201ac9ff9c4764f14ef8bd7e86360cc287ba3390`, successful run `40916830550`). Six known CMS paths returned disabled 404, three unknown paths retained 404, all nine kept private cache headers, and six public-route status/cache baselines were unchanged while disabled. Original grant/audit timestamps remained present. Re-enabled real-account checks returned administrator listings on both URL forms. See the [design record](content-management-design.md) for final anonymous comparison and backup evidence.

## Bootstrap incident and retired SQL

The initial offline proposal under ignored `analysis/cms-foundation/hosting/editorial-bootstrap-proposal.sql` is **retired: do not execute or replay it**. It is not a supported provisioning tool. No migration rerun is required for the existing account.

The first manual attempt hit phpMyAdmin's appended LIMIT after `FOR UPDATE`. Both locking SELECTs were corrected to put `LIMIT 1` before `FOR UPDATE`. The user then explicitly authorized one agent browser submission. That batch persisted the grant at **2026-10-29 04:10:44 UTC**, but its SQL `ROW_COUNT()` dependency caused the audit insertion to be skipped. The exact intervening client statement is not established. Do not describe the original batch as an atomic grant-and-audit success.

After inspection, ten isolated local repair checks and an independent review, the user separately authorized one audit-only submission. It created audit ID 1 at **04:16:56 UTC**, actor/subject UserID 1, action `role_change`, explicitly retrospective metadata and the original grant time. The grant was not changed. The historical six-minute-twelve-second audit gap is retained in the record. Independent Browse checks confirmed one grant and one audit. Neither SQL batch may be replayed.

These two approvals were specific exceptions to the normal manual production SQL handoff; they authorize no future production SQL, grants or repairs. Future permission changes require fresh scope/review, attributed audit and verification of persisted state. Do not use connection-level SQL counters across phpMyAdmin multi-statement execution to infer business success. Application PDO rowCount handling is separate from this retired script's SQL `ROW_COUNT()` dependency.

## Hosted verification recipe

Use a separate anonymous client and the intended real website account. Verify identity privately through `/api/index.php/users` (plural), recording only login status and numeric identity.

| Request | Enabled | Disabled |
| --- | --- | --- |
| Anonymous GET `/api/index.php/content/items` and `/api/endpoints/content/items.php` | 401 Unauthorized | 404 module unavailable |
| Granted account GET on both listing URLs | 200, expected role/list/token presence | 404 module unavailable |
| GET on known POST-only revisions/transitions routes | 405 | 404 module unavailable |
| Unknown CMS paths | 404 unknown endpoint | Same |

Require one private/no-store Cache-Control policy, no-cache Pragma and expired Expires header for every CMS path. Directive order is immaterial. Authenticated responses must not show shared-cache HIT/Age evidence. Confirm cookie attributes without copying values. A 503 requires private runtime/schema investigation; do not change grants or bypass the gate to work around it.

Compare existing public/login/API/pilot article status and cache headers before and after each config deployment. Acceptance uses GETs; do not publish, create drafts, revoke grants/sessions, run delivery or change public content without separately approved scope.

## Recovery and ownership

The maintainer owns production export retention, manual SQL and any production recovery decision. Git and normal PR deployment own the reviewed application/config baseline. Host-only edits need their own capture before overwrite. Complete schema and data backups belong outside the webroot and Git; the default phpMyAdmin export has omitted CHECK constraints and some table options, so successful raw import alone is insufficient proof.

The supplied October 28 export predates the October 29 administrator grant/audit. Its tested schema-supplemented package is a historical recovery point, not a current production snapshot. Retain its manifest, checksums, schema capture and verification evidence; obtain a fresh complete backup before future approved production data changes. Restore drills use new disposable local schemas only. Never restore the whole DB over later learner data as CMS recovery.

Keep additive CMS history. Do not delete tables, grants or audit rows, rerun installation, or restore production automatically. The [CI/CD rollback workflow](ci-cd-runbook.md) is broader than a flag change and can revert other files; assess the chosen release and intervening changes before using it. Shared-hymn withdrawal must never disable dependent lesson bodies without the user's explicit approval for affected lessons.

Next: [Phase 3 handoff](cms-phase-3-handoff.md). Public readers and external delivery remain later approval gates.
