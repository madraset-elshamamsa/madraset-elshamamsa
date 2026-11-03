# First Coptic crossword production release — Our Father (1009)

Status: practice, sound/confetti feedback and touch-target correction deployed. Date: 2026-11-02. User requested one-by-one deployment after SQL_APPROVED. This branch starts from production `7ff7488`, preserving newer reader features. First release is **only L5 أبانا الذي practice**; graded Numbers1061 follows after production feedback.

## Scope and behavior

Five website source inputs: `elearning/Lessons/reader.php`, `elearning/coptic-crossword-practice.php`, `elearning/coptic-crossword-practice.json`, `elearning/js/elearning-lesson-crossword.js`, `elearning/css/elearning-lesson-crossword.css`.

The reader attaches eight accepted Coptic words below the complete existing lesson. The grid stays present; letters give immediate feedback; the shared deployed keyboard v2 is reused unchanged. Missing marks are advisory; correct crossing letters are preserved on a wrong replacement. Unlimited practice does not submit quiz attempts or mark the lesson complete. JSON contains only practice1009 and no official quiz keys.

The helper explicitly activates only1009 when no override is set. An explicitly empty `ELEARNING_COPTIC_CROSSWORDS` disables it. Even a broader override cannot activate another lesson: the hard allowlist and single-lesson dataset restrict this release to1009. Wrong subject or empty lesson content suppresses the exercise. CSS/JS are conditional; other lesson pages load none of the new component assets. Existing writing/quiz/auth/history/social/completion code is preserved.

No database migration, graded-quiz runtime, private registry, teacher report change, Taqs activity or lesson prose replacement is included. The broader private quiz implementation/SQL proposals remain on the separate `codex/coptic-crosswords-lessons` branch.

## Exact deployment/asset plan

Standard existing GitHub production workflow, unchanged. It uploads ordinary Vite build assets and the existing page-asset manifest before applying the changed site files over SFTP. Because a merge triggers R2 uploads, hold merge until exact **MIGRATION_APPROVED**. SQL_APPROVED is not upload approval.

[Exact local asset inventory](elearning-coptic-crossword-1009-assets.json): **31 objects =24 existing mutable page assets +7 immutable Vite assets; deletes0**. Destination bucket `site-assets`; endpoint `https://da5d6373d31abff796e002a39f75bf00.r2.cloudflarestorage.com`; CDN `https://assets.madraset-elshamamsa.com`. These non-secret destination values were read from the GitHub production environment. Credential source is its existing R2_ACCESS_KEY_ID/R2_SECRET_ACCESS_KEY; credentials are neither exported nor printed. Source paths, sizes, SHA-256, expected MIME types and cache policies appear in the inventory. Immutable MIME types are inferred by the existing AWS uploader; mutable page MIME/cache values are explicit. No lesson HTML, images, fonts, private keys or deletion lists are part of this upload.

The prepared local Vite build emits `app-WV34z4ya.css`, `app-YI_-0-Pl.js`, `api-B7vkFB9T.js`, `chatbot-elfIl1fi.js`, `onesignal-BoaVxxuQ.js`, `rolldown-runtime-CbXtAM7H.js`, and `toastify-js-s5u2TXLe.js`; manifest.json goes to the site host, not R2. Re-check any CI-built artifact against this inventory before production; a differing build or moving production base requires renewed review of the exact set. The existing workflow includes mutable-asset dry-run before its upload. Local preparation is an offline plan, not evidence of remote bucket state.

Source release inputs are the five component files plus the ordinary updated build manifest. No source deletion is present in this patch. The SFTP delta must still be reviewed against the recorded deployed SHA before release; stop if it includes unrelated changes/deletions. No upload, merge, remote configuration edit, SQL statement or publication has occurred during this preparation.

## Verification and rollback

Local build/search generation and Vite manifest validation pass. PHP and JS syntax pass. Binding checks verify1009 activation, empty-value disable, wrong school/content suppression and exclusion of1168/1177/1061/1052. Chrome checks:24 assertions across390/1280 widths and both themes using current production keyboard v2; full grid, fixed bottom keyboard, all correct letters, no page overflow, no official submit, no JS errors. Independent read-only reviewer found no significant issues. Verification cases/screenshots remain ignored and are not committed or uploaded.

After authorized deployment, check actual1009 reader in both fonts/themes, phone keyboard/cell visibility, hints and all eight answers. Confirm no practice submit/score/completion writes. Spot-check1052 writing and1061 Numbers to verify their existing controls and content remain intact. Record the production commit, workflow result and public-reader evidence before starting1061.

Rollback: disable the explicit1009 activation or revert this scoped website patch through the existing release process. Retain uploaded immutable assets. There is no new persistent learner data to delete. Keep the remaining Coptic/Taqs playground work intact.

