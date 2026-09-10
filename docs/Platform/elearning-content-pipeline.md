# eLearning Content Pipeline

> Last updated: 2026-09-04 | Status: Active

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

Coptic text remains Unicode and searchable in every display mode. The reader defaults to the unmodified, hash-named FreeSerifAvvaShenouda TTF and offers Noto Sans Coptic as a persistent alternative. The selector changes only the CSS font family. Coptic passages and Coptic-only table cells form one LTR bidi isolate so combining marks such as U+0300 stay attached to their intended base character inside the surrounding RTL page.

Embedded hymn-library lessons normalize recognized Avva Shenouda keyboard encoding to Unicode Coptic at render time, so they use the same selected Unicode font while remaining LTR within the surrounding RTL lesson. A legacy backtick is held as a pending genkem marker and emitted as U+0300 immediately after the next converted Coptic base. If a source contains an unsupported character, the renderer preserves the original text and uses the legacy Avva Shenouda font instead of dropping or guessing content. The conversion mapping is adapted from `@stmarkus/coptic-font-unicode-converter` under its ISC license.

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
