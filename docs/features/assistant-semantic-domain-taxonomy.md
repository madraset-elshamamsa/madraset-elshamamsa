# Assistant Semantic Domain Taxonomy

> Last updated: 2026-07-16 | Status: Active

## Summary

These domains are internal retrieval-routing labels for the assistant. They are
not required user-facing filters. A user can ask normally; the Worker routes the
query to one or more domains and then hydrates final chunks by `chunk_id`.

Each chunk should have one primary `semanticDomain` and optional `facets`.
Internal values use stable ASCII slugs. Preserve Arabic library/category values
separately for display, citation, and rule signals.

## Primary Domains

| Domain   | Labeling criteria                                                                                                 |
| -------- | ----------------------------------------------------------------------------------------------------------------- |
| `al7an`  | Al7an library + Ta2amolat library.                                                                                |
| `taqs`   | Taqs library + Wa3zat category `كنسيات`.                                                                          |
| `tari5`  | Tari5 library except category `قديسين` + Wa3zat category `عقيدة` + Ma3lomat category `معلومة تاريخية`.            |
| `saints` | Tari5 category `قديسين` + Seneksar entries.                                                                       |
| `coptic` | Coptic library.                                                                                                   |
| `bible`  | Bible Summary + verse records + cartoon records + Wa3zat category `درس كتاب` + Ma3lomat category `معلومة كتابية`. |
| `ta3lim` | Other Wa3zat categories + books library + Ma3lomat category `معلومة كنسية` + Aqwal Aba2 / quotes library.         |
| `school` | Public school/about/help pages and the books and curricula catalogue. Route only on explicit school/site-help intent.               |

`Other` is not an indexed domain. It is a fallback state when the assistant
cannot find relevant site content.

## Facets

Facets are secondary routing/boosting hints. They do not replace
`semanticDomain`.

Recommended v1 facets:

- `hymn`
- `ritual`
- `history`
- `doctrine`
- `saints`
- `coptic`
- `bible`
- `verse`
- `cartoon`
- `sermon`
- `book`
- `school`
- `fathers`
- `church`

Examples:

- Wa3zat category `درس كتاب`: `semanticDomain=bible`, facets `bible`, `sermon`.
- Wa3zat category `كنسيات`: `semanticDomain=taqs`, facets `taqs`, `ritual`, `sermon`.
- Ma3lomat category `معلومة كنسية`: `semanticDomain=ta3lim`, facets `ta3lim`, `church`.
- Al7an library: `semanticDomain=al7an`, facets `al7an`, `hymn`.
- Seneksar: `semanticDomain=saints`, facets `saints`.

## Optional Library Isolation

The following source libraries are feature-flagged and use gated lexical and
metadata overlays so they do not affect unrelated domains:

- `aqwal` -> `ta3lim`, facet `fathers`
- `coptic` -> `coptic`, facet `coptic`
- `about` -> `school`, facet `school`
- `cartoon` -> `bible`, facet `cartoon`; explicit cartoon/video intent only
- `seneksar` -> `saints`, facet `saints`

All Vectorize records carry the stable `source_library` slug. Existing libraries
remain in `lexical:metadata`; optional libraries use dedicated metadata keys.
## Routing Notes

The router should score every domain and may return multiple domains. Broad
queries such as feasts should search several domains rather than forcing a
single bucket.

Examples:

- Bible book/chapter/verse terms -> `bible`.
- Hymn/tune/melody terms -> `al7an`.
- Ritual/liturgy/fast/feast-practice terms -> `taqs`.
- Saint/Seneksar terms -> `saints`.
- Doctrine/history/council terms -> `tari5`.
- Coptic grammar/rules terms -> `coptic`.
- Broad Nativity/Incarnation questions -> `taqs`, `bible`, and `ta3lim`.

## Related Files

- `scripts/generate-rag-jsonl.mjs`
- `scripts/prepare-assistant-kv-bulk.mjs`
- [Standalone domain router](https://github.com/madraset-elshamamsa/ask-zico/blob/main/worker/src/domain-router.ts)
- [Standalone retrieval](https://github.com/madraset-elshamamsa/ask-zico/blob/main/worker/src/retrieval.ts)
- `docs/Platform/ai/skills/rag-ingestion.md`
- `docs/Platform/ai/skills/rag-library-onboarding.md`
