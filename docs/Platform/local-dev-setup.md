# Local Development Setup

> Last updated: 2026-08-09 | Status: Active

## Summary

Use Docker Compose as the default local development environment. It runs PHP,
Apache, MySQL, phpMyAdmin, and the Vite dev server. The pinned Ask Zico Worker is an
optional Compose profile; a normal PHP or frontend contribution does not require its credentials.

If Docker is too heavy for your machine, [Local Preview Without Docker](local-preview.md) is a lighter option that uses PHP's built-in server and a local MySQL.

For the current Ask Zico runtime boundary, caller roles, and maintenance workflow, see [Ask Zico Technical Overview](ask-zico-overview.md) and [Ask Zico Operations](ask-zico-operations.md). The assistant is launched; older private-beta terminology in historical records is not current operating guidance.

This keeps setup small:

```text
Browser
  -> http://localhost:8080
  -> Docker Apache + PHP
  -> Docker MySQL seeded from 2169291_shamamsa.sql
  -> Docker Vite at http://localhost:5173 for frontend assets
  -> optional Docker Wrangler at http://localhost:8787 with --profile ask-zico-worker
```

Laragon can still work, but it is no longer the recommended first path because
Docker avoids host-level PHP, Apache, MySQL, virtual-host, and module setup.

## Prerequisites

| Requirement | Needed for | How to obtain it |
| --- | --- | --- |
| Docker Desktop | Default site environment | Install locally and confirm `docker compose version`. |
| `2169291_shamamsa.sql` | Full local site/database setup | Request it through approved private file storage; never commit it. |
| Node.js | Direct host Vite or Worker commands only | Install only if you will not use the Docker service. |
| Root `.env` | Ask Zico local PHP/Worker integration | Create from `.env.example` and retrieve values from Bitwarden. |
| `.local/ask-zico/worker/.dev.vars` | Ask Zico Worker development | Bootstrap the pinned standalone checkout, create from `.dev.vars.example`, and retrieve values from Bitwarden. |

See [Secrets and Local Files](secrets-and-local-files.md) for the complete
handling policy. The SQL dump is ignored by Git and should be refreshed only
through the approved private file process.

## Clean Clone Setup

1. Clone the repository and read [CONTRIBUTING.md](../../CONTRIBUTING.md).
2. Request the local SQL dump through approved private file storage and place it
   at the repository root as `2169291_shamamsa.sql`.
3. For ordinary PHP/frontend work, run Docker Compose as described below.
4. Only if changing Ask Zico, run the bootstrap command in
   [Repository Integration](ask-zico-integration.md), then create
   the ignored `.env` and `.local/ask-zico/worker/.dev.vars` files from their
   tracked examples and obtain required values from Bitwarden.
5. Confirm `git status` does not show secret files or the database dump before
   opening a pull request.

## First Run

From the repo root:

```powershell
docker compose up --build
```

Open:

- Site: `http://localhost:8080`
- phpMyAdmin: `http://localhost:8081`
- MySQL from host tools: `localhost:3307`
- Vite dev server: `http://localhost:5173`
- Assistant Worker when its profile is enabled: `http://localhost:8787/health`

The Compose stack creates:

| Service            | Purpose                       | Local endpoint          |
| ------------------ | ----------------------------- | ----------------------- |
| `web`              | Apache + PHP site             | `http://localhost:8080` |
| `db`               | MySQL 8 local database        | `localhost:3307`        |
| `phpmyadmin`       | Database inspection           | `http://localhost:8081` |
| `vite`             | Vite-managed frontend assets  | `http://localhost:5173` |
| `assistant-worker` | Optional pinned Worker via `--profile ask-zico-worker` | `http://localhost:8787` |

The Node services use Docker-managed `node_modules` volumes so native packages
such as Wrangler's `workerd` and esbuild are installed for Linux inside the
container, not reused from Windows host installs. They use Debian-based Node
images because Wrangler's `workerd` binary does not run reliably in Alpine/musl
containers. The assistant Worker dev image also installs `ca-certificates` so
local `workerd` can verify HTTPS connections for remote bindings and model API
calls.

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

