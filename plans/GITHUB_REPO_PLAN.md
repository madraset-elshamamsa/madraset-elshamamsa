# Phased Plan: Put The Repo On GitHub Safely

## Summary

Use a **private GitHub repo**, switch the default branch to **`main`**, and get the repository pushed quickly **without enabling automatic deployment yet**. The first milestone is source control + safe collaboration. Deployment, CI hardening, R2 automation, and static analysis should come later as PRs.

Critical blocker before first push: `cdn/scripts/upload_to_r2.py` and `cdn/scripts/download_from_r2.py` currently contain hardcoded Cloudflare R2 credentials. Those credentials must be rotated and removed from the repo before anything is pushed.

## Phase 0: Pre-Push Safety Cleanup

**Repo work**

- Remove all hardcoded R2 credentials from `cdn/scripts/upload_to_r2.py` and `cdn/scripts/download_from_r2.py`.
- Refactor those scripts to read from environment variables:
  - `R2_ACCOUNT_ID`
  - `R2_ACCESS_KEY_ID`
  - `R2_SECRET_ACCESS_KEY`
  - `R2_BUCKET_NAME`
  - `R2_ENDPOINT`
- Add `.env.example` with placeholder values only.
- Ensure `.gitignore` explicitly tracks only CDN docs/scripts, not CDN media:
  - keep `cdn/README.md`
  - keep `cdn/scripts/**`
  - exclude `cdn/audio/`, `cdn/images/`, `cdn/downloads/`, `cdn/fonts/`, `cdn/static-js-css/`, etc.
- Keep excluding:
  - `manhag/`
  - `others/`
  - `2169291_shamamsa.sql`
  - `madraset-elshamamsa.com/node_modules/`
  - `madraset-elshamamsa.com/build/`
- Fill the root `README.md` enough for GitHub:
  - repo purpose
  - folder map
  - local build command
  - deploy status: “manual / not yet enabled”
  - intentionally excluded folders/files
- Confirm with `git status --short` that only intended files are staged.

**External action**

- Rotate the existing Cloudflare R2 access key and secret before first push.
- Treat the current hardcoded R2 keys as compromised, even if the repo is private.

## Phase 1: First GitHub Repo Online

**GitHub work**

- Create a new **private** GitHub repository.
- Do not initialize it with README, license, or `.gitignore`; local repo already has these.
- Set default branch to `main`.
- Enable these repository security settings:
  - Secret scanning
    > EAS: not supported for free plan
  - Push protection
    > EAS: not supported for free plan
  - Dependabot alerts
- Do not add deployment secrets yet.
- Do not enable branch protection until the first push exists.

**Local repo work**

- Rename local branch from `master` to `main`.
- Make the initial commit after Phase 0 cleanup.
- Add GitHub remote.
- Push `main` to GitHub.
- Confirm the GitHub file tree excludes heavy/private folders and raw DB dumps.

## Phase 2: Minimal Collaboration Guardrails

**GitHub work**

- Add branch protection for `main`:
  - require pull request before merge
  - require at least 1 approval
  - block force pushes
  - block branch deletion
  - require conversation resolution before merge

> EAS: not supported for free plan

- Add CODEOWNERS later only if ownership is clear; skip it for the first setup if it would slow things down.

> EAS: skipped

- Add issue/PR labels:
  - `deployment`
  - `docs`
  - `frontend`
  - `r2`
  - `sql`
  - `content`
  - `high-risk`

**Repo work**

- Add a PR template with checklist items:
  - build checked when site code changes
  - no secrets committed
  - deployment impact noted
  - SQL/R2/content changes reviewed if applicable
- Add a short deployment note saying GitHub deployment is intentionally disabled until a later PR.
- Keep `.github/workflows/deploy.yml` present but do not rely on it yet; update in the deployment PR.

## Phase 3: CI Without Deployment

**GitHub work**

- Make CI checks required after they are stable.

**Repo work**

- Add a separate PR-check workflow, for example `.github/workflows/ci.yml`.
- CI should run on pull requests to `main`.
- Minimum checks:
  - `cd madraset-elshamamsa.com && npm ci`
  - `cd madraset-elshamamsa.com && npm run build`
  - optional PHP syntax check for tracked `.php` files
- Keep this workflow independent from deployment.
- Do not add R2 upload or SFTP deploy in this phase.

## Phase 4: Deployment PR

**GitHub work**

- Create a GitHub Environment named `production`.
- Add environment protection:
  - required reviewer before production deployment
  - restrict deployment branch to `main`
- Add production secrets:
  - `SFTP_USERNAME`
  - `SFTP_PASSWORD`
  - `SFTP_HOST`
  - `SFTP_PORT`
  - `R2_ACCOUNT_ID`
  - `R2_ACCESS_KEY_ID`
  - `R2_SECRET_ACCESS_KEY`
- Add production variables:
  - `R2_BUCKET_NAME`
  - `R2_ENDPOINT`
  - `ASSETS_CDN_BASE_URL`

**Repo work**

- Update `.github/workflows/deploy.yml` to trigger on pushes to `main`.
- Split deployment into clear jobs:
  - build frontend assets
  - upload generated static assets to R2
  - deploy PHP/site files to Awardspace via SFTP
- Replace hardcoded deployment host/port values with GitHub variables where practical.
- Keep media exclusions in the SFTP deploy step.
- Run the first deployment manually or through a controlled test PR before trusting automatic deploys.

## Phase 5: Later Enhancements By PR

- Add R2 dry-run validation before upload.
- Add asset inventory docs or generated manifests for R2-backed files.
- Add `docs/Platform/repo-map.md`.
- Add `docs/Platform/deployment-checklist.md`.
- Add SQL migration template under `db_migrations/`.
- Add PHPStan or lighter PHP static checks if the legacy PHP code can tolerate it.
- Add Dependabot config for npm and GitHub Actions.
- Add LICENSE only if the repo will become public or shared beyond trusted collaborators.
- Add content curation PRs for `content/`; keep `manhag/` and `others/` outside GitHub unless deliberately curated.

## Test Plan

- Before first push:
  - confirm no hardcoded secrets remain in tracked files
  - confirm `.gitignore` excludes heavy folders and raw SQL dump
  - run `git status --short`
- Before enabling CI:
  - run `cd madraset-elshamamsa.com && npm run build`
- Before enabling deployment:
  - test R2 upload with dry-run behavior
  - test SFTP deployment against a non-destructive target or reviewed file list
  - verify GitHub Environment secrets are used instead of committed values

## Assumptions

- Initial GitHub repo is **private**.
- Default branch will be **`main`**.
- Automatic deployment is deferred to a later PR.
- `madraset-elshamamsa.com/` remains the deployable site root for now.
- Heavy media lives in R2 or external storage, not GitHub.
- `manhag/`, `others/`, and `2169291_shamamsa.sql` stay out of GitHub.
