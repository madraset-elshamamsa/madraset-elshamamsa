# eLearning Content Pipeline

> Last updated: 2026-10-11 | Status: Active

## Summary

The curriculum pipeline converts canonical Word books into review evidence, approved MDX, and inert RTL HTML fragments. The PHP lesson reader continues to resolve lessons through the LMS database and fetches trusted fragments from the content CDN.

No production database write or R2 upload is part of the pilot implementation itself.

## Repository Responsibilities

The `madraset-elshamamsa-content` repository owns extraction, human review records, MDX promotion, static rendering, manifests, and isolated R2 publish sets. This website repository owns the PHP reader and the review-only database migration artifact.

The content pipeline commands are:

```text
npm run extract:elearning -- --source-dir <manhag> --books <list>
npm run promote:elearning -- --lesson <slug>
npm run promote:elearning -- --lesson <approved-slug> --replace-approved
npm run validate:elearning
npm run manifest:elearning
npm run sql:elearning -- --output <migration.sql>
npm run publish-r2:elearning -- --source out/elearning --prefix content/elearning
npm run test:elearning
```

Extraction evidence remains under ignored `.generated/elearning/`. Only human-approved lessons are promoted under `content/elearning/<courseKey>/<slug>.mdx`.

Promotion refuses to overwrite an existing lesson by default. `--replace-approved` is the explicit regeneration path for a slug already present in the approved review record; it does not bypass the source-page, asset, retention, or Coptic approvals.

## Graded quiz publication boundary (Phase 1)

The [approved lesson quiz and class follow-up design](../content/elearning-platform/P1-Lesson%20Quizzes%20and%20Class%20Follow-up.md)
adds optional graded quizzes, starting with five-question L2 Taqs quizzes. Phase 1
validation, private handoff, and backend code are implemented locally; database
rollout and quiz publication remain separately gated.

The content repository owns reviewed structured quiz source alongside lessons:
stable identifiers, prompts, reviewed picture/audio references, answer keys, and
explanations. The website resolves lesson identities, stores private grading
definitions, grades submissions, and owns attempts/history. Run the content repo's
`npm run manifest:quizzes -- <quiz-source.json> <lesson-manifest.json>` to validate
educator-approved source against known lesson identities. It writes the ignored,
private `.generated/elearning/private-quizzes.json`, never a CDN/public artifact.
See the content repository's `content/README.md` for the field contract.

The website's [quiz handoff generator](../../scripts/elearning-quiz-handoff.php)
reads that manifest and emits private review-only SQL without credentials or a
database connection. It requires reviewed migration 013, inserts inactive quizzes
only, and never replaces existing definitions or executes/commits SQL. Conflicting
keys or an existing lesson quiz need human inspection rather than silent updates.

Validate one correct option per question, unique identifiers, five to ten questions,
lesson/media references, and age-appropriate explanations. Educators review book
coverage and media accessibility before a maintainer publishes the pilot. Keep
answer keys out of public HTML/CDN artifacts and learner API responses before
submission. Public images/audio use the existing approved asset workflow.

