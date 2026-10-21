# Phase 4: L2 Taqs classroom quiz pilot

> Last updated: 2026-10-21 (Africa/Cairo) | Status: Migration 015 verified in production; application release and classroom launch pending

## Scope and evidence

Pilot three reviewed quizzes from course **102** with primary 1 and 2 learners,
then collect coordinator/teacher feedback before expanding to five or the whole
course. Five short single-answer questions per lesson remain the agreed format.
These are learning and follow-up results, not formal annual grades.

The user subsequently selected **course-wide visibility of everyone who submits**.
The default teacher flow no longer needs a roster or learner account linking.
The [course-report extension](elearning-course-reports-plan.md) is implemented and
verified locally, but is not deployed. The user manually applied migration 015
after confirming backup on 2026-10-21. Production postflight confirms the expected
table, indexes, both foreign keys and CHECK constraint, zero course grants and
two attempts (also two before migration). See the linked implementation record
for evidence and remaining prerequisite limits. Application release and live
permission checks remain pending. Production findings below describe the
earlier class-report system and do not establish the extension is live. Existing
full-roster/year reports remain an optional separate mode; no attempts are migrated.

On 2026-10-20 the user approved the four-file documentation plan with
`PLAN_APPROVED SQL_APPROVED MIGRATION_APPROVED ARCHITECTURE_APPROVED`. This
iteration changes documentation only. No exact SQL operation, activation,
upload inventory, merge or deployment was included in that plan. Those actions
need their separately scoped review and approval; SQL is never auto-executed.

Evidence labels below distinguish source inspected in this chat, earlier chat
records, user reports, and live checks still required. A merged PR or passing
validator does not establish database readiness or educator acceptance.

| Area | Evidence as of 2026-10-20 | Status for the pilot |
| --- | --- | --- |
| Question inventory | Authoring worktree contains six structured quizzes / 30 questions and five review-table sets / 25 questions | 55 drafted questions across 11 public lessons; not 11 approved quizzes |
| Incense approval | User/coordinator acceptance dated 2026-10-17 covers five questions, keys, explanations and two image references/alternatives | Accepted by coordinator; no separate pilot-teacher review recorded |
| Validation | This chat reran the existing validator in memory: approved Incense subset passes against the lesson manifest and equals its private manifest; combined source rejects missing educator approval | Verified locally; pending quizzes remain blocked |
| Earlier content verification | Authoring chat records structural checks and 70 passing eLearning tests, with two optional book checks skipped | Historical evidence; suite not rerun by this documentation task |
| Incense tab/content release | “L2 Taqs quizzes for course 102” records website PR #154 and content PR #37 merged/deployed on 2026-10-20, with 27 live checks | Reported release evidence; graded database publication explicitly unverified |
| Incense database handoff | Private manifest and inactive import artifacts exist; record includes a successful 5-question/10-option diagnostic ending in rollback | Durable import and activation unverified; do not rerun old artifacts blindly |
| Staff platform | Local history contains Phase 3 merge #137 and later staff fixes; current source has year → class → course setup | Source inspected; deployed authorization/roster/report flow needs live testing |
| Migration state | User reports completing Phase 3 SQL migration | Record as user-reported; actual prerequisites, target schema and production settings still need confirmation |

The separate authoring chat owns question work. Do not duplicate its source or
mark pending quizzes approved to obtain a green manifest. Its working files are:

- Content worktree: `C:/Users/Yoga/.codex/worktrees/course-102-quizzes/madraset-elshamamsa-content`.
- Private source: `content/elearning/taqs-primary-1-2/taqs-primary-1-2-core-quizzes.json`.
- Review evidence: `migration/elearning/course-102-quiz-review.md`.
- Ignored selection/manifest: `.generated/elearning/incense-approved-source.json`
  and `.generated/elearning/private-quizzes.json`.
