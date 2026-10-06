# Incense interactive lesson

Date: 2026-10-05. Status: local implementation for human review; no commit, PR, upload, publication or deployment.

## Source and ownership

The user selected البخور, retained the previously approved MDX, chose the original photograph plus simple teaching diagrams, and selected narration enabled only after child interaction. `PLAN_APPROVED` and `ARCHITECTURE_APPROVED` authorize this scoped implementation. They do not approve the new presentation/media, scripts/listening or production uploads.

Source: `L2-Primary-1&2.docx`, printed pages 11–12, SHA-256 `8ba245aa97ebff4f7987a212c48c79f425f483f78d83e84e502658718d2accb6`, approved in Batch 3 on 2026-09-05. Locked content base: `7fd9aca22f1c7d7e0807fc60de6cf1800d4b8854`; site base: `40d7b493c634fc370af2592a7ee3d20d4c5c5fd9`. The current DOCX differs and was not substituted. Original curriculum and both main checkouts remain unchanged.

The content repository owns `content/elearning/activities/incense.html` and the retained approved MDX. The website fragment is an identical preview mirror. The content review ledger accounts for 22 complete teaching units, five objectives, four headings, the original photograph, all list numbering/cross markers, emphasis, citations and liturgical excerpts, and the article reference. No wording correction or new Coptic teaching is introduced. Source spelling remains unchanged; narration summaries are separately reviewed additions.

Existing canonical path: `content/elearning/taqs-primary-1-2/taqs-primary-1-2-incense.html`. The reader ID must be confirmed against this path during a later read-only production preflight. No SQL, new course or LMS contract is needed.

## Behavior

Four freely selectable stages: start, discover, practice, review. The opening teaching remains outside the tour. Eight ordered/directly selectable stops cover presence, warmth/self-giving, fragrance, ascending prayers, Old Testament, New Testament, incense rounds, and remaining liturgical uses. The last Next leads to practice; review links back to teaching and practice. Official completion and next-lesson navigation remain reader-owned.

Six picture-led MCQs use Conversation's native MDB answer buttons, immediate complete explanatory feedback, polite live regions, focus retention and unlimited retries. There is no separate check button or penalty. Five spoonfuls and full/half rounds use legible diagrams; routes are schematic, not an exact parish itinerary. No child fire-handling exercise is included.

Only correct practice IDs persist under `el-incense-completed-v1`; other-tab completions merge, malformed values are filtered, and denied storage falls back to memory. The activity makes no LMS API calls. The existing reader may mark a logged-in lesson `in_progress` on opening; answering practice does not create further completion/point requests.

MDB 8.2.0 supplies cards, grid, spacing, buttons and theme tokens. Existing compiled `col-lg-6` utilities provide the desktop image/teaching columns; no PurgeCSS change is needed. Scoped CSS covers image sizing, 44px targets, focus, selected/feedback states and minimal important overrides of the site's inherited dark colors, with the existing `--el-primary-strong` token for legible dark secondary buttons. Specific guide sizing overrides the more-specific shared reader media selector. SVG teaching diagrams use a stable light ground with sufficient contrast in both themes; HTML supplies labels.

Mobile/tablet order is image, Previous/audio/Next, then complete teaching in normal page flow. The existing Iconostasis viewport-clearance pattern fits the image/navigation between the fixed site header and sticky reader footer. All stages remain accessible without JavaScript, with source teaching and question-answer disclosures intact. Reduced motion disables transitions and smooth scrolling. No continuous animation or ambient sound is added.

## Media and narration

Nine review images live under website `cdn/images/elearning/incense/`: the byte-identical source photograph, `guides-v1.webp`, and seven SVG teaching diagrams. The guides are a lossless WebP re-encoding of the existing Iconostasis `guides-tour-v1.png`; no new characters or saint faces were generated. The source image is 750×422; guides 1448×1086; diagrams 640×400. All hashes, bytes, dimensions, alt text and R2 keys are in the content repository's `migration/elearning/incense-media.json`.

Eight scripts and numbered `1.m4a`–`8.m4a` handoff names are in `migration/elearning/incense-narration.md`. Recordings have not been supplied, so no empty or synthetic audio files are created. Playback failure displays a plain retry message while teaching remains available. Human script approval, actual recordings, full decode/browser playback and independent listening approval are still required.

