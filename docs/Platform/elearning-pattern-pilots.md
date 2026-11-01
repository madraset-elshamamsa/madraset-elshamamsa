# Lesson pattern pilots

> Last updated: 2026-11-01 | Status: Consolidated pilot decisions; local, held and released scopes distinguished

## Current reconciliation — 2026-11-01

Use the [Design Library and full lesson tracker](elearning/template-tracker.md) for current consolidated decisions, examples and proposals. Older dated sections below remain the historical baseline.

- **P04 / Holy Week 1019:** four-event drag/drop builder was released, with live checks reported in the referenced chat; website PR 178 and content PR 46. The original teaching and five revision questions were retained.
- **P05:** Simoti recall/reveal was evaluated and not adopted for chanting. The replacement is L5 conversation reader1053 with checked writing from audio or a situation. User approval covers presentation, five situations and seven recordings; deployment is explicitly held because 11 of 18 phrases lack matched recordings. L4 is a later adaptation; younger activities remain unchanged.
- **P06 / Books 1029:** two comparisons and four explanatory situations exist as a local preview. Human review of new wording and the adult/teacher adaptation remains pending. The base lesson retains its primary 1–2 identity.
- **A11–A15:** saved placement, missing-part, completion, image-puzzle and crossword ideas. They are proposals. The tracker adds A16–A18 and W01–W12 as clearly marked online/print ideas, without changing runtime catalogs or quiz support.
- **Assessment:** existing public practice and local checked writing do not establish a published graded quiz. Q05–Q08 remain grading extensions. Technical checks are not learner-effectiveness results.

The original library started with 24 entries. The saved P05 backlog expanded it to 29; the Design Library now describes 32 online recipes (T01–T06, A01–A18, Q01–Q08) and 12 print/workbook ideas. Stable IDs are preserved. These are documentation counts, not component or deployment counts.

## Scope and evidence

These briefs turn the [24-entry catalog](elearning-pattern-library.md) into
lesson-sized evaluation packages. They combine three existing exemplars with
three proposed extensions/adaptations. Existing teaching approval does not
automatically approve new prompts, recordings, questions or presentations.

`PLAN_APPROVED` on 2026-10-26 authorizes documentation only. A separate
`PLAN_APPROVED` on 2026-10-27 authorized the local gallery and three existing
example wrappers using the file plan presented in this chat. New pilot behavior
still requires its file-level plan and content review.
Follow the [lesson pipeline](ai/skills/elearning-lesson-pipeline.md) for source
selection, retention, Coptic/media review, promotion and publication. No source
lesson source, content worktree, SQL, publication manifest or public object changed
in the initial documentation milestone or the local gallery slice. Gallery PHP,
scoped CSS/JS and its metadata registry are the new local runtime files.

## Pilot overview

| Pilot | Lesson / audience | Template and activities | Starting evidence / new work |
| --- | --- | --- | --- |
| P01 | Letters 1003; early primary. Numbers 1018 is a secondary quantity variant | T01; A01, A02 | Existing examples; extract and evaluate a reusable recipe |
| P02 | Iconostasis 1020; early primary, with optional adult beginner presentation | T06; A03, Q02 | Existing guided scene; evaluate explanation → practice → recap |
| P03 | Conversation 1010; early primary; optional teen/adult wording | T03; A04, A05, Q04 | Existing matching/contextual practice; distinguish practice from proposed assessment |
| P04 | Holy Week 1019; preparatory/secondary and adult learners | T02; A07, Q01; Q06 later | Local sequence-oriented lesson; reconstruct-order activity is proposed |
| P05 | Simoti candidate; `al7an-e3dady-simoti`; teens/adults | T04; A06, A10, Q03 | MDX inspected; canonical delivery and recording/segments require reconciliation |
| P06 | Liturgical Books 1029; adult/teacher adaptation of primary teaching | T05; A08, A05, A10, Q04; Q05 later | Existing gallery; comparison/application presentation is proposed |

Pilot state for all six library packages is **proposed**. The source lessons have
their own implementation/review states. None has passed this library's reuse
criteria simply by being listed here.

## Source locations and provenance

Paths below identify evidence inspected on this machine, not portable ownership
or canonical release branches. At implementation, locate the current authoritative
revision and record the exact commit and approved source hash. Preserve historical
hashes; do not update them merely because another source edition exists.

