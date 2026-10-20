# Lesson 1017 — production release

> Last updated: 2026-10-20 | Status: Published

Prepared 2026-10-19 following the user's request to deploy the reviewed preview. The user approved this exact content/release scope with PLAN_APPROVED MIGRATION_APPROVED on 2026-10-20. Execution is recorded separately below.

## Acceptance scope

Approval of this plan accepts the current lesson 1017 presentation: retained source teaching and eight pronouns; the existing George Magdy video and reference; the four exact Coptic excerpts/meanings from Psalm 151, Golgotha, the Great Lent censer hymn and Michael's doxology; added explanations; five revision questions/answers; the four existing deployed images and their alt text; and the explicit browser-comment removals 1–13. The source-image omission is already expressly requested. It authorizes recording these exact samples as accepted in the content review ledger, applying the existing three-file content integration patch, and shipping the scoped website/content changes through reviewed PRs and existing deployment mechanisms.

Candidate fragment: 16,007 bytes, SHA-256 `8e6ddd49704f9abf34a40717001a59ef5cb70221b067cb6dc8a4f0972d0adb8b`. Approval excludes future teaching/media revisions. Existing video replaces additional narration. No SQL, new course/lesson row, source extraction/promotion, new image/audio upload, dependency or workflow changes are needed.

## Repository and file scope

Both feature branches are `codex/pronouns-church-examples`. The website worktree now includes `origin/main` at `44d8ddb`; content is aligned to `origin/main` at `a636507`. Non-overlapping main-branch portrait changes are preserved. Both primary checkouts remain untouched.

Website production files:

- `madraset-elshamamsa.com/elearning/Lessons/reader.php`
- `madraset-elshamamsa.com/elearning/css/elearning-pronouns.css`
- `madraset-elshamamsa.com/elearning/js/elearning-pronouns.js`
- `madraset-elshamamsa.com/site-cdn-assets.json`
- Normal generated `build/manifest.json` during website CD.

Website source/review files: exact preview mirror `content/elearning/activities/pronouns.html`, the activity document, checklist, and this release plan.

Content files: canonical `content/elearning/activities/pronouns.html`, `migration/elearning/pronouns-activity-review.json`, the lesson entry in `INTERACTIVE-LESSONS.md`, and the reviewed integration patch affecting `scripts/elearning/postprocess-lessons.mjs`, `scripts/elearning/verify-interactive.mjs`, `scripts/elearning/lib/publish-set.mjs`. Existing approved MDX, central source/Coptic decisions, manifest and course registration stay unchanged. Presentation acceptance is recorded separately in the lesson ledger.

Temporary checks, screenshots, release inventories and rollback material remain ignored. They must not enter commits, release artifacts or uploads.

## Exact upload plan

Production bucket `site-assets`; endpoint `https://da5d6373d31abff796e002a39f75bf00.r2.cloudflarestorage.com`; public CDN `https://assets.madraset-elshamamsa.com`.

| Lesson-specific key | Bytes | MIME | Cache |
| --- | ---: | --- | --- |
| `content/elearning/coptic-e3dady/coptic-e3dady-independent-pronouns.html` | 16007 | `text/html; charset=utf-8` | `public, max-age=300` |
| `static-js-css/elearning/elearning-pronouns.css` | 3131 | `text/css; charset=utf-8` | `public, max-age=14400` |
| `static-js-css/elearning/elearning-pronouns.js` | 6327 | `text/javascript; charset=utf-8` | `public, max-age=14400` |

CSS SHA-256: `f4fa38b24b375f821b2cbae26244bd191da4e90a79e68034a2c28c5a98ad4a22`.

JS SHA-256: `dfbe96233a082c3cdd453fc68e390cb3e693c82122a9ebd894f3a462976e5e3b`.

Normal website CD copies the manifest's 18 page assets and seven Vite outputs; these include the two new pronouns files. The isolated content publisher adds only the one HTML object: 26 planned R2 copies in total, with zero deletes. Existing shared objects are recopied with their existing policies; Vite files retain one-year immutable caching. The full key/hash/MIME/cache inventory is ignored at `analysis/pronouns/release/inventory.json`. Refresh and re-review any unexpected inventory drift before execution.