Ask Zico is optional for ordinary site work. When changing it, follow [Secrets and Local Files](secrets-and-local-files.md), create a root `.env` file from `.env.example`, and set the PHP-facing secrets:

```text
ASSISTANT_WORKER_BASE_URL=http://assistant-worker:8787
ASSISTANT_PROXY_TOKEN=<strong random PHP proxy token>
ASSISTANT_IDENTITY_SECRET=<strong random HMAC secret>
```

The root `.env` file is ignored by Git. Turnstile keys are optional in local development because the challenge is adaptive and appears only after a suspicious network burst.

The Worker also needs its own ignored local secrets file:

```powershell
Copy-Item .local\ask-zico\worker\.dev.vars.example .local\ask-zico\worker\.dev.vars
```

Set `ASSISTANT_PROXY_TOKEN` to the same value as PHP, use a different `ASSISTANT_EVAL_TOKEN`, and configure separate public/evaluation provider credentials. The removed beta-token header is not supported; normal browser traffic never receives any Worker token.

Because the Docker `assistant-worker` service runs Wrangler inside a container,
host `wrangler login` credentials are not available inside that container by
default. For Docker-based Worker dev, set these ignored root `.env` values:

```text
CLOUDFLARE_ACCOUNT_ID=<your account id>
CLOUDFLARE_API_TOKEN=<worker/vectorize/kv/d1 capable dev token>
```

If you run `npm run dev` directly from `.local/ask-zico/worker` on the host instead,
normal `npx wrangler login` is enough.

The Worker uses Wrangler remote bindings for local development. The Worker code
still runs locally, but the bindings marked `remote: true` in
`.local/ask-zico/worker/wrangler.jsonc` connect to real Cloudflare resources for AI,
Vectorize, KV, and D1. Writes to those bindings affect the configured remote
resources.

### Remote-binding risk
 local Ask Zico calls as access to shared cloud services. Do not run ingestion, migrations, broad evaluations, or other write-capable operations without the required approval and a scoped verification plan.
 legacy floating chatbot posts to same-origin `/chatbot/chatbot.php`. This
keeps local Docker pages on `http://localhost:8080` from calling the production
PHP endpoint and triggering browser CORS preflight failures.

For production or a manual local setup, copy:

```powershell
Copy-Item madraset-elshamamsa.com\php\secrets.example.php madraset-elshamamsa.com\php\secrets.php
```

Then edit `secrets.php` locally. Never commit it.

## CDN And Frontend Assets

The Docker stack opts the PHP site into local Vite assets by setting
`VITE_DEV_SERVER=1` for the `web` container. Local PHP pages load:

- `http://localhost:5173/@vite/client`
- `http://localhost:5173/frontend/app.js`

Set `VITE_DEV_SERVER=0` in the root `.env` file if you want Docker PHP to use
production CDN assets instead.

Without Docker, local PHP pages use production CDN assets by default:

- `https://assets.madraset-elshamamsa.com/static-js-css/...`
- `https://assets.madraset-elshamamsa.com/images/...`
- `https://assets.madraset-elshamamsa.com/videos/...`

That means normal PHP work outside Docker does not require `npm run dev`.

## Optional Vite Dev Server

The Compose stack already runs Vite. Use this host workflow only when you are not
using Docker Compose for frontend assets.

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

## Assistant Worker Deployment

`docker compose up` starts a local Wrangler dev server only. It does not deploy
the Worker to Cloudflare.

Ask Zico owns Worker source and deployment in the standalone repository. Initial production
deployment is manual; this website repository never deploys it. Follow the pinned release's
`docs/deployment.md`, review every D1 migration separately, and obtain the required
`DEPLOY_APPROVED` gate before a production Wrangler command. Future CI/CD belongs behind a
protected environment in the standalone repository.

After an approved deploy, record the Worker URL in the website's secret configuration and
run the deterministic contract integration plus a production smoke test through the PHP
proxy. Do not change `scripts/ask-zico-pin.json` merely to match an unreviewed deployment.

For AwardSpace/PHP deployment, set these values in
`madraset-elshamamsa.com/php/secrets.php`:

