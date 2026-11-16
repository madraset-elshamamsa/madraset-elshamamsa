# eLearning lesson pattern library

> Last updated: 2026-11-15 | Status: Author gallery and published lesson examples

## Exercise audio feedback

Use the shared exercise feedback player where the activity already evaluates a
learner action. Play the correct or retry cue on the checked response and use
the completion cue when that action completes an exercise. The completion cue
replaces the correct cue on the same action. Keep the explanation and accessible
status in the activity. Restore, navigation, hints and reveals are silent.
An official quiz plays its completion cue only after a fresh save is confirmed.
Narration, pronunciation and ambience keep their own controls.

The learner's exercise-sound and Coptic-font choices are available in
`/elearning/#home-settings` and persist in the current browser. Readers retain
a quick sound switch and link to Settings for the font. Home level is saved to
the learner's account through the existing journey endpoint.

### Reader inventory

Public reader responses were checked on 2026-11-15, before deployment of the
shared audio change. The following pages served the corresponding activity
marker or controller. Guest checks establish reader and script availability.
Actual graded attempts depend on the learner session and quiz activation.

| Exercise | Public reader IDs |
| --- | --- |
| Letter recognition and tracing | 1003 |
| Conversation matching and situational choices | 1010 |
| Count, compare, and match | 1018 |
| Coptic Articles, Readings, and Possessives Compare & Repair | 1008, 1076, 1089 |
| Coptic–Greek words and Pronouns | 1016, 1017 |
| Coptic Writing | 1052 |
| Ready for Liturgy and Service Vestments | 1012, 1013 |
| Holy Week and Marriage, including sequence builders | 1019, 1093 |
| Iconostasis practice and placement, Incense questions, Liturgical Books questions | 1020, 1021, 1029 |
| Lesson-image puzzles | 1003, 1068 |
| Crossword practice | 1009, 1019, 1076, 1100, 1168, 1177 |
| Graded crossword reader bindings | 1004, 1061, 1091, 1101, 1166, 1175 |

Standard lesson quizzes share the same reader result flow. The dedicated
Alpha, Letters, Conversation, crossword and crossword quiz previews and the
playable Design Library examples load the shared player. Alpha has a working
preview and a marker-based reader integration. A public Alpha binding was not
identified in this inventory. Proposed catalog recipes have no executable
feedback path.

## Reader layout for optional exercises

- Put **أقرأ الدرس** and **أجرّب** above the teaching content. Open the lesson
  by default and show the selected view clearly. Keep practice available by
  direct link and support keyboard activation and browser Back.
- Match the tab row and exercise panel to the lesson's outer width. Use the
  same horizontal inset as the teaching text, including lesson-specific
  layouts such as the wider Letters reader. Give the tab row vertical padding
  and each tab at least a 44px touch target.
- Put a primary **التالي: أجرّب ←** button immediately after the explanation,
  before downloads and references. Use the same destination as the top tab so
  learners can start the exercise without scrolling back.
- Verify both navigation entry points, focus, width and padding at narrow and
  wide viewports in the reader. If an activity has a completion celebration,
  keep the visible success alert available with reduced motion.

## A14 lesson-image puzzle

The reader offers **أقرأ الدرس** and **أجرّب** when the lesson ID, school,
course and content path match an approved entry. Both views and the tab row
use the lesson reading width. The row uses the same horizontal padding as the
lesson text. The lesson opens by default, and `#lesson-image-puzzle` opens
practice directly.

| Reader | Pieces | Learning step |
| --- | --- | --- |
| 1003 · الحروف | Four | Assemble the church photograph and choose ⲉⲕⲕⲗⲏⲥⲓⲁ, the taught word for church. |
| 1068 · القربانة | Six | Assemble the offering bread seal and identify whom the central cross represents. |

A14 uses the drag and select-and-place pattern from A11 on lesson 1020. It adds
a full-image grid, an on-demand reference, a hint and a reveal that still leads
to the teaching question. Tap and keyboard controls call the same placement
action as dragging. The reader's font preference applies to the Unicode Coptic
choices and feedback. Optional practice state is held in memory.

A completed grid shows a visible success alert and plays the reader's shared
confetti before the follow-up. Reduced-motion preferences suppress confetti.
Reveal goes straight to the follow-up. When adding a reader exercise, verify
the two-tab layout, matching panel widths and padding, and the completion
state in the real reader on mobile and desktop.