Content source directory for the isolated upload: `.worktrees/pronouns-content/.generated/elearning/pronouns/release-html/`, containing only `coptic-e3dady/coptic-e3dady-independent-pronouns.html`. Exact guard and dry-run have passed: planned 1, uploaded 0, deleted 0. Final publication must use freshly built, hash-matched output after activation. Do not dispatch the broad content publishing workflow.

Credentials: existing project `.env` R2-specific variables for the isolated content publisher; protected GitHub production secrets for website CD. Key values are never printed or written to the inventory. The configured bucket/endpoint and credential availability were checked read-only.

## Release order and required checks

1. Obtain explicit approval of this content/release scope and exact `MIGRATION_APPROVED`. Record lesson acceptance, apply the already tested content patch, add its registry documentation, and verify mirror/hash retention. The patch currently applies cleanly and is still inactive.
2. Complete full content build, validation/typecheck, existing tests and all registered interactive-output guards. The last completed eLearning suite is 71/72 with the existing L5 36-versus-37 heading mismatch; do not change curriculum originals to force that test green. The full 2026-10-20 release build passed with the existing environment setting `CIRCLE_NODE_TOTAL=3` (two workers): 1,155 static pages, 17 lesson fragments and 105 assets. Some slow pages required retries. Production config and timeouts are unchanged. The current nine-output guard and validation pass. After acceptance, rerun postprocessing with the activated mapping on these freshly built outputs, and verify all ten interactive presentations and no-delete mapping before any upload.
3. Create scoped content and website PRs, attach both to this task, perform a reviewer pass and inspect CI. Preserve concurrent work and recheck diffs against latest main. Content workflow is manual; merging its PR does not authorize broad publishing.
4. Merge the accepted content integration, then ship the website PR through existing production CD. Wait for successful reader/assets deployment before replacing the lesson HTML. Do not change deployment workflows. Inspect the actual deployment delta and stop if unrelated changes/deletes appear.
5. Reconfirm current production HTML against the rollback ETag/hash, verify the approved candidate hash and exact one-object dry-run, then upload only that HTML with the existing no-delete publisher. Stop on any failed mutation and review the remaining plan. Report uploaded counts and deleted 0.
6. Verify deployed HTML hash/activity marker, both CSS/JS URLs and MIME/cache, and reader `https://madraset-elshamamsa.com/elearning/Lessons/reader.php?id=1017`. Check embedded video, all four examples, both Coptic fonts/themes, mobile/short screens, keyboard, feedback/retries/reset and unchanged official completion. Record actual authenticated/native-device coverage honestly.

## Rollback and current status

Current production HTML is backed up read-only at ignored `analysis/pronouns/release/rollback-lesson.html`: 2214 bytes, SHA-256 `8b482d09afcac0b89f0359f55398c1926bda4e3f964982e9936e44fe8dbdb926`, ETag `fcf342bbf8e5ba4ef9304dea2d624c3c`, `text/html; charset=utf-8`, `public, max-age=300`. Direct anonymous CDN access returned 403; the backup was read from the configured R2 object instead, without a cloud write. Recheck metadata immediately before upload to avoid overwriting concurrent content.

If the new HTML misbehaves, restore this exact object with its metadata, then revert the website change through the existing release/rollback process if needed. New unused asset keys may remain; no CDN object deletion is part of rollback. Last verified successful website deployment is `a641ec7f9e19f0ea25496f8c00b06e41f5ef1e39`, run `39116314583`.

Preflight review covers scoped reader detection/includes, inert markup, fixed trusted video URL, Coptic isolates, optional local storage, canonical mapping/guard and release namespace boundaries. Lesson behavior/responsive checks, website build, Vite manifest validation, content validation/typecheck and MDX compile tests passed previously. The full release build now passes with the local worker limit above. No commit, PR, merge, upload or deployment has been performed for this lesson.


## Completed preflight — 2026-10-20

The default 15-worker build repeatedly failed on unrelated article/category routes. Inspection found category rendering reprocesses all article bodies and Next schedules up to eight pages concurrently within each worker. An isolated category call took 12.23 seconds and 466 MB RSS; the machine had 2 GB free of 15 GB. The two-worker environment-only rerun completed all 1,155 routes after retries, with successful fragment postprocessing (17 lessons, 105 assets). No production build/config/dependency change was needed. An extra ignored one-page-per-worker verification copy was prepared during diagnosis but stopped once the original two-worker run had completed successfully; it is excluded from release.

