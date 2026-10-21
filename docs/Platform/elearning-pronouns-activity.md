# Independent pronouns — lesson 1017 local review

2026-10-18. The user supplied `PLAN_APPROVED` for local implementation of the preparatory Coptic pattern: existing video and reference, church-based demonstration, then revision. No separate narration when the lesson already has video. No publication, upload, deployment, SQL, extraction or promotion is included.

## Ownership and files

Both main checkouts remain preserved. Isolated branch `codex/pronouns-church-examples`:

- Website worktree: `.worktrees/pronouns-site`, based on `44dbf5e`.
- Content worktree: `.worktrees/pronouns-content`, based on the content repository's deployed Marriage baseline `3dca786`.

Content owns `content/elearning/activities/pronouns.html` and `migration/elearning/pronouns-activity-review.json`. The approved `content/elearning/coptic-e3dady/coptic-e3dady-independent-pronouns.mdx`, central review decisions, courses and manifest are unchanged.

Website owns the byte-identical preview mirror `content/elearning/activities/pronouns.html`, `madraset-elshamamsa.com/elearning/css/elearning-pronouns.css`, `madraset-elshamamsa.com/elearning/js/elearning-pronouns.js`, conditional includes in `madraset-elshamamsa.com/elearning/Lessons/reader.php`, and the two scoped entries in `madraset-elshamamsa.com/site-cdn-assets.json`. Documentation lives here and in the batch checklist. No dependency manifest or lock file changes.

Existing reader: https://madraset-elshamamsa.com/elearning/Lessons/reader.php?id=1017

Existing delivery key: `content/elearning/coptic-e3dady/coptic-e3dady-independent-pronouns.html`. No new LMS row or completion behavior.

## Source and added teaching

Approved MDX identifies `L5-E3dady.docx`, page 36, recorded SHA-256 `a08fcb9d571b0ccb53fe8a9003981701e55327f11d046acfd33699872d03a360`. Current local DOCX hash is `27926146250a4871fb14c8ed868e2d12fe6cd78271f844afc72d73e5783d58be`; it must not silently replace the approved evidence. No re-extraction was performed.

The source question, complete teaching paragraph, all eight Coptic/Arabic pairs and original approved image are retained. The image is available in the labelled source-image disclosure. The original word table becomes a semantic table without changing its column order or forms. Added examples and explanations are explicitly introduced as examples from the reference with training explanations.

Reference: https://madraset-elshamamsa.com/articles/Coptic/Dama2erMonfasela.php

Four examples: Psalm 151, Golgotha, the censer hymn before the Pauline reading in Great Lent, and Archangel Michael's doxology. Complete reference excerpts are converted with the existing Avva Shenouda converter; original legacy strings and Unicode results are in the content review ledger. The reference's unaccented `Anok` is preserved in its excerpt, while the approved curriculum table retains `Ⲁ̀ⲛⲟⲕ`. Human review must resolve any desired editorial normalization rather than silently altering either source.

The censer picture is a mnemonic for the hymn's symbol; learner explanation identifies the Virgin as the addressee. No new theological explanation of the symbol is invented. The Michael image is an existing artistic depiction, not a documentary image. Existing image proportions, inscriptions/signatures and identifying features are preserved.

All four deployed CDN images were viewed directly. The CDN's `shoria.jpg` is a 208×333 depiction of the Virgin holding a censer; the same-named local 550×300 photograph differs. The activity and alt text use the deployed depiction. The ledger labels local hashes as reference evidence, not as verified hashes of deployed bytes. No CDN object was overwritten or copied.

## Learner flow and media

1. **أشاهد** — deliberate loading of the verified George Magdy video `0vm8esa9gHs`, no autoplay, persistent direct YouTube fallback and reference link.
2. **أتعلّم** — preserved curriculum text and eight-row table; optional copula prerequisite link.
3. **أكتشف** — four directly selectable prayer examples, relevant image, full Coptic excerpt, Arabic meaning and a disclosure explaining the highlighted pronoun. Previous/Next and current/visited labels accompany the selected example. RTL arrow keys plus Home/End are supported; native Tab/Enter and disclosures work normally.
4. **أراجع** — four contextual illustrated revision questions and one explicitly labelled table-recall question. Immediate explanations, unlimited retries, and a reset button. With JavaScript unavailable, all examples, answers/explanations and links remain readable.

