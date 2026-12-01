# Offline PWA implementation plan

> Last updated: 2026-11-27 | Status: Phase 3 shipped; owner reports real-device web acceptance complete. Store packaging in progress.

## Scope

After an online visit, readers can open the app in airplane mode and browse
the homepage, About, the Manhag index, the 12 libraries promoted on the
homepage, and the public eLearning catalog. The Arabic offline start page
and a searchable navbar dialog list pages available on the device.

The goal is site-wide offline reading. Any previously visited public
article or page can use the shared 50-entry reading cache once its route
has an approved public copy. Hymns can be the first proof of concept.
Expand by route family and include non-hymn articles and standalone pages
in release tests. The 16 prefetched pages use a separate budget. A saved
copy shows when its public content was last checked online.

The first release includes the text, Coptic fonts, and illustrations needed
to read an article. Streaming and downloads keep their current online
behavior. Reconsider individual media types after measuring actual storage
use. Offline learner progress is a follow-up. Native sharing and any move
away from OneSignal are separate work.

## Phase 1 · Public reading copies and offline storage

### App shell and prefetched pages

Precache the small, session-free Arabic app shell when the worker installs.
Include the offline start page, expandable navbar, and the CSS, JavaScript,
and icons required to use them. Keep this revisioned precache independent
of runtime eviction. The worker updates it with each relevant release.
Once offline setup succeeds, the shell is ready to use until browser data
is cleared or evicted.

Use Network First for public page content, including the homepage. Reserve
Stale While Revalidate for selected nonessential assets. The app shell
itself comes from the revisioned precache, so opening it offline requires no
network request.

Maintain the prefetch inventory in `pwa/public-routes.php`. Confirm the 12
library URLs against the [homepage](../../madraset-elshamamsa.com/index.php)
and [site navigation](../../madraset-elshamamsa.com/common/top-navbar.php).
Resolve the Al7an landing redirect to its canonical same-origin URL.

| Landing | URL |
| --- | --- |
| Homepage | `/` |
| About | `/Aboutus.php` |
| Manhag | `/manhag/Books.php` |
| Al7an | `/al7an/` |
| Hymn reflections | `/articles/html/Al7an.php` |
| Rites | `/articles/html/Taqs.php` |
| Coptic | `/articles/html/Coptic.php` |
| Church history | `/articles/html/Tari5Kenisa.php` |
| Bible summaries | `/articles/html/bibleSummary.php` |
| Verse reflections | `/verseOfTheDay.php` |
| Bible cartoons | `/articles/html/Cartoon.php` |
| Sermons | `/articles/html/Wa3zat.php` |
| Books and articles | `/articles/html/Mola5asat.php` |
| General knowledge | `/articles/html/General.php` |
| Sayings of the Fathers | `/articles/html/AqwalAba2.php` |
| eLearning | `/elearning/` |

- [x] Create `pwa/offline.html` and its small, revisioned dependencies. Add
  a **قراءاتك الأخيرة** control to the shared navbar: an online clock/history
  dropdown with the latest 20 visits, newest first, and **عرض كل السجل**;
  an offline book icon opening the searchable, sortable MDB dialog. Keep the latest 100
  distinct public reading and library-index visits in localStorage independently of cached
  copies. Mark verified offline availability and offer a saved-only filter.
  Put recent readings before the available prefetched pages. The connection
  notice opens the same dialog with the saved-only filter selected.
  Include a hint linking online readers to **مكتبتي** in their account for
  starred pages; explain that clearing history does not remove account stars
  and that account actions require internet. Prefetch must not create visits.
  Include a retry action in the shell and accessible Arabic RTL controls.
  Base the list on the worker's verified local availability and refresh it
  after a page is saved or evicted.
- [x] Show the Arabic shell when a same-origin public navigation loses its
  network connection, even when the URL has no approved reading copy.
  Keep the original URL for retry. Use a sticky connection notice below
  the navbar. When the site becomes reachable, offer a reload on the
  shell and saved copies. Keep already-open online pages in place.
