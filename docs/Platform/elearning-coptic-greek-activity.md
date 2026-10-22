# Coptic versus Greek Words — reader 1016

> Last updated: 2026-10-21 (Africa/Cairo) | Status: Published and hash-verified; requested revision published2026-10-22

## Ownership and scope

The user requested implementation of the selected lesson plan. Work is isolated
on `codex/coptic-greek-site` and `codex/coptic-greek-content`, based on locally
cached website `16f0cb5` and content `f2bf93e`. Existing checkouts and unfinished
LMS/incense work are preserved. No new artwork, narration or SQL is included. The user accepted the reviewed preview
and requested deployment on 2026-10-21; production uploads still require the exact
no-delete inventory and MIGRATION_APPROVED.

The content repository owns `content/elearning/activities/coptic-greek.html`,
the unchanged approved MDX, and `migration/elearning/coptic-greek-activity-review.json`.
The website owns the byte-identical preview mirror, conditional reader assets,
and `elearning/js/elearning-coptic-greek.js` / `css/elearning-coptic-greek.css`.
Copy approved presentation changes from content to the mirror; never edit them
independently.

## Teaching and interaction

The flow is أشاهد → أتعلّم → أكتشف → أراجع. The reader alone supplies the title
and grade. The complete source teaching body is retained: original illustration,
six rule rows, all examples, emphasis and exceptions. Thirteen source markers
identify the introduction, rule rows, notes and example anchors. Normalized text
and every table cell are compared with fresh MDX output. The MDX and historical
source hashes/22 approved Coptic samples are not rewritten.

Source: L5-E3dady.docx, printed pages 29–30; corresponding L5-E3dady_v2.pdf pages
30–31. Agent visual inspection and user acceptance of the displayed presentation are
recorded separately; no independent specialist examination is claimed. Current DOCX hash differs from the historical approved snapshot; both
are retained in the review ledger.

Added material is separated under أمثلة من الصلاة: the exact prior Pronouns
excerpt from Entho Te, and the source word Ⲁⲅⲓⲟⲥ with its annual hymn context.
Selecting the Coptic word opens its spelling/root explanation without moving
focus. No longer hymn passage or new abbreviation transcription is introduced.
Do not imply every word in Coptic worship is Egyptian in origin, or turn the
source's usual clues into rules without exceptions.

Five native-button questions cover object naming, article removal, the source's
female-saint example, an ending and exceptions. Wrong/correct answers receive
immediate explanatory feedback in a polite live region; attempts are unlimited.
Reset clears correct-question practice and feedback while preserving visited
examples. Browser storage `el-coptic-greek-progress-v1` contains only validated
visited/correct IDs. Missing, invalid or blocked storage never blocks learning.
The activity makes no completion, quiz, points or other account API requests.

The fixed existing George Magdy video `va-c2btfotc` is embedded immediately
without autoplay; no narration is added. The fragment remains inert. The reference article remains visible. Existing source/Pronouns imagery is reused
without altering bytes or generating artwork. The deployed `shoria.jpg` is a
different image from the same-named local file; never publish that local file.

## UI and accessibility

MDB supplies layout, padding, buttons and semantic theme colors. Scoped CSS
exceptions provide Coptic LTR isolation/font inheritance, proportional images,
44px targets, focus/answer/current/visited states, short-screen image bounds and
long source-table reflow. The source uses its subject color for retained Coptic
emphasis. Mobile table roles and column descriptions remain explicit; Unicode
order and source cell text are unchanged.

Images and example navigation remain together. RTL Left/Right, Home/End,
previous/next and native button/summary keyboard controls work without dragging.
Both reader fonts and both themes use the continuous padded reader surface.
There are no duplicated title/grade introductions, visited labels or counters.
Without JavaScript both examples and source teaching remain readable; practice
answers are available through disclosures. Missing images expose their text
alternative. Reduced motion removes component transitions.

## Activation and release boundary

The user accepted the reviewed local preview with “Seems good, lets deploy” on
2026-10-21. The content ledger records the scope and limits. This covers the
displayed retained teaching, added examples, Coptic/root boundaries, attribution,
questions, current imagery/alternatives and fixed video; historical approvals
remain unchanged. Separate expert examination, authenticated LMS, physical-device
and full video-playback checks are not inferred.

