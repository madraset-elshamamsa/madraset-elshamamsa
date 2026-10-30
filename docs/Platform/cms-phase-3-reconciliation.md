# Phase 3 pilot reconciliation

> Last updated: 2026-10-30 | Status: Both staged sources accepted; article and hymn offline/isolated DB checks passed; hosted/device limitations remain; no production pilot imported

## Maintainer staged-source acceptance — 2026-10-30

The maintainer explicitly selected “Accept both staged pilot sources” after being
asked about article 47 and hymn 40, including attribution/recording credits,
aligned languages, approved Coptic/correction, usage/reflection placement and
media URLs. Accepted candidate SHA-256 values:

- Article: `8ac8c8f545a7f018ab846693bcf87623cc20a0529b89afc95d8e44c444e7e96a`.
- Hymn: `92368f8dbd172da359f6b634b6904ce6873cfe7b697c2f40bb68ba2364021c58`.

This supersedes earlier pending source-acceptance wording in the historical
checkpoints below. Exact candidate files remain unchanged and ignored. The decision
approves staged source content only; the question explicitly excludes deployment,
production import and publishing. It does not turn local/simulated-origin checks
into hosted login/cache/runtime evidence or prove all physical devices, desktop
provider controls, download behavior or a complete current production DB inventory.
No app, source or database mutation occurred in recording this acceptance.

The maintainer approved the staged editor/private-preview implementation plan with
`ARCHITECTURE_APPROVED`. This does not approve source conversion, production data
writes, schema extensions, delivery or public cutover. Legacy sources remain the
editing and reading owners. See the [handoff](cms-phase-3-handoff.md).

## Sources inspected

| Pilot | Website identity | Source evidence |
| --- | --- | --- |
| Article | Sermon ID 47, `articles/wa3zat/ElTariqElDa5ely.php` | Website wrapper and reader includes; committed `php/algolia/wa3zat_records.json`; sibling `content/blog/wa3zat/ElTariqElDa5ely.md` |
| Hymn | La7nID 40, lowercase `al7an/php/Osbo3ElAlam/OsanaAnagil.php` | Website wrapper and reader includes; committed `php/algolia/al7an_records.json`; sibling `content/blog/al7an/OsanaAnagil.mdx` |

The initial evidence was repository snapshots, not fresh production DB captures. Private exports,
cookies and credentials were not transferred. No sibling files were edited. A
current production DB comparison has not been performed; an index snapshot cannot
establish current DB completeness. The anonymous public article/body comparison
below supplements the snapshots without reading private data.

## Article decisions

| Evidence | Decision required |
| --- | --- |
| Markdown author is `مدرسة الشمامسة`; Algolia author is `مدرسة الإسكندرية` | Maintainer confirmed: `مدرسة الشمامسة` authored the summary; `مدرسة الإسكندرية` is the sermon speaker. Preserve distinct author/speaker roles |
| Markdown category is `وعظات`; Algolia category is `موضوع عملي` | Exporter hardcodes `Library` as `وعظات` and reads `Category` from the legacy row. Use library `وعظات`, topic/category `موضوع عملي`; retain their different meanings |
| Substantial Markdown body; Algolia `Details` is empty | Never use that empty index field as evidence that the article has no body |
| Markdown has six H2 sections, twelve H3 subsections, nested lists, links, inline colors and HTML callouts | Preserve section order, nested structure, meaningful emphasis and verse references; explicitly approve semantic replacements for styling |
| Legacy fallback templates generate `section0`-style anchors, but this public item hydrates a CDN body with `article-detail-1` through `article-detail-18` | Preserve this item's actual `article-detail-*` anchors and retain their IDs when sections move; do not substitute the fallback template's anchors |

### Article source checkpoint — 2026-10-29

The maintainer explicitly clarified: “مدرسة الشمامسة authored the summary which
was said by the speaker مدرسة الإسكندرية”. This confirms authorship/attribution,
not approval of a schema extension, content import or production write.

Code evidence explains the apparent conflict: the website's Algolia exporter maps
`Authors` from `Wa3ez` (speaker), while the sibling Markdown converter inserts
`author: مدرسة الشمامسة` as a default when constructing frontmatter. That default
alone would not establish authorship; the maintainer's clarification does.

