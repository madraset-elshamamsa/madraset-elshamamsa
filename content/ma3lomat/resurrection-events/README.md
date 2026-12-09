# Resurrection events article (ترتيب أحداث القيامة)

Last updated: 2026-12-06. Status: on branch `claude/resurrection-events-article`, not deployed, SQL not run on production.

## Files

- Page: `madraset-elshamamsa.com/articles/Ma3lomat/ResurrectionEvents.php`
- Body (scripture, notes, layout and scoped CSS): `madraset-elshamamsa.com/articles/Ma3lomat/ma3lomaGeneration/resurrection-events-body.php`
- Shared template support: `ma3loma-start.php` looks the row up by `$ma3lomaCanonicalUrl`, and `ma3loma-body.php` calls `$ma3lomaRenderBody` instead of the CDN text files. Existing articles that set `$articleId` are unchanged.
- DB row: `db_migrations/021_ma3lomat_resurrection_events.sql` (review only; inserts one unpublished row).
- Cover: `cover.svg` (source, original artwork) and `cover.png` (1200×630, rendered from the SVG with Cairo).

Pictures per event: `media/event-00.webp` … `event-14.webp` are public-domain paintings from Wikimedia Commons (Duccio's Maestà, Giotto's Scrovegni frescoes, Fra Angelico, Caravaggio, Burnand, Tissot), resized to at most 960 px wide. `$eventImages` in the body file holds each file's alt text, Arabic credit and Commons source page; the credit shows under each picture. Upload the 15 files to `images/articles/Ma3lomat/ResurrectionEvents/` with the cover. For local preview, `madraset-elshamamsa.com/.local-media/resurrection-events` is a git-ignored junction to `media/`.

The body is rendered from PHP, so no `.txt` content files need uploading. Scripture text is Van Dyck (public domain).

## Release steps (manual, need approval)

1. Upload `cover.png` and the 15 `media/event-NN.webp` files to `images/articles/Ma3lomat/ResurrectionEvents/` on the assets CDN and confirm HTTP 200.
2. Merge the PR so the PHP files deploy.
3. Run migration 021 by hand on production and check its output (one row each, `toPublish=0`).
4. Open the live URL to check it, then run the activation `UPDATE` in the migration.
5. Run the `article-publishing` skill (sitemap, Algolia, Ask Zico).

## Local preview

```powershell
.\scripts\local-preview\start.ps1
```

The local row must exist in `shamamsa_local`; run the migration there with the target database check changed to `shamamsa_local`.
