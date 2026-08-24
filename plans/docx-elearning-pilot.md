# DOCX-to-eLearning Pilot Implementation Plan

## Summary

Build a reusable DOCX → staged JSON → reviewed MDX → static HTML/R2 → reviewed SQL pipeline. The first release migrates four representative lessons but performs no production database writes.

The existing LMS hierarchy remains unchanged. Each curriculum book maps to subject-and-grade courses under طقس، قبطي، or ألحان.

Implementation spans two repositories in separate worktrees:

- `madraset-elshamamsa-content`: extraction, MDX, rendering, validation, and R2 publishing.
- `MadrasetElShamamsa-2021`: lesson-reader integration, documentation, and review-only SQL.

## Interfaces and Data Contracts

### Lesson frontmatter

Add a validated `LessonFrontmatter` type with:

```yaml
schemaVersion: 1
title: "ليه الصليب؟"
slug: "taqs-primary-1-2-why-the-cross"
contentType: "lesson"
language: "ar"
school: "taqs"
courseKey: "taqs-primary-1-2"
sectionLabel: "المنهج"
gradeBand: "primary-1-2"
sortOrder: 1
summary: "..."
estimatedMinutes: 8
tags: ["الصليب", "طقس"]
source:
  book: "L2-Primary-1&2.docx"
  heading: "ليه الصليب؟"
  pages: [5, 6]
  sha256: "..."
references: []
draft: false
qaStatus: "approved"
```

Rules:

- `slug` is globally unique because `el_lessons.url` is globally unique.
- `courseKey` determines the output directory and target DB course.
- Production builds exclude `draft: true`.
- SQL generation accepts only `qaStatus: approved`.
- Numeric database IDs never appear in MDX.
- `content_path` is derived as `elearning/<courseKey>/<slug>.html`.

### Extraction commands

Add these content-repository commands:

```text
npm run extract:elearning -- --source-dir <manhag> --books <list>
npm run promote:elearning -- --lesson <slug>
npm run validate:elearning
npm run manifest:elearning
npm run sql:elearning -- --output <migration.sql>
npm run test:elearning
```

Extraction writes only to ignored `.generated/elearning/`. Promotion copies a reviewed lesson and hash-named assets into tracked content directories and refuses to overwrite existing MDX.

## Implementation Changes

### 1. DOCX extraction and normalization

In the content repository:

