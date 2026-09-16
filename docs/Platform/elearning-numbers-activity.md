# Interactive Coptic numbers

> Last updated: 2026-09-16 | Status: Deployed and verified on lesson 1018

## Behavior

The user selected **الأرقام** for Primary 1–2, chose count-then-compare, browser-local
completed groups, a reading-first release without spoken audio, and review/restoration of the
numeral overbars. They proposed clicking a herd of sheep and supplied a visual reference.
`PLAN_APPROVED` authorized implementation, not publication.

The activity opens with ten sheep. Freely selectable smaller herds cover 1–10 in groups
1–3, 4–6 and 7–10. Each sheep counts
once in any order. Its badge retains the assigned number; revisiting it recalls that
number without increasing the total. A finite half-second hop replays on selection.
The number card shows the quantity, Coptic numeral, masculine form and pronunciation.
On narrow screens a compact visual copy stays above the flock. Reduced motion keeps
sheep static. Native buttons provide keyboard and touch access. Advancing focuses the
first sheep of the next herd. Recounting preserves completed-group checks.

All ten masculine/feminine pairs and eight contextual notes remain readable without
JavaScript. Three matching rounds support either selection order and desktop dragging;
five quantity questions offer Coptic masculine number words as choices, with hints and
unlimited retries. The redundant image disclosure was removed at the user's request.
Sheep are original inline SVG teaching illustrations,
not copied from the reference website. No new Coptic sentences are added; supplied recordings are documented below.

Only completed group IDs persist under `el-numbers-completed-v1`. Partial rounds and
matching state are in memory. Other tabs merge valid group IDs; malformed or unavailable
storage does not prevent practice. This is shared browser/device state, not account
progress. The script never calls an LMS endpoint or changes official completion/points.

MDB supplies cards, buttons, badges, grid, spacing and color tokens. Scoped CSS covers
the sheep layout, Coptic typography, accessible theme states and reduced motion. The
existing PHP-scanned build retains the flex utilities used here; no purge configuration
or dependency change is part of this feature.

## Sources and review boundary

Source: `L2-Primary-1&2.docx`, SHA-256
`8ba245aa97ebff4f7987a212c48c79f425f483f78d83e84e502658718d2accb6`.
The hash matches the existing Numbers MDX metadata. Visual comparison used
`L2-Primary-1&2_v3.pdf`, SHA-256
`efa0c7f96539d7b02efc72b6df6637deaf7813cec506d4fd1cded5bb62734372`:
printed pages 47–48 are PDF pages 48–49.

The PDF shows bars above all ten numeral symbols; the prior approved MDX/sample packet
contains plain letters. The local revision adds one combining overline (U+0305) after
each numeral base in MDX and the activity. Existing genkem marks and number words are
unchanged. Both fonts load and the marked symbols are included in browser checks.
The content checkout's `migration/elearning/numbers-activity-review.md` lists the ten
review candidates. Historical Batch 3 approval records remain historical; they are not
silently relabeled as approval of this correction. Obtain explicit approval of the
new symbols and interactive presentation before release, then update scoped review
records. Do not regenerate approved MDX without preserving the reviewed correction;
the new source-retention test detects lost numeral bars.

## Ownership and integration

The content repository owns `content/elearning/activities/numbers.html`. This website's
[fragment](../../content/elearning/activities/numbers.html) is its identical preview mirror.
The [reader](../../madraset-elshamamsa.com/elearning/Lessons/reader.php) loads
[CSS](../../madraset-elshamamsa.com/elearning/css/elearning-numbers.css) and
[JavaScript](../../madraset-elshamamsa.com/elearning/js/elearning-numbers.js) only for
`data-elearning-activity="numbers"`; activity navigation replaces the legacy outline.

Content changes add the Numbers output mapping to the postprocessor, publish-set
calculation and interactive-output guard. The canonical output must exist before
replacement; malformed IDs or executable markup are rejected. Registered stale output
fails publishing checks. Intentional rollback requires removing both registration and
override, restoring the reviewed original object first.