This numbered outline replaces a new narration handoff for this lesson. There are no new recording scripts, audio files, synthesized speech or playback controls. The existing video supplies explanation and pronunciation. No new artwork is generated: four existing CDN images are reused, and the approved source image remains available. Remote image failure produces readable alt-based fallback without blocking practice.

The HTML fragment stays inert. A lesson-scoped script creates only the fixed trusted YouTube iframe after a click; fragment attributes cannot supply a URL. The generic reader sanitization is unchanged. Embedding and YouTube's own third-party availability must still be tested in the authenticated reader; the direct link remains usable if embedding is blocked.

## UI and progress

MDB 8.2 and existing Cairo/theme styles supply layout, controls and surfaces. Scoped CSS exceptions cover uncropped image sizing, Coptic bidi isolates/font preference, 44px targets, keyboard focus and semantic feedback colors. Existing FreeSerifAvvaShenouda/Noto preference is reused. No new animation or drag interaction.

`el-pronouns-progress-v1` stores only validated visited-example/correct-question IDs. Denied/corrupt storage does not block practice. Reset clears revision results and leaves visits intact. Local progress never calls LMS APIs, grants points or triggers official completion.

General preparatory-Coptic pattern: use the existing lesson video and reference as the teaching anchor; use a small number of sourced church-prayer/hymn examples for demonstration; use revision questions for recall and contextual recognition. A video lesson needs no duplicate narration track. Choose each lesson's illustrations and activities to support its actual examples.

## Review boundary and activation

New excerpt spelling, explanations, hymn attribution, image/alt choices and source retention require explicit human review. `PLAN_APPROVED` authorizes authoring; it does not mark these samples approved. The content ledger records them as pending.

The exact prospective three-file content integration patch remains ignored at `.generated/elearning/pronouns/integration-after-content-approval.patch`: postprocessor, interactive-output guard and no-delete publish mapping. It is exercised in ignored fixtures. Tracked production registries are unchanged; a normal build still renders the existing approved MDX for 1017. After explicit acceptance, apply and review this patch, rerun the full build/guard, and verify the single canonical HTML output. Any later upload needs its separate exact migration approval. SQL is unnecessary.

## Verification record

Temporary checks, fixtures, build logs and screenshots remain ignored under website `analysis/pronouns/` and content `.generated/elearning/pronouns/`. The preview at `http://127.0.0.1:4187/` uses actual built website CSS, reader CSS, content CSS and both real Coptic fonts. It is explicitly labelled as a local fixture, not authenticated PHP/LMS execution.

Completed results and remaining limitations are recorded in the lesson entry in `elearning-test-checklist.md`. Final human Coptic/teaching/media acceptance and authenticated reader/video/LMS checks remain outstanding. No upload or deployment has occurred.


## Browser comments 1–13 — 2026-10-19

The user's explicit browser comments authorize this presentation revision. The video now embeds immediately without autoplay; its fixed URL is still created by scoped reader JavaScript so canonical fragments remain inert. Removed the teacher-introduction line, click-to-load button/instruction, separate YouTube link, source book/page line, source-image disclosure, optional copula link, visited-word labels, tour introduction, practice instructions/local-LMS disclaimer, progress summary and final review paragraph. The original curriculum image remains preserved in approved MDX/assets but is omitted from this presentation at the user's request. The reference link, full teaching paragraph, eight-row table, four examples and five immediate-feedback questions remain. Quiet local state remains separate from LMS completion.

This section supersedes earlier click-to-load/fallback, source-image-display and visited-label notes. No new source/Coptic/media approval, activation, upload or deployment is implied by these UI edits. Temporary checks were revised for immediate/idempotent embedding and all requested removals.


## Accepted release candidate — 2026-10-20

The user explicitly accepted lesson 1017 current text/Coptic examples, explanations/questions, video, deployed images/alt text and scoped publication plan by replying PLAN_APPROVED MIGRATION_APPROVED. This supersedes earlier pending human-content/media and inactive-integration notes for the current fragment SHA-256 `8e6ddd49704f9abf34a40717001a59ef5cb70221b067cb6dc8a4f0972d0adb8b`. No future content revision is included. The content ledger records the exact acceptance, and postprocessor/guard/no-delete mapping are activated. Approved MDX/source assets and official completion remain unchanged.

