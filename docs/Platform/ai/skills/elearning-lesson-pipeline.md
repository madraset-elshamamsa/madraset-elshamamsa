---
name: elearning-lesson-pipeline
description: Use when selecting, extracting, reviewing, promoting, rendering, publishing, or preparing SQL for DOCX-sourced eLearning lessons across the site and content repositories.
---

# Skill: eLearning Lesson Pipeline

## Overview

Move canonical curriculum lessons through evidence, human review, promotion, rendering,
and handoff without collapsing distinct approval boundaries. A technically valid lesson
is not automatically approved content, an upload plan is not upload permission, and a
generated SQL file is never permission to execute SQL.

Read [`../../elearning-content-pipeline.md`](../../elearning-content-pipeline.md) for
the storage and reader contracts and use
[`../../elearning-test-checklist.md`](../../elearning-test-checklist.md) as the review
record for each batch.

## When To Use

- Inventorying canonical DOCX curriculum books for eLearning candidates
- Extracting lesson evidence or promoting reviewed MDX
- Deciding between an HTML fragment, `al7an:<La7nID>`, or a canonical first-party link
- Reviewing Arabic, Coptic, OOXML tables, images, alt text, fonts, or bidi behavior
- Generating eLearning manifests, review-only SQL, or an R2 upload plan

Do not use this skill for ordinary PHP reader work that does not change lesson content;
use `php-site-maintainer` instead.

## Repository Ownership

| Repository | Owns |
| --- | --- |
| `madraset-elshamamsa-content` | DOCX extraction evidence, review decisions, promoted MDX, rendered fragments, manifests, assets, and no-delete R2 publishing |
| `MadrasetElShamamsa-2021` | PHP lesson reader, pipeline documentation, and review-only SQL handoff artifacts |

Use separate worktrees and branches. Give each subtask a disjoint file set; do not let
two workers edit the same review record, manifest, migration, or pipeline document.

## Required Sequence And Stops

| Stage | Work allowed | Stop condition |
| --- | --- | --- |
| Inventory | Read canonical sources; propose 5–10 balanced candidates with book, pages, course, slug, complexity, and deduplication notes | Explicit content selection approval before extraction/promotion work |
| Extract | Write only ignored `.generated/elearning/` evidence and review scaffolds | Human source-page and lesson-boundary review |
| Review | Record deduplication, retention, asset, image/alt-text, and Coptic decisions | Every required decision must be explicit; `pending` cannot advance |
| Promote | Promote only reviewed lessons; use `--replace-approved` only for intentional regeneration of an already approved slug | Validation and rendered-output review |
| Handoff | Generate the manifest from `draft: false`, `qaStatus: approved` lessons | Exact `SQL_APPROVED` before generating, reviewing, or proposing inactive SQL; never execute it |
| Publish | Build and inspect the exact no-delete upload plan | Exact `MIGRATION_APPROVED` immediately before any R2 upload |

Earlier plan or architecture approval does not satisfy later content, Coptic, SQL, or
migration stops. Schedule pressure, a green test suite, or a previously tested publisher
does not waive them.

Content, image, and Coptic approvals do not have reserved repository keywords. They must
be an explicit user decision naming the lessons/samples approved, then be recorded with
date and scope in the content repository's eLearning review decisions and the completed
batch checklist. Silence, a general “looks good,” or approval of a different stage is not
sufficient. Use the exact `ARCHITECTURE_APPROVED` keyword when a batch introduces a new
course/storage contract or changes canonical delivery behavior; an already documented
per-lesson Al7an choice is still recorded in the content review decision.

## Lesson Review Contract

For every candidate:

1. Confirm the canonical DOCX, source hash, page range, course key, section, and lesson
   boundary against extraction evidence.
2. Check for an existing canonical lesson or hymn. Prefer `al7an:<La7nID>` when the
   curriculum should remain inside the lesson reader and the published Al7an record is
   the canonical content. Use an absolute first-party HTTPS link only when direct library
   delivery is intentional. Do not build a duplicate fragment for either choice.
3. Decide explicitly which images are retained. Give instructional images reviewed alt
   text; mark genuinely redundant context images decorative; exclude unapproved media.
4. Review tables and merges against the source, including `gridSpan`, vertical merges,
   headers, reading order, and any meaningful run colors.
