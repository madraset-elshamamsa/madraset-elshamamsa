# Phase 3 CMS handoff

> Last updated: 2026-10-31 | Status: Recovery adapter and manual release gate implemented locally; uncommitted, not deployed; Phase 3 hosted validation pending

This handoff records the unmerged Phase 3 implementation and later local recovery
preparation. Merged PR #188 was docs-only; the readiness branch now also contains
the approved local recovery adapter. Neither adds the editor, preview or schema
amendment to main. Reconciliation links remain pinned to the retained Phase 3
implementation because that document is absent from main.

## Local manual release gate after further approval — 2026-10-31

Following a separate `ARCHITECTURE_APPROVED`, the readiness branch now locally
makes main pushes build-only and adds manual plan preparation/promotion. Both
release and rollback require an exact reviewed plan hash and successful
preparation run. Trusted build provenance, artifact IDs/ZIP digests, automation
revision, destination fingerprint, actual marker and full R2/SFTP payload/delta
are bound and reverified before uploads. No direct target/run-ID deployment
path remains in these current local entry points. Build-only runs do not count
as prior-deployment evidence; later records bind source attempts and artifacts.

The new `release.yml`, `prepare-release-plan.mjs` and `verify-release-plan.mjs`
join updates to the three deployment workflows, existing workflow regression
test and three operational documents. They build on the recovery adapter, not
the unmerged editor/application branch. All changes remain local/uncommitted;
new fixtures are ignored. Ten gate controls and eleven existing Node tests
passed on Windows Node 24.21.0; YAML entry-point/order checks passed. Independent
review found no actionable code/workflow issues. Linux Node, Node 22 CI, complete
release build and hosted execution remain unverified.

No commit, push, merge, workflow dispatch, hosted connection, production setting,
DB/SQL operation, import or publication occurred. The primary checkout and old
evidence remain preserved. The handbook already selects the CI/CD source runbook;
its status must remain local/undeployed when assembled. Do not edit generated
imports or overwrite the unrelated primary checkout for preview synchronization.

