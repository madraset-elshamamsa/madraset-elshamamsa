# Resurrection events article (ترتيب أحداث القيامة)

Last updated: 2026-12-06. Status: on branch `claude/resurrection-events-article`, not deployed, SQL not run on production.

## Files

- Page: `madraset-elshamamsa.com/articles/Ma3lomat/ResurrectionEvents.php`
- Body (scripture, notes, layout and scoped CSS): `madraset-elshamamsa.com/articles/Ma3lomat/ma3lomaGeneration/resurrection-events-body.php`
- Shared template support: `ma3loma-start.php` looks the row up by `$ma3lomaCanonicalUrl`, and `ma3loma-body.php` calls `$ma3lomaRenderBody` instead of the CDN text files. Existing articles that set `$articleId` are unchanged.
- DB row: `db_migrations/021_ma3lomat_resurrection_events.sql` (review only; inserts one unpublished row).
- Cover: `cover.svg` (source, original artwork) and `cover.png` (1200×630, rendered from the SVG with Cairo).

Pictures per event: add `[URL, alt]` to `$eventImages` (keyed by event index) in the body file; until then each page shows a phase-coloured placeholder. Upload them to `images/articles/Ma3lomat/ResurrectionEvents/`.

The body is rendered from PHP, so no `.txt` content files need uploading. Scripture text is Van Dyck (public domain).

## Release steps (manual, need approval)

1. Upload `cover.png` to `images/articles/Ma3lomat/ResurrectionEvents/cover.png` on the assets CDN and confirm HTTP 200.
2. Merge the PR so the PHP files deploy.
3. Run migration 021 by hand on production and check its output (one row each, `toPublish=0`).
4. Open the live URL to check it, then run the activation `UPDATE` in the migration.
5. Run the `article-publishing` skill (sitemap, Algolia, Ask Zico).

## Local preview

```powershell
.\scripts\local-preview\start.ps1
```

The local row must exist in `shamamsa_local`; run the migration there with the target database check changed to `shamamsa_local`.