- [x] Prefetch copies of the 16 pages in the background after an online visit with
  the worker active. Fetch a few at a time and track readiness per page.
  A failed fetch leaves the other landings available and can be retried on
  a subsequent online visit. Map the installed launch URL `/?pwa_launch=1`
  to the homepage copy for offline lookup, and serve the shell if that copy
  is unavailable. Keep the existing online launch and splash behavior.
- [x] Once the first registration becomes active, send it the current
  eligible public page as well as the prefetch request. Use the same
  publication and privacy checks as for subsequent navigations. This saves
  the first article even if the worker was unable to intercept the original
  navigation. Keep ready status tied to the completed writes.
- [x] Allow the public Manhag index to open offline and mark its download
  links as requiring a connection. Keep large assets out of the install step.
- [x] Give the eLearning offline landing the public catalog. Personal views
  such as progress, quiz history, and class follow-up require a connection.
  Label dated material with its actual date, including on the verse landing.

### Public page eligibility and reuse

- [x] Audit the shared renderers and standalone public pages across the
  site. Use each library's public listing to check published records and
  canonical links, and explicitly register standalone public pages.
  Inventory routes with semantic query parameters separately from tracking
  parameters. Validate the hymn proof of concept, then expand to non-hymn
  articles, public lessons where the reading body can be separated from
  learner features, and other public pages. Test an unpublished ID-based
  route and confirm that it yields no offline copy.
- [x] Store the navigation response directly when the server explicitly
  marks it as a successful, canonical, published and session-free reading
  copy. This uses the response the user already received, including during a
  signed-in visit if the response body is public. Generic public HTTP
  headers and a successful status alone are insufficient. Validate the
  marker, same-origin URL, expected media type, and response cache policy.
- [x] Add `pwa/public-page.php` for personalized pages. It resolves an
  approved content identifier, checks that the item is published, and reuses
  existing content rendering for a session-free copy. Where a page already
  provides the same server-approved public content separately, reuse it to
  avoid a second read. Use the dedicated read when the online response
  contains account state, session tokens, or other personalized markup.
  Keep the regular online rendering and actions available at the original
  URL. Use the same public-copy contract for personalized landings.
- [x] Keep query handling explicit. Strip known tracking parameters from
  the offline key and retain any inputs that identify the content. Reject
  unknown variants, unapproved origins, preview routes, and responses
  without a matching publication check. Preserve the original URL in the
  browser when opening an approved copy offline.

The [hymn renderer](../../madraset-elshamamsa.com/al7an/la7nGeneration/la7n-page-start.php)
and [Coptic landing](../../madraset-elshamamsa.com/articles/html/php/coptic-start.php)
are useful cases for testing signed-in responses. The route audit determines
the exact renderer edits before implementation.

The Phase 1 public route inventory also includes `/al7an/Learn.php` and the
12 occasion pages linked by the hymn library. Their offline views contain
the published hymn catalogue, grouped by level or occasion, with links to
individual hymn readers. These visited views share the 50-entry reading
budget. Personal memorization records and statistics require a connection.

The approved expansion also includes the 41 published, numbered hymn
subcategories linked by those occasion pages, such as `/al7an/5.php`.
Their copies retain sibling navigation, hymn anchors and full published
hymn texts. `/page-of-the-day.php` and valid current-year `m`/`d` variants
retain the requested date, public topic card where eligible, verse and
Synaxarion. Quiz and account controls are excluded. Topics without a
publication contract are omitted. These visited pages use the same reading
budget; following a link does not save all of its destinations automatically.

Reading history works without a service worker and remains after a reading
copy is evicted. It is device-local for guests and signed-in users, contains
public page titles, canonical URLs and last-visit times, and can be cleared
from the dialog. Account/database sync remains a later, low-priority feature.
See [recent reading history](recent-reading-history.md) for storage and privacy.

For scripted articles, preserve the original title, introduction, references
and closing text, and materialize the reading body in the public copy.
The current inventory includes `AdraInBible.php`, `ApostlesPreach.php`,
`ElSomFelKetab.php` and `Afra75amasin.php`. Expandable reading cards make
their content accessible offline. The seasonal reader includes its seven
weeks and 49 selectable daily readings from the existing public fragments.
The apostles reader retains its interactive world map and complete table.

