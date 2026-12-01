# Store distribution checklist

> Last updated: 2026-12-01 | Status: Play Console app setup is 10/11 complete. Data safety is saved as a draft.

## How to use this tracker

Work through the numbered tasks in order. Record dates and evidence when a task
changes status. Distinguish prepared, merged, deployed, and verified work.
Owner reports count as reported acceptance, not independent device verification.
Keep tester emails, signing keys, credentials, and private account details out of
this document. Manage volunteers in Play Console and private correspondence.

Repository changes go through PRs. Implementation approval does not authorize
production deployment, store review submission, or rollout. Prepare exact changes
and acceptance checks before requesting those separate authorizations. Newly
discovered code/config fixes need their own scoped plan.

## Baseline

| Item | State and evidence |
| --- | --- |
| Verified production baseline | `ba8a970` from PR #262; recheck `origin/main` before subsequent implementation |
| Browser PWA acceptance | Owner reported existing Android, desktop, iPhone and iPad checks complete |
| Android identity | `com.madrasetelshamamsa.app`; personal developer account |
| Android release | Code 2, version 1.0.0, sharper splash; owner reports signed Play installation works |
| Internal test | Previously inspected Active; owner reports a newly added tester succeeded on retry |
| Download failures | Some volunteers saw Item not found; propagation/cache is a hypothesis, not a confirmed cause |
| Domain association | Previously verified HTTP 200, application/json, no redirect; Play ownership verification reported complete |
| Dashboard | 10/11 complete. Store listing and privacy policy complete. Data safety is saved as a draft. Closed testing is locked, with 0 closed-track opt-ins. |
| PR #259 | [Association/config and install controls](https://github.com/madraset-elshamamsa/madraset-elshamamsa/pull/259): merged |
| PR #260 | [Storage/CI work](https://github.com/madraset-elshamamsa/madraset-elshamamsa/pull/260): merged; artifact upload and cleanup succeeded in the #262 production run |
| PR #262 | [Policy pages and legacy Analytics removal](https://github.com/madraset-elshamamsa/madraset-elshamamsa/pull/262): merged and live. [Production run](https://github.com/madraset-elshamamsa/madraset-elshamamsa/actions/runs/46707362789) |

Preserve browser installation, manifest ID `/`, scope
`https://madraset-elshamamsa.com/`, start URL `/?pwa_launch=1`, root
`/OneSignalSDKWorker.js`, offline reading, and OneSignal behavior. Keep Safari
Home Screen installation on iPhone/iPad. There is no staging environment.

## Tasks

| Order | Task | Status | Owner | Exit evidence |
| --- | --- | --- | --- | --- |
| 1 | Establish baseline and tracker | Prepared | Codex | This document, linked from PWA plan, reviewed documentation PR |
| 2 | Finish listing materials | Console setup complete | Codex + owner | Dashboard marks the store listing complete. Closed-track countries are selected in task 6. |
| 3 | Audit privacy/deletion | In progress | Codex + owner | Data inventory, processor behavior, retention facts and deletion coverage |
| 4 | Finalize policy and Data safety | Privacy URL saved; Data safety drafted | Codex + owner | Resolve embedded media and push declarations, then finalize Data safety |
| 5 | Verify deployment and signed build | Web deploy verified; device checks remain | Codex + owner | Successful production run, public link checks, signed-build acceptance evidence |
| 6 | Prepare closed test | Locked until app setup is complete | Codex + owner | Tester instructions, selected countries, draft release and review authorization |
| 7 | Run qualifying closed test | Not started | Owner + volunteers | 12+ continuous opt-ins for 14 days, real use/feedback, console eligibility |
| 8 | Apply for production access | Blocked by 7 | Owner | Accurate testing/readiness answers, separate authorized application, Google decision |
| 9 | Production release | Not started | Owner | Separate submission/rollout approval, monitoring and rollback readiness |
| Later | Microsoft Store | Deferred until Play milestone | Codex + owner | PWABuilder/Partner Center package identity and signed Windows acceptance |

### 2. Listing materials

Draft only. The wording below follows the existing website manifest description;
it does not change website metadata. Confirm against the saved Console draft
before replacing anything. Listing text limits are 30/80/4,000 characters for
name/short/full description; recheck official requirements at upload time.

**App name**

مدرسة الشمامسة

**Short description**

مدرسة شمامسة مار إفرام السرياني: ألحان الكنيسة وطقسها ولغتها القبطية

**Full description**

مدرسة شمامسة مار إفرام السرياني بكنيسة العدرا الدقي.

هدفنا تعليم شمامستنا وشعبنا من مختلف الأعمار الاستمتاع بصلوات الكنيسة، بطقسها ولغتها القبطية وألحانها.

تصفّح مناهجنا وكتبنا ودروسنا لكل المراحل العمرية، واستكشف مكتبة الألحان والعلوم الكنسية والكتاب المقدس.

