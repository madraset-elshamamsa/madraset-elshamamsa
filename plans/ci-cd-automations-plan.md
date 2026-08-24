# Idea

Have a CI workflow (on PR to main) and a CD workflow (on push to main) + some automations (e.g. by scripts)

## CI Workflow

`ci.yml`

### ✅ 1. CSS / JS

1. Use path filters to check Vite-related updates (e.g. `.js`, `.css`).
2. Run `npm ci` and `npm run build` to build the assets.

### ✅ 2. PHP

1. PHP lint/static-analysis (e.g. PHPStan)

## CD Workflow

### 1. CSS / JS

✅ Build: as previously described in the CI workflow.

Deploy:

1. Use path filters to sync Vite build files (e.g. `.js`, `.css`, `.map`) to R2 bucket (OIDC if possible instead of long-lived tokens).
2. ✅ Upload manifest file to Awardspace (e.g. `manifest.json`) by FTP so that Awardspace uses the new manifest.

### 2. Awardspace Deployment

1. ✅ Use path filters to sync Awardspace files (e.g. `.php`, `.htaccess` ...) using FTP.
2. Maybe save these files in some manifest file.

## Other Automations

### 1. R2 (assets) management

1. Make cdn local folder a sync of the R2 bucket (using [`rclone`](https://github.com/rclone/rclone) or similar tool like R2 API or wrangler CLI)
2. Make local development environment (Docker) uses the local cdn folder as the source for assets (instead of R2 bucket). With a flag to switch between local and R2 bucket for assets.

### 2. Image optimization

1. Script to optimize images (e.g. to WebP using Squoosh / Vie).
2. Maybe automatically by hooks if we try to sync images

### 3. Content management

1. Use either a script or a CI pipeline to view and upload the content of the content repo as HTML
2. See [this sheet](https://docs.google.com/spreadsheets/d/1tPNxuK2Zf2QUSUFuUiNMTOAQYbSoPPdriz-jsvAijys/edit?gid=0#gid=0) and revisit after Zico enhancements

### 4. Variable daily posts automation

Automate the daily posts that depend on the season => DB migration to apply and DB migration to restore original

### 5. SoundCloud sync banner

Sync new uploads from SoundCloud in a banner

### 6. ✅ Dependabot

Automatic fix PRs

## Ask Zico

Out of scope for now, probably will be moved to another repo
