# Keep the root worker URL for offline reading and push

> Last updated: 2026-11-15 | Status: Accepted

The offline PWA will use the existing root registration at
`/OneSignalSDKWorker.js`. The built worker keeps the OneSignal import and
includes the site's Workbox handling from the generically named
`frontend/pwa/service-worker.js` source. This keeps the update path for
installed clients and existing push subscribers, including people who
receive a notification before they revisit the site.

The browser maintains one service worker registration per scope. A new
public filename is possible with a planned migration. OneSignal's migration
guidance calls for serving the old URL for at least a year when changing
the worker path. For this rollout, validate upgrades and rollbacks with
preexisting subscriptions. For emergency recovery, publish a push-only worker
at the original URL and remove only the site's offline caches.

[OneSignal worker combinations and migration](https://documentation.onesignal.com/docs/en/onesignal-service-worker#combining-multiple-service-workers) ·
[Service worker registration scopes](https://developer.mozilla.org/en-US/docs/Web/API/ServiceWorkerContainer/register#scope) ·
[Offline PWA implementation plan](../pwa-offline-plan.md)