The website binds both exercises without modifying the canonical lesson HTML.
The image references use the existing curriculum assets. To verify a release,
check both public readers and complete an exercise at each piece count; check
1020 as the separate A11 reference. Educator and learner review of piece counts
remains pending.

## Purpose and approval

Choose a teaching flow and interactions by learning objective, subject and learner
needs, then demonstrate them in a real lesson. This is the author-facing library;
the learner's course catalog remains a separate experience.

On 2026-10-26 the user confirmed a catalog plus working gallery, a broad idea bank
with six initial pilots, and coverage for children, teens, adults and teachers.
The reference direction includes the existing lesson collection, Master.dev,
Coursera and popular children's learning platforms. `PLAN_APPROVED` covers this
documentation milestone: this catalog, reference notes, pilot briefs, glossary
additions and alignment with the content-management design. It does not approve
gallery code, lesson edits, assessment changes or publication. On 2026-10-27 a
separate `PLAN_APPROVED` authorized the local gallery, 24-entry registry, three
existing example wrappers, scoped CSS/JS and updates to this catalog/pilot record.
It does not authorize new teaching, grading, source-fragment edits or publication.

On 2026-10-28, `ARCHITECTURE_APPROVED` authorized adoption of the selected Holy Week
“ابنِ المسار” prototype: canonical inert fragment, website mirror, reusable runtime,
conditional reader assets and gallery wiring. The accepted addition was published to reader 1019 on 2026-10-28 after separate
`MIGRATION_APPROVED`; the author gallery remains local. See [implementation and verification](elearning-sequence-pattern.md).

The initial catalog contains **24 entries: six lesson templates, ten activity
patterns and eight quiz formats**. An entry is a design recipe, not a claim that
a generic component, new graded format or public example already exists.

## Start with the teaching job

| Objective | Start with | Useful practice | Possible quiz variation |
| --- | --- | --- | --- |
| Recognize a letter, object or symbol | T01 | A01 discovery; A03 scene detail | Q02 picture single-choice |
| Connect a quantity with its symbol | T01 | A02 count and compare | Q02 picture single-choice |
| Use a phrase in context | T03 | A04 matching; A05 scenario | Q04 contextual single-choice |
| Hear, understand and rehearse a hymn | T04 | A06 listen/rehearse; A10 recall | Q03 audio single-choice, with reviewed media |
| Understand an ordered rite or sequence | T02 | A07 reconstruction | Q01 single-choice now; Q06 ordering needs support |
| Distinguish related books, objects or meanings | T05 | A08 comparison | Q04 application single-choice |
| Construct a Coptic phrase | T06 | A09 sentence building | Q08 short response needs support |
| Explain an idea and apply it elsewhere | T06 | A05 scenario; A10 recall | Q04 single-choice or teacher discussion |

Choose one main template and only the activities that advance its objective.
A lesson need not use every interaction its template permits. Teach before asking
for recall unless the activity is an explicitly optional prior-knowledge check.

```mermaid
flowchart LR
    O[Learning objective] --> N[Learner needs and subject]
    N --> T[Lesson template]
    T --> A[Activity patterns]
    A --> P[Named lesson pilot]
    P --> R[Teaching and usability review]
    R --> L[Reusable library example]
    T --> Q[Optional lesson quiz]
```

## Learner adaptation

Keep the current curriculum keys: `kg`, `primary-1-2`, `primary-3-4`,
`primary-5-6`, `e3dady`; subjects are `taqs`, `coptic`, `al7an`. The current
journey presents the final stage as preparatory/secondary. Adults and teachers
are proposed library audience tags, not new curriculum stages or account fields.
Do not infer ability from age or change the learner's saved stage.