- Ignored website handoff folder: `.worktrees/course-102-quiz-release/`.
  The latest recorded inactive-import artifact is
  `incense-phpmyadmin-inactive-import.sql`; its preparation is not proof of execution.

The content main checkout was behind this authoring worktree at inspection.
Five additional lessons (1027, 1028, 1035, 1036, 1037) have review-table questions
but unresolved canonical identity binding. They are outside this first cohort.
Lesson 1013 also has a structured pending draft, with historical metadata
reconciliation still open. Source hashes and old approval metadata must not be
silently rewritten during handoff.

## Proposed lesson selection and content gate

### Production guest smoke check — 2026-10-20

This chat inspected production in the in-app browser without a signed-in account.
No quiz attempt, roster change, permission change or SQL operation was performed.

| Check | Observed result | Limit |
| --- | --- | --- |
| Course 102 listing | All 11 expected lesson titles/reader IDs are listed, including 1020/1021/1029 | Public listing does not prove quiz publication |
| Incense `reader.php?id=1021#quiz` | Opens أمتحن; guest guidance asks the learner to sign in | Actual questions, activation and remaining allowance require a learner session |
| Incense login link | Opens login with redirect preserving lesson 1021 and `#quiz` | Successful login/return not yet tested |
| `/elearning/Staff/` as guest | Shows سجّل دخولك من جديد عشان تتابع الفصل after loading; no roster/report data visible | Does not establish teacher/class authorization or inspect API response contents |
| 1020 and 1029 reader navigation | Existing review/practice navigation loads; no أمتحن entry visible in the inspected guest view | Confirm signed-in graded-quiz discovery before launch; do not infer quiz inactivity solely from navigation |

Production sign-in was left ready for a designated test learner. Credentials must
be entered on the website, not in the pilot record or chat. Signed-in quiz
inspection, submission/history and coordinator/teacher report checks remain pending.

### Signed-in Edge inspection — 2026-10-20

The user directed this chat to the existing signed-in Edge session. That session
has coordinator access; it is not evidence of a separately scoped teacher account
or fresh test learner. Only existing data was inspected. No answers were selected,
no new attempt was submitted, and no roster or permissions were changed. This
supersedes the pending signed-in inspection/history state above for this account.

| Check | Observed result | Remaining limit |
| --- | --- | --- |
| Incense availability | أمتحن loads أراجع درس البخور, question 1 of 5, its image and two choices | Proves this session can retrieve the quiz; exact database hash/version still not independently reconciled |
| Lifetime allowance/history | Quiz shows one remaining of three and best 100%; personal history lists two recorded 100% attempts and one remaining | Final attempt deliberately left unused; no new-submission/recovery/cap test |
| Existing saved evidence | Expanding the earlier personal attempt loads five question explanations, selected answers and image alternatives | Observed saved-feedback display; no changed-definition or legacy fixture tested |
| Existing staff setup | Coordinator page loads year 2026–2027, class المستوى التاني, course طقس أولى وثانية ابتدائي; Cairo interval 2026-09-01 inclusive to 2027-07-01 exclusive | Existing candidate setup observed, not confirmation of classroom cohort or separate teacher grants |
| Existing class report | Incense is selectable; report loads one submitted entry, zero not-submitted and zero unlinked | Those other statuses have no fixture in this report; do not mark them tested |
| First-attempt question summary | Version 1 / one definition group / one student; all five questions show 1 correct of 1; unavailable evidence 0 | Summary denominator remains one despite the two personal attempts; mixed versions/year boundaries untested |

Do not publish account names, IDs or private attempt screenshots in shared docs.
The signed-in inspection establishes working quiz/history/coordinator-report reads
for this existing session, not all prerequisite migrations, ordinary-teacher
authorization, or a completed classroom pilot.

Follow-up read-only checks on 2026-10-20 found no visible graded-quiz/أمتحن entry
in the signed-in 1020 or 1029 reader views. The existing class quiz selector lists
Incense only. The authoring source still marks both additional quizzes pending;
the separate authoring chat contains no newer lesson-specific approval.

