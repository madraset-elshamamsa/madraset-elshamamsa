# Exodus journey: local article review candidate

Last updated: 2026-10-08. Status: integration prepared for review; SQL not executed and assets not published.

## Ownership and files

This folder owns the new Ma3lomat article draft and its standalone review surface.
`preview.html` is now the canonical editorial source, as requested by the user
after their manual HTML edits. It includes the complete 42-station list and
17 selected tour explanations. `article.md` is the earlier draft and must not
overwrite the edited HTML.
`map.svg` is original vector artwork, embedded in the preview so its colors inherit
the site's light/dark theme tokens. `tour.js` enhances selection and camera motion;
`tour.css` contains the scoped presentation exceptions described below.

`media/` contains 19 original AI-generated WebP illustrations and
`media/manifest.json`. The manifest records their verse references, descriptive
alternatives, generation prompt specifications, preserved original generation
filenames, dimensions, byte counts, and hashes. Delivery images are 480×480;
the full, uncropped image is reused in the selected map thumbnail and its card.
Seventeen are active in the revised tour. The former sea-camp and Abarim
illustrations are retained as inactive source assets; they are not release
inputs for the current tour. Original PNGs remain in the generating tool's
original output directory.

The intended category is **معلومة كتابية**, and the title is
**محطات رحلة خروج بني إسرائيل**. The paired integration defines `/articles/Ma3lomat/ExodusJourney.php`;
its database IDs will be allocated by the reviewed, unexecuted migration.
The standalone preview does not load the site's application JavaScript, analytics,
statistics, notifications, login, LMS APIs, or publishing utilities.

## Preview locally

From the repository root, run:

```powershell
python -m http.server 8098 --bind 127.0.0.1 --directory .
```

Then open:

<http://127.0.0.1:8098/content/ma3lomat/exodus-journey/preview.html>

Keep this server on loopback: it serves the repository for local review. Stop it
with Ctrl+C when finished. The preview reuses the repository's MDB RTL, Cairo,
common theme, and dark theme CSS through relative paths; serve from the repository
root rather than from this folder. Cairo's existing CSS downloads its fonts, and
the common stylesheet references the existing site sky background. If those
resources are unavailable, the page falls back to Arial and a plain background.
The map and article text themselves are local. No new dependency is needed.

The authoring session's restricted preview server, derivation helper, screenshots,
and browser verification cases are in ignored `analysis/exodus-journey/`.
The older Markdown derivation helper is guarded against overwriting the HTML
source. Edit the HTML directly and validate its script with:

```powershell
node --check content/ma3lomat/exodus-journey/tour.js
```

The session-local helpers are not release dependencies or committed test
deliverables. Future library integration must derive publication HTML and clean
MDX from the approved HTML, preserving the user's edited wording and the
facts/interpretation breaks.

## Approved editorial and interaction decisions

- General library readers; accessible Egyptian Arabic; external narrator.
- The draft's three phases: Egypt to Sinai; departure from Sinai to the first
  Kadesh visit and the spies; wandering and return to Kadesh through Moab.
- School blue, Ma3lomat gold, and existing purple distinguish these phases.
  Phase numbers, names, and numbered stops accompany color.
- Seventeen selected places/events, with all 42 Numbers 33 stations listed
  separately. The bronze serpent and the battles are event stops, not additions
  to the 42-item count.
- A full-map initial view; direct marker/list selection; bounded Previous/Next;
  full-map reset and Escape. The last stop stays the last stop.
- No audio, quiz, practice stage, completion state, or reflection CTA.
- The approved closing paragraphs are preserved verbatim in both source and
  preview. The map has no autoplay and no invented detailed wandering route.

Without JavaScript, every explanation is visible as ordinary article content.
With JavaScript, only the chosen explanation is shown next to the map on desktop
and below its navigation on mobile. During an active phone tour, the map,
Previous/Next controls, and explanation fit within one viewport. The explanation
scrolls independently; changing stops restores its scroll position to the top.
The page aligns to the fitted stage on entry, then remains stationary during
Previous/Next navigation. Short landscape views place map and controls alongside
the card to preserve reading height. The complete station list and reflection
remain ordinary reading content in both modes. Printing reveals all explanations
and restores the map overview.

## Source provenance and factual corrections

- User-supplied three-page PDF:
  `[shamamsaMEF][Content] معلومة - محطات رحلة خروج بني إسرائيل.pdf`.
  SHA-256: `39ecac9ee55012b058cc8d7b04e11c9b83809a5b229121b8730785b570814702`.
  The source PDF is unchanged and is not copied into this folder.
- Visual reference:
  <https://assets.madraset-elshamamsa.com/images/articles/SefrSummary/Exodus/5orogMap.jpg>.
  Used as a conceptual reference, not embedded or traced as the delivered image.
- Interaction reference: Iconostasis, lesson 1020, and
  `docs/Platform/elearning-iconostasis-activity.md`. No existing lesson code or
  official lesson behavior is changed.
- Spiritual source from the PDF: Fr. Luke Maher's Numbers 33 talk, linked in the
  article references. It is identified as the draft's source; this work does not
  claim to have transcribed or independently reviewed its recording.
