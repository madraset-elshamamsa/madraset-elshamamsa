# Madraset El Shamamsa

Source code of [madraset-elshamamsa.com](https://madraset-elshamamsa.com), an
Arabic-first Coptic Orthodox education platform for children, families,
deacons and church servants. It started in 2016 as the website of a Sunday
School for deacons, and has grown into more than 1,100 pages of hymns, lessons,
articles and interactive eLearning. In 2025 about 250,000 people used it.

It is built and run by volunteers. The code is public so others can learn
from it. The educational content is not open for reuse; see
[Licenses](#licenses).

## What's inside

- **Hymn library (al7an):** hymn texts, recordings and hazzat notation,
  organized by occasion.
- **Article libraries:** Coptic lessons, church rites (taqs), church history,
  Bible summaries, sermons, saints' sayings, the Synaxarium and more.
- **eLearning:** courses with lessons, practice activities, graded quizzes,
  progress, badges and class reports for servants.
- **Ask Zico:** an Arabic assistant that answers from the site's own content.
  It runs on Cloudflare Workers and lives in its own repository,
  [madraset-elshamamsa/ask-zico](https://github.com/madraset-elshamamsa/ask-zico).
- **PWA:** installable app with offline reading copies.

## Architecture

```mermaid
graph LR
    User((Visitors)) --> CF[Cloudflare CDN and proxy]
    CF --> PHP[PHP 8 site]
    PHP --> MySQL[(MySQL 8)]
    User --> R2[Cloudflare R2 media]
    PHP --> Worker[Ask Zico Worker]
    User --> Algolia[Algolia search]
```

- **Server:** PHP 8 with thin entry pages and shared `generate-*` assemblers
  that compose pages from reusable fragments, on shared hosting behind
  Cloudflare. Newer endpoints use PDO prepared statements, sessions with
  CSRF protection, and JSON APIs.
- **Frontend:** MDB (Material Design for Bootstrap), vanilla JavaScript, Vite
  for hashed assets, RTL-first layouts.
- **Media:** audio, PDFs and images on Cloudflare R2 behind
  `assets.madraset-elshamamsa.com`, with route-aware cache rules.
- **Delivery:** GitHub Actions for CI and manually dispatched releases;
  Docker Compose for local development.

Read more in [Technical Architecture](docs/about/architecture.md),
[Performance](docs/about/performance-ssr-cdn.md) and
[Security](docs/about/security.md). The [Product Spec](docs/about/product-spec.md)
says who the site is for and what it has to do, and
[Design Decisions](docs/about/design-decisions.md) gives the reasons,
alternatives and costs behind the main choices.

## Repository layout

- `madraset-elshamamsa.com/`: the PHP site and its Vite frontend workflow.
- `content/`: curated source content kept in Git.
- `db_migrations/`: reviewed SQL migrations and proposals, applied by hand.
  Database dumps are never stored here.
- `cdn/`: R2/CDN documentation and upload scripts. Heavy media is not in Git.
- `scripts/`: build, content, eLearning and CI tooling.
- `docs/`: architecture, platform runbooks, decisions and plans.
- `workers/`: local tooling for the Ask Zico Worker.

## Running it locally

```bash
docker compose up
```

This starts PHP/Apache, MySQL, phpMyAdmin, the Vite dev server and a stub of
the assistant Worker. The full site needs a database seed that is not public; see
[Local Development Setup](docs/Platform/local-dev-setup.md). To work without Docker, see
[Local Preview Without Docker](docs/Platform/local-preview.md).

To build the frontend assets on their own:

```bash
cd madraset-elshamamsa.com
npm ci
npm run build
```

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md) and
[Contributor Workflows](docs/Platform/contributor-workflows.md). AI agents and
people using them should read [AGENTS.md](AGENTS.md) first: non-trivial
changes follow a plan-first, approval-gated workflow.

Never commit secrets, database dumps or quiz answer keys. Copy `.env.example`,
`madraset-elshamamsa.com/php/secrets.example.php` and
`workers/assistant/.dev.vars.example` for local values. A CI job rejects
pull requests that add private data. See
[Secrets and Local Files](docs/Platform/secrets-and-local-files.md).

## Security

Please report vulnerabilities privately, as described in
[SECURITY.md](SECURITY.md). Do not open public issues for them.

## Licenses

- **Code:** [MIT](LICENSE).
- **Content** (texts, hymns, lessons, quizzes, images, audio and the school's
  name and logo): all rights reserved. See
  [CONTENT-LICENSE.md](CONTENT-LICENSE.md).