| Audience | Teaching and presentation guidance | Check during the pilot |
| --- | --- | --- |
| Nursery / emerging reader | Picture-led prompt, one action, optional replayable narration, small choice set | Can a child understand the action with an adult reading the prompt once? |
| Primary 1–2 | Concrete objects, short prompts, immediate explanatory practice feedback | Can the learner describe what the picture helped them notice? |
| Primary 3–4 | Short sequences and comparisons; introduce explanations of choices | Does success require the intended concept rather than guessing a visual cue? |
| Primary 5–6 | More independent reading, context and reconstruction | Can the learner transfer the idea to another reviewed example? |
| Preparatory / secondary | Source context, distinctions, application and reflection | Can the learner explain the reason behind the answer? |
| Adult beginner | Plain explanations and audio support with restrained presentation | Is it approachable without assuming prior vocabulary or using childish rewards? |
| Adult experienced learner / teacher | Comparison, references, concise recap and discussion prompts | Can the learner apply or teach the distinction accurately? |

Also describe reading support, subject familiarity, audio availability and whether
facilitation is needed. A nonreader and an adult beginner can need similar support
while receiving different wording and presentation. A teacher-facing note is
authoring/facilitation guidance; it does not introduce a new teacher dashboard.

## Entry conventions

`T` identifies a whole-lesson template, `A` an ungraded activity pattern, and `Q`
a quiz format. IDs are stable catalog references, not current schema fields.
Reference IDs `R01`–`R07` are defined in the [reference register](elearning-pattern-references.md).
Pilot IDs and lesson mappings are defined in the [pilot briefs](elearning-pattern-pilots.md).

Implementation status and library maturity are separate:

- **Existing example:** implementation evidence exists for a particular lesson.
- **Proposed:** the interaction or adaptation has not been implemented here.
- **Supported quiz shape:** fits the current single-answer contract; each quiz
  still needs reviewed questions, media, server grading and publication checks.
- **Grading extension:** requires a separately approved assessment design.

Library maturity progresses `proposed → prototyped → reviewed → reusable`.
Publication has its own approval and verification. Existing source or historical
release evidence does not automatically make an extracted pattern reusable.
All 24 catalog entries begin at **proposed** library maturity in this milestone.

## Whole-lesson templates

The flows below are proposed reusable recipes derived from existing lessons and
references, not a new runtime template engine. Common accessibility and ownership
rules below apply to every entry.

| ID / template | Teaching flow and fit | Inputs / cost | Reference and pilot |
| --- | --- | --- | --- |
| T01 Explore, name, recognize | Explore a small set → reveal names/meaning → identify/count → recap. Best for early Coptic and concrete recognition; adapt visual tone for adult beginners. | Reviewed symbols, labels and relevant images; medium media cost | R01, R04, R06; P01 Letters, with Numbers as the quantity variant |
| T02 Story and sequence | Orient to the whole → visit ordered events → reconstruct a sequence → explain one relationship. Older children, teens and adults; picture-led subset for younger learners. | Reviewed ordered units and context; medium interaction cost | R01, R03, R05; P04 Holy Week |
| T03 Phrase in context | Meet a phrase → hear/read it → match meaning → choose a situational response → optional role-play. Coptic language learning across ages. | Reviewed phrases, pronunciation and optional recordings; medium media cost | R01, R04; P03 Conversation |
| T04 Listen, understand, rehearse | Read context → listen to a reviewed section → unpack meaning → repeat voluntarily → recall and recap. Al7an, teens and adults. | Canonical hymn mapping, aligned passages, reviewed recording/segment map; high review cost | R01, R02; P05 Simoti candidate |
| T05 Compare, explain, apply | Introduce related items → compare on explicit criteria → select for a situation → explain → source-linked recap. Older learners, adults and teachers. | Reviewed comparison facts, images and cases; medium authoring cost | R01, R03; P06 Liturgical Books adaptation |
| T06 Explain, try, reflect | Short explanation → worked example → supported practice → independent example → reflection. General subjects; select input and reading load for the audience. | Reviewed explanation, example and feedback; low–medium media cost | R01, R02, R03; P02 Iconostasis; Coptic Writing follow-up |

## Practice activity patterns

All activities are ungraded, permit retries and give explanatory feedback.
They do not record quiz attempts or mark official lesson completion.

