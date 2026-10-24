# eLearning Lesson Test Checklist

> Last updated: 2026-10-21 | Status: Active; course extension verified locally; Phase 4 human acceptance pending

## Summary

Use this checklist for every DOCX lesson batch and the quiz-specific checks for
the learner quiz release. Attach or link the completed copy to its review. A
checked item means the underlying evidence was inspected, not merely that a
command completed successfully.

## Quiz Phase 2 acceptance

Use these checks for the learner quiz/history/habits release. The local evidence
and manual rollout boundaries are recorded in the
[quiz implementation record](../content/elearning-platform/P1-Lesson%20Quizzes%20and%20Class%20Follow-up.md).
Keep new agent-created fixtures and verification cases ignored and outside release
inputs; preserve existing repository tests.

- [ ] Read and manually verify migrations 005, 009 and 013 against the target schema;
  do not infer deployment from a merged PR. Confirm legacy timestamp timezone.
- [ ] One question is visible at a time; previous/next and review preserve selections.
  Missing answers cannot be submitted; reviewing can return to any question.
- [ ] Pictures have meaningful alternatives; audio has explicit labelled controls
  and does not autoplay. Failed media leaves an accessible explanation.
- [ ] Check 360/768/1280px RTL layouts, light/dark contrast, keyboard focus, large
  answer targets, progress announcements, and reduced-motion celebrations.
- [ ] Lost responses and refreshed pending third submissions replay the same UUID
  and original answers, including when no attempts remain. Shared-phone account
  changes do not reveal or send another learner's pending answers.
- [ ] A confirmed result clears pending transport state; another attempt needs an
  explicit action. Score and explanation come from the recorded attempt snapshot.
- [ ] My Account links to dashboard My quizzes. Course/lesson groups show first/best
  scores, lifetime attempts and remaining allowance; every attempt is accessible
  through paginated history, including legacy scores without saved explanations.
- [ ] Foreign attempt IDs return 404; client-provided user IDs cannot change scope.
  History responses use private/no-store caching and safe DOM text rendering.
- [ ] Retraction hides saved questions/media/keys while retaining score metadata.
  Later definition changes do not rewrite historical feedback or grades.
- [ ] Missing migration 013 gives a quiz/history unavailable state while ordinary
  dashboard progress and learning navigation remain usable.
- [ ] Quiz and lesson activity on one Cairo date count once; unsuccessful scores
  still count. Retried requests and repeated reconciliation do not multiply days
  or badges. Recovering later uses original dates, not the recovery date.
- [ ] A derived evaluator failure leaves the committed attempt intact and the
  next dashboard evaluation repairs activity and rewards.
- [ ] Quiz actions never complete a lesson or gate next-lesson navigation.
- [ ] Run PHP lint, existing gamification policy/service/contract checks and the
  website build. Review the release diff for unintended assets, tests or SQL.

## Course-wide quiz reports — local verification 2026-10-21

Approved with PLAN_APPROVED and ARCHITECTURE_APPROVED. See the
[implementation record](elearning-course-reports-plan.md). These checked items
refer only to inspected local fixture evidence, not production or real MySQL.

- [x] Active staff/course authorization, nested course/quiz/account/attempt/year
  scope and fresh revocation checks pass. Coordinator authority remains unchanged.
- [x] Course grants are audited, coordinator-only and independent of class grants;
  inactive-teacher grants can be revoked without reactivating access.
- [x] Default all-time and optional Cairo-year results preserve lifetime counts,
  saved evidence/retraction, first-attempt summaries and existing class/history flows.
- [x] Forty-six isolated localhost endpoint checks pass, including real CSRF,
  private caching, method/body/ID validation and missing-course-storage fallback.
- [x] Mocked browser checks pass course/year selection, paging, details/summaries,
  stale-response rejection, the year-change/list-loading regression, role preview,
  grant payloads and class-mode fallback. RTL light/dark captures inspected at
  1280px and 360px using the locked build's CSS and real UTF-8 shell.
- [x] PHP 8.3.30 lint, JS syntax, existing gamification tests and Vite 8.2.1 build
  pass. Independent source review findings were fixed and rechecked.
- [x] Separate SQL_APPROVED received; review-only migration 015 and registry entry
  prepared. Revised phpMyAdmin preflight uses SHOW TABLE STATUS; static checks
  classify five SELECT, seven SHOW and one high-risk CREATE;
  no DML, grant seeds or destructive statements. No SQL executed.
- [ ] Verify actual target schema/index/engine readiness, existing-table absence,
  backup/restore and fresh-session preflight before any human application of 015.
- [ ] Verify actual MySQL reads, transactions, grant concurrency/audit rollback,
  bounds, date filtering and representative report performance in staging.
- [ ] Approve/release exact files and live course grants separately; verify real
  teacher/public/coordinator roles and cache version 3 after release.

Checks and screenshots are ignored in `.worktrees/course-report-verification/`;
no SQL was executed and no live data/permissions, merge or deployment changed.

## Phase 4: L2 Taqs pilot acceptance

> Added 2026-10-20 | Documentation approved; classroom results pending

Use the [pilot runbook](elearning-phase4-l2-taqs-pilot.md) for the readiness
register, short coordinator/teacher procedure, practical learner/teacher checks,
feedback form and expansion decision. Preserve the full Phase 2/3 checks here.
The source/validator inspection is completed; live acceptance is not inferred
from it, the user-reported migration, earlier mocked checks or a merged PR.

- [ ] Record target environment/release, teacher/coordinator, cohort/class/year,
  Cairo boundaries and session/feedback dates in the private pilot record.
- [ ] Confirm actual prerequisites/settings and coordinator/teacher access.
  The new default course-wide flow needs explicit course grants, not roster links;
  it is verified locally but is not deployed. Existing full-roster checks below
  remain for optional class mode and must not be used to infer course privileges.
- [ ] Obtain lesson-specific educator acceptance for 1021, 1020 and 1029, including
  explanations/media/alternatives; reference the coordinator's 2026-10-20 decision
  to defer audio for the first text/image cohort. Incense's
  coordinator acceptance does not establish pilot-teacher review or other approvals.
- [ ] Confirm exact quiz definitions, durable import and publication state through
  a separately scoped human release process; private inactive artifacts prove none
  of those live facts. No SQL, activation or upload is authorized by this checklist.
- [ ] Complete designated-account rehearsal and practical learner/teacher checks;
  use staging for cap, boundary, wrong-link, concurrency and revocation fixtures.
  Production was selected for rehearsal on 2026-10-20; this does not authorize
  those disruptive fixtures there. Unavailable staging cases remain not tested.
- [ ] Record each live result as pass/fail/not tested with tester/date/device and
  evidence. Preserve immutable account-owned attempts, the lifetime cap, separate
  completion, full-roster/year scope and saved first-attempt evidence.
- [ ] Collect question clarity, phone usability, linking effort and report usefulness
  feedback. Record blockers, deferred cases and coordinator/teacher decision before
  expanding to five quizzes or the whole course.

New verification cases stay ignored outside release inputs. Keep real child/account
details and screenshots out of public review artifacts.

## Batch Identity And Isolation

- [ ] Batch name and intended lesson count are recorded.
- [ ] Site and content repository base commits are recorded.
- [ ] Work is isolated in separate worktrees with disjoint file ownership.
- [ ] Canonical source directories are read-only inputs; generated extraction evidence is ignored.
- [ ] No unrelated dirty-worktree files are included.

## Candidate Inventory

- [ ] The proposed set contains 5–10 lessons unless the approved scope says otherwise.
- [ ] Subject and grade balance is explained.
- [ ] The proposal covers at least two subjects and two grade bands when sources allow,
      with any exception explained.
- [ ] Delivery types and complexity are mixed so one unresolved complex lesson cannot block the batch.
- [ ] Each candidate records canonical book, page range, course key, proposed slug, and section.
- [ ] Media, table, Coptic, and deduplication complexity is noted before selection.
- [ ] Content selection is explicitly approved before extraction or promotion.

## Source And Extraction Evidence

For each lesson:

- [ ] Canonical DOCX filename and SHA-256 match the review record.
- [ ] Start/end pages and lesson boundaries match the source visually.
- [ ] Headings, paragraphs, lists, references, and reading order are complete.
- [ ] Tables preserve intended rows, columns, headers, `gridSpan`, and vertical merges.
- [ ] Meaningful valid run colors are retained; malformed/theme-only colors are not guessed.
- [ ] Extraction warnings and unsupported structures are resolved or explicitly accepted.

## Canonical Delivery And Deduplication

- [ ] Existing eLearning slugs and canonical library records were searched.
- [ ] A matching hymn uses `al7an:<La7nID>` when reader progress/navigation is required.
- [ ] A direct first-party HTTPS link is used only when canonical-library navigation is intended.
- [ ] A canonical Al7an/link lesson does not also produce a duplicate HTML fragment.
- [ ] Typed-source identifiers resolve to a published record and canonical library URL.

## Images And Assets

- [ ] Every extracted image has an explicit retain/exclude decision.
- [ ] Every retained instructional image has reviewed Arabic alt text.
- [ ] Only genuinely redundant context images are marked decorative.
- [ ] Asset hashes, extensions, references, and output paths are consistent.
- [ ] Fonts and license files required by the lesson output are included.
- [ ] No unapproved or orphaned asset is included in the upload plan.

## Arabic, Coptic, Fonts, And Bidi

- [ ] Readable fixtures and content contain real UTF-8 characters, not mojibake or `\uXXXX` escapes.
- [ ] Every promoted Coptic passage and Coptic-only table cell is compared to the canonical source.
- [ ] Combining marks, including U+0300, remain attached to their intended base characters.
- [ ] Al7an Coptic passages and Coptic-only table cells render RTL and left aligned in a bidi isolate, including typed hymns and existing CDN fragments. Other subjects retain LTR isolates. Verify both fonts/themes, combining marks, punctuation and line breaks; preserve table grid order.
- [ ] FreeSerifAvvaShenouda is the default lesson font and Noto Sans Coptic remains selectable.
- [ ] Recognized legacy Al7an encoding converts to Unicode correctly.
- [ ] Unsupported legacy characters preserve the original text and activate the legacy-font fallback.
- [ ] Canonical Al7an `<br>` variants become one actual line break before Coptic conversion in every Coptic, pronunciation, Arabic, and alternate-language line; no escaped or Coptic-converted `br` marker is visible, and other source markup stays escaped.
- [ ] The Coptic/font decision is explicitly approved before promotion.
- [ ] Content/image/Coptic approvals identify the lessons or samples and are recorded with date and scope.