5. Preserve real Unicode Arabic and Coptic. Compare every promoted Coptic passage and
   Coptic-only table cell to the canonical source. For Al7an, render them RTL and left aligned in a bidi isolate (user-approved rule,
   2026-10-14; reader1103). Other subjects retain LTR Coptic isolates. Text direction
   must not reverse table columns or change Unicode order; verify combining marks
   stay with their base characters in both fonts.
6. Prefer the unmodified FreeSerifAvvaShenouda lesson font, with Noto Sans Coptic as the
   persistent alternative. For embedded Al7an content, convert only recognized legacy
   encoding; preserve the original and use the legacy font when a character is unsupported.
7. Treat literal `<br>`, `<br/>`, and `<br />` in canonical Al7an text fields as
   intentional newlines. Normalize them before legacy Coptic conversion and render one
   real line break in each Coptic, pronunciation, Arabic, or alternate-language line.
   Never display an escaped break marker or convert `br` into Coptic letters; escape
   all other source markup. Compare complete hymn passages and break counts live.

For batch balance, prefer coverage across at least two subjects and two grade bands when
the approved canonical sources allow it. Avoid selecting only lessons with the same
delivery type, and keep enough low/medium-complexity lessons that one unresolved Coptic,
media, or table-heavy lesson cannot block the entire batch. Explain any exception in the
candidate proposal rather than forcing artificial balance.

## Paragraphs and lists in generated MDX

Preserve teaching paragraphs and reviewed list structure as real HTML blocks.
Standalone MDX expressions such as `{"نص الفقرة"}` separated by blank source
lines do not reliably produce paragraphs: adjacent expressions can render as one
continuous text run. Use explicit `<p>` elements for prose, `<ul>`/`<ol>` with
`<li>` elements for lists, and a separate block for a section label above a table.
Native Word numbering is supported by the extractor; that does not repair older
promoted MDX. Compare the compiled fragment, not only the source line breaks.

For a formatting-only correction, preserve wording, Unicode, Coptic marks,
tables, illustrations and exercise bindings. Check mobile and desktop paragraph
spacing, visible list markers and the block before the table. Apply an approved
shared correction to each existing source version; do not create or publish a
missing level merely to make the versions match. Keep publication to the exact
reviewed lesson HTML objects, with the normal migration approval checkpoint.

For mixed Arabic/Coptic tables, preserve RTL column order while isolating complete
Coptic expressions LTR, including attached placeholders, hyphens and slash-separated
alternatives. Put the Arabic meaning and Coptic expression in distinct blocks when
the reference does so. Preserve exact Coptic code points and combining marks; a
layout correction is not transcription approval. Compare semantic columns and cell
spans against the source PDF, not just total grid width. Check both reader fonts,
themes and narrow screens for clipping, split words, mark clearance and overflow.
Use MDB alignment/spacing first. If the shared cell minimum forces unnecessary
width, document a minimal lesson-local geometry exception; do not change all lessons
or overwrite newer shared CSS for a scoped correction.

## Children’s Visual Practice

For children’s lessons, make practice picture-led: present a clear, relevant
image and ask the child to identify, count, compare, or explain what they see.
An image must support answering the question; do not add a decorative picture
to a text-only quiz. Keep prompts short and concrete, with native MDB answer
buttons, immediate explanatory feedback and unlimited retries. Reuse reviewed
lesson artwork or authentic photographs and existing character identities.
Never generate replacement saint faces or invent inscriptions.

Center photographic icon artwork within its frame, preserve proportions and
complete identifying features, and exclude unrelated borders or flowers when
requested. Make details legible on the narrowest supported screen. Provide
useful alt text and a readable fallback when an image fails; do not rely on
color, dragging, hover, or inaccessible image-only controls. Check visual
questions and feedback in both themes, on keyboard and touch. Keep all source
teaching paragraphs intact and separate practice progress from LMS completion.

In a gallery, keep introductory teaching outside the guided stop sequence.
For mobile photo details, inspect the prior lesson’s photo-anchored bottom
overlay pattern before introducing another interaction. Keep the selected
detail visible, make long explanations scrollable, and retain Close/Escape
and a visible focus return.

## Interactive Question And Narration Handoff

For MCQs, reuse the Conversation lesson (`reader.php?id=1010`) question,
native MDB answer-button and immediate-feedback pattern. Follow the shared
[frontend-polish MCQ convention](frontend-polish.md); use existing MDB utilities
and paired theme tokens before introducing documented minimal scoped exceptions.
Keep explanations, keyboard/touch access, retries and browser-local practice
separate from official LMS completion. Do not commit/upload new agent verification
cases unless the user explicitly requests them as deliverables.

