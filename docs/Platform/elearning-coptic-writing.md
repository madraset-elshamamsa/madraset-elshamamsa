# Coptic sentence-writing practice

> Last updated: 2026-10-23 | Status: Implemented; deployment tracked by the release PR

Lesson 1052 provides **أقرأ الدرس / أجرّب الكتابة** stages using the same wrapping
MDB stage-button pattern as lesson 1093 (Marriage). The writing stage hides
the lesson panel, including its media, PDF link, outline and references. It does
not change official lesson completion, quizzes, account points or published content.

Direct practice link:
[lesson 1052 writing practice](https://madraset-elshamamsa.com/elearning/Lessons/reader.php?id=1052#writing).
The fragment opens practice immediately, survives reload and follows hash navigation.
Tab changes replace the fragment without adding history entries or losing query
parameters. The normal lesson URL continues to open the lesson panel. Stage links
mark the active step with `aria-current="step"`, include forward/back actions,
and focus/scroll to the selected content rather than a tab control. Ordinary
lesson fragments retain their intended targets.

## Reviewed teaching text

The user approved the attached image as the source, then explicitly approved this
transcription and the explanation **لـ / الخاص بـ** for ⲙ̀ on 2026-10-23:

Ϧⲉⲛ ⲫ̀ⲣⲁⲛ ⲙ̀ⲫ̀ⲓⲱⲧ ⲛⲉⲙ ⲡ̀ϣⲏⲣⲓ ⲛⲉⲙ ⲡⲓⲡ̀ⲛⲉⲩⲙⲁ ⲉⲑⲟⲩⲁⲃ ⲟⲩⲛⲟⲩϯ ⲛ̀ⲟⲩⲱⲧ ⲁⲙⲏⲛ

**باسم الآب والابن والروح القدس، إله واحد، آمين.**

Arabic anatomy sits under the corresponding Coptic segments; articles and nouns
remain separate within each word. Four phrase groups follow the image. The
sentence contains 52 base letters and six jenkim positions.

## Authoring and reuse

- [Activity registry and renderer](../../madraset-elshamamsa.com/elearning/coptic-writing-activities.php):
  `elearning_coptic_writing_activity(int $lessonId): ?array` returns a definition
  or `null`. Definitions contain a stable `id`, Arabic `translation`, and nested
  `phrases → words → [Coptic segment, Arabic anatomy]` arrays. Add only reviewed
  sentences. Markers are Unicode combining grave accents attached to their bases.
- [Reusable keyboard](../../madraset-elshamamsa.com/elearning/js/coptic-keyboard.js):
  `CopticKeyboard.mount(host, {onCharacter, onMark, onDelete, onClose})` returns
  `setPending(boolean)` and `destroy()`. Character callbacks receive Unicode;
visible keys show Coptic glyphs with optional English shortcut labels. `translate(key)` maps a single physical Avva
  key or Unicode Coptic letter; unsupported or multi-character strings return
  `null`. Physical mappings follow the existing PHP converter's alphabet
  mappings, including `a → ⲁ`, `f → ⲫ`, `4 → ϥ` and backtick → jenkim.
- [Activity controller](../../madraset-elshamamsa.com/elearning/js/elearning-coptic-writing.js):
  derives slots and expected marks directly from registry text. Its small
  `CopticWriting.createAttempt(text)` model supplies `enter`, `mark`, `clear`
  and `score`; the DOM adapter owns navigation, feedback and celebration.

The reader conditionally loads the keyboard and controller as deferred scripts
from the same origin. It preserves the existing Coptic font preference. No
new dependency, font download contract, database/API or content-repository
registration is introduced. The original lesson remains readable without JS;
practice controls stay hidden until the controller initializes.

## Input, feedback and scoring

Click any gap to choose it. Correct letters display reviewed capitalization,
receive a success state and advance; incorrect letters stay amber until replaced.
Accepted answers remain accepted if a wrong letter is typed while revisiting them.
Retry hints distinguish ⲟ/ⲱ and ⲫ/ϥ by shape. Case does not affect correctness.

Physical backtick uses Avva prefix order: press it before the next letter,
including during continuous typing after auto-advance. The pending jenkim is
visible on a dotted circle in the selected gap immediately. A misplaced pending
mark appears amber. If the base letter is mistyped, its already entered prefix
mark survives retrying the base; deleting removes the mark first. The on-screen
key uses the same prefix rule: after `qen`, jenkim belongs to the next empty gap,
never the previously accepted ⲛ. Selecting an accepted letter explicitly permits
later corrections. Missing marks do not block completion. A note appears when a word
is complete; the final summary links back to every missing position. A mark on an
unmarked position remains visible in amber and receives no bonus. Its base letter
is retained, and Backspace/delete removes the mark before deleting the letter.
Explicitly incorrect marks must be removed before completion; optional omitted
marks still permit completion. One accepted letter contributes one
practice point; each correctly marked position contributes one additional point.
Revisiting a position cannot duplicate credit. Clearing a position removes its
current letter and mark credit. There are no error penalties.

Completion hides the keyboard, scrolls the success summary into view and
celebrates once per attempt with a viewport-wide burst lasting about three seconds.
Reduced-motion users get the success summary without particles; enabling reduced
motion also clears an active burst. Late mark corrections update the score without
replaying confetti. Restart clears the attempt; tab switching preserves it;
reload starts fresh. State stays in memory and is never sent to the LMS.

Copy/cut, paste, drops and browser insertion are blocked within answer cells.
Buttons accept one keyboard event at a time and ignore held-key repeats. Other
site controls keep their normal clipboard behavior. Learners can return to the
lesson tab; this is practice, not a secure examination.

Physical Avva input reaches the selected gap throughout the active practice tab,
including after clicking explanation text. Inputs, textareas, selects, editable
regions, composition and modified shortcuts retain native handling. The hidden
lesson tab does not capture typing. Hiding the on-screen keyboard preserves
physical typing and auto-advance without reopening it.

An optional English shortcut appears under each Coptic key, toggled with the
compact **ABC** button (accessible name: **ABC — إظهار مفاتيح الكمبيوتر**).
Examples: `a → ⲁ`, `j → ⲅ`, `f → ⲫ`, `4 → ϥ`.
Learners should select an English keyboard layout. The key glyphs retain their
Coptic accessible names and expose shortcuts through `aria-keyshortcuts` and
tooltips. ABC and English hints are hidden below 768px or on a coarse-pointer
touch device; large fine-pointer screens retain the toggle. Jenkim follows the
alphabet. The keyboard has no extra heading;
ABC and the labelled delete/hide icons share one compact MDB utility row,
with delete/hide together on the right.

The practice view omits the introductory typing paragraph, the long jenkim
instruction paragraph and the standalone practice-points notice at the user's
request. The translation, anatomy, short live feedback, progress and result remain.

## Presentation and verification

Use MDB surfaces, utilities and theme variables. The scoped stylesheet documents
exceptions for fixed-size 44px letter targets, segment-aligned Arabic anatomy,
the sticky keyboard and confetti. The keyboard is bounded to half the dynamic
viewport height, with its utility row visible and its key grid independently
scrollable. This leaves room for the selected gap on short phones and in landscape.
Very narrow screens may scroll the answer area
horizontally to preserve whole words and touch targets. Page-level overflow is
not expected. Reader scroll tracking skips hidden lesson content. During practice
the completion bar stays in normal flow, avoiding overlap with the sticky keyboard.

Local verification cases live in the ignored `.codex/` directory and are not
release inputs. Verify physical and on-screen entry, retries, missing/misplaced
marks, late corrections, duplicate scoring, paste/drop blocking, restart and tab
state. Inspect 320/390/768/1280px in both themes, both reader fonts, focus order,
screen-reader labels and reduced motion. Run the existing relevant reader tests,
JavaScript syntax checks, PHP lint when available, and the site asset build.

The live lesson could not be reached during initial exploration. During release
preparation its public reader returned HTTP 200 with title **رشم الصليب | قبطي إعدادي**.
The user approved production deployment and the existing workflow's R2 uploads
on 2026-10-23 using `PLAN_APPROVED` and `MIGRATION_APPROVED`. Production reader
integration and the `#writing` deep link must be checked after deployment.
No SQL, canonical lesson content, workflow or credential changes are included.

Local verification on 2026-10-23: the input/scoring checks, JavaScript syntax
checks, asset build and Edge component browser checks passed. Browser checks
covered both actual Coptic fonts, four widths and two themes (16 screenshots),
mark timing, tab/restart state, clipboard/drop prevention, keyboard access and
normal/reduced-motion completion. PHP CLI is absent and Docker's daemon is not
running, so PHP lint and the database-backed reader were not verified. The
existing gamification contract suite passed three checks and failed its fourth
on a literal `elearning-reader.js?v=9` assertion; the workspace already used
`v=10` before this work and now uses `v=11` for the hidden-content guard. Existing
test sources were preserved.

The initial checks missed normal completion visibility: they counted particles
without checking screen coordinates and tested phone widths at tall viewport
heights. Follow-up touch checks use 320×568, 390×844 and 844×390, tap the actual
gaps/keys throughout the sentence and verify visible particles and the summary.
Actual iOS/Safari and Android-device verification remains outstanding; Chromium
touch emulation is not evidence of real-device compatibility.

For local review, the ignored preview server's `?completed=1` demo fills the
sentence through the normal input events and runs continuous canvas confetti.
Its stop/restart button and reduced-motion handling are preview-only; learner
completion retains the once-per-attempt celebration. Preview scripts and checks
remain outside release inputs.

Related: [frontend conventions](ai/skills/frontend-polish.md),
[lesson pipeline](elearning-content-pipeline.md).