Declare reviewed reader JavaScript, stylesheets and map geometry as required
dependencies. Version local reader scripts by content hash and pin external
library versions and paths. Include their bytes in storage accounting and
publish local availability only after required dependency writes succeed.
Verify the actual reading content and interactions alongside route coverage
with browser screenshots and scrollable full-page previews.

### Freshness and storage

| Resource | Strategy |
| --- | --- |
| Offline app shell, navbar, and essential dependencies | Small, revisioned Workbox precache |
| Verified hashed Vite and immutable vendor assets needed offline | Cache First with bounds |
| Approved public reading and landing pages | Network First, with a labeled copy when the network request fails |
| Approved low-stakes images and fonts | Bounded Stale While Revalidate where offline use warrants it |
| Account pages, APIs without an explicit public contract, and writes | Browser network behavior |
| Audio, video, and PDFs | Existing streaming and download behavior |

- [x] Create `frontend/pwa/storage.js` for the public reading index,
  accounting, and removal. Start at 50 previously visited public pages or
  25 MiB, whichever limit is reached first. Track least recently opened
  pages and count shared dependencies once. Keep the 16 prefetched pages
  and the app shell on separate budgets. Record measured page and
  dependency sizes on staging before adjusting limits.
- [x] Keep public copies without a fixed age limit. An online success
  refreshes the copy and check time. Honor authoritative withdrawal or
  confirmed missing responses and evict the corresponding copy.
  On reconnect, revalidate saved content in small batches using validators
  where available. While disconnected, the last confirmed copy can remain
  readable until eviction or local removal. Derive availability from the
  payload and its required dependencies, including after browser eviction.
- [x] Verify the actual browser and Cloudflare behavior for the public
  reading routes. Revalidate mutable public content and check that publishing,
  corrections and withdrawal reach the worker despite any edge cache.
  Preserve authoritative redirects and errors online. Update the existing
  [Cloudflare cache reference](../references/cloudflare_cache_rules.md) if
  these routes need targeted cache rule changes.

Local Apache and Chromium checks cover validators, corrections, withdrawal,
required dependency failures and cache bounds. The live HTTPS/Cloudflare
acceptance item remains open for the integrated staging release in Phase 2.
The original local browser audit covered 1,181 registered public routes.
The expansion adds 41 numbered categories and 366 daily URL variants
(365 dates plus the current-day URL), bringing the local preview inventory
to 1,588. HTTP sweeps and targeted browser evidence for the expansion are
kept in ignored `test-results/pwa-phase-1/library-audit/`; the original
1,181-route browser sweep is historical evidence rather than a claim that
every added date has been manually examined.

