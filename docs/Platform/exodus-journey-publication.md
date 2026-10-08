# Exodus journey publication

> Last updated: 2026-10-08 | Status: 19 content objects uploaded and live preview verified

## Sources and integration

The approved editorial source is `preview.html`, not the earlier `article.md`.
The website keeps a review snapshot under `content/ma3lomat/exodus-journey/`.
The content PR keeps the same source under `content/ma3lomat/exodus-journey/`
and a targeted exporter at `scripts/ma3lomat/export-exodus-journey.mjs`.
After merge, make editorial changes in the content repository HTML, export again,
and synchronize the website review snapshot and code assets when they change.
Never regenerate this article from the stale Markdown or SQL dump.

The exporter creates clean `content/blog/ma3lomat/ExodusJourney.mdx` for the
content library and a separate native fragment at
`generated/exodus-journey/release/All.txt`. The normal Next-generated
`out/blog/ma3lomat/ExodusJourney.html` is a reading copy; it is **not** the native
interactive fragment. No build, exporter or PR executes SQL or publishes assets.

`articles/Ma3lomat/ExodusJourney.php` uses the existing Ma3lomat template.
The wrapper uses the operator-confirmed `Ma3lomaID` 21 and the site's existing
ID lookup. The direct URL renders even when `toPublish=0`, allowing review before
library listing. The flag controls discovery through General.php, not direct access.
The template uses its existing `ArticleBody` JSON to retrieve the fragment.
Native references come from `ArticleReferences`; the fragment omits duplicate
page chrome and references. The absent final PDF means no download button.
`General.php` already selects `toPublish=1`; no manual listing edit is required.

Font Awesome is already supplied by the site bundle. The wrapper adds only the
article's CSS and JS; no separate icon stylesheet is included. The tour does not change the
site's theme; its theme switch initializes only in the standalone preview.

## SQL review: 011_ma3lomat_exodus_journey.sql

Read [the full migration](../../db_migrations/011_ma3lomat_exodus_journey.sql)
before running anything. Reviewed schema source: local `2169291_shamamsa.sql`;
both tables are MyISAM, have AUTO_INCREMENT primary keys, and lack unique URLs.
Confirm the live schema before execution; the dump is not proof of live state.

| Statements | Risk | Effect |
| --- | --- | --- |
| SET NAMES / session variables | Low | UTF-8 session and scoped identity variables |
| SELECT / SELECT INTO | Low | Database, duplicate counts, identity inspection |
| LOCK TABLES WRITE / UNLOCK TABLES | High | Briefly blocks access to both tables; maintenance window and privilege required |
| INSERT Articles | Medium | At most one global identity, allocated by AUTO_INCREMENT |
| INSERT Ma3lomat3amma | Medium | At most one unpublished article; reuses a sole matching global identity |
| Commented activation UPDATE | Medium | One verified article becomes published, with actual publication date |
| Commented rollback UPDATE | Medium | Hides one verified article and preserves identity/counters/likes |

This is a multiple-statement, high-risk operational migration. Table locks provide
duplicate-check serialization; transactions cannot roll back MyISAM writes.
An error may leave a partial registration. Stop on error, release locks, inspect
both rows, then review a repair or rerun. Do not use a client with `--force`.
Ambiguous URLs and inconsistent identities require manual repair; the migration
does not overwrite them or reset counters.

Required before manual execution:

- Confirm target database `2169291_shamamsa` and environment with the operator.
- Confirm the live tables, engines, columns, indexes, and LOCK TABLES privilege.
- Back up both tables; the backup is not taken by this change.
- Expect one row in each table on first run, zero on a normal rerun.
- Inspect reported IDs: exactly one row per URL and matching `ArticleID`.
- Keep `toPublish=0` until the release objects and route have been verified.
- Roll back publication with the commented narrow unpublish UPDATE; keep assets.

Recommendation: approve with these conditions for **manual staging only**.
SQL has not been executed. No DELETE, DROP, ALTER or schema migration is included.
The planned date in the registration/MDX is 2026-10-08; set both DB and content
metadata to the actual publication date when activating.

