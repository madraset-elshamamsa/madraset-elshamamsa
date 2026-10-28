# Sequence practice pattern

> Last updated: 2026-10-28 | Status: Implemented and verified locally; unpublished

## Decision and ownership

The user selected Holy Week, compared the existing reader 1019 with the proposed
interaction, approved the drag/drop “ابنِ المسار” prototype, and supplied
`ARCHITECTURE_APPROVED` for its adoption. The content repository owns the inert
Holy Week fragment; this repository mirrors it for previews and owns runtime assets.

The seven-day map, six Friday hours, teaching, source artwork and five MCQs remain
intact. The addition is optional practice with four selected events, in this order:
دخول أورشليم → تأسيس الإفخارستيا → الصليب → انتظار القيامة.
The labels and day hints reuse the existing lesson map. This subset is not the
complete week or a Friday-hours exercise. No new doctrinal explanation is added.

## Authoring contract

`elearning-sequence.js` mounts a `[data-elearning-sequence]` section. Each instance
contains a readable `[data-sequence-source]` fallback, a canonical `ol[data-sequence-items]`
with 2–12 uniquely identified `li[data-sequence-id]` children, labels marked
`data-sequence-label`, optional `data-sequence-hint`, and a hidden
`[data-sequence-ui]`. Keep real UTF-8 text in the fragment; no inline scripts/styles.

Use `data-sequence-mode="build"` for empty numbered slots and a bank of events.
`reorder` supports an initially shuffled list using the same controller; it is
available for future pilots and has model checks, but Holy Week pilots build mode.
An ID describes the event and must survive label changes and movement.

Drag bank buttons or placed-item grips; placing a bank item onto an occupied slot
returns the displaced event to the bank. Moving between occupied slots swaps them.
Tap/click adds the next free slot; native up/down and return buttons provide full
keyboard access. Escape cancels dragging. Hints, reveal and unlimited resets are
available. Incorrect-order feedback identifies an inverted pair using approved day
hints. Feedback is announced through a polite live region.

The fallback is hidden after successful mounting; no duplicate review disclosure is
shown. Day hints use the MDB success emphasis token, distinct from station labels.
Station choices and filled slots use borderless MDB cards with subtle shadows;
the hint toggle uses a green outline and paired theme tokens to separate actions
from movable content. Native button semantics retain keyboard and tap access.
Movement controls align to the inline end (left in RTL), sharing the station row
on desktop and wrapping into an end-aligned row on narrow screens.

Without JavaScript, or with malformed authoring data, the ordered source remains
readable. State lasts only for the mounted page: no network, storage, account,
quiz-attempt, grading or lesson-completion integration.

MDB supplies controls, spacing and theme colors. The scoped CSS exception supplies
spatial slots, grips, drop cues, drag ghost, 44px targets, narrow-screen wrapping
and reduced-motion behavior. The reader loads assets only for the approved marker
`holy-week-four-events`; register a new reader marker deliberately for another pilot.

## Integration and preview

- Canonical/mirror: `content/elearning/activities/holy-week.html` in each repository.
- Runtime: `elearning/js/elearning-sequence.js` and `elearning/css/elearning-sequence.css`
  under the website directory; registered in `site-cdn-assets.json`.
- Reader: conditional CSS/JS in `elearning/Lessons/reader.php`.
- Library: T02/A07 and P04 link to the allowlisted Holy Week example.
- Local preview: `/elearning/Lessons/pattern-library-preview.php?example=holy-week#hw-sequence`.
  Requires PHP's local development server, loopback client and
  `ELEARNING_PATTERN_PREVIEW=1`; other environments receive 404.

## Verification record

On 2026-10-28:

- PHP syntax checks passed; Vite 8.2.1 site build passed with locked dependencies.
- Content validation and typecheck passed. The standard Turbopack build rejects
  the local dependency junction, so the same build ran successfully with Next's
  `--webpack` mode, followed by the normal fragment fixer and lesson postprocessor.
  `verify-interactive.mjs --require-all` confirmed all registered outputs match.
- Existing content suite: 71/72 passed. The baseline canonical-books assertion
  expects 37 preparatory-book headings but finds 36; reproduced before this change.
  No book or inventory assertion was altered.
- Isolated model checks passed placement, gaps, swaps, displacement, invalid IDs,
  inversion feedback, reset/reveal and identity retention. New verification cases
  are ignored local artifacts, outside release inputs.
- Browser: native pointer drag from bank into a slot, click placement, incorrect-pair
  feedback, Enter-key correction to success, reveal and reset passed. Light/dark
  layouts were inspected; 360px and 768px had no horizontal overflow.
- Retention check: removing only the new section and navigation link restores the
  baseline fragment exactly (after newline normalization). Five MCQs remain.
  Canonical and website mirror bytes match.

Baseline fragment SHA-256:
`d6d34fc35192a6e3da3a344e837e505ec68a491a99d0cdf840fb3fa94d171d80`.
Updated fragment SHA-256:
`6b32de9eadf7c27deabd3195fa7221ddcc7aadf60a6fd838e8061e46723dce89`.

## Release boundary

No production upload, SQL, merge or deployment occurred. Before publication, review
the exact fragment and two runtime assets together, obtain the separate migration
approval, then verify reader 1019 live. Hardware touch and assistive-technology
acceptance remain human checks; desktop pointer and keyboard checks do not prove them.

Related: [pattern library](elearning-pattern-library.md),
[pilot briefs](elearning-pattern-pilots.md),
[base Holy Week activity](elearning-holy-week-activity.md),
[content pipeline](elearning-content-pipeline.md).
