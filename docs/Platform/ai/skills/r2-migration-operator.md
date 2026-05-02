# Skill: r2-migration-operator

## When To Use

- Any task touching `upload_to_r2.py`, `download_from_r2.py`, or related migration scripts
- Path or URL rewrites across content, code, or templates
- CDN hostname changes or prefix restructuring
- Auditing or extending migration documentation under `docs/`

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

## Safe / Unsafe Areas

| Action                                            | Status                                     |
| ------------------------------------------------- | ------------------------------------------ |
| Reading and reviewing scripts                     | Safe                                       |
| Proposing migration checklists                    | Safe                                       |
| Updating migration docs in `docs/`                | Safe                                       |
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
