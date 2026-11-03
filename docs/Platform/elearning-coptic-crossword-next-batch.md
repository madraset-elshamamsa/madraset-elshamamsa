# Coptic crossword next batch: source review and phone keyboard

Last updated: 2026-11-03. Status: approved local preparation; not published. PLAN_APPROVED received for the notification-bell correction, L3/L4 full-lesson preparation and L5 quiz trial. Earlier architecture/SQL review approvals remain recorded on the separate `codex/coptic-crosswords-lessons` implementation branch; no database statement has been executed.

## Delivered production baseline

[PR196](https://github.com/madraset-elshamamsa/madraset-elshamamsa/pull/196) merged as `5f57a9216c82ea220002ac679f556fe42c7673c4`. [Production run41585427797](https://github.com/madraset-elshamamsa/madraset-elshamamsa/actions/runs/41585427797) succeeded: 4 host files, deleted0. Seven built asset hashes and all34 public asset hashes matched; the original1009 teaching article remains unchanged. The actual live reader passed87 navigation and7 completed-round checks. The full feedback sweep then exposed a late-loading OneSignal bell covering the phone's ϩ key. Navigation success does not imply that this follow-up correction is already deployed.

## Scoped keyboard correction

The OneSignal bell is injected after page load with a stacking level above the crossword dock. One conditional CSS rule hides `#onesignal-bell-container` whenever an `.el-lesson-crossword__dock` is open. It restores normal visibility as soon as the dock closes, including completion, return to the lesson and Escape. CSS observes the DOM rather than insertion timing. MDB has no utility expressing this relationship, so this minimal custom rule accompanies the existing assistant-launcher rule. It neither removes OneSignal nor changes notification settings. The reader stylesheet becomes?v=5; JS remains?v=3.

Verification:149 browser assertions passed against the actual live1009 reader with only candidate CSS substituted, including an asynchronously inserted bell, all key hit targets, restoration, both fonts/themes and phone/desktop. The site/search build, PHP syntax and whitespace checks pass. All31 approved CDN source hashes remain unchanged. No media/dependencies or quiz data are added to this release. Use the [existing exact asset inventory](elearning-coptic-crossword-1009-assets.json):31 ordinary workflow objects; the expected host delta is reader/CSS plus the build manifest (3files), deleted0. Fresh MIGRATION_APPROVED is required before merging/uploading this correction.

## Full lesson review copies

The two intended public lesson IDs,1168 and1177, still redirect to the eLearning home page. No activation, database edit or placeholder lesson was used to bypass this state. The content-repository worktree `codex/coptic-crossword-source-review` owns fresh extraction evidence and review scaffolds under its ignored `.generated/elearning/`. Its canonical MDX/review decisions remain unchanged. The local website branch still activates only1009.

| Review | Canonical source | Evidence | Exercise |
| --- | --- | --- | --- |
| [L3 lesson](http://127.0.0.1:8792/l3#lesson) / [practice](http://127.0.0.1:8792/l3#crossword) | L3-Primary-3&4.docx, أدوات التعريف و التنكير | 25 top-level blocks;51 Coptic review samples;1 original image | 4 accepted words;word bank |
| [L4 lesson](http://127.0.0.1:8792/l4#lesson) / [practice](http://127.0.0.1:8792/l4#crossword) | L4-Primary-5&6.docx, كلمات للمحادثة | 2 top-level blocks, including the complete conversation table;9 Coptic samples;1 original image | 6 expressions;initial letters |

DOCX hashes remain `a89bbb0f0d0a2f28c23e07a50f6f9bdafd86b60cc0830c7fac2b3283e2a47bbf` (L3) and `d34bd8a54f966781673889f1df34dbe4887b4c72ce0d95c4feb50d35c81b305e` (L4). All extracted source blocks and images are retained in the review view. Original/converted Coptic sample comparisons are available in each lesson's source details. Sixty samples converted without a conversion exception; that is not human Coptic approval. Illustrations currently have review-only captions, not approved production alt text. Proposed source decision: retain both original illustrations as decorative context because all teaching content is present as text; the human reviewer must decide.

PDF comparison: L3_v2 printed63–65 / PDF64–66, L4_v4 printed63 / PDF64. The earlier L3 exercise reference63–64 omitted the following examples page; the full source review includes it. Extraction's DOCX page markers73–77 and70 are not printed PDF page numbers and must not replace the reconciled references. PDF page images are linked from the local review details. No lesson boundary, Coptic transcription, image decision or publication has been marked approved on the basis of automated extraction.

The local review renderer preserves table cells/merges, original text, Unicode conversion and images; it is ignored review tooling, not the production MDX promotion pipeline. Browser verification:146 assertions across these two practice/lesson views and the L5 trial quiz pass. Cases include phone/desktop, themes, both local copies of the existing licensed fonts, loaded source illustrations, full grids, prefills, immediate practice retry feedback, native view/history with retained answers, successful completion, no practice POSTs, no page overflow and no page JavaScript errors. Screenshots were inspected. Verification scripts/screenshots are not release inputs.

Required next checkpoint: explicit human review of both named full lessons, source boundaries, Coptic samples and image decisions. Then record the decision in the content repo, promote through its normal validator/build/tests, prepare the inactive lesson SQL handoff and exact no-delete content upload plan. SQL execution remains manual; content publication and activity activation need their separate reviewed releases. No production allowlist was broadened in this preparation.

## L5 graded quiz trial

[Local Numbers1061 trial](http://127.0.0.1:8792/quiz) uses the prepared private definition and the existing PHP grader through a loopback-only, database-free endpoint. The browser receives coordinates/clues/given letters, never answer keys before submission. The current crossword UI is used; unlike practice, answering has no correctness feedback. Submission computes the score on the server and exposes review/correction afterward. Trial results and the displayed remaining-attempt count are temporary fixtures; they are not evidence of official persistence or enforcement. Refresh starts a fresh trial.

The full score result, keyboard dismissal and frozen result during correction pass on phone and desktop. Existing49 in-memory grading/service/evidence checks pass, including decimal precision and submission rules. Four additional local HTTP checks prove exact87.5% for7/8 words, incomplete/version rejection and a fresh trial after refresh. These checks do not prove MySQL, real session/CSRF, retries/concurrency or staff-report persistence.

Production1061 remains pending the existing reviewed SQL preflight/decimal-storage handoff, private registry installation outside the web root, current-production integration of the separately prepared runtime, real-session persistence checks and a separately reviewed release. No secret registry, official quiz keys or SQL are uploaded by this branch. Preserve existing lesson content, MCQs and attempts.

## Phone keyboard production verification

Fresh MIGRATION_APPROVED received2026-11-03. [PR197](https://github.com/madraset-elshamamsa/madraset-elshamamsa/pull/197) merged as `8812889d5dc49b9444200883b2e9a6a112c1b53e`; [production run41676441481](https://github.com/madraset-elshamamsa/madraset-elshamamsa/actions/runs/41676441481) succeeded. Actual host delta3files, deleted0. All7 CI-built hashes and34 public asset hashes match the approved sources, using the actual CSS?v=5/JS?v=3 reader URLs. Original1009 article unchanged. The actual live reader passed149 browser assertions, including late bell insertion, every touch key, restoration after keyboard close, both fonts/themes and phone/desktop. The selected-cell clearance check waits for the existing scroll animation to settle.

This production record supersedes only the bell correction's earlier local/pending status. L3/L4 full lesson/Coptic/image approvals and publication remain pending;1061 is still a local quiz trial. The user subsequently reported no iPhone audio across Safari/Chrome/Edge and an audible correct-letter tone but silent wrong-letter feedback on the laptop. Browser assertions prove scheduled notes, not physical audibility. Audio changes and an end-of-lesson exercise CTA are a new proposed patch, not part of this deployment; an actual iPhone retest remains necessary.
