# Local Preview Without Docker

> Last updated: 2026-12-05 | Status: Active

A lighter alternative to the Docker stack in [Local Development Setup](local-dev-setup.md), for machines where Docker is too heavy.

Uses Laragon (or any PHP 8.2+ and MySQL 8 on PATH) and Node.js. No Apache or virtual host setup.

## What runs

- PHP's built-in server serves `madraset-elshamamsa.com/` at http://localhost:8080
- The Vite dev server serves CSS/JS at http://localhost:5173, so frontend changes show up instantly
- A **local** MySQL database `shamamsa_local` with site content and no real user accounts

## Safety built in

- The scripts force the database to `127.0.0.1` / `shamamsa_local`, even if `php/secrets.php` holds production credentials.
- Email (Resend), push notifications (OneSignal) and Ask Zico are switched off for the preview.
  Forms that use PHP `mail()` are pointed at Laragon's Mailpit on `127.0.0.1:1025` (inbox at http://localhost:8025); if Mailpit isn't running they just fail.
- The content-only dump leaves out accounts, sessions, applications, grades, likes and eLearning learner/staff records (see `SENSITIVE_TABLES` in `scripts/anonymize_sql_dump.py`). `setup-db.ps1` warns if `BasicInfo` still has rows after import.
- Links to `https://madraset-elshamamsa.com/...` are rewritten to localhost so clicking around stays local. `assets.madraset-elshamamsa.com` (the CDN) is left alone.
- Nothing is deployed. Deploying still only happens when a PR is merged into `main`.

## One-time setup (about 5 minutes)

1. Start MySQL (in Laragon: **Start All**, or start only MySQL).
2. In PowerShell, from the repo folder (or any worktree):

   ```powershell
   .\scripts\local-preview\setup-db.ps1
   ```

   This makes a content-only copy of the newest `2169291_shamamsa.sql` and imports it into `shamamsa_local`.
   In a worktree, the full dump is found in the main checkout automatically; the content-only copy is written to the worktree.
   Run it again any time you want fresher content. Use `-RootPass` if your MySQL root user has a password, or `-Dump <file>` to import a specific content-only dump.

## Every time you want to preview

1. Open the branch you want to see. A worktree keeps your main checkout untouched:

   ```powershell
   git fetch origin
   git worktree add .worktrees\<name> origin/<branch-name>
   cd .worktrees\<name>
   ```

2. Start MySQL if it isn't running.
3. Run:

   ```powershell
   .\scripts\local-preview\start.ps1
   ```

   The first run in a new worktree installs `node_modules` with `npm ci`. The browser opens at http://localhost:8080. Press **Ctrl+C** to stop. Vite stops with it.

Options:

- `-NoVite` loads CSS/JS from the live CDN instead (only right if the branch has no frontend changes).
- `-NoBrowser` skips opening a browser tab.
- `-Port 8081` uses another port.

The script creates the gitignored `madraset-elshamamsa.com/.vite-dev` marker while Vite runs and removes it on exit. If the window is closed abruptly the marker may stay behind; delete it if a later Apache/Laragon run tries to load assets from `localhost:5173`.

## Limits

- No real user accounts. Sign up locally to test logged-in pages, eLearning scores and so on. Sign-up emails are not sent.
- Apache `.htaccess` rules (rewrites, caching, security headers) are not applied. Normal `.php` pages behave the same; only headers and rewritten URLs differ.
- Ask Zico answers won't work in the preview.
- PHP's built-in server handles one request at a time, so heavy pages can feel a bit slower than live.
