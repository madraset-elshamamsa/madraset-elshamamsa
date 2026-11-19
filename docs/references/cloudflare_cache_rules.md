# Cloudflare Cache Rules Guide

## Offline public reading

On staging, make `/pwa/public-page.php` and `/pwa/public-routes.php` bypass
edge caching. Place this exception after any matching cache eligibility
rule. Keep the browser policy and validators supplied by the origin. The
worker revalidates saved copies through these endpoints. Confirm that an
unchanged copy returns `304` with its publication marker, a correction
returns the new copy and validator, and a withdrawal returns the marked
`404` even when the browser sends an older validator. Compare Cloudflare
response headers with the origin and check these transitions in the
browser's offline menu. Record the page and required asset bytes on
staging before changing storage limits.

Also test the canonical article navigation, especially the older pseudo-SSG
routes below. The browser asks to revalidate the HTTP response, but a
Cloudflare rule with a forced edge TTL can still hide an origin change.
On staging, confirm that a correction and withdrawal are visible at the
original URL. For any matching rule that overrides origin freshness, add
a targeted exception for the affected public reading routes.

The worker requests the homepage with `X-PWA-Navigation: 1` to receive
an embedded reading view in the same response. Add an edge cache bypass
for that root navigation variant. Verify the publication marker on the
variant and the existing homepage response without the request header.

To achieve the "Pseudo-SSG" performance level, follow these steps in your Cloudflare Dashboard for **madraset-elshamamsa.com**.

## Offline PWA release assets

For host `madraset-elshamamsa.com` and the exact URI path
`/OneSignalSDKWorker.js`, exclude the URL from broader rules that override
browser TTL, then place an exact-path edge cache bypass after broader cache
rules. If the zone's browser TTL still changes the response, resolve the TTL
override and verify the public headers before rollout. The worker must keep
`Cache-Control: no-cache, max-age=0, must-revalidate` and JavaScript MIME.
Check the effective HTTPS response before approving production. See the
[Cloudflare cache rule settings](https://developers.cloudflare.com/cache/how-to/cache-rules/settings/).

The origin sends `Cache-Control: public, no-cache, no-transform` for
`/pwa/offline.html`, which keeps Cloudflare JavaScript Detections from
rewriting this static, integrity-checked shell. Confirm that the public
response matches the release artifact byte for byte. Check the corrected
JavaScript, WebP and WOFF2 MIME headers through Cloudflare. If stale headers
persist, purge the affected asset URLs after the origin has the corrected
headers and repeat the checks. See the
[Cloudflare JavaScript Detections documentation](https://developers.cloudflare.com/cloudflare-challenges/challenge-types/javascript-detections/#if-your-origin-sends-a-no-transform-header).

## 1. Article Cache Rule (The "SSG" Core)

This rule tells Cloudflare to cache the pre-rendered PHP output as if it were a static HTML file.

- **Rule Type**: Cache Rules (or Page Rules if older version)
- **Field**: `URI Path`
- **Operator**: `starts_with`
- **Value**: `/articles/Al7an/` (Repeat for `/articles/Wa3zat/`)
- **Cache Setting**: `Eligible for cache`
- **Edge Cache TTL**: `1 Year` (Ignore headers and cache for a long time)
- **Browser Cache TTL**: `1 Hour` (Allows you to push updates to users within an hour, or sooner with manual purge)

## 2. Dynamic API Bypass (CRITICAL)

Ensure the dynamic hydration APIs are NEVER cached, otherwise users will see each other's "Liked" status or stale counters.

- **Field**: `URI Path`
- **Operator**: `starts_with`
- **Value**: `/api/`
- **Cache Setting**: `Bypass cache` (or `Dynamic`)

## 3. How to Update Content (Manual Invalidation)

When you update a Ta2amol in the database (e.g., fixing a typo in the text), you must tell Cloudflare to "forget" the old version:

1.  Log in to **Cloudflare**.
2.  Go to **Caching** > **Configuration**.
3.  Click **Custom Purge**.
4.  Enter the URL of the specific article:
    - `https://madraset-elshamamsa.com/articles/Al7an/3aginetElBashareya.php`
5.  Cloudflare will then fetch the fresh version from your backend on the next user visit and re-cache it for another year.