Expanding coordinator teacher permissions shows two existing teacher accounts
and two allowed class assignments for the current class/year. No permission was
saved or changed. This confirms visible configured grants, not the identity of
the pilot teacher or enforcement in that teacher's own session. Private account
IDs are deliberately omitted from this record.

### Human intervention needed to continue the pilot

1. Educator/coordinator reviews the existing authoring packet's **Iconostasis
   (1020): proposed wording and keys**, **Church Reading Books (1029): proposed
   wording and keys**, and **Books media and alternatives**. Explicitly accept
   the five questions/options/keys/explanations per lesson, Iconostasis's
   text-recall tradeoff and Books' two images/alternatives, or supply corrections.
   Keep that acceptance in the authoring workflow; a general implementation
   keyword does not supply educator review.
2. Identify which existing teacher is the pilot teacher and make a teacher-only
   session available for assigned-course/report checks after the approved release.
   Confirm cohort size, session and feedback dates. Class/year setup is optional
   when using the new all-time course report; existing class grants do not imply
   permission to view every course submitter.
3. Provide a designated learner session for any new-submission rehearsal. The
   existing coordinator account has one lifetime attempt remaining, deliberately
   preserved. Do not use it for further diagnostic submissions by assumption.
4. After content acceptance, review an exact private handoff/activation and any
   reader-navigation release scope for the selected lessons. These artifacts and
   operations are not authorized merely by completing this documentation.

5. Course-report implementation/architecture and subsequent SQL preparation are
   approved. Migration 015 was manually applied and its production postflight
   verified on 2026-10-21. Check remaining prerequisite contracts and review the
   exact application release inventory. Release, live course grants and activation
   remain separately scoped actions.

Until these inputs arrive, the production read checks and preparation are complete
for the available session; classroom execution, new submission testing and feedback
collection remain pending. No invented participants, reviews or test results are
used to close those gates.

| Reader ID / lesson | Why selected | Required review before launch |
| --- | --- | --- |
| 1021 — البخور | Accepted calibration sample; five questions, ten options, two images; connects observation to prayer | Pilot teacher checks age suitability and image/alternative use; maintainer confirms actual published definition |
| 1020 — حامل الأيقونات | Familiar recognition/location/meaning; five questions, eleven options | Explicit educator approval of all prompts, options, keys, explanations and coverage |
| 1029 — كتب القراءات الكنسية | Practical book/use pairing; five questions, fifteen options, two existing images | Explicit educator approval, including distinction between readings/prayers, alternatives and phone loading |

Optional fourth/fifth lessons are **1005 — ليه الصليب؟** and
**1012 — الاستعداد لحضور القداس**, each with five pending structured questions.
Do not add them until the first three are reviewed and the rehearsal succeeds.

The existing أراجع and أجرّب activities inform concrete wording and observation.
Their immediate practice feedback and unlimited retries remain separate from
graded submissions. Book/use images illustrate actions, not uniquely identifiable
book covers. Books' two recorded quiz images total about 3 MB; inspect real phone
loading before acceptance.

None of the six structured quizzes contains audio. On 2026-10-20 the coordinator
explicitly selected **text and pictures for the first cohort; audio deferred**.
This is a scoped exception to the product plan's picture/audio pilot coverage,
not an audio acceptance result. Audio is not a launch blocker for this cohort;
any later audio item requires separately reviewed recording/content/alternatives.
Do not mark audio acceptance passed when absent.

The coordinator selected **production** for the classroom rehearsal on the same
date. This selects the environment; it does not activate quizzes or authorize
SQL, deployment, intentional wrong links, cap-exhaustion tests or grant revocation.
Use designated accounts for the production smoke test. Keep disruptive/security
fixtures in staging; if unavailable, record them as not tested and assess that
remaining gap explicitly before launch.

