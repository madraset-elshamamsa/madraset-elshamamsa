# Local Development Setup

> Last updated: 2026-05-07 | Status: Active

## Summary

Use Docker Compose as the default local development environment. It runs PHP,
Apache, MySQL, and phpMyAdmin locally while continuing to load production CDN
assets by default.

This keeps setup small:

```text
Browser
  -> http://localhost:8080
  -> Docker Apache + PHP
  -> Docker MySQL seeded from 2169291_shamamsa.sql
  -> assets.madraset-elshamamsa.com for images, CSS, and JS by default
```

Laragon can still work, but it is no longer the recommended first path because
Docker avoids host-level PHP, Apache, MySQL, virtual-host, and module setup.

## Prerequisites

- Docker Desktop
- Node.js only if you plan to work on Vite-managed CSS or JavaScript
- A local SQL dump at the repo root: `2169291_shamamsa.sql`

The SQL dump is ignored by Git. Refresh it manually from production when you
need current data.

## First Run

From the repo root:

```powershell
docker compose up --build
```

Open:

- Site: `http://localhost:8080`
- phpMyAdmin: `http://localhost:8081`
- MySQL from host tools: `localhost:3307`

The Compose stack creates:

| Service      | Purpose                | Local endpoint          |
| ------------ | ---------------------- | ----------------------- |
| `web`        | Apache + PHP site      | `http://localhost:8080` |
| `db`         | MySQL 8 local database | `localhost:3307`        |
| `phpmyadmin` | Database inspection    | `http://localhost:8081` |

## Database Defaults

The local Docker database uses:

| Setting                 | Value            |
| ----------------------- | ---------------- |
| Host from PHP container | `db`             |
| Host from Windows tools | `localhost:3307` |
| Database                | `shamamsa_db`    |
| User                    | `user`           |
| Password                | `password`       |
| Root password           | `root_password`  |

On first startup, MySQL imports `2169291_shamamsa.sql` into `shamamsa_db`.

MySQL only auto-imports files when its data volume is empty. To rebuild the
local database from a refreshed dump:

```powershell
docker compose down -v
docker compose up --build
```

This deletes only the Docker-managed local database volume, not production data.

## Application Configuration

The app reads DB settings through `madraset-elshamamsa.com/php/secrets_loader.php`.

Normal resolution order:

1. `madraset-elshamamsa.com/php/secrets.php`, if present.
2. Environment variables such as `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS`.
3. Local fallback defaults for non-Docker setups.

Docker sets `SECRETS_ENV_PRECEDENCE=1`, so the environment variables in
`docker-compose.yml` win even if a local `secrets.php` exists. You do not need to
move your production/manual `secrets.php` out of the way to run the Docker stack.

For production or a manual local setup, copy:

```powershell
Copy-Item madraset-elshamamsa.com\php\secrets.example.php madraset-elshamamsa.com\php\secrets.php
```

Then edit `secrets.php` locally. Never commit it.

## CDN And Frontend Assets

Local PHP pages use production CDN assets by default:

- `https://assets.madraset-elshamamsa.com/static-js-css/...`
- `https://assets.madraset-elshamamsa.com/images/...`
- `https://assets.madraset-elshamamsa.com/videos/...`

That means normal PHP work does not require `npm run dev`.

## Optional Vite Dev Server

Use Vite only when editing `madraset-elshamamsa.com/frontend/` assets.

In one terminal:

```powershell
cd madraset-elshamamsa.com
npm install
npm run dev
```

From the repo root, opt the PHP site into local Vite assets by creating this
ignored marker file:

```powershell
New-Item madraset-elshamamsa.com\.vite-dev -ItemType File
```

Refresh `http://localhost:8080`. The PHP helper will load:

- `http://localhost:5173/@vite/client`
- `http://localhost:5173/frontend/app.js`

When you are done with Vite, remove the marker file:

```powershell
Remove-Item madraset-elshamamsa.com\.vite-dev
```

The site then returns to production CDN assets.