| ID / pattern | Objective, audience and interaction | Required inputs / fallback | Evidence, reference and pilot |
| --- | --- | --- | --- |
| A01 Discovery cards | Recognize letters/objects. Select a card to reveal reviewed name, meaning and optional sound. Children; calmer card treatment for adults. | Stable item IDs, complete text; readable list without scripting | Existing Letters example; R01/R04; P01 |
| A02 Count then compare | Connect quantities, numeral and word. Select each object once, then compare quantities. Early primary; optional adult beginner variant. | Countable objects, reviewed numeral/word forms; text quantities and native controls | Existing Numbers example; R01/R06; P01 secondary variant, lesson 1018 |
| A03 Guided scene details | Relate a real detail to its meaning. Choose a labelled stop in a scene, inspect detail and answer a visual prompt. All ages with adapted prose. | Reviewed scene, detail positions, alt text and explanations; equivalent ordered text controls | Existing Iconostasis/Incense examples; R01/R05; P02 |
| A04 Pair matching | Connect phrase/meaning or object/function. Select either side, then its partner; dragging is optional. Primary onward. | Reviewed pairs, mismatch explanation; two-button keyboard/touch path | Existing Conversation/Numbers examples; R01/R06; P03 |
| A05 Contextual choice | Apply teaching to a short situation, choose a response and read why. All ages, with picture-led child prompts. | Reviewed scenario, alternatives and explanations; native answer buttons | Existing Conversation example; R01/R03/R05; P03 and P06 |
| A06 Listen and rehearse | Connect sound, passage and meaning. Play a section, inspect aligned words, repeat voluntarily and replay. Coptic/Al7an across ages. | Reviewed audio/segment map and complete text; no-audio reading path | Conversation has phrase audio; segmented hymn flow proposed; R01/R02; P05 |
| A07 Reconstruct a sequence | Recall meaningful order. Move events with up/down controls, check, inspect a misplaced relationship and retry. Older children/adults; fewer items for younger learners. | Reviewed order and explanations; ordered teaching list and non-drag controls | Holy Week has published sequence teaching; four-event reconstruction implemented locally; R01/R03; P04 |
| A08 Compare by criteria | Distinguish related items. Select two items, compare named properties, then apply the distinction to a case. Older children, adults/teachers. | Reviewed criteria and cases; stacked comparison on mobile | Liturgical Books gallery is a starting example; comparison proposed; R01/R03; P06 |
| A09 Build a sentence | Understand phrase structure and Coptic spelling. Assemble or enter reviewed segments with hints for letters/marks. Primary onward, including adult beginners. | Reviewed sentence, segmentation, accepted marks; complete sentence remains readable | Existing local Coptic Writing registry, lesson 1052; R01; P07 follow-up mapping |
| A10 Recall then reveal | Retrieve a taught meaning before revealing explanation. Say/think an answer, choose Reveal, compare and optionally retry. Readers/assisted learners; adult-friendly variant. | Reviewed prompt/answer, native Reveal control; readable answer fallback | Proposed as a shared pattern; R02/R03; P05 hymn meaning and P06 function recall |

## Quiz formats

Q01–Q04 are presentation variations of **one single-answer format**, not four
different grading algorithms. They may share reviewed assets with practice, but
assessed questions should test understanding rather than merely repeat a revealed
practice key. Answers/explanations remain private until the recorded submission.

| ID / format | Objective and suitable audience | Support / requirements | Pilot mapping |
| --- | --- | --- | --- |
| Q01 Text single-choice | Recall or distinguish a taught fact; readers or facilitator-supported learners | Supported quiz shape; reviewed stem, alternatives, one key, explanations | P04 sequence relationship expressed as an MCQ; R01/R03 |
| Q02 Picture single-choice | Recognize an object/detail or compare quantity; especially early primary | Supported quiz shape; instructional image, useful alternatives and readable failure state | P02; coordinate with existing course-102 quiz owner; R01 |
| Q03 Audio single-choice | Identify a taught sound/phrase or its meaning; Coptic/Al7an learners | Supported quiz shape; human-reviewed recording, replay, failure/retry. If a transcript reveals the key, provide a separately reviewed equivalent item | P05; planned item, not approved question content; R01/R02 |
| Q04 Scenario single-choice | Apply a distinction to a new situation; all ages with adapted language | Supported quiz shape; reviewed scenario and one defensible answer | P03/P06; R01/R03 |
| Q05 Multiple-select | Recognize a set of applicable items; independent readers | Grading extension: define exact/partial scoring, omitted/extra selections and feedback before implementation | P06 future Books extension; R01 teaching material, proposed assessment |
| Q06 Ordering | Reconstruct event/rite order; older children/adults | Grading extension: define item identity, equivalent orders, scoring and keyboard movement | P04 future Holy Week extension; R01 teaching material, proposed assessment |
| Q07 Matching | Map terms/objects to meanings; primary onward | Grading extension: define pair scoring, duplicate labels and unanswered pairs; reuse accessible practice mechanics only | P03 future Conversation extension; R01 |
| Q08 Short response / cloze | Retrieve a word or construct a phrase; readers/Coptic writers | Grading extension: explicit accepted answers, Arabic/Coptic normalization and combining-mark policy. Open explanation needs human rubric; no inferred automatic doctrinal/speech grading | P07 future Coptic Writing extension; R01 |

