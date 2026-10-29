# CMS hosted access runbook

> Last updated: 2026-10-29 | Status: CMS API enabled; initial administrator access verified; Phase 2 recovery closeout recorded in the design record

## Current state

PR #183 enabled the authenticated CMS API (commit `a4bb14e6758954c145b82c69414a35e19776d2de`, successful production run `40738361017`). UserID 1 has one active administrator grant and one attributed `role_change` audit. Real-account listing worked on both mounted and direct URLs with an empty item list and a scoped CSRF token; only token presence was recorded. There is no editor UI, public reader switch or delivery runner yet.

Anonymous listing is 401. Before the grant, the real website account received 403; after the grant it received 200. The maintainer confirmed authenticated `Cache-Control: private, no-store`, Cloudflare `DYNAMIC`, and Secure/HttpOnly/SameSite=Lax attributes for `session_id` and generated `PHPSESSID`. Session validation may refresh normal activity/expiry records. Never copy cookies or token values into logs or chat.

## Exact flag and recovery control

The CMS boundary in [the root .htaccess](../../madraset-elshamamsa.com/.htaccess) is:

```apache
SetEnvIf Request_URI "^/api/(index\.php/content|endpoints/content)(/|$)" IS_CONTENT_API=1 CONTENT_FOUNDATION_ENABLED=1
```

Only mounted `/api/index.php/content` and direct `/api/endpoints/content` paths receive this flag. Prefix lookalikes are excluded. [ContentConfiguration](../../madraset-elshamamsa.com/php/content/ContentConfiguration.php) requires exactly `1`; propagation to the hosted PHP handler is now demonstrated.

To pause CMS access, change only `CONTENT_FOUNDATION_ENABLED=1` to `0` through a reviewed deployment. Preserve `IS_CONTENT_API=1` and every private cache rule. Known endpoints return 404 with `Content module unavailable`; unknown CMS paths keep their existing unknown-endpoint 404. New requests use the new flag; an already-running request may finish under its prior configuration. Restore `1` through another reviewed deployment. This control preserves stored grants, content and audit history.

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