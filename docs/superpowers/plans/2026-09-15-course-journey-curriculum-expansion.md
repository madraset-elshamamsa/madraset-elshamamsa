# Coptic Course Journey Curriculum Expansion Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Base the Coptic primary 1–2 journey on all four units in the current curriculum and keep additional published lessons ordered without overlapping landmarks.

**Architecture:** The PHP registry records the four canonical curriculum units and visual placements. The shared template matches published lesson rows by slug or title and emits links only for those rows. The illustrated desktop map is used for up to four stops; larger sets use an ordered extended path on desktop and the existing vertical journey on mobile.

**Tech Stack:** PHP, scoped CSS, vanilla JavaScript, WebP artwork, Node contract tests, Playwright visual tests, Vite build.

**Source:** `manhag/L2-Primary-1&2_v3.pdf`, Coptic contents and pages 26–48. The units are `ليه أتعلم قبطي؟`, `الحروف`, `كلمات للمحادثة`, and `الأرقام`. The PDF contains other subjects, but Taqs and Alhan course journeys remain separate future work.

---

### Task 1: Curriculum contract and route behavior

**Files:**
- Edit: `madraset-elshamamsa.com/tests/elearning-journey.test.mjs`
- Edit: `madraset-elshamamsa.com/elearning/journeys/course-journeys.php`
- Edit: `madraset-elshamamsa.com/elearning/_templates/course.php`

- [ ] Add a failing test requiring four ordered curriculum units, title/slug matching, four distinct placements, no coordinate modulo, and a long-course mode.
- [ ] Run `node --test tests/elearning-journey.test.mjs` and confirm the curriculum test fails for missing units.
- [x] Record all four units in the registry with lesson art and distinct route points; match only published lesson rows in the template.
- [x] Re-run the focused test and confirm the curriculum contract passes.

### Task 2: Scalable journey layout

**Files:**
- Edit: `madraset-elshamamsa.com/tests/visual/elearning-journey.spec.mjs`
- Edit: `madraset-elshamamsa.com/elearning/css/elearning-journey.css`
- Edit: `madraset-elshamamsa.com/elearning/js/elearning-journey.js`

- [ ] Add a failing browser test with six ordered, enabled lesson links and assert that their visible rectangles do not overlap at desktop and mobile widths.
- [ ] Run `npx playwright test tests/visual/elearning-journey.spec.mjs --workers=1` and confirm the six-stop test fails for the current repeated-position layout.
- [x] Add an `is-long` layout in CSS and make route drawing skip the illustrated SVG in extended mode; retain every link and the list fallback.
- [x] Re-run browser tests, including day/night desktop/mobile snapshots.

### Task 3: Four-unit production artwork

**Files:**
- Add: `madraset-elshamamsa.com/elearning/assets/journeys/coptic-primary-1-2/world-day-v2.webp`
- Add: `madraset-elshamamsa.com/elearning/assets/journeys/coptic-primary-1-2/world-night-v2.webp`
- Add: `madraset-elshamamsa.com/elearning/assets/journeys/coptic-primary-1-2/landmark-why-coptic.webp`
- Add: `madraset-elshamamsa.com/elearning/assets/journeys/coptic-primary-1-2/landmark-numbers.webp`
- Edit: `madraset-elshamamsa.com/elearning/journeys/course-journeys.php`
- Edit: `madraset-elshamamsa.com/tests/elearning-journey.test.mjs`

- [x] Generate two additional transparent landmarks, one for the purpose of learning Coptic and one for numbers.
- [x] Expand the current daylight scene to four clear lesson areas along a lower-right-to-upper-left route without replacing the original assets.
- [x] Derive a moonlit variant from that exact new composition.
- [x] Convert to WebP, inspect transparency/dimensions, and point the registry at the new world pair.
- [x] Extend the asset contract test and re-run it.

### Task 4: Documentation and verification

**Files:**
- Edit: `docs/superpowers/specs/2026-09-13-course-journey-design.md`
- Edit: `docs/superpowers/plans/2026-09-15-course-journey-curriculum-expansion.md`

- [x] Document the four-unit endpoint, publication-only link rule, and extended-path behavior.
- [ ] Run PHP lint on the changed PHP files if PHP/Docker is available; otherwise report the environment limit.
- [ ] Run focused Node and Playwright tests, existing e-learning tests, `npm run build`, JavaScript syntax check, and `git diff --check`.
- [x] Inspect daylight and moonlit screenshots at desktop/mobile widths and note any cultural-art review requirement.

**Risk:** Exact future database slugs for the introductory and numbers units are not yet confirmed. Match reviewed titles as a fallback, and leave unmatched published lessons on the generic landmark rather than hiding them. This plan changes no SQL, content publishing, R2 object, or lesson API.

## Execution Record — 2026-09-16

Final Playwright journey run: all 13 checks passed, including four-unit day/night desktop/mobile views and six-stop extended paths. `git diff --check` passed after documentation updates.

Curriculum contract tests were observed failing before registry/template implementation, then passing. The six-stop regression was observed failing on desktop before the extended-path CSS, then passing on desktop and mobile. Added authenticated progress, API-failure/list fallback, and returning zero-volume/unavailable-Web-Audio browser checks. Journey CSS/JS cache versions are now 2.

Focused Node contracts: 7 passed. Existing e-learning suite: 28 of 30 passed; unchanged failures are the missing `.worktrees/content-conversation/public/elearning/elearning-content.css` fixture and an assertion expecting reader JavaScript version 5 where the existing reader uses version 6. Vite build and JavaScript syntax check passed. PHP lint could not run: PHP is not installed and Docker Desktop's daemon is unavailable. No deployment, publication, database operation, or commit was performed.