Record content acceptance by lesson and version, reviewer/role, Cairo date,
question/media scope and requested corrections in the authoring review record.
The existing coordinator acceptance of Incense does not approve other lessons.

## Launch gates and human inputs

Complete this register privately where identifying details are needed. Keep
account IDs, roster names and screenshots of children out of public PRs.

| Required input | Owner | Current state |
| --- | --- | --- |
| Pilot teacher and coordinator; stable account IDs | Coordinator | Pending |
| Cohort size, session and feedback dates; optional class/year | Coordinator and teacher | Pending; no class required for the new all-time course view |
| Target URL/environment and exact deployed release | Maintainer | Production selected by coordinator on 2026-10-20; exact URL/release pending confirmation |
| Inclusive start / exclusive end dates in Africa/Cairo | Coordinator | Required only when a year filter or optional class view is used |
| Three lesson-specific educator reviews and media decision | Educator and coordinator | Incense coordinator acceptance only; other reviews pending; text/images selected and audio deferred on 2026-10-20 |
| Target schema compatibility (003/005/013 report requirements, 009 gamification, 014 staff schema), legacy timestamp semantics and settings | Maintainer | Pending independent confirmation; do not assume or reapply migrations |
| Backup/restore readiness and exact current quiz rows/definitions/publication state | Maintainer | Pending |
| Coordinator identity and active teacher/course grants | Maintainer/coordinator | Existing coordinator verified; new course grants not installed or issued |
| Recorded rehearsal and decision to start the class | Coordinator and teacher | Pending |

SQL review/preparation requires an exact scope under `SQL_APPROVED`; execution
remains human-only. Any import must account for existing/partial rows and preserve
attempts. Activation needs a separately reviewed exact quiz/version scope.
Any upload needs an exact no-delete inventory and `MIGRATION_APPROVED` at its
publication gate. Merge/deploy need explicit release authorization; main merges
can trigger production deployment. Structural changes require their own
`ARCHITECTURE_APPROVED` plan. No such action is performed by this runbook.

## Short coordinator/teacher runbook

This course-wide procedure applies **after** the separately authorized storage and
application release. Until then, production only has the earlier class workflow.
Application code ships through a PR to `main` and the existing CD workflow,
not a manual PHP upload. Migration 015 is already applied; CD must not rerun it.

1. **Prepare.** Complete the gates above. Use the current deployed release and
   designated test accounts for rehearsal; earlier attempts count toward the cap.
   Do not spend children's attempts on diagnostics.
2. **Authorize the course.** As coordinator, open `/elearning/Staff/`. In teacher
   permissions, select the reviewed teacher account and grant access to course
   **102** through **صلاحيات تقارير المناهج**. Existing class access is separate.
   Confirm the teacher's own session can access that course. The coordinator can
   choose **عرض واجهة المدرّس بحسابي الحالي** for presentation, without impersonation.
3. **Choose the quiz.** Use **تقارير اختبارات المنهج → المنهج → الدرس والاختبار**.
   Leave **كل الوقت** selected, or choose a reviewed academic-year filter. Signed-in
   submitters appear automatically with their account name/ID; no learner linking
   is needed. The report cannot identify absent/non-submitting classroom children.
   Use **الفصل وقائمة الطلاب** only when a full roster is specifically needed;
   its manual stable-ID links and year/class setup retain their original behavior.
4. **Rehearse.** Complete the learner and teacher checks below. In staging use
   A with two known submissions (40%, then 80%) and B without a submission.
   A appears automatically and contributes only the 40% first attempt to the
   question summary; B is absent from the course report. Test full-roster statuses
   and corrected links only in the optional class workflow.
5. **Run the cohort.** Teacher explains that quizzes are optional, untimed and
   allow three lifetime submissions per account/quiz; adult help is acceptable.
   Each child uses their own account, including siblings sharing a phone.
   Teacher shares lesson links manually through the usual class channel; the
   website sends no assignments or reminders. Start with 1021, then 1020/1029
   once rehearsal and content gates pass. Only Incense's `#quiz` tab/deep-link
   behavior has recorded release evidence; confirm navigation for each lesson.
