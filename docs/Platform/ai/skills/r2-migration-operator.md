# Skill: r2-migration-operator

## When To Use

- Any task touching `upload_to_r2.py`, `download_from_r2.py`, or related migration scripts
- Path or URL rewrites across content, code, or templates
- CDN hostname changes or prefix restructuring
- Auditing or extending migration documentation under `docs/`
- Planning or running the eLearning no-delete R2 publisher

## What This Skill Does

Reviews, extends, and safely operates R2 migration tooling.
Enforces dry-run-first discipline. Prevents production path rewrites without validation.

## Process

1. **Read the full script** before suggesting any edits — no partial review.
2. **Identify scope**: which paths, prefixes, buckets, and environments are affected.
3. **Propose dry-run or sample verification** before any broad execution.
4. **Document assumptions explicitly**:
   - Source bucket name
   - Target bucket name and prefix
   - CDN base URL after migration
   - Environment (dev / staging / production)
5. **Flag any production-reachable paths** — these require explicit confirmation.
6. **Update docs** to reflect new URL conventions after migration steps complete.

## eLearning No-Delete Publisher

The tested content-repository publisher is intentionally narrower than the general
migration tools. It inventories `out/elearning`, defaults to a dry-run, and uploads each
approved object with `aws s3 cp`. It never synchronizes, prunes, or deletes R2 objects.

```text
# Dry-run; safe for review
npm run publish-r2:elearning -- --source out/elearning --prefix content/elearning

# Production upload; run only after exact MIGRATION_APPROVED
npm run publish-r2:elearning -- --source out/elearning --prefix content/elearning --execute --yes
```

Both `--execute` and `--yes` are command safeguards, not human authorization. An exact
`MIGRATION_APPROVED` keyword is still required immediately before an upload. Prior plan,
architecture, content, or SQL approval does not substitute for it.

The reviewed plan must show the exact source directory, bucket, endpoint, prefix, keys,
content types, cache controls, and credential source. Prefer `R2_ACCESS_KEY_ID` and
`R2_SECRET_ACCESS_KEY`; ambient AWS credentials are only a fallback. Never print secrets.

Publisher invariants:

- Accept only a safe relative prefix: no leading slash, backslash, empty segment, `.`,
  or `..`.
- Include lesson HTML, `elearning-content.css`, and approved files under `assets/`.
- Exclude Next.js route payloads, debug output, and unrelated article objects.
- Apply five-minute caching to HTML/CSS and one-year immutable caching to every approved
  file under `assets/`. Media/fonts remain hash-named; include their required license files.
- Use only individual `aws s3 cp` calls. `sync`, `rm`, `--delete`, pruning, and deletion
  manifest/tombstone consumption are outside this publisher's contract.
- Stop on the first failed upload and report the partial uploaded count. Do not retry a
  production mutation without renewed review of the exact remaining plan.
- Report `deleted 0` for every run.

Deletion manifests may still be generated for audit or a future separately designed
workflow. Their existence is never permission to delete. This no-delete publisher must
not consume them, even with `MIGRATION_APPROVED`.

## Safe / Unsafe Areas

| Action                                            | Status                                     |
| ------------------------------------------------- | ------------------------------------------ |
| Reading and reviewing scripts                     | Safe                                       |
| Proposing migration checklists                    | Safe                                       |
| Updating migration docs in `docs/`                | Safe                                       |
| eLearning publisher dry-run and plan review       | Safe                                       |
| eLearning upload after exact `MIGRATION_APPROVED` | High-risk — exact inventory required       |
| eLearning delete, sync, prune, or tombstone apply | Blocked — outside no-delete publisher      |
| Path rewrite touching fewer than 10 files         | Review-first                               |
| Path rewrite touching 10+ files                   | High-risk — dry-run required               |
| Changes to production upload/sync without dry-run | Blocked                                    |
| Deleting source files after migration             | High-risk — explicit confirmation required |

## Verification Steps

```bash
# If --dry-run is available:
python upload_to_r2.py --dry-run

# Sample check: verify 3–5 target URLs resolve correctly
curl -I https://[cdn-base]/[prefix]/[sample-asset]
```

- Confirm CDN URL conventions match `docs/` canonical source
- Confirm the command plan contains `aws s3 cp` only and a delete count of zero
- Confirm HTML/CSS and approved files under `assets/` receive their distinct cache policies
- Spot-check at least 3–5 affected assets before approving a full run
- For path rewrites in code/templates: grep for old hostnames before and after

## Migration Checklist Template

When planning a migration run, produce this checklist:

```markdown
## Migration Checklist: [description]

- [ ] Source path pattern confirmed: `[pattern]`
- [ ] Target path pattern confirmed: `[pattern]`
- [ ] Environment: [dev / staging / production]
- [ ] Dry-run executed and reviewed
- [ ] Exact upload key list, content types, and cache controls reviewed
- [ ] Exact `MIGRATION_APPROVED` received immediately before upload
- [ ] Publisher uses `aws s3 cp` only; delete/sync/prune count is zero
- [ ] Sample assets spot-checked (list 3–5)
- [ ] Code/template references updated
- [ ] Docs updated to reflect new URL conventions
- [ ] Old paths confirmed redundant (or redirect in place)
- [ ] Rollback plan: [describe or mark N/A]
```

## Definition Of Done

- Dry-run output reviewed and attached or summarized
- 3–5 affected paths spot-checked and confirmed
- All code and template references updated
- `docs/` reflects new conventions
- Rollback path stated or explicitly marked N/A
- Any eLearning run reports the planned/uploaded count and `deleted 0`
