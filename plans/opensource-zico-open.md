# Extract and Open-Source Ask Zico

## Summary

Create `github.com/madraset-elshamamsa/ask-zico` as a maintained, branded production reference implementation for Arabic-first, citation-bound RAG on Cloudflare.

Ask Zico is a worthwhile open-source candidate: its modular Worker code, extensive tests, executable v1 contract, and clean type-checking demonstrate substantial reusable engineering. Private `v1.0.0-rc.4` is now technically release-ready with 193 Worker tests and zero npm audit findings; public visibility still requires the integration, legal/content-rights, and explicit publication gates below.

The separate repository—not the Madraset monorepo—will own the Worker and its releases. Madraset will retain its production content, branded UI, PHP security proxy, and deployment-specific integration.

## Repository and Integration Changes

### New `madraset-elshamamsa/ask-zico` repository

Create a private staging repository with a clean initial commit containing:

- `src/`, `test/`, and `migrations/`: Worker implementation, existing tests, and D1 migrations.
- `tools/`: manifest-driven ingestion, KV preparation, Vectorize embedding, retrieval evaluation, and answer evaluation tooling.
- `profiles/ask-zico/`: the documented Arabic/Coptic routing rules, aliases, prompts, fallbacks, and enabled-library configuration.
- `examples/sample-corpus/`: a small, explicitly licensed Arabic corpus, annotations, and matching eval cases.
- `examples/php-proxy/` and `examples/web-client/`: minimal non-production integrations demonstrating the protected proxy architecture and structured citations.
- `contract/openapi.yaml` and compatibility fixtures covering health, message, feedback, quota, and protected observability endpoints.
- Local-safe Wrangler configuration with no production resource IDs, URLs, credentials, or account-specific names.
- `README.md`, architecture/operations/security documentation, `CONTRIBUTING.md`, `SECURITY.md`, `CHANGELOG.md`, `CODE_OF_CONDUCT.md`, `BRANDING.md`, `NOTICE.md`, and release instructions.
- MIT license for code; separate terms for the sample corpus; Ask Zico and Madraset branding excluded from the MIT grant.

The repository will retain domain-specific behavior and explain it as an intentional production profile. It will not claim to be a generic chatbot framework.

### Standalone reproducibility

- Replace hard-coded Windows paths and library defaults with a tracked corpus manifest and CLI overrides.
- Parameterize site URLs, fallback actions, assistant identity, enabled libraries, quotas, and Cloudflare resource names.
- Add a one-command local demo using local KV/D1 and lexical retrieval.
- Make model-backed answers optional. Without provider credentials, the demo must still demonstrate retrieval, structured citations, fallback behavior, feedback, and quotas.
- Correct stale endpoint descriptions, outdated beta terminology, and mojibake examples.
- Exclude the full production corpus, private eval responses, operational identifiers, secrets, visitor data, and content-specific annotations without confirmed reuse rights.

### Madraset integration

Edit the Madraset repository to:

- Remove `workers/assistant/**` only after the standalone release is integrated and verified.
- Keep the production PHP proxy, Turnstile/identity logic, branded UI, full corpus sources, annotations, and site-specific ingestion wrappers.
- Update `docker-compose.yml` to use an ignored standalone checkout pinned by immutable tag plus full SHA under `.local/ask-zico`.
- Run PHP/client compatibility tests against the pinned repository's executable v1 contract stub and fixtures.
- Update `.env.example` and current Ask Zico documentation to reference the external repository and tagged release.
- Keep production corpus wrappers capable of invoking the standalone manifest/tooling contract without copying its implementation back into the monorepo.
- Delete obsolete duplicated Worker documentation and scripts only after ownership has moved and all references have been updated.

No Git submodules or source mirrors will be introduced.

## Public Interfaces and Automation

- Preserve existing endpoint paths and response behavior for the initial extraction.
- Make the OpenAPI document and JSON fixtures the authoritative integration contract.
- Follow semantic versioning; incompatible API changes require a major release.
- Publish tagged source releases. A versioned image and release notification automation are deferred until the future CI/CD phase.
- In the future, a narrowly scoped workflow may propose a Madraset PR updating the reviewed tag plus SHA pin.
- Cross-repo PRs run compatibility tests but never deploy production automatically.
- Cloudflare production deployment remains a manual workflow using a protected GitHub environment and a reviewed tag.
- The website can roll back by restoring its previous pinned Ask Zico version.

## Verification and Release Gates

### Automated verification

- Existing 193 Worker tests remain passing.
- Type-checking and Wrangler configuration validation pass.
- D1 migrations apply successfully to a fresh local database.
- Sample ingestion produces deterministic lookup, lexical, and evaluation artifacts.
- A fresh private clone can install, seed, start, and answer sample retrieval requests without production resources.
- Message, feedback, quota, citation-validation, conservative-fallback, and caller-role flows conform to the OpenAPI contract.
- PHP and example clients pass shared compatibility fixtures.
- CI performs dependency, secret, generated-artifact, license, UTF-8/mojibake, and documentation-link checks.
- Deployment validation is dry-run only on pull requests.

### Publication sequence

1. Finish and commit the current dirty Ask Zico documentation work in Madraset.
2. Freeze and document the current API contract.
3. Create the private `madraset-elshamamsa/ask-zico` clean import.
4. Complete configuration, sample corpus, local demo, legal, security, and documentation work.
5. Run fresh-clone, secret-history, copyright/content-rights, dependency, and third-party asset audits.
6. Publish a private release candidate (`v1.0.0-rc.4` currently) and integrate its exact tag/SHA into Madraset.
7. Test release notification, update PR, production deployment, and rollback paths.
8. Obtain a separate human publication approval after reviewing the exact release tree and legal text.
9. Publish `v1.0.0`, change repository visibility to public, and enable issues plus selective pull requests.

## Risks and Controls

- Restricted content leakage: use only an original or explicitly licensed sample corpus and audit copied annotations/fixtures.
- Cross-repo drift: use tagged releases, shared contract fixtures, compatibility CI, and automated update PRs.
- Production interruption: do not remove the monorepo Worker until the tagged standalone release passes integrated staging and rollback tests.
- Secret or internal-history exposure: use a clean initial import rather than filtered monorepo history, followed by secret scanning.
- Overpromising generality: market it as a production reference project, not a turnkey universal RAG framework.
- Maintenance burden: accept issues and selective PRs without promising community-led governance or an SLA.
- Legal uncertainty: require human review of code, content, third-party notices, and branding terms before publication.

## Files Affected

- New repository: all standalone application, contract, sample, CI, governance, and documentation files described above.
- Madraset edits: `docker-compose.yml`, `.env.example`, current Ask Zico platform documentation, PHP/client contract tests, and site-specific ingestion wrappers.
- Madraset deletion after cutover: `workers/assistant/**` and only those generic tooling files proven to have moved completely.
- Production content, PHP security integration, branded UI, and private corpus artifacts remain in Madraset.

## Assumptions and Approval Gates

- Repository owner: `madraset-elshamamsa`; repository name: `ask-zico`.
- The project is a living reference application with issues and selective PRs.
- Code uses MIT; sample content receives a separate explicit license; branding remains reserved.
- The public repository begins with a clean initial import and no monorepo Git history.
- Full production content and corpus artifacts will not be published.
- No implementation begins until `ARCHITECTURE_APPROVED` is provided.
- Any modification—not merely copying—of D1 migration SQL additionally requires `SQL_APPROVED`.
- Making the staged repository public requires a separate explicit approval after the release-candidate audit.
