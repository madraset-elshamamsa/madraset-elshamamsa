# Skill: php-site-maintainer

## When To Use

- Any task editing files under `madraset-elshamamsa.com/`
- Frontend changes: templates, PHP includes, JS, CSS, or Vite-managed assets
- Bug fixes, layout updates, or content adjustments in the site layer
- Asset pipeline changes via `package.json` or Vite config

## What This Skill Does

Keeps edits inside `madraset-elshamamsa.com/` safe, scoped, and verifiable.
Avoids broad refactors. Respects legacy patterns unless a cleanup is explicitly requested.

## Process

1. **Read the surrounding code first.** Understand the existing pattern before
   proposing a change. This is a legacy-tolerant codebase — do not normalize it
   without explicit instruction.
2. **Identify the narrowest change** that solves the problem.
3. **Check asset impact.** If touching any file that affects compiled output
   (JS, CSS, images), note that a build verification is required.
4. **Do not touch `node_modules/`** under any circumstance.
5. **Flag non-obvious side effects**: shared includes, global CSS rules, PHP
   functions used across templates.
6. **Run or recommend the build check** before declaring done.

## Safe / Unsafe Areas

| Area                          | Status                                            |
| ----------------------------- | ------------------------------------------------- |
| PHP templates / includes      | Safe with scoped edits                            |
| CSS / JS source files         | Safe — requires build check                       |
| Vite config (`vite.config.*`) | Review-first                                      |
| `package.json` scripts        | Review-first                                      |
| Asset output paths / CDN URLs | High-risk — coordinate with r2-migration-operator |
| Bulk template search/replace  | High-risk — require diff review first             |

## Verification Steps

```bash
cd madraset-elshamamsa.com
npm run build
```

- Confirm build completes without errors
- Spot-check at least one affected page if possible
- For asset path changes: confirm output URLs match expected CDN conventions

## Editing Rules

- Preserve existing naming conventions (file names, PHP function names, CSS class names)
  unless normalization is the explicit goal
- Do not introduce new dependencies without discussion
- Keep PHP changes backward-compatible with the existing include/require structure
- Do not silently upgrade or refactor legacy patterns during a bug fix

## Definition Of Done

- Change is scoped to the minimum required files
- `npm run build` passes
- No unintended side effects on shared includes or global styles
- If asset paths changed: r2-migration-operator skill consulted