```php
'ASSISTANT_WORKER_BASE_URL' => 'https://madraset-elshamamsa-assistant.<your-cloudflare-subdomain>.workers.dev',
'ASSISTANT_PROXY_TOKEN' => '<same value as the Worker ASSISTANT_PROXY_TOKEN secret>',
'ASSISTANT_IDENTITY_SECRET' => '<strong random HMAC secret>',
```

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

- [ ] Run `docker compose up`; the `vite` service starts automatically.
- [ ] If running without Docker, run `npm run dev` from
      `madraset-elshamamsa.com`.
- [ ] If running without Docker, create `madraset-elshamamsa.com/.vite-dev`.
- [ ] Remove `.vite-dev` when done.

Ask Zico sessions:

- [ ] Copy `.env.example` to `.env` and set `ASSISTANT_PROXY_TOKEN` plus `ASSISTANT_IDENTITY_SECRET`.
- [ ] Run the bootstrap command in [Repository Integration](ask-zico-integration.md).
- [ ] Copy `.local\ask-zico\worker\.dev.vars.example` to
      `.local\ask-zico\worker\.dev.vars`.
- [ ] Set the same proxy token in both files; use a separate evaluation token.
- [ ] Run `docker compose --profile ask-zico-worker up`.
- [ ] Open `http://localhost:8080/chatbot/ask-zico-page.php`.

## Troubleshooting

| Symptom                                                    | Likely cause                                                                     | Fix                                                                                                                 |
| ---------------------------------------------------------- | -------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------- |
| `http://localhost:8080` does not load                      | Containers are stopped                                                           | Run `docker compose up --build`                                                                                     |
| Database connection error                                  | DB container is still starting, dump import failed, or credentials changed       | Check `docker compose logs db`; confirm `docker-compose.yml` DB values match PHP env vars                           |
| Production data not updated locally                        | MySQL volume already exists                                                      | Run `docker compose down -v`, then `docker compose up --build`                                                      |
| MySQL port conflict                                        | Another local MySQL uses `3307`                                                  | Change `3307:3306` in `docker-compose.yml`                                                                          |
| CSS/JS points to localhost:5173 unexpectedly               | `.vite-dev` marker exists                                                        | Remove `madraset-elshamamsa.com/.vite-dev`                                                                          |
| CSS/JS points to CDN during frontend work                  | Vite marker missing                                                              | Create `madraset-elshamamsa.com/.vite-dev`                                                                          |
| Vite errors during Docker startup                          | Node dependencies are still installing or port `5173` is in use                  | Wait for install to finish, or stop the other Vite process                                                          |
| Assistant says settings are missing                        | Root `.env` proxy or identity secret is missing                                  | Set `ASSISTANT_PROXY_TOKEN` and `ASSISTANT_IDENTITY_SECRET`, then restart `web`                                              |
| Assistant Worker rejects requests                          | Worker `ASSISTANT_PROXY_TOKEN` does not match PHP                                | Match `.env` and `.local/ask-zico/worker/.dev.vars`, then restart Compose                                                   |
| Assistant Worker cannot start in Docker                    | Wrangler is not authenticated inside the container                               | Provide `CLOUDFLARE_ACCOUNT_ID` and `CLOUDFLARE_API_TOKEN` through ignored root `.env`                              |
| Worker or Vite reports missing native binaries             | Docker `node_modules` volume is stale or was created before dependency isolation | Run `docker compose down`, remove the affected `*_node_modules` Docker volume, then run `docker compose up --build` |
| Worker logs `workerd: not found` or spawn `workerd ENOENT` | The Worker is running in an Alpine/musl image or an old dependency volume        | Use the Debian-based Compose image, then recreate `assistant_worker_node_modules`                                   |
| Worker logs TLS certificate trust errors                   | Assistant Worker image is missing the system CA bundle or needs rebuilding       | Run `docker compose build assistant-worker`, then restart the service                                               |
| `.htaccess` rules fail                                     | Apache config/module issue                                                       | Rebuild with `docker compose up --build`                                                                            |

## Optional Laragon Setup

Laragon is still a valid alternative if you prefer native Windows services.
Use it only if Docker is unavailable or too heavy for your machine.
For the quickest no-Docker path (no Apache or virtual host setup), use the scripts in [Local Preview Without Docker](local-preview.md).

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
