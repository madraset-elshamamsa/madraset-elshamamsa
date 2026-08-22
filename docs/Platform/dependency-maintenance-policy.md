# Dependency Maintenance Policy

**Last revised:** 2026-08-20
**Status:** Active
**Scope:** All managed ecosystems — npm, GitHub Actions, Python (pip), Docker

---

## 1. Guiding Principles

| Principle | What it means in practice |
|---|---|
| **Low interference** | Routine updates are batched monthly so they never interrupt feature work |
| **Risk tiering** | Security updates follow a separate, fast-track SLA; routine updates stay cool |
| **Human review always** | No auto-merge — every dependency PR requires a human diff review before squash-merge |
| **Isolation** | Docker images update one-at-a-time; security and major upgrades are never grouped with routine changes |
| **Reproducibility** | Exact pins in every manifest; CI uses `npm ci`; Docker images carry SHA-256 digests |

---

## 2. Operating Schedule

### 2.1 Routine window

Dependabot opens grouped patch/minor PRs on the **first day of each month, at 03:00 Cairo time**. The configuration uses the `Africa/Cairo` timezone so daylight-saving changes do not require manual UTC adjustments.

> **No action is required if the window produces no PRs.** An empty window means all current versions are within their cooldown or within the allowed-type boundary.

### 2.2 Cooldowns (routine only; security updates bypass all cooldowns)

| Ecosystem | Patch | Minor | Major handling |
|---|---:|---:|---|
| npm, Python | 7 days | 14 days | Excluded from routine PRs; review after at least 30 days (§4) |
| GitHub Actions, Docker | 14 days | 14 days | Excluded from routine PRs; review after at least 30 days (§4) |

GitHub Actions and Docker support only an ecosystem-wide default cooldown, so both eligible patch and minor releases use 14 days. Security updates bypass all cooldowns.

### 2.3 PR volume limits

| Ecosystem | Open PR cap |
|---|---|
| npm | 2 (1 production group + 1 development group) |
| GitHub Actions | 1 (one grouped patch/minor PR) |
| Python (pip) | 1 |
| Docker | 1 (ungrouped — each image gets its own PR) |

---

## 3. Security SLA

| Severity | Review deadline |
|---|---|
| Critical / High | **Within one business day** of PR opening |
| Medium | Within **seven calendar days** |
| Low | Next **monthly maintenance window** |

Security PRs are never grouped with routine updates and are not subject to cooldowns or the allow-list that restricts routine updates to patch/minor.

> **Never mix a security remediation into the same merge as a routine upgrade.**

### 3.1 Required repository settings

The dependency graph, Dependabot alerts, and Dependabot security updates must remain enabled in the repository settings. The `dependabot.yml` file customizes update behavior but does not enable the Dependabot security updates repository setting.

---

## 4. Major-Version Policy

Major upgrades (e.g., jQuery 3 → 4, Vite 8 → 9) are excluded from routine Dependabot version-update PRs and reviewed manually during the **quarterly review cycle**. Security updates remain eligible even when remediation requires a major version.

### Quarterly review checklist (run once per quarter)

- [ ] Run `npm outdated` in `madraset-elshamamsa.com/` and record available majors.
- [ ] Check available `boto3` and `botocore` releases with `python -m pip index versions <package>`.
- [ ] Compare pinned Docker image tags and GitHub Action version comments with their official upstream releases.
- [ ] Confirm each major has been in the ecosystem for **≥ 30 days** since its stable release.
- [ ] Read the upstream changelog and breaking-changes section.
- [ ] Review the diff for the dependency PR itself.
- [ ] Run targeted compatibility tests for the affected feature area.
- [ ] Merge **one major at a time** via squash merge; do not batch.
- [ ] Record deferred majors in the next quarterly review rather than leaving standing PRs open.

**Current deferred majors (as of 2026-08-19):** jQuery major, MDB UI Kit major, image-tooling major, and major GitHub Actions upgrades.

---

## 5. Monthly Maintenance Checklist

Run this checklist on or immediately after the first day of each month.

### 5.1 Before merging anything

- [ ] Check the GitHub Security tab for any new critical/high alerts and handle them first (§3).
- [ ] Confirm CI is green for every open routine Dependabot PR.
- [ ] Read the release notes or changelog entry for each update in the grouped PR.
- [ ] Confirm the diff contains only the expected lock-file and manifest changes.

### 5.2 Merging

- [ ] Squash-merge npm production group first, then development group; confirm CI stays green between merges.
- [ ] Squash-merge the Actions patch/minor group.
- [ ] Squash-merge the pip group.
- [ ] Merge Docker PRs individually, one image at a time; start the local `docker compose up` health-check after each.

### 5.3 After merging

