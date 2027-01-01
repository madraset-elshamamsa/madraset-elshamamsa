# Recent reading history

> Last updated: 2026-12-31 | Status: Implemented

Online, the clock/history control in the shared navbar opens a dropdown
with the latest 20 distinct visited pages, newest first. **عرض كل السجل**
opens **قراءاتك الأخيرة**, the searchable dialog containing up to 100 pages,
with last-visit or title sorting and a clear action. Offline, the control
uses the book icon and opens that dialog directly. Connectivity changes
update the icon and close the quick dropdown without dismissing an open
full-history dialog.

History includes visited public articles, library indexes, hymn catalogues,
the public eLearning catalog and the Manhag books index. Known index aliases
normalize to their canonical directory URL. Background prefetch is never a
visit. The full dialog offers a filter for verified offline copies. Recent
readings precede prefetched main pages when the latter are shown.

Both views explain that starring an eligible page while signed in saves it
to **مكتبتي**, with a link to `/myAccount.php#activity-pills`. Clearing local
history does not remove account stars. Offline, the account link is replaced
by an explanation that starring and opening the account need internet.
This is guidance to the existing feature; history does not write bookmarks
or synchronize account data, and starring does not guarantee an offline copy.

## Storage and privacy

[`js/recent-history.js`](../../madraset-elshamamsa.com/js/recent-history.js)
stores canonical same-origin URLs, page titles and visit timestamps in
localStorage. It accepts registered reading and public library route families, validates
semantic query parameters and strips known tracking parameters. Account,
search, API and unknown query variants are excluded. Full page bodies,
account IDs, quiz answers and tokens are never stored in history.

History is local to the browser for guests and signed-in users alike. It
survives sign-out, so readers sharing a browser share this public reading
list. **مسح السجل** removes it; browser data clearing also removes it.
Database synchronization is a separate low-priority follow-up requiring
account isolation and an explicit merge and deletion policy.

Per-visit storage records avoid replacing another tab's shared index.
Reads deduplicate by canonical URL and keep the newest 100 pages. Other
tabs receive storage notifications. If browser storage is unavailable,
the current page keeps an in-memory list and explains that persistence
is unavailable. Visits in embedded preview frames are excluded.

## Unread suggestions

`shamamsa-recent-reading-v1:reads` keeps the path and last visit of every article,
hymn, verse and eLearning lesson ever opened, without the 100-page limit of the visible list. **مسح السجل** clears it
too. [`common/unread-suggestions.php`](../../madraset-elshamamsa.com/common/unread-suggestions.php)
prints the suggested cards of a library with spare ones in inert templates, and
[`js/unread-suggestions.js`](../../madraset-elshamamsa.com/js/unread-suggestions.js)
replaces the pages already opened. When everything is read, the pages opened
longest ago return. Nothing is sent to the server.

eLearning visitors without an account start at the first lesson not opened on
the device. Signed-in learners keep their saved progress.

## Offline availability

[`pwa/client.js`](../../madraset-elshamamsa.com/pwa/client.js) renders history
without requiring a service worker. It separately asks the active worker
for verified cached pages. An availability badge therefore means that a
copy and its required dependencies exist, not merely that a URL was visited.
Cache eviction removes the badge without removing reading history.

Existing verified reading entries can seed history once using their actual
last-opened times. Older workers without those timestamps do not complete
the import. Clearing history prevents subsequent cache imports from
repopulating it. Clearing history does not delete offline copies.

The reading cache remains bounded by 50 pages or 25 MiB, whichever comes
first. The 100 history entries contain metadata only and have no effect
on that limit. Prefetched main pages and the app shell have separate budgets.

## Runtime integration

The shared navbar and public reader load history before the UI controller.
Public copies declare both scripts as required dependencies with SHA-256
versioned URLs. The worker verifies their hashes before publishing offline
availability. The static fallback shell includes both in its revisioned
precache. See the [PWA plan](pwa-offline-plan.md) for Phase 2 registration,
release packaging and live HTTPS acceptance still required for deployment.

The clock and book artwork use inline SVG so the control remains visible
without icon-font CSS. The dropdown uses MDB and Popper. Minimal inline
width/height bounds keep it inside small viewports; MDB has no equivalent
viewport-clamped utilities. Popper positioning is enabled inside the navbar
to prevent a wide panel overflowing its edge.
