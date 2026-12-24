# Resurrection events article (ترتيب أحداث القيامة)

Last updated: 2026-12-23. Status: published (021c run on production); video, poster and PDF are on the CDN.

## Files

- Page: `madraset-elshamamsa.com/articles/Ma3lomat/ResurrectionEvents.php`
- Body (scripture, notes, layout and scoped CSS): `madraset-elshamamsa.com/articles/Ma3lomat/ma3lomaGeneration/resurrection-events-body.php`
- Shared template support: `ma3loma-start.php` looks the row up by `$ma3lomaCanonicalUrl`, and `ma3loma-body.php` calls `$ma3lomaRenderBody` instead of the CDN text files. Existing articles that set `$articleId` are unchanged.
- DB row: `db_migrations/021_ma3lomat_resurrection_events.sql` (review only; inserts one unpublished row).
- Cover: `cover.svg` (source, original artwork) and `cover.png` (1200×630, rendered from the SVG with Cairo).

Pictures per event: `media/event-00.webp` … `event-14.webp` are AI illustrations in one Coptic icon style (prompts in `image-prompts.md`), shown without a caption. `$eventImages` in the body file holds each file's alt text. The earlier public-domain paintings from Wikimedia Commons are kept in `media/paintings/` as a fallback. Upload the 15 files from `media/` (not `paintings/`) to `images/articles/Ma3lomat/ResurrectionEvents/` with the cover. For local preview, `madraset-elshamamsa.com/.local-media/resurrection-events` is a git-ignored junction to `media/`.

The body is rendered from PHP, so no `.txt` content files need uploading. Scripture text is Van Dyck (public domain).

## Video and PDF

- Video: `videos/articles/Ma3lomat/ResurrectionEvents/story.mp4` on the CDN (76 s, 720x1280, Egyptian Arabic). Made with NotebookLM from the article text; its closing logo was trimmed. The MP4 is not in git.
- Poster: `media/story-poster.webp`, cropped from `event-14.webp`, uploaded beside the event pictures.
- PDF: 21 pages with the event pictures, made from the page's print view (A4, page numbers, no site footer; print CSS is in the body file) and uploaded to `downloads/articles/Ma3lomat/`. Re-make and re-upload it after a content change. `db_migrations/021c_ma3lomat_resurrection_events_publish.sql` links it and publishes the article.
- `db_migrations/021b_ma3lomat_resurrection_events_fix.sql` records the statement that added the missing Ma3lomat3amma row on production (2026-12-20).

## Release steps (manual, need approval)

1. Done 2026-12-18: `cover.png` and the 15 `media/event-NN.webp` files are on the assets CDN under `images/articles/Ma3lomat/ResurrectionEvents/` (HTTP 200, `public, max-age=300`).
2. Done: PR 300 and PR 310 merged; migrations 021, 021b and 021c run by hand on production.
3. Discovery (`article-publishing` skill): the sitemap entry and the Algolia record are in the repo, and the 5 Ask Zico chunks were uploaded on 2026-12-23. The Algolia import is a separate manual step.

## Local preview

```powershell
.\scripts\local-preview\start.ps1
```

The local row must exist in `shamamsa_local`; run the migration there with the target database check changed to `shamamsa_local`.
