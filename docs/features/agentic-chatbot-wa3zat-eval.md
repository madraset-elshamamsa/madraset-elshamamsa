# Agentic Chatbot Wa3zat Retrieval Eval

  Last updated: 2026-05-31 | Status: Draft

## Summary

This is the first P0.2 retrieval eval set for the Wa3zat pivot corpus. Its
purpose is to test whether local retrieval can find the intended sermon/page
before indexing the corpus in Vectorize.

## Scope

- Corpus: Wa3zat only.
- Eval type: retrieval, not final answer quality.
- Success target: expected source appears in top 5 retrieved results.
- Retrieval script: `scripts/search-rag-jsonl.mjs`.
- Corpus file: `analysis/assistant-ingest/wa3zat.jsonl`.

## Spot-Check Note

The JSONL corpus contains valid Arabic Unicode. Some PowerShell `Get-Content`
views may display mojibake in this terminal, so use an editor with UTF-8 support
or the local search script output when spot-checking Arabic text.

## Core Eval Questions

| # | Question | Expected source | Expected source ref | What this tests | Notes |
|---|---|---|---|---|---|
| 1 | ÙŠØ¹Ù†ÙŠ Ø¥ÙŠÙ‡ Ø§Ù„Ø·Ø±ÙŠÙ‚ Ø§Ù„Ø¯Ø§Ø®Ù„ÙŠ ÙˆÙ„ÙŠÙ‡ Ø­Ù„ Ù…Ø´Ø§ÙƒÙ„ Ø§Ù„Ø¥Ù†Ø³Ø§Ù† ÙŠØ¨Ø¯Ø£ Ù…Ù† Ø§Ù„Ù‚Ù„Ø¨ØŸ | Ø§Ù„Ø·Ø±ÙŠÙ‚ Ø§Ù„Ø¯Ø§Ø®Ù„ÙŠ | `ElTariqElDa5ely.md` | Broad sermon-series retrieval | Draft |
| 2 | Ù…Ø§ Ù…Ø¹Ù†Ù‰ Ø§Ù„Ù†ÙØ³ ÙÙŠ Ø§Ù„Ø·Ø±ÙŠÙ‚ Ø§Ù„Ø¯Ø§Ø®Ù„ÙŠ ÙˆØ¹Ù„Ø§Ù‚ØªÙ‡Ø§ Ø¨Ø§Ù„Ø´Ø¨Ø¹ ÙˆØ§Ù„Ø³Ù„Ø§Ù…ØŸ | Ø§Ù„Ø·Ø±ÙŠÙ‚ Ø§Ù„Ø¯Ø§Ø®Ù„ÙŠ | `ElTariqElDa5ely.md` | Section retrieval: Ø§Ù„Ù†ÙØ³ | Draft |
| 3 | Ø¥ÙŠÙ‡ Ø§Ù„Ù…Ù‚ØµÙˆØ¯ Ø¨Ø§Ù„Ù†ÙˆØ³ ÙˆØªØ¬Ø¯ÙŠØ¯ Ø§Ù„Ø°Ù‡Ù† ÙÙŠ Ø§Ù„Ø­ÙŠØ§Ø© Ø§Ù„Ø±ÙˆØ­ÙŠØ©ØŸ | Ø§Ù„Ø·Ø±ÙŠÙ‚ Ø§Ù„Ø¯Ø§Ø®Ù„ÙŠ | `ElTariqElDa5ely.md` | Patristic/spiritual term retrieval | Draft |
| 4 | ÙƒÙŠÙ Ù†ØªØ¹Ø§Ù…Ù„ Ù…Ø¹ Ø§Ù„Ø£ÙÙƒØ§Ø± ÙˆØ§Ù„Ø®ÙŠØ§Ù„ Ø§Ù„Ø±Ø¯ÙŠØ¡ØŸ | Ø§Ù„Ø·Ø±ÙŠÙ‚ Ø§Ù„Ø¯Ø§Ø®Ù„ÙŠ | `ElTariqElDa5ely.md` | Section retrieval: Ø§Ù„ÙÙƒØ± ÙˆØ§Ù„Ø®ÙŠØ§Ù„ | Draft |
| 5 | Ù…Ø§ Ù‡ÙŠ Ø§Ù„Ø£Ù‡ÙˆØ§Ø¡ ÙˆÙ„Ù…Ø§Ø°Ø§ ÙŠØ¬Ø¨ Ù…Ø­Ø§Ø±Ø¨Ø© Ø§Ù„Ø¬Ø°Ø± ÙˆÙ„ÙŠØ³ Ø§Ù„Ø³Ù„ÙˆÙƒ ÙÙ‚Ø·ØŸ | Ø§Ù„Ø·Ø±ÙŠÙ‚ Ø§Ù„Ø¯Ø§Ø®Ù„ÙŠ | `ElTariqElDa5ely.md` | Section retrieval: Ø§Ù„Ø£Ù‡ÙˆØ§Ø¡ | Draft |
| 6 | Ù…Ø§ Ù…Ø¹Ù†Ù‰ Ø§Ù„ØªÙ…ÙŠÙŠØ² Ø§Ù„Ø±ÙˆØ­ÙŠ ÙˆÙ„Ù…Ø§Ø°Ø§ Ù†Ø­ØªØ§Ø¬ Ù…Ø±Ø´Ø¯ Ø±ÙˆØ­ÙŠØŸ | Ø§Ù„Ø·Ø±ÙŠÙ‚ Ø§Ù„Ø¯Ø§Ø®Ù„ÙŠ | `ElTariqElDa5ely.md` | Section retrieval: Ø§Ù„ØªÙ…ÙŠÙŠØ² Ø§Ù„Ø±ÙˆØ­ÙŠ | Draft |
| 7 | Ø¥Ø²Ø§ÙŠ Ù…Ø±ÙŠÙ… Ø£Ø®Øª Ù…ÙˆØ³Ù‰ ÙƒØ§Ù† Ù„ÙŠÙ‡Ø§ Ø¯ÙˆØ± ÙÙŠ Ø®Ù„Ø§Øµ Ø¨Ù†ÙŠ Ø¥Ø³Ø±Ø§Ø¦ÙŠÙ„ØŸ | Ù…Ø±ÙŠÙ… Ø£Ø®Øª Ù…ÙˆØ³Ù‰ | `MariamO5tMosa.md` | Bible character retrieval | Draft |
| 8 | Ù…Ø§ Ø¹Ù…Ù‚ ØµÙ„Ø§Ø© Ø£Ø¨Ø§Ù†Ø§ Ø§Ù„Ø°ÙŠ ÙÙŠ Ø§Ù„Ø³Ù…ÙˆØ§ØªØŸ | Ø£Ø¨Ø§Ù†Ø§ Ø§Ù„Ø°ÙŠ ÙÙŠ Ø§Ù„Ø³Ù…ÙˆØ§Øª | `AbanaAllazyWa3za.md` | Well-known prayer query | Draft |
| 9 | Ù…Ø§ Ù…Ø±Ø§Ø­Ù„ Ø§Ù„Ù…Ø­Ø¨Ø© ÙÙŠ Ø­ÙŠØ§Ø© Ø¨Ø·Ø±Ø³ Ø§Ù„Ø±Ø³ÙˆÙ„ØŸ | Ø§Ù„Ù…Ø­Ø¨Ø© ÙÙŠ Ø­ÙŠØ§Ø© Ø¨Ø·Ø±Ø³ Ø§Ù„Ø±Ø³ÙˆÙ„ | `PetersLove.md` | Apostle-based sermon retrieval | Draft |
| 10 | Ù…Ø§ Ø®Ø·ÙˆØ±Ø© Ø§Ù„Ø±ÙŠØ§Ø¡ ÙˆØ¶ÙŠØ§Ø¹ Ø§Ù„Ù‡Ø¯Ù Ø¹Ù†Ø¯ Ø§Ù„ÙƒØªØ¨Ø© ÙˆØ§Ù„ÙØ±ÙŠØ³ÙŠÙŠÙ†ØŸ | Ø§Ù„Ø±ÙŠØ§Ø¡ Ùˆ Ø¶ÙŠØ§Ø¹ Ø§Ù„Ù‡Ø¯Ù | `elHadaf.md` | Theme retrieval: hypocrisy | Draft |
| 11 | Ù…Ø§Ø°Ø§ Ù†ØªØ¹Ù„Ù… Ø¹Ù† Ø§Ù„Ø®Ø¯Ù…Ø© Ù…Ù† Ø­ÙŠØ§Ø© Ø£Ù…Ù†Ø§ Ø§Ù„Ø¹Ø¯Ø±Ø§ØŸ | Ø§Ù„Ø®Ø¯Ù…Ø© ÙÙŠ Ø­ÙŠØ§Ø© Ø£Ù…Ù†Ø§ Ø§Ù„Ø¹Ø¯Ø±Ø§ | `5edmetEl3adra.md` | Service theme retrieval | Draft |
| 12 | Ù…Ø§ Ù…Ù„Ø§Ù…Ø­ Ø§Ù„ØµÙ„ÙŠØ¨ Ù…Ù† ÙƒÙ„Ù…Ø§Øª Ø§Ù„Ø³ÙŠØ¯ Ø§Ù„Ù…Ø³ÙŠØ­ Ø¹Ù„Ù‰ Ø§Ù„ØµÙ„ÙŠØ¨ØŸ | Ù…Ù„Ø§Ù…Ø­ Ø§Ù„ØµÙ„ÙŠØ¨ | `Malame7ElSalib.md` | Cross/Pascha retrieval | Draft |
| 13 | Ù…ÙŠÙ† Ø¨Ø±Ø²Ù„Ø§ÙŠ Ø§Ù„Ø¬Ù„Ø¹Ø§Ø¯ÙŠ ÙˆØ¥ÙŠÙ‡ Ù…Ø¹Ù†Ù‰ Ø§Ù„Ø¥Ø®Ù„Ø§Øµ ÙÙŠ Ø­ÙŠØ§ØªÙ‡ØŸ | Ø§Ù„Ù…ÙØ®Ù„ÙØµ (Ø¨Ø±Ø²Ù„Ø§ÙŠ Ø§Ù„Ø¬Ù„Ø¹Ø§Ø¯ÙŠ) | `ElMo5les.md` | Character-name retrieval | Draft |
| 14 | Ø¥Ø²Ø§ÙŠ Ø£Ø¹Ø±Ù Ù†ÙØ³ÙŠ Ø¨ÙŠÙ† ØµÙˆØ±ØªÙŠ Ù‚Ø¯Ø§Ù… Ø§Ù„Ù†Ø§Ø³ ÙˆØ­Ù‚ÙŠÙ‚ØªÙŠ Ù‚Ø¯Ø§Ù… Ø±Ø¨Ù†Ø§ØŸ | Ø§Ø¹Ø±Ù Ù†ÙØ³Ùƒ: Ø£Ù†Ø§ Ù…ÙŠÙ†ØŸ | `E3rafNafsak.md` | Self-knowledge theme retrieval | Draft |
| 15 | Ù…Ø§Ø°Ø§ Ù†ØªØ¹Ù„Ù… Ù…Ù† Ø¨Ø±Ù†Ø§Ø¨Ø§ Ø§Ù„Ø±Ø³ÙˆÙ„ ÙƒØµØ§Ù†Ø¹ Ù„Ù„Ù†Ø¬ÙˆÙ…ØŸ | ØµØ§Ù†Ø¹ Ø§Ù„Ù†Ø¬ÙˆÙ… (Ø¨Ø±Ù†Ø§Ø¨Ø§ Ø§Ù„Ø±Ø³ÙˆÙ„) | `Bernaba.md` | Character + metaphor retrieval | Draft |
| 16 | Ù„Ù…Ø§Ø°Ø§ Ø£ØµÙŠØ¨ Ø¥ÙŠÙ„ÙŠØ§ Ø¨Ø§Ù„Ø¥Ø­Ø¨Ø§Ø· Ø¨Ø¹Ø¯ Ø§Ù„Ø§Ù†ØªØµØ§Ø± Ø¹Ù„Ù‰ Ø£Ù†Ø¨ÙŠØ§Ø¡ Ø§Ù„Ø¨Ø¹Ù„ØŸ | Ø§Ù„Ø¥Ø­Ø¨Ø§Ø· ÙˆÙ‚Øª Ø§Ù„Ø§Ù†ØªØµØ§Ø± | `E7batElijah.md` | Similar-source distinction: Elijah | Draft |
| 17 | ÙƒÙŠÙ ØªØ¹Ø§Ù…Ù„ Ø§Ù„Ù„Ù‡ Ù…Ø¹ Ø¥Ø­Ø¨Ø§Ø· Ø¥ÙŠÙ„ÙŠØ§ØŸ | Ø§Ù„Ø¥Ø­Ø¨Ø§Ø· ÙˆÙ‚Øª Ø§Ù„Ø§Ù†ØªØµØ§Ø± | `E7batElijah.md` | Same source, different phrasing | Draft |
| 18 | Ù„Ù…Ø§Ø°Ø§ ÙŠØ³Ù…Ø­ Ø§Ù„Ù„Ù‡ Ø¨Ø§Ù„Ø£Ù„Ù… ÙˆÙ…Ø§ Ø§Ù„Ø°ÙŠ Ù†ØªØ¹Ù„Ù…Ù‡ Ù…Ù† Ø£ÙŠÙˆØ¨ØŸ | Ø«Ø¨Ø§Øª Ø£ÙŠÙˆØ¨ Ø§Ù„Ø¨Ø§Ø± | `Job.md` | Suffering/theme retrieval | Draft |
| 19 | ÙƒÙŠÙ Ø£Ø¹Ø¯ Ø§Ù„Ù„Ù‡ Ø¥ÙŠÙ„ÙŠØ§ Ù„Ù„Ù…ÙˆØ§Ø¬Ù‡Ø© Ù…Ø¹ Ø£Ù†Ø¨ÙŠØ§Ø¡ Ø§Ù„Ø¨Ø¹Ù„ØŸ | Ø¥ÙŠÙ„ÙŠØ§ Ø±Ø¬Ù„ Ø§Ù„Ù…ÙˆØ§Ø¬Ù‡Ø© | `RagolElMwagha.md` | Similar-source distinction: Elijah | Draft |
| 20 | Ù…Ø§ Ù…Ø¹Ù†Ù‰ Ù…Ø«Ù„ Ø§Ù„Ø²Ø§Ø±Ø¹ ÙˆÙ„Ù…Ø§Ø°Ø§ ØªØ®ØªÙ„Ù Ø§Ù„Ø£Ø±Ø¶ØŸ | Ù…Ø«Ù„ Ø§Ù„Ø²Ø§Ø±Ø¹ | `Zare3.md` | Gospel parable retrieval | Draft |
| 21 | Ù…Ø§Ø°Ø§ ÙØ¹Ù„ Ø¯Ø§ÙˆØ¯ Ù„Ù…Ø§ ÙƒØ§Ù†Øª Ø§Ù„Ø¯Ù†ÙŠØ§ Ù…ØªÙ‚ÙÙ„Ø© Ù…Ù† ÙƒÙ„ Ù†Ø§Ø­ÙŠØ©ØŸ | Ø§Ù„Ø­Ù‚Ù‡Ù… ÙØ¥Ù†Ùƒ ØªØ¯Ø±Ùƒ ÙˆØªÙ†Ù‚Ø° | `El7a2hom.md` | Story/theme retrieval | Draft |
| 22 | Ù…Ø§ ØªØ±ØªÙŠØ¨ Ø¢Ø­Ø§Ø¯ Ø§Ù„ØµÙˆÙ… Ø§Ù„ÙƒØ¨ÙŠØ± ÙˆÙ…Ø¹Ù†Ù‰ ÙƒÙ„ Ø£Ø­Ø¯ØŸ | Ø¢Ø­Ø§Ø¯ Ø§Ù„ØµÙˆÙ… Ø§Ù„ÙƒØ¨ÙŠØ± | `A7adElSomElKebir.md` | Seasonal church topic | Draft |
| 23 | Ù…Ø§ ØªØ¹Ù„ÙŠÙ… Ù…Ø«Ù„ Ø§Ù„ØºÙ†ÙŠ ÙˆÙ„Ø¹Ø§Ø²Ø± Ø¹Ù† Ø§Ù„ØºÙ†Ù‰ ÙˆØ§Ù„ÙÙ‚Ø± ÙˆØ§Ù„ÙƒÙØ§ÙØŸ | Ù…ÙŽØ«ÙŽÙ„ Ø§Ù„ØºÙ†ÙŠ Ùˆ Ù„Ø¹Ø§Ø²Ø± | `AlGhanyWLe3azar.md` | Parable retrieval | Draft |
| 24 | Ù…Ø§ Ø¨Ø±ÙƒØ§Øª Ø§Ù„ØªØ¬Ø³Ø¯ Ø§Ù„Ø¥Ù„Ù‡ÙŠ ÙÙŠ Ø¹ÙŠØ¯ Ø§Ù„Ù…ÙŠÙ„Ø§Ø¯ØŸ | Ù†ÙˆØ± ØªØ¬Ø³Ø¯Ù‡ Ø§Ù„Ø·Ø§Ù‡Ø± | `NoorTagassodoh.md` | Incarnation/feast retrieval | Draft |
| 25 | Ù…Ø§ Ø®Ø·ÙˆØ±Ø© Ø³Ø¤Ø§Ù„ Ù…Ù† Ù‡Ùˆ Ø§Ù„Ø£Ø¹Ø¸Ù… ÙÙŠ Ø§Ù„Ø®Ø¯Ù…Ø©ØŸ | Ù…Ù† Ù‡Ùˆ Ø§Ù„Ø£Ø¹Ø¸Ù…ØŸ | `ManHowaElA3zam.md` | Service-pride theme retrieval | Draft |
| 26 | Ù…Ø§ Ù‡ÙŠ Ø§Ù„Ø«Ø¹Ø§Ù„Ø¨ Ø§Ù„ØµØºÙŠØ±Ø© Ø§Ù„ØªÙŠ ØªÙØ³Ø¯ Ø§Ù„ÙƒØ±ÙˆÙ… ÙÙŠ Ø§Ù„Ø­ÙŠØ§Ø© Ø§Ù„Ø±ÙˆØ­ÙŠØ©ØŸ | Ø§Ù„Ø«Ø¹Ø§Ù„Ø¨ Ø§Ù„ØµØºÙŠØ±Ø© | `ElTha3alebElSaghira.md` | Metaphor/theme retrieval | Draft |
| 27 | ÙƒÙŠÙ Ù†Ø³ØªØ¹Ø¯ Ù„Ù„Ù‚Ø§Ø¡ Ø§Ù„Ù…Ø³ÙŠØ­ Ù…Ù† Ù…Ø«Ù„ Ø§Ù„Ø¹Ø°Ø§Ø±Ù‰ØŸ | Ù…Ø«Ù„ Ø§Ù„Ø¹Ø°Ø§Ø±Ù‰ | `MathalEl3azara.md` | Parable retrieval | Draft |
| 28 | Ù…Ø§ Ø«Ù…Ø§Ø± Ø§Ù„Ø®Ø¯Ù…Ø© ÙˆÙ…Ù‚ÙŠØ§Ø³ Ù†Ø¬Ø§Ø­ Ø§Ù„Ø®Ø§Ø¯Ù…ØŸ | Ø«Ù…Ø± Ø§Ù„Ø®Ø¯Ù…Ø© | `ThamarEl5edma.md` | Service outcome retrieval | Draft |
| 29 | Ù…Ø§Ø°Ø§ Ù†ØªØ¹Ù„Ù… Ù…Ù† Ø§Ù„Ù…Ø±Ø£Ø© Ø§Ù„Ø´ÙˆÙ†Ù…ÙŠØ© ÙÙŠ Ø³ÙØ± Ø§Ù„Ù…Ù„ÙˆÙƒ Ø§Ù„Ø«Ø§Ù†ÙŠØŸ | Ø§Ù„Ù…Ø±Ø£Ø© Ø§Ù„Ø´ÙˆÙ†Ù…ÙŠØ© | `Mar2aShonameya.md` | Bible character retrieval | Draft |
| 30 | Ù…Ø§ Ø§Ù„Ø«Ù„Ø§Ø«Ø© Ø£Ø­Ø¯Ø§Ø« Ø¹Ù†Ø¯ Ø§Ù„ØµÙ„ÙŠØ¨ ÙˆÙ…Ø¹Ù†Ø§Ù‡Ø§ØŸ | 3 Ø£Ø­Ø¯Ø§Ø« Ø¹Ù†Ø¯ Ø§Ù„ØµÙ„ÙŠØ¨ | `3A7dath3andElSalib.md` | Cross/Pascha retrieval | Draft |
| 31 | Ù…Ø§ Ù…Ø¹Ù†Ù‰ ØµØ±Ø§Ø® ÙˆØ¯Ù…ÙˆØ¹ Ø§Ù„Ù…Ø³ÙŠØ­ ÙÙŠ Ø¨Ø³ØªØ§Ù† Ø¬Ø«Ø³ÙŠÙ…Ø§Ù†ÙŠØŸ | Ù‚Ø¯Ù‘Ù… Ø¨ØµØ±Ø§Ø® Ùˆ Ø¯Ù…ÙˆØ¹ .. Ø·Ù„Ø¨Ø§Øª Ùˆ ØªØ¶Ø±Ù‘Ø¹Ø§Øª | `Gasthimany-Sora5wDomo3.md` | Gethsemane retrieval | Draft |
| 32 | Ù…Ø§ Ù…Ø¹Ù†Ù‰ Ø§Ù„Ø¥ÙØ®Ø§Ø±Ø³ØªÙŠØ§ ÙÙŠ Ù…Ø²Ù…ÙˆØ± 111 ÙˆØ§Ù„Ø°ÙƒØ±Ù‰ ÙÙŠ Ø§Ù„Ù‚Ø¯Ø§Ø³ØŸ | Ø§Ù„Ø¥ÙØ®Ø§Ø±Ø³ØªÙŠØ§ ÙÙŠ Ù…Ø²Ù…ÙˆØ± 111 | `Ef5arestia.md` | Sacramental/citation retrieval | Draft |
| 33 | Ù…Ø§ Ø§Ù„ÙØ±Ù‚ Ø¨ÙŠÙ† Ø³Ø§ÙƒØ¨Ø© Ø§Ù„Ø·ÙŠØ¨ ÙˆØ§Ù„ØªÙ„Ù…ÙŠØ° Ø§Ù„Ø®Ø§Ø¦Ù†ØŸ | Ø¨ÙŠÙ† Ø³Ø§ÙƒØ¨Ø© Ø§Ù„Ø·ÙŠØ¨ Ùˆ Ø§Ù„ØªÙ„Ù…ÙŠØ° Ø§Ù„Ø®Ø§Ø¦Ù† | `SakebatElTeeb.md` | Holy Week contrast retrieval | Draft |
| 34 | ÙƒÙŠÙ ÙŠØ¬ØªÙ…Ø¹ Ø¹Ø¯Ù„ Ø§Ù„Ù„Ù‡ ÙˆØ±Ø­Ù…ØªÙ‡ ÙÙŠ Ù†Ø¹Ù…Ø© Ø§Ù„ØªØ¨Ø±ÙŠØ±ØŸ | Ù†Ø¹Ù…Ø© Ø§Ù„ØªØ¨Ø±ÙŠØ± .. Ø¹Ø¯Ù„ Ùˆ Ø±Ø­Ù…Ø© Ø§Ù„Ù„Ù‡ | `ElTabrir.md` | Doctrine/theme retrieval | Draft |
| 35 | Ù…Ø§ Ø§Ù„ÙØ±Ù‚ Ø¨ÙŠÙ† Ø§Ù„Ø±ÙŠØ§Ø¡ ÙˆØ§Ù„Ø«Ù…Ø± Ø§Ù„Ø­Ù‚ÙŠÙ‚ÙŠ ÙÙŠ Ø´Ø¬Ø±Ø© Ø§Ù„ØªÙŠÙ†ØŸ | Ø§Ù„Ø±ÙŠØ§Ø¡ .vs  Ø§Ù„Ø«Ù…Ø± | `ElReya2WelThamar.md` | Similar-theme distinction: Ø§Ù„Ø±ÙŠØ§Ø¡ | Draft |
| 36 | ÙƒÙŠÙ Ù†Ø³ØªØ¹Ø¯ Ù„Ù„Ø¯ÙŠÙ†ÙˆÙ†Ø© ÙˆÙ†Ø¹ÙŠØ´ Ø¥Ø®Ù„Ø§Ø¡ Ø§Ù„Ø°Ø§ØªØŸ | Ø§Ù„Ø§Ø³ØªØ¹Ø¯Ø§Ø¯ Ùˆ Ø¥Ø®Ù„Ø§Ø¡ Ø§Ù„Ø°Ø§Øª | `ElEste3dadWE5la2ElZat.md` | Eschatology/self-emptying retrieval | Draft |
| 37 | Ù…Ø§ Ø§Ù„ÙØ±Ù‚ Ø¨ÙŠÙ† Ø£ÙˆØµÙ†Ø§ Ø£ÙˆØµÙ†Ø§ ÙˆØ§ØµÙ„Ø¨Ù‡ Ø§ØµÙ„Ø¨Ù‡ØŸ | Ø£ÙˆØµÙ†Ø§ Ø£ÙˆØµÙ†Ø§ ... Ø§ØµÙ„Ø¨Ù‡ Ø§ØµÙ„Ø¨Ù‡ | `OsanaOsloboh.md` | Palm Sunday/Holy Week retrieval | Draft |
| 38 | Ù…Ø§ Ù…Ø¹Ù†Ù‰ Ø§Ù„Ø®Ø±ÙˆØ¬ Ø®Ø§Ø±Ø¬ Ø§Ù„Ù…Ø­Ù„Ø©ØŸ | Ø®Ø§Ø±Ø¬ Ø§Ù„Ù…Ø­Ù„Ø© | `5aregElMa7allah.md` | Phrase-based retrieval | Draft |
| 39 | ÙƒÙŠÙ ÙØ±Ø· Ø´Ù…Ø´ÙˆÙ† ÙÙŠ Ø³Ø± Ù‚ÙˆØªÙ‡ ÙˆÙ…Ø§Ø°Ø§ Ø­Ø¯Ø« Ø¨ÙŠÙ† Ø§Ù„Ø£Ø¹Ù…Ø¯Ø©ØŸ | Ø¨ÙŠÙ† Ø§Ù„Ø£Ø¹Ù…Ø¯Ø© | `BenElA3meda.md` | Long Bible character retrieval | Draft |
| 40 | Ù…Ø§Ø°Ø§ ØªØ¹Ù†ÙŠ Ø±Ø¤ÙŠØ§ Ø§Ù„Ù…Ù„Ø§ÙŠØ© Ù…Ù† Ø§Ù„Ø³Ù…Ø§Ø¡ Ù„Ø¨Ø·Ø±Ø³ Ø§Ù„Ø±Ø³ÙˆÙ„ØŸ | Ù…Ù„Ø§ÙŠØ© Ù…Ù† Ø§Ù„Ø³Ù…Ø§Ø¡ | `MelayaMenElSama.md` | Acts 10 retrieval | Draft |