Full content build passed using the existing CIRCLE_NODE_TOTAL=3 environment setting: all 1,155 pages, 17 fragments and 105 assets; slow unrelated pages required retries. Production configuration was not changed. Current ten-output guard and validation pass. See elearning-pronouns-release.md for exact inventory, rollback and actual publication outcome.


## Introduction and surface revision — 2026-10-20

The user approved a scoped local revision after requesting removal of the opening label, added activity heading and explanatory introduction. The four section links remain. The activity now inherits the surrounding reader card background, using the existing reader padding instead of another nested surface. This minimal scoped CSS exception resolves the conflicting component/reader surfaces in both themes; no new color or spacing token is needed.

Candidate HTML SHA-256: `a4fc7b215fa16e6b30ab58f2b5accf40087cf20470e1b67860bf704306953112`. Canonical teaching, table, examples, questions, video/reference and official completion are unchanged. The earlier publication outcome remains historical; this revised candidate awaits preview review and a fresh exact publication plan. Temporary checks/screenshots stay ignored.

Verification: Website Vite build and content validation passed. Existing generated outputs were refreshed through the postprocessor and all ten canonical interactive-output guards passed; no full content rebuild was needed for removal-only markup. Exact diff confirms only the three requested introduction lines were removed, and website/content mirrors match byte-for-byte. Browser checks at 360x520, 844x390 and 1280x800 in both themes found identical card/activity backgrounds and no horizontal overflow. Four section links remain; example selection, Home navigation and a wrong/correct retry with reset passed. No upload, deploy or official LMS mutation occurred.


## Proposed revision deployment — 2026-10-20

The user accepted the updated preview and requested deployment. A fresh exact migration keyword is still required for this revision. Website/content primary checkouts remain untouched; work is isolated on `codex/pronouns-intro-polish`.

Files already reviewed: content-owned `content/elearning/activities/pronouns.html` and `migration/elearning/pronouns-activity-review.json`; website-owned matching fragment, `madraset-elshamamsa.com/elearning/css/elearning-pronouns.css`, this activity document and the test checklist. One additional scoped release change is proposed in `madraset-elshamamsa.com/elearning/Lessons/reader.php`: increment only the pronouns CSS query from `v=1` to `v=2`, so returning browsers fetch the revised surface immediately. No global reader behavior, JS, workflow, dependency, SQL or media changes are included. Record accepted candidate/release outcome in the same ledger/docs after authorization/execution.

The website PR will use existing production CD, copying 18 declared page assets and seven generated Vite outputs. The isolated content publisher will then replace exactly `content/elearning/coptic-e3dady/coptic-e3dady-independent-pronouns.html`. Total planned R2 copies: 26, deleted 0. This revision changes only one lesson HTML object and its CSS among those uploads; normal shared asset copies remain part of the unchanged existing pipeline. SFTP changes are the scoped CSS, the CSS query in reader.php, and generated manifest as needed. Stop and review any unexpected delta. CI-generated Vite names are authoritative and may differ from local names; inspect the generated artifact/deployment inventory without changing build configuration.

Production bucket: `site-assets`; endpoint: `https://da5d6373d31abff796e002a39f75bf00.r2.cloudflarestorage.com`; CDN: `https://assets.madraset-elshamamsa.com`. Credential source: existing project `.env` R2-specific variables for the isolated publisher and protected GitHub production secrets for normal website CD; values are never printed.

| Changed R2 key | Bytes | SHA-256 | MIME | Cache |
| --- | ---: | --- | --- | --- |
| `content/elearning/coptic-e3dady/coptic-e3dady-independent-pronouns.html` | 15710 | `a4fc7b215fa16e6b30ab58f2b5accf40087cf20470e1b67860bf704306953112` | `text/html; charset=utf-8` | `public, max-age=300` |
| `static-js-css/elearning/elearning-pronouns.css` | 3120 | `0b6afaa88a83bba542b19789f99d0c45736b5ffb4c010e49c85f99f3f2013fc7` | `text/css; charset=utf-8` | `public, max-age=14400` |

