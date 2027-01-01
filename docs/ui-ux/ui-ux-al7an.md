# High-Priority UI/UX Enhancements for AL7an Library

## ✅ 1. Advanced Audio Player Experience

## 2. Shared library search pilot

Al7an pilots the shared library search. Its navbar shortcut opens the full-width library field. The field wraps long queries and uses content-based sizing because MDB has no textarea autosizing utility. Results show the title, occasion, and a short excerpt for lyrics matches. The browse grid keeps its existing order when the query is empty. [Shared controls](../../madraset-elshamamsa.com/common/library-search.php) · [Ranking and navigation](../../madraset-elshamamsa.com/js/library-search.js)

Libraries supply separate titles, optional aliases, keywords, body text, links, and filters. The ranking checks exact titles and aliases first, then title prefixes or title words, then keywords and occasion, then lyrics. Al7an uses the site's shared fuzzy matcher as a lower-ranked fallback. It indexes legacy Coptic lyrics in their original encoding and in Unicode where the existing converter can convert them. Results with equal scores sort by title and ID. Query, occasion, and difficulty are stored in the URL. Returning from a result restores the ranked list and its scroll position.

Taqs is the second adopter. It supplies article titles, summaries, tags, categories, and links. Its browse list handles browsing, and the shared component searches across all published articles. Category shortcuts select the shared filter. [Taqs library](../../madraset-elshamamsa.com/articles/html/Taqs.php)

General, Wa3zat, and Tari5Kenisa use the same article adapter as Taqs. Their topic shortcuts fill the search field, as do Wa3zat's preacher shortcuts. The adapter reads all article records from the page, shows the first 12, and adds 12 more as the visitor scrolls. It pauses at a "عرض المزيد" button every 60 rows so the contact form and footer stay reachable. Clearing a text query keeps the rows that were open, and Back returns to the same card, in the order the visitor left, because some libraries shuffle their rows on every visit. Every row stays in the HTML, so search engines and visitors without JavaScript get the full list. [Article adapter](../../madraset-elshamamsa.com/js/article-library-search.js)

Aqwal Aba2, hymn reflections, and book summaries also use the article adapter. Aqwal Aba2 ranks quote text and includes the author's name. Hymn reflections include the occasion, and book summaries include their authors and category. The existing topic, author, and category shortcuts still fill the shared search field.

Bible Summary and Cartoon preserve their canonical book order when browsing and use the same adapter for ranked search. Bible Summary shows an Arabic excerpt from the book summary and indexes the theme separately. Cartoon indexes scripture references and individual verses alongside its summary.

Maktabty includes book authors, language, genre, and the same page-count ranges shown on its browse cards. Coptic searches lesson titles, headlines, and keywords from above the level tabs, with the lesson list in the statistics tab.

Verse of the Day searches the verse text, Scripture reference, author, and topic. Clearing the query returns to the daily card and the newest-first archive. Al7an's occasion pages share the main hymn catalogue's record builder and Coptic keyboard. They search the current occasion, including subcategory terms, and keep their existing browse order.

Coptic also searches passages marked `coptic-text` in the cached lesson HTML. The generated index is keyed by the lesson body filename, and the PHP page indexes the original passage and its Unicode form when the existing converter can convert it. Coptic and Al7an both accept legacy Avva Shenouda keystrokes against Unicode passages. Direct matches rank ahead of converted matches.

On Coptic and Al7an, the **Ⲁ Ⲱ** button opens the lesson keyboard and focuses the query field. While the keyboard is open, typing with the Avva Shenouda key layout inserts Unicode Coptic directly. The on-screen keys also insert letters, a space, or genkem at the cursor. Closing the keyboard returns to ordinary typing and keeps the query. Coptic letters in the field, keyboard, and results use the lesson reader's FreeSerif Avva Shenouda Unicode font.

Regenerate the lesson passage index from the repository root after refreshing the cached lesson HTML.

```sh
python scripts/generate-coptic-search-passages.py cdn/content/articles/Coptic madraset-elshamamsa.com/articles/html/php/coptic-search-passages.json
```

For an article library, render the shared controls and mark the browse container with `data-article-library-browse`. Add an encoded `data-library-record` to each table row with the article's ID, title, URL, and optional summary preview, keywords, metadata label, and `body` array of additional searchable passages. Mark query shortcuts with `data-article-search-shortcut` and a `?q=` link. Taqs also supplies a category select, and each record's `category` supports exact filtering.

To adopt shared search, render the controls with the library's filter options and provide each record's ID, title, URL, and browse element. Pass optional aliases, keywords, body passages, a preview, and a metadata label. A library with its own pagination can provide a browse callback that applies the active filters without reordering ranked results.

Before adding more libraries, check Al7an and Taqs on a phone with the keyboard open. Exercise long queries, title ranking, filters, no results, shared links, and returning from a result. For Taqs, also check category shortcuts and results from outside the rows shown so far.

## ✅ 3. Enhanced Gamification & Progress Tracking

## ✅ 4. Immersive Reading / Focus Mode

## 5. Synchronized Highlight (Stretch Goal)

If timings are available, highlighting the current section of the text/hazzat as the audio plays is the ultimate UX for learning. If timings aren't available, providing a manual "next slide" style viewer for _Hazzat_ images instead of vertically scrolling them might be cleaner.

## 6. Others

See https://docs.google.com/document/d/1q4JuU87hlWCX7y1FBSvnMRh4DIIQuEc26RKc-vkuBfI/edit?tab=t.0#heading=h.jamm1x5e42zu