One lazy player starts only after a stop/navigation gesture. Narration is enabled each visit with no opening autoplay; the toggle stops it immediately, and replay explicitly re-enables and restarts the current clip. Navigation, page hiding and page exit stop and invalidate pending playback. Old promises cannot revive prior recordings. Image failures display an accessible description.

## Local verification

Temporary checks, PHP fixture, localhost mock-API server and screenshots stay in ignored `.worktrees/incense-review/`, outside either release input. No new agent verification checks are committed or uploaded.

- Source-retention check: all 22 teaching units, objectives, headings and reference unchanged; inert fragment; identical canonical/mirror/photo bytes.
- Interaction check: navigation/focus, immediate feedback, unlimited retries, local progress, denied storage and gesture-only audio/mute.
- Pipeline check: canonical mapping, exact override, removal restores the same key without deletion, malformed unit IDs and stale output rejected.
- PHP reader syntax passed; website `npm run build` passed with the lockfile Vite 8.2.1 runtime.
- Real-reader Chromium checks passed for 360/768/1280px in both themes, all eight stops and six MCQs, keyboard, audio failure, one player, local persistence, no additional LMS marks, no overflow and no-JavaScript source retention. Desktop side-by-side layout was reproduced and verified after using the shipped MDB grid utilities.
- Existing content eLearning suite: 71 passed, one unrelated failure (`L5-E3dady.docx` has 36 Heading 2 lessons; existing test expects 37). No curriculum/test change was made to hide it.
- Full content build compiled and typechecked, then failed during unrelated article-category static export after repeated 60-second timeouts (`/categories/البولس` was the final failing route). Existing metadataBase warnings remain. A lesson-only selective build is local verification, not evidence that the full content build passes.

- Content validation passed (20 records, six courses, ten Coptic reviews); both existing article regression tests passed.
- Scoped eLearning build passed for all 15 lesson routes, followed by the existing fragment fixer/postprocessor and all seven canonical-output checks. An ignored local helper passed the Windows relative route path directly to Next's build API because the selective CLI does not categorize `src/app` and normalizes separators differently. This does not alter project configuration or prove the full article build passes.
- Additional Chromium checks passed for touch at 844×390, actual header/footer clearance, runtime reduced-motion changes and image failure. Secondary button text contrast measured 6.76:1 in light and 8.82:1 in dark after a scoped existing-token correction. Stale audio failures cannot overwrite the current stop; page exit stops audio; cross-tab progress filters invalid IDs.
- Existing publisher dry run from an isolated one-file staging directory planned exactly `content/elearning/taqs-primary-1-2/taqs-primary-1-2-incense.html`, HTML charset UTF-8, max-age 300; one object, no deletes. Nothing was uploaded.

Final production playback, production lesson identity and supplied audio content remain unverified. Cross-browser verification beyond Chromium and human assistive-technology review remain pending.

## Separate release checkpoints

1. Obtain scoped human approval of the interactive teaching/questions, artwork/alt text, scripts, and listened-to recordings. Preserve dated approvals in the content review record.
2. Reviewed website PR and existing CD: inspect actual Linux-generated Vite keys plus all entries uploaded by `site-cdn-assets.json`, including unchanged objects; obtain exact `MIGRATION_APPROVED` before triggering the reviewed set. New unbundled keys are `static-js-css/elearning/elearning-incense.css` and `.js`, `public, max-age=14400`. Verify CD/assets before switching content.
3. Reviewed exact media set: existing individual R2 object-copy operations only, using the inventoried `images/elearning/incense/` and `audio/elearning/incense/` keys with correct MIME types and immutable caching. Missing/unapproved recordings are excluded. Obtain a separate `MIGRATION_APPROVED` immediately before each reviewed set. Do not introduce an uploader/workflow or broad sync.
4. Separate reviewed content PR: build/postprocess, verify complete canonical output, back up current production bytes/metadata, stage exactly one lesson HTML, and use the existing no-delete publisher under `content/elearning/`, `text/html; charset=utf-8`, `public, max-age=300`. Obtain a fresh `MIGRATION_APPROVED`. Pipeline script changes can flag broad sync; never dispatch the broad content workflow for this lesson.