## Promotion, Rendering, And Automated Checks

- [ ] All required review decisions are explicit; no promoted lesson remains `pending`.
- [ ] Promoted frontmatter has a globally unique slug, valid course key, source evidence,
      `draft: false`, and `qaStatus: approved`.
- [ ] `--replace-approved` is used only for intentional regeneration of an approved slug.
- [ ] `npm run validate:elearning` passes.
- [ ] `npm run build` completes and the expected inert HTML fragments exist.
- [ ] `npm run test:elearning` passes.
- [ ] Rendered fragments contain no executable scripts and use stable `.el-content-*` classes.
- [ ] RTL layout, mobile layout, tables, images, Coptic text, and font preference are spot-checked.

## Manifest And SQL Review

- [ ] The manifest contains only approved lessons and expected canonical/typed sources.
- [ ] Each fragment path follows `elearning/<courseKey>/<slug>.html`.
- [ ] SQL resolves schools/courses by durable URL keys and contains no fixed database IDs.
- [ ] New rows remain inactive: `to_publish = 0`, `publish_date = NULL`.
- [ ] Preflight, verification, and comment-only rollback guidance are present.
- [ ] Exact `SQL_APPROVED` was received before SQL generation, review, or proposal.
- [ ] SQL was not executed and no production database was changed.

## No-Delete R2 Publishing

- [ ] Publisher dry-run lists the exact source directory, bucket, endpoint, and relative prefix.
- [ ] Prefix is exactly reviewed and remains within `content/elearning`.
- [ ] Plan contains only expected lesson HTML, CSS, approved hash-named media/fonts, and required licenses.
- [ ] HTML/CSS use short caching; every approved file under `assets/` uses one-year immutable caching.
- [ ] Execution consists only of individual `aws s3 cp` operations.
- [ ] No `sync`, `rm`, `--delete`, tombstone consumption, or pruning operation is present.
- [ ] Three to five planned CDN URLs are selected for post-upload spot checks.
- [ ] Exact `MIGRATION_APPROVED` was received immediately before upload execution.
- [ ] Final report states uploaded count, failed count, and `deleted 0`.

## Review Sign-Off

- [ ] Content/source review complete.
- [ ] Image and alt-text review complete, or no images retained.
- [ ] Coptic review complete, or lesson contains no Coptic text.
- [ ] Architecture/canonical-delivery review complete where applicable.
- [ ] SQL review complete, or no SQL artifact was produced.
- [ ] Migration review complete, or no R2 upload occurred.
- [ ] Remaining risks and deliberately deferred work are recorded.

## Completed Batch Record: Batch 3

> Completed: 2026-09-09 | Site/docs base: `343985d1edaadcb2752bc5df4967c80cd816a392` |
> Content base: `9d5eb9b1aff42a929d7f657679b07e629adbbd84`

- [x] Eight lessons were approved: six local HTML fragments and two canonical Alhan
      records (`al7an:47` and `al7an:62`).
- [x] Canonical filenames, SHA-256 values, pages, boundaries, delivery types, images,
      alt text, references, and table presentation decisions are recorded in the content
      repository's `migration/elearning/review-decisions.json`.
- [x] All 68 Batch 3 Coptic samples were approved and recorded in
      `migration/elearning/coptic-review-samples.json`; both canonical hymn comparisons
      matched.
- [x] The generated manifest contains 20 unique approved lessons across six courses,
      including 15 local fragments and the expected canonical/typed sources.
- [x] Content validation passed for 20 review records, six courses, and ten Coptic reviews.
- [x] The production build generated 1,152 pages. All six Batch 3 fragments passed inert
      markup, path, image, table, bidi, and structural checks.
- [x] The complete eLearning test suite passed: 49 passed, zero failed, and two canonical
      source-dependent inventory tests were skipped.
- [x] Exact `SQL_APPROVED` was received on 2026-09-09 before generation of
      `migration/elearning/batch-3-review.sql` in the content repository.
- [x] SQL review classified three read-only `SELECT` statements and 26 idempotent inactive
      `INSERT ... SELECT` statements. No executable destructive statement or fixed database
      ID is present. The SQL was not executed and the database was not changed.
- [x] The no-delete R2 dry-run contained exactly 93 objects beneath
      `content/elearning`: 15 HTML fragments, one stylesheet, and 77 referenced
      assets/licenses. It contained no missing, unexpected, or orphaned objects.
- [x] Exact `MIGRATION_APPROVED` was received on 2026-09-09 immediately before upload.
- [x] The publisher uploaded 93 objects using individual `aws s3 cp` operations; failed
      uploads: zero; deleted objects: zero.
- [x] Five production CDN checks returned HTTP 200. HTML/CSS returned five-minute cache
      headers and the sampled hash-named JPEG returned one-year immutable caching.
- [ ] Automated local visual inspection was not available because the browser blocked
      `file://` content under its security policy. This limitation was disclosed and
      accepted; structural output checks and production CDN checks passed.

Remaining operational boundary: the generated SQL is review-only and remains deliberately
unexecuted. Database activation is outside this batch workflow.

## Local implementation review: Numbers

The user selected one interactive lesson, **الأرقام** (Primary 1–2), instead of a new
multi-lesson extraction batch. The completed local checks, source evidence, remaining
approval gates and release limitations are in
[the Numbers handoff](elearning-numbers-activity.md) and the content checkout's
`migration/elearning/numbers-activity-review.md`. Local implementation is verified;
presentation/Coptic sign-off and publication checks are deliberately still pending.

## Local implementation review: Service Vestments (1013)

Implementation authorized on 2026-09-26 with `PLAN_APPROVED` and
`ARCHITECTURE_APPROVED`. Isolated website/content bases: `622d445` / `c764b17`.
Original main worktrees, curriculum files and unrelated edits were preserved.

- [x] Updated MDX from `L2-Primary-1&2.docx`, SHA-256
      `6ba8747d1722ab10e35931f5fc2c0448d17a9352918be0a2434bc220578bb053`;
      visual comparison edition `L2-Primary-1&2_v4.pdf`, SHA-256
      `62aefe779c86c2b506e0ab4754d45b3230c71007634d56d5549f979c1471a37e`,
      printed page 20 / PDF page 21. Both psalms, all teaching paragraphs,
      garment meanings, preparation timing, blessings and bishop/patriarch
      details remain readable. Three source illustrations and confirmed alt
      descriptions are retained; the third object is reused.
- [x] Seven markers and matching labelled controls open six unique cards.
      Four freely accessible stages include complete reading, matching,
      meaning/timing questions, hints, explanations and unlimited retries.
- [x] Real PHP-reader fixture tests cover 360, 768 and 1280px in both themes,
      keyboard-origin visible focus, native touch, minimum 44px controls,
      text contrast, overflow, reduced motion and JavaScript disabled.
      Every source/generated image loads in the no-JavaScript reader.
- [x] Shared-player lifecycle checks cover repeated selections, replay,
      stop, mute, missing recordings, illustration/stage changes, page hiding
      and pagehide. No narration starts before a user action.
- [x] Practice-only persistence, malformed/unavailable storage, reload and
      cross-tab updates are checked. Practice never sends an official
      `completed` request; the existing reader's `in_progress` request is
      preserved. No practice points or official completion changes occur.
- [x] Website build and PHP syntax checks pass. Six lesson-specific content
      tests and three manifest checks pass. Both build-regression checks pass.
      Content validation passes for 20 records, six courses and ten Coptic reviews.
- [x] Read-only code review completed. Portable content-root configuration,
      historical approval preservation and pending updated-edition review are
      checked. The loader's existing published-record flags remain intact;
      they do not grant updated-edition/presentation approval.
- [x] Exact inventory in the content checkout's
      `migration/elearning/service-vestments-media.json` contains six available
      image objects and six unavailable recording objects, plus two code assets
      and one canonical HTML object. Website/content fragment hashes match.
- [x] The scoped publisher test plans one HTML object, HTML UTF-8 content type,
      five-minute caching and no deletes. Pipeline-script edits still set broad
      sync flags: **do not dispatch the ordinary content publication workflow**.
      Use the existing publisher against the isolated one-file source set after
      full-output verification and exact `MIGRATION_APPROVED`.
- [x] Actual eLearning route build passes (15 lesson fragments), followed by
      the existing postprocessor and `verify-interactive.mjs --require-all`.
      All five canonical interactive outputs match, including the four previous
      lessons. The two versioned source images use existing native MDX
      figure/image markup; the global hash-only `Figure` validator is unchanged.
- [ ] Standard full content build remains blocked by unrelated blog/category
      export timeouts on this Windows host. A retry with two workers and a
      300-second timeout also timed out and was stopped. The temporary local
      performance settings were removed; original configuration bytes match Git.
      The installed Next selective-build glob ignores the `src/` prefix;
      eLearning verification used its existing `NEXT_PRIVATE_APP_PATHS` route
      selector and `--experimental-app-only`, without source/config changes.
- [ ] Full eLearning suite: 71 passed / one unrelated existing local source
      mismatch (`L5-E3dady.docx` contains 36 Heading 2 lessons; test expects 37).
      Curriculum and that test remain unchanged.
- [x] The verified generated lesson was copied into an isolated source directory.
      The existing publisher's dry run contains exactly one HTML object,
      `content/elearning/taqs-primary-1-2/taqs-primary-1-2-service-vestments.html`,
      UTF-8 HTML, five-minute caching, and zero deletes. No R2 operation ran.
- [x] Read-only backup of the existing published lesson and response metadata
      saved locally; SHA-256
      `7ad6cca4060a4f62f5f89de67cbcc7afd44bddb54db02c2c8620c1761426cac2`.
      Revalidate its ETag/hash before any future replacement.