Give recordings a simple numbered handoff map before receiving them. For Service
Vestments (`1013`), `1`–`6` map to tunic, deacon stole, priest headgear, priest
breastpiece, bishop crown and bishop breastpiece. Audio-only MP4/M4A sources are
acceptable. Preserve originals; record source hashes and generate only scoped
publication copies under website `cdn/audio/`. Record the exact destination,
hash, format, duration, decode result and card script. Correct grammatical gender
in card labels and scripts together: `يلبسه` for البطرشيل and التاج.

File presence and successful decode do not prove the recording reads the correct
card. Verify browser decoding/playback and retain a separate explicit human
listening/content review checkpoint; never mark recordings approved merely
because they were supplied. Publication still requires its exact migration stop.

## No-Delete R2 Contract

Use `r2-migration-operator` for the operational review. The eLearning publisher must:

- default to dry-run;
- accept only a safe relative prefix such as `content/elearning`;
- enumerate exact HTML, CSS, font/license, and hash-named asset keys;
- upload with individual `aws s3 cp` operations;
- never run `sync`, `rm`, `--delete`, or consume deletion/tombstone lists;
- use short cache control for HTML/CSS and immutable cache control for every approved
  file under `assets/`; media/fonts remain hash-named and their licenses travel with them;
- require both `--execute` and `--yes` in addition to the external
  `MIGRATION_APPROVED` checkpoint.

The publisher may upload changed or complete eLearning output, but it never deletes or
prunes R2 objects. A generated deletion list is evidence for separate review, not authority.

## Example Batch Handoff

```text
Candidate: coptic-e3dady-example
Source: canonical-book.docx, pages 12–14, recorded SHA-256
Delivery: rendered fragment (not a canonical Al7an duplicate)
Reviews: boundary approved; two images retained with alt text; Coptic approved
State: draft=false, qaStatus=approved
SQL: generated for review only; not executed
R2: dry-run plan recorded; upload awaits MIGRATION_APPROVED; deletes=0
```

## Red Flags And Common Mistakes

| Red flag | Required response |
| --- | --- |
| “The overall batch was already approved” | Check the stage-specific approval; stop if it is absent |
| “The converter probably supports this character” | Preserve the original and use the legacy fallback; do not guess |
| “This hymn is short, so duplicating it is harmless” | Check typed Al7an or canonical-link delivery first |
| “The manifest contains deletes, so apply them” | Do not delete; deletion evidence is not authorization |
| “SQL generation passed, so run it” | Never execute SQL; provide only the review artifact |
| “The image is obvious” | Record reviewed alt text or an explicit decorative decision |

## Definition Of Done

- The completed checklist and dated content-repository review decisions record evidence
  and explicit approvals for every lesson
- Only approved lessons are promoted and emitted to production manifests
- Rendered Arabic/Coptic, tables, images, fonts, and canonical routing are spot-checked
- Tests and validation pass in the content worktree
- SQL remains review-only and unexecuted
- Any R2 action has an exact reviewed upload inventory, separate migration approval, and
  a reported delete count of zero


## Exact Coptic abbreviation and overline review

Legacy punctuation is source evidence, not a complete transcription rule. Never apply an overline to a whole Coptic word merely because an equals marker occurs somewhere in its legacy token. Inspect the original PDF/font and the exact affected letter range; compare Unicode code points and both reader fonts at mobile and desktop sizes. Converter success and span counts do not prove the glyphs or overline extent are correct.

