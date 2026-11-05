# Gated Coptic crossword quiz runtime

> Last updated: 2026-11-03 | Status: local integration; inactive and not deployed.

This branch prepares official crossword handling over production baseline `abfa271`. It does not create or publish a quiz, install private configuration, change database storage, or enable a lesson. Practice 1009 keeps its existing content, sounds and CSS5. The shared JavaScript URL becomes version 5 solely for official request lifecycle guards; reader JavaScript becomes version 16, history version 8 and staff version 16. A later merge must retain newer practice layout/CSS changes from its owning release.

## Gates and grading

`CrosswordQuiz.php` loads an explicitly configured `ELEARNING_CROSSWORD_REGISTRY` file outside the document root. With no setting, existing MCQ behavior remains available. The private JSON shape is `{ "decimal_storage_ready": false, "quizzes": { "<verified database quiz ID>": <full reviewed definition> } }`; placeholders describe the shape and are not installable JSON. Keep readiness false until actual decimal persistence is established. A registered definition rejects unless readiness is true and lesson ID, version, title, threshold and canonical definition hash all match database metadata. No quiz ID is inferred from a lesson ID. Answer keys and this registry must never enter a public web directory, CDN/R2, browser bundle or deployment artifact.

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

## Required before activation

Production CD installs the Numbers registry beside the AwardSpace document root using the definition from the selected release commit. The upload is separate from public release artifacts and verifies the uploaded bytes over SFTP. PHP uses the sibling registry by default, with the explicit environment setting taking precedence. The deployment binds quiz 6 to the reviewed lesson 1061 definition and omits the account pilot setting. It assumes production already has decimal score storage, which was verified before the deployment was prepared.

Before publishing quiz 6, verify the deployed PHP process can read the registry and that learners cannot retrieve it directly. Publishing is a separate manual database step. For rollback, unpublish quiz 6 before rolling the runtime back, and retain its private registry and saved attempts.

For the production pilot, keep the Numbers quiz row unpublished. Add `numbers_pilot_quiz_id` as an integer in the private registry using the verified ID of that row. The runtime grants pilot access only to authenticated user 1, and checks the quiz ID, lesson 1061 and Numbers content key. Before setting `decimal_storage_ready` to true for the pilot, verify the live decimal column and existing scores. This lets the owner test persistence before a public release. Remove the pilot setting to end access while retaining the attempt and its private evidence.

Verify anonymous access is rejected and a second enrolled account can neither fetch nor submit the unpublished quiz. Then use account 1 to submit seven correct words and verify 87.5 in the response, stored attempt and history after reload. This is a real graded attempt and runs normal gamification, including learning activity for the submission date. Keep public activation separate.

Complete operator read-only schema/binding/quiz-inventory preflight and review its actual outputs. A historical INT column/export is not live proof. Conditional decimal DDL and inactive insertion require their separate reviewed manual sequence, backup/restore evidence and coordinated writers; this runtime authorizes no SQL execution.

Use authorized staging accounts and real PDO/MySQL to prove decimal persistence (`12.5`/`87.5` for the fixed eight-word definition; `83.3` with a separate approved fixture), replay/history/dashboard/staff projections and unchanged MCQs. Exercise real session and missing/expired/invalid CSRF, account switch, enrollment loss, learner/staff authorization, concurrent submissions and publication/version races, lost responses and the attempt limit. Inspect public responses/builds for private key leakage and review Coptic mobile input. Local fixture checks cannot prove these database/session/concurrency properties. Apply the [eLearning checklist](elearning-test-checklist.md) before a separately reviewed publication decision.

Rollback keeps the quiz inactive/unpublished and retains decimal storage and every attempt. Never remove registration while a crossword row remains published; retain evidence code/private definitions for saved attempts. No activation or rollback SQL is supplied by this code branch.