Each inventory records bucket, endpoint, credential source without values, exact keys, source paths, bytes, hashes, MIME/cache metadata and previous-object metadata. Report uploaded/failed counts and `deleted 0`. No SQL is planned; any later SQL proposal requires separate `SQL_APPROVED` and is never auto-executed.

## Rollback

Restore backed-up production lesson bytes first, with original MIME/cache metadata, through a separately approved upload. Durable rollback to ordinary MDX coordinates removal of the override, registry entry, publish mapping and reader integration in reviewed PRs. Existing media and browser-local progress remain in place. No deletion-based rollback.


## Revision 2 — approved visual and learning revision

The user supplied PLAN_APPROVED for the revision plan. This supersedes the earlier visual layout and six-question practice described above; source and publication boundaries remain intact.

Opening has no images and all five source objectives are expanded. A connected eight-thumbnail gallery sits above eight distinct scenes. Selected thumbnail, full image, short explanation and narration change together through thumbnail selection, Previous/Next, RTL touch swiping or keyboard arrows/Home/End. There is no gallery library or slideshow autoplay. The original photograph appears only once in the complete source-reading section under review; all 22 teaching units, four original headings, full lists/emphasis/citations/excerpts and reference remain there. Decorative † is removed by explicit user instruction, and the source MDX is unchanged. Without JavaScript the source disclosure remains open.

The scenes show a praying congregation, charcoal inside a recognizable chained censer, a spoon adding incense, smoke rising to the sky, Aaron offering incense in the Holy Place before the Tabernacle veil, the Magi's frankincense gift, a priest walking among the people, and a priest incensing at the sanctuary. Three censer SVGs have finite smoke/glow/spoon movement; four illustrations have subtle SVG smoke overlays and the Magi scene a brief gentle star glow. All motion has still reduced-motion states. No repeated bishop photograph in the tour, no abstract route diagrams and no opening characters.

Five compact two-choice questions replace the earlier practice: incense added, rising prayers, Aaron's location, frankincense gift and priest's incense round. Feedback stays immediate, explanatory and retryable. Only ascent remains from the old question IDs; retired IDs are filtered under the existing local key. Official LMS state stays reader-owned.

The active media inventory contains eight new versioned scene assets plus the unchanged source photograph. Five generated PNGs were losslessly converted to WebP; decoded RGBA hashes match. Retired local assets remain untouched and are excluded from the new upload set. Revised short scripts keep 1.m4a–8.m4a handoff names; recordings remain absent. All new artwork, summaries/questions, alt text, scripts and listened-to recordings await human approval. Production upload sets remain separate.

Revision checks: source retention/mirror/photo bytes, website build, existing content validation and both regression tests passed. Existing postprocessor and all seven canonical-output guards passed. Chromium verified 360/768/1280 in both themes, actual RTL touch swipe, thumbnail/image matching and selected-thumbnail visibility, keyboard focus/arrows/Home/End, five questions, no-JS source retention, short-screen clearance, image/audio failure and local progress. The prior unrelated full-content build and L5 count failure remain unresolved. Temporary helpers stay ignored outside release inputs.

Final revision verification also passed all 11 existing postprocessor/publish guard/publish-set/publisher tests. The isolated publisher dry run remains exactly one Incense HTML object, no deletes. Real touch navigation and reduced-motion overlay states passed after final changes.


## Revision 3 — corrected liturgical artwork

User supplied PLAN_APPROVED for all eight corrections. Current canonical/mirror SHA-256: `d4cefe31645844f88811a2fc251d7b54a63f3ce27020790d4e6f9d1fa4f7ce57`.

Eight new versioned v3 WebP scenes replace all prior tour artwork: cloud pillar leading Israel; faithful Orthodox censer with charcoal/incense; priest placing incense with the dedicated spoon from the box and male deacon holding the censer in his anatomical right hand; censer on its stand before حضن الآب; Aaron at the incense altar before the veil with lampstand left and showbread table right; Magi offering frankincense inside a house; priest in white tunic and الطيلسانة moving toward the sanctuary among separated congregation; priest in those same vestments incensing at the sanctuary doorway.