- [ ] Explicit lesson-scoped approval of updated teaching presentation,
      retained source images and garment depictions remains pending. The
      previous edition's human decision is preserved in `revisionHistory`;
      updated edition review is pending in the existing review-decision gate.
- [ ] Six supplied MP3s must be mapped, hashed, decoded and reviewed. The six
      full-card Arabic scripts are recorded in the media inventory; no audio
      has been fabricated or marked reviewed.
- [ ] Separate reviewed website/content PRs, merge/CD, exact media migration
      approval and individual uploads, lesson-object/metadata backup, isolated
      content migration approval, publication and production hash checks remain
      pending. No upload, SQL operation, merge or deployment occurred.

Rollback restores the backed-up lesson fragment and metadata first, retains
versioned media, and then uses reviewed restoration of the previous MDX plus
coordinated removal of this override, mapping, registry and reader integration.
Exact rollback and backup requirements are in the lesson media inventory.

The necessary existing manifest test assertion was updated from page 19 to 20
alongside the approved source-edition change; no SQL file was created or changed.

Local review command (from the website's `madraset-elshamamsa.com/` directory):
set `PHP_BINARY` to a local PHP executable and, when needed,
`VESTMENTS_CONTENT_ROOT` to the content checkout; run
`node tests/helpers/service-vestments-preview-server.mjs`.
The resulting reader uses fixture data and mock APIs, never SQL or production APIs.

### Service Vestments browser-review revision — 2026-09-26

The user approved a revision plan covering all 23 browser comments, then
explicitly requested white socks for the deacon, priest and pope. This revision
supersedes the earlier settings, mute/stop, hints, dropdowns, check-answer buttons,
visible device-progress text and repeated Understand-card checks above.

- [x] Deacon is the initial numbered figure; no garment/card is selected until
      a marker or labelled button is activated. Numbered figure navigation and
      bottom CTAs lead through all three figures and the remaining stages.
- [x] Hero uses the requested Arabic introduction and the same boy/girl with
      the lesson deacon on the easel. The priest and pope have broad continuous
      breastpieces based on supplied references, with the pope's icon visible.
      All three figures and the easel deacon wear white socks.
- [x] All source teaching and both psalms remain readable without JavaScript.
      The three source illustrations/descriptions remain in MDX; the interactive
      book-image panel is removed. Understand retains shared preparation teaching
      without repeating the six garment cards.
- [x] Native MDB answer buttons provide immediate feedback and explanations for
      both practice activities, with unlimited retries. Completed activity IDs
      remain browser-local; no official completion or points request is added.
- [x] Shared narration starts only on a garment/replay action and stops on card
      close, figure/stage changes, page hiding and navigation. Missing recordings
      leave all card teaching readable and offer replay/retry. Settings and the
      dedicated stop button have been removed as requested.
- [x] Mobile cards are scrollable non-modal panels over the image bottom; their
      height preserves visibility of the selected marker and focus ring. Close
      and Escape restore focus, including Escape immediately after marker entry.
      An actual in-app browser check confirms the compact title/close layout.
- [x] Six content lesson tests, content validation, two build regressions,
      website build and all five canonical fragment checks pass after revision.
- [x] Final responsive suite covers 360, 544, 768 and 1280px, both themes,
      keyboard/touch, focused-marker hit testing, Escape, overflow, contrast,
      responsive panel relocation and no JavaScript.
- [ ] Teaching/artwork approval and six supplied/reviewed recordings remain
      pending. Implementation approval does not authorize publication. Existing
      unrelated full-content build/suite limitations above remain unchanged.

Revised assets and code/fragment hashes, user reference hashes and generation
prompts are recorded in `migration/elearning/service-vestments-media.json` in the
isolated content checkout. No curriculum file, main worktree, production object,
SQL, deployment workflow or publication mechanism was changed.

## Related Files

- [eLearning content pipeline](elearning-content-pipeline.md)
- [eLearning lesson pipeline skill](ai/skills/elearning-lesson-pipeline.md)
- [R2 migration operator skill](ai/skills/r2-migration-operator.md)
- [SQL change reviewer skill](ai/skills/sql-change-reviewer.md)

### Service Vestments review and recordings — 2026-09-27

- [x] Masculine يلبسه for البطرشيل والتاج; priest tunic marker on the white sleeve; priest headgear and bishop crown markers left with leader lines, keeping faces visible.
- [x] Stage two is اعرف الوقت. Removed its introductory overview and the bishop-icon practice question; all teaching, preparation, blessings, both psalms and source images remain in source MDX.
- [x] Nine MCQs reuse Conversation 1010's MDB question containers, answer buttons and immediate explanatory feedback. The convention is documented in frontend-polish and elearning-lesson-pipeline skills.
- [x] Six numbered user recordings mapped in order to tunic, deacon stole, priest headgear, priest breastpiece, bishop crown and bishop breastpiece. Original audio-only MP4 files untouched; MP3 copies inventoried with source/output hashes. Full FFmpeg and browser decoding pass; actual gesture playback advances and stops on figure change.
- [x] Browser checks cover all seven markers, retries/storage, keyboard/touch, 360/544/768/1280px, both themes, reduced motion, no JS and mobile panels. Theme contrast measurement waits for the reader's existing theme transition. PHP syntax, website build, six lesson tests, validation, two build regressions and all five canonical fragment checks pass.
- [ ] Human listening, recording-to-card content review and final teaching/artwork approval remain pending. No production upload, merge or deployment. Earlier unrelated full-content build and suite blockers remain unchanged.

The previously requested test/helper/fixture deliverables remain scoped to the original approved implementation plan. Additional audio verification is ignored local-only under test-results, outside release inputs.

### Service Vestments simplified deacon artwork — 2026-09-27

- [x] Approved three-comment revision: remove routine audio loading/playing/ended messages from all cards; retain playback failure and retry feedback.
- [x] Deacon stole now uses only one repeated golden cross motif; tunic hem has no embroidery. Hero easel matches, retaining boy/girl identities and white socks.
- [x] Actual reader checks pass for all seven markers, shared narration/error handling and responsive layouts at 360/544/768/1280px in both themes, keyboard/touch, reduced motion and no JavaScript.
- [x] Six content lesson checks and all five canonical interactive fragments pass. Updated code and media hashes match the exact existing publication inventory.
- [ ] Revised artwork and recording content await human review; no upload, deployment or curriculum change.

### Release handoff — 2026-09-27

User approved the reviewed lesson and supplied media with “Seems good, time to make a PR and deploy?”. This supersedes the human review checkpoints above. Separate website/content PRs are requested; exact MIGRATION_APPROVED remains required before production uploads. Original approvals and source files remain preserved. Do not dispatch the broad content publication workflow. Full-content build/suite limitations above remain explicit release review items.


### Incense local implementation — 2026-10-05

- [x] Separate site/content worktrees; both main checkouts and original curriculum preserved. Previously approved MDX retained unchanged.
- [x] All 22 teaching units, five objectives, four headings, complete lists/emphasis/excerpts, reference and byte-identical source photograph retained. Canonical fragment and website mirror match.
- [x] Four free stages, eight guided stops and six native MDB visual MCQs; immediate complete explanations, focus retention and unlimited retries. No activity LMS completion/points calls.
- [x] Chromium checks at 360/768/1280px in both themes, keyboard, touch at 844×390, fixed-header/sticky-footer clearance, no overflow, local persistence/storage denial/filtered cross-tab progress, image failure and no-JavaScript source retention.
- [x] One lazy player, no opening autoplay, gesture playback attempts, mute/replay/retry, readable missing-audio fallback, stale-failure invalidation and interruption on navigation/page exit. Reduced motion and runtime preference changes checked.
- [x] Secondary-button contrast measured 6.76:1 light and 8.82:1 dark; scoped existing-token correction. MDB desktop image/teaching columns verified.
- [x] PHP syntax, website build, content validation and both article regression tests passed. Scoped 15-lesson build/postprocessing and all seven registered canonical outputs passed.
- [x] Existing publisher dry run stages exactly one canonical Incense HTML key; no deletes. Temporary verification helpers remain ignored outside release inputs.
- [ ] Full content build remains blocked by unrelated category-export timeouts; existing eLearning suite has 71 passes and one L5 Heading 2 count failure (36 actual/37 expected). These are not waived or hidden.
- [ ] Human teaching/question, artwork/alt-text and script review; eight supplied recordings, decode/playback and independent listening approval.
- [ ] Further browser/assistive-technology review, production reader identity and prior-object backup. Separate reviewed website CD, exact media uploads and single-lesson content publication; each upload set requires its own MIGRATION_APPROVED.

See [the Incense implementation and release record](elearning-incense-activity.md). No commit, PR, upload, publication, deployment or SQL change occurred.


### Incense approved revision 2 — 2026-10-05

- [x] Image-free opening; objectives expanded; no † in presentation. Complete source reader retains all 22 units, four headings, reference and original photograph; unchanged MDX and identical website mirror.
- [x] Eight distinct scenes, thumbnail gallery above the image, matching short text/narration, real RTL touch swipe, keyboard arrows/Home/End, selected-thumbnail visibility and retained thumbnail focus.
- [x] Three animated censer SVGs and brief illustrative SVG smoke/glow; still reduced-motion states. Five short two-choice MCQs with immediate explanations and unlimited retries; retired progress IDs filtered.
- [x] Real-reader checks in both themes at 360/768/1280, touch/short landscape 844×390, header/footer clearance, missing-image/audio fallback, no additional LMS marks and no-JS source retention. Website build, retention/pipeline checks, content validation, both existing regression tests and seven canonical guards passed.
- [x] Five generated PNG/WebP decoded-pixel hashes match; active nine-image inventory updated, retired assets retained and excluded from the revised upload set.
- [ ] New teaching/artwork/alt-text/script review and eight supplied/listened-to recordings. Existing full-content export and L5 count blockers remain. No commit, PR, upload, publication or deployment.

Revision 2 final check: all 11 existing scoped publication tests passed; one-lesson publisher dry run planned one object, no deletes. Nothing uploaded.


### Incense corrected artwork revision 3 — 2026-10-05

- [x] All eight requested compositions replaced with versioned v3 assets. Actual Iconostasis photo and existing priest white-taylasana reference used; congregation sides follow the photo's nave-facing-sanctuary viewpoint. Right-handed deacon, real censer/stand, house setting, sanctuary-facing priest and Tabernacle furniture inspected. Initial lamp/bread count errors corrected before integration.
- [x] Eight PNG/WebP decoded-RGBA hashes match. Prompts, reference/source/output hashes, dimensions, bytes and pending review recorded. Prior assets retained and excluded from active upload inventory.
- [x] Full source/MDX retention and mirror checks, all five questions, local progress/storage filtering, one-player failure/interruption checks and pipeline guards pass. Real-reader Chromium checks pass at 360/768/1280 in both themes, RTL touch swipe, keyboard arrows/Home/End, image matching, selected thumbnail visibility, reduced motion, no JS, short landscape 844×390 and image/audio fallback.
- [x] Website build, content validation, all seven canonical outputs and all 11 existing scoped publication tests pass. Publisher dry run remains exactly one Incense HTML object, no deletes.
- [ ] Human artwork/teaching/alt-text/script and recording/listening review. Prior full-content export and L5 count limitations remain unchanged. No commit, PR, upload, publication, deployment or curriculum/main-checkout edit.


### Incense revision 4 — local reference artwork checks (2026-10-05)

- [x] Three reference-guided v4 images decode; linked thumbnails and incense question show the replacements.
- [x] Original MDX, all 22 teaching units, mirror and source-photo bytes retained.
- [x] Website build, content validation, seven canonical-output guards and 11 existing scoped tests pass.
- [x] Actual local reader: mobile/tablet/desktop, both themes, RTL touch/keyboard, finite/reduced motion, media failure, five short MCQs and separate local progress pass.
- [x] Existing no-delete publisher dry run remains exactly one lesson HTML object.
- [ ] Human artwork/alt/script/listening approval and production release checks.

Earlier unrelated full-content build timeout and L5 count failure remain unchanged. No temporary agent-created checks are committed or uploaded.


### Incense revision 5 — local review (2026-10-06)

- [x] Exact requested eight-stop order; thumbnail/navigation/numbering/recording scripts match.
- [x] Five new v5 scenes decode; corrected hand arrangement, white socks and reference compositions inspected. Human approval pending.
- [x] 22 source units, canonical/mirror and original photograph retained; approved MDX unchanged.
- [x] Both themes, mobile/tablet/desktop/short landscape, RTL touch/keyboard, short practice, audio/storage/media failure and no-JS checks pass.
- [x] Four-second scene-aligned motion changes visibly, settles, and disables under reduced motion.
- [x] Website build, content validation, seven canonical guards, 11 existing scoped tests and exact one-object/no-delete dry run pass.
- [ ] Human artwork/alt/script/listening approval; eight recordings absent.
- [ ] Separate reviewed release sets and MIGRATION_APPROVED for each production upload.

Unrelated full-content build timeout and L5 count limitation remain unchanged. Temporary checks are not release deliverables.


### Incense revision 6 — local review

- [x] Top-hook grips, altar/deacon placement and rear-facing liturgy inspected.
- [x] Two versioned replacements linked to thumbnails/practice; previous artwork retained.
- [x] 22 source units, source photo and MDX preserved.
- [x] Website build, content validation, seven canonical guards and 11 scoped tests pass.
- [x] Both themes, mobile/tablet/desktop, RTL touch/keyboard, finite/reduced motion, narration/storage/media failures and no-JS source reading pass.
- [ ] Human artwork/alt/script/listening approval and separately reviewed production upload sets.


### Incense revision 7 — local review

- [x] Reference altar/apse and Iconostasis framing inspected; close rear liturgy contains only the priest.
- [x] Two versioned scenes, linked thumbnails/practice, alt/script and finite smoke updated; previous artwork retained.
- [x] 22 source units, original photo and approved MDX preserved.
- [x] Website build, validation, seven output guards and 11 scoped publication tests pass.
- [x] Both themes, mobile/tablet/desktop/landscape, narration/media failures, local-only practice, no-JS reading and reduced motion pass.
- [x] Existing publisher dry-run contains exactly one lesson HTML and no deletes.
- [ ] Human artwork/alt/script/listening approval and separately reviewed production upload sets.


### Incense revision 8 — local review

- [x] Priest/deacon close at altar right edge, eyes toward censer/box; rear hair covered by taylasana.
- [x] Versioned replacements, thumbnails/practice, alt text and smoke linked; v7 preserved.
- [x] Build, validation, canonical guards, 22-unit source retention and mobile/tablet/both-theme reader checks pass.
- [x] Finite/reduced motion, narration/media failure, local-only progress and no-JS reading pass.
- [x] Existing publisher dry-run contains one HTML and no deletes.
- [ ] Human artwork/alt/script/listening approval and separately reviewed production upload sets.


### Incense narration — eight supplied files, 2026-10-12

- [x] PLAN_APPROVED/MIGRATION_APPROVED and separate explicit eight-recording human content approval received.
- [x] Originals preserved, source/output hashes/durations/codec recorded, full decode passed.
- [x] Eight existing MP3 slots; local advancing playback/mapping, one player, no autoplay, mute, replay, retry and navigation/page exit pass.
- [x] Eight absent keys and individual-copy dry runs verified; no new uploader, code/HTML or other lesson changes.
- [ ] Exact production copies, CDN hashes/MIME/cache and live playback verification.


## Quiz Phase 3: Annual rosters and staff reports — 2026-10-12

Approved with PLAN_APPROVED, ARCHITECTURE_APPROVED and SQL_APPROVED. Source base:
main 8fce3c4, verified merge of Phase 2 PR #135. Implementation is isolated from
main/unrelated work. No SQL, publication, merge or deployment occurs here.

- [x] Server-side coordinator/teacher authorization uses validated sessions and
  database grants; public users cannot grant themselves staff access.
- [x] Teacher reads/writes and nested student/attempt details reject foreign classes.
- [x] Year boundaries validate actual dates and use inclusive start/exclusive end
  in Cairo. Separate class-year rosters do not reset lifetime attempts.
- [x] Full-roster projection preserves submitted/not-submitted/unlinked status,
  nullable missing scores and separate year/lifetime counts.
- [x] Manual stable-ID lookup/confirmation, relinking, unlinking, stale revision
  rejection and transactional audit behavior pass local repository checks.
- [x] Saved evidence is shared with own-account history; corrupt/legacy evidence
  and retraction do not reconstruct answers from current definitions.
- [x] First-attempt question summaries isolate saved definition versions and
  fingerprints, with explicit missing-evidence counts and per-group denominators.
- [x] 24 isolated endpoint cases pass for session, roles, class scope, methods,
  bounded JSON, real CSRF, stale revisions, private caching and missing schema.
- [x] Multi-tab/dashboard context probes preserve a valid staff CSRF token; POST
  size limits are enforced before header-only token validation.
- [x] Browser checks pass for teacher/coordinator/public and unavailable views,
  reports, details, summary, manual links/unlinks, hostile names and stale responses.
- [x] Opening roster management while lesson options load retains those options.
- [x] RTL/mobile checks and captures cover 360/768/1280px, both themes and reduced
  motion; phone student rows retain names without horizontal report scrolling.
- [x] Successful empty personal history hides the entire My quizzes section;
  unavailable history remains distinct and retryable.
- [x] PHP lint, existing gamification policy/service/contract checks, website asset
  build and diff checks pass; no new dependencies or repository tests are added.
- [x] Independent read-only source and statement-by-statement SQL review completed;
  identified CSRF/body-limit/request-race findings were fixed and rechecked.
- [ ] Human verification of target schema: do not assume 005, 009 or 013 applied.
- [ ] Confirm backup/restore, engines, account types, JSON/CHECK/index compatibility
  and actual legacy attempt timezone before applying any reviewed proposal.
- [ ] Manually stage 014, inspect constraints and unchanged historical attempts;
  separately review the offline coordinator proposal and exact account identity.
- [ ] Exercise real MySQL concurrent corrections, unique links, audit rollback,
  grant revocation, year-boundary filtering and representative report performance.
- [ ] Human keyboard/touch/assistive-technology review with real classroom data,
  followed by separately authorized backend/assets rollout and cache validation.

New checks/captures live only in ignored `.worktrees/quiz-phase3-verification/`.
Local endpoints use fixture repositories and browsers use mocked APIs; no database
was connected and no SQL was executed. The asset build reuses installed Vite 8.0.10
(declared 8.2.1) and emits the existing plugin timing warning. No dependency files
were installed or changed. Full content-repository checks are not required because
this phase changes no content/publishing pipeline.

See [Phase 3 architecture, SQL classification and rollout](elearning-phase3-rosters-and-reports.md).


## Phase 3 UI acceptance checklist

> Last updated: 2026-10-20 | Human checklist; boxes remain unchecked until tested

Use a staging environment or a separately approved deployed release. Record the
URL, tested commit, Cairo date, device and browser before starting. Opening a PR
runs CI; merging a website change into main triggers production deployment. This
checklist does not authorize a merge, migration execution or coordinator grant.

### Prepare accounts and a quiz

- [ ] A maintainer confirms actual migration 005/009/013 status and schema
  prerequisites, verifies the user-reported 014 completion rather than blindly
  reapplying it, and explicitly
  provisions the coordinator by stable account ID. If the staff page reports
  unavailable, complete this setup rather than treating it as an empty roster.
- [ ] Use separate browser profiles for coordinator, Teacher A, Teacher B and
  learners A/B/C. Record each stable account ID; do not infer identity from names.
- [ ] Choose a reviewed, published five-question quiz on a published lesson in a
  known course. Use fresh learner accounts for retry tests; old attempts count.
- [ ] Learner A submits before being linked: choose two correct answers (40%),
  then four correct answers (80%). Learner B has no submissions. Learner C has
  a different known result on the same quiz. Keep these results for link checks.

### Coordinator: create the class and authorize teachers

Open `/elearning/Staff/`. Year/class/course setup is in the main scope area;
teacher permissions are under **إدارة المنسّق: صلاحيات المدرّسين**.

- [ ] Under **١. السنة الدراسية**, select an existing year or open
  **إضافة سنة جديدة** to create one covering today's Cairo date
  using **اسم السنة الدراسية**, **أول يوم مشمول**, **أول يوم غير مشمول في نهاية السنة**
  and **إنشاء السنة**. It appears in the year selections.
- [ ] Try equal/reversed start/end dates and a duplicate year label. Saving fails
  clearly without creating an extra year.
- [ ] Under **٢. الفصل**, select the class or open **إضافة فصل جديد** for the
  selected year, enter a class name, and press
  **إنشاء الفصل**. Create a second class for access-isolation tests.
- [ ] In the year/class selectors, choose the first class. Under **٣. المنهج**,
  add the quiz's course with **إضافة المنهج** if absent. Use course **102** for
  the L2 Taqs pilot. The **الدرس والاختبار**
  selector includes the expected lesson. A quiz from an unassigned course is absent.
- [ ] In **صلاحيات المدرّسين والفصول**, enter Teacher A's exact account ID, select
  **منح / تفعيل**, and press **حفظ صلاحية المدرّس**. Grant access to the first class
  with **حفظ صلاحية الفصل**. Give Teacher B access only to the second class.
- [ ] Sign in as Teacher A: dashboard shows **متابعة الفصل** and its entry button.
  The staff page shows only assigned classes and hides coordinator setup/permissions.

### Teacher: full roster and manual account linking

Select the year/class, then **إدارة قائمة الطلاب**.

- [ ] Add roster names for learner A, learner B and an unlinked child using
  **اسم الطالب في قائمة الفصل** and **إضافة طالب**. All three remain visible.
- [ ] Expand learner A's row. Enter A's stable **رقم حساب الطالب**, press
  **راجع الحساب بهذا الرقم**, and check the returned ID/name before
  **حفظ الاسم والربط**. The UI prevents saving an unreviewed replacement ID.
- [ ] Link learner B in the same way. Leave the third child unlinked. Similar
  names never cause an automatic account link.
- [ ] Try a nonexistent account ID and linking A's ID to a second child in this
  class. The lookup/link fails clearly and preserves the previous association.
- [ ] Open the same roster row in two tabs. Save a change in tab one, then try a
  different change from tab two without reloading. The stale save is rejected.
- [ ] On a slow connection, choose a class and immediately open roster management.
  Lesson/quiz options still finish loading; they do not disappear.

### Teacher: report, saved evidence and first-attempt summary

Choose **الدرس والاختبار**, then **عرض تقرير الفصل**.

- [ ] Report contains the whole roster: A is **سلّم**, B is **لم يسلّم**, and the
  third child is **الحساب غير مرتبط**. The summary counts match those rows.
- [ ] A's earlier submissions appear despite linking after submission. First
  score is 40%, best score 80%, year attempts 2, and last submission is the retry.
  B has no invented zero score; unlinked children have no account attempt count.
- [ ] **محاولات [اسم الطالب]** shows A's two saved attempts. Expand each: selected
  answers, correct answers and explanations match what was submitted. Looking at
  details consumes no attempt and does not mark the lesson complete.
- [ ] Expand **ملخص إجابات الأسئلة**, then **تحميل ملخص الأسئلة**. A contributes
  once using the first (40%) attempt; the retry does not increase the denominator.
  B and the unlinked child are excluded. If C is linked to another row, C adds
  exactly one first-attempt contribution.
- [ ] Historical entries without saved evidence show their recorded score and
  an evidence-unavailable message. This requires an existing staging legacy case.
  Different saved quiz definitions appear as separate summary groups, when available.
- [ ] Change year/class/quiz quickly during a slow request. Old report rows or
  student details must not appear beneath the newly selected scope.

### Correct a link without changing ownership

- [ ] In A's roster row, review learner C's account ID and save that correction.
  Reload the report: the row now reflects C's submissions, not A's.
- [ ] In A's own learner profile, A's original attempts still exist. C's own
  history also remains unchanged; no attempts have moved between accounts.
- [ ] Select **أؤكد فك الربط؛ المحاولات ستظل ملك الحساب**, then **فك ربط الحساب**.
  The report row becomes **الحساب غير مرتبط**. Re-linking A restores A's results.

### Academic-year scope and lifetime cap

- [ ] Submit A's third attempt. The same quiz offers no fourth new submission.
  The report shows lifetime used 3 / remaining 0, independently of year counts.
- [ ] Create a separate year/class whose dates exclude today's submissions and
  manually link A there. Its year counts are 0 and scores absent, but lifetime
  used/remaining remains 3/0. A's own history still contains all three attempts.
- [ ] The new year's roster starts empty; prior-year students/teacher grants are
  not copied automatically. Adding/linking one child does not alter the old roster.
- [ ] For a UI boundary check using today's submissions: a test year starting
  today includes them; a test year ending **before today** excludes them. Both
  date ranges must have start < end. Verify timestamps around midnight separately
  with maintainer-prepared staging data; do not change production timestamps.

### Permission revocation and ordinary learners

- [ ] Teacher A cannot select Teacher B's class. Copy a class-report request from
  browser Network tools and change only its class ID to Teacher B's class:
  access is denied and no student data is returned. Attempt/roster ID changes
  outside the authorized scope are also denied.
- [ ] As coordinator, revoke A's class access. A's next fresh roster/report
  request is denied; reloading removes that class from the options.
- [ ] Regrant access, then revoke the whole teacher role. Fresh staff requests
  are denied even with the old page still open. Cached role state grants no access.
- [ ] An ordinary learner sees no staff dashboard entry. Visiting
  `/elearning/Staff/` directly shows an access message and no private data.
  That learner can still take quizzes and see only their own history.
- [ ] Open a staff page in one tab and the dashboard in another, then save a valid
  roster edit in the staff tab. The dashboard probe does not invalidate the save.

### Learner dashboard and phone usability

- [ ] A fresh learner with no quiz attempts sees no **اختباراتي** section,
  heading, zero-count summary or empty-history fallback text.
- [ ] After a first submission, **اختباراتي** appears and shows saved results.
  A failed history request remains a distinct retryable error, not an empty history.
- [ ] Quiz submission/retry never changes the lesson's completion state; explicit
  lesson completion still works independently.
- [ ] On a phone (about 360px), every report student name, state and score is
  readable without horizontal page scrolling. On tablet/desktop, the table works.
- [ ] Check light/dark themes, Arabic RTL, long names, keyboard Tab/Enter,
  visible focus, disclosure opening, touch targets and back/navigation behavior.
- [ ] If saved questions have image/audio media, check alternatives, explicit
  playback, no autoplay, one active clip, and readable missing-media feedback.
- [ ] For a class with over 50 students, **طلاب أكتر** appends the next page
  without duplicates or omitted students; report totals still cover the full roster.

For each failure, record role, year/class/quiz, action, expected/actual behavior,
browser/device and a screenshot. Keep real student details and account identifiers
out of public PR comments. Mark unavailable legacy/media/large-roster cases as
not tested rather than passing them.


### Church Reading Books local review — 2026-10-13

- [x] Approved exact current DOCX/PDF edition; printed pages 17–19 / PDF pages 18–20; originals unchanged.
- [x] 53-occurrence retention ledger, seven byte-identical original illustrations, five stages/seven books/four readings/eleven questions; exact canonical/mirror.
- [x] Three reference-based scenes use our church setting; PNG masters/variants/reference originals retained and excluded from the active ten-image delivery set as appropriate. All WebP decoded pixels match their PNGs.
- [x] Eleven scripts/simple numbered filenames; one shared player, no page-load autoplay, retry/mute/navigation interruption and browser-local practice. No recordings supplied.
- [x] Website/full content builds and validation pass; existing baseline 71/72 tests, with unrelated L5 36-versus-37 failure unchanged.
- [ ] Human teaching/deduplication/Coptic, original/new artwork/alt and script approval; eleven supplied recordings with separate listening/content approval.
- [ ] MDX promotion and prepared guarded integration/manifest activation after review.
- [ ] PHP lint/true PHP reader render (PHP unavailable; Docker stopped), real recording decode/playback, and all separately reviewed production sets.

New checks/screenshots stay ignored outside release inputs. No commit, PR, upload, publication, deployment, SQL or curriculum/main-checkout changes. See elearning-liturgical-books-activity.md and the content review/release packet for exact gates and verification limits.


### Church Reading Books revision 2 — 2026-10-13

- [x] Fresh PLAN_APPROVED; four reading groups confirmed; new child-friendly Coptic avatar authoring explicitly authorized.
- [x] Seven reference scenes and nine reusable transparent saints; four altar stands/two per side, no standing cross, two visible deacons, facing choirs/priest in black and solo Defnar. Earlier versions/references preserved.
- [x] Katameros-only labelled magnifying reveal, finite animation, reduced-motion immediate entry, stale-transition/audio cancellation.
- [x] All source IDs and seven original image hashes retained; canonical/mirror identical; pending MDX compiles and remains excluded from release inputs.
- [x] All 16 active WebPs have exact RGBA matches; avatar alpha preserved; names/roles are real Arabic outside images, consistent Luke/John reuse and qualified David label.
- [x] Website build/manifest; ten existing local scenarios/88 question rounds; seven new zoom/avatar/responsive/cancellation scenarios; native RTL touch, both Coptic fonts, media/player recovery.
- [ ] Separate teaching/Coptic/retention, all artwork/identity/alt, revised scripts and supplied-recording listening approvals.
- [ ] PHP rendering/lint, source promotion/guarded integration and each separately reviewed production set.

New checks remain ignored. L5 baseline 36-versus-37 failure unchanged. No commit/PR/upload/publication/deployment/SQL action; uploaded/deleted 0.


## Revision 3 — 2026-10-14, local review

PLAN_APPROVED authorizes the seven image changes. Bible scene explicitly accepted unchanged. New selected scenes: agpeya-prayer-v3 (closer framing, four candle stands only, parish Mary icon), katameros-reading-v2 (Christ icon), euchologion-prayer-v6 (rear priest view toward sanctuary east wall, one deacon, four stands), psalmody-choirs-v3 (black priest without trailing headcloth, parish Mary/Christ icons), synaxar-reading-v4 and defnar-chant-v4 (Christ icon). Peter v2 holds only an epistle book; both keys removed. Artwork generated with built-in ImageGen; exact prompts, inputs, hashes and delivery metadata are in the media ledger. All revised art/alt/saint-identity acceptance remains pending.

User explicitly requested removal of “تفصيل من ملابس الخدمة في المنهج” and source/image14.jpeg. It is excluded from the lesson and future upload set; the source DOCX/PDF and byte-identical extracted original remain preserved. No source teaching paragraph removed. Active prospective media set now has 22 images: seven scene WebPs, nine avatar WebPs, six original context images. Earlier active-set descriptions are superseded by this inventory and the media ledger. No commit/PR/upload/deploy; uploaded 0, deleted 0. Scripts/listening/teaching/Coptic and exact production upload approvals remain distinct.

Revision 3 verification: 10 browser scenarios and 88 full-question rounds passed; seven reveal/keyboard/cancellation/portrait/theme/mobile-clearance scenarios passed. Source IDs, six displayed originals, explicit vestment-image exclusion, exact website/content mirror and 21-record content validation passed. Selected WebPs decode to identical RGBA pixels as PNG masters; Peter transparency verified. Temporary checks remain ignored. No CSS/JS behavior changed in this revision. Existing PHP/runtime and recording/listening limitations remain; no new recording approval inferred.


## Revision 4 — 2026-10-14, local review

PLAN_APPROVED authorizes five scene corrections. katameros-reading-v3, synaxar-reading-v6 and defnar-chant-v6 place the Christ frame immediately adjacent to the sanctuary doorway with its edge visible. euchologion-prayer-v7 removes the deacon and excludes side mural decorations in a tighter rear-priest composition while retaining the open book and four candlestands. psalmody-choirs-v4 restores the central sanctuary curtain motif from the supplied الإبصلمودية.jpg reference, without screenshot controls or new inscriptions; two facing choirs and the black priest without طيلسانة remain. Low-resolution curtain artwork needs human visual acceptance. Exact prompts/input hashes/delivery bytes are in the media ledger; built-in ImageGen used. Previous versions and source originals preserved.

Active proposed delivery set remains 22 images: seven scenes, nine avatars and six original context images. The vestment detail image/caption remain excluded by explicit user request. New artwork and alt acceptance remain pending; teaching/Coptic/scripts/listening/production migration approvals remain separate. No commit, PR, upload, publication or deployment; uploaded 0, deleted 0.


## Approved scene-plan clarification — 2026-10-14

User clarified that the lectern itself must align directly before the Christ icon, and the curtain must depict the Virgin Mary as in the supplied الإبصلمودية.jpg. Final selected lectern scenes are katameros-reading-v5, synaxar-reading-v8 and defnar-chant-v8: book/lectern centres align below Christ frame beside the sanctuary jamb; Mary/Christ Child embroidered curtain motif remains visible and follows the Psalmody reference. psalmody-choirs-v4 retains the same curtain motif. euchologion-prayer-v7 retains priest alone with the side mural decorations excluded. No source teaching changed. This is refinement within the five-scene PLAN_APPROVED, not production/artwork acceptance.

Earlier iterations preserved and excluded from active delivery. Active proposed delivery remains 22 images. Prompt/input/hash records are in the media ledger; built-in ImageGen used. Human artwork/identity/alt acceptance, teaching/Coptic/script/listening and exact production migration approvals remain separate. No commit/PR/upload/publication/deployment; uploaded 0, deleted 0.

Final clarified-scene verification (2026-10-14): 10 browser scenarios and 88 question rounds passed, without page errors or horizontal overflow. Mobile Synaxar screenshot visually inspected: aligned lectern, Christ frame and Mary/Child curtain remain visible. Source IDs, exact fragment mirror, six displayed originals and explicit vestment-context exclusion pass; pending draft MDX compiles. New WebPs match PNG RGBA pixels exactly. No CSS/JS or official completion behavior changed. PHP/runtime and recording/listening limitations remain. Artwork acceptance is still pending; uploaded/deleted 0.


## Natural parish layout, book order and epistle scrolls — 2026-10-15

PLAN_APPROVED authorizes the natural Agpeya-photo layout and book sequence Bible, Agpeya, Katameros, Euchologion, Synaxar, Psalmody, Defnar. Selected lectern scenes: katameros-reading-v6, synaxar-reading-v9, defnar-chant-v9. Lecterns stand before the right-side Christ icon area, outside the sanctuary entrance, with natural perspective rather than exaggerated vertical stacking. Mary/Child curtain motif preserved. Gallery thumbnails, teaching cards and book practice follow the new order. Source-ID teaching text compared unchanged; curriculum originals preserved.

Peter v3 holds exactly two separate closed rolled scrolls; James v2 holds one. Jude v1 already holds one and is retained unchanged. Arabic names/roles remain native text; alt text updated. Built-in ImageGen prompts, input/output hashes, selected assets and retired versions are in the media ledger. Proposed active image set remains 22 objects.

Narration mapping now uses 05-synaxar-v1.mp3 and 06-psalmody-v1.mp3; scripts stay attached to correct books, no supplied recordings exist or were renamed. Audio content/listening approval remains separate. New art/identity/alt, teaching/Coptic and exact production uploads remain pending. No commit/PR/upload/publication/deployment; uploaded 0, deleted 0.

2026-10-15 verification: six new browser scenarios passed for book order, next/back/RTL keyboard navigation, 05-Synaxar/06-Psalmody mapping and scroll-image loading across 360/768/1280 in both themes. Existing 10 browser scenarios and 88 question rounds also passed, without page errors or overflow. Mobile dark scroll portraits and desktop natural Katameros screenshot visually reviewed. All source teaching text compared unchanged during reorder; exact mirrored fragment and pending MDX compile checks passed; content validation passed 21 review records/6 courses/10 Coptic reviews. Source DOCX hash remains d11b53c53fdf442d30bf4d26b999ef1b43b9774ea11a7eadec54f791f810b5c2. PHP/runtime and recording/listening limitations remain. Temporary checks/screenshots stay ignored; no upload or publication.


## Position 3 and supplied recordings — 2026-10-15

User clarified the diagram: (1) sanctuary, (2) Christ icon beside it, (3) wooden lectern forward of that right-side icon. The far-right wooden lectern in الأجبية.jpg is the layout reference; the central deacon before the altar is not. New selected scenes katameros-reading-v7, synaxar-reading-v10 and defnar-chant-v10 show a narrow freestanding carved wooden lectern and its base wholly to the right of the sanctuary approach, leaving the doorway floor clear. Mary/Child curtain and established character identities retained; new art/alt acceptance pending. Prompt sets and exact hashes are in the media ledger; built-in ImageGen used.

Eleven supplied originals named 1.m4a.mp4 through 11.m4a.mp4 have been preserved in place and copied byte-identically under website cdn/audio/elearning/liturgical-books/originals/ (not for upload). Local delivery MP3s are the eleven agreed filenames, including 05-synaxar and 06-psalmody. Source/delivery hashes, codecs, sizes, durations and successful technical decoding are recorded. No trimming, loudness processing or content edits. Original copies/PNG masters/retired artwork remain excluded from proposed upload.

Current proposed delivery is 22 images plus 11 audio objects. Historical missing-recording notes are superseded: real clips now supplied and locally prepared. Script and human listening/content approvals remain pending for every clip; successful decode does not approve spoken content. No production action; exact reviewed MIGRATION_APPROVED still required per upload set. Uploaded 0; deleted 0.


2026-10-15 audio verification: all eleven source and MP3 copies decode; source/original-copy/delivery hashes rechecked. All eleven clips played in four mobile/desktop theme combinations (44 playbacks total), using one player. Replay, mute, stage navigation, controlled missing-file retry and pagehide stop handler passed. Seven reading-gallery/zoom/mobile/short-screen/reduced-motion scenarios passed. The supplied sources are AAC audio-only streams inside MP4 containers despite the double .m4a.mp4 names. Every script and human listening/content acceptance remains pending.

A mobile fractional sizing/scroll loop was reproduced with frame measurements. The lesson-scoped JS now ignores subpixel size changes smaller than one CSS pixel while continuing to reserve the actual sticky-footer bounds. Normal clicks are stable; no forced clicks used. Website build and seven-reference asset-manifest validation passed; lesson JS syntax passed. Temporary diagnostics/tests/screenshots stay ignored. Preview was restarted after build to reload the current CSS manifest. PHP/true LMS reader verification remains unavailable; this preview is the local fixture shell.

## Final release approvals — 2026-10-15

User explicitly approved lesson 1029 teaching, retention/Coptic decisions, illustrations, alt text and narration scripts; separately confirmed listening to and approval of all 11 recordings, including corrected Synaxar/Psalmody assignments, in Codex on 2026-10-15. These dated decisions supersede historical pending/missing-recording notes. Separate exact MIGRATION_APPROVED received for the named 33-media, 21-website-CD and single-HTML inventories. No source, artwork, script or recording bytes changed by recording these approvals. Promotion and deployment verification follow; this record does not claim production success. PHP syntax CI passed on website PR 143; real LMS verification remains a live release check.


## Exact Coptic abbreviation and overline review

Legacy punctuation is source evidence, not a complete transcription rule. Never apply an overline to a whole Coptic word merely because an equals marker occurs somewhere in its legacy token. Inspect the original PDF/font and the exact affected letter range; compare Unicode code points and both reader fonts at mobile and desktop sizes. Converter success and span counts do not prove the glyphs or overline extent are correct.

For reader1112 / typed hymn20 (تين أويه إنسوك), the original L4 printed77 / PDF78 requires Ⲡ⳪ instead of the stray-punctuation display Ⲡ(_⳪. The bars belong only to ⲥⲗ in Ⲡⲓⲥ̅ⲗ̅, to ⲉⲑ in ⲡⲉⲉ̅ⲑ̅ⲩ, and to ⲅ in ⲡⲓⲅ̅. Preserve the initial letters and the final ⲩ without extra overlines. This dated user correction supersedes the earlier whole-token proposal for these exact hymn20 samples; retain that historical approval evidence.

Use an exact hymn/source-row guard for reviewed display transcriptions. Preserve stored canonical text, punctuation elsewhere, original source evidence, line breaks, direction and table geometry. Do not broaden the global converter or a generic abbreviation allowlist from one reviewed example. A changed canonical row must not silently inherit an old reviewed transcription. Record source hashes, expected glyphs and marks, untouched-hymn regressions and final live-reader evidence.


### Typed abbreviation release checks

- [ ] Complete current canonical rows match the source-reviewed guard; a changed row and an unrelated hymn fall back unchanged.
- [ ] The display verifier with --require-reviewed reports no equals signs, unexplained legacy letters or legacy fallback.
- [ ] Exact partial marks (including differing Pen… suffixes and final Jesus/Christ abbreviations) match the original PDF/font in both fonts/themes.
- [ ] Canonical storage, Arabic/pronunciation rows, literal teaching numbers and line breaks remain unchanged.
- [ ] After authorized deployment, captured actual reader HTML passes the verifier with --reader; local preview/CI/CDN evidence alone is insufficient.

See the [abbreviation procedure](ai/skills/elearning-lesson-pipeline.md#resolving-a-new-abbreviation-and-checking-its-release) and [script](../../scripts/verify-elearning-hymn-display.php).


## Independent pronouns 1017 — local review, 2026-10-18

User supplied PLAN_APPROVED for the preparatory-Coptic video/reference, church demonstration and revision pattern. See `elearning-pronouns-activity.md` and content `migration/elearning/pronouns-activity-review.json`. No publication permission is implied.

- [x] Approved MDX preserved; original question/teaching/eight Coptic-Arabic pairs/source image retained. Recorded/current DOCX hash mismatch recorded; no re-extraction or promotion.
- [x] Verified existing video/reference; fixed click-created embed, no autoplay, direct fallback. No duplicate narration or generated recordings/artwork.
- [x] Four sourced church examples, exact original/converted excerpts recorded; added explanations distinguished from curriculum source. Four deployed CDN images viewed; censer alt matches deployed Virgin-with-censer illustration, not the different local photograph.
- [x] Inert canonical fragment and byte-identical site mirror; conditional reader CSS/JS; existing LMS completion unchanged.
- [x] Guided/direct navigation, current/visited labels, RTL Arrow/Home/End, five revision questions, immediate explanation, unlimited retries/reset and browser-local progress.
- [x] Ignored checks pass for source retention, all eight canonical forms, prospective postprocessing/stale-output and iframe rejection, and no-delete mapping. Production activation patch remains ignored pending human acceptance.
- [x] Behavior checks pass for all wrong/correct choices, idempotent enhancement, deliberate video loading, reset, no-JS teaching/answer disclosures, image failure and corrupt/denied storage.
- [x] Four viewports (360×740, 360×520, 844×390, 1280×800), both themes and real Coptic fonts checked; all four CDN images decode; no horizontal overflow/page errors and 44px navigation controls. Screenshots remain ignored.
- [x] Website Vite build, JS syntax, content validation (22 reviews/7 courses/11 Coptic reviews), content typecheck, existing MDX build-regression tests (2/2) and whitespace checks pass.
- [ ] Existing content tests: 71/72 pass; L5 heading count remains 36 rather than the expected 37. Unrelated source book/test unchanged.
- [ ] Full content build: sandbox child-process failure on first attempt; unsandboxed retry compiles and generates most pages, then fails on unrelated `/categories/الإبركسيس` after three 60-second static-page timeouts. No production build success claimed.
- [ ] Human review: retained source presentation, four added Coptic excerpts/meanings and hymn attributions, explanations, five question/answer sets, deployed images/alt text, and existing video teaching.
- [ ] Authenticated PHP reader/video embedding/official completion and native touch check. PHP CLI is unavailable; preview uses actual styles in an explicitly labelled fixture.
- [ ] Apply/review the ignored three-file content integration patch only after content acceptance, rebuild/verify the canonical output, then obtain separate exact migration approval for any upload. No SQL needed.


### Pronouns 1017 — browser comments 1–13, 2026-10-19

Explicit user comments revise the prior presentation: immediate fixed-video embed without autoplay; selected copy, YouTube fallback, source-image disclosure, optional prerequisite, visited labels and progress summary removed. Original teaching/table and reference remain. The source-image omission is explicitly requested; canonical MDX/assets remain preserved. Prior click-to-load/fallback/image-display checklist notes are superseded. Local activation and human teaching/Coptic/media review boundaries remain unchanged.

Verification for comments 1–13: requested removals, immediate/idempotent fixed-video embedding, all revision feedback/retries/reset, storage failure tolerance, source/mirror retention and prospective postprocessor checks pass. Website build/JS syntax, content validation and four-viewports/both-themes/font/keyboard checks pass. Tests/screenshots remain ignored.


### Pronouns 1017 — release preflight, 2026-10-20

Full content build now passes using the existing environment setting CIRCLE_NODE_TOTAL=3 (two workers), without changing production config or timeouts: all 1,155 pages, 17 fragments and 105 assets. Slow unrelated pages needed retries; the prior failed-build notes remain historical. Current interactive guard and content validation pass. The exact single-HTML dry-run plans one object and zero deletes. Website CD inventory is 18 page assets plus seven Vite objects; only the pronouns CSS/JS are new. Production HTML is backed up read-only. Human lesson/Coptic/media acceptance and exact publication approval remain outstanding; see elearning-pronouns-release.md.


### Pronouns 1017 — release acceptance, 2026-10-20

- [x] Exact PLAN_APPROVED MIGRATION_APPROVED received for the named lesson 1017 content/Coptic examples, questions, video, deployed images/alt text and scoped release plan.
- [x] Acceptance recorded in content review ledger; source MDX/assets preserved.
- [x] Postprocessor, tenth interactive guard and no-delete publish mapping activated; all ten current outputs match canonical fragments.
- [x] Complete content build passed with existing two-worker environment limit (1,155 pages, 17 lessons, 105 assets), without a production configuration change.
- [ ] Actual PR/production/upload results and post-deployment reader verification recorded in elearning-pronouns-release.md after execution.


### Lesson 1017 production verification — 2026-10-20

Published successfully: [release outcome](elearning-pronouns-release.md#publication-completed--2026-10-20). Guest reader checks passed for four illustrated stops, both fonts/themes, keyboard navigation, five wrong/correct feedback paths, retries/reset, immediate video player and short phone/landscape layouts. Production HTML/CSS/JS hashes and metadata match acceptance. Deployment and isolated publication deleted zero objects. Full video playback, authenticated LMS completion and physical-device touch testing were not exercised and remain manual. Temporary checks/screenshots/rollback evidence remain ignored. Existing L5 heading-count test failure is recorded in the release outcome.


### Lesson 1017 local introduction/surface revision — 2026-10-20

Website Vite build and content validation passed. Existing generated outputs were refreshed through the postprocessor and all ten canonical interactive-output guards passed; no full content rebuild was needed for removal-only markup. Exact diff confirms only the three requested introduction lines were removed, and website/content mirrors match byte-for-byte. Browser checks at 360x520, 844x390 and 1280x800 in both themes found identical card/activity backgrounds and no horizontal overflow. Four section links remain; example selection, Home navigation and a wrong/correct retry with reset passed. No upload, deploy or official LMS mutation occurred. Screenshots and the local reader-style fixture remain ignored under `analysis/pronouns/`. The production publication recorded above still describes the earlier deployed version; this revision awaits preview approval and a fresh scoped upload plan.


Revision release authorization received 2026-10-20: `PLAN_APPROVED MIGRATION_APPROVED` for the accepted introduction/surface revision, CSS query bump and exact 26-copy, zero-delete inventory. Read-only reviewer found no blocker. Actual production verification will be recorded after execution.


### Lesson 1017 revision production verification — 2026-10-21

Live guest-reader verification on 2026-10-21 confirmed all three introduction lines and the added activity heading absent; four section links remain. The reader requests pronouns CSS v2. Activity/card computed backgrounds match with retained padding in both themes at 360x520 phone and 844x390 landscape, without horizontal overflow. Desktop screenshots in both themes were saved. Censer/Psalm selection, keyboard Home and one wrong/correct question retry with reset passed. The embedded video player remains present; full playback, authenticated official LMS completion and physical-device touch were not exercised. Original dark theme and default viewport were restored. No official LMS state was mutated. Approved HTML/CSS hashes and MIME/cache matched authenticated R2 read-back. Existing production workflow succeeded; SFTP uploaded three and deleted zero; normal 25 R2 copies plus one isolated HTML upload, deleted zero. See [activity release record](elearning-pronouns-activity.md#revision-deployed-and-verified--2026-10-21).


## Reader 1016 — Coptic versus Greek local review (2026-10-21)

Status: reviewed presentation accepted by the user on 2026-10-21; local pipeline
activated. Production publication awaits exact release approval. No SQL, official
completion or quiz mutation.
See [activity record](elearning-coptic-greek-activity.md) and content repository
`migration/elearning/coptic-greek-activity-review.json` for provenance and exact scope.

- [x] Approved MDX, source text and every table cell unchanged; all six rules and
  exceptions retained. Canonical candidate/mirror bytes and ledger hash match.
- [x] Two examples, native word selection/reveal and five immediate-feedback MCQs;
  unlimited wrong/correct retries, reset, focus and optional storage checked.
- [x] Ten ignored temporary behavioral/integration checks pass. Prepared future
  mapping preserves ten existing activities and rejects stale eleventh output;
  presentation removal restores the same key with no deletes.
- [x] Full content build: 1155 routes; postprocessing complete; current ten output
  guards pass. Validation and typecheck pass; existing MDX regressions 2/2 pass.
- [x] Existing eLearning suite: 71/72 pass. The same pre-implementation L5 source
  heading-count failure remains (36 observed versus 37 expected). No test changed.
- [x] Website Vite build, JavaScript syntax and installed PHP 8.3.30 reader lint pass.
- [x] Local browser fixture: 360×520 light/Avva and dark/Noto; 844×390 dark/Avva
  and light/Noto; desktop inspected. Fonts load, surfaces match, and no measured
  horizontal overflow or source-cell clipping. Source reflow, selected image plus
  example navigation, word reveal and keyboard Home inspected.
- [x] Browser wrong/correct retry and reset inspected. Short landscape photo,
  choices and feedback fit together. Source image and deployed teaching images load.
- [x] Fixed existing video player present without autoplay; compact direct-video
  disclosure and reference retained. No narration or new artwork.
- [x] Independent read-only review completed; direct-video fallback finding fixed.
- [x] User acceptance of displayed source retention, added teaching, Coptic spelling/marks,
  root boundaries, hymn attribution, five questions, imagery/alt and video.
- [x] Current displayed LesYamin.jpg use/alt accepted; observed 250×293 differs
  from the older record's 250×320. No immutable-byte approval is inferred.
- [ ] Full embedded video playback/audio. Player presence is not playback proof.
- [ ] Authenticated LMS completion/quiz separation in a designated account.
  No authenticated state was changed by this task.
- [ ] Physical-device touch, font/mark readability and short-screen use.
- [x] Accepted mapping applied locally; all eleven canonical output guards pass.
- [ ] Separately authorize exact website/content release inventories.

Preview server, screenshots, PDF renders, test cases and staged integration
fixtures remain ignored outside release inputs; no new test deliverables added.


### Reader1016 publication and requested revision — 2026-10-21

Initial release succeeded: website #161/content #42; 28 R2 copies, five SFTP uploads,
deleted0, all deployed hashes/MIME/cache verified. Live guest retries/reset, Home,
both fonts/themes and no horizontal overflow verified. Authenticated LMS, hardware
touch and full video playback remain untested. Short-landscape CTA overlap found.

Revision prepared: remove requested video-link row, reverse all rules-table cells
for RTL while retaining text/markup, and align short-screen illustration above CTA.
Local behavior checks7/7, eleven output guards and content validation pass. Fresh
publication approval pending; see activity document and content revision ledger.


### Reader1016 revision published — 2026-10-22

Website#163/content#43 and production run39718651118 succeeded:28R2copies,
3SFTP uploads,deleted0; all hashes/MIME/cache verified. Live RTL table order,
removed video disclosure, CSSv2,360×520 table reflow and844×390 illustration
clearance above sticky CTA verified. Wrong/correct retry/reset passed. Original
reader preferences/default viewport restored; authenticated LMS, hardware and
full video playback/audio remain untested. See activity record for exact hashes.

## Holy Week1019 — local illustrated road,2026-10-22

- [x] Explicit local implementation request; isolated site/content worktrees preserve existing work.
- [x] Seven illustrated day stations,26 event/hour choices, five revision questions and a separate Resurrection destination; existing MDX and reader/output identity retained.
- [x] Twelve curriculum units and substantive article prose/resources checked; omitted scripture blockquotes recorded. PLAN_APPROVED authorizes local reuse of six existing article images; hashes/MIME/byte counts recorded, originals intact.
- [x] Reader-chrome fixture at360×520 and844×390, both themes/font preferences, selected event/hour and expanded rites; no overlap/page overflow. Revised road matrix confirms all12 image instances load and selected station remains visible.
- [x] Twelve ignored feature checks, Vite build, JS syntax and validation pass. Initial full static build passed. A later webpack export generated complete output on2026-10-22; fixer processed1122 fragments, postprocessor installed17 lessons/105assets and all12 output guards passed. That Next session ended between turns without a captured exit code, so CI build confirmation remains required. Existing suite remains71/72 with unchanged L5 count failure; MDX checks2/2 pass.
- [ ] PHP runtime lint (interpreter unavailable; Docker daemon stopped).
- [x] User explicitly approved Holy Week1019 seven-day/six-Friday-hour teaching, rites, five question/feedback sets, reused images/alt text and previewed presentation on2026-10-23. Current DOCX printed7/PDF8 was reconciled; historical whole-book DOCX equivalence is unverified.
- [ ] Implemented live guest, authenticated LMS separation and physical-device touch checks.
- [x] Isolated one-HTML dry run, zero deletes; live original HTML bytes/MIME/cache backed up. Two new site CSS/JS CDN keys return404, three existing CDN copies match local bytes.
- [ ] Inspect CI-generated 22-site-asset/seven-Vite inventory, actual SFTP deployment marker/delta and prior website release artifact; obtain exact MIGRATION_APPROVED for website assets and isolated HTML immediately before production uploads. Uploaded0/deleted0.

See [the activity record](elearning-holy-week-activity.md) for evidence limits. Video playback is not applicable. Temporary checks/captures remain ignored outside release inputs.

## Personal learning journey — B.2 acceptance (2026-10-23)

See [the feature contract](elearning-learning-journey.md). The SQL proposal is
review-only; the preview uses sample data. Publishing requires the user's final
UI review and approval.

- [ ] Verify five curriculum stages, three subject paths and canonical lesson order.
- [ ] Verify public browsing and that exploring a stage never changes "my stage".
- [ ] Verify explicit stage choice survives signing in on another device.
- [ ] Complete all published stage lessons; award once, and never auto-advance.
- [ ] Publish another lesson; preserve the award while updating live counts.
- [ ] Confirm empty stages cannot award completion and all published lessons remain accessible.
- [ ] Verify 401/403 and invalid stage/subject requests, account isolation and CSRF.
- [ ] Race account deletion with stage saves and award reconciliation; retain no journey records for the deleted account.
- [ ] Verify missing-migration browsing, honest failed saves and account deletion.
- [ ] Review RTL desktop/mobile, both themes, keyboard focus, reduced motion and floating-assistant clearance.
- [ ] Review first-visit, returning learner, guest, completed-stage, empty-subject and retry states.
- [ ] Verify saved lessons, search, quiz-history deep links, goal settings and staff access.
- [ ] Switch all four home tabs; show one panel in the same slot, retain journey choices, and verify RTL arrows, Home/End and direct panel hashes.
- [ ] Run focused local policy checks, PHP/JS syntax checks and `npm run build`.
- [ ] Complete manual database acceptance after reviewing/applying 017 in a test environment.
- [ ] User approves final UI before any publishing.

## Learner onboarding/profile acceptance (2026-10-24)

Local review uses production UI/service code with a public catalog snapshot and
simulated account state. It does not establish real database acceptance.

- [x] Focused local checks: preset-ID validation, optional avatar clearing, account isolation, browsing independence, and no partial combined save when profile storage is unavailable.
- [x] Browser review: portrait/stage choice, explicit save, editing, cancellation, retry retaining choices, guest prompts and unavailable storage.
- [x] Browser review: quiz-history links before onboarding, recorded-attempt feedback fallback, course/lesson filter composition and destination focus.
- [x] Desktop/tablet/mobile layout checked; light/dark portraits and no horizontal overflow in checked views.
- [x] PHP/JS syntax, native-launcher PowerShell syntax, explicit DB_PORT without opening a connection, and frontend build.
- [x] Read-only reviewer pass; migration 018 conditionally approved (Medium), local-only account-engine conversion proposal conditionally approved (High).
- [ ] Human completes the isolated local setup, confirms target/backup/engine compatibility, and manually applies 017/018.
- [ ] Verify actual authentication, cross-session persistence, transaction rollback and account-deletion races on disposable local accounts.
- [ ] User reviews the final integrated UI before publishing.

## Lesson search and social actions

2026-10-22: local feature checks; see [behavior/API/rollout notes](elearning-search-and-social.md).
Existing entries above are preserved. Local fixture checks do not establish production
readiness or replace the pending migration installation and real-database checks.

- [x] Search names and summaries with Arabic diacritic/tatweel/alif normalization; title matches rank first.
- [x] Published lessons only; canonical links and reader routes retain their existing destinations.
- [x] Twenty results per page; empty/no-results, pagination, native field clearing, retry and stale-request behavior checked.
- [x] Like/unlike requests are idempotent in service/API fixtures; account identity is server-derived.
- [x] CSRF, guest authentication boundaries, private response headers and sanitized unavailable-schema responses checked against actual handlers with substituted data.
- [x] Browser like/unlike state, clipboard success/failure, guest login prompt and saved-list refresh checked.
- [x] Retry reads cannot overwrite completed likes; regression checked before and after the queue fix.
- [x] Arabic RTL layouts at 390/768/1280px, both themes, search/saved text-control contrast and keyboard like activation checked locally.
- [x] Article toolbar components reused: circular icon buttons, article colors, centered inline list and floating red counter badges.
- [x] Full-width library-style search updates on typing without Search/Clear buttons or an artificial delay.
- [x] PHP syntax checks, lesson-routing/gamification service checks and the frontend build pass. Existing hymn test's LTR/RTL baseline mismatch is recorded separately in the feature notes.
- [x] Download points to the existing Books page on every reader lesson, independent of PDF attachment or JavaScript.
- [x] Local preview confirms article-style like/unlike and copy-success toasts; the account toast opens saved lessons, and the denied-clipboard fixture has no success state.
- [x] Local preview confirms the Books toast opens the existing books page; the direct anchor remains the no-Toastify fallback.
- [ ] After release, spot-check the new toasts on the production reader.
- [x] Shared article favorites, canonical redirects, progress and quiz code are outside the feature edits.
- [x] Separate `SQL_APPROVED` received; migration 016 proposed for manual review. No SQL executed.
- [ ] Maintainer confirms target schema, backup/restore, and installs reviewed migration 016 in a test database.
- [ ] Verify real concurrent likes, repeated unlikes, channel increments, saved ordering and publication races against that database.
- [ ] In staging, race account deletion with a validated in-flight like; no like remains for the deleted account, and other accounts remain unchanged.
- [ ] After authorized release, verify real public search, logged-in saved persistence and guest shares on the deployed reader/account pages.
