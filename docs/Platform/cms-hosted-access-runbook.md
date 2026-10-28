# CMS hosted access runbook

> Last updated: 2026-10-28 | Status: Preparation approved; production enablement and administrator grant pending separate approval

## Scope and current state

The CMS backend and schema are installed. PR #181 deployed successfully as
`38d5e2d1de761d92167bb0edcf61041571e31de1`, production run
[40732063768](https://github.com/madraset-elshamamsa/madraset-elshamamsa/actions/runs/40732063768).
Hosted acceptance confirmed private/no-store on nine CMS paths and unchanged
status/cache behavior on six existing routes. Known CMS endpoints remain disabled.
No grant, content write or publication was performed.

This follow-up proposes enabling the existing endpoint gate for authenticated
access acceptance. Preparing this PR does not authorize merging or deployment.
Merging it through the normal main workflow enables CMS API access wherever a
valid editorial grant already exists. There is no editor UI yet, and this change
does not connect public readers or delivery destinations.

## Exact flag and recovery control

The only application change is the existing CMS boundary in
[the root .htaccess](../../madraset-elshamamsa.com/.htaccess):

```apache
SetEnvIf Request_URI "^/api/(index\.php/content|endpoints/content)(/|$)" IS_CONTENT_API=1 CONTENT_FOUNDATION_ENABLED=1
```

Only mounted `/api/index.php/content` routes and directly addressed
`/api/endpoints/content` routes receive the flag. Prefix lookalikes such as
`/api/index.php/contentious` and `/api/endpoints/contentish/` are excluded.
[ContentConfiguration](../../madraset-elshamamsa.com/php/content/ContentConfiguration.php)
continues to require exactly the string `1` from `getenv`; no fallback is added.
The directive remains within the existing headers module block. If the required
module is absent, this line does not enable the backend.

The Apache flag reaching the actual hosted PHP handler is unverified. Apache
supports per-request environment variables, but CGI wrappers may filter them;
PHP's environment access also depends on its SAPI. See
[Apache environment documentation](https://httpd.apache.org/docs/2.4/env.html) and
[PHP getenv documentation](https://www.php.net/manual/en/function.getenv.php).
A local mod_php pass does not establish AwardSpace propagation. Do not create a
public phpinfo page, change account-wide php.ini, or weaken the PHP gate to make a
hosted test pass. A continued disabled response requires diagnosis and review.

To disable, change only `CONTENT_FOUNDATION_ENABLED=1` to
`CONTENT_FOUNDATION_ENABLED=0` on that directive and deploy the reviewed change.
Keep `IS_CONTENT_API=1` and all private cache rules. Known endpoints must return
404 with `Content module unavailable` after disablement. Unknown endpoint paths
can still return their existing `Unknown content endpoint` 404.

## Gate 1: before production enablement

- Review the exact diff, local checks, P0/P1 review and PR CI. Obtain explicit
  production enablement/deployment approval before merging. This flag exposes the
  already-implemented authenticated mutation routes as well as listing; it is not
  a read-only mode. Acceptance itself uses GET requests only.
- In the private DB interface, confirm the installed CMS schema/version and inspect
  `cm_editorial_accounts`. Expected initial state: no active editorial grants.
  Stop if an unexpected grant exists; do not activate other accounts implicitly.
- Privately verify that website UserID 1 is the intended maintainer account.
  Do not send passwords, identity rows, cookies or token values to chat or logs.
- Confirm configuration recovery ownership and retain the last successful disabled
  release above. Git is the agreed configuration baseline; any host-only changes
  must be reviewed/backed up separately before overwriting them.
- Capture existing public route status/cache baselines. Confirm the six known CMS
  paths are disabled, with the existing single private/no-store header policy.
- Use the real website login UI with an isolated browser profile. Keep a separate
  anonymous context. No fake production identities, helper endpoints or copied
  authentication cookies are required.

## Gate 2: enabled access before a grant

After the separately approved deployment, use the normal mounted listing URL:

`https://madraset-elshamamsa.com/api/index.php/content/items`

| Context | Required result |
| --- | --- |
| Anonymous GET, mounted and direct items endpoints | 401, `Unauthorized` |
| Real UserID 1 login, no active CMS grant | 403, `Editorial access required`; no editor CSRF token |
| Unknown CMS route | Existing 404 unknown-endpoint behavior |
| Unrelated public, login and existing API routes | Baseline behavior preserved |

The direct listing URL is `/api/endpoints/content/items.php`. A known endpoint
still returning `Content module unavailable` means the flag did not reach PHP;
stop before the grant. A 503 means a runtime/schema/storage check failed; inspect
private server logs without publishing them and stop. Any unexpected authenticated
200 before the grant requires private permission verification before proceeding.

Every CMS response must have one `Cache-Control: private, no-store`, one
`Pragma: no-cache`, and the existing expired Expires header, without a public cache
policy or Cloudflare HIT/Age evidence. Cache directive order is immaterial.
Check both mounted and direct URLs; do not rely on status alone. Preserve normal
CORS/security headers and verify the authenticated response in a separate browser
context, not through a shared or cached response.

Use HTTPS. Inspect cookie attributes without copying cookie values:
`session_id` and any generated `PHPSESSID` must have the expected Secure, HttpOnly
and SameSite behavior. The website session validator normally refreshes expiry
and last activity in the session table. These are content-read checks, not a
promise of zero session writes. No valid mutation POST is part of acceptance.

If accepted, exercise the reviewed disable/re-enable control before the grant:
known endpoints return disabled 404 while off and anonymous 401 when on again.
Each production config change still requires its explicit operational approval.
If a failure occurs, disable first; do not proceed to bootstrap as a workaround.

## Gate 3: separate manual administrator bootstrap

No schema migration rerun is needed. The existing guarded proposal remains in the
maintainer's original checkout under ignored
`analysis/cms-foundation/hosting/editorial-bootstrap-proposal.sql`; it is not in
the release or this PR. Its execution guard stays `0` during preparation.

Review the whole proposal and current schema again before manual execution:
correct database `2169291_shamamsa`, actual UserID 1 identity, no existing grant,
transactional account/grant/audit tables, schema version 1, a current recoverable
backup and the attributed reason. Obtain separate SQL review/permission approval;
an agent must never execute production SQL. The maintainer runs the approved
batch in one connection using a client that stops on the first error.

Expected impact is exactly one administrator grant for UserID 1 plus one
`role_change` audit in the same transaction. Existing grants are never overwritten.
Only a verified 1/1 grant/audit result counts as applied. A no-op or error requires
review rather than blind retries. On an error, roll back the same connection and
stop. Preserve grant/audit history after commit; a later permission deactivation
requires its own attributed review.

## Gate 4: authenticated acceptance and phase exit

After the separately approved manual bootstrap, the real UserID 1 session should
receive 200 with `role: administrator` from listing, the actual item list and a
scoped CSRF token. An empty list is expected only if no CMS content exists. Check
the token's presence without recording its value. Anonymous access must remain
401 and private headers/cookie behavior must remain correct on both URL forms.

Do not create drafts, submit, approve, publish, restore, revoke sessions or grants,
run delivery, or switch public readers during this acceptance. Mutation and race
coverage already belongs to the isolated local tests; any later hosted write test
needs a specific approved scope. Do not fabricate a production account for role
coverage. Shared-hymn withdrawal must never disable dependent lesson bodies without
the user's explicit approval for those lessons.

Record the deployed commit/run, safe response summaries, manual bootstrap outcome,
cookie-attribute checks, baseline comparison and recovery-control results in the
[design record](content-management-design.md). Mark missing hosted evidence as
pending rather than inferring it from local tests. Close Phase 2 only after the
foundation acceptance is reviewed; then plan Phase 3 article/hymn editing and
preview while legacy public ownership remains intact.

## Failure recovery

For an enablement failure, restore the reviewed flag value `0` first. If the
configuration itself causes an Apache error, restore the exact prior reviewed
configuration. The existing Roll back production workflow can target disabled run
`40732063768` while its retained artifacts remain available; verify that selection
and its scope before dispatch. See the [CI/CD runbook](ci-cd-runbook.md).
A whole-release rollback can also restore other application files, so it is broader
than changing the flag and must be assessed against intervening deployments.

Retain all additive CMS data and audit history. Do not reset the database, rerun
installation, delete grants/audits, revoke unrelated sessions or alter public
content as automatic recovery. No production rollback or disable/re-enable action
has been performed by preparing this runbook.