Exact isolated source: `.worktrees/pronouns-content/.generated/elearning/pronouns/polish-release-html/`; prefix: `content/elearning`. The complete local review inventory, including all normal website-copy keys/MIME/cache, is ignored at `analysis/pronouns/polish-release/inventory.json`. Read-only preflight retrieved current production HTML/CSS, confirmed their previous accepted hashes, and saved both rollback payloads/ETags/metadata alongside the inventory. The unchanged publisher dry-run reports planned 1, uploaded 0, deleted 0. Recheck production ETags and candidate hashes immediately before the single-object mutation; stop on a failed write without automatic retry.

Release sequence after approval: apply the one-line CSS query bump; validate PHP/build and exact diff; commit/push scoped PRs in both repos and inspect checks/reviewer feedback; merge accepted content then website PR; wait for successful exact website CD; verify new CSS/hash and unchanged production HTML ETag; execute only the one-object HTML publisher; read back hashes/metadata and inspect live Arabic RTL in both themes, section links, keyboard/retries and short screens. Preserve ignored tests/evidence. No broad content publish, extraction, SQL or object deletion.

Rollback: restore the just-captured prior HTML/CSS with their original MIME/cache and use the normal website revert/release path for reader.php if needed. No object deletion. Previously recorded authenticated LMS, hardware touch and full video playback limitations remain unchanged.


### Revision release authorized — 2026-10-20

The user accepted the revised preview and replied `PLAN_APPROVED MIGRATION_APPROVED` to the exact release plan above. The approved candidate hashes, 26 R2 copies and zero deletes are unchanged. The reader CSS query bump to `v=2` is applied. Independent read-only review found no technical blocker; canonical/mirror hashes, inventory and rollback/dry-run evidence match. Publication is pending execution, not implied by this record.


### Revision deployed and verified — 2026-10-21

[Content PR #40](https://github.com/madraset-elshamamsa/madraset-elshamamsa-content/pull/40) merged as `f2bf93e12e6fc1ba401da6cf524e62daf64dcdb2`; [website PR #158](https://github.com/madraset-elshamamsa/madraset-elshamamsa/pull/158) merged as `16f0cb590e10deaad9525bd7a9433a05fbe2a117`. The [production deployment](https://github.com/madraset-elshamamsa/madraset-elshamamsa/actions/runs/39453074862) succeeded on 2026-10-20; its SFTP delta was three uploads and zero deletes. It copied the normal 18 page assets and seven Vite objects; the generated Vite keys/hashes match the previous production artifact. The isolated HTML publisher completed on 2026-10-21 at `04:45:56.662442+00:00` UTC with one upload and zero deletes. Total R2 copies: 26, zero deletes.

Authenticated R2 read-back matched the approved 15,710-byte HTML SHA-256 `a4fc7b215fa16e6b30ab58f2b5accf40087cf20470e1b67860bf704306953112` and 3,120-byte CSS SHA-256 `0b6afaa88a83bba542b19789f99d0c45736b5ffb4c010e49c85f99f3f2013fc7`, including their reviewed MIME/cache policies. New HTML ETag: `68f011a04e4976c72729cc872af77bd1`. The prior HTML/CSS payloads and metadata remain ignored locally for rollback. The interrupted artifact inspection resumed after automatic approval review became available; it did not require any upload retry.

Live guest-reader verification on 2026-10-21 confirmed all three introduction lines and the added activity heading absent; four section links remain. The reader requests pronouns CSS v2. Activity/card computed backgrounds match with retained padding in both themes at 360x520 phone and 844x390 landscape, without horizontal overflow. Desktop screenshots in both themes were saved. Censer/Psalm selection, keyboard Home and one wrong/correct question retry with reset passed. The embedded video player remains present; full playback, authenticated official LMS completion and physical-device touch were not exercised. Original dark theme and default viewport were restored. No official LMS state was mutated.

These completed outcomes supersede earlier candidate/pending-publication notes for this revision. No source teaching, SQL, JS, new media, dependency or workflow changes were made. Temporary checks, screenshots, actual inventory and rollback material remain excluded from commits/releases.
