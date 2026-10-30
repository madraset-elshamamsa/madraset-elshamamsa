# CMS hosted access runbook

> Last updated: 2026-10-30 | Status: Phase 2 hosted baseline recorded; Phase 3 local release preparation only, not deployed

## Phase 3 release preparation and hosted validation plan

Both staged pilot sources are accepted and isolated local checks passed; see the
[handoff](cms-phase-3-handoff.md). The maintainer separately approved preparing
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

### Before any external writes

1. Select the exact reviewed commit and its successful Linux CI site/build
   artifacts. A local worktree snapshot is not that identity. Capture the actual
   deployed marker and review the resulting upload/deletion list. A main-branch
   site change triggers production deployment; local preparation grants no
   commit/push/merge, R2/SFTP upload or deployment authorization.
2. The maintainer must retain a fresh complete schema/data backup outside webroot
   and Git, including grants/audits and later learner/session state, plus host-only
   overrides and the current known-good code/artifact marker. Assign the recovery
   owner. Historical October backup/recovery evidence is not a current backup.
3. Capture anonymous public/login/API/pilot baselines and confirm the intended
   real account privately. Record numeric identity/role and cookie/token attribute
   presence only; never cookie/token values. Do not bootstrap grants or replay SQL.
4. Obtain separate explicit deployment approval for the exact commit/artifacts
   and bounded hosted checks. No schema migration or production pilot import is
   required merely to deploy the private editor code; source acceptance is not
   import/publishing consent.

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
