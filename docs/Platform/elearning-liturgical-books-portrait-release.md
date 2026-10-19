# Lesson 1029 portrait update — 2026-10-19

User approved both portrait images and separately supplied MIGRATION_APPROVED for the two-image update and single-lesson HTML replacement.

Only six image references change: gallery thumbnails, selected scenes and visual practice images for Synaxar and Katameros. Teaching, audio, controls, CSS/JS and official completion remain unchanged. New WebPs decode to exactly the PNG RGBA pixels. Existing files and all candidates remain preserved. No website CD is needed: the website PR changes only the mirrored fragment and this review record; content publication is isolated to one HTML file.

Bucket: `site-assets`. Endpoint: `https://da5d6373d31abff796e002a39f75bf00.r2.cloudflarestorage.com`. Existing R2 environment credentials; no new uploader/workflow. Individual existing AWS cp operations for the two images, then existing no-delete lesson publisher for the one HTML. No broad publication, sync, SQL or deletions.

| Key | Bytes | SHA-256 | MIME | Cache-Control |
|---|---:|---|---|---|
| `images/elearning/liturgical-books/synaxar-reading-v11.webp` | 1518180 | `f16f680b09918663cc4fb2c690fd3ac8126d504aa4ef62fa2bc4e101f8bf068f` | image/webp | public, max-age=31536000, immutable |
| `images/elearning/liturgical-books/katameros-reading-v8.webp` | 1582198 | `826df946c49dced9734d5b9736a1052c03ecda0392696e0415e421e6adc42224` | image/webp | public, max-age=31536000, immutable |
| `content/elearning/taqs-primary-1-2/taqs-primary-1-2-liturgical-books.html` | 54147 | `9fdb706a4ddcd54033b331da02affa76c0ca9f092b06d3ad612ee4f8958e0cc2` | text/html; charset=utf-8 | public, max-age=300 |

Rollback: capture the then-current production HTML and metadata before replacement; restore that exact file only after approval. Keep both previous image versions in R2. Stop on the first upload failure and review the remaining set before retry.

Verification: six-reference-only byte comparison passes; PNG/WebP lossless RGBA match passes; exact mirror passes. Content validation/build/tests and live-URL baseline check follow. Temporary checks stay ignored. No architecture approval is needed for this existing per-lesson image replacement.

No uploads yet; deleted 0.

Production baseline verified before preparation: SHA-256 fc9bb353c0522db8599cbde73e08e8324a403f9234032dea7308a80d1282e80e; both new image keys returned 404. Normalized comparison against live content confirms exactly six URL substitutions, with no teaching or audio changes. Existing content validation passes (22 decisions / 7 courses / 11 Coptic reviews).

Build verification: production eLearning route compilation/export succeeded (19 routes); existing postprocessor and all nine canonical interactive-output guards passed. Built 1029 HTML matches the exact three-object inventory. Existing suite 71/72: sole unrelated L5 heading-count baseline failure. No new verification cases or binary assets are included in the PRs.

Headless pre-publication browser verification passed at 360/768/1280 in both themes: both new portrait scenes and practice images decode, no horizontal overflow, existing Synaxar/Katameros narration mappings and picture questions work. Mobile screenshot visually inspected. No preview server was started; official LMS completion untouched.
