# Exodus journey print view

> Last updated: 2026-10-09 | Status: prepared for review; print body not uploaded

## Printing the article

Open the native article, switch the site to light mode, and use the browser's
Print command (Ctrl+P) followed by Save as PDF. Use A4 portrait and disable the
browser's added headers/footers for the cleanest output. Dark-mode printing is
outside the requested verification scope.

The dedicated full-map figure uses MDB `d-none d-print-block`: it is hidden in
the normal view and visible only when printing. The interactive map column uses
`d-print-none`. Existing explanations are reused rather than copied into a
separate editorial document. Print CSS displays every stop regardless of its
`hidden` selection state, expands closed article/reference accordions, and
removes controls, stop navigation, duplicate overview text and unrelated chrome.
The 42-station list, closing reflection and references retain their normal order.

Only a print map was added to the source HTML. All paragraph/list/heading wording
is preserved. The exporter excludes this print-only map from the MDX reading copy,
so the reading/RAG source remains unchanged. The existing overview PNG and all
event image bytes are unchanged.

Chromium's first print test embedded only four lazy event images. The 17 small
event illustrations now use `loading="eager"`, ensuring they are available in
the PDF and in no-JavaScript reading. This loads the existing image set earlier
on screen; it adds no new artwork or duplicate text. Print CSS sizes the map and
illustrations in physical units and keeps headings/short stop blocks together.

## Persistent delivery

The existing PostCSS source scan includes the updated committed article HTML,
retaining MDB's print utilities on every rebuild. No generated CSS was edited.
The article-owned print CSS is mirrored in the source snapshot and the website's
registered tour.css. Its PHP stylesheet URL uses `?v=print-20261009` so visitors
request the revised stylesheet after website deployment rather than waiting for
an old browser cache entry to expire. The R2 code-asset key stays unchanged.

The [print release inventory](../../content/ma3lomat/exodus-journey/print-view-inventory.json)
records only the changed native All.txt body and article-owned tour.css.
The normal website deployment rebuilds the shared CSS bundle and publishes its
registered code asset. The new All.txt fragment still needs a separately approved
exact-object upload. No SQL, new image, image upload or publication-flag change
is involved. Do not use broad content sync/deletion workflows.

## Verification and CSS exceptions

Verification uses the native template, actual page chrome and compiled production
CSS against local in-memory database fixtures, with public statistics intercepted.
Light-mode prints were generated from the overview and from the final selected
stop with both body and references collapsed. Both A4 PDFs contain eight pages,
all 17 event-image objects and exactly one full-map image. On print media, all
17 explanations, all 42 entries and five references are visible. The print map
is hidden on screen; returning from print preserves selection. Print visibility
also passes with JavaScript disabled. Rendered pages were visually reviewed.

MDB handles the display utilities. Scoped custom print CSS handles physical page
size/margins, fragmentation, expanded content, full-width cards, smaller images,
and omission of native page chrome/duplicate cover. These behaviors are not
covered by MDB's display utilities. No on-screen layout or camera behavior is
changed. Temporary PDF previews, renders and verification cases stay in ignored
`analysis/exodus-journey/` and are not deployed or committed.
