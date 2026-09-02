# Coptic Rendering Fidelity Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Correct Unicode Coptic genkem and bidi rendering, preserve reviewed DOCX table spans and colors, and add a persistent Unicode-safe Coptic font preference.

**Architecture:** The site repository owns the lesson-reader preference and the PHP Al7an conversion boundary. The content repository owns OOXML evidence, semantic MDX promotion, Unicode Coptic components, source-derived colors, and embeddable font assets. Canonical text remains Unicode in both font modes; no SQL or production R2 operation is part of implementation.

**Tech Stack:** PHP, browser JavaScript, CSS, React/MDX, Node.js, fast-xml-parser, JSZip, Next.js, Cloudflare R2 review-only publishing artifacts.

---

### Task 1: Establish isolated baselines

**Files:**
- Create: `docs/superpowers/plans/2026-08-28-coptic-rendering-fidelity.md`

- [x] Fetch both remotes and create `codex/coptic-rendering-fix-site` and `codex/coptic-rendering-fix-content` from `origin/main`.
- [x] Install locked dependencies in both worktrees.
- [x] Run the content tests without worker isolation: 44 tests pass; host PHP is unavailable and Docker is not running.

### Task 2: Preserve Al7an genkem markers

**Files:**
- Modify: `tests/elearning-hymn-content.php`
- Modify: `madraset-elshamamsa.com/elearning/legacy-coptic-converter.php`

- [x] Add failing PHP assertions proving a backtick becomes U+0300 on the next converted Coptic base, including multiple markers and an unmarked control word.
- [x] Run the focused test and confirm the current marker-discard behavior fails.
- [x] Add pending-genkem state to the PHP converter, matching the approved JavaScript converter.
- [x] Run focused tests and lint in the PHP Docker runtime.

### Task 3: Preserve table spans and source color evidence

**Files:**
- Modify: `tests/elearning/docx-fixture.mjs`
- Modify: `tests/elearning/ooxml.test.mjs`
- Modify: `tests/elearning/advanced-ooxml.test.mjs`
- Modify: `scripts/elearning/lib/ooxml.mjs`

- [x] Add failing fixtures/assertions for `w:gridSpan`, restarted/continued `w:vMerge`, and validated `w:color` values.
- [x] Parse column spans, resolve vertical merge continuations into row spans, and retain normalized six-digit source colors.
- [x] Verify focused parser tests, including automatic color and merge-continuation edge cases.

### Task 4: Render stable Coptic bidi boundaries, merged cells, and colors

**Files:**
- Modify: `tests/elearning/promotion.test.mjs`
- Modify: `tests/elearning/lesson-rendering.test.mjs`
- Modify: `scripts/elearning/lib/promotion.mjs`
- Modify: `scripts/elearning/promote.mjs`
- Modify: `src/components/elearning/LessonComponents.tsx`
- Modify: `public/elearning/elearning-content.css`

- [x] Add failing assertions for one contiguous Coptic isolate per passage, LTR Coptic-only cells, `rowSpan`/`colSpan`, and whitelisted color roles.
- [x] Group adjacent converted Coptic runs under one outer Unicode Coptic component while keeping nested formatting/color spans non-isolating.
- [x] Render semantic table spans and add Coptic-only cell metadata.
- [x] Add an explicit slug-scoped approved replacement mode; retain refusal to overwrite by default.
- [x] Verify focused promotion and rendering tests.

### Task 5: Add the Unicode-safe font preference

**Files:**
- Modify: `tests/elearning-hymn-content.php`
- Modify: `madraset-elshamamsa.com/elearning/Lessons/reader.php`
- Modify: `madraset-elshamamsa.com/elearning/js/elearning-reader.js`
- Modify: `madraset-elshamamsa.com/elearning/css/elearning-reader.css`
- Modify: `public/elearning/elearning-content.css`
- Create: `public/elearning/assets/<content-hashed-FreeSerifAvvaShenouda-font>.ttf`
- Create: `public/elearning/assets/LICENSE-FreeSerifAvvaShenouda.txt`

- [x] Verify the selected font metadata and Unicode coverage: FreeSerifAvvaShenouda includes U+2C80 and U+0300 and identifies the GNU GPL in its embedded metadata.
- [x] Preserve the downloaded TTF unmodified, record its license/contact attribution, and verify the copied file hash.
- [x] Add failing site contracts for an accessible font selector, FreeSerifAvvaShenouda default, Noto alternative, and local persistence.
- [x] Add an inline Coptic-only preference control and apply `data-el-coptic-font` to the reader root.
- [x] Use a shared CSS custom property for DOCX lessons and embedded Al7an; keep canonical text Unicode.
- [x] Test the native labeled control contract, RTL layout, 390 px mobile width, light/dark contrast, and no-JavaScript default behavior.

### Task 6: Regenerate only the three reviewed Coptic lessons

**Files:**
- Modify: `content/elearning/coptic-e3dady/coptic-e3dady-definite-indefinite-articles.mdx`
- Modify: `content/elearning/coptic-e3dady/coptic-e3dady-our-father.mdx`
- Modify: `content/elearning/coptic-primary-1-2/coptic-primary-1-2-conversation-words.mdx`

- [x] Re-extract from the canonical DOCX books and apply the existing reviewed decisions.
- [x] Replace only the three approved slugs through the explicit replacement path.
- [x] Confirm 100% source-retention thresholds, Unicode validity, merge counts, color roles, and combining-mark placement.

### Task 7: Documentation and complete verification

**Files:**
- Modify: `docs/Platform/elearning-content-pipeline.md`

- [x] Document the table-span, color, bidi-boundary, genkem, and font-preference contracts.
- [ ] Run all content tests, typecheck, validation, and production build. Tests, typecheck, validation, compile, and all eLearning pages pass; the full export remains blocked by pre-existing timeouts on unrelated Arabic category pages.
- [x] Run PHP tests/lint and the site Vite production build.
- [x] Inspect local rendered examples `ⲫ̀ⲓⲱⲧ` and `Ϧⲉⲛ`, merged tables, colors, and both font settings at mobile/desktop and light/dark sizes.
- [x] Review git diffs, run mojibake checks, and commit checkpointed changes separately in each repository.
- [x] Present artifacts for `CONTENT_REVIEW_APPROVED` and `COPTIC_REVIEW_APPROVED`; do not upload R2 or execute SQL.
