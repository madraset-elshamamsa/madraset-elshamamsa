# eLearning lesson search and social actions

> Last updated: 2026-10-22 | Status: implemented locally; social schema approval and database verification pending

## Behavior

The eLearning home page searches published lesson names and summaries across courses.
Search is public, matches every query word, ranks title matches before summary matches,
and returns 20 lessons per page. Arabic diacritics and tatweel are ignored; alif variants,
alif maqsura, Persian yeh and kaf are normalized for matching only. Original Unicode text
is displayed unchanged. Catalog metadata is normalized in PHP, without fetching lesson
bodies or maintaining an external index. Reassess this approach if catalog size makes
metadata scans expensive.

Results include the school/course context and use the existing canonical routing helper.
Direct library lessons keep their library destination; embedded hymn lessons keep their
reader destination. Query/page state is reflected in the home URL. Search uses the library
pattern: one full-width field with the same placeholder, no Search/Clear buttons, and
immediate requests on input. Native field clearing resets the results. Requests are
cancelled and revision-guarded so old results cannot overwrite a newer query.

The reader has independent lesson likes, WhatsApp/Facebook/X links and Copy Link. A like
requires login and also saves the lesson under **حسابي → مكتبتي → الدروس المحفوظة**. Unlike
removes it. Embedded hymn likes do not modify hymn-library favorites. Unpublished lessons
are excluded from search, social actions and saved lists. Direct library redirects retain
their existing article social experience.

The user subsequently requested an always-visible **تحميل الكتب** link to
<https://madraset-elshamamsa.com/manhag/Books.php>. This navigates to existing curriculum
books and does not generate a lesson PDF or count as a lesson download. It works without
JavaScript, as do the three social share links. Existing lesson PDF attachments remain
unchanged. No PDF generation, print/export script, R2 operation, learning-progress write,
quiz change or shared article API change belongs to this feature.

The toolbar uses the same article components: a centered `bg-light` surface, inline list,
`btn-md btn-floating lift-landkit` icon buttons, standard article colors and `fa-lg`
icons, and red pill notification counters outside the buttons. Copy Link uses another
button of the same component. Accessible names/tooltips identify each action, and the
like button retains its pressed state and filled/outline star. No custom CSS or
dependencies are introduced.

## API contract

Routes are mounted below `/api/index.php/elearning/`:

| Method / route | Input | Response |
| --- | --- | --- |
| GET `lessons` | `q` (at most 100 Unicode characters), `page` (positive integer, default 1) | `items`, `page`, `page_size: 20`, `total`, `has_more` |
| GET `lesson_social` | Positive `lesson_id` | `stats`, `authenticated`, `csrf_token` |
| POST `lesson_social` | JSON `lesson_id`, `action: "like"`, boolean `liked` | Updated `stats` |
| POST `lesson_social` | JSON `lesson_id`, `action: "share"`, `channel: "fb"`, `"twitter"` or `"whatsapp"` | Updated `stats`, `rate_limited` |
| GET `saved_lessons` | `page` (positive integer, default 1) | Current user's `items`, `page`, `page_size: 20`, `has_more` |

Items contain `id`, `name`, `summary`, `course_id`, `course_name`, `school_name`, `href`.
Stats contain `nbLikes`, `nbFb`, `nbTwitter`, `nbWhatsapp`, `userLiked`. Blank normalized
queries return an empty result without connecting to the database. Pages are bounded at
100000. Social POST bodies are limited to 4096 bytes. Invalid input returns 400, missing
authentication 401, invalid/expired CSRF 403, unavailable/unpublished/canonical-redirect
social targets 404, unsupported methods 405, and infrastructure/schema failures 503 with
a generic JSON message rather than database details.

Both social writes require the `X-CSRF-Token` returned by the social GET. Tokens use the
existing native PHP session under the separate `elearning-social` form name and are
reused across writes/tabs until expiry. The client refreshes an expired token and retries
once after a 403; it does not retry an ambiguous network failure automatically. Manual
stats refreshes and writes share a queue, preventing a stale retry read from undoing a
successful like in the UI. Social and saved responses use `Cache-Control: private,
no-store` and `Vary: Cookie`. Identity always comes from the validated account session,
never a supplied user ID.

Share counters measure share-link activations, not confirmed delivery to another person.
A per-browser/lesson/channel HttpOnly cookie suppresses repeated increments for 24 hours;
this is soft duplicate prevention, not bot protection. Copy Link does not increment a
share counter. Native share navigation happens independently of statistics requests.

## Persistence and rollout boundary

The repository code expects separately reviewed lesson-like and share-counter persistence
(`el_lesson_likes` and `el_lesson_shares`). Likes must have unique user/lesson identity and
a creation timestamp for saved-list ordering. Share counts must have unique lesson/channel
identity. Writes use a transaction and lock the published lesson before changing its
records. Likes are counted from the unique records; share increments are atomic.

**No DDL migration has been generated or executed.** Per [AGENTS.md](../../AGENTS.md),
obtain exact `SQL_APPROVED` before generating/reviewing the migration. A maintainer must
apply the reviewed migration; the agent never executes it. Database concurrency and
real-schema integration remain unverified until that step is complete.

Release sequence:

1. Review the concrete code and obtain the separate SQL approval; review the additive
   schema against the repository's expected identities and current account/lesson keys.
2. A maintainer installs it in a test database. Verify duplicate/concurrent likes,
   independent users, concurrent channel increments, publication changes and saved ordering.
3. Run the [feature checklist](elearning-test-checklist.md#lesson-search-and-social-actions),
   then have the maintainer install the approved schema before enabling the social feature
   in a website release. Deploy the new PHP/JS files with the normal website process.
4. Verify a real search, guest share, authenticated like/unlike, account reload, and the
   Books link after release. No publication or production database action has occurred here.

If the social tables are absent, APIs return a sanitized 503 and the reader offers retry;
sharing and the Books link remain usable. The saved section shows a retry state. Search
uses existing lesson tables and has no dependency on the social schema. Rollback restores
the previous website files; retain persistence data rather than deleting it automatically.

## Local verification

PHP syntax checks, existing lesson-routing checks, PHP catalog/service checks, actual API
handler checks with substituted authentication/data, browser interaction/layout checks and
the Vite build are used. API fixtures do not connect to a real database or execute SQL.
Temporary checks, runtime binaries, screenshots and fixtures remain ignored under
`analysis/elearning-search-social/`; they are not release inputs or test deliverables.
The installed Vite runtime reports 8.0.10; dependencies/lockfiles were not changed.

The existing `tests/elearning-hymn-content.php` check fails on its old `dir="ltr"`
expectation, while the unchanged hymn renderer follows the documented Al7an RTL rule.
The test, renderer and converter are all unchanged from HEAD; resolving that baseline
test mismatch is outside this feature. Lesson-routing and gamification service checks pass.