| Pilot | Inspected evidence | Source metadata and qualification |
| --- | --- | --- |
| P01 | `.worktrees/holy-week-content/content/elearning/coptic-primary-1-2/coptic-primary-1-2-letters.mdx`; content main `INTERACTIVE-LESSONS.md` | Letters: `L2-Primary-1&2.docx`, metadata pages 28–46. Historical source hash is recorded in MDX; broad/overlapping source ranges need boundary review before re-extraction |
| P02 | `.worktrees/content-iconostasis/content/elearning/taqs-primary-1-2/taqs-primary-1-2-iconostasis.mdx`; [activity record](elearning-iconostasis-activity.md) | `L2-Primary-1&2.docx`, printed 9–10; v4 PDF 10–11; recorded source hash begins `6ba8747d` |
| P03 | `.worktrees/holy-week-content/content/elearning/coptic-primary-1-2/coptic-primary-1-2-conversation-words.mdx`; [activity record](elearning-conversation-activity.md) | `L2-Primary-1&2.docx`, historical metadata page 45; later PDF boundary differs. Nine reviewed phrases; historical and current source editions are distinct |
| P04 | `.worktrees/holy-week-content/content/elearning/taqs-e3dady/taqs-e3dady-holy-week-rite.mdx`; `migration/elearning/holy-week-activity-review.json` in that worktree | `L5-E3dady.docx`, printed 7 / v2 PDF 8. Ledger maps reader 1019 and records content accepted/release pending; historical hash begins `a08fcb9d`, current-local hash `27926146` |
| P05 | `C:/Users/Yoga/.codex/worktrees/e009/madraset-elshamamsa-content/content/elearning/al7an-e3dady/al7an-e3dady-simoti.mdx` | `L5-E3dady.docx`, metadata page 74, source hash begins `27926146`; `qaStatus: approved` is source metadata, not approval of this new listening pilot |
| P06 | `.worktrees/liturgical-books-content/content/elearning/taqs-primary-1-2/taqs-primary-1-2-liturgical-books.mdx`; [activity](elearning-liturgical-books-activity.md) and [later portrait record](elearning-liturgical-books-portrait-release.md) | `L2-Primary-1&2.docx`, printed 17–19 / v4 PDF 18–20; historical hash begins `d11b53c5`. Adult use is an audience adaptation; retain the original primary course identity |

The P01–P04/P06 relative paths start at this repository root. Content main is
`C:/Users/Yoga/OneDrive/Desktop/madraset-elshamamsa-content`. Worktree existence
and metadata are evidence, not proof of public deployment or final source selection.

## P01 — Explore, name, recognize

**Teaching objective:** recognize a taught Coptic letter and connect its written
form with the reviewed name/sound. Use Numbers separately to test whether the
same overall flow also suits quantity recognition; do not make letter recognition
and counting one overloaded lesson.

**Flow:** choose a small group → explore cards → read/listen where recordings
exist → identify a taught item → read explanatory feedback → revisit a recap.
For Numbers, select each object once, connect total to numeral/word, then compare.

**Inputs and reuse:** existing Letters fragment and reviewed labels; reviewed
Numbers artwork/numerals for the secondary variant. Keep stable item/progress
IDs. Missing recordings leave an honest reading-first version; do not generate
pronunciation or replace reviewed Coptic marks.

**Evaluation:** use a small reviewed subset before applying the recipe to all
letters. A child can operate cards after one instruction, identify an item in a
changed order, and explain the quantity connection in the Numbers variant.
Verify keyboard/touch, no duplicate counting, replay/reload behavior and complete
no-script teaching. An adult beginner can use the same teaching with quieter
presentation. Q02 is a future reviewed quiz variation, not an automatic output
of discovery cards.

**Selection/status:** existing source example; no new content selection implied.
Audit current release and retention before changes. Estimated complexity: medium.

## P02 — Explain, inspect, try: Iconostasis

**Teaching objective:** connect a visible iconostasis detail to its taught name
and meaning, rather than memorize a hotspot's position.

**Flow:** short orientation outside the tour → freely choose a guided detail →
inspect its explanation → answer a picture-led recognition/application prompt →
read why → return to the whole scene and recap.

