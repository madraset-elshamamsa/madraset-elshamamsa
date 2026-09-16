# eLearning Lesson Test Checklist

> Last updated: 2026-09-09 | Status: Active

## Summary

Use this checklist for every DOCX lesson batch. Attach or link the completed copy to the
batch review. A checked item means the underlying evidence was inspected, not merely that
a command completed successfully.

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
- [ ] Coptic passages and Coptic-only table cells render as one LTR isolate inside RTL content.
- [ ] FreeSerifAvvaShenouda is the default lesson font and Noto Sans Coptic remains selectable.
- [ ] Recognized legacy Al7an encoding converts to Unicode correctly.
- [ ] Unsupported legacy characters preserve the original text and activate the legacy-font fallback.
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

## Related Files

- [eLearning content pipeline](elearning-content-pipeline.md)
- [eLearning lesson pipeline skill](ai/skills/elearning-lesson-pipeline.md)
- [R2 migration operator skill](ai/skills/r2-migration-operator.md)
- [SQL change reviewer skill](ai/skills/sql-change-reviewer.md)
