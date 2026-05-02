## Current situation

Hosting PHP backend on Awardspace Basic plan with around 60$ per year.
What other alternatives exist that are better in terms of:

1. Price
2. Performance
3. DevEx (e.g. integration with GitHub and easier CD)

## Impact of SSR to SSG Strategy

Based on the finalized [SSR to SSG strategy](../features/ssr_to_ssg.md), the frontend will be statically generated and heavily cached via Cloudflare. The PHP backend will no longer render full HTML pages, but will strictly serve as an API for dynamic data (e.g., likes, shares, notifications).

### Cost & Performance Benefits

- **Decreased Server Load:** The backend will handle only lightweight API requests, allowing us to comfortably provision a much smaller, cheaper instance or even utilize Free tiers without degrading performance.
- **Cheaper Frontend Hosting:** The static frontend can be split out and hosted entirely for free on edge networks like Cloudflare Pages, Netlify, Vercel, or GitHub Pages.

### Side Effects & Precautions

- **CORS Configuration:** Since the static frontend and the API backend will likely live on different domains (or subdomains), Cross-Origin Resource Sharing (CORS) headers must be configured properly on the PHP API to allow requests from the frontend.
- **Server Cold Starts:** PaaS free tiers (like Render's Free Web Service) often sleep after a period of inactivity. This could lead to an initial delay when a user triggers the very first dynamic API request after the server has idled (the frontend will load instantly, but the API call will stall until the backend wakes up).
- **Stateless Authentication:** If the legacy PHP code uses standard session cookies (`$_SESSION`), handling authentication across different domains can be tricky. We might need to migrate to a token-based authentication approach (like JWT).
- **Database Compatibility:** Render provides managed PostgreSQL but **does not provide managed MySQL**. If the application currently relies on MySQL (which is typical for Awardspace), we must either use a third-party managed MySQL database provider, run MySQL in a Docker container on Render, or migrate our data to PostgreSQL.
- **Ephemeral Storage:** Modern PaaS hosts like Render have ephemeral storage filesystems. Any user-uploaded files or generated media cannot be stored locally on the server; they must be stored on persistent volume storage or in an external object store like AWS S3 / Cloudflare R2.

## Options

### 1. Render

https://render.com/pricing

- Free tier for Web Services allows PHP (via Docker), but sleeps after 15 minutes of inactivity.
- Paid plans start at $7/mo (approx $84/year). This is slightly more expensive compared to the $60/year Awardspace plan, but it provides vastly superior DevEx (e.g., out-of-the-box GitHub integration, auto-deployments, and better scaling).