The accepted three-file integration is now applied locally. Postprocessing guards
two stops, thirteen source IDs, five questions, reference/video and inert markup.
The eleven-entry registry preserves all ten earlier activities and requires the
existing MDX route. Override removal restores MDX at the same key without deletion.

Merge/deployment and an exact isolated no-delete upload inventory require their
own approval. No SQL or LMS identity change is required. Future rollback restores
the prior object bytes/metadata through a separately approved upload, with
coordinated override/registry removal; it deletes no media or progress keys.

## Verification

Use the [lesson checklist](elearning-test-checklist.md) and content review ledger
for the completed local results and remaining human/release checks. New checks,
preview server, PDF renders and screenshots remain ignored outside release inputs.
Authenticated official completion, physical-device touch and full video playback
are separate checks; local fixtures do not establish them.

Related: [pipeline](elearning-content-pipeline.md),
[lesson skill](ai/skills/elearning-lesson-pipeline.md),
[frontend convention](ai/skills/frontend-polish.md).

## Prepared release — 2026-10-21

User presentation acceptance and deployment request are recorded in the content
ledger. Current main was fetched: website 14047e5, content 74098f9. Both Pronouns
release records are preserved. The actual activated postprocessor and all eleven
canonical output guards pass; the ten ignored behavior/source-retention checks,
website build, JavaScript syntax and PHP lint pass. The existing L5 heading-count
baseline failure and separate manual-check limits remain unchanged.

Production bucket: site-assets; endpoint:
https://da5d6373d31abff796e002a39f75bf00.r2.cloudflarestorage.com.
Credential sources: existing root .env R2-specific variables for the single lesson
publisher, protected GitHub production secrets for website CD; never print values.

Exact ignored inventory: content .generated/elearning/coptic-greek/release/inventory.json.
Source: .generated/elearning/coptic-greek/release/html; prefix content/elearning.
Normal website CD copies 20 declared page assets and seven generated Vite assets;
the isolated publisher then replaces exactly one existing lesson HTML. Total 28 R2
copies, deleted 0. CI Vite names are authoritative; inspect retained artifacts and
stop on any unexpected inventory or SFTP delta. Expected SFTP delta: reader.php,
new activity CSS/JS, site-cdn-assets.json and generated build/manifest.json.

| Lesson-specific key | Bytes | SHA-256 | Content-Type | Cache-Control |
| --- | ---: | --- | --- | --- |
| static-js-css/elearning/elearning-coptic-greek.css | 5836 | 21269b2a3fcd5d9e88d5d930531c6bb880caa9a4ebf59c4cef098c9aa9e073c7 | text/css; charset=utf-8 | public, max-age=14400 |
| static-js-css/elearning/elearning-coptic-greek.js | 6707 | 80eea9e8f533a09e2102895d72e45ff26658eeeb95894b9b5b1481f1c91b6571 | text/javascript; charset=utf-8 | public, max-age=14400 |
| content/elearning/coptic-e3dady/coptic-e3dady-coptic-greek-words.html | 23032 | 4b5d9b25821efd2d21fbb4484c909ded10f3f47c1c10d427a28e5ab497c8e10d | text/html; charset=utf-8 | public, max-age=300 |

Read-only preflight captured prior production HTML and metadata for rollback;
unchanged no-delete publisher dry-run reports planned 1, uploaded 0, deleted 0.
Before writing, recheck the prior lesson ETag and candidate/mirror/output hashes.
Merge content without dispatching its broad manual workflow, deploy website
reader/assets through existing CD, verify activity assets, then publish only the
reviewed HTML. Stop after a failed mutation without automatic retry. Rollback
restores prior bytes/metadata through separately approved copies and a normal
website revert/release; no media or object deletion.

Exact MIGRATION_APPROVED is still required before any production upload. No PR
merge, upload or deployment is implied by this prepared inventory.

### Release authorized — 2026-10-21

User supplied exact MIGRATION_APPROVED for the reviewed 28-copy, zero-delete
inventory and both PRs. Execute website CD before the isolated HTML; record actual
production outcome separately. No scope expansion or manual-check pass is inferred.

### Initial publication verified — 2026-10-21

Website PR #161 and content PR #42 merged. Production workflow 39641650078
succeeded for website 0d51c1c6736f3a822b73bd4e9769e76daebd84db; content merge
0a73e73789f9c762d04432398798f582cf34c8a5. All 27 website R2 objects and one
lesson HTML were hash/MIME/cache verified. Total 28 R2 copies, five SFTP uploads,
deleted 0. Initial published HTML SHA-256: 4b5d9b25821efd2d21fbb4484c909ded10f3f47c1c10d427a28e5ab497c8e10d.