6. **Follow up.** Select course/quiz/period, inspect submitter results, saved attempt
   detail and first-attempt summary. Use the teacher's separate attendance knowledge
   for follow-up with children who never submitted. Collect the form below through
   the coordinator. Review the
   cohort before adding lessons or expanding to the whole course.

## Practical learner acceptance

Record each result as **pass / fail / not tested**, with tester, Cairo date,
environment/release, lesson/version, device/browser and private evidence reference.
Unchecked cases are pending, not failures or passes inferred from earlier tests.

- [ ] Login returns to the intended lesson/quiz. Five questions appear one at a
  time; previous/next/review preserve choices; incomplete answers cannot submit.
- [ ] A child can read prompts, choose and review on their usual phone (include
  about 360px width). Arabic RTL, MDB controls, both themes, focus and touch
  targets work without horizontal page scrolling. Record assistance needed.
- [ ] Images and alternatives support understanding; missing media gives readable
  feedback. If audio is included, verify labelled explicit playback, no autoplay,
  browser decoding and human listening/content acceptance. Otherwise mark audio
  not tested/deferred and reference the coordinator's scope decision.
- [ ] Successful submission shows the expected score/explanations and accurate
  remaining allowance. Personal history preserves each recorded attempt and
  first/best results, including after refresh.
- [ ] On designated test accounts, lost-response retry/refresh replays the same
  recorded submission once. Shared-phone logout/account switching neither reveals
  nor submits another child's answers. Use the full Phase 2 checklist for details.
- [ ] A designated account's third submission leaves zero remaining; a fourth is
  rejected. Relinking or changing year does not replenish attempts. Never reset,
  delete or move attempts to repeat this check.
- [ ] Quiz actions never complete the lesson or gate the next lesson. Explicit
  lesson completion works separately. Learning-day reconciliation counts the
  Cairo date once across quizzes and lesson activity.

## Practical teacher acceptance

For the course-wide flow after release:

- [ ] Actual teacher sees only granted courses; ordinary learners cannot read
  course results. Grant/role revocation denies fresh requests. Coordinator preview
  labels the real role and grants no new authority. Nested foreign IDs are denied.
- [ ] An unlinked account's first submission appears without a roster entry.
  A non-submitting account does not appear. Totals count distinct submitters and
  scoped attempts; first/best, lifetime remaining and saved detail agree.
- [ ] All-time is default. Optional year boundaries filter results without resetting
  the lifetime cap. First-attempt summary counts each submitting account once per
  scope and preserves saved definition groups, missing-evidence and retraction rules.
- [ ] Paging, rapid course/quiz/year changes and year selection during slow quiz-list
  loading work; stale private data never returns beneath a new scope. Phone cards,
  keyboard/focus, both themes and readable unavailable/empty/retry states work.

The following checks apply to the retained **optional class/roster flow**. They are
not launch prerequisites for a course-only cohort; record them separately rather
than treating absent non-submitter/unlinked rows in a course report as a defect.

- [ ] Teacher sees only assigned classes; ordinary learners see no private staff
  data. In staging, altered foreign class/roster/attempt IDs are denied; fresh
  requests fail after class-access or role revocation. Restore only intended grants.
- [ ] Full roster shows **سلّم**, **لم يسلّم**, **الحساب غير مرتبط**, with matching
  totals. No submission is a blank score, not a zero; an unlinked row is not proof
  of non-participation. Test pagination separately if more than 50 rows apply.
- [ ] Exact-ID confirmation works; nonexistent/duplicate links and stale edits
  fail clearly. Late linking includes the account's earlier in-year submissions.
