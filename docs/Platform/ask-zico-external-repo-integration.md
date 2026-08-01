# Ask Zico external repository integration

> Last updated: 2026-08-01 | Status: Draft

## Summary

Ask Zico now has a private staging repository at `3omdawy/ask-zico`. The Madraset
site remains the production owner of the PHP identity proxy, branded UI, full corpus,
and deployment configuration. No production request path changes in this branch.

## Current contract boundary

The standalone repository owns the Worker source, D1 migrations, sample corpus, and
OpenAPI contract. Consumer changes must pin a reviewed semantic release, copy the
matching contract fixture, and run compatibility tests before deployment.

The current private staging commit is `bcf25c8`. It is not a public release and must
not be treated as a production dependency.

## Required cutover gates

1. Resolve the standalone dependency advisories and complete a full release audit.
2. Tag a reviewed release in `3omdawy/ask-zico`.
3. Add a Madraset compatibility test against that tagged API contract.
4. Update local Docker development to an explicitly pinned Ask Zico image or source
   checkout; do not use an unpinned branch.
5. Validate PHP proxy identity, quota, feedback, fallback, and rollback behavior in
   staging.
6. Require a separate deployment approval before changing production traffic.

## Related files

- `workers/assistant/` in this repository remains the active production implementation.
- `https://github.com/3omdawy/ask-zico` is the private standalone staging repository.