The church scenes use the actual Iconostasis lesson gallery-overview-v1.webp and Service Vestments priest-v1.webp as image-edit references. The camera faces the sanctuary, so the northern side is viewer-left and southern viewer-right, matching the source photograph. Women/girls wear ordinary clothing/headscarves, not liturgical tunics. Reference hashes, exact generation prompts, original PNG paths/hashes, output bytes/dimensions and pixel verification are in the media inventory. Aaron's initial fixture-count errors were corrected before integration: seven lamp flames and two stacks of six loaves.

Short teaching, image alts, narration and five existing question visuals match the corrected scenes; full source MDX and all 22 source-reading units remain unchanged. Seven scenes have subtle finite SVG smoke/cloud overlays with reduced-motion stills; there is no star overlay inside the Magi's house. Original photograph remains once in the source-reading section. All prior local artwork stays preserved and excluded from the active nine-image upload set (eight v3 scenes plus original source photograph). Eight recordings remain absent.

Human accuracy/artwork/alt-text, script and listening review remain pending. Plan approval does not authorize publication. Existing website CD, exact media uploads and isolated one-lesson content publication remain separately reviewed, with a fresh MIGRATION_APPROVED for each upload set. No commit, PR, upload, publish or deployment.

Revision 3 verification: website build, content validation, all seven canonical outputs and 11 existing scoped publication tests pass. Source/mirror retention, all five questions, storage/audio interruption, real-reader responsive/theme/touch/keyboard/reduced-motion/no-JS checks pass. Isolated publisher dry run plans one object and no deletes. Existing full-content build and L5 count limitations remain unchanged.


## Revision 4 — user reference compositions

User supplied PLAN_APPROVED. Current canonical/mirror SHA-256: `33ad94493fbd00f45a7ccaeabf8ace0844b7c234c2569beecc21b7d65cd9857c`. Only presence-v4.webp, warmth-v4.webp and fragrance-v4.webp replace their v3 equivalents; all five other scenes and the source photograph remain unchanged. The cloud rises over the Tabernacle in its courtyard and surrounding desert camp. The censer is suspended with its lid raised on the chains, revealing charcoal and resin. The incense action uses the existing Service Vestments priest and young boy deacon avatars: priest holds the incense box and dedicated spoon; deacon holds chains in his right hand and supports the foot with his left, following the new photograph reference.

Linked thumbnails and the incense practice image use the replacements; scene motion follows the new compositions. Alts and short narration match them. All 22 original teaching units and the approved MDX remain unchanged. Original PNGs and previous versions are preserved. Three user-provided third-party images guide new illustrations only; they are excluded from published assets. Exact prompts, reference hashes, generated/output hashes, dimensions and lossless pixel verification are recorded in incense-media.json.

Human artwork/accuracy, alt text and script approval remain pending; eight recordings are still absent. Active media set remains nine images (three v4, five v3, original source photograph). Website CD, scoped media and isolated single-lesson content publication require separate reviewed release sets and MIGRATION_APPROVED. No commit, PR, production upload, publication or deployment.

Revision 4 verification: website Vite build, content validation, all seven canonical-output guards and all 11 existing scoped publication/postprocessing tests passed. The ignored source-retention check passed all 22 units and identical mirror/source-photo bytes. Local Chromium checks passed both themes at 360/768/1280, short landscape, actual RTL touch swipes, selected-thumbnail linkage/visibility, keyboard focus/arrows/Home/End, five short questions, unlimited retries, audio error/interruption, browser-local progress, no extra LMS marks, reduced motion, image failure and no-JS source reading. Source PNG and WebP decoded RGBA hashes match for all three replacements. The existing publisher dry run plans exactly one Incense HTML object and deleted 0. Prior unrelated full-content build timeout and L5 source-count test failure remain unresolved; this revision does not change them. Temporary checks/screenshots remain ignored outside release inputs.


## Revision 5 — approved order, ritual detail and motion