- [ ] A's report first/best is 40%/80%, year attempts 2. Saved detail shows actual
  selected/correct answers and explanations, using stored evidence rather than
  reconstructing it from today's answer key.
- [ ] First-attempt summary counts A once using 40%; B/unlinked rows are excluded.
  Different saved definitions remain separate; unavailable legacy evidence is
  explicit. Mark unavailable fixtures not tested.
- [ ] In staging, changing A's roster link to C changes the report association;
  A's and C's personal attempts remain unchanged. Unlink/relink does not move
  attempts. Never perform intentional wrong links on the classroom roster.
- [ ] Year boundaries filter report scores/counts while lifetime used/remaining
  stays unchanged. New years have separate rosters/grants. Midnight, repeated
  Cairo hour, concurrency and audit rollback use staging fixtures, not altered
  production timestamps; follow the full Phase 3 checklist.
- [ ] Rapid year/class/quiz changes never display stale student data under a new
  scope. On a phone names, states, scores and saved details are readable; opening
  the dashboard in another tab does not invalidate a legitimate staff save.

See the [existing acceptance checklist](elearning-test-checklist.md) for full
Phase 2/3 security, recovery, evidence and boundary checks. These practical checks
do not replace missing schema/concurrency testing with source inspection.

## Feedback form — one per observed session

Use anonymous participant codes in shareable summaries. Teacher/coordinator may
keep a separate private lookup; do not collect passwords or publish account IDs.
Ratings: **1 = very difficult/unhelpful; 5 = very easy/useful**; allow **not tried**.

| Field | Response |
| --- | --- |
| Cairo date; learner/teacher/coordinator role; anonymous code | |
| Lesson ID, quiz version and question ID/number where relevant | |
| Device/browser; connection; adult assistance needed | |
| Question clarity (1–5): what word, choice, image or explanation confused the child? | |
| Phone usability (1–5): where did reading, playback, selection, review or submission become difficult? | |
| Setup effort: time to grant teacher/course access; any learner setup difficulty. Optional roster mode: minutes per link, source of IDs and corrections. Mark linking not needed for course-only reports. | |
| Report usefulness (1–5): could the teacher distinguish unlinked/non-submitting children and choose follow-up teaching? | |
| Attempts: used/remaining understood? Was the three-attempt cap an obstacle? | |
| Observed result: completed / stopped / needed help; approximate minutes | |
| One change needed before expansion; optional private evidence reference | |

Coordinator closes the pilot with counts invited/participated/completed, clarity
issues by question, phone failures, teacher/course setup time (and linking time/
correction count only if optional roster mode was used),
teacher usefulness ratings and actionable follow-up. Report denominators and
missing feedback explicitly; participation is not independent mastery.

## Stop, review and expansion decision

Pause classroom use if identity/authorization is wrong, attempts duplicate or
disappear, grading is wrong, saved evidence is inconsistent, or ordinary phones
cannot complete the flow. Record the failure privately and escalate a scoped fix;
do not repair by editing attempt ownership, resetting the cap or rewriting evidence.
Any retraction/activation or deployment action needs its exact approval.

Before expansion require educator acceptance for every selected quiz, completed
launch gates, no unresolved identity/security/grading/evidence blockers, and a
teacher/coordinator review of usability, linking effort and report usefulness.
Record deferred cases and scope exceptions, feedback changes, owner/date and the
explicit decision: **repeat the small pilot / expand to five / plan whole course**.
Classroom execution and feedback are pending until humans provide actual results.

## Related guidance

- [Product plan](../content/elearning-platform/P1-Lesson%20Quizzes%20and%20Class%20Follow-up.md)
- [Phase 3 contracts and rollout](elearning-phase3-rosters-and-reports.md)
- [Lesson pipeline](elearning-content-pipeline.md)
- [Lesson-pipeline skill and approval boundaries](ai/skills/elearning-lesson-pipeline.md)
- [Repository approval policy](../../AGENTS.md)
