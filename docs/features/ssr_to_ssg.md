# SSR => SSG

## Availability

- SSR => SSG
- Separation of dynamic data

## Goal

- Dynamic data is not SSRd, instead it is fetched by JS from specific /api endpoints.
- Added value: performance (caching static data by Cloudflare cache rules), simple conversion to PWA.
- Scope:
  - Identification of dynamic data (based on user / article / date / random …)
  - Separation and fetching by api endpoints
  - Caching rules in Cloudflare for static data only

## Rendering and caching architecture

- Update the design to use static pages with API requests from JS instead of server-side rendering for dynamic data.

## Make the site available even if the server is down

- Cache the article data in Cloudflare => manage likes and shares by AJAX API requests and keep the rest cached in Cloudflare by rules.

## Pivot library

- General
  - [x] Landing page
  - [x] My Notifications (my-notifications.php)
- Al7an
  - ✅ Main page
  - ✅ La7n page
  - ✅ Learn page
  - ✅ Monasba page
  - ✅ Sub-Monasba page
- Ta2amolat
  - [x] Articles
  - [x] Main page
- Taqs
  - ✅ Main page
  - ✅ Odas page
  - ✅ Article page
- Coptic
  - ✅ Main page
  - ✅ Article page
- Tari5
  - ✅ Main page
  - ✅ Article page
- Bible
  - ✅ Main page
  - ✅ Article page
- Verses
  - ✅ Main page
  - ✅ Article page
- Cartoon
  - ✅ Main page
  - ✅ Article page
  - ✅ Cartoon book
- Wa3zat
  - ✅ Main page
  - ✅ Article page
- Kotob
  - ✅ Main page
  - ✅ Article page
  - ✅ Maktabty
- Ma3lomt
  - ✅ Main page
  - ✅ Article page
- AqwalAba2
  - ✅ Main page
  - ✅ Article page
- Madrasa
  - ✅ About page
  - ✅ Books page

[x] = implemented, ✅ = already good, no need for SSG now :)
Extend to everything in https://docs.google.com/spreadsheets/d/1E4Qtvvc2iKcXKSGNuhCC9NMYd9iKPHdAOrct6SnnNSs/edit?gid=1736029538#gid=1736029538
