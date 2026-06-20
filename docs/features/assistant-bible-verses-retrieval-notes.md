# Bible Verses Retrieval Notes

## Context

Bible Summary is already in the internal `bible` semantic domain. Cartoon records
also belong in that domain when they are onboarded later, because they are
Bible-story/navigation content.

Verse records are different. They may be numerous, short, and commonly queried
by exact text or reference. If they are added to the same Worker-scanned lexical
shard as Bible summaries, lexical fallback can become large enough to hurt
latency and Worker CPU.

## Current Direction

Keep verses under the user-facing retrieval idea of `semanticDomain: bible`, but
do not necessarily store their lexical fallback in the same physical shard as
Bible summaries.

Recommended shape when verses are onboarded:

- `semanticDomain: bible`
- `content_type: verse`
- facets include `verse`
- stable chunk IDs, such as `verse:<stable-id>:0`
- Vectorize in the shared assistant index if the embedding model/dimensions stay
  the same
- KV hydration by `chunk_id`, same as other assistant chunks
- lexical shard separated from Bible Summary, for example:
  - `lexical:domain:bible-summary`
  - `lexical:domain:bible-verses`

The router can still return the `bible` domain, but the Worker should load the
verse lexical shard only when the query is verse-like, such as:

- an exact or partial verse quote
- a Bible reference
- "معنى آية..."
- "آية بتقول..."
- "فين الآية اللي..."

## Why

This keeps the user experience simple: users ask normal Bible questions without
choosing a library.

It also keeps Worker lexical fallback bounded. Vectorize remains the scalable
primary search path, while KV stays responsible for lean lexical hints and final
chunk hydration.

## Open Decision

Before verse onboarding, decide whether the physical lexical keys should be
named by source type (`bible-summary`, `bible-verses`) or by a more general
retrieval intent (`bible-overview`, `bible-verse-text`). The first option is
simpler; the second may be better if future Bible libraries overlap heavily.