[HTTP and service worker caching](https://web.dev/articles/service-worker-caching-and-http-caching)
explains why Network First still needs a verified HTTP cache policy.

## Phase 2 · Worker build, release, and rollback

Keep the deployed worker at `/OneSignalSDKWorker.js` with scope `/`.
Use the generic implementation source name
`frontend/pwa/service-worker.js`. See the
[worker decision](decisions/pwa-root-service-worker.md).

- [x] Build the existing `frontend/pwa/service-worker.js` with the site's
  `scripts/build-pwa.mjs`. Update the site `package.json`, lockfile, and
  `OneSignalSDKWorker.js` entry. Bundle a classic worker, preserve the
  OneSignal import, and use Workbox `injectManifest` for the small
  same-origin precache. Package the built entry under the current public
  URL. Fail the build if required dependencies are missing.
- [x] Add `frontend/pwa/register.js` and start it from `frontend/app.js`
  without blocking normal page rendering. Register the same worker URL and
  root scope independently of the OneSignal page SDK and notification
  permission. Keep `js/onesignal.js` aligned with this registration so
  both use the same URL and scope. Send the initial warming request to
  the active registration when ready, including when the current tab
  is still uncontrolled. On registration failure, keep the site usable
  online and leave offline readiness unset.
- [x] Configure JavaScript MIME and origin revalidation in `.htaccess`.
  Let routine updates activate when clients close.
- [x] Verify the public HTTPS response and Cloudflare behavior, registration
  scope, and live update behavior. Add a user-initiated refresh if needed.
- [x] Update `scripts/ci/prepare-site-release.sh`,
  `prepare-site-delta.mjs`, `validate-site-release.mjs`, and
  `smoke-check.sh`. Include the generated root worker even if the tracked
  entry is unchanged between releases. In `.github/workflows/deploy-release.yml`,
  publish dependencies before the worker, verify the worker bytes and required
  assets, and advance the release marker after the checks pass. Keep earlier
  immutable assets available to open tabs and saved copies, including across
  rollback. If a verified fallback is needed for pre-PWA archives, use the
  same deployed URL and preserve push.
- [x] Rehearse a push-only release at the same URL in local Chromium. Verify
  prompt recovery on an open tab, deletion limited to the project's offline
  caches, and preservation of history and unrelated browser data. Exercise a
  client that skipped a release.
- [x] Verify delivery and notification clicks on subscriptions created before
  rollout. Rehearse with an installed app and browser tabs on supported real
  devices. See the [CI/CD runbook](ci-cd-runbook.md).

## Phase 3 · Install experience

- [x] Use the homepage's Arabic meta description in the site `manifest.json`.
  Capture the homepage introduction in light mode and its learning overview
  in dark mode for narrow and wide form factors. Put the screenshots under
  `pwa/install/` and include them explicitly in the release. Preserve the
  manifest ID, scope, launch URL, and existing splash setup.
- [x] Add `frontend/pwa/install.js` and load it from `frontend/app.js`.
  Add a compact install icon button to `common/top-navbar.php` with the
  accessible name and tooltip **تثبيت التطبيق**. Add an inviting info panel
  with an install button near the public article footer through
  `common/footer.php`. Open the native prompt from a user action when the
  browser offers it. For iPhone and iPad, reuse the Arabic manual install
  instructions from `my-notifications.php`. Hide promotion in standalone
  windows and after observed installation. Let a fresh native offer in a
  browser tab supersede an older install marker.
  [Chromium richer install UI](https://developer.chrome.com/blog/richer-pwa-installation)
- [x] Verify screenshots, prompt dismissal, and cold launch on real devices
  using the production acceptance checklist below.

## Verification before web rollout

See the [actual-website checklist](ci-cd-runbook.md#actual-website-pwa-acceptance)
for HTTPS/Cloudflare, authenticated-account, real-device and existing-push
acceptance. Local artifact checks and browser rehearsal precede those gates.

Run `npm --prefix madraset-elshamamsa.com run build` from the repo root
after installing the locked dependencies. Run the repository's release
packaging and smoke checks against the staging artifact. Keep any temporary
browser cases outside release inputs. Include these acceptance checks:

- Restart an installed app in airplane mode before the page prefetch has
  finished and again after it completes. Check the shell, the launch URL,
  the expandable offline navbar, all 16 prefetched pages, and a hymn,
  non-hymn article, and standalone page opened online beforehand. Check RTL
  and Coptic rendering, never-visited pages, and storage eviction.
- Start from a fresh browser profile directly on a public article.
  Verify it and the prefetch can become available without a manual reload
  or a push subscription. Repeat with notification permission denied and
  with only the OneSignal page SDK blocked. Simulate a failed worker install,
  including when the worker-side import fails, and verify online browsing
  still works and any already-active worker remains in service.
- Open an article signed in, inspect the stored public copy, sign out, switch
  accounts, and reopen offline. Inspect Cache Storage for account content,
  tokens, and draft material.
- Publish a correction and then a withdrawal. Reconnect an installed app and
  verify the corrected page is visible and the withdrawn copy is removed.
  Check reload and repeated use after several releases without reinstalling.
- Confirm existing push delivery and notification clicks on supported
  platforms, including eligible iOS Home Screen installs. Exercise rollout
  and same-URL rollback with a subscription created before the first change.
- Compare initial load and added requests to the existing site on a slow
  connection. Background prefetch and offline failures must leave normal
  online reading, account actions, and quiz submissions usable.

## Store packaging after web validation

Track current progress, evidence, open policy questions and rollout gates in the
[store distribution checklist](store-distribution-checklist.md). Update that
tracker as each store task is completed; this section remains the phase scope.

- [ ] Use [PWABuilder](https://www.pwabuilder.com/) for a Google Play Trusted
  Web Activity. Add site `/.well-known/assetlinks.json` once the package name
  and Play App Signing fingerprint are known, verify that the actual bundle
  meets Play's current target API requirement, and test a signed build with
  Play's testing tracks. Prepare listing assets, privacy and Data safety
  information, and the account deletion link. Verify the existing
  account deletion flow in the wrapper. Recheck submission rules and target
  API when packaging. [Android TWA quick start](https://developer.chrome.com/docs/android/trusted-web-activity/quick-start/) ·
  [Play account deletion requirements](https://support.google.com/googleplay/android-developer/answer/13327111)
- [ ] Use Partner Center and PWABuilder to prepare the Microsoft Store
  package after the manifest settles. Test the Windows launch and update
  behavior. Budget for repackaging when manifest metadata changes.
  [Microsoft Store packaging](https://learn.microsoft.com/en-us/microsoft-edge/progressive-web-apps/how-to/microsoft-store)
- [ ] Use browser Home Screen installation on iOS and iPadOS. Evaluate an
  App Store wrapper separately against Apple's minimum-functionality rule.
  [App Review Guideline 4.2](https://developer.apple.com/app-store/review/guidelines/#minimum-functionality)

### Play packaging checkpoint (2026-11-27)

- The owner reports Android code 2 installs and launches successfully. The
  sharper, padded splash artwork is included in that signed build.
- Versioned CDN icons (`icon-192x192-v2.png`, `icon-256x256-v2.png`,
  `icon-384x384-v2.png`, and `icon-512x512-v2.png`) were uploaded and their
  public response hashes checked. This change records the manifest and web
  splash references already manually deployed by the owner. Keep manifest
  identity, scope, launch URL, root worker, offline reading, and push unchanged.
- Play domain ownership was verified after the owner's manual MIME fix.
  PR #259 separately carries the durable association/header configuration
  and wrapper install-control suppression. Do not treat this policy/artwork
  change as deployment of those files.
- Draft public pages are `/privacy.php` and `/delete-account.php`, linked
  from the footer. The deletion page guides readers to the existing
  `/myAccount.php?q=myInformation` flow or the monitored support mailbox;
  it does not add another deletion endpoint. Email ownership is not verified
  at signup, birthday is optional, and profile place is country/continent
  selection rather than precise geolocation.
- The owner keeps one manual database backup for disaster recovery and
  replaces it weekly. Provider log and snapshot retention are unconfirmed.
- PR #266 retired the legacy account link for OneSignal identifiers. After
  manual deployment, both retired PHP URLs returned 404 and the root worker
  returned 200 with JavaScript. This verifies those public responses. Live push
  behavior and historical identifier retention still need separate checks.
  A fresh homepage request still referenced the old bundle that calls the
  retired endpoint. Publish the compiled CDN assets before uploading the
  matching site `build/manifest.json`, then recheck the live bundle. The
  production run for #266 stopped at the artifact storage quota.
- Before finalizing disclosures or Data safety, verify how account deletion
  covers progress, quiz attempts and saved items. The handler explicitly
  deletes sessions, the account and four learning tables. Check applied
  database constraints and the treatment of any remaining associated data.
  Verify practices for children’s accounts and check live third-party requests,
  including the legacy Analytics tag in `common/head-includes.php`.
- After a reviewed merge and separately authorized deployment, check both
  public pages while signed out and verify the existing deletion flow with
  a disposable account. Do not perform destructive production checks here.
  Check existing browser PWA installs still launch and refresh artwork.
  Store submission remains a separate authorization.
## Follow-up · Offline learner progress

The [learning journey endpoint](../../madraset-elshamamsa.com/api/endpoints/elearning/learning_journey.php)
returns session-dependent data with `Cache-Control: private, no-store`.
Keep that response out of the public offline cache. Consider a read-only
progress summary scoped to the active learner account, starting with course
position and completed lesson indicators. Show when it was last synced.
Exclude quiz answers, scores, class records, tokens and writes from this
proposal.

Before enabling the summary, decide how a learner can reopen it while
disconnected and someone else using the same device cannot. The design
needs account isolation, prompt cleanup on sign-out or account switch
across open tabs, and revalidation on reconnect. Verify those cases on a
shared device, including reopening while offline after sign-out. The web
release can ship the public catalog independently of this decision.