- [ ] Confirm production deployment CI succeeds (deploy.yml green on main).
- [ ] Spot-check the live site after the SFTP deploy step.
- [ ] Update digest comments in `docker-compose.yml` if Docker images changed.
- [ ] Close any superseded Dependabot PRs that were not merged; Dependabot will recreate them next cycle if still applicable.

---

## 6. Pinning Standards

### 6.1 GitHub Actions

- All `uses:` references must be full 40-character commit SHAs.
- Add a readable version comment on the same line: `# v4.2.2`

```yaml
# Correct
- uses: actions/checkout@11bd71901bbe5b1630ceea73d27597364c9af683 # v4.2.2

# Incorrect — do not use tag references
- uses: actions/checkout@v4
```

### 6.2 npm

- `package.json` must use exact version strings — no `^`, `~`, `>=`, or `*` ranges.
- `package-lock.json` is committed and authoritative.
- CI and production deploy always use `npm ci`.

```json
// Correct
"vite": "8.0.10"

// Incorrect
"vite": "^8.0.5"
```

### 6.3 Python

- `cdn/scripts/requirements.txt` pins direct dependencies with `==` (exact).
- Transitive dependency hash-locking (`pip-compile`, `uv lock`) is deferred — see Risks §8.

```
# Correct
boto3==1.42.49

# Incorrect
boto3>=1.34.0
```

### 6.4 Docker

- `docker-compose.yml` uses explicit patch-level tags plus immutable SHA-256 digests.
- The `Dockerfile` base image must use an explicit patch-level tag plus an immutable SHA-256 digest.
- No floating tags (`:latest`, `:8`, `:8.0`, etc.).

```yaml
# Correct
image: mysql:8.0.42@sha256:63823b8e2cbe4ae0c558155e02d00beba56130fbc3d147efccbdb328ae2dbb9e

# Incorrect
image: mysql:8.0
image: mysql:latest
```

To refresh digests after a Docker update:
```bash
docker pull <image>:<tag>
docker inspect <image>:<tag> --format '{{index .RepoDigests 0}}'
```

---

## 7. Auto-Merge Policy

**Auto-merge is disabled.** No workflow automatically approves or merges Dependabot PRs.

### Conditions required before reconsidering auto-merge

1. Branch protection rulesets must be enforceable on this repository (currently unavailable on the private plan).
2. Required status checks must be configured and blocking.
3. At least one month of clean, human-reviewed grouped-update history must exist.

### If those conditions are met, the permitted expansion order is

1. npm **development-only** patch updates (e.g., `vite`, `@playwright/test`) — first.
2. npm **production** patch updates — after a further month of clean dev-only history.
3. Everything else (Actions, Python, Docker, all minors, all security updates, all majors) — **never auto-merge**.

---

## 8. Risks and Mitigations

| Risk | Mitigation |
|---|---|
| Docker digest mismatch | Dependabot advances both tag and digest atomically; verify compose config in CI |
| Exact Python pins miss transitive updates | Accepted tradeoff; add `pip-compile` in a future dedicated PR when needed |
| Grouped npm PR obscures regression source | Split production/dev groups; CI must pass before merge |
| npm merge triggers production deploy | `deploy.yml` only triggers on `main`; require CI green before squash-merge |
| Security update arrives mid-cycle | Security PRs bypass all cooldowns; handle per §3 SLA regardless of window |
| Major upgrades are not surfaced as routine PRs | Run the explicit quarterly npm, Python, Docker, and Actions discovery checklist |

---

## 9. Rollback Guidance

### npm rollback

```bash
# Create a revert commit and open or update a normal pull request
git revert <merge-commit-sha>
# OR restore an exact version:
npm install --save-exact <package>@<previous-version>
npm ci   # in CI
```

### Python rollback

```
# In cdn/scripts/requirements.txt, change the pinned version back
boto3==<previous-version>
botocore==<previous-version>
```

### Docker rollback

```yaml
# In docker-compose.yml, restore the previous tag and digest from git history
image: mysql:8.0.41@sha256:<previous-digest>
```

### GitHub Actions rollback

Revert the SHA in the affected workflow file via a PR; GitHub Actions will immediately use the reverted SHA on the next run.

---

## 10. Ecosystem Quick Reference

| Ecosystem | Manifest | CI validation job | Dependabot group |
|---|---|---|---|
| npm production | `package.json` / `package-lock.json` | `frontend` | `npm-production-patch-minor` |
| npm development | `package.json` / `package-lock.json` | `frontend` | `npm-development-patch-minor` |
| GitHub Actions | `.github/workflows/*.yml` | `deployment` | `actions-patch-minor` |
| Python (pip) | `cdn/scripts/requirements.txt` | `python-deps` | `pip-patch-minor` |
| Docker | `docker-compose.yml` / `Dockerfile` | `docker-deps` | _(ungrouped)_ |
