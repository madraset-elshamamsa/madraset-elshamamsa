# Holy Week 1019 — illustrated road to Resurrection

> Last updated: 2026-10-23 | Status: Holy Week content accepted; publication pending

## Presentation and ownership

Reader1019 keeps its existing `taqs-e3dady/taqs-e3dady-holy-week-rite.html` identity. The user requested local implementation, then clarified two levels: days of the week followed by events of the selected day. A further PLAN_APPROVED on2026-10-22 authorizes a winding road, more visual markers and reuse of article artwork. No course, lesson row, SQL, new artwork file, recording, upload, merge or deployment is added.

The content repository owns `content/elearning/activities/holy-week.html`, its review ledger and seven numbered narration outlines. The website's same-named fragment is a byte-identical preview mirror. Website integration comprises `elearning/js/elearning-holy-week.js`, `elearning/css/elearning-holy-week.css` and conditional loading in `elearning/Lessons/reader.php`.

Two additional entries in `madraset-elshamamsa.com/site-cdn-assets.json` are necessary for that existing CDN loading contract. They register only the lesson CSS/JS with the existing four-hour mutable cache policy. No deployment workflow or upload script changed. Registration is not publication authorization.

## Teaching and source review

- Curriculum: `L5-E3dady.docx`, printed7 / `L5-E3dady_v2.pdf` page8. Approved MDX is unchanged. All12 original curriculum units, diagram and references remain under «من المنهج»; their text matches the scoped current DOCX block.
- The current book hash differs from historical metadata. Historical DOCX bytes were not recovered, so cross-version block equality is not claimed. Exact hashes and the accepted current-page scope are in the content ledger.
- Additional teaching comes from [ترتيب أسبوع الآلام](https://madraset-elshamamsa.com/articles/Taqs/Osbo3ElAlam.php). Its source/group hashes, parent/child mapping and explicit omissions are recorded separately from canonical curriculum teaching.
- Seven day stops contain26 event/hour choices:2 Sunday,2 Monday,6 Tuesday,3 Wednesday,6 Thursday,6 Friday and1 Saturday. Friday hours are liturgical reading groups, not modern clock times. Source day/night distinctions remain explicit.
- Substantive article prose/resources remain, including Tuesday/Friday introductions. The generic event heading becomes event navigation. Wednesday's explanatory fourth bullet stays with its third event. Malformed source list nesting is normalized without dropping Friday's final hours.
- Direct scripture blockquotes/numerical citations are excluded explicitly. Six existing first-party article image URLs are reused under the approved visual revision; no image is generated, cropped, edited or uploaded. Source artwork/watermarks remain intact and each teaching image has alt text, a caption and a link to its original. The user accepted the displayed teaching and rites on 2026-10-23; omitted source citation anomalies remain unresolved, and the original article is not corrected here.
- The accepted source infographic is intact and its curriculum section is openly visible. Article illustrations accompany Palm Sunday, feet-washing, Friday hours6/9/12 and Saturday’s anticipation of Resurrection. Four landmark thumbnails are decorative beside Arabic labels and symbols; meaningful teaching images retain descriptions. No derivatives, video, audio controls or recordings are introduced. Narration consists of unapproved text outlines.

## Interaction

Choose a day on the winding road, then an event. Seven stations lead to a separate Resurrection destination, which scrolls to the closing image/explanation without inventing an eighth curriculum day. The existing course104 map is a visual reference only; its progress and sound systems are not loaded. The explanation appears alongside the day rail, with day-level rites, hymns and resources in native disclosures. Five revision questions have immediate live feedback, unlimited retries and reset. Without JavaScript, all day/event teaching and answer explanations remain readable.

Selection, visited days, event choices and last practice answers persist only under `el-holy-week-progress-v1`. Invalid/blocked storage falls back to memory. Reset clears practice/navigation state. No activity code calls completion, points, quiz allowance or other LMS endpoints.

MDB8.2.0 supplies surfaces, spacing, buttons and paired theme colors. Scoped exceptions supply an inert three-path SVG road, landmark placement, current/visited borders, touch/focus targets, uncropped proportional images, contained scrolling and the space between real reader bars. The independently scrolling road sits beside selected teaching; Previous/Next sit beneath the road, freeing detail space. On phones the landmark image/symbol sits above its full Arabic label. Short-screen spacing is compact. Selection aligns immediately to avoid the site's global smooth-scroll race. Expanding explanations preserves both navigation levels.

## Verification

The ignored review server uses captured **actual guest reader HTML**, including header, content container and bottom action bar. Production scripts are removed: this is reader-chrome fixture evidence, not live implemented-reader or authenticated evidence.

| Evidence | Result |
| --- | --- |
| Ignored feature checks |12/12: source retention, navigation, persistence, storage failures, answer retries/reset, keyboard, image fallback, Friday scroll reset, same-key mapping, strict postprocessor validation and visible road/image structure |
| Existing content suite |71/72; unchanged baseline L5 heading count36 versus expected37 |
| Existing MDX regressions |2/2 pass |
| Content validation |22 review records,7 courses,11 historical Coptic reviews pass; Holy Week human content acceptance recorded separately on2026-10-23 |
| Full static build | Initial implementation passed 1155 routes. The 2026-10-22 export produced output without a captured exit code; its fixer processed 1122 article fragments and 17 lessons/105 assets, and all 12 guards passed. On 2026-10-23 a Turbopack rerun hit a local symlink boundary; Webpack compiled and typechecked, then separate attempts failed on an unrelated blog-route filesystem error and category-page timeouts. A fresh complete build exit remains unverified. The isolated one-HTML publisher and all 12 guards pass; tracked configuration is unchanged. |
| Output guard |All12 registered outputs match canonical fragments |
| Website Vite build / JS syntax | Local build and syntax pass; all seven Vite hashes match the release inventory. PR frontend CI was skipped by the existing path classifier. |
| PHP runtime lint | Website PR #166 CI passed on 2026-10-23. |
| Browser fixture |360×520 and844×390, both themes and Avva/Noto host preferences, selected Friday hour and expanded rites: no page overflow or bar overlap |
| Implemented live guest / authenticated LMS / physical device |Not tested |
| Full video playback |Not applicable; no lesson video |

The revised eight-combination matrix verifies all12 image instances load, current station stays within the road and reader bars clear the activity by approximately8px. Explanation space is at least181px portrait and100px short landscape. Browser Home/End navigation, repeatable demonstration, saved day/event after reload and the Resurrection link were exercised. Without JavaScript all7days/26events and the open source section remain readable. This Arabic-only activity adds no Coptic or changes to either font. Temporary scripts, captures and fixtures stay ignored under `.generated/elearning/holy-week/`, outside release inputs.

## Media inventory and acceptance

The ledger records hashes/MIME/byte counts for `Sha3anin.jpg`, `Cleaning_Feet.jpg`, `FaiEtavEnf.jpg`, `gholghotha.jpg`, `Takfin.jpg` and `qiama.jpg`, all HTTP200 image/jpeg. They remain existing `https://assets.madraset-elshamamsa.com/images/` objects; no new media path or publisher inventory is added. On 2026-10-23 the user explicitly accepted Holy Week 1019's seven-day and six-Friday-hour teaching, rites, five question/feedback sets, reused images and alt text, and previewed presentation. Historical whole-book DOCX equivalence remains unverified; the current printed page 7/PDF page 8 was reconciled to the retained teaching.

## Acceptance and eventual release

The [lesson pipeline](ai/skills/elearning-lesson-pipeline.md) and [checklist](elearning-test-checklist.md) remain applicable. The explicit teaching, liturgical, question, media and presentation acceptance is recorded in the content ledger. The 2026-10-22 export produced complete output, but its Next exit code was not captured. The 2026-10-23 reruns failed outside this lesson as noted above; the content repository has no pull-request CI workflow. A fresh complete build remains a release limitation to review alongside the guarded, byte-identical isolated HTML.

The registry fails closed for a missing/stale registered fragment. **Intentional rollback removes the override and registry entry together**; the postprocessor then renders unchanged MDX and publish-set mapping schedules the same existing key with no deletion. Accidental source loss stays an error.

The isolated lesson dry run schedules exactly `content/elearning/taqs-e3dady/taqs-e3dady-holy-week-rite.html` (65,264 bytes, SHA-256 `d6d34fc35192a6e3da3a344e837e505ec68a491a99d0cdf840fb3fa94d171d80`, `text/html; charset=utf-8`, `public, max-age=300`) and zero deletes. The existing public object was backed up locally: 3,793 bytes, SHA-256 `a74920d16b376b011118a86baf57e93cd60ca6831500b64b2554e0a4b3446f34`, with the same MIME/cache. Restoring those bytes to the same key is the immediate content rollback; removing the override and registry entry together restores the unchanged MDX durably.

The normal website deployment copies all 22 manifest CDN assets with four-hour cache, plus seven hash-named Vite outputs with one-year immutable cache. Two manifest objects are new: `static-js-css/elearning/elearning-holy-week.css` (9,008 bytes, SHA-256 `3fee4e398024e6402bfec11d25154d4bf9818d176b4f2f83cc70af12ad28b6ce`, `text/css; charset=utf-8`) and `static-js-css/elearning/elearning-holy-week.js` (13,349 bytes, SHA-256 `fd392749993b2bc4ef4d80544071a7351c078c00615e130d0c77f5db8c0d8c41`, `text/javascript; charset=utf-8`). Both currently return 404. Three existing manifest copies were compared byte-for-byte with public CDN objects. The last successful production deployment wrote marker `6885fb94d7d918c1be9319b0fbb07cbc0b913631`; only docs changed on main afterward. The local delta planner from that marker to the branch produced reader PHP, CSS, JS, site CDN manifest and generated Vite manifest (five files, zero deletions). The actual marker is reread by production CD; a missing or unexpected marker would widen the SFTP upload and invalidate the reviewed five-file count. Website PR #166's PHP lint passed; its frontend CI was skipped, so local Vite and all 29 asset hashes supply the pre-merge evidence.

Publication order is website assets and reader first, then the isolated one-HTML no-delete upload. The website rollback uses the previous successful release artifact; it does not restore the lesson HTML, whose backup is separate. Do not dispatch the broad content workflow: its full-sync flags can reach article deletion. Fresh exact production inventory and `MIGRATION_APPROVED` remain required immediately before either upload set. No production publication or deletion is authorized by this record.
