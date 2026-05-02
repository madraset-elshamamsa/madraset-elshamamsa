# Local Development Setup

This guide sets up a **full local simulation** of the production backend using Laragon, so you can develop and test without touching the live site.

## Architecture overview

```
Browser  →  http://localhost  →  Laragon Apache (PHP 8.x)
                                      ↓
                              Laragon MySQL (local DB)
                                      ↓ (media/CDN assets)
                       assets.madraset-elshamamsa.com  (production CDN, used as-is)
```

JS/CSS assets are served from the production CDN by default.  
Only when you run `npm run dev` (optional) does the Vite dev server take over for HMR.

---

## Part 1 — Laragon configuration

### 1.1 Set the PHP version

The production server runs PHP 7.2. Target **PHP 8.2 or 8.4** locally (recommended upgrade path — see `docs/Platform/php-upgrade.md`).

1. Right-click the Laragon tray icon → **PHP → Version → select 8.2.x or 8.4.x**
2. Click **Start All** (or Reload Apache) in the Laragon panel

Verify in a terminal:

```bash
php -v
```

### 1.2 Enable mod_rewrite

The site's `.htaccess` file depends on `mod_rewrite`. Laragon ships with it but it must be confirmed on:

1. Open Laragon → Menu → **Apache → httpd.conf**
2. Search for `mod_rewrite` and confirm this line is **not** commented out:
   ```
   LoadModule rewrite_module modules/mod_rewrite.so
   ```
3. Also confirm `AllowOverride All` is set for the `www` directory (it is by default in Laragon).

### 1.3 Enable required Apache modules

The `.htaccess` also uses `mod_headers` (for CORS, CSP, cache rules) and `mod_deflate` (compression). Confirm in `httpd.conf`:

```
LoadModule headers_module modules/mod_headers.so
LoadModule deflate_module modules/mod_deflate.so
```

Both are enabled by default in Laragon Full. No action needed unless you see header-related issues.

---

## Part 2 — Point Laragon at the project

