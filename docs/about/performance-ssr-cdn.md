# Performance Strategy: SSR & Edge Caching

This article details the performance architecture of **Madraset El Shamamsa**, focusing on our custom Server-Side Rendering (SSR) engine and our "Edge-First" delivery strategy using Cloudflare.

## 1. Custom Server-Side Rendering (SSR) Engine

Instead of relying on a heavy, generic CMS, we built a lightweight, component-based SSR engine using PHP. This approach allows us to generate highly optimized HTML on the server, ensuring excellent SEO and fast First Contentful Paint (FCP) times.

### The Component Architecture

Our articles are constructed by assembling modular components. A single "generator" script orchestrates the page layout, ensuring every article follows a strict, uniform structure while pulling in dynamic content.

**Example: The "Sefr Summary" Generator**
The following code snippet demonstrates how an article page is composed of reusable blocks (`head`, `navbar`, `breadcrumb`, `body`, `footer`).

```php
<!-- generate-sefr-summary.php -->
<?php require("sefr-summary-start.php"); // Initialize context & metadata ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
    <?php require("sefr-summary-head.php"); // HTML Head with SEO tags ?>

    <body onload="initializePage();">
        <header>
            <?php require($_SERVER['DOCUMENT_ROOT'] . "/common/top-navbar.php"); ?>
        </header>

        <main>
            <!-- Modular Content Blocks -->
            <?php require($_SERVER['DOCUMENT_ROOT'] . "/common/breadcrumb.php"); ?>
            <?php require("sefr-summary-intro.php"); ?>
            <?php include("sefr-summary-body.php"); // The core article content ?>
            <?php include("sefr-summary-navigation.php"); ?>
        </main>

        <footer>
            <?php include($_SERVER['DOCUMENT_ROOT'] . "/common/footer.php"); ?>
        </footer>

        <?php include("sefr-summary-scripts.php"); // Defer non-critical JS ?>
    </body>
</html>
```

### Benefits of this Approach

1.  **Uniformity**: Every article is guaranteed to have the same layout, navigation, and script dependencies. Changing the footer in one file updates thousands of pages instantly.
2.  **Performance**: No database overhead for page structure—only for content retrieval. The PHP execution is minimal.
3.  **SEO**: Search crawlers receive fully rendered HTML immediately, without needing to execute JavaScript.

---

## 2. Hybrid Caching Strategy (CDN + Client Hydration)

To achieve sub-second load times globally, we combine aggressive Edge Caching with Client-Side Hydration.

### The "Pseudo-SSG" (Cached SSR) Pattern

For specific sections like **Ta2amolat**, we've shifted from purely dynamic SSR to a "Pseudo-SSG" model.

1.  **Static Backends**: Individual article files (e.g., `3aginetElBashareya.php`) are refactored to remove all user-specific logic (Session checks, DB hits for related content) from the initial SSR cycle.
2.  **Edge-First Delivery**: Cloudflare Cache Rules are configured to cache these pages **indefinitely** (e.g., `Cache Everything` with `1 Year` TTL), effectively turning the PHP response into a static asset at the Edge.
3.  **Active Hydration**: The frontend uses `ta2amol-dynamic` and `stats` API endpoints to fetch user-specific states (Likes) and dynamic content (Related Articles) after the static skeleton has rendered.

```mermaid
sequenceDiagram
    participant User
    participant Switch as Cloudflare CDN (Edge)
    participant Server as PHP Backend
    participant JS as Client Browser

    User->>Switch: Request Article Page (e.g., /articles/Al7an/3aginetElBashareya.php)

    alt Cache Hit
        Switch-->>User: Return Global Cached HTML (Immediate)
    else Cache Miss
        Switch->>Server: Forward Request
        Server-->>Switch: Stream Generic HTML (Cache it for 1 Year)
        Switch-->>User: Deliver HTML
    end

    Note over User, JS: FCP achieved. Content is readable.

    par Hydration
        JS->>Switch: API: /api/stats?type=ta2amol&id=5 (Hydrate Counters)
        JS->>Switch: API: /api/ta2amol-dynamic?id=5 (Hydrate Related & Likes)
    end

    JS->>User: Inject Related Articles into Placeholder & Update Like Icon
```

### Caching Rules Configuration

We control downstream caching (Browser & CDN) via HTTP headers and Cloudflare dashboard rules.

**Key Definitions:**

- **`max-age`**: Tells the user's browser how long to keep the file.
- **`s-maxage`**: Tells the CDN (Cloudflare) how long to keep the file.
- **`immutable`**: Tells the browser the file will _never_ change.

```apache
# From .htaccess

# 1. Static Assets (Images, CSS, JS)
# Cache for 1 year. Versioned filenames ensure updates propagate immediately.
<FilesMatch "\.(css|js|png|jpg|webp)$">
    Header set Cache-Control "public, max-age=31536000, immutable"
</FilesMatch>

# 2. Pseudo-SSG Articles (Long-term Caching)
# For Ta2amolat and similar sections, we allow Cloudflare to cache indefinitely.
# Manual cache invalidation is triggered only when the content source changes.
<FilesMatch "^(ta2amol-).*">
    Header set Cache-Control "public, max-age=3600, s-maxage=31536000"
</FilesMatch>

# 3. Dynamic API Endpoints
# Never cache user-specific data or search results.
<LocationMatch "^/api/">
    Header set Cache-Control "no-store, no-cache, must-revalidate"
</LocationMatch>
```

### Asset Offloading

Large binaries (PDFs, High-Res Images, Audio) are stored in **Cloudflare R2** (S3-compatible storage) and served via a custom subdomain. This keeps the main application server lightweight.

---

## 3. Frontend Performance Optimization

Beyond server-side strategies, we implement specific frontend techniques to improve **Core Web Vitals** (LCP, CLS, FID).

### Resource Hints (Preloading)

We explicitly tell the browser to prioritize critical assets, such as the Largest Contentful Paint (LCP) image. This prevents the "flash of invisible text" or delayed hero images.

```html
<!-- landing-page.html -->
<head>
  <!-- Preload Hero Image for faster LCP -->
  <link
    rel="preload"
    as="image"
    href="https://madraset-elshamamsa.com/img/hero-image-md.webp"
  />
</head>
```

### Script Deferral

To prevent render-blocking resources from delaying the first paint, non-essential scripts (like Chatbots, Analytics, or social widgets) are deferred.

```html
<!-- common/script-includes.php -->
<!-- Chatbot: Loaded with 'defer' to unblock rendering -->
<script src="https://madraset-elshamamsa.com/chatbot/chatbot.js" defer></script>
```

### Metrics & Monitoring

We monitor real-world performance using **Google Lighthouse** and **Core Web Vitals** reports. Our goal is to maintain a "Green" score (90+) across all key metrics.

_(Space reserved for Lighthouse score screenshot)_
