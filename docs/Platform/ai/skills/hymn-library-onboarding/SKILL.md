---
name: hymn-library-onboarding
description: Add or update a hymn in the website Al7an library from DOCX or existing hymn text, audio recordings, and optional hazzat; prepare reviewed SQL, CDN upload inventory, PHP entry page, and a scoped PR.
---

# Hymn library onboarding

Use this for the canonical website hymn library. Curriculum lesson promotion and
assistant corpus ingestion have their own skills. This workflow does not authorize
SQL execution, CDN uploads, SoundCloud publication, deployment, or merging a PR.

Read the root `AGENTS.md` first. Coordinate with
[`php-site-maintainer`](../php-site-maintainer.md),
[`sql-change-reviewer`](../sql-change-reviewer.md), and
[`r2-migration-operator`](../r2-migration-operator.md) for their owning operations.
Apply the current approval requirements, not approvals copied from another hymn.

## Discover the actual inputs

- Inspect the current dump/schema and `al7an/la7nGeneration/` templates. The site
  root is `madraset-elshamamsa.com/`. `scripts/lib/sql-dump.mjs` can parse existing
  INSERT records without executing SQL. A dump's next ID is a proposal; recheck
  live conflicts through a human-reviewed preflight before insertion.
- Capture title, text source, category/subcategory and predecessor, difficulty,
  recording credit, each recording's label, language, performers, optional timing
  information, reflection, hazzat/caption and intended SoundCloud slug. Recording
  credit differs from the card's performers; do not infer the singer from them.
- Preserve the user's source. When copying existing hymn rows, retain the source
  entry unless its removal is explicitly requested. Do not assume a file labelled
  `دمج` is a concatenation of other recordings.
- Inspect an attached hazzat image before staging it. Keep it unchanged unless
  image editing is explicitly requested. A caption-free image uses an empty
  `Comments` array; incidental text inside the image is not a separate caption.

## Extract and map text

DOCX hymn tables commonly have cells in this XML order: Coptic, Arabic
pronunciation, Arabic translation. Verify this on the document itself. Preserve
all rows, character case, accents, punctuation and significant whitespace.

Read OOXML runs, paragraphs, tabs and manual breaks; joining only `w:t` nodes
loses source line breaks. If Word locks the document, try a read-only stream with
`ReadWrite,Delete` sharing. Never modify the DOCX to make extraction easier.

Store Coptic as Unicode, shown with `css/coptic-font.css`. Avva_Shenouda text in a
DOCX often looks like Latin keyboard encoding: convert it before writing SQL. In
that font `` ` ``, `=` and `~` mark the letter that follows them (Unicode U+0300,
U+0305 and U+0307 go after the letter), and `1 8 9 ( _ { | >` print nothing.
Genuine Unicode Coptic must not be transliterated or silently re-encoded.

Map aligned rows into `la7nCoptic`, `la7nMo3arrab`, and `la7nArabic` arrays in
`la7nText`. Preserve the existing optional `OtherLanguage` shape, normally `null`
when absent. Use `<br>` for source breaks in the current HTML renderer. Compare
each extracted cell with the SQL-decoded value, reversing only that deliberate
break conversion. Keep readable Arabic/Coptic as literal UTF-8 in generated SQL.

## Map the library record and page

Use the existing schema rather than adding fields or tables for each hymn:

- `Audio.AudioMemebers` is intentionally spelled that way. Each item uses
  `ServerFile`, `Description`, and `RenameString`; `VideoMembers` can be empty.
  Preserve recording order, supply correct download extensions, and use the
  established CDN key conventions. Do not assume all recordings are MP3.
- The player derives the SoundCloud slug from the PHP page filename and adds
  `-1` when there are multiple recordings. Confirm the resulting URL with the
  owner before publication. Multiple audio files already work through
  `AudioMemebers`; they do not require a shared-player change or new JSON field.
- `hazzatAndComments` uses `Hazzat` and `Comments` arrays. `imageURL` is the preview
  image; record its chosen source explicitly rather than inventing a cover.
- `la7nCard` uses `LoghetElLa7n`, `Byet2alEmta`, `MeenBey2olElLa7n`,
  `MostawaSo3obetElLa7n`, and `CommentOnMostawaSo3obetElLa7n`. Keep difficulty
  consistent with `DifficultyLevel`. Leave unavailable optional material empty.
- Initialize `la7nSocial` counters following nearby records and `pdfPaths` with
  the expected `Full`/`Kalam` keys. Reflection can be an empty string. Do not
  create an explanatory reflection/article if none was supplied.
- Choose an unused `OrderInSubCategory` between its intended neighbors when
  possible; do not renumber unrelated hymns. A new subcategory needs its own
  reviewed DB record and PHP page, not only a name on the hymn.
- The PHP hymn page sets its integer `$la7nId` and includes the existing
  `generateLa7n.php` at the correct relative depth. Its stored URL must match.

## Prepare reviewable SQL and media operations

Keep the original dump unchanged. Put narrowly scoped, human-run SQL in a new
`db_migrations/` file. Document the target environment, backup requirement,
expected row counts and rollback. Guard ID, URL/title, placement and source-text
assumptions. Many library tables are MyISAM; never claim a transaction can undo
their writes. Prepare the hymn unpublished and keep publication a separate human
step requiring the actual Africa/Cairo release date and readiness checks.

For each media object, list its local source, key, bytes, SHA256, content type,
cache policy, bucket/endpoint and credential source without exposing credentials.
Stage byte-identical files under ignored `cdn/` paths; do not commit binaries
merely because they are inputs. Check key absence, review individual upload
dry-runs and obtain the current operation's upload approval. Upload only the
reviewed objects, with no sync/prune/delete. Stop on collision or failure and
report partial progress rather than automatically retrying writes.

After upload, check public CDN MIME/cache/length and streamed SHA256 for every
object, plus audio range responses. A range check proves seeking support, not
successful audible playback in every browser. The owner may publish SoundCloud
separately; do not upload to that service without explicit instructions.

## Verify and hand off

Validate row counts/equality, metadata and JSON; render the actual PHP text,
audio, hazzat and about templates with representative record data. Check each
recording, download name and derived SoundCloud URL. Check the established
single/multiple-recording convention without changing shared behavior merely
to add recordings.

Run PHP syntax checks and the site build. Use browser playback/visual checks
when available; distinguish them from CLI rendering checks and describe any
remaining limitations. Keep temporary verification cases in an ignored local
directory, outside release inputs, as required by repository policy.

Use an isolated branch/worktree when unrelated changes are present. Include only
the approved page, SQL and necessary shared behavior/docs in a PR; honor its
template and report deployment separately from merging. Do not assume GitHub
deployment is enabled. Finish with links, checks passed, media upload status,
and remaining human SQL/SoundCloud/deployment steps.