The next readiness decisions concern review/integration, Node 22 CI, legacy
workflow/environment protections and separately approved hosted preparation.
Historical workflow reruns retain old definitions and are not retroactively
controlled by this new gate. Same-marker partial writes still need host-state
reconciliation; a fresh complete recovery point, host-only overrides and recovery
ownership remain requirements. No production or Phase 4 authorization follows
from this implementation. See the [CI/CD runbook](ci-cd-runbook.md#local-manual-release-gate--not-deployed)
and [hosted runbook](cms-hosted-access-runbook.md#local-exact-artifact-release-gate--2026-10-31).

## Earlier local recovery adapter after architecture approval — 2026-10-31

Following `ARCHITECTURE_APPROVED`, branch `codex/cms-phase3-readiness` now contains
the local adapter, reusable workflow wiring and exact retained Phase 3 root-test
packaging/validation/delta exclusions, plus these two updated documents. The seven
tracked changes remain uncommitted. No editor/application files, other workflows,
SQL, production configuration or accepted candidate sources changed.

The workflow retains `release/original-site` and the paired `release/build`, then
prepares separate `release/site` before any upload. Root-test omission requires
both exact recovery commit `201ac9ff9c4764f14ef8bd7e86360cc287ba3390` and reviewed
paired inventory `b8d8d8ef5677e160d1010dab31fdfb7d93ab4198a7e0e8ba6f6be617399a8175`.
Other test-bearing releases or altered inventories fail. Normal releases keep
strict validation; historical `.htaccess` reconstruction writes only to the
derived output, with the existing bounded ancestry rule and exact Git bytes.

The actual retained pair passed, omitting exactly 29 root test files; the output
matches the independent candidate and originals remain unchanged. Changed-test,
extra-file, changed-build and different-target controls failed before copying.
Ten ignored adapter controls and all eleven existing Node deployment tests passed
on Windows Node 24.21.0. Five existing shell regressions passed under Git Bash
using local stubs; the sixth real-rsync packaging regression, an additional
root-test control and Bash syntax passed under WSL Linux. Synthetic delta controls
and workflow YAML/order checks passed. Independent read-only review found no
actionable issues in the five implementation/workflow files. New checks remain
ignored under the readiness worktree's `recovery-compatibility/` packet.

WSL Node 12.22.9 is unsupported for these Node checks; Linux Node execution,
Node 22 CI, full release build and hosted runtime remain unverified. No acceptance
suite or used fixture was replayed, and no application/fixture service, commit, push, merge, workflow
dispatch, production connection, SQL, import or publication occurred. The primary
checkout, old implementation worktree and evidence remain preserved.

At that checkpoint the local package incompatibility was addressed, while
production recovery remained unproven. The next scope was the exact-artifact
release gate, now implemented locally above. Keep same-marker partial-write reconciliation, fresh complete backup,
host-only inventory, actual marker and recovery ownership as release gates.
At that checkpoint, merging the adapter alone would have triggered production.
The complete later local gate makes main pushes build-only; review/integration
and production actions remain separate approvals. Phase 3 remains open; Phase 4
and the completion handoff/new chat remain later decisions. See the
[hosted runbook](cms-hosted-access-runbook.md#earlier-local-recovery-adapter-implementation--2026-10-31)
for the exact adapter contract, verification and remaining limits.

## Earlier local recovery preparation after PR #188 — 2026-10-31

Following `PLAN_APPROVED`, an isolated readiness worktree was created at
`.worktrees/cms-phase3-readiness` on `codex/cms-phase3-readiness`, based on merged
docs-only main `a59f4fcf54e63a4f902978adbe8b5acbb72b4529`. At that checkpoint only
this handoff and the hosted runbook were tracked edits. The primary checkout's unrelated changes
and old Phase 3 worktree/evidence remain preserved; no used fixture or acceptance
suite was restarted/replayed. The implementation remains unmerged at
`eaab76ec3ee6df6d37ce4852bc36fc3c7fffe3c4`.

The ignored `analysis/cms-phase-3/recovery-compatibility/` packet in the readiness
worktree contains a labelled derivative of the previously downloaded known-good
run `40916830550` artifacts (`201ac9ff9c4764f14ef8bd7e86360cc287ba3390`). It
omits only 29 root `site/tests/` files (190,704 bytes). The candidate contains
1,228 site files plus eight unchanged build files, totaling 10,585,674 bytes.
Every retained file matches its original path/size/hash, paired manifests match,
and before/after original inventories match. The strict validators pinned to
the retained Phase 3 commit accept the candidate without `.htaccess`
reconstruction and validate seven Vite references; the original still fails
the root-test rule. Candidate inventory SHA-256:
`2478fda1d1dd14bd2b65c5f040c884f140c99cc18de0568076069f36450b2433`.
The packet has full provenance/inventories and a read-only `--verify` mode.

At this candidate-only checkpoint, the evidence did not provide a usable
production recovery route: the rollback workflow still downloaded the incompatible
original and could not consume this derivative. No artifact was republished,
validator relaxed, or workflow/application/configuration or SQL changed at that
checkpoint. No hosted connection,
fresh backup/export, deployment, import or publication occurred. Source run
identity comes from retained evidence; artifact retention/ZIP digests, remote
head, hosted marker and environment settings were not freshly verified here.

The [hosted runbook](cms-hosted-access-runbook.md#recovery-decision-and-release-preparation-gates)
distinguished marker-advanced recovery from partial writes with an unchanged
marker. At that checkpoint the next plan needed to choose the recovery adapter
and any exact-artifact gate, with `ARCHITECTURE_APPROVED` before implementation.
The later approved local adapter above supersedes that adapter-planning step;
the release gate was outstanding then and is now implemented locally above.
Fresh complete backup, host-only override capture and recovery
ownership remain deployment gates. Deployment and hosted account/check effects
need separate approval; no production draft may be invented for an empty list.
Phase 3 remains open for hosted acceptance and recorded device/provider/consumer
limits or explicit maintainer deferrals. Phase 4 and the phase-completion
new-chat handoff have not begun.

## CI closeout and next scope — 2026-10-31

The reviewed implementation is retained on branch
`codex/cms-phase3-ci-validation-542d`, commit
`eaab76ec3ee6df6d37ce4852bc36fc3c7fffe3c4`. The maintainer closed
[draft PR #187](https://github.com/madraset-elshamamsa/madraset-elshamamsa/pull/187)
without merging. Read-only GitHub verification confirmed `CLOSED`, no merge time
and no auto-merge request. Keep the branch and ignored local evidence; closing
the PR did not deploy the implementation or complete hosted acceptance.

[CI run 41118922237](https://github.com/madraset-elshamamsa/madraset-elshamamsa/actions/runs/41118922237)
completed successfully for that head commit. Classification, frontend build and
manifest validation, deployment script tests and PHP syntax lint passed. Ask Zico,
Python and Docker jobs were skipped by changed-file classification. The Linux
deployment job ran its existing Node tests, shell tests and Bash syntax checks;
this does not establish execution of a complete production release or hosted CMS.

The run retained only `vite-build-pr-187`, observed unexpired on October 31,
with artifact digest
`sha256:9936d8f18298bde6601ec086408116baa4553efdb511a2144bf6697a65cd7b08`.
This is GitHub artifact metadata, not a per-file inventory or a verified download.
The PR workflow retains it for 14 days and creates no site-release artifact. Do
not substitute it or the earlier Windows snapshot for the production workflow's
paired, commit-named release artifacts. A later merge may have a different SHA
and must be reviewed and identified separately.

At that closeout, the approved next preparation was documentation only:
reconcile this closeout and
the [hosted release/rollback plan](cms-hosted-access-runbook.md#phase-3-release-preparation-and-hosted-validation-plan).
No merge, deployment, upload, hosted connection, SQL, content import or publishing
was authorized by that preparation. The later local recovery preparation is
recorded above. At that closeout the site/CI merge would have triggered production
deployment. The later local release gate makes matching main pushes build-only;
its integration and any actual production action still need separate approval.

### Phase boundary and new-chat handoff

Phase 3 remains open for hosted integration and the explicitly recorded device,
provider and source/consumer limits below. Before calling it complete, record the
outcome of each remaining check or the maintainer's explicit decision to defer
it; distinguish empty-host shell/error checks from actual saved-revision proof.
Deployment alone does not import or publish either accepted pilot.

The maintainer requested a new chat at each completed phase. At Phase 3 closeout,
prepare a concise handoff with the actual released commit/run and hosted evidence
(or explicit undeployed/deferred status), accepted source hashes, remaining
limits, backup/recovery ownership and Phase 4's bounded proposed scope. Link this
record, the hosted runbook and content-management design. Carry no credentials,
cookies or private exports into the chat. Create the new chat after the phase
completion decision and handoff are ready; none was created in this preparation.
Phase 4 delivery and Phase 5 public switching remain separate scopes requiring
their own plans and approvals.

Earlier preparation entries below are historical. Their uncommitted/baseline and
CI-pending statements describe those checkpoints, not the current branch state.

## Local release-readiness package — 2026-10-30

The maintainer approved local package preparation with `PLAN_APPROVED`. During
inspection, the current CI package rule was found to include website source tests.
Two explicit `ARCHITECTURE_APPROVED` replies expanded the scope narrowly: exclude
root `tests/` in `scripts/ci/prepare-site-release.sh`, reject it in
`validate-site-release.mjs`, then align `prepare-site-delta.mjs` so test changes,
renames and deletions cannot request absent package files. Existing tests remain
unchanged. No workflow, hosting config, production or deployment changed in this
preparation step. The exclusion does not establish or remove existing host files.

The ignored `analysis/cms-phase-3/release-readiness/` packet contains the local
packager, README, full path/size/hash inventory, `site/` and separate `build/`.
There are 1,236 site files, 11 build files and 10,652,658 total bytes. Only the
manifest lives in `site/build/`; immutable bundles are separate, as in deployment.
Inventory SHA-256:
`30cbb2ed59893637c8f9f5d5f63bb87c8d3bd08a258931f7f524006f96eb88ad`.
Required Phase 3 files/root `.htaccess` are present; candidates, verification cases,
source tests, sessions, backups, SQL and secrets are excluded by path/guard checks.

The actual site/Vite validators passed with ten manifest references. Eighteen
filter controls, validator valid/rejection controls and input-addition/removal
controls passed. All six existing Node delta/workflow tests passed; a separate
temporary synthetic Git fixture confirmed test add/modify/rename/delete produce
neither test uploads nor deletions while ordinary source/manifest uploads remain.
Only temporary fixture Git was changed; workspace Git was not committed/branched.
Git Bash syntax passed after the sandbox blocked its runtime initialization.
Read-only review found no remaining blocker. Inventory history explicitly retains
earlier preparation identities and reviewer refinements without changing payload
bytes. `--verify` re-enumerates eligible inputs and checks source/package hashes.

This remains a Windows Node translation of pinned rsync rules, not a Linux rsync
parity run, CI job, exact release commit or observed deployed marker/delta. The
worktree remains uncommitted at baseline `c0e6be9`; do not label that baseline as
the commit containing Phase 3. Revalidate the future exact reviewed commit and its
retained Linux CI artifacts. The [hosted plan](cms-hosted-access-runbook.md#phase-3-release-preparation-and-hosted-validation-plan)
requires fresh complete backup/host-only override capture and separate deployment
authorization, then bounded GET-only checks. An empty hosted listing does not
authorize creating a draft merely to test previews. No upload, deployment, import,
publication, delivery, new grant or database connection occurred in this step.

## Staged pilot source acceptance — 2026-10-30

The maintainer selected “Accept both staged pilot sources” for article 47 and hymn
40, including documented author/recording credits, aligned languages, approved
Coptic and correction, usage/reflection placement and media URLs. The accepted
candidate file SHA-256 values are:

- Article 47: `8ac8c8f545a7f018ab846693bcf87623cc20a0529b89afc95d8e44c444e7e96a`.
- Hymn 40: `92368f8dbd172da359f6b634b6904ce6873cfe7b697c2f40bb68ba2364021c58`.

This closes the complete staged-source decision requested after the recorded local
checks; it supersedes earlier pending human-source acceptance statements below.
It does not establish complete current production DB inventory, physical-device
typography, desktop YouTube control behavior or hosted runtime/login/cache proof.
The question explicitly excluded deployment, production import and publishing;
none of those actions is authorized by accepting the sources. No candidate bytes,
application behavior or stored data changed when recording this decision.

## Private preview media verification — 2026-10-30

Final read-only review of the complete uncommitted Phase 3 implementation found
no remaining substantive code blocker. It checked shared authentication/private
headers, schema/escaping, version conflicts/upgrades, editor/preview behavior,
private lazy assets and legacy-preserving adapters. This is code review, not
hosted acceptance or human source approval. No merge, commit or deployment occurred.

Read-only checks exercised the actual PHP private preview templates with a memory
repository and locally fulfilled website-origin document/build requests. Candidate
HTML stayed local; only the public media/provider resources were requested. No
database, deployed preview, website API, session or production write was involved.

- Hymn: no audio request before Play. The real recording returned HTTP 206 and
  advanced to 1.014772 seconds of 28.408163, readyState 4, paused false, no media
  error. Its request had no Referer header, matching the private page's
  `no-referrer` policy. Playback was paused before browser shutdown.
- Article: no iframe/provider request before click-to-load. At 390x844, the real
  YouTube player advanced to 1.103458 seconds of 1406.781, readyState 4, paused
  false, no media error. The iframe was 334x250.5 and sent only
  `https://madraset-elshamamsa.com/` as Referer under its `origin` policy. The page
  remained `no-referrer`; private item/revision selectors were not sent. Playback
  was paused and the browser stopped. The player was Arabic; its observed Arabic
  Play control was used after the initial English selector did not match.

These were bounded in-memory checks with no new test files or media downloads.
The article provider's desktop control click was not verified: the 1280x720 test
reported its control outside the viewport, whereas the supported mobile viewport
played. Four-theme/viewport layout checks remain separate evidence. Do not infer
all-device playback, download-handler behavior, hosted authentication/cache/CSP,
subjective recording review or physical-device typography from these results.
They supersede the earlier private-media-unverified statements below within these
specific limits. Final complete-source acceptance is still a human gate.

## Private preview presentation pass — 2026-10-30

After `PLAN_APPROVED`, provenance moved into a closed native disclosure in the
private preview. Full source bytes remain escaped, inspectable and keyboard
accessible. Ordinary metadata and teaching content remain visible; stored
documents, source hashes and canonical text were not rewritten.

The private preview module now loads a small scoped stylesheet using the existing,
unchanged FreeSerifAvvaShenouda and Noto Sans Coptic eLearning assets. Only actual
Unicode Coptic inside the private preview receives the font class; legacy encoded
text and content outside that surface remain unchanged. MDB still owns all layout,
colors and spacing; the documented CSS exception supplies only script-specific
font faces/family. No new font binary, library dependency or public CSS was added.

PHP lint, Vite build, v1/v2 renderer/adapter regression, static safety and both
offline pilot round trips passed. Refreshed visual checks passed four 390/1440
light/dark views, all language toggles, disclosure keyboard controls, exact source/
Coptic bytes, and legacy/outside-scope isolation. The font CDN rejects localhost
through its existing CORS policy. Checks therefore locally fulfill the preview
document/build assets at the website origin; candidate HTML never reaches the
website. Both real public font responses returned 200 and their SHA-256 values
matched the existing source filenames. This proves website-origin font loading,
not a hosted editor deployment or physical-device typography acceptance.

The normal public hymn browser was also tested: audio advanced to 8.833896 seconds
of 28.408163 with readyState 4 and no media error, then was paused and the tab
closed. Direct HEAD 403 is not evidence of normal-browser playback failure.
This does not establish private-preview playback/referrer behavior, download
handler behavior or the article's live YouTube playback. The earlier local DB
result remains unchanged and was not replayed for this presentation-only step.
Read-only code review found no blocker. No database or production changes occurred.

### Remaining acceptance boundaries

| Area | Current evidence / remaining boundary |
| --- | --- |
| Identity and source | Article 47 and hymn 40 retain website IDs/URLs; both exact staged sources are accepted above. This is not a fresh production DB completeness assertion |
| Private workflow | Both real local session/API/PDO suites passed; presentation changes add no authentication or storage behavior |
| Fonts/media | Known font bytes, private hymn audio and mobile article provider playback verified within the bounded locally fulfilled template checks above; desktop provider control, physical devices and download behavior remain unverified |
| Public compatibility | Legacy body/outline source remains intact; private pages do not activate public readers or statistics. Hymn legacy fragment aliases and full personal-state/lesson consumer behavior belong to a later approved public-switch check |
| Hosted integration | Real AwardSpace login/cookies, PHP/MySQL runtime differences and Apache/Cloudflare cache/CSP still need separately approved hosted validation |
| Release boundary | No production import, deployment, publishing/delivery runner or public switch is authorized by these checks |

## Authorized local hymn execution — 2026-10-30

After reviewing the prepared runner and its bounded effects, the maintainer replied
“Yes, lets do it” to explicit local backup/restart/run/shutdown. This separately
authorized the retained local fixture, not production access, publishing or delivery.
The stopped fixture was copied to ignored
`analysis/cms-phase-3/db-acceptance/runtime/pre-hymn-backup-20261030/`.
All 201 files (211,839,647 bytes) were hash-verified. Sandbox CIM inspection was
denied; stopped-process inspection was repeated outside the sandbox with errors
treated as failures, then source/backup hashes were reverified before restart.

Only the owned MySQL 8.4.3 launcher/child was restarted. Executable, ancestry,
config hash/arguments and actual server port 13363/datadir/schema were verified.
The existing reviewed setup SQL was not replayed. Real PDO then enforced the exact
retained baseline before the two session writes and hymn workflow operations.
All six groups passed:

- Anonymous private access and real CSRF rejection.
- Full hymn candidate draft persistence and exact read-back.
- Actual editor Coptic input/change/restore and faithful second saved revision.
- Exact saved-revision private preview, all three language toggles, alignment,
  nested Scripture and recording URL.
- Editor submission and separate-publisher approval; editor approval denied.
- Earlier accounts/grants/marker/article/items/revisions/audits/original sessions
  unchanged by digest, and zero publication/delivery.

Final totals: five accounts, seven sessions, four editorial rows (one inactive),
three items, eight revisions, twenty audits and one schema marker. Published
pointers, publication events and delivery work remain zero. The third item is the
local hymn pilot; the prior two items and original article result remain unchanged.
The candidate remains
`92368f8dbd172da359f6b634b6904ce6873cfe7b697c2f40bb68ba2364021c58`.

Sanitized evidence is retained in ignored `runtime/hymn-result.json`, including
tool/candidate hashes, prior-preservation checks, counts, backup manifest and lifecycle.
PHP/browser exited; the exact owned MySQL instance was gracefully shut down through
its unique shared-memory transport after process/config verification. No owned
MySQL process or PID remains. Data, logs and pre-hymn backup were retained; no
cleanup SQL or reset ran. **Do not replay either suite or setup on this used fixture.**

This proves local real-session/API/PDO hymn round trips under PHP 8.3.30/MySQL 8.4.3,
not password login, hosted PHP 8.4.27/MySQL 8.0.32, Apache/Cloudflare behavior,
playback, legacy-anchor aliases or complete source/consumer compatibility. Font
fallback and final human typography/source/media acceptance remain open. No public
reader, dependent lesson or production data changed. Earlier preparation checkpoints
below are historical and are superseded by this execution result where applicable.

## Hymn visual checks and prepared DB acceptance — 2026-10-30

Approved visual verification completed through the actual PHP preview template
with a read-only memory repository and built MDB assets. Four ignored captures at
390/1440 pixels in light/dark themes were inspected. No horizontal page overflow or
JavaScript exception was detected; the illustration loaded and all three language
toggles passed. Coptic is visible through font fallback; concrete font identity and
cross-device typography acceptance remain open. Provenance is long on mobile but
wraps. This is not authenticated or DB-backed preview evidence. Audio was not
played; direct HEAD returned 403 and does not determine browser playback behavior.

Ignored `analysis/cms-phase-3/db-acceptance/hymn-acceptance.mjs` and `hymn-helper.php`
are prepared only. Syntax, offline input/path checks and missing-acknowledgement
refusal passed; reviewer findings about Save enablement and the actual API response
URL were fixed and re-reviewed before any writes. The
[conditional execution review](https://github.com/madraset-elshamamsa/madraset-elshamamsa/blob/eaab76ec3ee6df6d37ce4852bc36fc3c7fffe3c4/docs/Platform/cms-phase-3-reconciliation.md#conditional-local-execution-review)
records exact target, required baseline, bounded mutation counts and recovery.
Future authorized execution would add two local sessions, one hymn item, two
revisions and four audits, preserving the entire prior fixture by digest and
keeping publication/delivery zero. It must not replay setup or the article suite.
No DB connection, MySQL start, session creation or hymn import occurred during
preparation. Obtain separate explicit local execution authorization; retain a backup
of the stopped fixture and the earlier article evidence before writes.

## Offline hymn candidate checkpoint — 2026-10-30

After `PLAN_APPROVED`, the ignored `analysis/cms-phase-3/hymn-40.candidate.json`
was prepared using the existing v2 contract. Its SHA-256 is
`92368f8dbd172da359f6b634b6904ce6873cfe7b697c2f40bb68ba2364021c58`.
The [reconciliation](https://github.com/madraset-elshamamsa/madraset-elshamamsa/blob/eaab76ec3ee6df6d37ce4852bc36fc3c7fffe3c4/docs/Platform/cms-phase-3-reconciliation.md#offline-hymn-candidate-checkpoint--2026-10-30)
records the ten-block mapping, source provenance and remaining compatibility gaps.
Actual PHP schema/renderer checks passed for approved Coptic, unchanged Arabic/
pronunciation, the approved reflection correction, performance note, five usage
entries, four reflection bullets, nested Scripture and observed recording links.
Eight negative mutations were caught. Rendered HTML and a machine-readable report
are ignored alongside the preparation/check tools; no generated checks are release
inputs. This is offline evidence, not authenticated hymn save/preview or final
visual/source acceptance. Playback, download-handler behavior, complete source
inventory and public legacy-anchor/consumer compatibility remain unproven.
No database, application, schema, sibling source or public reader changed.

## Hymn source review checkpoint — 2026-10-30

The maintainer authorized preparation of a Unicode transcription from the existing
legacy text, retaining the original encoding/text and keeping the result unapproved.
`PLAN_APPROVED` then authorized an ignored review package and documentation updates.
The package is `analysis/cms-phase-3/hymn-40-review.md`; its evidence and open
decisions are recorded in the [reconciliation](https://github.com/madraset-elshamamsa/madraset-elshamamsa/blob/eaab76ec3ee6df6d37ce4852bc36fc3c7fffe3c4/docs/Platform/cms-phase-3-reconciliation.md#review-package-checkpoint--2026-10-30).
It contains aligned Arabic/pronunciation, original Coptic encoding, mechanical
Unicode output, source hashes, usage, the missing MDX performance note and unchanged
reflection/Scripture. It is not an importable CMS candidate; the subsequent content decisions are below.

After package review, the maintainer replied “Approved” to the exact Unicode
transcription (including its existing `Ⲡ⳪` and combining marks) and the correction
`الملك المسيج` to `الملك المسيح`. See the durable
[approval record](https://github.com/madraset-elshamamsa/madraset-elshamamsa/blob/eaab76ec3ee6df6d37ce4852bc36fc3c7fffe3c4/docs/Platform/cms-phase-3-reconciliation.md#maintainer-content-approval--2026-10-30).
Original text/encoding remains provenance. Independent legacy font/glyph equivalence
has not been established; these decisions do not imply complete source acceptance. Exporter `Authors` means recording credit here,
not established authorship. The public-page evidence is cached (labelled crawled
two months ago); direct anonymous HTML retrieval returned HTTP 403. Exact current
media URLs, source completeness, optional languages and image semantics are open.
No application, sibling source, schema or database changed in this review step.
Full Phase 3 source acceptance remains pending; no public switch is authorized.

### Current public browser evidence — 2026-10-30

A subsequent anonymous browser navigation loaded the current hymn page. Its DOM
confirms one matching Arabic/pronunciation/legacy-Coptic row and the performance
note. Recording source is
`https://assets.madraset-elshamamsa.com/audio/al7an/OsanaAnagil?t=.mp3`
with MIME `audio/mpeg`, credit `المعلم عماد معلم كنيسة السيدة العذراء بالدقي`,
a local download-handler link and
[SoundCloud](https://soundcloud.com/shamamsa-mef/osanaanagil).
There is one audio element and no iframe in the recording section. Audio playback,
SoundCloud playback and download-handler behavior were not tested.

The loaded about illustration is
`https://assets.madraset-elshamamsa.com/images/Sha3anin.jpg` (natural width 300,
existing alt empty). The source template also uses the image for social preview.
The reflection has four list items, with the Scripture quote and reference nested
inside the first. Coptic computed font family is `CopticFont`; font-file identity
and independent glyph equivalence remain unproven. This current public DOM evidence
supplements the earlier cached-page/403 checkpoint; no production DB completeness
or independent audio availability is inferred. Details remain in the ignored review
package. No login, playback action or production write was performed.

## Authorized local execution — 2026-10-30

After preparation, the maintainer explicitly requested executing the SQL locally
and selected running the local setup plus acceptance suite. This was a bounded
exception authorizing those local operations, not standing SQL/production access.
The exact proposal (`840a24f1a32da8b7653d13077f88a76a2f9e2139b613dd21a0a159f3ecdd1537`)
ran once on the new owned instance after direct version/port/datadir and absent
schema/principal checks. It created the expected nine tables and fourteen initial
application rows. No production export or historical recovery data was imported.

Windows MySQL uses a launcher/child process family. Both executables, config
arguments, PID file and ancestry were verified. TCP root access was refused before
setup SQL, so root setup/shutdown used unique local shared memory `CMS_PHASE3_542D`.
The root account and grant checks were not changed. Application tests used TCP
127.0.0.1:13363; the actual PDO helper verified database/port/datadir/version before
writes. OS listener enumeration hid that server, so preflight additionally checks
the owned process family and exact configuration hash rather than trusting a
missing listener entry or substituting a different target.

The initial suite passed access, CSRF and full article draft persistence. Its next
assertion raced the asynchronous editor fetch. Read-only diagnosis confirmed the
actual editor/preview worked; the test now waits for the loaded title. A guarded
resume required the original candidate fingerprint, item version 1, draft author
and status, one revision, five live sessions, four active grants, five audits and
zero publication/delivery. It reused sessions and did not reset, delete or replay
setup/creation. All nine acceptance groups then passed:

- Anonymous/ungranted access and private headers; real CSRF rejection.
- Full candidate save/read-back through actual sessions/API/PDO.
- Actual editor and exact saved-revision preview with eighteen preserved anchors.
- Stale-save conflict retaining the browser's unsaved edits.
- Restore as a new attributed draft, editor denial and separate-publisher approval.
- Publisher self-review denial and attributed administrator override.
- V1 readability, read-only upgrade preparation and cross-item revision rejection.
- Real fixture grant/session revocation denying subsequent requests.
- Zero activated/publication/delivery state; no external consumer or public switch.

Final local counts: five accounts, five sessions, four editorial rows (the revocation
fixture inactive), two items, six revisions, sixteen audits and one schema marker;
publication events/work and published pointers are zero. The two items are the
staged article and an explicitly synthetic v1 compatibility check. Some temporary
revisions carry local test-title edits; none is accepted or published teaching text.

Evidence remains ignored under `analysis/cms-phase-3/db-acceptance/runtime/`,
including sanitized `result.json`, exact proposal/candidate/config/runner hashes,
initial setup output and owned-server identity. The result explicitly records
`resume-after-initial-draft`. PHP/browser processes were closed and the verified
MySQL instance was gracefully shut down; data/logs were retained without cleanup
SQL. Do not replay the setup or fresh suite against this used fixture.

Limits remain: MySQL 8.4.3 / PHP 8.3.30 differs from production 8.0.32 / 8.4.27;
minimal synthetic accounts do not establish password login or production cookie
issuance; loopback PHP does not establish hosted Apache/Cloudflare or whole legacy
page behavior. Third-party playback was not requested. Human article acceptance,
reviewed hymn/Coptic/media source and the later deployment/publication gates remain.

### Hosted mis-target report

Before local execution, the maintainer reported submitting the proposal to
AwardSpace phpMyAdmin and receiving 1044 on its first CREATE DATABASE, then
confirmed no later successful statement was shown. The denied CREATE did not
create that database. This is maintainer-reported evidence, not independent
hosted-state inspection. The agent performed no hosted SQL, grant, cleanup or
database creation and did not retry there. The proposal remains local-only.

## Database acceptance preparation — 2026-10-30

The maintainer supplied `PLAN_APPROVED` and `SQL_APPROVED` for preparation/review
only. Six ignored files now live under `analysis/cms-phase-3/db-acceptance/`:
`README.md`, `setup-proposal.sql`, `mysql.ini`, `preflight.ps1`, `http-router.php`
and `acceptance.mjs`. The README is the concrete manual setup and SQL-review
handoff; these local artifacts are not contributor/CI prerequisites or release
inputs. No application file or production SQL proposal was changed in this step.

The reviewed proposal has 29 statements. On the exact new disposable instance it
would create schema `cms_phase3_article_542d`, nine InnoDB tables, fourteen initial
application rows and one new MySQL principal limited to SELECT/INSERT/UPDATE on
that schema. Five accounts, four grants and four attributed fixture audits are
synthetic; the marker contributes the remaining row. Sessions/content/revisions/
events/work start empty. The seven CMS definitions and marker match the foundation
proposal verbatim. No ALTER, DROP, DELETE, TRUNCATE, root-account change or global
permission grant is proposed. DDL and CREATE USER/GRANT are HIGH risk on the wrong
server and do not roll back with the later seed transaction.

Target: a dedicated `runtime/mysql-data` directory, loopback MySQL port 13363 and
PHP port 18763. The installed binaries report MySQL 8.4.3 and PHP 8.3.30, compared
with production MySQL 8.0.32 / PHP 8.4.27. The fixture's BasicInfo table is a minimal
synthetic account contract, not production login schema. Future sessions would be
issued/validated by the real SessionManager; localhost cookie injection would not
prove password login or the website-domain cookie issuer. Static browser bundles
are mirrored locally; auth/save/API/repository responses are not mocked.

The runner is inert by default. A future explicit `--run-local` plus setup
acknowledgement checks exact schema/port/datadir/version and fresh counts before
fixture writes. It then exercises candidate save/read-back, private editor/preview,
stale edits, review separation, administrator override, restored drafts, v1
readability and grant/session revocation. It never calls publish and checks for
zero publication pointers/events/delivery rows. Only its own HTTP/browser processes
are stopped; existing MySQL/data are not removed or reset automatically.

Preparation verification passed: Node/PHP syntax, PowerShell AST parsing, offline
self-check, read-only host preflight, exact SQL/config hashes, unchanged legacy
reader source branches, and negative missing-ack/changed-file refusal checks.
The local signed-file policy prevents running unsigned PowerShell files; no
policy was changed. Equivalent Node preflight modes use only built-in listener
inspection and binary version checks, without loading an unsigned script file.
Independent full SQL/harness review found no blocking issue; the suggested config
directory/hash hardening was implemented.

**At preparation, no database initialization, connection, SQL execution, server
startup, session creation or real acceptance run had occurred.** Static review
alone did not establish SQL syntax/runtime behavior. The separately authorized
local execution above supersedes that pending state within its recorded limits;
neither preparation nor local execution authorizes production actions.

## Article staging checkpoint — 2026-10-30

The maintainer approved the bounded offline candidate plan with `PLAN_APPROVED`.
The ignored article-47 candidate passed the actual PHP schema/renderer round trip:
75 blocks, 18 heading anchors, 28 rich callouts, 105 lists, verse links, separators,
blockquotes, meaningful Unicode, per-character emphasis and metadata/provenance.
Preparation is deterministic and six deliberate content/metadata corruptions were
rejected. The [reconciliation record](https://github.com/madraset-elshamamsa/madraset-elshamamsa/blob/eaab76ec3ee6df6d37ce4852bc36fc3c7fffe3c4/docs/Platform/cms-phase-3-reconciliation.md) documents
methods, source identity and limits. No application file changed in this step.

The candidate and five preparation/check/output files remain under ignored
`analysis/cms-phase-3/`, outside release inputs. The offline HTML is not an
authenticated site preview and must not be publicly served. No database was
started, connected to or written; no content was imported or published. Human
acceptance of the staged candidate and real database-backed workflow checks are
the next separate scope, not completed by this evidence.

### Isolated database acceptance prerequisites

1. Issue the exact file/operation plan and approval before creating test data.
   Any SQL proposal/review follows `SQL_APPROVED` and the repo's manual execution
   rule; do not infer execution permission from candidate or architecture approval.
2. Use a new disposable loopback-only instance/schema, with a unique owned data
   directory and schema name. Verify the resolved directory, host and port before
   any setup or cleanup; refuse a remote/shared target. Do not reuse production
   credentials, real accounts or the historical recovery package.
3. Prefer a MySQL 8.0 environment comparable to production 8.0.32. The installed
   Laragon binary found in readiness inspection is 8.4.3; its results cannot be
   called identical production-runtime evidence. The standard root Docker Compose
   DB mounts a full legacy dump for automatic import; do not start it as this
   isolated acceptance fixture without a separately reviewed isolated setup.
4. Review the seven-table foundation plus the minimum genuine website-account and
   session dependencies. Seed only attributed disposable identities/grants for
   editor, publisher, administrator and ungranted-account cases. Never replay the
   retired production bootstrap/audit repair or create/revoke a production grant.
5. Run the actual session, content API, PDO repository and private pages against
   that database. Do not replace accounts, repositories or save responses with
   mocks. Record only statuses/numeric fixture IDs and token presence, not secret
   values. Restrict access to loopback and keep logs/runtime artifacts ignored.
6. Stage the reviewed article through the normal CSRF/version-guarded draft save;
   verify complete read-back, history and private preview. Exercise a stale save
   retaining edits; review separation/explicit administrator override; restore to
   a new draft; revoked/ungranted access; and exact source/anchor/media round trips.
   Database activation/publish testing, if desired, must be explicitly included
   in that local scope and must not start a delivery runner or external consumer.
7. Recheck v1 revision readability and unaffected public-reader branches. Keep
   lesson progress, likes/favorites, shared hymn availability and legacy public
   editing ownership intact. No public pilot switch or hymn import belongs here.
8. Record fixture/runtime versions, checks and failures, then stop only owned
   services. Preserve evidence and delete no existing data/schema automatically.
   Full Phase 3 completion still requires reviewed hymn source/Coptic/media and
   explicit human acceptance; production writes require fresh complete backup
   and separately approved scope.

## V2 amendment checkpoint — 2026-10-30

The maintainer separately approved the exact v2 amendment in the
[reconciliation record](https://github.com/madraset-elshamamsa/madraset-elshamamsa/blob/eaab76ec3ee6df6d37ce4852bc36fc3c7fffe3c4/docs/Platform/cms-phase-3-reconciliation.md). It adds optional speaker,
summary, image and source-date metadata, extended keyword capacity, fixed emphasis,
rich note/alert blocks and click-to-load YouTube media. V1 remains supported and
immutable; reading never upgrades a revision. Explicit upgrade preparation is a
private read-only request on the preview controller, requires the selected editing
head and retains expected-version checks before the ordinary draft save. New
forms use v2. Database schema marker and tables are unchanged; no SQL was performed.

Local v1/v2, PHP/controller and mocked-API browser checks passed as detailed in
the reconciliation record. They do not establish new real-account/DB acceptance,
hosted propagation or provider playback. Review found a conflict between the
original no-referrer frame policy and YouTube's player identification requirement.
The maintainer explicitly approved an origin-only iframe referrer. That narrow
exception is implemented and browser-tested for the exact outgoing origin with
no private path/selectors; the rest of the page retains no-referrer. The video
response was intercepted locally, so actual provider playback remains unverified.
No pilot import, production write, deployment, public switch or delivery occurred.

## Phase 3 implementation checkpoint

The maintainer supplied `ARCHITECTURE_APPROVED` for the file-level article-first
editor/private saved-revision preview plan. The local slice introduces website-session
guarded `manage/content/` pages, a semantic renderer and lazy-loaded MDB forms. It
reuses the existing save/submit/approve/restore APIs, scoped CSRF and version guards.
The UI refreshes its scoped token before writes, retains unsaved edits after a
conflict, and has no Publish control. A preview targets an exact saved revision;
unsaved edits are labelled and are not sent to external services or browser storage.

The article body/outline and hymn text includes accept a document only from the
authenticated preview controller. Public readers keep their legacy branches; the
preview does not run CDN-body hydration, statistics, social actions or notifications.
No pilot was imported, schema extended, production data changed, or deployment made.
The [reconciliation record](https://github.com/madraset-elshamamsa/madraset-elshamamsa/blob/eaab76ec3ee6df6d37ce4852bc36fc3c7fffe3c4/docs/Platform/cms-phase-3-reconciliation.md) lists remaining source
and schema decisions. This technical slice does not close Phase 3.

Local verification passed PHP syntax/renderer checks, 20 real PHP disabled,
anonymous and method/header cases, five request-size/JSON/CSRF cases using an
isolated cached test identity with no DB connection, and Apache private-policy
checks for six CMS routes plus two excluded/public fixtures. The Vite build and
nine manifest references passed. Mocked API browser checks covered draft conflicts,
saves, retained marks, submit/approval, pre-write token refresh, aligned passage
movement and article/hymn switching. Six RTL viewport/theme combinations were
captured; desktop/mobile snapshots were visually inspected. Independent static
review findings were corrected, including the request-limit import, long-session
CSRF refresh and a stale hymn-block selection when switching to articles.

These distinguish real PHP/Apache access-cache checks from mocked API browser
checks. Do not claim new real-DB transactions, hosted UI behavior or full
Coptic/source acceptance from them. Production deployment and data writes remain
separate approval gates. The earlier paragraphs below describe the Phase 2
starting point and intended Phase 3 result.

## Start here

Read [AGENTS.md](../../AGENTS.md), [AI environment guidance](devex-ai-environment.md), the [content management design](content-management-design.md) and [hosted access runbook](cms-hosted-access-runbook.md). The design's October 29 closeout supersedes its earlier pending/preparation checkpoints. Private ignored test/backup files are historical operational evidence, not dependencies for a new contributor.

Phase 2 implemented the native PHP content backend: semantic JSON in MySQL, immutable revisions, draft/review/approval/publication transitions, website-account authorization, audit and durable pending Git/Algolia/Ask Zico destination work. Production uses PHP 8.4.27 and MySQL 8.0.32. Hosted API propagation, real administrator access, private cache/cookie behavior and flag recovery are verified. There are no production CMS items and no editor UI or delivery runner. Public content still comes from existing legacy readers.

Production configuration baseline is commit `201ac9ff9c4764f14ef8bd7e86360cc287ba3390`, successful deploy `40916830550`. UserID 1 is the intended initial administrator. Do not provision another account or replay bootstrap SQL. The runbook records the original grant's retrospective audit repair and the explicit limits of the historical recovery package.

## Intended Phase 3 result

Build staged authoring and preview for one article and one aligned hymn using developer-maintained templates/design blocks and the existing design system. Editors use website credentials. Preserve semantic content independently of styling, existing IDs, URLs, anchors, metadata, multilingual alignment, media and links. Use MDB components/utilities first; document each necessary custom CSS exception. Publishing in the backend is not permission to switch public readers or start external delivery.

| Pilot | Identity | Reconciliation needed |
| --- | --- | --- |
| Article `ElTariqElDa5ely` | Existing sermon ID 47; `articles/wa3zat/ElTariqElDa5ely.php` | Compare legacy DB/reader, Markdown and exports; preserve sections, anchors, links/media and resolve author/category metadata meanings |
| Hymn `OsanaAnagil` | Existing `La7nID` 40; `al7an/php/Osbo3ElAlam/OsanaAnagil.php` | Reconcile Arabic, Coptic, pronunciation/translations and aligned passages; MDX lacks Coptic present in another source; human approval required |

Never substitute synthetic Coptic proof fixtures for reviewed real text. Preserve meaningful Unicode and combining marks exactly. Do not silently choose a winner among conflicting sources. A longer hymn exercising more than ten passages can be selected separately with the maintainer if needed; it is not an automatic migration expansion.

## First implementation slice to plan

1. Inspect the current PHP contracts and frontend entry/build conventions. Reconfirm pilot source differences without making production writes. Document exact source reconciliation questions for the maintainer.
2. Propose the smallest authenticated editor shell and staged preview slice, naming exact files and preview authorization boundaries. An article-first slice followed by aligned hymn editing is a reasonable sequence; confirm it in the plan.
3. Reuse server-side role/CSRF/version guards and revision contracts. Expose conflicts and validation errors clearly; never overwrite a newer revision silently. Previews must remain private/no-store and must not make unpublished material available through public endpoints/assets.
4. Preview through real site body/outline components with scoped adapters as needed, preserving page identity and compatibility consumers. Separate preview routing from any later public cohort switch.
5. Validate reviewed Arabic/Coptic/media/anchor round trips, roles, draft conflicts, preview access/cache and public-reader continuity. Keep new agent-created verification fixtures ignored unless explicitly requested as deliverables. Existing repository tests remain intact.
6. Obtain source/content acceptance for the two staged pilots and record remaining gaps before declaring Phase 3 complete. Production writes/deployments need an explicitly approved scope and a fresh complete backup; use isolated local fixtures for mutation/race checks.

The first plan must list exact proposed files, risks, side effects and unanswered decisions before edits. A structural/preview configuration change needs the appropriate architecture approval under AGENTS.md. The prior Phase 2 keywords are not blanket authorization for Phase 3 implementation, SQL or public release.

## Ownership and likely areas to inspect

- Backend: `madraset-elshamamsa.com/php/content/`; API: `madraset-elshamamsa.com/api/endpoints/content/` and the existing API router. Inspect actual interfaces before adding endpoints.
- Proposed authenticated UI boundary: `madraset-elshamamsa.com/manage/content/`, with lazy-loaded assets under the existing frontend workflow. These are planning locations, not an approved file list.
- Article reader integration candidates: `articles/wa3zat/wa3zaGeneration/wa3za-body.php`, `wa3za-outline.php`, `wa3za-scripts.php`.
- Hymn reader candidate: `al7an/la7nGeneration/la7n-text-only.php`; later shared lesson consumer: `elearning/hymn-lesson-content.php`.
- Consume existing session/CSRF/DB helpers through their interfaces; shared authentication changes are not assumed necessary.
- Read the guidance in sibling `madraset-elshamamsa-content` and `ask-zico` before any cross-repository changes. Phase 3 does not require implementing their delivery consumers.

## Hard boundaries

Legacy public readers and writers remain owners until a separately approved per-item switch. No valid production content POST, grant/revocation, SQL migration/restore, index regeneration, delivery runner, paid service or broad source rewrite is authorized by this handoff. Retain audit/revision history through recovery. Never restore a whole production DB over newer learner/session data.

A shared hymn withdrawal must never make dependent lesson bodies unavailable without the user's explicit approval for affected lessons. No withdrawal transition exists in the Phase 2 module; ordinary publishing grants do not authorize introducing a cascade.

Phase 4 owns reliable scheduled delivery and retries for Git/Markdown, Algolia and Ask Zico. Phase 5 owns the controlled public pilot. Search/cost experiments (MySQL full text, Arabic fuzzy matching, optional database vectors, direct PHP-to-Gemini) belong to Phase 7 and must be measured against host capability, quality and price. RAG sources remain website content only; document/PDF parsing is outside this scope. Digital-first eLearning and print export are later work.

Keep costs near the existing AwardSpace website+DB hosting and optional Workers baseline; do not introduce per-editor fees or a paid service silently. Managed solutions are preferred unless a VM's benefits are justified.

## Chat and worktree guidance

Use a fresh chat/worktree from current main for Phase 3 after the maintainer chooses that arrangement. Keep this chat as the coordination/history reference and this committed handoff as the implementation context. Do not copy private exports, tokens, cookies or credentials into the new chat/worktree. Ignored local runtime files will not automatically follow a worktree.

The new chat should start by reading these documents and producing the scoped Phase 3 plan, then wait for its applicable approval keyword. Use bounded subagents only when authorized or required by applicable guidance, with one owner per shared file. Reviews should report concrete findings and evidence. No new chat has been created by preparing this document.