**Inputs and reuse:** current reviewed scene, eight stops and teaching paragraphs;
preserve authentic artwork and accepted labels. Reuse the photo/detail overlay
approach and existing MDB controls. Keep selected details visible on narrow
screens; long explanations scroll without covering the detail. References R01
and R05 inform the recipe, but no specific PBS game has been audited.

**Evaluation:** a child can find and describe a detail without relying on color
or narration. Test a differently framed reviewed image as transfer evidence.
Keyboard navigation exposes the same stops, Close/Escape returns focus, image
failure retains useful teaching, and both themes preserve legibility. Check that
all source teaching remains available and practice never calls completion APIs.

**Quiz companion:** coordinate Q02 with the existing course-102 quiz owner.
Do not duplicate private question files or treat a public practice answer as a
newly approved graded item. Estimated complexity: medium.

## P03 — Phrase in context: Conversation

**Teaching objective:** choose an appropriate reviewed greeting/phrase in a
concrete situation and connect it to its meaning.

**Flow:** read/hear a phrase → select matching meanings → choose a response to
a situation → inspect feedback → optionally role-play. Keep the existing
everyday/church-context distinction and all nine taught phrases.

**Inputs and reuse:** current approved phrases, pronunciation, illustrations
and supplied recordings. Existing records note seven everyday recordings and
two saint greetings without supplied recordings; verify current inventory rather
than silently filling the gaps. Keep audio optional and phrase text usable.

**Evaluation:** matching works with either selection order, keyboard and touch;
dragging is optional. A learner can choose the phrase in a second reviewed
scenario and explain why it fits. Teen/adult adaptations change prompt tone and
presentation without changing the phrase's meaning. Optional role-play asks for
no recording, upload or speech score.

**Quiz companion:** Q04 fits the current single-answer contract but needs its
own reviewed scenario. Q07 graded matching remains a later extension; public
practice matching is not a private assessment definition. Estimated complexity:
medium, with additional human review for new scenarios.

## P04 — Reconstruct a meaningful sequence: Holy Week

**Teaching objective:** relate the reviewed Holy Week events to their order and
meaning. Do not confuse the seven-day sequence with the separate Friday-hour
sequence in the existing local lesson.

**Flow:** orient on the complete sequence → explore teaching by day → reconstruct
a small approved set → inspect a specific misplaced relationship → retry →
explain one connection. Preserve free access to teaching and distinguish each
sequence explicitly. Choose the initial subset with the content reviewer.

**Inputs and reuse:** existing source, seven-day/six-hour teaching and reviewed
imagery from the local Holy Week worktrees. New reconstruction prompts, feedback
and any subset are additional reviewed content. The accepted presentation in
the source ledger does not approve this new interaction or its publication.

**Evaluation:** up/down buttons and direct selection provide the full interaction
without dragging. Stable IDs survive shuffling; reset affects the attempt only.
Feedback explains a relationship, not merely the correct index. A learner can
describe why an item precedes another. No timer, forced day unlock or LMS
completion coupling is introduced.

**Quiz companion:** begin with Q01 single-choice about a taught relationship.
Q06 graded ordering needs an explicit scoring/equivalent-order design first.
Confirm selection of reader 1019 and inspect current work before implementing.
Estimated complexity: medium–high; source presentation already exists locally.

## P05 — Listen, understand, rehearse: Simoti candidate

**Teaching objective:** connect one reviewed hymn section with its meaning and
rehearse it voluntarily. This is not a pronunciation-accuracy assessment.

**Candidate:** سيموتي, `al7an-e3dady-simoti`, course `al7an-e3dady`. Inspected MDX
references the first-party `al7an/php/Tasbe7a/Semoti.php` page. Resolve the
canonical hymn ID, current delivery mode and recording rights/review before
choosing segments. Do not create a second authoritative hymn text or invent a
reader ID. Human lesson selection remains pending.

**Flow:** context/meaning → user-started section playback → aligned passage →
optional repetition → recall a taught meaning → reveal explanation → recap.
The reader's canonical shared-hymn display remains the teaching authority.

