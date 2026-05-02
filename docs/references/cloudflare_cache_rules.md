# Cloudflare Cache Rules Guide

To achieve the "Pseudo-SSG" performance level, follow these steps in your Cloudflare Dashboard for **madraset-elshamamsa.com**.

## 1. Article Cache Rule (The "SSG" Core)

This rule tells Cloudflare to cache the pre-rendered PHP output as if it were a static HTML file.

- **Rule Type**: Cache Rules (or Page Rules if older version)
- **Field**: `URI Path`
- **Operator**: `starts_with`
- **Value**: `/articles/Al7an/` (Repeat for `/articles/Wa3zat/`)
- **Cache Setting**: `Eligible for cache`
- **Edge Cache TTL**: `1 Year` (Ignore headers and cache for a long time)
- **Browser Cache TTL**: `1 Hour` (Allows you to push updates to users within an hour, or sooner with manual purge)

## 2. Dynamic API Bypass (CRITICAL)

Ensure the dynamic hydration APIs are NEVER cached, otherwise users will see each other's "Liked" status or stale counters.

- **Field**: `URI Path`
- **Operator**: `starts_with`
- **Value**: `/api/`
- **Cache Setting**: `Bypass cache` (or `Dynamic`)

## 3. How to Update Content (Manual Invalidation)

When you update a Ta2amol in the database (e.g., fixing a typo in the text), you must tell Cloudflare to "forget" the old version:

1.  Log in to **Cloudflare**.
2.  Go to **Caching** > **Configuration**.
3.  Click **Custom Purge**.
4.  Enter the URL of the specific article:
    - `https://madraset-elshamamsa.com/articles/Al7an/3aginetElBashareya.php`
5.  Cloudflare will then fetch the fresh version from your backend on the next user visit and re-cache it for another year.
