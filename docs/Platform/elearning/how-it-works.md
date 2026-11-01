# How eLearning works

> Last updated: 2026-11-01 | Status: Behavior explained from current source and scoped records; live acceptance varies

## Find a course and lesson

The learning home presents the registered curriculum stages and the separate Taqs, Al7an and Coptic paths. The learner can browse another stage without changing the saved home stage. Published courses and lessons use canonical identities; library-linked lessons can keep their existing destinations rather than being duplicated.

Local discovery work includes subject/stage filters and Arabic-normalized metadata search, with original text preserved for display. This catalog search is distinct from Algolia indexing and Ask Zico retrieval. Current status and database prerequisites are in the [status ledger](implementation-status.md).

## Learn and practice

The reader loads trusted lesson content and the appropriate interactive presentation. Teaching may combine explanation, narration, pictures, guided exploration and practice. A practice activity may save browser-local progress, but that does not make it account progress or graded evidence.

```mermaid
flowchart TD
    Find["Find a lesson"] --> Learn["Read, listen and explore"]
    Learn --> Practice["Optional ungraded practice"]
    Learn --> Complete["Explicit lesson completion"]
    Learn --> Quiz["Optional graded quiz, when published"]
    Practice --> Learn
    Quiz --> Feedback["Saved attempt and feedback"]
    Feedback --> Revisit["Revisit explanation and practice"]
    Revisit --> Learn
```

Completion and quiz participation are independent branches. Completing a game is not an automatic LMS completion, and a quiz score does not unlock or gate the next lesson under the current quiz contract.

## Submit a graded quiz

For the current single-answer quiz implementation, the learner signs in, answers every question, reviews the choices and submits. The server checks session, CSRF, quiz availability, answer validity and submission identity before grading.

The [QuizService](../../../madraset-elshamamsa.com/php/elearning/QuizService.php) implements three lifetime attempts per learner/quiz and replay handling for the same submission. Saved attempt evidence supports later history without reconstructing it from an edited answer key. Retry/year boundaries and real database behavior still need the relevant acceptance checks.

Multimedia single-choice questions are the current initial direction. Ordering, free-response tolerance and Al7an-specific assessment designs remain separate capabilities to evaluate, not formats inferred from a practice game.

## Follow up as a teacher

1. A coordinator establishes the academic year, class-year scope and staff permissions.
2. An authorized teacher works within assigned classes and links the correct learner accounts to roster entries.
3. Reports distinguish submitted, not submitted and account not linked; missing participation is not a zero score.
4. The teacher reviews first/best scores and saved attempt detail within the stated reporting scope.
5. Classroom feedback informs the next teaching action and any decision to expand the pilot.

Source contracts exist for these steps. [Phase 4](../elearning-phase4-l2-taqs-pilot.md) records live prerequisites and human acceptance still required. Public learners can retain their own history without staff enrollment.

## Recognize progress and motivation

Lesson completion, quiz history, active learning days, saved lessons, reading trophies and permanent stage awards are separate signals. The journey record describes local reconciliation and onboarding work, including optional avatars. It also explicitly leaves real authentication/database acceptance pending. Never substitute illustrative scores or browser-local practice state for saved account evidence.

## Create or update teaching content

The content repo owns reviewed sources and canonical interactive HTML. An MDX change requires reviewing the corresponding interactive presentation; there is no automatic semantic merge between them. Validation/build and interactive-output guards precede a reviewed no-delete publication set. Quiz source and private database handoff have a separate boundary.

The CMS aims to simplify editorial work, but its gated implementation does not replace the current pipeline automatically. Synchronization with Ask Zico, external search, sitemap, SoundCloud or generated books needs explicit design and release evidence. See the [roadmap](roadmap.md) and [operations guide](development-and-operations.md).