For reader1112 / typed hymn20 (تين أويه إنسوك), the original L4 printed77 / PDF78 requires Ⲡ⳪ instead of the stray-punctuation display Ⲡ(_⳪. The bars belong only to ⲥⲗ in Ⲡⲓⲥ̅ⲗ̅, to ⲉⲑ in ⲡⲉⲉ̅ⲑ̅ⲩ, and to ⲅ in ⲡⲓⲅ̅. Preserve the initial letters and the final ⲩ without extra overlines. This dated user correction supersedes the earlier whole-token proposal for these exact hymn20 samples; retain that historical approval evidence.

Use an exact hymn/source-row guard for reviewed display transcriptions. Preserve stored canonical text, punctuation elsewhere, original source evidence, line breaks, direction and table geometry. Do not broaden the global converter or a generic abbreviation allowlist from one reviewed example. A changed canonical row must not silently inherit an old reviewed transcription. Record source hashes, expected glyphs and marks, untouched-hymn regressions and final live-reader evidence.


### Resolving a new abbreviation and checking its release

Updated 2026-10-17 after readers 1124 (hymn29) and 1125 (hymn168) exposed an undeployed display correction. A local conversion or approved content record does not prove that the public PHP renderer contains its guard.

1. Capture the complete current canonical Coptic row array and the actual reader HTML separately. A legacy fallback class, literal equals signs in Unicode, or an expanded abbreviation is a failed check. Keep the original canonical storage unchanged.
2. Inspect the original PDF and embedded legacy font. In Avva Shenouda, the equals glyph has zero advance and fixed ink width: its overhang may reach a neighboring letter. Determine the marked bases from that evidence; do not overline the whole token or expand it into a full word. Preserve case, genkem, punctuation, paragraph/line breaks and the exact partial suffix.
3. Transcribe only reviewed bases using combining overline U+0305 after each affected Unicode letter. Empty font glyphs may be omitted only for the exact reviewed source sequence. For example, the source-font outlines prove the (9 and _119 artifacts below are invisible; that is not permission to strip arbitrary parentheses, numbers or underscores elsewhere.
4. Put the transcription in an exact hymn-ID and complete-row-array guard in the existing PHP renderer. Match after the reader's existing trimming and break-tag normalization. Any changed row must fall back unchanged and fail the verification gate; never widen the global abbreviation allowlist or converter from one example.
5. Run the [display verifier](../../../../scripts/verify-elearning-hymn-display.php) on the freshly captured canonical JSON with --require-reviewed. It checks consistency and unresolved encoding, not the human source-mark decision. Exercise a changed row, an unrelated hymn, all source line breaks, both reader fonts and both themes.
6. After an explicitly authorized merge/deployment, capture the actual public reader again and use --reader. The complete Coptic row array must match the reviewed renderer. Local previews, CDN fragment checks and CI results cannot substitute for that release check.

Reviewed L4 examples (hymn29: printed90–91 / PDF91–92; hymn168: printed94–96 / PDF95–97):

| Legacy sequence | Reviewed display | Exact extent |
| --- | --- | --- |
| I=3=c | Ⲓⲏ̅ⲥ̅ | Eta and sigma; initial iota unbarred |
| P=x=c | Ⲡⲭ̅ⲥ̅ | Chi and sigma; initial pi unbarred |
| A=l (9a=l a=l | Ⲁⲗ̅ ⲁⲗ̅ ⲁⲗ̅ | Lambda only in each abbreviation |
| I=l=3=m | Ⲓⲗ̅ⲏ̅ⲙ̅ | Lambda, eta and mu; initial iota unbarred |
| Pen=c=w=r | Ⲡⲉⲛⲥ̅ⲱ̅ⲣ̅ | Sigma, omega and rho; Pen unbarred |
| Pen=c=wr | Ⲡⲉⲛⲥ̅ⲱ̅ⲣ | Sigma and omega only; rho unbarred |
| I_119=3c | Ⲓⲏ̅ⲥ | Eta only; no expansion to Ⲓⲏⲥⲟⲩⲥ |
| P=xc | Ⲡⲭ̅ⲥ | Chi only; sigma unbarred |

The fixed-width source bar can slightly overhang the next glyph; this does not authorize an additional full-letter bar. These examples are source-scoped transcriptions, not generic substitution rules. Preserve the deliberately approved canonical %cwovn opening of hymn29 even though the source DOCX has Tcwovn.

Save canonical JSON as either a record containing La7nID, URL and la7nText, or its decoded la7nCoptic/la7nMo3arrab/la7nArabic object. The tool reads local files only and never fetches database data, executes SQL, changes canonical text or publishes. Exit0 means checked output matches; exit1 means source/display/release drift; exit2 means invalid input.

~~~sh
php scripts/verify-elearning-hymn-display.php --hymn-id 29 --source canonical-29.json --require-reviewed
php scripts/verify-elearning-hymn-display.php --hymn-id 29 --source canonical-29.json --require-reviewed --reader reader-1124.html
php scripts/verify-elearning-hymn-display.php --hymn-id 168 --source canonical-168.json --require-reviewed --reader reader-1125.html
~~~
