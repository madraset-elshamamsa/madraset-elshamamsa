# Skill: docs-architect

## When To Use

- Creating or updating any file under `docs/`
- After completing a migration, deployment, or structural code change
- When asked to write an implementation plan, decision record, or rollout checklist
- When turning a conversation, issue, or task into a reusable document
- When docs are out of sync with current scripts or infrastructure

## What This Skill Does

Produces structured, consistent, reusable documentation that stays aligned with the
repo's actual state — not idealized plans.

## Process

1. **Read before writing.** Check `docs/` for an existing file on the topic before
   creating a new one. Prefer updating over duplicating.
2. **Choose the right doc type** from the list below.
3. **Write in the repo's voice**: plain prose, short paragraphs, concrete commands,
   no fluff.
4. **Link laterally.** If the doc references a script, migration, or workflow, link
   to it directly.
5. **Leave a "Last updated" note** at the top if the doc is time-sensitive
   (migration status, deployment config).

## Doc Types

| Type                  | When to use                                   | Location                   |
| --------------------- | --------------------------------------------- | -------------------------- |
| Architecture overview | Explaining a subsystem or major component     | `docs/Platform/`           |
| Migration plan        | Step-by-step plan for an in-flight migration  | `docs/Platform/`           |
| Decision record       | Why a significant choice was made             | `docs/Platform/decisions/` |
| Rollout checklist     | Steps required to safely deploy or release    | `docs/Platform/`           |
| Glossary / reference  | Terms, URL conventions, naming rules          | `docs/Platform/`           |
| Post-change summary   | What changed, what was verified, what remains | Inline in PR or `docs/`    |

## Structure Template

```markdown
# [Title]

> Last updated: YYYY-MM-DD | Status: [Draft / Active / Superseded]

## Summary

One or two sentences. What is this and why does it exist?

## Context

What situation or problem does this address?

## Details

The actual content. Use headers for long docs. Use tables for comparisons.

## Related Files

- Link to relevant scripts, workflows, or other docs

## Open Questions / Risks

Anything unresolved that a future reader should know.
```

## Safe / Unsafe Areas

- Safe: creating or updating docs under `docs/`
- Review-first: updating `AGENTS.md` or root-level AI guidance files
- Out of scope: editing code, scripts, or content files — this skill is docs-only

## Verification Steps

- Confirm links to referenced files are valid paths in the repo
- Confirm the doc doesn't contradict a more recent file in the same folder
- For migration/rollout docs: confirm steps match the current script behavior

## Definition Of Done

- Doc is in the correct location and format
- It references (not duplicates) related existing docs
- Any code commands in the doc are copy-pasteable and accurate
- If replacing an older doc: old file is either removed or marked Superseded
