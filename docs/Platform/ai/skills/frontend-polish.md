# Skill: frontend-polish

## When To Use

- Tasks involving UI/UX improvements, visual cleanup, or "polish".
- Tasks affecting Vite-managed assets: `frontend/app.js`, `frontend/app.scss`, or files in `madraset-elshamamsa.com/css/`.
- Implementing or fixing responsiveness, RTL (Right-to-Left) layouts, or dark mode.
- Updating or adding components using MDB (Material Design for Bootstrap).
- Optimizing CSS/JS delivery or refining PurgeCSS configurations.

## What This Skill Does

Ensures that frontend changes are modern, high-quality, and align with the platform's "premium" design goals while maintaining compatibility with the Vite build system and RTL requirements.

## Process

1.  **Analyze current UI**: Use browser tools or subagents to inspect current layout, spacing, and colors.
2.  **Verify RTL Support**: This is an Arabic-first platform. Every UI change must be verified in RTL mode. Check for proper mirroring of margins, padding, and icons.
3.  **Use Design System Tokens**: Prefer existing variables in `shamamsa-mef-common.css` or `frontend/app.scss` over ad-hoc hex codes.
4.  **Audit Responsiveness**: Test on mobile, tablet, and desktop breakpoints.
5.  **Build and Validate**: Always run the Vite build process to ensure manifest generation and asset bundling work correctly.
6.  **PurgeCSS Safety**: If adding new dynamic classes or using new MDB components, ensure they are not accidentally purged by checking `vite.config.js` or `postcss.config.js`.

## Safe / Unsafe Areas

| Area | Status |
| :--- | :--- |
| `frontend/app.js`, `frontend/app.scss` | **Safe** — Primary entry points for modern UI logic/styles. |
| `madraset-elshamamsa.com/css/` | **Safe** — Legacy/common styles. Edit with caution for global impact. |
| `madraset-elshamamsa.com/js/` | **Safe** — Legacy JS. Use sparingly in favor of `frontend/app.js`. |
| `vite.config.js` | **Review-first** — Affects asset delivery and CDN prefixes. |
| `mdb-ui-kit` (node_modules) | **Strictly Off-limits** — Never edit directly. |
| Image/Media paths | **High-risk** — Must coordinate with `r2-migration-operator`. |

## Verification Steps

### Local Build Check
```powershell
cd madraset-elshamamsa.com
npm run build
```
Verify that `build/manifest.json` is updated and contains the correct asset mappings.

### Visual & RTL Review
- Check layouts in Chrome/Firefox dev tools in RTL mode.
- Verify that common color variables from `shamamsa-mef-common.css` are preserved.
- Use `npm run dev` for HMR-based rapid iteration if the local environment allows.

## Editing Rules

- **Respect Typography**: Use the established font stacks (Inter, Roboto, Outfit) as defined in the design system.
- **Micro-animations**: Favor subtle CSS transitions for hover states and interactive elements.
- **RTL Mirroring**: Use logical properties (e.g., `margin-inline-start` instead of `margin-left`) where supported, or provide explicit `.rtl` overrides.
- **Keep it Clean**: Avoid `!important` unless overriding external library styles that cannot be targeted otherwise.

## Definition Of Done

- UI is visually "polished" (spacing, colors, interactions feel premium).
- Layout is fully responsive and RTL-compliant.
- `npm run build` passes and artifacts are generated in `build/`.
- No new linting errors or console warnings introduced.
- Cross-browser compatibility verified for main components.
