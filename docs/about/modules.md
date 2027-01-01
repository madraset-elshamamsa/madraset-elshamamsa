# Modules

> Last updated: 2027-01-01 | Status: Active

## Summary

The site is one application with one release, split into modules with clear owners. The list lives in
[`architecture/modules.json`](../../architecture/modules.json), and CI checks it on every pull request.
Folders stay where they are, because on this site a folder is also a public address.

| Module | Type | Covers | May use |
| --- | --- | --- | --- |
| `library` | Core | Hymns, articles, Seneksar, verses, likes and saved items | `accounts`, `search` |
| `elearning` | Core | Courses, lessons, quizzes, rosters, reports | `accounts`, `library` |
| `publishing` | Supporting | Editorial drafts, reviews, published revisions | `accounts` |
| `search` | Supporting | Search page, title suggestions, search helper, Algolia exports | `library`, `elearning` |
| `assistant` | Supporting | Ask Zico pages and the client for its Worker | `library` |
| `offline` | Supporting | Installable app and offline reading copies | `library`, `elearning` |
| `site` | Supporting | Home, about, contact, books, announcements, questions | `library`, `elearning` |
| `accounts` | Generic | Sign-up, login, sessions, account pages | `library` |
| `platform` | Generic | Configuration, security helpers, mail, shared page layout | Nothing |

Core modules are the reason the site exists and deserve the most care. Supporting modules help them.
Generic modules are needed by any site.

## Rules

1. A module includes files, or reads tables, only from itself, from `platform`, and from the modules
   in its "May use" list.
2. Only the module that owns a table writes to it.
3. `platform` uses no other module. `api/index.php` is the exception: it is the front door that hands
   each request to its module.
4. Every PHP file belongs to a module.

## When the check fails

Run it locally with `node scripts/ci/check-module-boundaries.mjs`.

- **A file belongs to no module:** add its path to the right module in `modules.json`.
- **A new crossing:** call a function in the module that owns the data, or move the code there. If the
  dependency is right, add the module to `mayUse` and explain why in the pull request.
- **A known crossing is gone:** run the script with `--prune` to take it off the list.

Crossings that were there when the check was added are in
[`architecture/known-crossings.json`](../../architecture/known-crossings.json). That list should only shrink.

## Limits

The check reads PHP as text. It does not see includes or table names built from variables, SQL
keywords in lower case, or JavaScript. Review still has to catch those.