## Release order and exact inventory

[release-inventory.json](../../content/ma3lomat/exodus-journey/release-inventory.json)
records hashes, sizes, content types and cache controls for exactly 21 objects:

- 1 HTML fragment: `content/articles/Ma3lomat/ExodusJourney/All.txt`.
- 1 original map and 17 active WebP illustrations under
  `images/articles/Ma3lomat/ExodusJourney/`.
- 2 site-owned tour files registered in `site-cdn-assets.json`, under
  `static-js-css/articles/Ma3lomat/assets/exodus-journey/`.

The two inactive illustrations remain in source and are excluded from the release
inventory. No reference PDF or initial draft is published. Regenerate and compare
hashes immediately before release. Confirm bucket, endpoint and credential source
with the existing production operator; this document intentionally contains none.

1. Review and merge the paired website/content PRs. Review the asset registry:
   the existing website deployment uploads registered code assets when deployed.
2. Review SQL and stage the unpublished rows manually, recording their IDs.
3. After separate `MIGRATION_APPROVED`, upload only the exact content objects
   with individual `aws s3 cp` operations and the recorded MIME/cache values.
   Do not dispatch the content repository's full-sync/deletion workflow.
4. Verify all 21 CDN objects, image decoding, font loading, fragment content,
   reduced motion, keyboard controls, and mobile layouts with the native header.
5. Review the narrow activation UPDATE, set the actual publication date, and
   activate manually. Check the route, General.php, category, counters and links.
6. Refresh search records and perform any RAG ingestion through their existing
   separately reviewed release processes. Source MDX alone does not ingest RAG.

The original implementation did not upload or execute SQL. The operator has
since merged the paired PRs and applied the database migration. The initially
empty live body was caused by missing All.txt; merging the content PR alone did
not upload its objects. After explicit `MIGRATION_APPROVED`, the exact 19-object
content set was uploaded to production `site-assets` on 2026-10-08 with individual
`aws s3 cp` calls. The map and 17 active images were uploaded first, then All.txt.
No objects were deleted, no broad sync or cache purge ran, and no SQL or library
publication flag was changed by this upload.

The target matched GitHub's production R2 bucket/endpoint settings and the local
repository configuration. R2-specific credentials came from the local `.env`;
no credential values were logged. CLI automatic retries were disabled and the
helper was configured to stop on the first failure. All 19 uploads succeeded.

All 19 canonical public URLs subsequently returned HTTP 200 with the exact
inventory byte lengths, SHA-256 hashes and MIME types. R2 uploads used
`public, max-age=300`; public responses retain that value for All.txt and apply
the CDN's `public, max-age=14400` to the map and 17 illustrations.
The native article URL returned HTTP 200 and included
all 17 stops, the 42-station list, the final Moses address and navigation.
Live browser verification covered 360/768/1280px light/dark views, decoded images,
map thumbnails, final-stop bounds, overview reset and phone map/card/navigation
continuity. Public statistics requests were intercepted during browser checks.
The light/dark phone screenshots were visually inspected.

The published native body is All.txt, not the ordinary Next reading copy.
All.txt: 58,473 bytes, SHA-256
`7c44e2d2841532812cef1eda5abbc13243ce7c4d1e0bfd632dce8ee65fbb149d`.
The full approved key/hash inventory remains linked above. Session-local upload
reports and verification cases stay in ignored `analysis/exodus-journey/`.

Native verification uses a temporary fixture instead of production credentials
or database writes. The revised ID-based wrapper renders both published and
unpublished fixture rows, with no additional Font Awesome include.

## CSS exceptions

MDB supplies grids, spacing, cards, buttons and accordions. Article-owned CSS
handles camera transforms, geographic marker placement, phase colors, SVG
selectors, selected image positioning, print/no-JS reading and the viewport-fit
mobile stage. The measured fixed-header offset cannot be expressed by MDB
utilities. Geography stays unmirrored; a scrollable card preserves map/control
continuity. Existing global styles and components are retained.
