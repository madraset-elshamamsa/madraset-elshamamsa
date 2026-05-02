# Skill: content-ops

## When To Use

- Editing, cleaning, or reorganizing files under `content/`, `manhag/`, or `others/`
- Turning raw source material into clean Markdown
- Generating metadata, lesson summaries, or curriculum checklists
- Fixing naming inconsistencies across content files or folders
- Spotting duplicated content or mismatched asset references

## What This Skill Does

Helps manage the content and learning-material layer of the repo safely.
Prevents silent bulk edits to source-of-truth content.
Treats binary files (PDFs, images, office files) as read-only unless explicitly told otherwise.

## Process

1. **Inventory before editing.** For any folder-level task, list affected files
   and state their types before touching anything.
2. **Treat `.md` files as source of truth.** Do not bulk-rewrite Markdown content
   without showing a diff or sample first.
3. **Never auto-edit binaries.** PDFs, images, and office files require explicit
   instruction per file.
4. **Propose naming changes as a list** before renaming. Never rename silently.
5. **Flag duplicates; do not delete them.** Present duplicates for human review
   before any removal.
6. **Keep language and terminology consistent** with the existing content voice.
   Do not normalize Arabic/English mixing without explicit instruction.

## Safe / Unsafe Areas

| Area                                                  | Status                                       |
| ----------------------------------------------------- | -------------------------------------------- |
| Reading and summarizing Markdown                      | Safe                                         |
| Fixing typos or formatting in `.md`                   | Safe with diff shown                         |
| Generating metadata or checklist from content         | Safe                                         |
| Bulk rename of files                                  | Review-first — propose list before executing |
| Rewriting content sections                            | Review-first — show before/after             |
| Moving or deleting files under `manhag/` or `others/` | High-risk — require explicit confirmation    |
| Editing PDFs, images, Word/Excel files                | Out of scope — flag for manual handling      |

## Naming Conventions

When proposing file or folder renames, follow these principles:

- Use lowercase with hyphens for Markdown: `lesson-title.md`
- Keep language prefix if mixed-language content uses one (e.g. `ar-`, `en-`)
- Match the naming pattern already present in the same folder

## Definition Of Done

- No binary files were silently modified
- Any renamed files are listed before and after
- Markdown changes are shown as a diff or sample before bulk application
- Duplicates are flagged in a list, not auto-deleted
- Asset references in Markdown still resolve after any rename
