# Course Journey Release Implementation Plan

> **For agentic workers:** Use superpowers:executing-plans to implement this approved plan task-by-task.

**Goal:** Release the approved Coptic journey to course 104 safely.

**Architecture:** Keep journey art at its existing same-origin URLs. Add a single pilot-folder WebP include before the generic media exclusions in site packaging. Preview the real shared PHP template against isolated fixtures; production data remains read-only and unchanged.

**Tech Stack:** PHP, Bash/rsync, Node, Playwright, GitHub Actions/SFTP.

**Approval:** User supplied `ARCHITECTURE_APPROVED`; confirmed course 104 slug and approved cultural artwork. Authorized scoped commit/review/deployment. No SQL, content publishing, R2 journey migration, or unrelated edits.

## Tasks

- [x] Add a failing packaging contract to `scripts/ci/test-deploy-workflow.mjs`; run it and observe failure.
- [x] Edit `scripts/ci/prepare-site-release.sh`: insert `--include '/elearning/assets/journeys/coptic-primary-1-2/*.webp'` before WebP exclusions. Preserve every other exclusion.
- [x] Verify packaging contract and real rsync fixture behavior if Bash/rsync is available.
- [x] Create isolated PHP preview fixtures under `madraset-elshamamsa.com/tests/helpers/`, exercising the actual template with published lesson fixtures and no production credentials.
- [x] Run PHP lint and render checks, journey Node/browser checks, build, deployment regression tests, and diff checks.
- [ ] Review release changes and packaged artwork coverage; exclude unrelated user plan from staging.
- [ ] Commit the journey and release-readiness files on `codex/course-journey`, push, and open the normal review path. Merge only when required checks permit and production approval is available.
- [ ] Monitor deployment; smoke-check course 104, art URLs, lesson links, progress/list/audio, day/night and mobile views.

## Risks / Stop Conditions

PHP/Docker, network/authentication, repository protection or production-environment approval may prevent release. Report those blockers rather than bypassing checks. Two existing e-learning failures (missing content-worktree fixture and stale reader-version assertion) are unrelated; do not alter them. Merging to main triggers production. Existing workflow performs its normal immutable Vite R2 uploads; no new R2 operation for journey art is introduced. No files deleted.

## Pre-release Evidence

Local PHP 8.3.30 was found in Laragon. Lint passed for the shared course template, registry, and guarded preview bootstrap. The real PHP template passed three browser tests: four-unit routing/art contract, six-stop mobile plus unconfigured course, and no-JavaScript fallback. All 16 journey browser checks and seven Node contracts passed; Vite build and JavaScript syntax check passed.

The incremental planner has an additional media filter, so the approved pilot-only WebP exception was mirrored in `prepare-site-delta.mjs`, with a regression in `test-prepare-site-delta.mjs`. All 11 deployment Node regressions passed. A new `test-prepare-site-release.sh` ran real rsync in Ubuntu: nine pilot WebPs included, unrelated WebP/PNG excluded. Reviewer verified no further SFTP artwork filter and noted production smoke requires explicit course/art checks.

Production currently exposes IDs 1003, 1010, and 1018. Main's newer Numbers changes were integrated without conflicts. The original branch contains an unrelated user Bible-pages commit; preserve that branch and release only the journey commit from clean `origin/main` on `codex/course-journey-release`. The unrelated untracked companion-plan file is excluded from staging.

Final review corrections were reproduced with failing browser tests and fixed: first-visit start refreshes the sound control's accessible state; reduced motion covers root pseudo-elements; the start panel stays in the viewport for long courses. All 18 journey/PHP browser checks passed afterward. The broader refreshed suite is not green: missing Numbers and conversation content-worktree CSS fixtures and the existing reader-version assertion remain. An Alpha timeout under concurrent load passed in isolation (3/3); these failures do not involve modified journey code.