## Production CDN Or Database

Using the production CDN locally is the default and is safe for normal browsing.

Using the production database directly is possible but should be explicit:

1. Create or edit local `madraset-elshamamsa.com/php/secrets.php`.
2. Set the DB fields to the production database credentials.
3. Avoid testing writes such as account edits, progress changes, quizzes, signup,
   login side effects, or admin-like actions unless you intentionally want to
   affect production.

The safer default is a local database seeded from a production export.

## Refreshing The Local Dump

Export from production phpMyAdmin when you need current data:

1. Open the AwardSpace control panel.
2. Open phpMyAdmin.
3. Select database `2169291_shamamsa`.
4. Export as SQL, preferably gzip-compressed.
5. Save the dump outside Git or replace the ignored root `2169291_shamamsa.sql`.

If you downloaded a gzip file, decompress it before Docker import:

```powershell
gzip -d export.sql.gz
Move-Item export.sql 2169291_shamamsa.sql -Force
docker compose down -v
docker compose up --build
```

## Quick Start

First time:

- [x] Confirm Docker Desktop is running.
- [x] Confirm `2169291_shamamsa.sql` exists at the repo root.
- [x] Run `docker compose up --build`.
- [x] Open `http://localhost:8080`.
- [x] Open `http://localhost:8081` if you need to inspect the database.

Later sessions:

- [x] Run `docker compose up`.
- [x] Open `http://localhost:8080`.

Frontend sessions:

- [ ] Run `npm run dev` from `madraset-elshamamsa.com`.
- [ ] Create `madraset-elshamamsa.com/.vite-dev`.
- [ ] Remove `.vite-dev` when done.

## Troubleshooting

| Symptom                                      | Likely cause                                                               | Fix                                                                                       |
| -------------------------------------------- | -------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------- |
| `http://localhost:8080` does not load        | Containers are stopped                                                     | Run `docker compose up --build`                                                           |
| Database connection error                    | DB container is still starting, dump import failed, or credentials changed | Check `docker compose logs db`; confirm `docker-compose.yml` DB values match PHP env vars |
| Production data not updated locally          | MySQL volume already exists                                                | Run `docker compose down -v`, then `docker compose up --build`                            |
| MySQL port conflict                          | Another local MySQL uses `3307`                                            | Change `3307:3306` in `docker-compose.yml`                                                |
| CSS/JS points to localhost:5173 unexpectedly | `.vite-dev` marker exists                                                  | Remove `madraset-elshamamsa.com/.vite-dev`                                                |
| CSS/JS points to CDN during frontend work    | Vite marker missing                                                        | Create `madraset-elshamamsa.com/.vite-dev`                                                |
| `.htaccess` rules fail                       | Apache config/module issue                                                 | Rebuild with `docker compose up --build`                                                  |

## Optional Laragon Setup

Laragon is still a valid alternative if you prefer native Windows services.
Use it only if Docker is unavailable or too heavy for your machine.

Recommended Laragon shape:

```text
Browser
  -> http://shamamsa.test
  -> Laragon Apache + PHP
  -> Laragon MySQL local database
  -> production CDN assets by default
```

Key steps:

1. Install Laragon Full.
2. Use PHP 8.2 or newer.
3. Confirm Apache modules `rewrite`, `headers`, and `deflate` are enabled.
4. Create a junction:

   ```powershell
   New-Item -ItemType Junction `
     -Path "C:\laragon\www\shamamsa" `
     -Target "C:\Users\Yoga\OneDrive\Desktop\MadrasetElShamamsa-2021\madraset-elshamamsa.com"
   ```

5. Create a local MySQL database named `2169291_shamamsa`.
6. Import `2169291_shamamsa.sql`.
7. Copy and edit `madraset-elshamamsa.com/php/secrets.example.php` to
   `madraset-elshamamsa.com/php/secrets.php`.
8. Open `http://shamamsa.test`.

Prefer Docker unless you have a specific reason to maintain a native Laragon
environment.