Current guard and content validation pass. The isolated upload candidate is produced with the prospective mapping from the fresh complete output and must match the accepted canonical fragment byte-for-byte. Temporary evidence stays ignored. Source/teaching/Coptic, questions, video, deployed image/alt acceptance and exact publication approval were subsequently received on 2026-10-20 for this named scope.


## Release authorization — 2026-10-20

The user replied `PLAN_APPROVED MIGRATION_APPROVED` to the final release request naming lesson 1017 current text, Coptic examples, questions, video, images/alt text and this scoped plan. The exact candidate HTML/CSS/JS hashes and 26-object R2 copy inventory remain unchanged. The content ledger now records this acceptance; the approved three-file postprocessor/guard/publish-set mapping is activated, and all ten outputs match their canonical fragments. No SQL or new media upload is included. Publication completion is recorded only after successful execution and verification.


## Pre-merge review — 2026-10-20

An independent read-only reviewer found no actionable code/release blocker. Final activated integration checks pass for all ten canonical outputs. Existing eLearning tests are 71/72 with only the unchanged L5 count failure; existing MDX regression tests are 2/2. Registry insertion preserves prior order for existing first-lesson fixtures. Original checklist text/bytes are preserved; only this lesson's review entries are appended. Concurrent main updates to quiz/hymn display and Incense are retained without changing this lesson's accepted HTML/CSS/JS hashes. Normal CD recopies current shared assets from that accepted main baseline.


## Publication completed — 2026-10-20

[Content PR #38](https://github.com/madraset-elshamamsa/madraset-elshamamsa-content/pull/38) merged as `adc5cfd37991cc622fe7294a1e7f9127cabf8980`. [Website PR #156](https://github.com/madraset-elshamamsa/madraset-elshamamsa/pull/156) merged as `c5bc489f3d9e0e711053aabf2a5f91150c73fceb`. The [production deployment](https://github.com/madraset-elshamamsa/madraset-elshamamsa/actions/runs/39374390623) succeeded for that exact website merge. These outcomes supersede the historical preflight status above.

Production SFTP uploaded five files, including the generated manifest, with zero deletes. Normal website CD copied 18 page assets and seven Vite objects to R2. The isolated existing content publisher then uploaded exactly one HTML object with zero deletes; total R2 copies were 26. No broad content publish, SQL, source extraction, new media upload or workflow/config change occurred. Concurrent main changes were preserved.

Authenticated R2 read-back at `2026-10-20T05:23:28.115607+00:00` confirmed the approved 16,007-byte HTML SHA-256 above, MIME/cache policy and ETag `d76bb1de79b34ee31c15d9912bb1afcc`. Both production CSS/JS objects also matched their approved hashes and MIME/cache policies. The original 2,214-byte rollback object and metadata remain in ignored local evidence. No rollback was needed.

The [live guest reader](https://madraset-elshamamsa.com/elearning/Lessons/reader.php?id=1017#pronouns-tour) was checked in both themes and both Coptic fonts. All four illustrated examples, keyboard Home navigation, all five questions with incorrect/correct feedback, retries and reset worked. All displayed example images loaded. The fixed embedded video showed its player/thumbnail without autoplay; full playback/audio was not exercised. Short phone (360×520) and landscape (844×390) checks showed no horizontal overflow, touch targets of at least 44px for Previous/Next, and illustration/navigation together after selection. Original font/theme were restored and local practice reset. Screenshots remain ignored locally.

Final activated integration verification passed for all ten canonical outputs. Full content build completed 1,155 routes with the environment-only worker limit recorded above; validation/typecheck and two MDX regressions passed. Existing eLearning tests remain 71/72 because of the unchanged L5 heading-count baseline failure. No temporary tests or evidence were committed.

Authenticated official LMS completion and physical-device touch testing remain manual checks. Guest verification did not exercise or mutate official completion. The source teaching and accepted lesson fragment remain unchanged by this release record.
