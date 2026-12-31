# Open-Source Readiness Decision

> Last updated: 2026-12-31 | Status: Superseded. The repository is being published.

## Current Decision (December 2026)

The owner decided to publish this repository as it is, with its full history. Ask Zico was already published separately as `madraset-elshamamsa/ask-zico`.

The blockers listed below from July 2026 were handled before publishing:

- **Licensing:** `LICENSE` (MIT, code only), `CONTENT-LICENSE.md` (content all rights reserved, including names and logos), `SECURITY.md` and `CONTRIBUTING.md` were added.
- **Secrets:** Gitleaks scanned the whole history, including every pull request ref. The only finding was an old database password, which was rotated before publishing. Hosting and storage credentials live only in GitHub environment secrets and the server's `secrets.php`.
- **Quiz answer keys:** graded definitions and answer SQL moved to the private `madraset-elshamamsa/elearning-private` repository. The `private-data` CI job blocks new ones here.
- **Legacy SQL:** the legacy mysqli queries now bind their values (`db_query()`).
- **Deployment:** production deploys only from `main`, through the protected `production` environment.
- **Risky changes:** `AGENTS.md` requires a code review and a crawl of the real pages before a risky PR is merged.

Still open, and not blocking: a sample database for public contributors, the third-party license inventory for vendored frontend assets, and maintainer-specific default paths in some scripts.

The July 2026 analysis is kept below for the record.

## July 2026 Decision (superseded)

Do **not** publish the complete Madraset El Shamamsa monorepo. Keep it private unless a future, concrete need justifies a separate reassessment.

Partially open-source the reusable Ask Zico engineering as a clean standalone repository. The authoritative extraction, integration, and publication plan is [Extract and Open-Source Ask Zico](./opensource-zico-open.md).

The standalone project should be presented as a maintained Arabic-first, citation-bound RAG reference implementation. It may accept issues and selective pull requests, but it does not promise an SLA, open roadmap governance, or broad community maintenance.

## Why Partial Publication Is Preferred

Ask Zico has a clear reusable boundary, substantive automated coverage, and a credible standalone use case. A clean extraction can demonstrate the strongest engineering without publishing Madraset's production content, legacy application surface, operational configuration, or repository history.

Publishing the monorepo would provide limited additional reuse value while creating significantly more legal, security, documentation, and maintenance work. Adding a code license while restricting much of the tracked content would also make the repository's reuse terms difficult to understand and easy to misrepresent.

## Verified Baseline

The following checks were run on 2026-07-21:

- `npm.cmd run build` passes in `madraset-elshamamsa.com/`.
- `npm.cmd audit --audit-level=moderate` reports 0 vulnerabilities in both `madraset-elshamamsa.com/` and `workers/assistant/`.
- `npm.cmd run typecheck` passes in `workers/assistant/`.
- `npm.cmd test` passes all 192 Ask Zico tests across 17 test files.
- The GitHub repository is private and its default branch is `main`.

These results support extracting Ask Zico. They do not establish that the monorepo or its history is safe or legally ready for publication.

## Why The Monorepo Should Remain Private

### Legal and provenance boundaries

- The repository has no root `LICENSE`, `NOTICE.md`, `SECURITY.md`, `CONTRIBUTING.md`, content license, or branding policy.
- Tracked RAG annotations, retrieval evaluations, Algolia records, and religious or educational material require source-by-source provenance and reuse-rights review.
- Vendored and minified frontend assets require a third-party license inventory before redistribution can be assessed confidently.
- Madraset names, logos, domains, and visual identity are embedded throughout the site and are not intended to be granted under an open-source code license.

### Security and operational exposure

- Only targeted filename and history inspection has been completed. No full secret scanner such as Gitleaks has been installed and run successfully against the current tree and complete Git history.
- `workers/assistant/wrangler.jsonc` contains real Cloudflare resource identifiers and site-specific production configuration. These identifiers are not necessarily secrets, but they do not belong in the reusable release.
- `.github/workflows/deploy.yml` still defines a production-oriented deployment on pushes to `master`. The default branch is `main`, so normal current pushes do not trigger it, but the stale workflow remains a publication footgun and contradicts documentation saying deployment is disabled.
- The R2 upload and download tools still contain machine-specific default paths and maintainer-specific assumptions.

### Reproducibility and maintenance

- Docker startup requires the ignored private `2169291_shamamsa.sql` database dump, so a fresh public clone does not provide the documented local runtime.
- The PHP site includes a large legacy surface with mixed database-access patterns and no comprehensive automated test or static-analysis baseline.
- Publicly supporting the full site would require sample data, configuration cleanup, security review, contributor documentation, and ongoing issue triage across unrelated legacy and production-specific subsystems.
- Existing uncommitted Ask Zico documentation work should be completed before extracting a stable public contract, but it is not a reason to expose the rest of the monorepo.

## Ask Zico Publication Gates

Keep the standalone Ask Zico repository private until every gate below passes:

- Create it as a clean import without Madraset's Git history.
- Exclude production content, full corpus artifacts, visitor data, private evaluation responses, credentials, internal endpoints, and operational identifiers.
- Include only an original or explicitly licensed sample corpus, with its provenance and terms recorded.
- Replace site-specific paths, URLs, identity, quotas, and Cloudflare resource names with documented configuration.
- Provide a reproducible local demo that works without production resources and still demonstrates retrieval, structured citations, fallback behavior, feedback, and quotas.
- Apply MIT to eligible original code only; add separate sample-content terms, branding reservations, third-party notices, `SECURITY.md`, and contribution guidance.
- Pass fresh-clone setup, dependency audit, full tree-and-history secret scanning, content-provenance review, third-party license review, UTF-8/mojibake checks, tests, type-checking, migrations, and API contract checks.
- Review the exact release-candidate tree and legal wording with a human before changing repository visibility.

Detailed implementation, integration, release, and rollback requirements remain in [Extract and Open-Source Ask Zico](./opensource-zico-open.md).

## Deferred Monorepo Reassessment

Do not perform whole-repository public-readiness work now. Reopen that decision only if a specific future goal requires the full site source to be public, such as a funded community-maintenance effort or a formal transparency commitment.

Any reassessment must begin as a separately approved project and, at minimum, cover:

- Complete secret scanning and credential rotation where required.
- Content, media, database-record, third-party asset, and brand provenance.
- A precise code/content/brand licensing model reviewed by a human.
- A public sample database and reproducible clean-clone environment.
- Removal or isolation of production deployment and Cloudflare configuration.
- Security review of authentication and write endpoints.
- CI, PHP linting or static analysis, smoke tests, contribution policy, and maintenance ownership.

Completing those items would make publication technically safer; it would not by itself establish that publishing the monorepo is worthwhile.

## Assumptions

- The Madraset monorepo remains private indefinitely unless this decision is explicitly revisited.
- `plans/opensource-zico-open.md` is the implementation authority for the standalone project.
- Issues and selective pull requests are supported without promising an SLA or community-led governance.
- Restricted content and branding are not open source merely because related code is published.
- Operational identifiers are treated as release-excluded configuration even when they are not credentials.
- Legal wording and content-provenance conclusions require human review.
