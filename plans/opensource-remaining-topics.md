# Public Source Readiness Plan

## Summary

Current readiness: **not ready for a public release yet**. The repo is close structurally, but public release is blocked by licensing scope, local-run reproducibility, deployment safety, and documentation accuracy.

Chosen defaults:

- Day-one public use: **clone and run locally**
- License posture: **MIT for code, restricted content/assets/brand**
- Branding: **keep Madraset El Shamamsa branding, require forks to rebrand**

Important note: with restricted content and branding, describe this as an **open-source code repo with restricted content/brand terms**, not as “everything in this repository is open source.”

## Current Assessment

- **Quality:** PHP/Vite/Docker structure is understandable; `npm audit` reports 0 vulnerabilities; user verified `npm run build` works. Gaps: no PHP lint/static-analysis setup, no tests, mixed legacy `mysqli_query` usage, and a dirty working tree.
- **Security:** Secret loading exists, `.env` and raw DB dumps are ignored, and targeted history check did not show `.env`, `secrets.php`, or SQL dumps in Git objects. Gaps: deployment workflow auto-runs on `master`, tracked config wrappers conflict with README wording, R2 scripts contain local absolute paths, and legacy auth/security docs overstate full PDO/prepared-statement coverage.
- **Licensing:** blocker. No `LICENSE`, `NOTICE`, content license, or brand/trademark policy.
- **Documentation:** useful internal docs exist, but public quickstart is incomplete because Docker currently depends on ignored `2169291_shamamsa.sql`.
- **Code Style:** no `.editorconfig`, PHP-CS-Fixer, PHPStan/Psalm, ESLint, or formatting policy.
- **Branding:** hardcoded domains and project identity are expected, but public users need explicit rebranding rules.

## P0: Minimum Public-Safe Release

Implement this before making the repository public.

- Clean release state:
  - Resolve or intentionally commit the current dirty working tree.
  - Create a release branch/tag from a clean state.
  - Keep private ignored folders and dumps out of Git: `.env`, `2169291_shamamsa.sql`, `manhag/`, `others/`, `analysis/`, `madraset-elshamamsa.com/build/`, `node_modules/`.

- Add legal/reuse boundaries:
  - Create `LICENSE` for MIT-licensed code.
  - Create `NOTICE.md` explaining that content, curriculum, media, logos, database exports, and brand assets are not covered by MIT.
  - Create `CONTENT_LICENSE.md` with “all rights reserved unless explicitly stated” for educational/religious content.
  - Create `BRANDING.md` requiring forks/public deployments to rename the project, domains, logos, and visual identity.

- Make local use possible without private data:
  - Add a tracked public sample DB seed, for example `docker/db/init/001_public_seed.sql` or `db_migrations/public_minimal_seed.sql`.
  - Update `docker-compose.yml` to boot from the tracked sample seed by default.
  - Document private production dump usage as an optional local override, not the default.

- Remove public-release footguns:
  - Change `.github/workflows/deploy.yml` so it does not deploy automatically on normal public pushes. Prefer `workflow_dispatch` plus protected environment gates.
  - Update `.github/pull_request_template.md` and add `CONTRIBUTING.md` stating that public contributions are not currently accepted.
  - Add `SECURITY.md` with a private contact/reporting path.

- Fix docs accuracy:
  - Update `README.md` for public users: purpose, local setup, required tools, sample DB, env variables, build command, what is excluded, licensing scope, and no-contributions policy.
  - Update `docs/Platform/local-dev-setup.md` to match the sample DB flow.
  - Update `docs/about/security.md` so it says the repo is in migration from legacy SQL patterns, rather than claiming full prepared-statement coverage.

- Parameterize maintainer tooling:
  - Update `cdn/scripts/upload_to_r2.py` and `cdn/scripts/download_from_r2.py` to accept source/target/prefix via CLI args or environment variables.
  - Remove hardcoded Windows user paths from those scripts.
  - Mark R2 scripts as maintainer-only unless public users need them.

## P1: Public Usability And Confidence

- Add `.editorconfig` and minimal style rules for PHP, JS, Markdown, and SQL.
- Add a non-deploying CI workflow that runs:
  - `npm ci`
  - `npm audit --audit-level=moderate`
  - `npm run build`
  - `docker compose config`
  - PHP syntax lint inside Docker if no host PHP is required
- Add a secret scan step with `gitleaks` or equivalent before public release.
- Inventory vendored/minified third-party assets and document licenses in `NOTICE.md`.
- Review the highest-risk write/auth endpoints first: login, signup, reset password, account update, quiz/progress writes, contact/email handlers.

## P2: Hardening After Public Release

- Add PHPStan/Psalm or a lightweight PHP lint/static-analysis workflow.
- Add focused smoke tests for Docker boot, key public pages, login/session paths, and e-learning API routes.
- Gradually migrate legacy `mysqli_query` and direct `$_POST`/`$_GET` handlers to the existing PDO/security helper pattern.
- Add dependency update automation and periodic public-readiness checks.
- Consider a later white-label mode only if users actually need deployable forks.

## Public Interfaces To Stabilize

- `.env.example`: canonical list of supported environment variables.
- `docker-compose.yml`: public local runtime contract.
- Public sample DB seed: the only required DB input for day-one users.
- README quickstart: the supported public setup path.
- License/content/brand docs: the legal reuse contract.
- R2 script CLI/env options: maintainer tooling contract.

## Verification And Acceptance

- Fresh clone with no private `.env` and no private SQL dump can run `docker compose up --build`.
- Site loads at `http://localhost:8080` using sample data.
- `npm ci`, `npm audit --audit-level=moderate`, and `npm run build` pass.
- Secret scan over current tree and Git history passes, or all findings are rotated/remediated.
- Normal push to the public repo cannot trigger production deployment.
- README, license, content terms, and branding terms clearly tell users what they may run, copy, and reuse.
- `git status --short` is clean before switching repository visibility to public.

## Assumptions

- Public users do not need production deployment instructions for P0.
- Public users do not receive production data, private content dumps, or R2 credentials.
- Security reports may be accepted, but feature/code contributions are not.
- Any legal wording should be reviewed by a human before publishing.