An anonymous GET of the public article returned 200 and identified this body:
[public CDN fragment](https://assets.madraset-elshamamsa.com/content/articles/wa3zat/el-tariq-el-da5ely.html).
The page contains the YouTube recording
`https://www.youtube.com/embed/2Vr6si8ahWs?si=-BdHmORsMeEUKGsV&rel=0&showinfo=0`.
No image/audio/video files were downloaded and no authenticated requests or
production mutations were made.

| Comparison | Result |
| --- | --- |
| Public body | 49,827 bytes; SHA-256 `9fce1e05048f572283b74c67dea536041906f4800fa20c49e8e7012a19497ebf` |
| Local Markdown | 40,513 bytes; SHA-256 `33a0c0d19342039ca024a57b8f120e0012eed1ebf1cc22cb6efbc11d00724876` |
| Text | Both have 19,552 characters after whitespace-only normalization and removal of the generated table of contents; identical text, without Unicode normalization or wording changes |
| Structure | All six H2 sections and twelve H3 subsections match, in the same order |
| Links | All non-fragment links and their text match, including verse IDs 233, 234 and 235 |
| Anchors | Public headings use `article-detail-1` through `article-detail-18`; retain their association with the current headings |
| Callouts | Matching counts: 15 danger notes, 3 info notes, 2 primary notes; 2 danger, 2 info, 3 primary and 1 success alerts |
| Inline emphasis | Matching counts: 23 danger, 27 info and 6 success spans |

Three callouts contain rich content (bold/emphasis/links/lists); plain callout
text is therefore insufficient. No callout is nested inside a list in this pilot.
The committed keyword field is 211 UTF-8 bytes as one grouped entry, exceeding
v1's 200-byte per-keyword limit. Do not truncate or silently split it.

This establishes agreement between the compared sources, not a byte-for-byte HTML
identity, complete rich-structure equivalence or final human source acceptance.
The Markdown date `2026-01-11` is not yet verified as the original publication
date; the converter can generate a date. Retain it as source provenance rather
than assigning it a new business meaning silently. The keyword list in the index
also needs preservation; the Markdown's empty tags do not imply deletion.

The public HTML and comparison scripts/results are ignored local evidence under
`analysis/cms-phase-3/`; durable conclusions are recorded here and do not require
those files to be available to contributors.

### Approved article schema amendment

Scope: extend semantic JSON and private authoring/preview to preserve the observed
article features. Do not import the article, change SQL/database schema, deploy,
publish, alter public readers or resolve hymn text in this amendment.

1. Support document `schemaVersion: 2` alongside v1. Keep v1 validation/rendering
   and stored revisions intact. Add a deterministic, explicit v1-to-v2 adapter
   used only when an editor chooses to upgrade a draft; reading never rewrites
   stored JSON, hashes or revision history. Database schema marker remains 1.
2. Keep `metadata.authors` for summary authors and add optional `speakers` for
   sermon attribution. Add bounded `summary`, `imageUrl` and `sourceDate` fields
   to preserve the known source metadata; `sourceDate` explicitly means a date
   reported by the source, not a confirmed publication date. Keep keyword entries
   unchanged; v2 permits up to 4,000 UTF-8 bytes per keyword entry, with existing
   document/request size caps retained. Author/topic/speaker entries keep their
   existing 200-byte bound.
3. Add a fixed `emphasis` text mark with an enumerated tone (`info`, `warning`,
   `danger`, `primary`, `success`). Permit four distinct marks so bold, italic,
   link and emphasis can coexist. Developer-owned MDB mappings render the tone;
   no arbitrary class, style or executable HTML is accepted.
4. In v2, represent callouts with `presentation` (`note` or `alert`), one of those
   tones and semantic prose `content`. This retains rich callout text and the
   observed note/alert distinction. The adapter converts v1 text callouts to
   note-style prose without changing their text or tone. Keep v1 rules unchanged.
5. Add `media.kind: video` only for validated HTTPS YouTube `/embed/` URLs. Keep
   the source recording URL and query semantics, escape all attributes, and use a
   developer-owned click-to-load preview component. Do not accept arbitrary
   iframe HTML, `srcdoc`, providers or executable URLs. Add only the necessary
   private-page frame CSP permission. The original no-referrer recording rule was
   subsequently amended by the maintainer to an origin-only iframe referrer;
   all other page/link policies remain no-referrer.
6. Expose these fields/blocks in the private MDB forms and renderer, including
   explicit schema upgrade. Preserve all existing IDs, particularly the eighteen
   `article-detail-*` anchors. No custom CSS or new dependency is proposed.

Exact files to edit:

- `madraset-elshamamsa.com/php/content/ContentSchema.php` — version-specific rules.
- `madraset-elshamamsa.com/php/content/ContentRenderer.php` — v1/v2 rendering.
- `madraset-elshamamsa.com/php/content/ContentAccess.php` — bounded video frame CSP.
- `madraset-elshamamsa.com/frontend/content-editor.js` — v2 controls and explicit upgrade.
- `madraset-elshamamsa.com/frontend/content-preview.js` — click-to-load video.
- `madraset-elshamamsa.com/manage/content/preview.php` — summary/image and distinct attribution display.
- `docs/Platform/cms-phase-3-reconciliation.md` — mapping and amendment evidence.
- `docs/Platform/cms-phase-3-handoff.md` — capability and verification checkpoint.
- `docs/Platform/content-management-design.md` — versioned semantic contract checkpoint.

Exact file to create:

- `madraset-elshamamsa.com/php/content/ContentDocumentAdapter.php` — deterministic explicit draft upgrade.

Files to delete: none.

Risks: rejecting a valid v1 revision after an overly broad validation change;
changing text/anchors during upgrade; weakening URL/CSP validation; losing nested
marks or callout content; mistaken source-date semantics. In this pilot callouts
are top-level; support for nested callout nodes is outside the amendment.

Verification: v1 read/validate/render and fingerprint regression; deterministic
upgrade with original content/IDs preserved; v2 211-byte grouped keyword, rich
callout and combined-mark round trips; malformed/duplicate mark and unsafe-video
rejections; video sends no request before activation; role/CSRF/conflict controls
unchanged; private headers; RTL responsive light/dark preview; Vite build and
manifest validation. Keep new checks ignored, excluded from release inputs.

The maintainer subsequently supplied `ARCHITECTURE_APPROVED` for this amendment.
Source import and full pilot acceptance remain subsequent steps. This is separate
from the earlier UI approval, which explicitly excluded schema extensions.

### V2 implementation checkpoint — 2026-10-30

The approved files implement v1/v2 validation, deterministic explicit upgrade,
rich callouts, fixed emphasis, separate attribution, summary/image/source-date
metadata and expanded grouped-keyword capacity. V1 validation/rendering and
fingerprints remain unchanged. New empty forms use v2; existing revisions do not
upgrade on read. The database schema marker remains 1 and no SQL was changed.

The editor's upgrade button calls authenticated GET
`manage/content/preview.php?itemId=…&revisionId=…&format=upgrade` only for a saved
editing head, with no unsaved edits. The server returns a prepared document and
the observed item version/revision; the browser checks both before replacing its
in-memory document. This request does not save, audit, publish or rewrite history.
An ordinary version/CSRF-guarded draft save subsequently creates the v2 revision.
Stale versions and failed preparation retain the existing editor state.

Local checks passed: pre-amendment v1 fingerprint/render comparison; deterministic
and idempotent upgrade; unchanged callout text; v2 attribution and 211-byte keyword;
combined bold/italic/link/emphasis; invalid tones/duplicate marks; unsafe video
URLs; source-date/image validation; five actual preview-controller cases with an
in-memory repository; the earlier twenty PHP HTTP guard cases and five isolated
JSON/size/CSRF cases; Vite build/manifest; and mocked-API browser round trips for
upgrade, metadata, rich blocks and preserved anchors. Preview browser checks used
the real PHP template with an isolated repository, intercepted video response,
four desktop/mobile light/dark views and no external media playback.

**Recording policy resolved — 2026-10-30.** Independent review identified that the
approved `no-referrer` iframe policy conflicts with YouTube's required player
identification and can cause error 153. See the
[official player reference](https://developers.google.com/youtube/iframe_api_reference#onError)
and [required functionality](https://developers.google.com/youtube/terms/required-minimum-functionality#youtube-embedded-player-and-video-playback).
The maintainer explicitly answered “Approve origin-only iframe referrer”. Only
the activated YouTube iframe now uses `referrerPolicy = origin`; private page
paths, item/revision selectors and content are excluded. All other page/link
policies stay no-referrer. Video requests occur only after explicit activation,
and the frame uses MDB ratio sizing and a bounded sandbox. The browser regression
checks the exact origin-only outgoing header and unchanged page policy against
an intercepted video response; provider playback itself is not asserted and no
third-party playback was requested.

The v1 schema supports heading blocks, semantic prose, info/warning text callouts,
images/audio and broad author/topic lists. It cannot faithfully express arbitrary
inline colors, structured callout content, distinct speaker/editorial-author roles,
outline descriptions or all legacy metadata. Do not flatten or discard them.
If approved semantic mappings cannot preserve their meaning, propose an exact
schema/version-adapter amendment before changing `ContentSchema.php` or importing
the pilot. The approved v2 amendment above addresses the observed article features;
other gaps still require explicit source/schema decisions.

## Article offline candidate — 2026-10-30

The maintainer supplied `PLAN_APPROVED` for ignored candidate preparation and
offline checks, with documentation updates only. That scope does not authorize
database writes, application changes, deployment or production import.

The candidate contains 75 v2 blocks: 18 headings, 28 callouts, 28 prose groups
and the recording reference. All 105 lists (including nested lists and explicit
ordered-list starts), three verse links, five separators and three blockquotes
survive the round trip through the actual PHP schema and renderer. The eighteen
`article-detail-*` IDs stay associated with their respective headings. The
renderer places these IDs on enclosing sections, so anchor resolution is retained
without requiring identical HTML element placement.

The independent comparison checks block-aware visible text and every non-layout
Unicode code point with its bold/italic/link/emphasis annotations. Only ASCII HTML
layout whitespace is collapsed; Unicode normalization is not applied. Original
paragraph boundaries, callout presentation/tone/order, list structure/numbering,
title, identity, metadata and the 211-byte grouped keyword entry are checked.
Semantic mark rendering may produce more HTML wrappers than the source; equal
wrapper counts are not substituted for character-level formatting checks.

Known metadata is mapped using the confirmed author/speaker distinction. The full
original Markdown frontmatter is retained as JSON source provenance inside
`metadata.source` and in the acceptance report. In particular, `series`,
`seriesOrder`, `language` and the Markdown `draft` flag are not silently repurposed
as CMS publication controls. Their later generated-export treatment remains a
delivery/source decision; the candidate is not marked published by that flag.

The recording URL/label match the prior anonymous-page observation recorded above
and the article title. The report includes the reconciliation-document hash as
that URL's evidence. A raw frozen page-wrapper HTML was not retained, so this is
not an independent fresh wrapper or playback verification. The body and Markdown
retain their original captured SHA-256 checks.

Preparation is deterministic. Six deliberate negative checks (body wording,
heading anchor, callout tone, speaker attribution, article title and recording URL)
were rejected, then the original candidate was restored and the full check passed.
Read-only review found no concrete content loss; its missing title assertion and
duplicated recording-literal limitations were addressed as described above.

All five artifacts remain ignored under `analysis/cms-phase-3/`:

- `prepare-article-candidate.mjs` — bounded conversion of the frozen source.
- `article-47.candidate.json` — staged v2 document, never imported.
- `article-roundtrip-check.mjs` — independent DOM/semantic/metadata comparison.
- `article-47.rendered.html` — offline comparison output, not an HTTP preview.
- `article-47.acceptance.json` — source/candidate hashes, results and limits.

The offline HTML has no scripts or iframe and must not be served as a public draft
preview. It establishes semantic round-trip evidence, not authenticated site
integration or final human content acceptance. Do not commit/upload these
agent-created checks or staging artifacts as release inputs. Contributor setup
does not depend on these ignored files or this machine's sibling dependencies.

## Hymn decisions

### Private media checkpoint — 2026-10-30

Subsequent read-only actual-template checks verified private hymn audio under the
page's `no-referrer` policy: no pre-play request, real HTTP 206, currentTime
1.014772 of 28.408163, readyState 4 and no media error; Referer was absent.
The article's real YouTube player also advanced under the approved iframe `origin`
policy at 390x844, with only the website origin as Referer and no pre-click
iframe/provider request. Both were paused and browsers stopped afterward.
Candidate documents stayed local in the website-origin simulation; no DB,
deployed preview, website API, session or production mutation was involved.

The [handoff](cms-phase-3-handoff.md#private-preview-media-verification--2026-10-30)
records exact media values and limits, including the unverified desktop provider
control click. These checks supersede the earlier private/provider-playback gaps
only within the recorded scope. They do not establish download behavior, subjective
recording review, physical-device typography, hosted login/cache/CSP or complete
human source acceptance. No new test files or downloaded media artifacts were saved.

### Preview typography and playback checkpoint — 2026-10-30

The approved private presentation pass collapses only the escaped provenance
display, retaining its complete original bytes. Private Unicode Coptic now uses
the same existing FreeSerifAvvaShenouda/Noto Sans Coptic assets as eLearning.
No text conversion, normalization, new font binary or stored revision change was
performed. Legacy encoded text is not assigned the Unicode font class. The CSS
loads only through the lazy private-preview module and is scoped to that surface;
all other styling uses existing MDB utilities.

The refreshed ignored visual report records four viewport/theme passes, exact
approved Coptic, all language toggles, native provenance keyboard open/close,
unchanged legacy/outside-preview text and two loaded font faces. The CDN omits
localhost CORS permission; a locally fulfilled website-origin document was used
without uploading candidate HTML or making website API calls. Both font GETs were
200 and their SHA-256 values match the existing asset names. This supersedes the
earlier fallback-only screenshots, but is not physical-device or hosted-login proof.
PHP lint/build, v1/v2/static checks and both offline round trips passed; candidate
hashes and the retained local DB evidence are unchanged. Code review found no blocker.

Normal public browser playback of the hymn advanced to 8.833896/28.408163 seconds,
readyState 4, paused false and no media error. It was then paused and the temporary
tab closed. The earlier direct HEAD 403 therefore does not establish a public
browser playback defect. This playback check is distinct from candidate/private
preview media policy, download behavior and article YouTube playback, which remain
unverified. See the [handoff boundaries](cms-phase-3-handoff.md#remaining-acceptance-boundaries)
before any hosted validation or public switch. No database/production mutation,
publication, delivery or dependent-lesson change occurred in this step.

### Authorized isolated hymn database result — 2026-10-30

The maintainer explicitly authorized the proposed local backup/restart/run/shutdown
after runner preparation and review. The
[handoff](cms-phase-3-handoff.md#authorized-local-hymn-execution--2026-10-30)
records the verified stopped backup (201 files, 211,839,647 bytes), exact owned
process/server identity checks and graceful shutdown. Setup and the article suite
were not replayed. All six hymn groups passed with real SessionManager sessions,
CSRF, HTTP modules, editor/preview, PDO persistence and distinct publisher review.
The actual editor changed/restored the Coptic field and saved a second revision
equal to the full candidate. No saved text mutation or synthetic hymn content was
introduced. The approved candidate hash remains
`92368f8dbd172da359f6b634b6904ce6873cfe7b697c2f40bb68ba2364021c58`.

Final local totals are seven sessions, three items, eight revisions and twenty
audits, with five accounts/four editorial rows/one marker unchanged. All prior
content/account/grant/audit/original-session snapshots matched. The earlier article
result is byte-unchanged. Published pointers/events/delivery remain zero.
`analysis/cms-phase-3/db-acceptance/runtime/hymn-result.json` retains sanitized
results, hashes, backup and shutdown evidence. Sessions stayed in memory; no
cookie/storage export was written. MySQL/PHP/browser are stopped and all data/logs
and the pre-hymn backup are retained; no cleanup/reset SQL occurred.

The preparation-only status below is historical and is superseded by this explicit
execution. Both suites and setup must not be replayed on the used fixture.
This does not establish playback/download behavior, font identity/cross-device
typography, hosted runtime/cookies/cache, complete production source inventory or
public legacy-anchor/consumer compatibility. No production, public switch, delivery
or dependent-lesson change occurred. Full Phase 3 acceptance remains open.

### Visual verification and prepared local runner — 2026-10-30

The maintainer approved visual checks and preparation of a guarded hymn acceptance
runner with `PLAN_APPROVED`, explicitly reserving database execution for a later
decision. The retained MySQL fixture remains stopped. No database connection,
session creation, hymn import or application change occurred in this step.

Ignored `hymn-visual-check.mjs` renders the actual PHP private preview template
through the existing read-only memory repository, then serves actual built MDB/
preview assets on an ephemeral loopback port. This bypasses real authentication;
it cannot establish session or DB acceptance. The four
`hymn-preview-{390,1440}-{light,dark}.png` captures and
`hymn-visual-result.json` record matching viewport/scroll widths, a loaded image,
no page JavaScript exceptions and all three working language toggles. All four
captures were visually inspected. Coptic is visible through fallback under the
computed `Cairo, sans-serif` family; the concrete fallback font and cross-device
glyph/typography fidelity are not established. The full provenance block makes the
mobile preview long but causes no measured horizontal overflow. No presentation
fix or new custom style was introduced. jQuery and Font Awesome CSS were blocked
in this isolated check; public image/font requests were allowed with no-referrer.
No audio playback or download action was performed.

Direct public audio HEAD returned HTTP 403, while the normal public browser page
exposed its source URL. This does not prove browser playback failure or success.

Prepared ignored files `db-acceptance/hymn-acceptance.mjs` and `hymn-helper.php`
have no default DB connection. PHP lint, Node syntax, offline pinned-input checks
and acknowledgement-refusal checks passed. The reviewer found a disabled clean
Save button and a wrong response URL in the initial runner; both were corrected
before any DB execution. The runner now changes/restores the exact Coptic field
through real input events and waits on the actual revisions POST route. Read-only
re-review found no remaining execution blocker; this is code review, not a run.

#### Conditional local execution review

- Target remains only `cms_phase3_article_542d` on the owned MySQL 8.4.3 process,
  TCP 127.0.0.1:13363 and the exact retained `runtime/mysql-data`; HTTP port 18763.
  Configuration, helper, old router/setup/result and both candidates are pinned.
  Real PDO must verify schema/port/datadir/version before writes. The process
  preflight verifies the launcher/child ancestry, binaries and config arguments.
- Required baseline: five accounts, five sessions, four editorial rows (one
  inactive), two exact existing item IDs, six revisions and sixteen audits, with
  no publication/delivery. The article head must match its original candidate and
  recorded administrator approval; its earlier revoked editor session remains.
- Expected bounded writes, only after separate execution authorization: two new
  synthetic sessions via the real SessionManager; one hymn item and two unchanged
  candidate revisions via the actual API/editor; four create/save/submit/approve
  audits. The editor submits and a distinct publisher approves. Expected final
  counts are seven sessions, three items, eight revisions and twenty audits.
  Accounts/grants/marker remain five/four/one; all published pointers/events/work
  remain zero. New session validation updates only those new sessions' activity.
- Inline helper SELECT/SHOW/readiness queries are low-risk read-only checks.
  Existing SessionManager INSERTs/sliding expiry UPDATEs and existing workflow
  INSERTs/narrow UPDATEs are medium-risk local mutations. No DDL, DELETE, reset,
  role/grant update, setup replay or new migration is proposed. HTTP tooling rejects
  content writes outside hymn 40 and transition actions other than submit/approve.
- SHA-256 snapshots of all prior accounts, marker, grants, items, revisions,
  audits and original sessions must match after the run. Session values remain
  captured only in memory; no cookie/storage export is written. A run marker
  precedes the first write and blocks blind replay after partial failure.
- Before future execution, preserve the stopped local fixture and its original
  result as recovery evidence/backup. On failure stop the owned processes and
  retain partial state for review; no automatic rollback/delete or retry is
  provided. The runner stops only its own PHP/browser; starting and gracefully
  stopping the verified retained MySQL process is a separately authorized step.

The new runner has **not** been executed against a database. No production access,
hosted cookie/password-login, publication, delivery or dependent-lesson change is
authorized by preparing it. Full Phase 3 acceptance remains pending.

### Offline hymn candidate checkpoint — 2026-10-30

The maintainer approved the scoped offline candidate plan with `PLAN_APPROVED`.
Ignored files under `analysis/cms-phase-3/` are `prepare-hymn-candidate.mjs`,
`hymn-40.candidate.json`, `hymn-roundtrip-check.mjs`, `hymn-40.rendered.html` and
`hymn-40.acceptance.json`. Source hashes are pinned against the review package;
the preparation/check tools use only existing sibling `gray-matter`/`jsdom`
dependencies and are not release inputs or contributor setup requirements.

Candidate SHA-256:
`92368f8dbd172da359f6b634b6904ce6873cfe7b697c2f40bb68ba2364021c58`.
It uses the existing v2 schema with ten blocks: four headings, one audio block,
recording links, one aligned passage, performance note, usage prose and reflection
prose. Approved Coptic codepoints are unchanged, Arabic/pronunciation are unchanged,
and the sole approved reflection correction is applied. Five usage entries and four
reflection bullets retain order; Scripture and its reference remain nested in the
first bullet. Source `footer` presentation is represented by a separate paragraph
inside the same blockquote, not a newly inferred citation ID or URL.

The audio caption explicitly labels the recording credit; canonical authors are
empty. Original frontmatter, source hashes, legacy Coptic encoding/text, recording
field provenance, approved correction and original image URL are retained in the
2,837-byte `metadata.source`. The current CDN illustration maps to `imageUrl`;
it is not duplicated as a body image. Audio, original download-handler href and
SoundCloud link retain their observed URLs. Audio renders with `preload="none"`.
Usage remains semantic prose; no typed ritual taxonomy or schema extension is
introduced. Performance note presentation is a semantic informational note.

Actual PHP validation/rendering passed. Source-based checks compare text,
codepoints, attribution, URLs, paragraph/list/blockquote nesting and all five source
hashes. Eight negative mutations were detected: changed combining mark, wrong
pronunciation, omitted note, flattened Scripture, recording credit as author,
missing download link, reverted approved correction and unsafe audio URL.

This is offline semantic evidence. No hymn database import, authenticated hymn
save/preview, playback, download execution or visual typography acceptance occurred.
Candidate anchors are lowercase stable IDs; the legacy `headingAudioSection`,
`headingtextSection` and `headingAboutSection` names are recorded as provenance
mapping only. No aliases or public-reader change were implemented; fragment and
consumer compatibility remains a later gate. Public DOM evidence is not a complete
production DB inventory. Full Phase 3 acceptance remains open.

### Maintainer content approval — 2026-10-30

After reviewing the package, the maintainer replied “Approved” to the Unicode Coptic
transcription and proposed `الملك المسيج` to `الملك المسيح` correction. These two
content decisions supersede the pending status at package preparation below.
The approved Unicode text is:

> Ⲱⲥⲁⲛⲛⲁ ϧⲉⲛ ⲛⲏⲉⲧϭⲟⲥⲓ : ⲫⲁⲓ ⲡⲉ ⲡ̀ⲟⲩⲣⲟ ⲙ̀ⲡⲓⲒⲥⲣⲁⲏⲗ : ϥ̀ⲥ̀ⲙⲁⲣⲱⲟⲩⲧ ⲛ̀ϫⲉ ⲫⲏⲉⲑⲛⲏⲟⲩ : ϧⲉⲛ Ⲫ̀ⲣⲁⲛ ⲙ̀Ⲡ⳪ ⲛ̀ⲧⲉ ⲛⲓϫⲟⲙ

Retain the exact codepoints and original legacy text/encoding as provenance; the
review package retains the original reflection and records the approved correction
for a future candidate. Maintainer acceptance does not establish independent font
fidelity, complete current source or live media verification. Attribution mapping,
optional languages, image/media semantics and remaining source/mapping questions
stay open. No import, database operation, public switch or publication is authorized
by these content decisions.

### Current public browser evidence — 2026-10-30

A subsequent anonymous browser navigation loaded the current hymn page. Its DOM
confirms one matching Arabic/pronunciation/legacy-Coptic row and the performance
note. Recording source is
`https://assets.madraset-elshamamsa.com/audio/al7an/OsanaAnagil?t=.mp3`
with MIME `audio/mpeg`, credit `المعلم عماد معلم كنيسة السيدة العذراء بالدقي`,
a local download-handler link and
[SoundCloud](https://soundcloud.com/shamamsa-mef/osanaanagil).
There is one audio element and no iframe in the recording section. Audio playback,
SoundCloud playback and download-handler behavior were not tested.

The loaded about illustration is
`https://assets.madraset-elshamamsa.com/images/Sha3anin.jpg` (natural width 300,
existing alt empty). The source template also uses the image for social preview.
The reflection has four list items, with the Scripture quote and reference nested
inside the first. Coptic computed font family is `CopticFont`; font-file identity
and independent glyph equivalence remain unproven. This current public DOM evidence
supplements the earlier cached-page/403 checkpoint; no production DB completeness
or independent audio availability is inferred. Details remain in the ignored review
package. No login, playback action or production write was performed.

### Review package checkpoint — 2026-10-30

The maintainer authorized a Unicode transcription for review, explicitly keeping
it unapproved and retaining the original encoding/text. A subsequent
`PLAN_APPROVED` authorized the ignored local review package
`analysis/cms-phase-3/hymn-40-review.md` and these documentation updates. It is not
an importable candidate, source acceptance or authorization for database writes.

The package records source hashes, the original legacy row, mechanical output from
the existing [converter](../../madraset-elshamamsa.com/elearning/legacy-coptic-converter.php),
aligned unchanged Arabic/pronunciation, usage, reflection and outstanding decisions.
None of the converter's three source-specific substitutions occurs in this row.
Its `Pu` maps mechanically to `Ⲡ⳪`; this abbreviation, spelling, source font/glyph
equivalence and combining marks remain subject to human review. Do not treat
successful conversion as reviewed Coptic or normalize the output automatically.

The web tool returned a cached representation of the
[public hymn](https://madraset-elshamamsa.com/al7an/php/Osbo3ElAlam/OsanaAnagil.php)
on 2026-10-30, labelled crawled two months ago. Its three language rows agree with
the committed index; Arabic/pronunciation also match the MDX. This is cached-page
evidence, not a fresh full HTML capture or production DB comparison. Direct
anonymous HTML retrieval returned HTTP 403. Current media URLs remain unverified.

The cached page includes `*هذا المرد يقال بعد مرد كل إنجيل`, absent from the MDX.
Preserve it as a separate performance-note decision rather than silently omit it.
The [index exporter](../../madraset-elshamamsa.com/php/algolia/export_al7an_records.php)
maps `Authors` from `Tasgil`, a recording credit, and takes only the first ten rows
per language. Its one indexed row cannot prove current DB completeness or hymn/
reflection authorship. Neither the MDX nor index establishes the current recording
URL. Image semantics, optional languages and the complete authoritative source also
remain open. The proposed `المسيج` to `المسيح` correction is unanswered; original
reflection wording is retained. No application, source, schema or database changed
in preparing the package.

The MDX supplies Arabic/pronunciation, usage notes, reflection, Scripture reference,
recording attribution and an image URL. It has no Coptic section. The Algolia record
contains a Coptic row in legacy font encoding (beginning `Wcanna qen n3etsoci`).
It is not a reviewed Unicode transcription.

The maintainer must still identify the authoritative complete source. The specific
Unicode transcription and typo correction are now approved above. Keep source
encoding provenance. Never
replace missing text with synthetic fixtures, guess glyph mappings or silently
correct source wording. In particular, the MDX reflection contains `المسيج`; any
correction follows the explicit approval above rather than silent normalization.

Confirm passage alignment, optional languages, recording/media and image semantics,
usage hierarchy and reflection/reference placement. v1 translations belong to their
passage; richer usage/media metadata needs a mapping or schema amendment. The UI
retains unknown encoding labels without converting text. Legacy-font glyph fidelity
and reviewed Unicode typography remain acceptance gates, not proven by byte tests.

The shorter pilot is not evidence for long hymns. Local structural checks may use
more than ten labelled verification passages; selecting/importing another real hymn
requires separate scope. Verification text must never be promoted as teaching text.

## Acceptance record

### Authorized isolated database result — 2026-10-30

The maintainer separately authorized local SQL setup and selected execution of the
acceptance suite. The [handoff](cms-phase-3-handoff.md) records identity checks,
Windows transport/process details, the strict initial-draft resume after a test
wait correction, actual results and shutdown. Nine groups passed using real
SessionManager sessions, CMS HTTP handlers, PDO/MySQL persistence, editor/preview,
CSRF/version guards, review/restore and local revocation; account/save/repository
responses were not mocked. Static browser bundles were mirrored locally and
third-party requests were blocked.

The exact candidate hash remained
`8ac8c8f545a7f018ab846693bcf87623cc20a0529b89afc95d8e44c444e7e96a`.
It was staged only in the disposable local schema. Final state contains two local
items (article plus synthetic v1 fixture), six revisions and sixteen audits; there
are no published pointers, publication events or delivery rows. Local test-title
edits in intermediate revisions do not amend the candidate or accepted teaching
text. Services were stopped gracefully and data/evidence retained; no reset or
deletion was used to recover the initial test race.

MySQL 8.4.3 / PHP 8.3.30, a minimal account fixture and loopback HTTP are not
production-runtime, password-login, hosted-cookie/cache or whole legacy-page
evidence. No production content import, grant or SQL was performed by the agent.
The maintainer's earlier hosted first-CREATE denial is recorded separately with
its reported-evidence limits. Human source acceptance and hymn Coptic/media review
still block full Phase 3 completion.

### Database preparation checkpoint — 2026-10-30

The separately approved preparation/review plan produced an ignored disposable
database setup proposal and guarded acceptance tooling under
`analysis/cms-phase-3/db-acceptance/`. The [handoff](cms-phase-3-handoff.md)
records the exact target, SQL impact/review and synthetic identity limits.
Static/syntax/no-database guard checks passed at preparation, before any database
was initialized, connected, started or written. The separately authorized local
execution above supersedes that pending state. SQL-review approval alone still
does not establish real acceptance or authorize execution/import/publication.

Full acceptance of both pilots remains **pending**. Article summary author and
speaker attribution are confirmed above and the article's offline candidate has
passed semantic round-trip and isolated session-backed database checks. Human
acceptance, hosted integration and hymn Coptic/media/source acceptance remain
unresolved.
The editor starts new pilot forms empty and imports no candidate automatically.
Record the chosen source revisions, approved field/block/anchor mapping, remaining
omissions, reviewer and acceptance date here when those decisions are supplied.
Do not infer source acceptance from architecture approval or an empty production
CMS listing. Full Phase 3 exit remains open until faithful reviewed round trips and
compatibility checks are complete.

## Verification boundaries

Temporary checks live under ignored `analysis/cms-phase-3/`, outside release inputs;
they are not contributor prerequisites or committed deliverables. Local renderer
and PHP guard checks establish escaping, semantic structure, byte preservation and
private response behavior. Browser checks with mocked API responses establish UI
behavior, not MySQL transactions or real-account authorization. Phase 2 persistence
evidence remains historical; new real authenticated local/host acceptance must not
be claimed from mocks. Hosted UI deployment and production mutations require
separately approved scope; obtain a fresh complete backup before data changes.
