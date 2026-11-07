# High-Priority UI/UX Enhancements for AL7an Library

## ✅ 1. Advanced Audio Player Experience

## 2. Shared library search pilot

Al7an pilots the shared library search. Its navbar shortcut opens the full-width library field. The field wraps long queries and uses content-based sizing because MDB has no textarea autosizing utility. Results show the title, occasion, and a short excerpt for lyrics matches. The browse grid keeps its existing order when the query is empty. [Shared controls](../../madraset-elshamamsa.com/common/library-search.php) · [Ranking and navigation](../../madraset-elshamamsa.com/js/library-search.js)

Libraries supply separate titles, optional aliases, keywords, body text, links, and filters. The ranking checks exact titles and aliases first, then title prefixes or title words, then keywords and occasion, then lyrics. Al7an uses the site's shared fuzzy matcher as a lower-ranked fallback. It indexes legacy Coptic lyrics in their original encoding and in Unicode where the existing converter can convert them. Results with equal scores sort by title and ID. Query, occasion, and difficulty are stored in the URL. Returning from a result restores the ranked list and its scroll position.

Before expanding to an article library, compare the top five results on the real hymn catalogue for known titles, partial titles, Arabic spelling variants, Coptic and transliterated terms, and lyrics-only queries. Check the full mobile flow on a phone with the keyboard open, including the navbar shortcut, long queries, filters, no results, shared links, and returning from a hymn. The component consumes the existing catalogue; the relevance of alternate names depends on the data supplied by each library.

## ✅ 3. Enhanced Gamification & Progress Tracking

## ✅ 4. Immersive Reading / Focus Mode

## 5. Synchronized Highlight (Stretch Goal)

If timings are available, highlighting the current section of the text/hazzat as the audio plays is the ultimate UX for learning. If timings aren't available, providing a manual "next slide" style viewer for _Hazzat_ images instead of vertically scrolling them might be cleaner.

## 6. Others

See https://docs.google.com/document/d/1q4JuU87hlWCX7y1FBSvnMRh4DIIQuEc26RKc-vkuBfI/edit?tab=t.0#heading=h.jamm1x5e42zu