- [x] Website-based Arabic copy prepared; owner approved the short description
  on 2026-11-28. Full description remains proposed, not separately approved.
- [x] Local artwork files located under ignored `analysis/pwa-store/play-listing/`:
  `play-icon.png` and `feature-graphic.png`; existence does not confirm current
  Console upload or technical acceptance.
- [x] Inspected local icon (512×512 RGBA PNG) and feature graphic
  (1024×500 RGB PNG). Both have the expected dimensions. The local Play icon
  still uses visibly soft artwork; the graphic also embeds the older logo.
- [ ] Compare saved Console assets and use the already approved sharper
  `cdn/images/icons/icon-512x512-v2.png` for the icon rather than the old local
  `play-icon.png`. Refresh the graphic's logo if needed under a scoped asset
  plan; no binaries are changed or uploaded by this documentation PR.
- [x] Replaced the earlier browser candidates with the owner's captures.
  Six 24-bit PNGs were prepared locally in ignored
  `analysis/pwa-store/play-listing/` in this order: learning overview, hymn
  audio and text, hymn library, Bible library, books and curricula, eLearning
  journey. All six pass the basic size and aspect-ratio checks.
- [x] Owner confirmed the eLearning journey has no link from Home. Use the
  first five images for the initial listing. Keep image 6 for a future update
  once a new user can reach the journey from within the installed app.
- [ ] Keep the owner's offline article capture as evidence of a rendered
  saved copy. The full signed-build cold-launch and offline test remains open.
- [ ] Owner approves full copy. Confirm Education category and monitored support
  email/website in Console; these were previously reported configured.
- [x] Owner chose all available countries for eventual launch on 2026-11-28.
  Audience is Arabic-speaking Christians worldwide. This records intent only;
  Console country settings have not been changed. Closed-track countries still
  need explicit selection. Internal tests ignore country targeting; closed tests
  do not.
- [x] Play Console marks store listing setup complete as of 2026-12-01.

### 3–4. Privacy, deletion and Data safety

- [ ] Inventory actual app/site data and purposes, including profile, learning,
  logs, local reading, embedded media and service-provider processing.
- [x] Remove retired Universal Analytics and its policy paragraph. Fresh
  production HTML sampled on 2026-12-01 no longer references the retired
  script. The canonical home URL still served an older Cloudflare cache entry
  at verification. GA4 reporting remains unverified.