Graded quiz definitions, answer-key templates and the SQL proposals that insert
graded questions or answers live in the private
[elearning-private](https://github.com/madraset-elshamamsa/elearning-private)
repository, never in this one. This repository is public; the `private-data`
CI job fails a pull request that adds such a file. Pass the private file's path
to `scripts/elearning-quiz-handoff.php` explicitly.

Keep enough version evidence to explain historical attempts. A full authoring or
regrading editor is deferred. Ungraded interactive practice remains separate from
graded quizzes and official lesson completion. Content, SQL, architecture, and R2
approval gates continue to apply; this documentation changes none of the existing
lesson publishing commands or deployed lesson behavior. Keep private manifests and
SQL out of public build inputs and restrict their filesystem access; Windows needs
appropriate ACLs, not reliance on Unix file modes. The reader's media presentation
and active-learning-day integration remain Phase 2.

## Lesson Contract

Lesson frontmatter is schema version 1 and includes a globally unique `slug`, a subject-grade `courseKey`, Arabic section label, source book/page/hash evidence, references, draft state, and QA state. Production manifest and SQL generation accept only `draft: false` and `qaStatus: approved`.

Numeric database IDs are never stored in MDX. The static and database paths are derived as:

```text
MDX:          content/elearning/<courseKey>/<slug>.mdx
HTML output:  out/elearning/<courseKey>/<slug>.html
content_path: elearning/<courseKey>/<slug>.html
CDN fetch:    https://assets.madraset-elshamamsa.com/content/<content_path>
```

The first pilot defines these course keys:

- `taqs-primary-1-2`
- `taqs-e3dady`
- `coptic-primary-1-2`
- `al7an-e3dady`

When an approved curriculum lesson is identical to an existing hymn-library entry, its database `content_path` may use the typed source `al7an:<La7nID>`. The reader loads the published `Al7an` record, renders its language rows in a compact top-down lesson flow, and links to the canonical library page for audio and continued hymn study. The eLearning reader remains open so its sidebar, previous/next navigation, and completion tracking still work. No duplicate lesson fragment is built or published.

Absolute first-party HTTPS content paths remain supported for lessons whose intended delivery is a direct canonical-library page. Typed hymn sources are preferred when the curriculum requires the reader progress experience.

Each course resolves its school by the school `url`. The existing `el_courses.url` column is the durable `courseKey` mapping.

## CDN and Rendering

The reader loads:

```text
https://assets.madraset-elshamamsa.com/content/elearning/elearning-content.css
```

Published objects are isolated from article objects:

| Object | R2 key | Cache policy |
| --- | --- | --- |
| Lesson HTML | `content/elearning/<courseKey>/<slug>.html` | 5 minutes |
| Lesson CSS | `content/elearning/elearning-content.css` | 5 minutes |
| Approved media/fonts/licenses | `content/elearning/assets/<file>` | 1 year, immutable |

Media and font binaries remain hash-named. Required license files are published beside
them and receive the same immutable cache policy because the publisher classifies every
approved file under `assets/` as immutable.

The HTML fragments use stable `.el-content-*` classes, RTL markup, semantic tables, Unicode Coptic, and no executable scripts. OOXML `gridSpan` and vertical merge evidence is promoted to semantic `colSpan` and `rowSpan`. Valid six-digit Word run colors are retained as a small, accessible set of semantic Coptic tone classes; malformed, automatic, or theme-only values are ignored.

Coptic text remains Unicode and searchable in every display mode. The reader defaults to the unmodified, hash-named FreeSerifAvvaShenouda TTF and offers Noto Sans Coptic as a persistent alternative. The selector changes only the CSS font family. Al7an Coptic passages and Coptic-only table cells use RTL direction, left alignment and bidi isolation (approved 2026-10-14 following reader1103). Other subjects retain LTR isolates. Table geometry and stored Unicode order remain independent; combining marks such as U+0300 stay attached to their intended base character inside the surrounding RTL page.

Embedded hymn-library lessons normalize recognized Avva Shenouda keyboard encoding to Unicode Coptic at render time, so they use the same selected Unicode font with RTL Coptic direction and left alignment within the surrounding RTL lesson. A legacy backtick is held as a pending genkem marker and emitted as U+0300 immediately after the next converted Coptic base. If a source contains an unsupported character, the renderer preserves the original text and uses the legacy Avva Shenouda font instead of dropping or guessing content. The conversion mapping is adapted from `@stmarkus/coptic-font-unicode-converter` under its ISC license. Literal `<br>` variants in canonical Al7an text fields are source newlines, not letters or trusted HTML. The shared reader normalizes them before Coptic conversion and renders the resulting breaks in Coptic, pronunciation, Arabic, and alternate-language rows after escaping the remaining text. Other HTML-like source strings stay escaped.

Article and lesson upload/delete manifests are calculated independently. An eLearning deletion cannot delete an article object, and an article synchronization cannot delete an eLearning object.

The tested eLearning publisher is deliberately no-delete. Its default invocation prints
the exact upload plan. After separate `MIGRATION_APPROVED`, `--execute --yes` uploads
objects individually with `aws s3 cp`; it never calls `sync`, `rm`, `--delete`, or applies
deletion/tombstone lists. HTML and CSS receive five-minute caching, while every approved
file under `assets/` receives one-year immutable caching. See the R2 guidance
for the complete contract.

## Batch Workflow

Each batch uses isolated worktrees for the website and content repositories. Work is
split by file ownership, and shared review records, manifests, migrations, and pipeline
docs have a single editor.

1. Inventory canonical DOCX books and propose a balanced set of 5–10 lessons. Prefer at
   least two subjects and two grade bands, plus a mix of delivery/complexity, when the
   approved sources allow it. Record
   source book, pages, course key, slug, media/Coptic complexity, and canonical-library
   candidates.
2. Obtain content-selection approval, then extract into ignored evidence only.
3. Review source boundaries, deduplication/canonical delivery, retention, images and alt
   text, OOXML tables, and Coptic Unicode/font behavior. Stop at each applicable human,
   Coptic, and architecture decision.
4. Promote only explicit approvals, render, validate, test, and inspect output using the
   reusable [eLearning lesson checklist](elearning-test-checklist.md).
5. Generate the approved manifest. Obtain exact `SQL_APPROVED` before generating,
   reviewing, or proposing the inactive SQL handoff; never execute SQL.
6. Produce and review the exact no-delete R2 dry-run. Obtain exact
   `MIGRATION_APPROVED` immediately before any upload. Never delete or prune R2 objects.

Plan or architecture approval authorizes the agreed implementation scope, but it does
not waive later content, Coptic, SQL, or migration checkpoints.

Content, image, and Coptic decisions have no reserved keyword. Record the user's explicit
lesson/sample-scoped approval with its date in the content repository review decisions
and completed checklist. Use exact `ARCHITECTURE_APPROVED` for a new course/storage
contract or a change to canonical delivery behavior.

## QA States

`pending` means a lesson cannot be promoted or emitted to a database manifest. `approved` requires explicit source-page, deduplication, asset, and Coptic decisions. Included non-decorative images additionally require reviewed alt text.

The initial pilot excluded extracted images. Post-deployment review approved the Taqs lesson illustrations and the Coptic handwriting/context images. Instructional images carry reviewed alt text; redundant contextual illustrations are marked decorative.

## Database Handoff

[`006_elearning_curriculum_pilot.sql`](../../db_migrations/006_elearning_curriculum_pilot.sql) is generated from the approved manifest and is review-only. It:

- resolves schools and courses by `url`;
- uses `INSERT ... SELECT ... WHERE NOT EXISTS` without fixed IDs;
- derives `content_path` from `courseKey` and `slug`;
- inserts lessons with `to_publish = 0` and `publish_date = NULL`;
- contains read-only preflight and verification queries;
- contains rollback guidance only as comments.

The SQL is not executed by the content pipeline or this implementation.

## Interactive Letters release (lesson 1003)

> Last updated: 2026-09-08. Published to lesson 1003 with `MIGRATION_APPROVED` and explicit CDN upload approval.

The website prototype is `content/elearning/activities/letters.html`, with scoped
`elearning-letters.css` and `elearning-letters.js` under the site's eLearning folder.
The reader loads these assets only for `data-elearning-activity="letters"` and omits
the legacy outline for that activity. The grid supplies navigation instead.

The content repository holds the same fragment at `content/elearning/activities/letters.html`.
Its postprocessor applies this override **after** ordinary HTML extraction, at
`out/elearning/coptic-primary-1-2/coptic-primary-1-2-letters.html`. This preserves
the nested letter sections and leaves the approved MDX source unchanged. Updates
or removal of the override schedule an upload to the canonical lesson key;
removal restores the MDX output and never deletes the lesson.

Published website PR #89 and content PR #6 before uploading the single canonical R2 object. The live CDN SHA-256 is `93addcdf999c25927f7b709d6e734cd3a2ee41115b316dd86700163428cfec66` (229,715 bytes). Live mobile verification confirmed 32 entries, loaded images, optional tracing, visible book context, and a green checked tile after completing a tour. Both CDN and reader served fresh content; no cache purge was needed. Returning visitors may need a hard refresh of the reader (its browser cache lifetime is one hour).

Release order:

1. Commit the reviewed website/content changes separately, excluding unrelated work.
2. Deploy the reader, CSS and JS through the existing website release pipeline.
   Verify both static assets return 200 before switching the content.
3. Upload only the interactive fragment to bucket `site-assets`, key
   `content/elearning/coptic-primary-1-2/coptic-primary-1-2-letters.html`.
   The dry-run target inspection confirmed this key exists (47,707 bytes,
   ETag `42e01d57ab82cc07bb126c6a8973b5b8`, modified 2026-09-03).
   Use `text/html; charset=utf-8`; verify effective cache headers and purge only
   this CDN URL and the lesson URL if stale. No SQL or lesson-ID change is needed.
4. Verify `/elearning/Lessons/reader.php?id=1003`: 32 grid entries, word pictures,
   matching/counting, optional tracing, Back navigation, and reduced motion.

Rollback: restore the saved original CDN fragment first (SHA-256
`b0b9a1fd41661375ae309c8e957c60fe2464f454a38244bb9d15364b97044980`).
The reader assets can remain since their loading is conditional. Remove the
content-repository override and rebuild to make the rollback durable. The
original object's cache metadata was `public, max-age=300` and
`text/html; charset=utf-8`.

Validation: source comparison retained 181 text blocks, all 32 writing images,
and 29 word-picture placements. Browser tests cover all entries and tracing;
content tests verify complete override output and safe publish-set mapping.
The full content build compiled and typechecked, but its static export failed
on unrelated category-page timeouts (`الأسفار القانونية التانية`, after three
attempts). The targeted Letters postprocessor/publish tests pass. Use the
verified single-fragment release rather than running a whole-content sync.

## Reusable interactive-lesson guidance

[Coptic conversation](elearning-conversation-activity.md) was published to lesson 1010 on 2026-09-11 after explicit release authorization. It includes nine source-mapped phrases, accessible matching, everyday scenes, seven supplied recordings and the selected Saint George/Saint Mary images. Website PR #92 and content PR #7 preserve the implementation; the release uploaded only the canonical lesson and seven MP3 objects. The linked release record contains verification and rollback details.

Lessons learned from the Letters release and contrast follow-up (2026-09-08):

- Choose activities from the learning objective and approved source. Letter matching, word hunts, sequencing, and meaning discovery are options, not a mandatory slide template.
- Use hints, unlimited retries, encouraging Arabic, and an optional adult participation step. Optional canvas practice must not gate progress; geometric similarity is not handwriting mastery or stroke-order assessment.
- Distinguish activity exploration from official lesson completion and site points. Keep that distinction in state storage, UI wording, and integration tests.
- Keep source context visible beside its example. Preserve readable content without JavaScript, keyboard/touch access, Coptic direction and fonts, and reduced motion.
- Test the actual reader style stack. Global dark-theme rules can override descendant text even when the activity root sets its own color. Pair foreground and background colors for every state.
- Check all lesson entries, not only Alpha: body and large text contrast, normal/hover/focus/selected/completed/disabled states, tracing, mobile/desktop, and content fallback. Text targets are 4.5:1 normally and 3:1 for large text; essential visual controls and focus indicators need 3:1.

Candidate shared tokens for the next lesson (not yet a shared stylesheet/API):

| Role | Light | Dark |
| --- | --- | --- |
| Main surface / text | `#ffffff` / `#243a51` | `#1a1a1a` / `#e0e0e0` |
| Coptic accent / soft surface | `#880e4f` / `#f9edf3` | `#f48fb1` / `#392b34` |
| Secondary text | `#65535e` | `#d5c3cc` |
| Context surface | `#edf4fa` | `#243a51` |
| Success surface / text | `#d2efd9` / `#185b42` | `#193e2b` / `#b7f1ca` |
| Focus indicator | `#245c99` | `#9ec5ff` |
| Minimum touch target | 44px | 44px |

Keep subject accents configurable; Coptic burgundy should not become every subject's identity. Cairo for Arabic and the reader's Coptic font variable are existing conventions. Extract shared tokens when a second lesson validates the roles; keep content-specific stages and illustration choices local. Motion must respect reduced motion, and decorative sequences must stop rather than loop indefinitely.

### Incense interactive review — 2026-10-05

The approved Incense implementation retains the existing Primary 1–2 MDX and canonical path. See [the Incense review record](elearning-incense-activity.md). Four free stages, eight guided stops and five short visual MCQs use MDB and Conversation's immediate-feedback convention. The content repository owns the inert canonical fragment, retention ledger, pending media/narration reviews and guarded override; the website mirror is identical. Media belongs under website `cdn/`, and unbundled CSS/JS use the existing asset manifest. This is local review work only: no PR, production upload or publication is authorized. Website CD, exact media and isolated single-lesson HTML publication have separate reviewed migration checkpoints; never dispatch broad content synchronization.

## Related Files

- [`reader.php`](../../madraset-elshamamsa.com/elearning/Lessons/reader.php)
- [`006_elearning_curriculum_pilot.sql`](../../db_migrations/006_elearning_curriculum_pilot.sql)
- [`003_elearning_schema.sql`](../../db_migrations/003_elearning_schema.sql)
- [R2 migration operator guidance](ai/skills/r2-migration-operator.md)
- [SQL reviewer guidance](ai/skills/sql-change-reviewer.md)
- [eLearning lesson pipeline skill](ai/skills/elearning-lesson-pipeline.md)
- [eLearning lesson test checklist](elearning-test-checklist.md)

## Open Risks

- The migration remains inactive until a later, separately approved rollout.
- Content must reach R2 before any database rows are activated.
- Future included media requires explicit asset review and alt text before promotion.

## Interactive persistence and publication guard (2026-09-12)

Letters completed tours now use the stable local-storage key `el-letters-completed-v1`.
Only completed IDs persist across visits; navigation remains in `el-letters-session-v1`.
Existing session completions migrate, replay preserves checks, and other tabs merge
completed IDs. Storage failures fall back to usable in-memory activity state. This is
browser/device-local progress, shared by users of that browser, not official completion.

The content repository owns canonical interactive HTML alongside its reviewed MDX.
The website fragment is a preview mirror. Follow `INTERACTIVE-LESSONS.md` in the content
repository for source review, mirror refresh, and publication. Teaching changes require
review of both MDX and the interactive presentation; there is no automatic semantic merge.
The final output must exactly match the registered canonical activity. The content
publisher and workflow now verify this before allowing registered lesson uploads.
An intentional rollback must explicitly remove the registration as well as the override.

The live Letters activity was absent when investigated; both source fragments were
identical and the normal build already contained the override. The historical upload
that replaced it was not identified. The new guard prevents stale/base output from
passing the supported publishing paths; external tools that bypass them are not covered.


## Exact Coptic abbreviation and overline review

Legacy punctuation is source evidence, not a complete transcription rule. Never apply an overline to a whole Coptic word merely because an equals marker occurs somewhere in its legacy token. Inspect the original PDF/font and the exact affected letter range; compare Unicode code points and both reader fonts at mobile and desktop sizes. Converter success and span counts do not prove the glyphs or overline extent are correct.

For reader1112 / typed hymn20 (تين أويه إنسوك), the original L4 printed77 / PDF78 requires Ⲡ⳪ instead of the stray-punctuation display Ⲡ(_⳪. The bars belong only to ⲥⲗ in Ⲡⲓⲥ̅ⲗ̅, to ⲉⲑ in ⲡⲉⲉ̅ⲑ̅ⲩ, and to ⲅ in ⲡⲓⲅ̅. Preserve the initial letters and the final ⲩ without extra overlines. This dated user correction supersedes the earlier whole-token proposal for these exact hymn20 samples; retain that historical approval evidence.

Use an exact hymn/source-row guard for reviewed display transcriptions. Preserve stored canonical text, punctuation elsewhere, original source evidence, line breaks, direction and table geometry. Do not broaden the global converter or a generic abbreviation allowlist from one reviewed example. A changed canonical row must not silently inherit an old reviewed transcription. Record source hashes, expected glyphs and marks, untouched-hymn regressions and final live-reader evidence.


### Abbreviation resolution and deployment verification

Use the [source-scoped abbreviation procedure](ai/skills/elearning-lesson-pipeline.md#resolving-a-new-abbreviation-and-checking-its-release) and [local display verifier](../../scripts/verify-elearning-hymn-display.php). Capture the current canonical rows independently from the reader. Keep canonical storage and the global converter unchanged; inspect exact source-font mark extents and invisible artifacts, require a complete-row guard, and reject drift. Compare the actual public reader with --reader after an authorized release. A passing local preview does not establish deployment.