Laragon auto-discovers projects in its `www` folder (`C:\laragon\www\`).  
Instead of copying the project, create a **directory junction** (Windows symlink):

```powershell
# Run PowerShell as Administrator
New-Item -ItemType Junction `
  -Path "C:\laragon\www\shamamsa" `
  -Target "C:\Users\Yoga\OneDrive\Desktop\MadrasetElShamamsa-2021\madraset-elshamamsa.com"
```

Laragon will now:

- Detect the `shamamsa` folder automatically
- Create a virtual host entry: **`http://shamamsa.test`**
- Map it to your actual project files (live — no copy/sync needed)

> **Note:** If you prefer `http://localhost` as the URL, place the junction inside `C:\laragon\www\` directly as the root project. But `http://shamamsa.test` is cleaner and closer to production.

### 2.1 Update your Windows hosts file (automatic in Laragon)

Laragon automatically adds `shamamsa.test` to your Windows `hosts` file when you start it. No manual step needed.

---

## Part 3 — Database setup

### 3.1 Create the local database

Open Laragon → Menu → **Database** (opens HeidiSQL) → or go to `http://localhost/phpmyadmin`.

Create a new database:

- **Name:** `2169291_shamamsa`
- **Collation:** `utf8_general_ci`

### 3.2 Import the production dump

The repo contains a snapshot at `2169291_shamamsa.sql` (root of repo).

**Via phpMyAdmin:**

1. Open `http://localhost/phpmyadmin`
2. Select `2169291_shamamsa` database
3. Click **Import** tab → choose `2169291_shamamsa.sql` → click **Go**

**Via command line (faster for large dumps):**

```bash
# From the repo root
mysql -u root -p 2169291_shamamsa < 2169291_shamamsa.sql
# Laragon's default root password is empty — just press Enter
```

---

## Part 4 — Configure the application to use the local database

`Config.php` currently hardcodes production credentials. Update it to auto-detect local vs. production:

```php
<?php
// Detect local environment (Laragon virtual hosts or localhost)
$isLocal = isset($_SERVER['HTTP_HOST']) && (
    strpos($_SERVER['HTTP_HOST'], 'localhost') !== false ||
    substr($_SERVER['HTTP_HOST'], -5) === '.test'
);

if ($isLocal) {
    define('DB_SERVER',   'localhost');
    define('DB_USERNAME', 'root');
    define('DB_PASSWORD', '');            // Laragon default: no password
    define('DB_DATABASE', '2169291_shamamsa');
} else {
    define('DB_SERVER',   'pdb24.awardspace.net');
    define('DB_USERNAME', '2169291_shamamsa');
    define('DB_PASSWORD', 'Jesuslu3omdawy');
    define('DB_DATABASE', '2169291_shamamsa');
}

$db = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_DATABASE);
$db->set_charset("utf8");
?>
```

> This file contains production credentials — it's already excluded from git via `.gitignore` patterns. Do not add any separate `.env` file for this; the approach above is self-contained.

---

## Part 5 — Verify the site works

1. Start Laragon → click **Start All**
2. Open a browser → go to **`http://shamamsa.test`**
3. The site should load using local PHP + local MySQL + production CDN assets

### Expected behaviour

| What            | Source                                 |
| --------------- | -------------------------------------- |
| PHP pages       | Laragon Apache (localhost)             |
| MySQL data      | Laragon MySQL (local)                  |
| CSS / JS bundle | CDN (`assets.madraset-elshamamsa.com`) |
| Images / audio  | CDN (`assets.madraset-elshamamsa.com`) |
| Sessions / auth | Local (cookies, local DB)              |

> If you see a blank page or PHP errors, check `C:\laragon\www\shamamsa\tmp\` for logs, or enable display_errors temporarily by adding `ini_set('display_errors', 1);` at the top of any PHP page.

---

## Part 6 — Keeping the local database in sync with production

### How to export from production (awardspace)

awardspace provides phpMyAdmin at their control panel. Log in and:

1. Go to **phpMyAdmin** in your awardspace control panel
2. Select database `2169291_shamamsa`
3. Click **Export** tab
4. Method: **Custom**
5. Format: **SQL**
6. Under **Output**: tick **Save output to a file**, compression: **gzip**
7. Under **Data**: untick `CREATE DATABASE` (you only need the data, not the DB creation statement)
8. Click **Go** → downloads a `.sql.gz` file

### Import into local MySQL

```bash
# Decompress then import:
gunzip -c export.sql.gz | mysql -u root -p 2169291_shamamsa

# Or via phpMyAdmin: Import tab → select .sql.gz file directly (phpMyAdmin handles decompression)
```

Replace the repo's `2169291_shamamsa.sql` with the new dump if you want to keep it updated:

```bash
# From repo root — overwrite the existing dump
gunzip -c export.sql.gz > 2169291_shamamsa.sql
```

### Sync frequency recommendations

| Situation                            | What to sync                          |
| ------------------------------------ | ------------------------------------- |
| Starting a new feature               | Full export from production           |
| Routine local testing                | Once per week, or when schema changes |
| After a production schema change     | Immediately (re-import)               |
| When debugging a user-reported issue | Full export to replicate exact state  |

> **Tip:** You only need a full sync when production data or schema changes. For purely PHP/UI work, your existing local snapshot is sufficient.

### What does NOT need syncing

- **Media files** (images, audio, PDFs) → served from CDN, no local copy needed
- **Vite build artifacts** → served from CDN
- **Session data** → not in the DB

---

## Part 7 — Optional: Vite dev server (for CSS/JS work only)

Skip this section entirely if you're only working on PHP. CDN assets will load fine.

When you want live HMR for `app.scss` or `app.js` changes:

```bash
cd madraset-elshamamsa.com
npm install     # first time only
npm run dev     # starts Vite at http://localhost:5173
```

The `vite.php` helper automatically detects that you're on `shamamsa.test` (a `.test` domain) and switches from CDN URLs to the local Vite server. No configuration needed.

Stop the Vite server when you're done — the site falls back to CDN assets seamlessly.

---

## Quick-start checklist

For your first time:

- [ ] Laragon installed and running
- [ ] PHP version set to 8.2 or 8.4
- [ ] Junction created: `C:\laragon\www\shamamsa` → project folder
- [ ] Database `2169291_shamamsa` created in local MySQL
- [ ] SQL dump imported
- [ ] `Config.php` updated with environment-aware logic
- [ ] Site loads at `http://shamamsa.test`

For subsequent sessions:

- [ ] Click **Start All** in Laragon → done

---

## Troubleshooting

| Symptom                              | Likely cause                               | Fix                                                                |
| ------------------------------------ | ------------------------------------------ | ------------------------------------------------------------------ |
| Blank page                           | PHP error hidden                           | Add `ini_set('display_errors', 1);` at top of the failing PHP file |
| Database connection error            | Wrong credentials or DB not created        | Check `Config.php` local branch; verify DB name in phpMyAdmin      |
| CSS/JS not loading                   | Vite server not running + CDN unreachable  | Check internet connection; or run `npm run dev`                    |
| `.htaccess` rules not working        | `mod_rewrite` disabled                     | Check `httpd.conf` — `LoadModule rewrite_module` must be active    |
| `http://shamamsa.test` not resolving | Laragon hosts entry not added              | Restart Laragon as Administrator                                   |
| Images broken                        | Expected — local articles media not synced | Normal. Media is on CDN; only visible if internet-connected        |