- Add pinned dependencies `jszip`, `fast-xml-parser`, and [`@stmarkus/coptic-font-unicode-converter@2.0.0`](https://www.npmjs.com/package/%40stmarkus/coptic-font-unicode-converter).
- Parse OOXML directly with order preservation; do not use generic DOCX-to-Markdown conversion.
- Resolve styles, headings, tables, text boxes, hyperlinks, images, font runs, page breaks, and relationships.
- Split lessons at `Heading 2` and retain the active `Heading 1` subject.
- Select `mc:Choice` and ignore duplicate `mc:Fallback` content; collapse only identical consecutive blocks and record every removal.
- Preserve external links; discard internal TOC/bookmark links from published MDX.
- Hash extracted media with SHA-256. Reuse identical binaries and never silently discard repeated images.
- Store full extraction evidence, original legacy-font text, warnings, text-coverage metrics, and asset references in `.generated/elearning/`.
- Track human decisions in `migration/elearning/review-decisions.json`: lesson inclusion, source pages, asset inclusion/alt text, deduplication approvals, and Coptic overrides.

### 2. Coptic and semantic MDX generation

- Convert `Avva_Shenouda` runs using `AVVA_SHENOUDA` with `COMBINE_WITH_CHAR_AFTER`.
- Retain original encoded runs in extraction evidence but publish Unicode Coptic only.
- Block promotion when conversion leaves unexplained legacy characters or lacks reviewer approval.
- Vendor Noto Sans Coptic WOFF2 plus its OFL license and use it for `.el-coptic`.
- Generate conservative MDX using:
  - `LearningObjectives`
  - `Question`
  - `Callout`
  - `Figure`
  - `CopticText`
  - `HymnTable`
  - `ExternalResource`
- Do not invent summaries, alt text, theological interpretations, or lesson structure. Uncertain classifications remain warnings for editorial correction.
- Require alt text for every non-decorative promoted image.

### 3. Pilot content

Promote and manually review these four lessons:

1. `L2-Primary-1&2.docx` → طقس → `ليه الصليب؟`
2. `L5-E3dady.docx` → طقس → `طقس تسبحة نصف الليل`
3. `L2-Primary-1&2.docx` → قبطي → `الحروف`
4. `L5-E3dady.docx` → ألحان → `أجيوس الحزايني`

Create four course definitions:

- `taqs-primary-1-2`
- `taqs-e3dady`
- `coptic-primary-1-2`
- `al7an-e3dady`

Use Arabic display names, `level = NULL`, `sections = ["المنهج"]`, and original book order. Treat the five `L*.docx` books as canonical; exclude `طقس أولى و تانية.docx` and `أسبوع الآلام.docx` from the pilot.

### 4. Static lesson rendering and R2 publishing

- Add `content/elearning/<courseKey>/<slug>.mdx`.
- Add a parallel lesson loader and `/elearning/[...slug]` static-export route without refactoring the existing blog loader.
- Render MDX components as static semantic HTML with RTL markup and stable `.el-content-*` classes.
- Extend the fragment post-processor to emit lesson fragments under `out/elearning/`.
- Publish:
  - HTML → `content/elearning/<courseKey>/<slug>.html`
  - hashed media/fonts → `content/elearning/assets/`
  - CSS → `content/elearning/elearning-content.css`
- Use five-minute caching for HTML/CSS and one-year immutable caching for hashed assets.
- Extract publish-set calculation into a tested script so article and eLearning uploads/deletions cannot affect each other.
- Preserve the existing `content/articles` deployment behavior unchanged.

### 5. LMS integration and SQL handoff

In the website repository:

- Load `https://assets.madraset-elshamamsa.com/content/elearning/elearning-content.css` from the lesson reader.
- Keep the existing `content_path` fetch contract and trusted-fragment rendering.
- Document the new frontmatter, CDN paths, QA states, and subject-grade course model.
- Generate `db_migrations/006_elearning_curriculum_pilot.sql` containing only idempotent `INSERT ... SELECT ... WHERE NOT EXISTS` statements:
  - Resolve schools by `url` (`taqs`, `coptic`, `al7an`).
  - Resolve courses by `courseKey`.
  - Avoid fixed numeric IDs.
  - Insert lessons with `to_publish = 0` and `publish_date = NULL`.
- Include preflight `SELECT` statements and commented rollback guidance.
- Do not execute the SQL or expose pilot courses in production during this milestone.

## Test and Acceptance Plan

- Unit-test OOXML ordering, heading splits, text boxes, tables, hyperlinks, `AlternateContent`, duplicate suppression, media hashes, and warnings using synthetic DOCX fixtures.
- Assert canonical extraction discovers 30 lessons in L2 and 37 in L5.
- Verify each pilot lesson retains at least 98% of normalized non-decorative source text after approved deduplication.
- Verify external-link counts and targets match the source lesson.
- Verify every published asset exists, is hash-named, and has approved alt text.
- Verify all Coptic output is Unicode and converter fixtures match visually reviewed source samples.
- Reject mojibake markers, unresolved legacy-font runs, duplicate slugs, missing course keys, drafts, or non-approved lessons during manifest/SQL generation.
- Run `npm run test:elearning`, `npm run typecheck`, and `npm run build`.
- Assert exactly four pilot HTML fragments are produced with RTL direction, semantic components, working asset URLs, and no embedded executable scripts.
- Test publish-set behavior for article-only, lesson-only, asset-only, rename, deletion, and shared-renderer changes.
- PHP-lint the lesson reader and run the website asset build.
- Visually compare all four generated lessons with their PDF pages at desktop and mobile widths.
- Review the SQL under `sql-change-reviewer`; all statements must remain non-destructive and no SQL is executed.

## Rollout and Assumptions

- Merge the content-repository work first so CSS, HTML, and assets reach R2 before the reader references them.
- Merge the reader integration and review-only migration second.
- Production database state remains unchanged; the SQL file is an artifact for the later full-course release.
- Human editorial/theological review and a Coptic-literate reviewer are mandatory before `qaStatus: approved`.
- The sibling content repository must be added as a writable workspace during implementation.
- Existing dirty changes in the website repository are unrelated and must be preserved; implementation uses isolated worktrees.
- The next milestone uses the same pipeline to complete all three Primary 1&2 courses before any production DB activation.
