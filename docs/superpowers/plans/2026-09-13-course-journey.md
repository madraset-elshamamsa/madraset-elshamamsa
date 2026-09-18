# Course Journey Home Screen Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Ship a reusable immersive course journey, piloted for `coptic-primary-1-2`, without changing lesson routing, progress APIs, or the database.

**Architecture:** A PHP registry selects configured courses and emits sanitized journey data from the shared template. Scoped CSS/JavaScript progressively enhance the existing lesson list into responsive day/night route views with procedural audio and accessible controls.

**Tech Stack:** PHP 8, vanilla JavaScript, CSS, Web Audio API, Node test runner, existing MDB/Bootstrap site shell.

---

### Task 1: Contract tests and registry

**Files:**
- Create: `madraset-elshamamsa.com/tests/elearning-journey.test.mjs`
- Create: `madraset-elshamamsa.com/elearning/journeys/course-journeys.php`

- [ ] Write source-contract tests that require the pilot slug, day/night artwork, two tailored landmark slugs, generic fallback, no SQL dependency, and UTF-8 Arabic.
- [ ] Run `node --test tests/elearning-journey.test.mjs` and confirm it fails because the registry does not exist.
- [ ] Add a registry returning only trusted local asset paths, normalized route points, palette tokens, and soundscape parameters.
- [ ] Re-run the test and confirm the registry assertions pass.

### Task 2: Progressive-enhancement markup

**Files:**
- Modify: `madraset-elshamamsa.com/elearning/_templates/course.php`
- Test: `madraset-elshamamsa.com/tests/elearning-journey.test.mjs`

- [ ] Add failing assertions for conditional journey assets, compact toolbar, start panel, mute/volume controls, map region, semantic lesson links, list fallback, and `window.ElearningJourney`.
- [ ] Confirm the expected test failures.
- [ ] Extend the lesson query with `image_url` and `summary`, load the registry, render the journey only when enabled, and JSON-encode sanitized configuration plus ordered lessons.
- [ ] Keep the current page markup byte-for-behavior compatible for unconfigured courses.
- [ ] Re-run the focused tests.

### Task 3: Responsive journey presentation

**Files:**
- Create: `madraset-elshamamsa.com/elearning/css/elearning-journey.css`
- Test: `madraset-elshamamsa.com/tests/elearning-journey.test.mjs`

- [ ] Add failing assertions for RTL logical properties, desktop normalized positioning, mobile vertical reflow, day/night backgrounds, focus visibility, coarse-pointer targets, fallback visibility, and reduced motion.
- [ ] Confirm the expected failures.
- [ ] Implement scoped mobile-first styles using existing Cairo typography and school/Coptic tokens.
- [ ] Add desktop route positioning without custom scrollbars or hover-only information.
- [ ] Re-run the focused tests.

### Task 4: Progress, interaction, and procedural audio

**Files:**
- Create: `madraset-elshamamsa.com/elearning/js/elearning-journey.js`
- Test: `madraset-elshamamsa.com/tests/elearning-journey.test.mjs`

- [ ] Add failing assertions for existing API reuse, completed/in-progress/next state calculation, list toggling, persisted sound preferences, user-gesture audio start, visibility cleanup, and Web Audio fallback.
- [ ] Confirm the expected failures.
- [ ] Implement journey state hydration while leaving all lesson anchors enabled.
- [ ] Implement the first-visit start panel and an original low-volume breeze/bird/bell Web Audio graph with mute, volume, suspend, and cleanup behavior.
- [ ] Re-run the focused and existing e-learning tests.

### Task 5: Production artwork and preserved concepts

**Files:**
- Create: `madraset-elshamamsa.com/elearning/assets/journeys/coptic-primary-1-2/*`
- Create: `docs/Platform/design-assets/coptic-course-journey-directions.png`

- [ ] Preserve the approved three-direction concept sheet.
- [ ] Produce matching day/night monastery-garden backgrounds with clear route negative space and no raster text.
- [ ] Produce transparent letters, conversation, and generic manuscript-table landmarks.
- [ ] Optimize assets and verify their dimensions, formats, transparency, and local paths.

### Task 6: Verification and visual refinement

**Files:**
- Modify only files above when verification finds a defect.

- [ ] Run PHP lint on the template and registry.
- [ ] Run `node --test tests/elearning-journey.test.mjs` and all existing `tests/elearning-*.test.mjs` files.
- [ ] Run `npm run build`.
- [ ] Inspect authenticated/guest and configured/unconfigured behavior in the browser.
- [ ] Capture desktop and mobile screenshots in light, dark, and reduced-motion modes.
- [ ] Check console output, keyboard order, focus, 320px overflow, asset loading, and silent degradation when Web Audio is unavailable.
- [ ] Compare the live screen with the approved garden/village direction and correct material visual differences.