User supplied PLAN_APPROVED on 2026-10-06. Canonical/mirror SHA-256: `e644bc4fd5905a11a594da5f570beb915209e98ed628113274093b12dabb03a0`. Tour order is presence, old-testament, new-testament, prayers, warmth, fragrance, rounds, liturgy. Thumbnails, numbering, navigation, missing-recording delivery filenames and numbered scripts follow this order; stable practice IDs remain unchanged. Five new v5 images correct furniture arrangement, close censer smoke, priest left hand holding censer/right hand adding incense and deacon right hand holding box, white priest socks, and frontal liturgy incensing. Supplementary wording uses يد بخور; approved source MDX and all 22 teaching units remain unchanged.

Scene-aligned decorative smoke/cloud and glow overlays run once for four seconds, with reduced-motion stills. Previous assets/PNGs remain preserved for rollback. Active image set is five v5 scenes, two v4 scenes, Magi v3 and original source photo. Eight recordings remain absent, with all human artwork/alt/script/listening approvals pending. Exact prompts/reference/source/output hashes and lossless verification are in incense-media.json. Aaron bread count was repaired before integration. No commit, PR, upload, publish or deployment; reviewed website CD, scoped media and isolated single-lesson content upload retain separate MIGRATION_APPROVED checkpoints.

Revision 5 verification (2026-10-06): website Vite build, content validation, all seven canonical-output guards and 11 existing scoped publication tests pass. All 22 source units, mirror and original photo retained. Chromium verifies 360/768/1280 and both themes, short landscape, actual RTL touch/keyboard navigation, matching selected thumbnails/images, five short MCQs/unlimited retries, storage/audio failure and interruption, no extra LMS completion marks, image fallback and no-JS source reading. Revision-specific check confirms exact requested order, numbered narration/delivery mapping, يد بخور wording, visibly changing SVG transform, four-second duration/one iteration, zero overlay opacity after completion and no animation in reduced-motion mode. Five source PNG/WebP decoded RGBA hashes match. Existing publisher dry run plans one Incense HTML object, deleted 0; nothing uploaded. Earlier unrelated full-content build timeout and L5 source-count failure remain unresolved. All temporary verification files/screenshots remain ignored outside release inputs.


## Revision 6 — top-hook grips and altar orientation

PLAN_APPROVED authorizes two v6 scene replacements. Incense addition shows priest before altar, left hand holding top hook/right hand adding يد بخور, deacon holding box at altar right. Liturgy shows priest from behind facing altar/حضن الآب, deacons beside him, women behind to his right and men behind to his left. Thumbnails, incense question image, alts, short narration and scene smoke coordinates match. Six other scenes, tour order, stable practice IDs, audio defaults and shared player unchanged. Canonical/mirror SHA-256: `b3b382790a1d76b03a869bcf207ff460a32f5aca41986378ebe8fd298206f694`. All 22 teaching units and MDX retained; previous assets preserved for rollback. Active nine-image inventory contains two v6, three v5, two v4, Magi v3 and original photograph. Two source PNG/WebP decoded hashes match. Exact prompts/references/hashes recorded in media inventory. Human artwork/alt/script/listening approval remains pending; eight recordings absent. No commit, PR, upload or deployment; separate reviewed production sets still require MIGRATION_APPROVED.

Revision 6 verification: website Vite build, content validation, seven canonical-output guards and 11 existing scoped publication tests pass. All 22 source units, identical mirror/source-photo and unchanged approved MDX retained. Local reader checks pass both themes at 360/768/1280, RTL real touch/keyboard navigation, linked thumbnails, media errors, one narration player/interruption, five MCQs with retries, local-only progress and no-JS source reading. Requested tour/audio order unchanged. Smoke motion changes visibly, runs once for four seconds, settles and disables under reduced motion. Two source PNG/WebP decoded hashes match. Human artwork/alt/script/listening review still pending; eight recordings absent. Earlier unrelated full-content build timeout and L5 count failure remain unresolved. Temporary checks remain ignored outside release inputs.


## Revision 7 — reference altar and close rear camera

