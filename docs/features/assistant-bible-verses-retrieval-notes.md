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

## Implementation Status

Local onboarding support has been added for Verse records.

- Public inventory: `madraset-elshamamsa.com/php/algolia/verse_records.json`.
- Full body source: `2169291_shamamsa.sql`, parsed as read-only text from the
  `VerseWithExplanation` inserts.
- Durable MDX generator: `scripts/generate-verse-mdx.mjs`.
- RAG library key: `verse`.
- Chunk shape: `semanticDomain: bible`, `content_type: verse`, facets
  `bible` and `verse`.
- Lexical fallback shard: `lexical:facet:verse`.
- Local eval: `scripts/evals/verse-retrieval-eval.jsonl`.

The Worker loads `lexical:facet:verse` only for verse-like queries, including
reference-shaped queries and prompts that explicitly ask for an ayah/verse.
This keeps `lexical:domain:bible` bounded for Bible Summary and other Bible
content.

Remote KV upload, Vectorize insert, Worker deploy, and Cloudflare remote evals
remain out of scope until separately approved.

## Open Decision

Future Bible libraries may still need a broader retrieval-intent naming scheme,
for example `bible-overview` and `bible-verse-text`, if verse records and
other Bible sources overlap heavily. For the current Verse onboarding, source
facet naming is used because it is simpler and keeps the Worker query gate
explicit.