**Inputs:** approved passage boundaries, aligned languages, recording and exact
start/end map, complete text, and reviewed recall prompts. Recording availability,
segment accuracy and human listening approval are unresolved prerequisites;
source MDX alone establishes none of them.

**Evaluation:** replay targets the intended section, stops on navigation, handles
failed media and permits reading without listening. Coptic order/marks, line
alignment and both fonts remain correct. A learner can explain the section's
meaning after recall. No microphone permission or learner recording is required.

**Quiz companion:** Q03 is optional and requires a reviewed audio item. If an
accessible transcript discloses its answer, author an equivalent reviewed text
item rather than claiming both measure the same listening skill. Estimated
complexity: high, due to canonical mapping and media review.

## P06 — Compare, explain, apply: Liturgical Books

**Teaching objective:** distinguish reviewed books by function and select the
appropriate book for a taught situation. Adult beginners and teachers are the
first adaptation audience; original course/source identity remains primary 1–2.

**Flow:** introduce the existing book gallery → select two books → compare
reviewed functions and use contexts → choose a book for a short case → explain
the distinction → consult the source-linked recap. Allow a narrow-screen stacked
comparison rather than shrinking a wide table.

**Inputs and reuse:** existing reviewed teaching, source images and current
gallery. Explicitly review the comparison criteria, new cases and adult wording.
Avoid introducing specialist liturgical distinctions unsupported by the selected
source; put separately approved enrichment in a clearly identified section.

**Evaluation:** adult beginners can compare without already knowing specialist
terms. A teacher can use the same view to explain a misconception. The learner
selects correctly in a second reviewed case and gives a reason. Check image
containment, readable labels, keyboard comparison selection and no-script text.
Any recall is voluntary self-check, not an account score.

**Quiz companion:** Q04 scenario single-choice is the first compatible variation.
Q05 multiple-select remains a future extension requiring an explicit scoring
policy. Existing course-102 quizzes remain with their authoring owner. Confirm
lesson selection and new presentation before implementation. Estimated complexity:
medium–high; the adult comparison flow is proposed, not already released.

## Coverage beyond the first six packages

Every catalog entry has a named lesson assignment. This is a pilot queue, not a
claim that all variants will be implemented in the first wave.

| Queue item | Entries | Named lesson and condition |
| --- | --- | --- |
| P01 quantity variant | A02 | Numbers 1018; separately evaluate recognition versus counting |
| P04 graded extension | Q06 | Holy Week 1019; assessment design and private delivery approval first |
| P06 graded extension | Q05 | Liturgical Books 1029; exact/partial scoring decision first |
| P03 graded extension | Q07 | Conversation 1010; pairing/scoring and assessment review first |
| P07 follow-up, not an initial pilot brief | A09, Q08; second T06 use | Coptic Writing 1052; existing local registry supports practice, while graded short answers need a separately reviewed Unicode/mark policy |

## Common acceptance and review record

For each pilot, record the source commit/hash and lesson identity, objective,
pattern IDs, audience/reading support, preview location, retained teaching,
new-content/media approvals, observed usability findings, defects and decision.
Keep proposed thresholds separate from observed results.

Proposed formative review: observe three suitable learners per first-wave
audience where feasible; include one adult/teacher review for P05/P06. This is
qualitative feedback, not a statistically valid effectiveness study. The teacher
or coordinator checks accuracy and whether the learner can explain or transfer
the idea. Record facilitation needed and repeated misconceptions; do not infer
mastery from finishing controls, self-report or repeated correct attempts.
Collect feedback without new learner telemetry or stored recordings.

Before marking a pattern **reviewed**:

- Complete human source/content/Coptic/media review for its exact scope.
- Check narrow mobile and desktop, touch/keyboard/focus, both themes, both
  Coptic fonts where used, reduced motion, failed media/storage and no-script
  teaching. Confirm no dependency on hover, color or dragging alone.
- Verify relevant content validation, build and existing tests in the actual
  content checkout; run website build for runtime/assets changes. Existing
  content commands are `npm run validate:elearning`, `npm run typecheck`,
  `npm run build` and `npm run test:elearning`. Registered activity changes also
  require `node scripts/elearning/verify-interactive.mjs --require-all`.
- Complete the applicable [lesson checklist](elearning-test-checklist.md) at
  implementation time. Keep temporary agent checks ignored/outside release
  inputs; existing repository tests remain intact.