Preserve the [quiz contract](../content/elearning-platform/P1-Lesson%20Quizzes%20and%20Class%20Follow-up.md):
optional participation, no timer, three recorded submissions, whole-quiz feedback,
first/best history and completion independent of the score. The L2 pilot uses
five questions; the general contract supports five–ten. A library idea does not
alter that contract. Current course-102 question work remains with its existing
authoring owner; see the [classroom pilot](elearning-phase4-l2-taqs-pilot.md).

## Existing collection and evidence

This is a design inventory, not a fresh production audit. Status reports below
come from the linked records; public release must be verified separately before
the gallery labels an example published. A newer record may supersede a local
review without making every worktree current.

| Lesson / example | Pattern evidence | Recorded state and source |
| --- | --- | --- |
| Letters 1003 | Discovery garden, stable browser-local progress | Canonical-source/published-output contract in content repo `INTERACTIVE-LESSONS.md`; no live check this milestone |
| Conversation 1010 | Phrase/audio cards, matching, contextual choices, optional role-play | Published/verified according to [activity record](elearning-conversation-activity.md) |
| Numbers 1018 | Count/compare, matching, visual MCQs | Deployed/verified according to [activity record](elearning-numbers-activity.md) |
| Iconostasis 1020 | Guided scene, eight stops, picture practice | Published lesson/audio; later button follow-up under review in [activity record](elearning-iconostasis-activity.md) |
| Incense 1021 | Guided photo details, schematic explanation, narration | Revision/release evidence in [activity record](elearning-incense-activity.md); independent [graded pilot](elearning-phase4-l2-taqs-pilot.md) |
| Liturgical Books 1029 | Connected gallery, reading cards, visual choices | [Activity record](elearning-liturgical-books-activity.md) is local review; [later portrait release record](elearning-liturgical-books-portrait-release.md) covers a specific update; current whole-lesson release not audited here |
| Marriage 1093 | Object exploration and ordered rite | Local implementation/review in [activity record](elearning-marriage-activity.md); no publication inferred |
| Coptic Writing 1052 | Data-defined phrases, keyboard, combining-mark feedback | Explicitly local/not published in [writing record](elearning-coptic-writing.md) |
| Holy Week 1019 | Seven-day/six-hour navigation and teaching | Base lesson published; new optional four-event builder implemented locally; see [sequence implementation](elearning-sequence-pattern.md) |

Content main is not a complete inventory: earlier inspection found 15 MDX lessons
there and 141 in the `e009` content checkout. Treat those as dated observations,
not production totals. Specialized activity worktrees hold further revisions.
Never merge their contents or choose the newest file automatically.

## Shared design and review requirements

- Use native MDB layout, buttons, utilities and paired theme tokens. Document
  minimal scoped CSS only when MDB cannot express the required behavior.
- Keep Arabic RTL and reviewed Coptic isolates/marks intact. Respect the existing
  subject-specific direction rules and both reader fonts. Scene coordinates
  follow the image, not mirrored RTL text flow.
- Provide keyboard/touch access, visible focus, labelled controls, readable
  narrow-screen layouts, both themes and reduced-motion behavior. Dragging,
  color, hover and sound must not be the only way to answer.
- Child questions use a picture when seeing it helps answer. Use authentic or
  reviewed artwork, preserve recognizable features and review alt text. Do not
  invent replacement saint faces, inscriptions or doctrinal material.
- Audio starts from an intentional action; retain replay/mute/error recovery,
  complete text and optional listening. Technical decoding is separate from
  human listening/content approval.
- Practice gives immediate explanations and retries. Keep any browser-local
  practice state separate from accounts, official completion, points and quizzes;
  preserve established progress keys when adapting existing lessons.