Site base: `332e48e7d697efda0ac44b26e39f4094a35f34db`.
Content base: `093329471b29ef2b5177d8fc088e5ce4cfd7544c`.
Both use `codex/interactive-numbers`; content is isolated at `.worktrees/content-numbers`.
The OneDrive source files were not modified. The ignored helper `.worktrees/build-numbers.py`
was used to construct the source-derived HTML; canonical HTML is the durable
artifact, not a new automatic semantic-generation workflow.

## Verification

Use the [lesson checklist](elearning-test-checklist.md) and
[Numbers tests](../../madraset-elshamamsa.com/tests/elearning-numbers.test.mjs).
The [local test server](../../madraset-elshamamsa.com/tests/helpers/numbers-preview-server.mjs)
renders the real PHP reader with mock API responses and local assets; it performs no SQL.

```powershell
# From madraset-elshamamsa.com; set PHP_BINARY to a local PHP CLI.
# Optional NUMBERS_CONTENT_ROOT selects the isolated content checkout.
# NUMBERS_FONTS_ROOT selects the locally cached Cairo woff2 directory.
node --test --test-isolation=none tests/elearning-numbers.test.mjs
npm run build

# From the content checkout:
npm run validate:elearning
npm run build
npm run test:elearning
npm test
node scripts/elearning/verify-interactive.mjs --require-all
```

Local checks passed: five Numbers browser tests; 59 content eLearning tests with two
source-inventory tests initially skipped; both inventory tests passed separately with
`ELEARNING_SOURCE_DIR` set to the read-only curriculum directory. Two build-regression
tests passed. The complete content build produced 1,152 pages and 15 lesson fragments.
The website build and PHP syntax checks passed. The existing installed website Vite
runtime is 8.0.10 rather than the lockfile's 8.2.1; no shared dependency was modified.
Content used a clean lockfile install. Existing Next metadataBase warnings remain.

Coverage includes all ten herds, double clicks, revisiting, keyboard advance, replay,
matching by keyboard/dragging, MCQ retries, cross-tab storage, storage failure, no-JS
reading, both actually loaded Coptic fonts, 360/768/1280px layouts, reduced motion and
light/dark text contrast. Local screenshots are ignored under `.worktrees/numbers-review`.
A reviewer identified lost focus on Next; the regression was reproduced and fixed.

## Production release