- Biblical references use the Arabic Van Dyck text. Supporting references to
  St-Takla's dictionary and Fr. Antonios Fekry's Numbers 33 commentary are linked
  in the article. John is `book=53` in that site's chapter URLs, not `book=43`.

Corrections: 50 becomes 42 stations; Rameses, Succoth and Etham precede the
crossing; arrival at Sinai in the third month is distinguished from departure
in the second year; Deuteronomy 2:14's 38 years run from Kadesh to the Zered
crossing rather than being dated precisely between two Kadesh visits.
Sihon's battle is associated with Jahaz and Og's with Edrei, rather than assigning
them to Dibon Gad and Abarim. The two water-from-the-rock narratives and the two
quail narratives remain distinct. Elim's apostolic symbolism is marked as
interpretation. The identity/location of Rithmah is qualified.

Every map position is schematic. Both Kadesh visit callouts point toward the same
schematic location; this is the article's narrative grouping, not an archaeological
claim. The purple connecting line summarizes the final-stage order; the wandering
period is a labelled area without a fabricated loop. Sea crossing, Sinai, Hor,
and other uncertain locations are not presented as surveyed coordinates.

## Scoped CSS and map exceptions

MDB provides the article container, card, grid, spacing, breadcrumb, badge,
buttons, and reading layout. Custom rules are needed for:

- SVG geography, positioned markers, a clipped camera, and responsive pan/zoom.
  MDB has no geographic hotspot/camera component. Geography remains physically
  left-to-right even while the surrounding article is Arabic RTL.
- Collision-free 44px marker buttons. On narrow views, the nearest available
  button position gets a leader line to its original geographic point.
  Markers and leaders pause visually during camera transitions, preventing
  clicks on moving targets. The stop list remains available throughout.
- Named phase colors bridged to existing site tokens, selected states, readable
  contrast, focus outlines, Arabic heading wrapping, and prose line height.
- Responsive station columns and print/no-JavaScript reading behavior.
- A small dark-mode geographic palette. It uses existing dark surface and ink
  conventions instead of changing shared theme styles.

The overview camera is unscaled; selecting a stop zooms to 1.7 with bounded
translation. A newer selection cancels earlier camera work; resizing recomputes
the camera and marker placement. Reduced motion changes the camera immediately.
The preview theme control is local and never persists or updates site preferences.

## Illustration and phone follow-up

The user approved original illustrations with `PLAN_APPROVED` and required their
content to agree with the biblical verses. Each subject is mapped to its cited
passage in the media manifest. Key distinctions include dry ground at the sea
crossing, a separate calm sea camp, two stone tablets, white manna, quail at
Kibroth-hattaavah, the grape carriers, the two rock-water episodes, and transfer
of Aaron's garments. Places without a separate recorded event use quiet camp or
landscape views. Elim is a partial view rather than an assertion about the number
of springs/palms shown. Tablet marks are decorative, not an attempted quotation.
Faces, clothing, terrain, and buildings are illustrative, not archaeological
reconstructions or historical portraits.

The new high-definition photographed reference map is used for consultation;
its file and the existing source diagram are unchanged. The original vector map
remains schematic.

Only the active stop's map image is displayed, after its image loads. It is 88px
on desktop, 64px on phones, or 48px in a short map viewport. A leader connects it
to the geographic point; its area is reserved when arranging 44px marker targets.
It pauses visually during camera motion and disappears in the full-map view.
The card repeats the same source file with descriptive alt text. Its visible
illustration caption was removed at the user's request. Failed artwork hides the image while preserving the text
and navigation; stale image events cannot replace a newer selection.

MDB continues to own buttons, cards, grids and spacing. Additional scoped CSS
is necessary for image placement, independent card scrolling, and a viewport-fit
tour stage: MDB has no corresponding geographic camera component. Phone layout
uses a docked reading area rather than covering the map's labels. Short landscape
views use two columns. The camera fits the SVG's native aspect ratio before
zooming, including when the available viewport changes shape.

The HTML includes each image's relative path and alternative text. Local media preparation is
in ignored `analysis/exodus-journey/prepare-media.py`; it only derives optimized
copies from preserved generation PNGs. These session-local helpers and new
verification cases remain outside release inputs.

The follow-up checks cover 320×568, 360×640, 390×844, 540×720, 640×360,
and 844×390 in both themes, plus the original tablet/desktop checks. All 18
image pairs decode and share the same source path. Map images remain within
their viewport, controls retain 44px height, and Next/Previous preserve page
position. Card scrolling, new-stop scroll reset, reduced motion, and failed-image
text fallback are checked separately. The existing site build also passes.

The 2026-10-08 editorial pass preserves the user's updated Markdown prose and
first title, and adds concise place/event summaries to the other tour titles.
Card images are now 144px on desktop and 96px on mobile; map thumbnails keep
their existing small sizes. The user's explicit `<br>` and lightbulb element
are rendered instead of escaped. The local renderer permits only those known
inline elements and keeps other raw HTML escaped. The bulb uses an inline SVG
with the supplied classes, avoiding an additional icon-font dependency. Its
pseudo-element is suppressed to prevent a duplicate glyph when the site loads
Font Awesome. Fitted mobile reading and navigation remain unchanged.

