# Incense narration: eight-object upload review

2026-10-12. User supplied PLAN_APPROVED and MIGRATION_APPROVED, then separately explicitly approved all eight recordings for their mapped stops, including corrected hand ownership in clip 6. Source AAC/MP4 files preserved; MP3 publication copies use existing URLs. No HTML/CSS/JS, curriculum, workflow, uploader or other media change. Only individual existing aws s3 cp operations; no sync/prune/delete.

Bucket `site-assets`; endpoint `https://da5d6373d31abff796e002a39f75bf00.r2.cloudflarestorage.com`; credential source: root website .env R2 keys, never printed. MIME audio/mpeg; cache public, max-age=31536000, immutable. All eight destination keys absent; dry runs pass.

| Key | Bytes | Duration | SHA-256 |
| --- | ---: | ---: | --- |
| `audio/elearning/incense/01-presence-v1.mp3` | 223076 | 18.94s | `fffbf2bb2fabec9a592695c27a27bf6ecf4bee040e9ecbc6fc652cd7472b4b4e` |
| `audio/elearning/incense/02-old-testament-v1.mp3` | 202412 | 17.07s | `b6fa18e5184a4b05a7229e7af54e3094c19c373a0084e8daab2cc1ebe3a80544` |
| `audio/elearning/incense/03-new-testament-v1.mp3` | 186980 | 15.7s | `4f1b76a6fe0cff76261fbc04e4840dccdbc944370eac16b35bdc61ae7eec17a9` |
| `audio/elearning/incense/04-prayers-v1.mp3` | 225932 | 19.03s | `62123515e4ca93a953451b0c4e4fb7f2541c8f2391bf6c445e0b63bb55c84dea` |
| `audio/elearning/incense/05-warmth-v1.mp3` | 162812 | 13.74s | `96b18ce7bc770200fe1caa77d4fa70acde4773b3c50cd292f6179555c6aafd60` |
| `audio/elearning/incense/06-fragrance-v1.mp3` | 215828 | 18.18s | `f285a3569d0a1b98ee2eba6e09c4948115e2a0c391270427a14408b6c750e863` |
| `audio/elearning/incense/07-rounds-v1.mp3` | 209324 | 17.66s | `7187ec81b66152ee0998fbd2268c072b71bcac33d37fc92e9eb01ee142a018a2` |
| `audio/elearning/incense/08-liturgy-v1.mp3` | 147620 | 12.46s | `76c0b0e945e4aee3d2776f6457e2541f324a4ee1c8753dcb8963e1a7fd1cd7ea` |

Sources: C:/Users/Yoga/OneDrive/Desktop/Audio/Taqs/البخور/1.m4a.mp4–8.m4a.mp4. Copies: website cdn/audio/elearning/incense/. AAC mono 48kHz converted once to libmp3lame VBR q2, mono 48kHz, no gain/normalization/trim/denoise; metadata stripped. Source/output full decoding passes; source hashes/durations and exact output provenance in incense-media.json. Human content approval is the explicit user confirmation; automated decoding is not a transcript/content review.

Publication makes narration available at already wired URLs, so website CD and single-HTML publication are unnecessary. Preserve prior code/media/curriculum. Rollback by separately reviewed lesson mute/path change if ever needed; never delete or overwrite immutable audio objects. Uploaded 0; deleted 0.
