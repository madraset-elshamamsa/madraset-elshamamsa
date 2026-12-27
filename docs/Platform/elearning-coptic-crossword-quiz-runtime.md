# Gated Coptic crossword quiz runtime

The Numbers quiz uses a server-side definition in `el_quiz_answer_keys` keyed by quiz ID and content version. The learner API loads a key for published quizzes whose content key ends in `-crossword-vN`. A missing or mismatched key or incompatible score storage makes that quiz unavailable. Existing multiple-choice quizzes use their question and answer tables. The answer key stays in MySQL and is excluded from the learner payload and public release artifacts.

Canonical hashing removes the root `id`, recursively sorts object keys, preserves list order and SHA-256 hashes compact UTF-8 JSON with unescaped slashes. The reviewed 1061 definition has hash `99a3a5b622e6fb5d711ea1bc07bbaf7fb7f123c2e57e28d4b468e97185037141`, version 1 and pass threshold 60. This runtime does not install that definition. Private review resources and manual SQL proposals remain separate handoff inputs.

The server scores equal-weight words as `round(100 * correct / scorable, 1)`. Fully given words are excluded; all-given definitions reject. Cell accuracy is secondary. Coptic case and canonical Unicode normalize; missing marks are advisory while extra/misplaced marks are incorrect. Learner quiz payloads expose only coordinates, clues and given letters before grading. Correction practice never submits or changes a stored score.

The existing transaction, quiz lock, active-enrollment check and three-attempt limit remain. New crossword submissions bind `quiz_version`; immutable UUID/answer/version retries replay the original stored result even after a later definition change, following the existing enrollment replay policy. Saved private definitions, original grids and feedback support frozen evidence. Private reset unmounts the official widget; a late request callback cannot repopulate another account's view or discard the original pending request.

## Source inventory

All paths below are relative to `madraset-elshamamsa.com/`:

- `php/elearning/CrosswordQuiz.php`, `QuizDefinition.php`, `QuizService.php`, `PdoQuizRepository.php`: private registry, metadata/hash validation, server grading and submission version handling.
- `php/elearning/QuizAttemptEvidence.php`, `QuizHistoryService.php`, `ClassReportService.php`: frozen crossword evidence, decimal history/catalog and per-word staff grouping. Existing MCQ evidence/report logic remains.
- `php/elearning/CourseReportService.php`, `PdoStaffEnrollmentRepository.php`, `StaffEnrollmentService.php`: preserve fractional first/best scores in newer course, gradebook and enrollment projections; IDs/counts keep integer types.
- `api/endpoints/elearning/get_quiz.php`, `submit_quiz.php`: fractional summary and optional version validation; existing session/CSRF/enrollment/reward flow remains.
- `elearning/Lessons/reader.php`, `elearning/js/elearning-reader.js`: official renderer hook and assets for the exact 1061 school/course/content path; asset loading does not activate a quiz. Existing practice navigation, social, writing, progress and enrollment behavior remains.
- `elearning/js/elearning-lesson-crossword.js`: host-specific unmount and aborted official submission callbacks. Sound and practice grading/navigation code is unchanged.
- `elearning/js/elearning-quiz-history.js`, `elearning/js/elearning-staff.js`: saved word evidence and shared class/course word summaries.
- `elearning/index.php`, `elearning/Staff/index.php`: cache versions for changed scripts. The existing gamification contract test updates its reader cache-version expectation; no new committed verification cases are added.

## Production handoff

Run the [answer-key SQL proposal](https://github.com/madraset-elshamamsa/elearning-private/blob/main/db_migrations/proposals/coptic_crossword_answer_keys.sql) (private `elearning-private` repository) manually on `2169291_shamamsa` after verifying a backup and coordinating quiz writers. CREATE TABLE adds one InnoDB table and commits implicitly. Verify its primary key, JSON column and foreign key before seeding. INSERT affects at most one row for unpublished quiz 6, lesson 1061 and version 1. Expect one inserted row on first execution. Zero requires checking whether the version already exists or a guard rejected the insert. The final SELECT reports only metadata.

Deploy the runtime and confirm the key and publication flag before publishing through a separate reviewed database update. Verify that an enrolled learner receives a grid without answer data, then submit seven correct words and compare the resulting 87.5 percent across the response and saved history. This creates a real graded attempt and records normal learning activity. Check signed-out access and an existing multiple-choice quiz as well.

For rollback, unpublish quiz 6 before reverting the runtime and retain the answer-key table and saved attempts.