- [x] Remove legacy OneSignal account linkage in
  [PR #266](https://github.com/madraset-elshamamsa/madraset-elshamamsa/pull/266).
  Continue to include OneSignal web push in the data inventory, and verify
  subscription behavior in the signed app.
- [ ] Include eLearning preferences, progress and quiz activity in the inventory.
  The journey endpoint writes stage and avatar preferences for signed-in users.
- [ ] Verify actual hosting backup/log retention and mailbox retention with
  the owner/providers. Do not invent durations or promise immediate erasure.
- [ ] Verify account deletion against all related data and actual deployed
  schema/service-provider behavior. Existing code deletes sessions, BasicInfo
  and certain journey tables; cascades and other data remain unverified.
  Do not execute SQL or delete live accounts as part of this audit.
- [ ] Assess children’s account/data practices against declared age groups;
  parent-operated accounts alone do not settle the requirements.
- [x] Publish and verify the [privacy policy](https://madraset-elshamamsa.com/privacy.php)
  and [account deletion instructions](https://madraset-elshamamsa.com/delete-account.php).
  The public deletion page explains the in-account flow and the monitored
  mailbox alternative. The policy records the owner-managed weekly backup.
- [x] Save the live privacy policy URL under Set privacy policy in Play Console.
  The dashboard marked it complete on 2026-12-01.
- [x] Save Advertising ID as No. The signed code-2 bundle targets API 36
  and does not declare the Android Advertising ID permission.
- [x] Save a Data safety draft with the public deletion URL. Play Console
  lists Data safety as the remaining dashboard setup item.
- [ ] Verify embedded YouTube and SoundCloud handling and OneSignal's
  child-directed configuration before finalizing Data safety. Console declares
  every age group, including children under five. Standard YouTube and
  SoundCloud iframes exist on live-content routes. OneSignal's terms set
  parental-consent conditions for sending identifiers in child-directed apps.
  See [YouTube embedding guidance](https://support.google.com/youtube/answer/171780),
  [SoundCloud embed guidance](https://help.soundcloud.com/hc/en-us/articles/360004066174-General-Data-Protection-Regulation-GDPR),
  and [OneSignal terms](https://onesignal.com/tos).
- [ ] Prepare Data safety answers from the verified inventory, including SDKs.
  Unverified email is still user-supplied data; optional birthday is optional
  collection. Country/continent selection is not precise GPS collection.
- [ ] Owner reviews answers; submission is a separate authorized action.

### 5. Deployment and signed-build acceptance

- [x] Verify the authorized production deployment of PR #262. GitHub Actions
  uploaded both artifacts, deployed to AwardSpace, passed smoke checks and
  completed artifact cleanup. Both public pages returned HTTP 200, and the
  fresh homepage response contained both footer links.
- [ ] Check privacy/deletion links signed out and verify a disposable-account
  deletion only with explicit authorization for that destructive test.
- [ ] Verify signed Play build: cold launch without toolbar, deep links,
  saved reading after cold launch in airplane mode, sign-in, push delivery
  and notification tap-through. Record build code/device/OS/date/results.
- [ ] Verify web install controls are hidden in the signed wrapper, while
  browser install controls still work where supported. Verify alongside an
  existing browser PWA installation; do not infer from browser emulation.
- [ ] Recheck existing desktop/Android PWA and Safari Home Screen installs
  after deployment; preserve launch, offline reading and old push subscriptions.

Rollback: restore only the affected web files from the recorded backup, preserve
manifest identity/launch paths and service-worker scope, then repeat launch,
offline and push checks. Do not remove correct assetlinks headers to troubleshoot
Play Store access. A bad Android release needs a tested higher-version-code fix;
halting rollout does not uninstall it from devices that already received it.

### 6–9. Closed testing and production

- [ ] Complete setup and critical acceptance; internal testing has no mandatory
  duration. Reuse the tested artifact where eligible, rather than rebuilding
  just to change tracks. Recheck current target API and Console warnings.
- [ ] Recruit 15–18 volunteers privately. Configure closed track, feedback
  channel and countries. Before sending changes for review, inspect Publishing
  overview and request explicit closed-test submission/rollout authorization.
- [ ] Share the closed-test invitation after availability. Existing internal
  testers must opt out there, then opt in to the closed test. Internal-test
  days do not count; membership in an email list is not an opt-in.
- [ ] Record actual Console eligibility and start/end dates without private
  tester addresses. Keep 12+ testers continuously opted in for 14 days.
  Ask for real use and feedback; elapsed time alone does not guarantee access.
- [ ] Summarize feedback, fixes and readiness; obtain authorization to apply
  for production access. Wait for Google’s decision, then prepare a separately
  authorized production submission and rollout.

Optional promotional developer profile, Teacher Approved and internal app sharing
are deferred. Required account verification/deadlines and policy warnings are not
optional. Review Protected with Play warnings; no extra integrity integration is
planned. Microsoft Store follows Play; an Apple App Store wrapper remains a
separate decision against Guideline 4.2.

## Next action and evidence log

Next: resolve the embedded media and push disclosures in the saved Data
safety draft. Once the dashboard shows app setup complete, prepare the closed
track with the eligible internal bundle and existing volunteers for separate
submission approval.

| Date | Evidence / decision |
| --- | --- |
| 2026-11-28 | Owner approved tracker/documentation PR and read-only audit/draft preparation using PLAN_APPROVED. Deployment and store submissions remain separate. |
| 2026-11-28 | Website manifest used as listing-copy source; no PWA identity changes proposed. |
| 2026-11-28 | Draft copy checked: name 14, short description 68, full description 261 characters. Local artwork dimensions checked; older listing artwork needs comparison/replacement before upload. |
| 2026-11-28 | Owner approved short description, requested website/browser screenshots, and chose all available launch countries. Three candidate JPEGs captured in external Edge; no Console settings or submissions changed. |
| 2026-12-01 | PR #262 merged as `ba8a970`. Production CD and public policy checks passed. Play Console showed 9/11 complete, with privacy URL and Data safety pending. |
| 2026-12-01 | Privacy URL and Advertising ID answers saved in Play Console. Dashboard showed 10/11. Data safety preview saved as a draft with the public deletion URL. |

## Related plan and official references

- [PWA plan: store packaging](pwa-offline-plan.md#store-packaging-after-web-validation)
- [Play listing setup](https://support.google.com/googleplay/android-developer/answer/9859152)
- [Listing asset requirements](https://support.google.com/googleplay/android-developer/answer/9866151)
- [Testing tracks](https://support.google.com/googleplay/android-developer/answer/9845334)
- [Personal-account testing requirements](https://support.google.com/googleplay/android-developer/answer/14151465)
- [Data safety](https://support.google.com/googleplay/android-developer/answer/10787469)
- [Account deletion](https://support.google.com/googleplay/android-developer/answer/13327111)
- [Audience and children](https://support.google.com/googleplay/android-developer/answer/9867159)
- [Publishing controls](https://support.google.com/googleplay/android-developer/answer/9859654)

### Owner and hosting follow-up

AwardSpace documents weekly automatic backups and Backup Manager access for
paid plans. Its traffic statistics documentation lists six months for the
traffic statistics system. Confirm the actual hosting plan, whether database
snapshots exist, and raw access/error log retention before publishing a policy.
The owner reported keeping one manual disaster-recovery database export and
replacing it weekly. Hosting-managed copies, raw logs and mailbox retention
remain unverified. Existing push identifiers and provider records need
separate verification.