The subsequent HTML-authority revision preserves the user's additional edits,
removes the sea-camp and Abarim tour stops, and closes with the Lord's message
conveyed through Moses in Moab (Numbers 33:50–56), following the preserved
reference PDF's closing discussion. This is a final event stop in the same area,
not an additional Numbers 33 camping station. The complete list still has 42.
Cards, markers, stop buttons, and the standalone SVG are renumbered consistently.

Font Awesome Free 6.5.1 is loaded from the fixed-version cdnjs stylesheet. The
site-hosted stylesheet returned 200 but its relative solid-font requests failed;
the preview therefore uses the verified external delivery source. The earlier
inline-SVG/pseudo-element override is removed. The new references are the
school's Exodus and Numbers summaries and Fr. Luke Maher's Exodus panorama.
The malformed trailing period on the supplied Numbers URL is corrected.

## Verification and release boundary

Local checks cover source/preview prose and reference parity, 17 stops, all 42
station names, direct marker selection, bounded navigation and reset, keyboard
and Escape, rapid choices, no-JavaScript reading, reduced motion, runtime errors,
and 360/768/1280px light/dark layouts. Temporary cases are not committed.

The site's required build command is:

```powershell
Set-Location madraset-elshamamsa.com
npm run build
```

This checks the existing site pipeline. The approved integration now provides
the native PHP wrapper, optional template hooks, a review-only migration,
durable content-repository HTML/MDX, and an exact 21-object release inventory.
See the website's `docs/Platform/exodus-journey-publication.md` and the content
repository's `PUBLICATION.md` for the paired release order. SQL execution,
CDN uploads, activation, and search/RAG updates remain separate operations.

Integration verification additionally covers native PHP syntax, real HTTP 404
and CSP behavior with output buffering disabled, the actual fixed navbar,
8 native layout/theme combinations, touch/keyboard/rapid navigation,
reduced motion, host-theme preservation, missing-PDF controls and no-JS reading.
The fixture uses in-memory doubles and intercepts public statistics APIs.
Website build passes; content MDX regression tests and type checking pass.
The content Next production build and post-processors pass using Webpack.
Default Turbopack rejects the worktree's external dependency junction; this
local setup limitation requires no committed build/configuration change.

The native wrapper uses the existing site's Font Awesome bundle and includes
only its tour CSS/JS. The standalone preview retains its verified cdnjs link.
SVG style selectors are scoped so the map's `.small` rule cannot affect the
site shell. The mobile stage reserves the measured native fixed-header height.

The operator-confirmed native article ID is 21. The wrapper uses the existing
ID lookup, so its direct URL can be previewed with `toPublish=0`; that flag
controls the General.php listing. Merging the content source does not upload
the native fragment or images. The exact 19-object content release remains a
separate operation; a missing All.txt produces an empty body in the PHP template.
## Production visual correction

The static cover now uses the user-supplied light-mode `overview-light.png`,
copied byte-for-byte and recorded in `media/manifest.json`. The standalone SVG
root carries `class="exodus-map"` so its scoped styles render correctly.
The interactive map remains theme-aware.

The website's production CSS purge scans this committed article HTML snapshot.
That retains MDB `.col-lg-5` and `.d-sm-none` on every build, keeping desktop
columns on one row and showing exactly one responsive label per button.
Two fresh builds produced identical CSS. Verification now uses the compiled
bundle, with explicit same-row checks at 1280/1600/2248px and mobile continuity.
Keep this snapshot synchronized with editorial source changes in the content repo.

The new content inventory contains 20 objects; the exact image delta is the
corrected map.svg and new overview-light.png. All.txt and event illustrations
are unchanged. Corrected media uploads and the cover URL SQL update remain
separate release steps. See the website's visual-corrections document and the
content repository's PUBLICATION.md. No corrected images or SQL were applied.

## Print-only view

Print from light mode using Ctrl+P and Save as PDF, preferably A4 portrait with
browser-added headers/footers disabled. A full-map figure is hidden on screen
with `d-none d-print-block`; `d-print-none` omits the interactive map column.
Printing expands the existing 17 explanation sections, all 42 station entries,
reflection and references without maintaining duplicate editorial prose.
Closed native accordions are expanded; controls and unrelated chrome are hidden.

Event images now load eagerly so Chromium includes all 17 in the PDF. The
overview PNG and image bytes are unchanged. Two eight-page light-mode previews
were rendered/reviewed, from overview and selected/collapsed states, with 17
event images and one full-map image embedded. No-JS print visibility also passed.
Printing preserves the active on-screen stop. MDX reading content is unchanged.

The existing source scan retains the print utilities on fresh production builds.
The website's stylesheet URL is versioned for this update. The release delta is
All.txt plus tour.css; shared/code CSS follows normal website deployment, while
the new body still needs separate exact-object publication approval. No print
body upload or SQL operation has been performed. See the website print-view doc.