PLAN_APPROVED authorizes two v7 replacements. Both scenes use the actual Raf3B5or.jpg altar, white draping, side sanctuary arches and حضن الآب mural as reference. Incense scene retains avatars, correct hook/hand positions and right-side deacon. Liturgy uses the actual Iconostasis photograph for doorway/screen framing, with a close camera directly behind the priest; no other people visible. Linked thumbnails, practice image, alts, narration and smoke coordinates updated; description of flanking deacons removed. Canonical/mirror SHA-256: `d8fd052a426bf30eea756312ffbf7f4aaa6d208c7e2eb48909fff76bee851a79`. All 22 source teaching units, approved MDX, tour/audio order and shared-player behavior unchanged. Active image set is two v7, three v5, two v4, Magi v3 and original source photograph. Previous media preserved for rollback. Reference/source/output hashes and exact prompts recorded in incense-media.json; two lossless decoded PNG/WebP matches. Human artwork/alt/script/listening approval pending; eight recordings absent. No commit, PR, production upload or deployment. Reviewed website CD, exact media and isolated one-lesson content upload remain separate MIGRATION_APPROVED sets.

Revision 7 verification: website Vite build, content validation, seven canonical-output guards and 11 existing scoped publication tests pass. Source retention check confirms all 22 units, identical mirror and original photograph; approved MDX has no diff. Local PHP reader checks pass both themes at 360/768/1280 and landscape 844x390, keyboard/touch controls, media errors, one narration player/interruption, five short MCQs with retries, local-only progress and no-JS source reading. Four-second smoke runs once, settles and disables under reduced motion; updated scenes inspected in tablet screenshots. Both source PNG/WebP decoded hashes match. Existing publisher dry-run plans exactly one lesson HTML object with no deletes. Earlier unrelated full-content build timeout and L5 count failure remain unresolved. Human artwork/alt/script/listening approval pending; eight recordings absent. Checks remain ignored outside release inputs; nothing committed, uploaded or deployed.


## Revision 8 — close incense addition and covered rear hair

PLAN_APPROVED authorizes fragrance-v8.webp and liturgy-v8.webp. Following user clarification, priest moves two steps right from sanctuary entrance, looks at censer and faces nearby deacon at altar right edge; deacon approaches at priest right with box beside censer. Liturgy taylasana covers rear hair, with previous camera/altar/Iconostasis preserved. Linked thumbnails/practice, alt text and smoke positions updated. Original 22 source units and MDX unchanged; v7 media retained for rollback. Canonical/mirror SHA-256: `a090c184be02f9177cf1f7c8242ca348c3205fb1d062ebdde630c0de437bb0c3`. Exact built-in ImageGen prompts, reference/output hashes and lossless decoded PNG/WebP matches recorded in incense-media.json. Human artwork/alt approval pending; eight recordings still absent. No commit, production upload or deployment.

Revision 8 verification: website Vite build, content validation and seven canonical-output guards pass. All 22 source units, identical mirror and original photo retained; approved MDX has no diff. Local PHP reader checks pass both themes at 360/768/1280, keyboard controls, eight scene decodes, five short MCQs/retries, local-only practice progress, one player, narration failure and no-JS reading. Four-second smoke changes visibly, settles once and disables under reduced motion. Both revised images inspected in tablet screenshots; PNG/WebP decoded hashes match. Existing publisher dry-run plans exactly one lesson HTML with no deletes. Existing scoped tests passed revision 7; publication scripts unchanged. Earlier unrelated full-content build timeout and L5 count failure remain unresolved. Human artwork/alt/script/listening approval pending; eight recordings absent. No commit/upload/deploy. Verification helpers remain ignored outside release inputs.


## Revision 8 release preparation — 2026-10-06

User requested deployment of the reviewed revision 8. This accepts the current teaching/practice/artwork/alt text for release preparation, preserving original approved MDX. Eight narration recordings are absent and excluded; audio retry/readable fallback remains. Website and content PRs are separate. Website merge triggers existing CD including Vite and all ten unbundled manifest assets, so merge waits for its exact MIGRATION_APPROVED inventory. Nine active image files are included in website PR for durable review; old local variants stay outside release. Media is copied individually to exact inventoried keys. Content workflow is not dispatched: isolate one Incense HTML and use existing no-delete publisher only after fresh MIGRATION_APPROVED. Back up production HTML/metadata before replacement. No SQL or other lesson changes. Main worktrees/curriculum untouched. Earlier article-build timeout and unrelated L5 count failure remain disclosed.
