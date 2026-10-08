# Exodus journey visual corrections

> Last updated: 2026-10-08 | Status: corrected media uploaded; cover and production layout verified live

## Causes and lasting fixes

The initial 19-object content release was uploaded and verified. Subsequent
production inspection exposed two gaps in that verification:

- The standalone SVG's `.exodus-map` style selectors did not match its unclassed
  root, causing shapes to render black. The root now has `class="exodus-map"`.
- Production CSS purging did not scan the CDN-backed article source. It removed
  `.d-sm-none` and `.col-lg-5`, duplicating button labels and stacking the card.

The website's `postcss.config.js` now scans the exact committed
`content/ma3lomat/exodus-journey/preview.html` on every production build. MDB
utilities are retained without modifying generated CSS or adding competing
display/grid rules. Two fresh `npm run build` runs produced identical CSS hashes
with both responsive label rules and both column rules present. Deployment must
include the newly built shared app bundle; uploading tour.css alone does not
deliver this fix. Keep the website HTML snapshot synchronized when editing the
content repository source so future markup utilities are also discoverable.

The static cover is the user-supplied light-mode PNG, copied byte-for-byte as
`overview-light.png` and documented in `media/manifest.json`. It remains light
in both site themes. The interactive map keeps its existing theme behavior.
The content exporter and MDX metadata include the new cover. The full current
inventory contains 20 content objects plus two existing article code mappings.

## Exact release delta

The [visual correction inventory](../../content/ma3lomat/exodus-journey/visual-correction-inventory.json)
contains only these two content objects:

- Corrected `images/articles/Ma3lomat/ExodusJourney/map.svg`.
- New `images/articles/Ma3lomat/ExodusJourney/overview-light.png`.

All.txt and all 17 event illustrations remain byte-identical to the initial
release. Do not reupload the whole library or use sync/delete operations. The
corrected SVG reuses an existing key with an observed four-hour public media
cache; verify canonical and cache-busted responses at release and, if needed,
review an exact-key cache refresh. Both canonical image responses verified the
new hashes immediately after this release; no cache purge was needed.

The shared app bundle is deployed by the normal website build pipeline. The
article-owned tour CSS/JS are unchanged. Before release, merge the paired
website/content PRs, build the website, then review the exact two-image upload
after separate migration approval. The paired PRs are now merged and that exact
two-image upload has completed after explicit `MIGRATION_APPROVED`.

## SQL review: 012_ma3lomat_exodus_light_cover.sql

[The review-only SQL](../../db_migrations/012_ma3lomat_exodus_light_cover.sql)
updates article 21's cover after overview-light.png is uploaded and verified.
SELECT statements are low risk. The single-column UPDATE is medium risk and
requires the confirmed database, Ma3lomaID, canonical URL and expected old image
URL. No schema, publication flag, counters, article identity or content changes.

Before manual execution:

- Confirm database `2169291_shamamsa` and exactly one target row.
- Back up that row; MyISAM has no transactional rollback.
- Verify the PNG's public HTTP 200 and hash against the inventory.
- Expect one changed row; zero on an ordinary rerun or any guard mismatch.
- Inspect SELECT results rather than broadening the WHERE clause.
- Use the commented narrow rollback to restore the corrected SVG if necessary.

Recommendation: approve with these conditions for manual execution. No SQL has
been executed by the agent. The operator reports applying this update; the live
article now references overview-light.png. Existing registration and listing
activation stay separate.

## Verification

Browser assertions use the freshly compiled production bundle, not raw MDB
stylesheets. They verify one visible label per button, desktop columns sharing
a row without overlap at 1280/1600/2248px, the supplied PNG in both themes,
standalone SVG fills, compact-screen map/card/navigation continuity, and all
17 explanations and 42 stations. Twelve layout/theme combinations passed,
along with keyboard navigation, overview reset and reduced motion. Temporary
fixtures and screenshots stay in ignored `analysis/exodus-journey/`.

## Completed corrected-image release

On 2026-10-08, exactly two image objects were uploaded to production `site-assets`
with individual `aws s3 cp` calls using the repository's R2 credentials. Source
hashes and the production target were validated before upload, automatic retries
were disabled, and no secrets were printed. Uploaded 2; deleted 0. All.txt,
event images and code assets were excluded from this upload; no SQL was executed.

Both canonical public responses returned HTTP 200 and matched their inventory
sizes, SHA-256 hashes and MIME types. The corrected SVG is 9,254 bytes; the cover
PNG is 139,242 bytes. R2 metadata used `public, max-age=300`; existing public media
caching behavior remains in effect. No sync, deletion or cache purge ran.

The live article references the new light cover and still contains all 17 stops
and 42 station entries. Live browser inspection at 1600px confirmed the deployed
`app-BEqO3nHW.css`, aligned map/card column tops, the expected 7/5 widths, and a
hidden compact label so each button displays one label. The cover decoded and
was captured in both themes; it retains the supplied light image. Public stats
were intercepted during browser verification. Reports/screenshots remain ignored.

Related: [publication guidance](exodus-journey-publication.md).