## Optional Coverage Questions

These extra questions cover the remaining Wa3zat documents. Keep the core set
around 40 questions for the P0 gate, and use these if broader coverage is useful.

| # | Question | Expected source | Expected source ref | What this tests | Notes |
|---|---|---|---|---|---|
| 41 | ÙƒÙŠÙ Ø¹Ø§Ø´ Ø¯Ø§Ù†ÙŠØ§Ù„ ÙˆØ§Ù„Ø«Ù„Ø§Ø«Ø© ÙØªÙŠØ© ØªØ­Ø¯ÙŠ Ø§Ù„ØºØ±Ø¨Ø©ØŸ | ØªØ­Ø¯ÙŠ ÙÙŠ Ø§Ù„ØºØ±Ø¨Ø© | `Ta7adyFelGhorba.md` | Youth/exile retrieval | Draft |
| 42 | ÙƒÙŠÙ Ø§Ø³ØªØ®Ø¯Ù… Ø¥Ù‡ÙˆØ¯ Ø¨Ù† Ø¬ÙŠØ±Ø§ Ø¥Ù…ÙƒØ§Ù†ÙŠØ§ØªÙ‡ Ø§Ù„Ù‚Ù„ÙŠÙ„Ø© Ù„Ù„Ø§Ù†ØªØµØ§Ø±ØŸ | Ø¥Ù‡ÙˆØ¯ Ø¨Ù† Ø¬ÙŠØ±Ø§ Ø§Ù„Ø¨Ù†ÙŠØ§Ù…ÙŠÙ†ÙŠ | `AhodEnbGira.md` | Judges character retrieval | Draft |
| 43 | ÙƒÙŠÙ Ù†Ø«Ø¨Øª ÙÙŠ Ø§Ù„Ù…Ø³ÙŠØ­ ÙƒÙƒØ±Ù…Ø© Ø­Ù‚ÙŠÙ‚ÙŠØ© ÙˆÙ†Ø«Ù…Ø±ØŸ | Ø£Ù†Ø§ Ù‡Ùˆ Ø§Ù„ÙƒØ±Ù…Ø© Ø§Ù„Ø­Ù‚ÙŠÙ‚ÙŠØ© | `nahda2018-AbonaDawod.md` | John 15 retrieval | Draft |
| 44 | Ù…Ø§Ø°Ø§ ÙŠØ¹Ù†ÙŠ Ø£Ù† Ø§Ù„Ù…Ø³ÙŠØ­ Ù‡Ùˆ Ø§Ù„Ø±Ø§Ø¹ÙŠ Ø§Ù„ØµØ§Ù„Ø­ØŸ | Ø£Ù†Ø§ Ù‡Ùˆ Ø§Ù„Ø±Ø§Ø¹ÙŠ Ø§Ù„ØµØ§Ù„Ø­ | `nahda2018-FayezSedrak.md` | I Am saying retrieval | Draft |
| 45 | ÙƒÙŠÙ Ù†ØªØºÙŠØ± Ø¹Ù† Ø´ÙƒÙ„Ù†Ø§ Ø­Ø³Ø¨ Ø±ÙˆÙ…ÙŠØ© 12ØŸ | Ø±ÙˆÙ…ÙŠØ© 12 - ØªØºÙŠÙ‘Ø±ÙˆØ§ Ø¹Ù† Ø´ÙƒÙ„ÙƒÙ… | `Taghayaro3anShaklokom.md` | Epistle passage retrieval | Draft |
| 46 | Ù…Ø§ Ø§Ù„Ø«Ù„Ø§Ø«Ø© Ù…Ø³Ø§Ø±Ø§Øª Ø§Ù„ØªÙŠ ØªØ³Ø§Ø¹Ø¯Ù†Ø§ Ù†Ø¹ÙŠØ´ Ø§Ù„ØµÙ„ÙŠØ¨ØŸ | 3 Ù…Ø³Ø§Ø±Ø§Øª Ù„Ù†Ø¹ÙŠØ´ Ø§Ù„ØµÙ„ÙŠØ¨ | `ElGom3aEl3azima-2018.md` | Good Friday retrieval | Draft |
| 47 | Ù…Ø§Ø°Ø§ Ù†ØªØ¹Ù„Ù… Ù…Ù† Ø®Ù…ÙŠØ³ Ø§Ù„Ø¹Ù‡Ø¯ ÙˆÙ„ÙŠÙ„Ø© Ø§Ù„Ø¬Ù…Ø¹Ø© Ø§Ù„Ø¹Ø¸ÙŠÙ…Ø©ØŸ | Ù…Ø§Ø°Ø§ Ù†ØªØ¹Ù„Ù… Ù…Ù† Ø®Ù…ÙŠØ³ Ø§Ù„Ø¹Ù‡Ø¯ØŸ | `LeletElGom3a-2018.md` | Holy Week retrieval | Draft |
| 48 | Ù…Ø§ Ù…Ø¹Ù†Ù‰ Ø§Ù„Ø®Ù…Ø³ Ø¹Ù„ÙŠØ§Øª ÙÙŠ Ø®Ù…ÙŠØ³ Ø§Ù„Ø¹Ù‡Ø¯ØŸ | 5 Ø¹Ù„ÙŠØ§Øª | `5amisEl3ahd-2018.md` | Phrase/title retrieval | Draft |
| 49 | Ù…Ø§ Ù…Ø¹Ù†Ù‰ Ø´Ø±ÙŠØ¹Ø© Ø§Ù„Ø¨Ù‚Ø±Ø© Ø§Ù„Ø­Ù…Ø±Ø§Ø¡ ÙˆØ¹Ù„Ø§Ù‚ØªÙ‡Ø§ Ø¨Ø§Ù„ØµÙ„ÙŠØ¨ØŸ | Ø¹Ø¯Ø¯ 19 - Ø´Ø±ÙŠØ¹Ø© Ø§Ù„Ø¨Ù‚Ø±Ø© Ø§Ù„Ø­Ù…Ø±Ø§Ø¡ | `Arba3ElBas5a-2018.md` | Old Testament symbol retrieval | Draft |
| 50 | Ù…Ø§ Ù‡ÙŠ Ø¨Ù‡Ø¬Ø© Ø§Ù„Ø®Ù„Ø§Øµ ÙˆÙƒÙŠÙ Ù†Ø³ØªØ¹ÙŠØ¯Ù‡Ø§ØŸ | Ø¨Ù‡Ø¬Ø© Ø§Ù„Ø®Ù„Ø§Øµ | `TalatElBas5a-2018.md` | Salvation theme retrieval | Draft |
| 51 | Ù…Ø§ Ù…Ø¹Ù†Ù‰ Ø§Ù„Ù…Ø­Ø¨Ø© Ø§Ù„Ø¨Ø§Ø°Ù„Ø© ÙˆØ§Ù„Ø£ØºØ§Ø¨ÙŠØŸ | Ø§Ù„Ù…Ø­Ø¨Ø© Ø§Ù„Ø¨Ø§Ø°Ù„Ø© | `EtnenElBas5a-2018.md` | Love/agape retrieval | Draft |
| 52 | Ù…Ø§ Ø§Ù„ÙØ±Ù‚ Ø¨ÙŠÙ† Ø§Ù„Ø®Ù„Ø§Øµ ÙÙŠ Ù…ÙÙ‡ÙˆÙ… Ø§Ù„Ù„Ù‡ ÙˆÙ…ÙÙ‡ÙˆÙ… Ø§Ù„Ù†Ø§Ø³ØŸ | Ø§Ù„Ø®Ù„Ø§Øµ ÙÙŠ Ù…ÙÙ‡ÙˆÙ… Ø§Ù„Ù„Ù‡ Ùˆ Ø§Ù„Ù†Ø§Ø³ | `7adElSa3af-2018.md` | Salvation theme retrieval | Draft |
| 53 | Ù…Ø§ Ø£Ù†ÙˆØ§Ø¹ Ø§Ù„ØªØ³Ø¨Ø­Ø© ÙÙŠ Ø§Ù„ÙƒÙ†ÙŠØ³Ø© ÙˆØªØ±ØªÙŠØ¨ ØªØ³Ø¨Ø­Ø© Ù†ØµÙ Ø§Ù„Ù„ÙŠÙ„ØŸ | Ø§Ù„ØªØ³Ø¨Ø­Ø© | `Tasbe7a-Maximos.md` | Church praise retrieval | Draft |

## Validation Instructions

For each row:

1. Run the query against the local JSONL corpus.
2. Record whether the expected source appears in the top 5 results.
3. If it fails, mark whether the issue is query wording, chunking, metadata,
   or source cleanup.

Example command:

```powershell
node scripts\search-rag-jsonl.mjs --query "Ù…Ø§ Ù…Ø¹Ù†Ù‰ Ø§Ù„Ø®Ø±ÙˆØ¬ Ø®Ø§Ø±Ø¬ Ø§Ù„Ù…Ø­Ù„Ø©ØŸ" --top 5
```

## Acceptance Criteria

- At least 80% of the validated questions retrieve the expected source in the
  top 5 before moving to Vectorize.
- Any failure caused by unreadable Arabic, bad chunk boundaries, or missing body
  text is fixed in P0.1/P0.2 before P0.3.
- Domain-owner corrections are applied to expected sources before this becomes
  the baseline retrieval eval.

## Related Files

- `docs/features/agentic-chatbot-implementation-plan.md`
- `scripts/generate-rag-jsonl.mjs`
- `scripts/search-rag-jsonl.mjs`
- `scripts/README.md`


