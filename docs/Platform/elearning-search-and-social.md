# eLearning lesson search and social actions

> Last updated: 2026-10-31 | Status: shared local search and catalog browsing approved for release; migration 016 installed in production per maintainer

## Shared local search

The reusable package lives in `madraset-elshamamsa.com/shared/local-search/`.
`rules.json` owns normalization mappings and typo thresholds. `LocalSearch.php`
and `matcher.js` implement the same Unicode word matching for server-paginated
and browser-local collections. PHP requires mbstring, already used by library
cards. Run `npm run build:search` to regenerate the committed browser entry point
`js/search-engine.js`; `npm run build` includes that step. No runtime rules fetch,
additional dependency, database index, or migration is needed.

Normalization removes Arabic marks and tatweel, folds alif/yeh/kaf variants and
ta marbuta, lowercases text, and treats punctuation as word boundaries. It does
not merge distinct letters such as ح/خ/ج, or delete meaningful words such as
كتاب and طقس. For word matching, a leading ال is optional on words longer than
four characters. All query words must match. Substring matches precede typos;
words of at least four characters allow one insertion, deletion, substitution,
or adjacent transposition, and words of at least eight allow two. These lengths
apply after removing the article. Words over 40 characters use substring matching
only. Matching is lexical, not semantic: unrelated synonyms are not inferred.

| Consumer | Adapter and ordering |
| --- | --- |
| eLearning lessons and saved lessons | PHP; exact title, substring/title words, exact summary words, then fuzzy title; stable curriculum or saved-list order breaks ties |
| eLearning courses | PHP; same priority, then stable course order |
| Library/occasion/verse tables | `LocalSearch.searchTable(api, query)`; scoped DataTables predicate, original table ordering and pagination preserved |
| Al7an cards | Prepared browser documents; occasion and difficulty filters still intersect the search |
| My Account saved-library tables | `LocalSearch.bindTable(api)`; each table has an independent query |
| Staff loaded-name filters | Shared normalization, exact substring matching; no fuzzy identity selection or permission changes |

The DataTables adapter clears only the native global text query so native matching
cannot discard fuzzy candidates, retains column filters, and restores the visible
query after drawing. It caches text for these static DOM tables, removes its
predicate on table destruction, and never changes another table's results. The
legacy `normalizeString`/`prepareSearchString` browser names delegate to the shared
normalizer. `phpLocalSearchText` prepares hidden local-library metadata with spaces
between fields. The older PHP `phpProcessSearchStr` remains unchanged specifically
for the legacy SQL search/index spelling in `php/search-page.php`.
Algolia `search.php`, its indices, and ranking remain unchanged.

Verification cases are kept in the ignored local probe directory, not release
inputs. Check PHP/JS score parity, exact-first ranking, Arabic/Coptic normalization,
short-word rejection, multi-word filtering, pagination, independent table filters,
query-string/chip searches, native clearing, Al7an facets, and guest/mobile views
before publishing. Avoid applying fuzzy matching to quiz answer validation,
enrollment identities, or permission decisions.

## Behavior

The eLearning home page searches published lesson names and summaries across courses.
Search is public, matches every query word, ranks exact matches before typo matches,
and returns 20 lessons per page. Arabic diacritics and tatweel are ignored; alif variants,
alif maqsura, Persian yeh and kaf are normalized for matching only. Original Unicode text
is displayed unchanged. Catalog metadata is normalized in PHP, without fetching lesson
bodies or maintaining an external index. Reassess this approach if catalog size makes
metadata scans expensive.

Results include the school/course context and use the existing canonical routing helper.
Direct library lessons keep their library destination; embedded hymn lessons keep their
reader destination. Query/page state is reflected in the home URL. Search uses the library
pattern: one full-width field with the same placeholder, no Search/Clear buttons, and
requests after a 300 ms typing debounce. Native field clearing restores browsing. The catalog opens with 20 published lessons in curriculum order, with Previous/Next pagination and subject/level filters. HTTP 429 respects Retry-After (30-second fallback), disables retry during cooldown, and retains already loaded cards. No automatic retry loop is used. Public catalog startup does not preload all course pages; guest accounts do not request Staff context. Requests are
cancelled and revision-guarded so old results cannot overwrite a newer query.

The reader has independent lesson likes, WhatsApp/Facebook/X links and Copy Link. A like
requires login and also saves the lesson under **eLearning → دروسي**. Unlike
removes it. Embedded hymn likes do not modify hymn-library favorites. Unpublished lessons
are excluded from search, social actions and saved lists. Direct library redirects retain
their existing article social experience.

The user subsequently requested an always-visible **تحميل الكتب** link to
<https://madraset-elshamamsa.com/manhag/Books.php>. This points to existing curriculum
books and does not generate a lesson PDF or count as a lesson download. It works without
JavaScript, as do the three social share links. Existing lesson PDF attachments remain
unchanged. No PDF generation, print/export script, R2 operation, learning-progress write,
quiz change or shared article API change belongs to this feature.

