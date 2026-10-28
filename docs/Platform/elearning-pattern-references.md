# eLearning pattern reference register

> Last updated: 2026-10-26 | Status: Initial research; public source review, not a hands-on audit of signed-in products

## How to use this register

The user requested our existing collection, Master.dev, Coursera and popular
children's eLearning platforms as design references. This register records the
evidence inspected and our proposed adaptations separately. Product descriptions
do not prove learning effectiveness, accessibility or suitability for our lessons.
The children's shortlist is a research selection, not a measured popularity ranking.

No signed-in courses, purchases, student accounts or assessment submissions were
used. External findings below come from official public pages checked 2026-10-26.
Visual details and actual interaction behavior still need hands-on inspection
when implementing the corresponding pilot. Avoid claims about controls, timing,
feedback or accessibility that the public page does not establish.

The local collection is the existing interactive lesson work located across this
repo, the sibling content repo and content worktrees. No separate named external
UI-reference collection was located in the inspected repository Markdown. The
user can add further saved references without replacing the verified local set.

## R01 — Our existing lesson collection

**Evidence:** [library inventory](elearning-pattern-library.md#existing-collection-and-evidence),
[Conversation](elearning-conversation-activity.md), [Numbers](elearning-numbers-activity.md),
[Iconostasis](elearning-iconostasis-activity.md), [Incense](elearning-incense-activity.md),
[Liturgical Books](elearning-liturgical-books-activity.md),
[Marriage](elearning-marriage-activity.md) and [Coptic Writing](elearning-coptic-writing.md).

Letters' source/mirror/publishing contract is documented in
`C:/Users/Yoga/OneDrive/Desktop/madraset-elshamamsa-content/INTERACTIVE-LESSONS.md`.
The current-source inventory must also include specialized worktrees, especially
Holy Week and Liturgical Books, rather than assuming main is current.

**Observed strengths:** reviewed Arabic/Coptic teaching, authentic church imagery,
native MDB controls, guided scene exploration, phrase matching and established
practice/completion separation. The local writing registry demonstrates how
reviewed content can feed a shared interaction without copying a controller.

**Adaptation:** extract recipes, input requirements and review criteria before
extracting runtime code. Carry source retention, mobile detail visibility and
stable progress IDs into every reused pattern. Record local/released status per
example; a review ledger is not a fresh public verification.

**Coverage:** all initial templates; A01–A09; current MCQ contract. New comparison,
reconstruction and hymn-segmentation behavior remains proposed.

## R02 — Master.dev: structured study and active recall

**Source:** [Master.dev platform features](https://master.dev/features/).

**Public evidence:** the page describes guided paths, chaptered lessons,
in-player quizzes/flashcards, searchable transcripts, timestamped notes and
playback controls. These are documented capabilities, not controls tested here.

**Our interpretation:** pair short teaching units with optional recall/reveal
and replayable sections. Give older learners a clear outline and a concise way
to revisit a concept. Proposed uses: T04 listening, T06 supported practice,
A06 rehearsal and A10 recall.

**Boundary:** this does not establish hymn segmentation, speech grading or the
need for a video player. Use our reviewed audio/text and existing lesson reader.
Hands-on player review is still needed before copying any interaction sequence.

## R03 — Coursera: modular teaching and application

**Source:** [Learning How to Learn course outline](https://www.coursera.org/learn/learning-how-to-learn).

**Public evidence:** the outline groups videos, readings, assignments and
reflection/peer-review tasks into modules. It exposes module contents and
estimated effort. Signed-in assignment behavior was not inspected.

**Our interpretation:** give adult/teacher lessons an explicit objective,
short teaching sections, worked application and a recap. Separate required
teaching from optional enrichment. Proposed uses: T02 sequence, T05 comparison,
T06 explain/try/reflect and Q04 application questions.

**Boundary:** our lesson quizzes remain optional learning checks. This reference
does not introduce certificates, peer grading, module locks or course completion
requirements into the current LMS.

## R04 — Khan Academy Kids: early learning with support

**Source:** [Khan Academy Kids](https://www.khanacademy.org/kids).

**Public evidence:** the official page describes ages two–eight, story-based
lessons, learning games, narrator/character guidance and books/videos/activities.
It describes independent exploration and a personalized learning path.

**Our interpretation:** use a short concrete prompt, meaningful image, optional
replayable narration and a small action set for emerging readers. Proposed uses:
T01 discovery, T03 contextual phrases and A01 recognition.

**Boundary:** do not infer a child's reading ability or implement adaptation
algorithms from these claims. Keep source teaching accessible and narration
optional. Character guidance should use our established identities and reviewed
artwork, with restrained motion and clear native controls.

## R05 — PBS KIDS: play with an instructional purpose

**Sources:** [games entry point](https://pbskids.org/games),
[grown-ups information](https://pbskids.org/grownups).

**Public evidence:** the public site separates games, videos and grown-up
information; its grown-ups page identifies an early-childhood audience.
The retrieved games page exposes little playable detail. Individual game rules,
feedback and accessibility were not verified.

**Our interpretation:** investigate short contextual tasks with a clear teaching
goal, and keep facilitation guidance separate from child-facing instructions.
Candidate uses are T02 story orientation, A03 scene exploration and A05 scenarios.

**Boundary:** these are research hypotheses. Before claiming a specific PBS
interaction as an exemplar, record its exact game URL, observed flow and a
hands-on review. Do not copy characters, artwork or game assets.

## R06 — ABCmouse: skill-specific activity selection

**Sources:** [official games catalog](https://www.abcmouse.com/learn/games),
[Learning Paths documentation](https://support.abcmouse.com/hc/en-au/articles/34386400234263-What-are-the-Learning-Paths-in-ABCmouse).

**Public evidence:** the catalog groups games by grade and skill, including
counting, matching and puzzles. The support page describes separate reading and
math paths with independently chosen levels.

**Our interpretation:** filter our library by learning objective as well as
stage/subject. Separate quantity practice, recognition and pairing rather than
placing every children's activity in one generic game category. Candidate uses:
T01, A02 counting and A04 matching.

**Boundary:** audience tags remain library guidance. No new placement system,
automatic stage selection or curriculum-level changes follow from this reference.

## R07 — Prodigy: purposeful practice within a journey

**Source:** [Prodigy Math](https://www.prodigygame.com/main-en/prodigy-math).

**Public evidence:** Prodigy describes curriculum-aligned adaptive questions
within quests and a fantasy game, with teacher assignments and reporting.

**Our interpretation:** a short practice goal can give a sequence of questions
context. Evaluate this only if it strengthens the teaching objective; a future
Holy Week sequence or Numbers practice set could use a clear bounded goal.

**Boundary:** no combat, economy, competition, adaptive algorithm or reward-system
change is selected. Preserve optional practice and independent LMS completion.
This is a secondary reference for P01/P04, not a seventh pilot or an approved
gamification feature.

## Reference-to-pilot map

| Pilot | Primary references | What to evaluate |
| --- | --- | --- |
| P01 Letters / Numbers | R01, R04, R06; R07 secondary | Recognition and counting with understandable actions |
| P02 Iconostasis | R01; R05 research hypothesis | Scene detail visibility and teaching-to-practice flow |
| P03 Conversation | R01, R04 | Phrase meaning, matching and use in context |
| P04 Holy Week | R01, R03; R07 secondary | Orientation, ordered relationships and meaningful reconstruction |
| P05 Simoti candidate | R01, R02 | Section listening, meaning, optional rehearsal and recall |
| P06 Liturgical Books adaptation | R01, R03 | Comparison, application and adult/teacher presentation |

## Evidence needed before reuse

For an external interaction, record the exact page/game/course, inspection date,
public or signed-in access, what actually happened, proposed adaptation, and any
untested assumptions. For our own examples, record source revision, preview/live
status, review evidence and the precise behavior being generalized.

Our proposed usability criteria are design decisions, not claims that these
platforms have proven them. Evaluate them in the [pilot briefs](elearning-pattern-pilots.md).
The [catalog](elearning-pattern-library.md) records support limits and audience
adaptations; it remains the selection guide.