Offline uploader rehearsal passed: the unchanged upload scripts ran against a local fake AWS command and produced exactly the31 inventory keys, no duplicate keys and no delete operation. Placeholder credentials only; no network or bucket calls. This proves the local command plan, not remote object state.


## Production delivery and touch-target correction

MIGRATION_APPROVED received2026-11-02. [PR193](https://github.com/madraset-elshamamsa/madraset-elshamamsa/pull/193) merged as `8091013c6197e3ce15a962850b64b2e63ca4b054`. [Production run41510912128](https://github.com/madraset-elshamamsa/madraset-elshamamsa/actions/runs/41510912128) succeeded, including host manifest verification, smoke checks and deployment marker recording. Actual delta:6 host files, deletes0. Production build matches all7 approved Vite hashes; all31 CDN object hashes and3 new public component assets match. Original full lesson body is byte-for-byte unchanged after whitespace trimming of its article wrapper.

Actual public reader passed85 browser assertions across390/1280 widths, light/dark themes and both Coptic fonts. Both fonts loaded; all grid cells solved correctly; no component/page JS errors, no practice-triggered quiz/completion submissions;1052 writing and1061 Numbers remain available without this exercise.

An additional real touch hit-test found the floating Zico launcher covered the ⲩ key at phone width. The correction keeps that launcher hidden only while the crossword keyboard is visible and the chat is closed; it returns immediately on keyboard close. CSS is conditional on the crossword dock, so other pages and the chat UI are unchanged. The reader bumps only this stylesheet to?v=2. Live-page style injection confirmed all keys clear and launcher restoration at360/390/1280 widths. This correction needs only the stylesheet/reader host update plus ordinary manifest; the approved31 R2 objects are unchanged, and their hashes must still match before the follow-up deployment. No SQL or lesson prose is changed.


## Approved feedback revision — implementation and verification

PLAN_APPROVED received for correct/retry sounds, one completion chime/confetti burst and an Arabic completion message, sound on/off, reduced motion and reset behavior. Bundle this with the pending touch correction in PR194. This approval does not publish the new revision; fresh MIGRATION_APPROVED remains required for its eventual production/CDN release.

Changed files: lesson crossword JS/CSS, reader component versions (CSS3/JS2), this release record and refreshed asset inventory after build verification. No keyboard, source-word, private quiz, SQL or unrelated lesson changes. Confetti geometry/timing follows the Cross Sign writing exercise; quiet Web Audio sine tones follow the existing Numbers exercise's lazy gesture-driven AudioContext and short envelopes. There are no new media files or dependencies.

Correct sound occurs only for a newly accepted letter; wrong input gives a gentle retry tone without overwriting a previously correct crossing. Finishing all cells under the existing Coptic mark policy shows “أحسنت!” and celebrates once per round. Missing marks remain advisory. Repeat typing, delete/re-entry and correction of marks do not replay completion; explicit restart re-arms it. Reduced motion keeps the completion message/chime but creates no particles. Mute is remembered locally, cancels pending/playing tones, and is available in the keyboard toolbar. Hidden-page/unmount cleanup stops tones and removes particles. Quiz-answering mode never emits correctness sounds or completion effects before grading.

Feedback verification:22 WebAudio/celebration cases and24 practice browser assertions pass. PHP/JS syntax, site/search build and diff whitespace checks pass; independent reviewer reported no significant findings. All31 approved R2 source hashes remain unchanged after this build; no audio files are uploaded. Expected host delta for the bundled revision is reader/JS/CSS plus the normal build manifest (4files), deletes0. The revised component remains local/pending PR194; the production page still runs the original release until fresh migration approval.


## Feedback production verification

Fresh MIGRATION_APPROVED received after the combined revision was prepared. [PR194](https://github.com/madraset-elshamamsa/madraset-elshamamsa/pull/194) merged as `c5e6b79ef2c08bcec1e0035021edcba8050ac985`. [Production run41519998329](https://github.com/madraset-elshamamsa/madraset-elshamamsa/actions/runs/41519998329) completed successfully, including host verification, smoke checks and recorded deployment marker. Actual host delta:4files; deletes0. The production Vite artifact matches all7 approved hashes; all31 CDN objects remain unchanged.

The live reader passed141 browser checks across phone/desktop, both themes and both Coptic fonts: distinct correct/retry WebAudio note sequences; completion chime,54confetti particles and success message; keyboard close on completion; every key directly touchable; assistant launcher restored after close; no quiz/progress submissions; no page JavaScript errors; unchanged1052 writing and1061 Numbers controls/content. Source lesson body remains identical to the pre-release snapshot.

34live asset hashes were verified:31CDN objects plus the public JSON/JS/CSS. Component checks use the actual cache-versioned URLs from the reader (CSS?v=3 and JS?v=2), both exact matches; unversioned URLs can retain their earlier cached responses. These are successful cache-versioned delivery checks, not a cache purge.

The original preparation/pending notes above are historical and superseded by this production record. No SQL was executed and no graded crossword was activated.

## Navigation proposal (historical)

The user requested two lesson/practice views and shortened the practice label to **أجرب أحل**, paired with **أقرأ الدرس**. Proposed fragments are #lesson and #crossword, with refresh/history support and retained attempt state; switching to lesson should hide the keyboard and stop its sounds. At the proposal stage, the navigation plan awaited PLAN_APPROVED; the approved local revision is recorded below. No tab/deep-link implementation is part of the earlier deployed commits.


## Approved lesson/practice views — local revision

PLAN_APPROVED received2026-11-02 for the navigation proposal above. Locally implemented, not deployed: **أقرأ الدرس** links to #lesson and **أجرب أحل** links to #crossword. Default/no fragment opens the lesson. Direct fragments, refresh and native Back/Forward select the matching view; the earlier #el-crossword-practice anchor also opens the practice view. Existing lesson anchors reveal and focus their lesson target; malformed fragments do not break the activity. Modified anchor clicks retain normal browser link behavior.

The complete media/article/PDF/references are wrapped unchanged in the lesson region. The crossword region remains mounted, so switching preserves its values, selected word/cell, mute preference and completion state. Returning to lesson closes its dock, stops pending/active tones and clears particles. Native MDB link buttons show the current view with aria-current and point to labelled regions. The enhancement's navigation is hidden without JavaScript; complete lesson content stays readable. The reader's existing hidden-ancestor check skips automatic reading progress while practicing; no auth/API/completion code is changed.

Only lesson1009 receives the feature through the existing hard allowlist. Source words, shared keyboard, other lessons, workbook prototypes and official quiz behavior remain unchanged. Changed source files: reader.php, elearning-lesson-crossword.js/css; cache versions become JS3/CSS4. The inline view state does not write attempt data or change quiz scores. CSS exceptions only enforce hidden regions and place the completion bar in normal flow while the practice dock is used.

Local site/search build, PHP/JS syntax and diff checks pass. All31 prior R2 keys and source hashes are unchanged; only the reader/JS/CSS and ordinary build manifest form the expected host delta (4files, deletes0). No new media or dependencies. The independent reviewer found no significant issues; browser verification is recorded below when complete. Fresh MIGRATION_APPROVED is required before publishing this new revision.


Tab revision verification:87 browser assertions pass using the complete saved lesson HTML and actual reader scripts with mocked API responses (no database connection). Cases cover phone/desktop, light/dark, default/direct/legacy links, refresh, native Back/Forward, Arabic labels, original lesson anchor and malformed fragments, preserved answers, cancellation of a pending sound, closed keyboard on return, prompt kept in the lesson, page overflow and no-JavaScript reading. An authenticated-session fixture exercises the actual scroll-progress listener: practice scroll causes no progress post; visible lesson scroll can record in_progress; no view switch records completed. No tests or screenshots are release inputs. Production persistence is not tested or changed.

Final local checks for tabs:87 navigation +7 completed-round checks pass (94total), along with all22 sound/confetti regression checks. Local review links and switching pass at http://127.0.0.1:8790/tabs#lesson and #crossword. Phone/desktop screenshots were inspected in both themes. A second reviewer pass confirmed the final invitation placement inside the lesson wrapper. Build and all31 CDN hashes remain unchanged; source syntax and whitespace checks pass. No publication or production tab verification is claimed.

## Navigation production verification and next batch

MIGRATION_APPROVED received2026-11-03. [PR196](https://github.com/madraset-elshamamsa/madraset-elshamamsa/pull/196) deployed as `5f57a9216c82ea220002ac679f556fe42c7673c4` through successful [run41585427797](https://github.com/madraset-elshamamsa/madraset-elshamamsa/actions/runs/41585427797). Actual host delta4files, deleted0. All7 built hashes and34 public asset hashes matched; teaching article unchanged. Live87 navigation and7 completed-round checks passed. The earlier local/pending navigation notes are historical and superseded by this record.

A late-loading OneSignal notification bell can cover the phone's ϩ key. The approved follow-up hides that bell only while the crossword dock is open and bumps stylesheet?v=5. Candidate CSS passed149 browser assertions with live-page substitution, including late bell insertion and restoration; this follow-up is not yet deployed. See the [next-batch review and release record](elearning-coptic-crossword-next-batch.md) for the two full L3/L4 source review copies, local L5 quiz trial and remaining content/storage/publication checkpoints.
