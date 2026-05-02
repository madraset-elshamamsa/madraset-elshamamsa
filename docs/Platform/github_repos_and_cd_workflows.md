## - Goal: host the code and the content on GitHub repo(s)

- Added value: collaboration, version control, DevEx, AI development, CI, automated deployment …

- Scope:
  - **Automatic deployment on merging a PR**

  - Security (key management)

  - Static analysis (in case of open-sourcing)

## Implementation Plan

### 1. Repository & Folder Structure

.
├── .github => what we have now
├── cdn/ => only README about the format and folder structure in R2 + scripts to upload / download
│ ├── README.md
│ └── scripts/
├── content/ => to be curated based on what we have on R2
├── db_migrations/ => To Do
├── docs/ => what we have now, to be filtered later on
├── madraset-elshamamsa.com/ => what we have now and not in .gitignore
├── .dockerignore
├── .gitignore
├── AGENTS.md
├── CLAUDE.md
├── docker-compose.yml
├── Dockerfile
└── README.md => TBD

The following will be excluded:

1. `/manhag` => to be uploaded to Google Drive instead
2. `/others` => same
3. `2169291_shamamsa.sql` => does not make sense, will be managed by db_migrations

Questions:

1. Do we need to backup here the static assets (audio / downloads / fonts / images / videos)? Or storing on R2 is enough?

- **Code (`madraset-elshamamsa.com`)**:
  - Contains core logic, backend scripts, and platform documentation.
  - Examples: `.php` root files (excluding content), `api/`, `php/`, `database/`, `docs/`, `common/`.
  - Also contains `css/` and `js/` source code, but these will be served from the CDN in production.

- **Content (`content`)**:
  - Contains everything apart from code and assets (e.g., text, HTML files, or Markdown files for content).
  - Examples: `articles/`, `A3iad/`, `BibleBook/`, `QuizGame/`, `al7an/`, `manhag/`, `verseOfTheDay/`.

- **Assets & Static Files CDN (Cloudflare R2)**:
  - Hosts all heavy media to maintain a reasonable repo size.
  - Also serves static code files to reduce server load.
  - Examples: `images/`, `img/`, `cards/`, `font/`, icons (`apple-touch-icon.png`, `favicon.ico`), `css/`, `js/`.
  - Accessible via a subdomain: `assets.madraset-elshamamsa.com`.

### 2. CI/CD Workflows (GitHub Actions)

- **Code Repo - Deployment Pipeline**:
  - Trigger: Push to `main` branch.
  - Job 1: Push static assets (`css/`, `js/`) to Cloudflare R2 via Wrangler or R2 API.
  - Job 2: Deploy backend PHP code to the expected hosting provider (e.g., Awardspace, Render) via FTP, SSH, or Deploy Hooks.
- **Content Repo - Sync Pipeline**:
  - Trigger: Push to `main` branch.
  - Job: Trigger a repository dispatch event in the Code Repo to pull the latest content into the hosting environment, or sync content directly using hosting provider APIs.

### 3. Security & Key Management

- Ensure `.env` files and config/credentials are in `.gitignore`.
- Store Cloudflare API Tokens, Hosting Deploy Hooks, and DB credentials securely in GitHub Environment Secrets.

### 4. Static Analysis (CI)

- Integrate GitHub Actions for automated static analysis (e.g., PHPStan, ESLint) that run on Pull Requests.
- Branch protection rules: require these jobs to pass before allowing merging to `main`.
