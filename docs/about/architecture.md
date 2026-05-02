# Technical Architecture & Technology Stack

This article provides a comprehensive technical overview of the **Madraset El Shamamsa** platform. It details our architectural decisions, the technology stack powering the site, and how different components interact to deliver a seamless user experience.

## 1. High-Level Architecture

Our architecture is designed to be lightweight, performant, and cost-effective. We leverage a traditional LAMP-style backend (minus Apache/Linux constraints, as we run on shared hosting) enhanced by modern edge caching and cloud storage solutions.

The core flow involves **Cloudflare** acting as the primary entry point (CDN & Proxy), routing dynamic requests to our **PHP Backend** hosted on **Awardspace**, while heavy static assets are served directly from **Cloudflare R2**.

```mermaid
graph TD
    User((User Devices))

    subgraph "Edge Network (Cloudflare)"
        CF[Cloudflare Proxy & CDN]
        R2[Cloudflare R2 Storage]
    end

    subgraph "Backend Infrastructure (Awardspace)"
        PHP[PHP Backend Server]
        MySQL[(MySQL Database)]
    end

    subgraph "3rd Party Services"
        Algolia[Algolia Search]
        OneSignal[OneSignal Push]
        Resend[Resend Email API]
        GA[Google Analytics]
    end

    User -->|HTTPS Request| CF
    CF -->|Dynamic Content| PHP
    CF -->|Cached Static Assets| CF
    User -->|Media/Downloads| R2

    PHP <-->|Query/Store Data| MySQL
    PHP -->|Send Emails| Resend

    User <-->|Search Queries| Algolia
    User <-->|Push Notifications| OneSignal
    User -.->|Tracking Events| GA
```

---

## 2. Technology Stack Breakdown

### Frontend

Our frontend philosophy prioritizes speed and simplicity without the overhead of heavy SPA frameworks.

- **Core**: Semantic **HTML5**, **CSS3**, and Vanilla **JavaScript**.
- **UI Framework**: **Material Design for Bootstrap (MDB)** provides a modern, responsive implementation of Material Design.
- **Libraries**: Select third-party libraries for specific functionality (e.g., DataTables for complex grids, Toastify for notifications).
- **PWA**: The application uses a Web App Manifest, making it installable on devices. _Planned: Service Worker implementation for offline capabilities._

### Backend & SSR

Instead of a heavy CMS, we utilize a custom-built solution optimized for our specific content structure.

- **Language**: **PHP**.
- **Custom SSR Generator**: We implemented a custom Server-Side Rendering (SSR) engine. This system dynamically generates HTML for articles and pages, ensuring:
  - **Uniformity**: Consistent look and feel across all content types.
  - **Performance**: Lightweight processing compared to generic CMS platforms.
  - **SEO**: Fully rendered HTML is served to crawlers and users immediately.

### Database

- **Engine**: **MySQL**.
- **Usage**: Stores user accounts, article content, metadata, and relationship structures (categories, series, etc.).

### Storage & CDN

Media handling is decoupled from the compute logic to ensure scalability and reduce load on the primary server.

- **Cloudflare R2**: Used as an S3-compatible object storage for all heavy static assets (Images, Videos, Audio files, PDFs/Downloads).
- **Cloudflare CDN**: Caches static assets globally, reducing latency and bandwidth costs.
- **Cloudflare Proxy**: Handles SSL/TLS termination and provides DDoS protection.

### Search

- **Algolia**: Powers our site-wide search functionality. It indexes our library content to provide instant, typo-tolerant search results associated with specific libraries or categories.

### Notifications & Communication

- **OneSignal**: Handles cross-platform push notifications to engage users on both mobile and desktop.
- **Email**:
  - **Zoho Mail**: Provides the reliable business email infrastructure.
  - **Resend**: Integration for transactional system emails (e.g., Contact Us confirmations, automated Birthday greetings).

### Social Media & Content Distribution

We maintain an active presence across multiple platforms to reach our audience where they are:

- **Video & Audio**: **YouTube** and **SoundCloud** serve as primary channels for our media-rich educational content.
- **Community**: **Facebook** and **X (Twitter)** are used for announcements, periodic posts, and community interaction.

### Analytics

- **Google Analytics**: Tracks user behavior, traffic sources, and engagement metrics to inform content strategy.

### Design & UI/UX

- **Tools**: UI conceptualization and asset creation are done using **Canva**, **draw.io**, and **Nano Banana Pro**.
- **Philosophy**: A blend of custom design tailored to our niche, augmented by professional templates where efficient.

---

## 3. Core Workflows (Sequence Diagrams)

### Page Request Flow (Pseudo-SSG / Edge Cached)

For modern article collections (e.g., Ta2amolat), we use an **Edge-cached Pseudo-SSG** flow to ensure sub-second response times globally.

```mermaid
sequenceDiagram
    participant User
    participant CF as Cloudflare (Edge)
    participant PHP as PHP Backend
    participant DB as MySQL Database
    participant API as Dynamic API (/api/ta2amol-dynamic)

    User->>CF: GET /articles/Al7an/3aginetElBashareya.php

    alt Cache Hit (99.9% of Users)
        CF-->>User: Return Global Cached HTML (Immediate)
    else Cache Miss
        CF->>PHP: Forward Request
        PHP->>DB: Query Core Static Article Content
        DB-->>PHP: Return Data
        PHP->>PHP: Generate Static HTML (SSR)
        PHP-->>CF: Return HTML (Set Cache-Control: 1 Year)
        CF-->>User: Deliver Page
    end

    Note over User: Page is visible (FCP). Text is readable.

    par Client-Side Hydration (Post LCP)
        User->>CF: GET /api/stats (Live Counters)
        CF->>API: Fetch Counters
        API-->>User: JSON { views: 120, likes: 50 }

        User->>CF: GET /api/ta2amol-dynamic (User state & Related)
        CF->>API: Check user session & Fetch related articles
        API-->>User: JSON { userLiked: true, relatedHtml: "..." }
    end

    Note over User: UI Updated: Like icon filled, Related section visible.
```

### Search Experience

Search logic is offloaded to the client-side via Algolia for instant feedback.

```mermaid
sequenceDiagram
    participant User
    participant App as Browser App
    participant Algolia

    User->>App: Types "الصوم الكبير"
    App->>Algolia: Search Query (Key: "الصوم الكبير")
    Algolia-->>App: JSON Response (Hits & Highlights)
    App->>User: Render Live Search Results
    User->>App: Clicks Result
    App->>User: Navigates to Article URL
```

---

## 4. Infrastructure Notes

- **Hosting**: The PHP backend is currently hosted on **Awardspace**, which also acts as our domain registrar. We are actively evaluating alternative hosting providers to improve backend processing capabilities and uptime.
- **Subdomains**: Static assets are served from a dedicated subdomain (configured via Cloudflare pointing to R2 buckets).

## 5. Future Roadmap

- **PWA Enhancements**: Implementing a Service Worker to enable aggressive caching strategies and offline access to viewed content.
- **Hosting Migration**: Moving to a more robust cloud environment (e.g., VPS or specialized PHP hosting) to reduce reliance on shared hosting limitations.