The user explicitly requested deployment of this Numbers presentation to lesson 1018,
then supplied the main-worktree environment location for the scoped R2 publish.
Website [PR #95](https://github.com/madraset-elshamamsa/madraset-elshamamsa/pull/95)
merged as `d623ec89dd79c76399ed1cf4529421a3e5094693`;
[production CD](https://github.com/madraset-elshamamsa/madraset-elshamamsa/actions/runs/35116944727)
completed successfully. Content [PR #10](https://github.com/madraset-elshamamsa/madraset-elshamamsa-content/pull/10)
merged as `4d28d6ad0e5d000da5c8d18f196368fdd4249687`.

After runtime deployment, the reviewed scoped publisher uploaded 21 objects to
`site-assets/content/elearning`: one Numbers HTML fragment and 20 immutable MP3s;
zero objects were deleted. The existing fragment was backed up before upload.
No database, workflow, original curriculum or original audio files were changed.

Published fragment SHA-256:
`6187421074a3d9881d50f7d9def4967b2b99e4a897f24861b60809edc7065ba2`.
Previous fragment backup SHA-256:
`407fafc8b195da7f22b8af900f0cee8408f6b263325ebb04cb3db6e9aa932efb`.

Live browser verification at reader ID 1018 confirmed ten sheep, counting pronunciation
enabled without autoplay, actual first-click audio playback, twenty listen buttons,
independent optional ambience, motion-off behavior and a 360px layout without overflow.
Every published recording returned HTTP 200, `audio/mpeg`, immutable caching and the
expected SHA-256. The public fragment hash matches the reviewed source and preview.

The remaining text below preserves the release procedure and source-review context.

The user requested deployment to reader ID 1018. Its live title and existing number
table match this lesson. Content key:
`elearning/coptic-primary-1-2/coptic-primary-1-2-numbers.html`.

The eventual website release must be a reviewed PR merged to `main`, triggering
`Deploy production`. Verify that CD succeeds and both Numbers assets are served before
replacing content. Content code changes request broad full sync flags; do not run a
whole-content publish. Review an isolated set for the canonical lesson key
`content/elearning/coptic-primary-1-2/coptic-primary-1-2-numbers.html`, back up the existing
object, obtain `MIGRATION_APPROVED` immediately before upload and verify the output hash
and actual reader. Include the 20 hash-named MP3 assets listed in the content audio inventory. Any required architecture/config
change needs its own approval. SQL work requires `SQL_APPROVED`; SQL is never executed.

## Approved scenery and effects follow-up

The default herd has ten sheep; quantity quizzes show the approved Coptic masculine
words. The meadow uses decorative inline SVG with existing MDB theme tokens. Counting
has a short hop; finishing has a finite celebration and a replay button that preserves
the count. Reduced motion disables these animations.

The initial synthesized counting tones have been replaced by the supplied recordings.
Counting sound is on by default at the user's request, starts on a sheep click, and is muted when the page is
hidden or left. Muting/resetting stops pending tones. Unsupported audio leaves
practice usable. No Coptic speech is generated.

## Supplied recordings integrated locally

The user supplied `C:/Users/Yoga/OneDrive/Desktop/Coptic Audio/الأرقام`.
All 20 filenames match the existing masculine/feminine Coptic words exactly. Copies
preserve the original bytes (210,524 total) and use SHA-256 filenames under the content
repository's existing `content/elearning/assets/` convention. The durable inventory is
`migration/elearning/numbers-audio.json`; source files remain untouched.

With counting sound enabled, selecting or revisiting a sheep plays its assigned number's
masculine recording. Each comparison card has explicit masculine/feminine listen buttons,
usable even when automatic counting sound is off. One shared player prevents overlap;
reset, mute and page hiding stop playback. The completion animation accompanies the spoken
number; the celebration replay retains its optional synthesized chime. Recordings load on
demand. Playback failure leaves the lesson usable and announces a retry message.

All recordings decoded in the browser; seven browser tests, five content tests, the
interactive-output guard and website build passed. Filename mapping and byte integrity
are verified; this does not claim an independent linguistic review of the spoken content.

## Final meadow behavior and release verification

Counting pronunciation defaults on, with no autoplay before a sheep click. Ambient
synthesized bleats remain independently opt-in and occur at quiet, irregular intervals
while the meadow is visible. They stop offscreen/page-hidden and yield to recorded
pronunciation. Motion can be stopped; this disables grazing, selection hops and celebration.
Reduced-motion preferences disable all sheep movement. The redundant image disclosure
was removed as requested. Source MDX retains the original evidence and image.

Current-main content build completed (1,152 pages, 15 lessons); 64 eLearning tests passed
with two source-inventory tests skipped, both build regressions passed, and content
validation/output guards passed. Website build and eight browser tests were exercised,
including real recording decode and deterministic ambient/motion behavior. Independent
review found a motion-toggle gap; it was fixed with a regression assertion.

## Meadow refinement (2026-09-16)

Following live feedback, sheep now move continuously with staggered, gentle idle motion.
Selection hops return to idle motion afterward. Reduced-motion and the motion switch
still stop all animation. Settings are collapsed under `إعدادات الصوت والحركة`.
Ambient bleats are enabled by default, unlocked by the first sheep click, and recur
roughly every 3–5 seconds while visible, yielding to Coptic pronunciation. Offscreen
playback stops. The tone is slightly louder while remaining below the spoken recordings.
The existing recordings and teaching content are unchanged. Eight browser regressions,
five content checks, canonical output verification and the website build passed.
