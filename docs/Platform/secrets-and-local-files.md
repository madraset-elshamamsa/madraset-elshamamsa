# Secrets and Local Files

> Last updated: 2026-07-27 | Status: Active

## Summary

Bitwarden is the team's approved system for sharing credentials. Local database
exports and other large private files use approved access-controlled storage;
they are never committed to Git or stored in Bitwarden.

## Bitwarden Policy

- Store credentials, recovery information, and service access notes in the
  shared Bitwarden organization vault.
- Give each contributor an individual Bitwarden account and the minimum vault
  access needed for their role. Do not share a maintainer's account or copy
  credentials into a chat, issue, pull request, or screenshot.
- Use GitHub Environment or repository secrets only for automation. They do not
  replace a contributor's documented local-development access.
- Rotate a secret when it is exposed, a contributor leaves, or the service
  requires it; remove the contributor's vault access during offboarding.

## Local Files

| File or category | Purpose | Distribution and handling |
| --- | --- | --- |
| `.env` | Local PHP, Cloudflare, and optional Ask Zico configuration | Create from `.env.example`; place actual values from Bitwarden only. |
| `.local/ask-zico/worker/.dev.vars` | Local standalone Worker secrets | Bootstrap the pinned checkout, create from `.dev.vars.example`, and never commit. |
| `madraset-elshamamsa.com/php/secrets.php` | Manual/local PHP secrets | Create from `secrets.example.php`; never commit. |
| `2169291_shamamsa.sql` | Local development database seed | Obtain from approved private file storage, not Bitwarden or Git. |
| `manhag/`, `others/`, CDN media | Large or private content | Request access separately; do not add bulk media to Git casually. |

The repository ignores the first four local-secret/data files above. Verify
`git status` before committing; ignored files should never be force-added.

## Access Boundaries

- Contributors do not receive production database, AwardSpace, or Cloudflare
  deployment access by default.
- Ask Zico local development needs additional credentials and can connect to
  shared Cloudflare bindings. Read [Local Development Setup](local-dev-setup.md)
  before using it.
- Do not include database rows, private visitor data, tokens, keys, or complete
  configuration files in test fixtures or evidence.

## Related Documentation

- [Local Development Setup](local-dev-setup.md)
- [Contributor Workflows](contributor-workflows.md)
- [Ask Zico Security and Quotas](ask-zico-security.md)
- [Root contribution guide](../../CONTRIBUTING.md)