- Preserve complete reviewed teaching outside interactive controls. A no-script
  reading path remains usable. Graded private keys are never a public fallback.

## Authoring and gallery contract

The content repository owns teaching, canonical inert activity fragments, review
records and rendered output. The website owns reader integration and runtime
CSS/JS; its activity fragments are preview mirrors. MDX and handcrafted HTML
need explicit reconciliation; there is no automatic semantic merge.

Follow the [content pipeline](elearning-content-pipeline.md): developers
maintain templates/blocks; editors maintain approved content. These documents do
not choose a new authoring platform or add schema fields.

The full gallery contract is:

1. Filters for objective, template/activity/quiz, subject, curriculum stage,
   adult/teacher audience, reading support, media needs and maturity.
2. A concise recipe, reference provenance, real lesson mapping, and clear labels
   for live example, local preview or proposed prototype.
3. An operable example of the actual pattern, plus an author checklist and an
   explanation of why to select it. A screenshot alone is insufficient.
4. Separate public demonstration data and private graded content. Working demos
   use reviewed teaching; protected local previews cannot become accidental
   public lesson releases.
5. Pattern-to-lesson coverage so every entry has a pilot assignment. The first
   six packages cover the main families; extensions remain queued explicitly.

Before extending it, inspect the then-current files and propose the exact
demo and runtime file plan. Pilot approval does not authorize a blanket rewrite
of existing activities into a generic engine.

### Local gallery slice — 2026-10-27

The [preview page](../../madraset-elshamamsa.com/elearning/Lessons/pattern-library-preview.php)
renders all 24 recipes from a public-metadata-only
[catalog](../../madraset-elshamamsa.com/elearning/pattern-library/catalog.php).
Search and filters cover objective, type, subject, the five existing curriculum
bands, adults and teachers. Native recipe disclosures and server-rendered GET
filters work without depending on client-side filtering. JavaScript adds immediate
filtering, result/empty states, reset, URL preservation and a session-only theme
preference that tolerates unavailable storage.

Three [allowlisted example definitions](../../madraset-elshamamsa.com/elearning/pattern-library/examples.php)
load the existing Letters, Conversation and Iconostasis fragments and controllers.
Request values never become file paths. The source fragments and reader remain
unchanged. These examples may retain existing browser-local practice progress on
the preview origin; they do not use account progress or grading. Holy Week, Simoti
and the adult Books comparison display their proposed flow and remaining review
requirements, rather than a playable implementation. P07 stays a follow-up.

The new preview route requires all three conditions: PHP's built-in development
server, `ELEARNING_PATTERN_PREVIEW=1`, and a loopback client address. Without
them it returns 404, including normal Apache/PHP production delivery. Direct
requests to catalog/example helpers return 404. The page is database-free,
does not load shared analytics/session bootstrapping, and sends no-store and
noindex headers. No navigation link was added to the public site.

From the repository root, with a PHP CLI available:

```powershell
$env:ELEARNING_PATTERN_PREVIEW = '1'
php -S 127.0.0.1:8096 -t madraset-elshamamsa.com
```

Open [the local gallery](http://127.0.0.1:8096/elearning/Lessons/pattern-library-preview.php).
Stop the server with Ctrl+C. The review used a checksum-verified portable PHP
8.5.9 binary under the local temporary directory because PHP was absent from
PATH; no global runtime installation or Docker change was made.

Run `npm run build` from `madraset-elshamamsa.com` before review. The preview
loads the local manifest's CSS directly; it does not require a new CDN upload
or Vite configuration. A missing local build is reported visibly. Example
content CSS/fonts and media continue to use existing external asset URLs and
may require internet access. This slice is not an offline lesson bundle.

## Open decisions and next step

- Confirm P04/P05/P06 lesson selection and review new teaching prompts/media.
- Confirm the canonical hymn/recording/segment mapping for P05.
- Decide public gallery placement/access only if a later plan proposes publication;
  the current route deliberately remains local-only.
- Decide which grading extensions deserve a separate assessment design after
  practice pilots; Q05–Q08 remain proposals.

Read the [six pilot briefs and review results](elearning-pattern-pilots.md) next.
The local gallery demonstrates existing interactions; the three new pilot flows
and grading extensions still need their separately scoped implementation/review.