The toolbar uses the same article components: a centered `bg-light` surface, inline list,
`btn-md btn-floating lift-landkit` icon buttons, standard article colors and `fa-lg`
icons, and red pill notification counters outside the buttons. Copy Link uses another
button of the same component. Accessible names/tooltips identify each action, and the
like button retains its pressed state and filled/outline star. No custom CSS or
dependencies are introduced. The reader uses the existing article Toastify style
for confirmed like/unlike actions, with a link to saved lessons, and after a
successful Copy Link action. A failed copy never shows a success toast. The Books
control offers a toast linked to the existing books page; its original anchor
remains a direct fallback if scripts or Toastify are unavailable. Inline status
messages remain for assistive technology.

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
queries browse the published catalog in curriculum order. Pages are bounded at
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

The proposed [migration 016](../../db_migrations/016_elearning_lesson_social.sql)
proposes two additive InnoDB tables. `el_lesson_likes` has a primary key on
`(user_id, lesson_id)`, a saved-list ordering index, and a lesson foreign key with
`ON DELETE CASCADE`. `el_lesson_shares` has a primary key on `(lesson_id, channel)`,
an unsigned counter, and the same lesson delete behavior. `user_id` matches the
existing `INT` account identity; it has no foreign key to the legacy account table,
following the other LMS user-owned tables. The existing account-deletion endpoint
removes that account's lesson likes before deleting the account. A like locks and
revalidates its exact account session inside the same transaction, serializing
with account deletion so a delayed request cannot recreate a deleted like. Neither table
modifies `el_lessons.social` or shared article data. **The migration has not been
executed.** Database concurrency and real-schema integration remain unverified.

Release sequence:

1. Review migration 016 against the **actual target database**, not only repository
   examples. Run `SHOW CREATE TABLE el_lessons;`, `SHOW CREATE TABLE BasicInfo;`,
   `SHOW CREATE TABLE sessions;`, and
   `SHOW TABLES LIKE 'el_lesson_%';` as separate preflight reads. Confirm `el_lessons`
   is InnoDB with `id INT`, the account key is `INT`, `sessions` is InnoDB with
   the expected session/user/expiry/revocation columns, both new names are unused,
   the environment is known, and a backup/restore procedure is ready.
2. A maintainer manually installs migration 016 in a test database. Inspect both
   `SHOW CREATE TABLE` results and zero starting rows. If only one table is created,
   inspect the partial state before continuing; DDL is not an atomic two-table unit.
3. Run real-database checks for duplicate/concurrent likes, repeated unlikes,
   independent accounts, concurrent channel increments, publication changes, saved
   ordering, account-deletion-versus-like races, and lesson deletion behavior. Complete the [feature checklist](elearning-test-checklist.md#lesson-search-and-social-actions).
4. After the reviewer accepts that evidence, a maintainer backs up and manually
   installs the same reviewed schema in production **before** merging the website PR.
   Confirm both table definitions and the zero or expected row counts. Do not run the
   migration through CI or the site deployment workflow.
5. Merge the website PR to `main`, which triggers the normal production deployment.
   Verify a real search, guest share, authenticated like/unlike, account reload, and
   the Books link. The initial release completed on 2026-10-24 after the maintainer reported migration 016 installed in production; there was no staging environment. No SQL was run by the agent.

If the social tables are absent, APIs return a sanitized 503 and the reader offers retry;
sharing and the Books link remain usable. The saved section shows a retry state. Search
uses existing lesson tables and has no dependency on the social schema. If the site
release needs rollback, restore the previous website files first and retain the
social tables and data. Dropping them would require a separate reviewed migration.

## SQL review: `016_elearning_lesson_social.sql`

Statements found: two `CREATE TABLE` statements. The first creates the empty
`el_lesson_likes` table and its unique key, indexes and lesson foreign key. The
second creates the empty `el_lesson_shares` table and its unique channel key and
lesson foreign key. Both are **high-risk structural DDL** with implicit commit
behavior. There are no `INSERT`, `UPDATE`, `DELETE`, `DROP`, or `ALTER` statements.

Before execution, the maintainer must confirm the target database and environment,
the exact referenced key types and InnoDB engine, unused table names, a restorable
backup, and a maintenance/rollback procedure. Expected data impact is **two new
empty tables and zero existing rows changed**. Lesson deletion cascades to these
tables; account deletion uses the application-owned like cleanup because the legacy
account table cannot be a reliable InnoDB foreign-key parent. A failed partial DDL
run must be inspected before any retry. Recommendation: **reviewable for manual
staging application once those prerequisites are confirmed**. Production application
also requires successful real-database checks and a fresh backup. No SQL was run.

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
