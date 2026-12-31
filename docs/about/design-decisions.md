# Design Decisions

> Last updated: 2026-12-30 | Status: Active

## Summary

The choices that shape the site, the alternatives, and what each choice costs. The
[product spec](product-spec.md) says what the site must do. Longer records for single topics are in
[docs/Platform/decisions](../Platform/decisions/).

| # | Decision | Main reason |
| --- | --- | --- |
| 1 | [Modernize step by step, not a rewrite](#1-modernize-step-by-step-not-a-rewrite) | Readers gain more from content and speed than from a new framework |
| 2 | [Compose pages in PHP](#2-compose-pages-in-php) | Over a thousand pages need one structure and plain HTML |
| 3 | [Cache public pages and load personal data separately](#3-cache-public-pages-and-load-personal-data-separately) | The same page can then be served to everyone |
| 4 | [Keep media off the web server](#4-keep-media-off-the-web-server) | Audio and PDFs are large and rarely change |
| 5 | [Vite for assets only](#5-vite-for-assets-only) | Modern tooling without changing how pages are made |
| 6 | [Keep eLearning on the same site](#6-keep-elearning-on-the-same-site) | One account, one session, one design |
| 7 | [Our own quizzes, not Google Forms or Kahoot](#7-our-own-quizzes-not-google-forms-or-kahoot) | Results belong next to the lesson |
| 8 | [Keep the interface library, change it gradually](#8-keep-the-interface-library-change-it-gradually) | Dozens of files depend on it |
| 9 | [One service worker for offline reading and notifications](#9-one-service-worker-for-offline-reading-and-notifications) | Existing subscribers must not be lost |
| 10 | [Ask Zico as a separate service](#10-ask-zico-as-a-separate-service) | It needs a different runtime and release cycle |
| 11 | [Open code, closed content](#11-open-code-closed-content) | They have different owners and risks |

## 1. Modernize step by step, not a rewrite

**Choice.** Stay on PHP and MySQL, and improve one area at a time.

**Alternative.** Move to Next.js. A stack was chosen and a prototype was built in 2025. The review
then went through the site's needs one by one. Security, speed and offline reading could all be
done on the current stack, so the time was better spent on them and on content.

**What happened since.** That review expected a chatbot and eLearning to need the move. Both have
shipped without it: Ask Zico as a separate Worker, and eLearning in PHP.

**Cost.** Older code patterns remain next to new ones, and interactive screens take more
hand-written JavaScript.

## 2. Compose pages in PHP

**Choice.** Each page is a small file that calls its library's `generate-*` script, which loads the
data and joins shared and library-specific parts into full HTML.

**Alternatives.** A general CMS, or a JavaScript application. Each library has its own data and
layout, which would mean many exceptions in a general CMS. A JavaScript application would need
extra work to give readers and search engines the text at once.

**Cost.** The parts share variables by convention, and nothing checks that a needed one is set.

[Read more: the rendering pipeline](https://emad-ashraf.vercel.app/articles/madraset-elshamamsa/03-component-rendering-pipeline)

## 3. Cache public pages and load personal data separately

**Choice.** On pages built this way, the HTML is the same for everyone and can be cached at the edge.
Counters, likes and related articles come from small API calls afterwards.

**Alternative.** Render everything for each visitor, which puts every view on the server, or build
static files, which would need a new publishing process.

**Cost.** A content change has to clear the cache, and a mistake could expose personal data, so
private pages and APIs are marked as never cached.

[Read more: performance](performance-ssr-cdn.md)

## 4. Keep media off the web server

**Choice.** Audio, PDFs and images live in Cloudflare R2 behind their own domain, and are uploaded
separately from the code.

**Alternative.** Keep them with the site or in Git, which makes both heavy and slow to release.

**Cost.** Code and media are released separately, so a page can go live before its media does.

## 5. Vite for assets only

**Choice.** Vite builds the JavaScript and CSS and gives each file a name that changes with its
content. PHP reads the resulting list and still makes the pages.

**Alternative.** Hand-managed files, where returning visitors can keep an old version, or a
framework that takes over the pages too.

**Cost.** Two build modes to keep working, one for development and one for production.

## 6. Keep eLearning on the same site

**Choice.** eLearning runs under `/elearning` with the site's accounts, sessions and design.

**Alternative.** A Next.js application on a subdomain, with better tools for interactive screens but
a second codebase, shared login across domains, and a second release process.

**Cost.** Interactive lessons are more work to build, and eLearning is tied to the main site.

## 7. Our own quizzes, not Google Forms or Kahoot

**Choice.** Quizzes are part of the lesson. The server grades them, keeps every attempt, and sends
explanations only after an attempt is recorded.

**Alternative.** An existing quiz service would have been quicker to start with, but it keeps
results away from the learner's account, lessons and class reports.

**Cost.** Grading, attempt limits, permissions and reports are ours to build and secure.

## 8. Keep the interface library, change it gradually

**Choice.** Stay on MDB (Material Design for Bootstrap), and tidy the shared styles first.

**Alternative.** Move to Tailwind in one step. Menus, tabs, dialogs and forms across dozens of files
rely on MDB, so a full move would be a rewrite with little for readers to notice.

**Cost.** Some pages look like the library's defaults until they are redesigned.

[Read more: the full comparison](../ui-ux/tailwind-or-mdb.md)

## 9. One service worker for offline reading and notifications

**Choice.** Offline reading was added to the service worker that already handled push notifications,
at the same address.

**Alternative.** A new file for offline reading. A browser keeps one service worker per scope, so
this would need a long migration and could lose existing subscribers.

**Cost.** The two features share a file, so each release has to check both.

[Read more: the decision record](../Platform/decisions/pwa-root-service-worker.md)

## 10. Ask Zico as a separate service

**Choice.** The assistant runs on Cloudflare Workers from
[its own repository](https://github.com/madraset-elshamamsa/ask-zico). The site calls it from the
server and pins the version it uses.

**Alternative.** Build it into the PHP site, which has no vector search and would tie the site's
releases to the assistant's.

**Cost.** A contract between the two has to be kept and tested.

[Read more: Ask Zico's design decisions](https://github.com/madraset-elshamamsa/ask-zico/blob/main/docs/design-decisions.md)

## 11. Open code, closed content

**Choice.** The code is under the MIT License. The texts, hymns, lessons, images and recordings are
all rights reserved, and quiz answers are kept in a private repository.

**Alternative.** One license for everything. The content includes the work of teachers and hymn
masters, and it was gathered for teaching rather than for reuse.

**Cost.** Anyone running the code needs their own content, and a check has to stop private data from
entering this repository.