- Preserve practice/quiz/completion separation, stable URLs and existing progress
  keys. Check private quiz keys never enter gallery HTML or public artifacts.
- Record learner/teacher feedback and resolve any failure preventing the intended
  task. A green build alone does not pass teaching/usability review.

Mark a pattern **reusable** only after documenting its input contract, fallback,
author checklist and a reviewed real-lesson example. Demonstrate a second use or
an independently reviewed adaptation before claiming cross-lesson reuse is
proven. Retire or revise patterns that add effort without improving the task.

## Implementation handoff

The next new-pilot plan should name exact pilot files, ownership and checkout
locations, demo data, preview-access rules, shared versus per-lesson runtime,
verification and rollback boundaries. Plan a small vertical slice first: catalog
entry → working example → named lesson → review record. Keep other lesson work
and the dormant content-management module undisturbed.

The initial local gallery has its scoped approval; new source selections and
teaching/media need explicit content review. Cross-cutting runtime/schema changes
need `ARCHITECTURE_APPROVED`. Any SQL proposal has its separate `SQL_APPROVED`
boundary and is never auto-executed; publication uses the exact migration/deploy
approval and reviewed inventory. No such operations are part of these briefs.

## Documentation milestone verification — 2026-10-26

Scoped checks passed for UTF-8 decoding, replacement characters, trailing
whitespace in the five touched documents, 32 local links/anchors in the three new
documents, 24 unique catalog IDs, six pilot briefs, seven reference IDs and a
pilot mapping for every catalog entry. The glossary's prior content was compared
with its pre-edit snapshot and preserved. Scoped `git diff --check -- CONTEXT.md`
passed; the other four documents are currently untracked and were checked directly.

No runtime build, content validation suite, learner study or live release audit
was run for this documentation-only milestone. The implementation checks listed
above remain acceptance requirements, not reported results.

## Local gallery verification — 2026-10-27

Implemented the approved five website files plus this record/catalog update.
The gallery links to three existing source-fragment examples. No new lesson
presentation, assessment format or shared runtime engine was built.

Checks run during this slice:

- PHP syntax checks passed for the page, catalog and example helper; JavaScript
  syntax check passed. Local verification used portable PHP 8.5.9.
- `npm run build` passed with the existing installed Vite 8.0.10 runtime. The
  package manifest specifies 8.2.1; dependencies/lockfile were not changed.
  Vite reported a non-failing imagetools plugin timing warning.
- HTTP checks returned 200 for the gallery and all three examples, 404 for
  unknown/path-like example requests and direct helper requests, and 400 for
  array-valued example/search inputs. An independent temporary server without
  the preview flag returned 404. No session cookie was sent by the new page.
- Server-rendered filter checks passed for all entries (24), templates (6), quiz
  variations (8), Al7an activities (2) and empty search (0). Every response kept
  all 24 native recipe disclosures, with nonmatches hidden. This checks the
  fallback HTML; JavaScript-disabled browser behavior was not separately toggled.
- Browser checks exercised combined filters, empty state/reset, native recipe
  opening with Enter, and session-preserved theme switching. Mobile 390×844 and
  desktop 1280×1000 layouts were inspected in light/dark themes; tablet 768×1024
  was also inspected in light mode. The expanded curriculum-band filter was
  rechecked after correcting a registry mapping error (primary 5–6: 19 entries).
  No horizontal
  overflow was observed in the checked gallery/example views. A small-label/theme
  switch contrast issue from legacy colors was corrected in the scoped CSS.
- Letters: selected Alpha and advanced from introduction to recognition.
  Conversation: matched a phrase and tried an incorrect then correct scenario
  answer, observing both feedback states. Iconostasis: entered the tour, opened
  the Last Supper detail and dismissed it with Escape. These are interaction
  spot-checks, not fresh acceptance of all source teaching or every activity path.
- No failed images were observed in the checked Conversation/Iconostasis views;
  no browser console errors were reported in the inspected tab log. Audio playback,
  every font/media failure case, and full offline behavior were not certified.

The gallery remains a local review surface. Pattern maturity is unchanged until
the teaching/usability and reuse criteria above are met. No learner study or
production release was performed.