Live guest checks covered all five wrong/correct retry paths and reset, keyboard
Home, both fonts/themes, images and source tables with no horizontal overflow.
Embedded player present without autoplay. Authenticated LMS completion, hardware
touch and full video playback/audio remain untested. Actual 844×390 reader chrome
revealed partial illustration overlap by the sticky CTA; this is tracked below.

### Requested presentation revision — 2026-10-21

User requested removal of the separate رابط الفيديو disclosure and reversal of
the table columns for RTL. Remove only that disclosure; retain player/reference.
Reverse each of the seven rules-table rows to # / القاعدة / مثال in RTL order,
with original cell markup/text/marks and header relationships preserved. Adjust
first/last-column sizing and phone stacking accordingly. Canonical MDX unchanged.

A short-landscape CSS correction aligns the image at the start of its text column
and bounds its height to110px, keeping the entire illustration above the actual
reader CTA even after a clue expands. Bump only Coptic/Greek CSS query to v2.
No JS, new media, video, source teaching or official completion change.

Local checks: seven ignored behavior checks, refreshed postprocessor/eleven guards
and content validation pass. Browser confirms the RTL header geometry, Coptic LTR
and absence of the removed disclosure. Exact source-cell byte comparison confirms
retention under reversal. Production-chrome fixture confirms full selected image
and navigation above the sticky CTA at844×390, including expanded clue.

Revised HTML SHA-256: b4aac7389647702f91d1c80c0a432e3dec7bcf969cc6bff8128435ad30554867. Exact ignored inventory is content
.generated/elearning/coptic-greek/revision-release/inventory.json. Same production
bucket/endpoint/credential sources as the initial release; 27 website R2 copies
(20 page assets, seven authoritative CI Vite outputs) plus one isolated HTML,
deleted0. Expected SFTP: reader.php, activity CSS and generated manifest (3files).
Deploy website first; verify CSS and unchanged prior lesson ETag, then publish
only revised HTML. CI artifact names are authoritative; stop on unexpected scope.

The initial release authorization applies to the already completed deployment.
This subsequent revision requires fresh exact MIGRATION_APPROVED before uploads.
Rollback payloads/metadata and temporary fixtures remain ignored outside delivery.

### Revision release authorized — 2026-10-22

User supplied MIGRATION_APPROVED and instructed continuation based on the notes
for the exact reviewed revision inventory:28R2copies,3expected SFTP uploads,
zero deletes. Deploy website first, then isolated revised HTML. Actual outcome
will be recorded separately.

### Revision publication verified — 2026-10-22

Website#163 and content#43 merged. [Production workflow39718651118](https://github.com/madraset-elshamamsa/madraset-elshamamsa/actions/runs/39718651118)
succeeded for6885fb94d7d918c1be9319b0fbb07cbc0b913631; content merge
3ab9883bd89e8dd2cc3e371279a5ade88b9d5f13. Already-deployed course-report
release7c7b77b was preserved; deployment delta remained exactly3SFTP files.

Verified27website R2 objects plus one isolated HTML against approved/CI hashes
and MIME/cache. Total28R2copies,3SFTP uploads,deleted0. Published HTML22742bytes:
`b4aac7389647702f91d1c80c0a432e3dec7bcf969cc6bff8128435ad30554867`; CSS6157bytes:
`0314441b63b56de2b2b1a7d5270f3ad0a74272982057ba7f4539c357158ec708`. HTML text/html;charset=utf-8,public,max-age=300;
CSS text/css;charset=utf-8,public,max-age=14400. Existing seven immutable CI
assets matched the reviewed inventory; no new content media or broad publishing.

Live guest reader: removed disclosure absent, fixed embed/reference retained,
CSSv2 loaded, RTL columns correct and Coptic LTR preserved. At844×390 dark/Avva
selected Agios image bottom295.97px is above CTA top314.41px while navigation
starts125.97px; expanding the clue preserves clearance. At360×520 light/Noto,
table overflow/clipped cells=0. Wrong/correct retry and reset passed. Original
dark/Avva preferences and default viewport restored. Authenticated LMS, physical
device touch/font clarity and full embedded video playback/audio remain untested.
No official completion or quiz state changed. Ignored rollback/evidence retained.
