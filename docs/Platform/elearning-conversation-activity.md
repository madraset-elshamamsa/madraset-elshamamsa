# Interactive Coptic conversation lesson

> Last updated: 2026-09-11 | Status: Published and verified on lesson 1010

## Behavior and approved scope

The user chose **كلمات للمحادثة**, approved the activity, requested drag-and-drop matching and a spoken countdown before recordings, then supplied recordings and approved animated scenes. They subsequently requested Saint George and Saint Mary images and deployment to lesson 1010. No database changes or SQL execution are needed.

The activity teaches all nine book phrases. Seven everyday phrases precede two saint greetings in a distinct church-context section. Three freely navigable matching rounds support native desktop dragging and two-button selection on touch or keyboard. Five multiple-choice scenes offer explanations and unlimited retries. Role-play is optional. No activity code calls the LMS API, records audio, scores speech, awards points, or marks official completion. Matching state is held only in memory and resets on reload. Native reader completion remains independent.

All phrases, meanings, pronunciation guides and the contextual notes remain readable without JavaScript. Prompts, everyday situations, matching rounds, role-play and decorative speech bubbles are new teaching aids. No new doctrinal text, audio, book illustrations, or unreviewed pronunciation has been invented.

## Source mapping

Working source: `content/elearning/coptic-primary-1-2/coptic-primary-1-2-conversation-words.mdx` in the content repository (`draft: false`, `qaStatus: approved`). Its source metadata names `L2-Primary-1&2.docx`, page 45, SHA-256 `e9266aeddd5e9164633fc1d98e752f748530aa9ff642ba3753e256d841339dc3`.

Read-only comparison used the current `L2-Primary-1&2.docx` and `L2-Primary-1&2_v3.pdf` in the original website repository's `manhag` directory. The current Word hash is `8ba245aa97ebff4f7987a212c48c79f425f483f78d83e84e502658718d2accb6`; the PDF lesson appears on printed page 46 (PDF page 47). The nine phrase rows and contextual notes agree, but these are distinct source versions: the approved MDX metadata has not been rewritten. The PDF's decorative children illustration is absent from the approved MDX and was not newly imported.

| Stable phrase ID | Meaning | Book pronunciation | Coptic |
| --- | --- | --- | --- |
| hello | أهلاً | خين أوتيماتي | Ϧⲉⲛ ⲟⲩϯⲙⲁϯ |
| goodbye | مع السلامة | أوجاي | ⲟⲩϫⲁⲓ |
| thanks | شكراً | أوشيب إهموت | ⲟⲩϣⲉⲡ ϩ̀ⲙⲟⲧ |
| morning | صباح الخير | ناني طوئوي | Ⲛⲁⲛⲉ ⲧⲟⲟⲩⲓ |
| night | تصبح على خير (ليلة سعيدة) | نوفري إيجوره | Ⲛⲟϥⲣⲓ ⲉ̀ϫⲱⲣϩ |
| excuse-boy | بعد إذنكَ (للولد) | خا بيكهون | Ϧⲁ ⲡⲉⲕϩⲱⲛ |
| excuse-girl | بعد إذنكِ (للبنت) | خا بيهون | Ϧⲁ ⲡⲉϩⲱⲛ |
| saint-boy | سلام لكَ (للقديس) | شيري ناك | ⲭⲉⲣⲉ ⲛⲁⲕ |
| saint-girl | سلام لكِ (للقديسة) | شيري ني | ⲭⲉⲣⲉ ⲛⲉ |

The goodbye card retains the book's salvation/psalm note. The church section retains the use of the two greetings in أرباع الناقوس. Coptic strings are whole LTR isolates, using the reader's font variable; Arabic remains RTL.

Following approval, each phrase card includes an original inline SVG cartoon: greetings, helping, morning, bedtime, polite borrowing and church greetings. Drawings use MDB color tokens. Motion starts once when a scene enters view, runs for 3.2 seconds, and can be replayed by an accessible button. Reduced-motion preferences keep the illustrations static and hide the replay control; illustrations remain readable without JavaScript. No external image service or new dependency is required.

The two church scenes now keep the waving child beside the user-selected first-party images: `images/SaintGeorge.jpg` and `images/Verses/John2-15.jpg`. Full images are contained without cropping or animation. Both CDN images were decoded and the layout inspected before release.

Child-facing text now explains phrases directly, without “في الكتاب” or “الكتاب بيقول” framing. The source disclosure footer was removed from the activity; provenance remains documented here and in the approved source. Meanings, pronunciation strings and useful contextual explanations are preserved.

## Files and integration

Website files:

- [Conversation fragment](../../content/elearning/activities/conversation.html)
- [Activity CSS](../../madraset-elshamamsa.com/elearning/css/elearning-conversation.css) and [JavaScript](../../madraset-elshamamsa.com/elearning/js/elearning-conversation.js)
- [Reader](../../madraset-elshamamsa.com/elearning/Lessons/reader.php): conditional asset loading on `data-elearning-activity="conversation"`; activity navigation replaces the legacy outline only for this lesson.
- [Preview](../../madraset-elshamamsa.com/elearning/Lessons/conversation-preview.php)
- [Browser tests](../../madraset-elshamamsa.com/tests/elearning-conversation.test.mjs)

The accompanying content changes are in the isolated local checkout `.worktrees/content-conversation`, not the original OneDrive repository. That checkout contains the identical `content/elearning/activities/conversation.html`, edits to `scripts/elearning/postprocess-lessons.mjs` and `scripts/elearning/lib/publish-set.mjs`, and `tests/elearning/conversation-override.test.mjs`.

The postprocessor applies the inert override after normal MDX extraction and requires the canonical output to exist. It validates the exact nine phrase IDs and rejects executable markup. Override changes or removal schedule the canonical lesson for upload; removal restores MDX output rather than deleting the lesson.

The existing `content_path` is `elearning/coptic-primary-1-2/coptic-primary-1-2-conversation-words.html`; the corresponding R2 key is `content/elearning/coptic-primary-1-2/coptic-primary-1-2-conversation-words.html`. The user specified lesson 1010; its public reader shows the expected title and all nine phrases. No database record was changed. The original 5,154-byte R2 object was backed up locally before release (SHA-256 `63e76f32e012e6506018d70a1b84ac2097575aae69040a6ca442423c605d663a`, cache `public, max-age=300`).

## Supplied recordings and future additions

Seven original MP3 files from the user's OneDrive Desktop were copied byte-for-byte into immutable hash-named assets in both working copies. Their NFC-normalized Coptic filenames match `hello`, `goodbye`, `thanks`, `morning`, `night`, `excuse-boy` and `excuse-girl`. [The audio manifest](../../content/elearning/activities/conversation-audio.json) records the original filenames, phrase IDs and SHA-256 hashes. Original files remain unchanged. Browser verification decoded and played every recording; matching was based on filenames, without an independent linguistic review of the spoken pronunciation.

The two saint greetings have no supplied recording. `Nofri shay.mp3` was excluded because it does not name one of the nine approved phrases. All nine phrases remain available for reading and practice.

The interface uses MDB cards, buttons, spacing and flex utilities, with MDB surface, foreground, border, radius and feedback tokens. Scoped CSS retains lesson typography, matching layout, accessible interaction states and the existing Coptic accent with its dark-mode counterpart.

For additional recordings:

1. Map each supplied recording to the stable phrase ID above; check its spoken phrase against the approved text. Preserve original recordings. Do not synthesize missing recordings or score children's voices.
2. Store reviewed delivery files under `content/elearning/assets/<sha256>.<extension>` in the content checkout. Keep filenames and content hashes consistent with the existing immutable-asset contract.
3. Add a native `audio` element inside the corresponding `article[data-phrase]` in both copies of the fragment. Set `controls`, `preload="none"`, a descriptive Arabic `aria-label`, and `src` to the exact asset URL under `https://assets.madraset-elshamamsa.com/content/elearning/assets/`. Include fallback text. Do not add `autoplay`.
4. The script adds countdown and stop controls only when an audio source exists. A user click counts ١، ٢، ٣, then attempts playback. A blocked attempt focuses the native player with a direct-play instruction. A new recording stops the previous one; stop, hidden-tab and page-exit events cancel countdown/playback. Failed audio leaves all learning content available.
5. Test real recordings, replay, native playback, mobile browser activation restrictions and no-JavaScript native controls before releasing additional recordings.

## Verification and release boundary

Run the website browser tests and `npm run build` from `madraset-elshamamsa.com`. Run the content checkout's conversation, Letters override, lesson postprocess and publish-set tests. The source-retention test compares all nine triples directly with approved MDX. Browser coverage includes no-JavaScript reading, all matching rounds, reverse selection, keyboard, dragging, replay, mobile overflow, both theme contrast states and optional audio failure/cancellation.

Local checks use Node's `--test --test-isolation=none` with `tests/elearning-conversation.test.mjs` and `tests/elearning-conversation-reader.test.mjs`. The latter requires `PHP_BINARY` pointing to a PHP CLI executable; the temporary local runtime is `.worktrees/php-runtime/php.exe`. The fixture serves the actual reader view with local fonts, built styles and a mock API, without a database connection. The preview helper requires built website assets, the content checkout's published Coptic CSS/fonts and locally cached Cairo fonts. The existing dependency junction provides Vite 8.0.10 rather than the lockfile's 8.2.1; the local build uses that installed runtime without modifying the shared dependencies.

Test the actual reader with its full shared styles at desktop/mobile sizes and both Coptic font choices. Use isolated test data and intercepted API responses; never execute SQL as part of these checks. Check normal, hover, focus, selected, matched, feedback and disabled states. Scoped foreground/background pairs and the root's reduced-motion override prevent theme transitions from leaving light surfaces under dark-mode text.

Verified locally on 2026-09-11: eight browser/reader tests and twelve content pipeline tests pass; PHP syntax checks pass for the reader, preview and CLI fixture. The asset build passes. Desktop and mobile dark-mode screenshots were inspected. Cartoon checks cover finite playback, keyboard replay and reduced-motion changes. Audio tests include decoding and playing all seven actual MP3s, countdown playback, stop/reset and blocked-playback handling.

The authorized release merged [website PR #92](https://github.com/madraset-elshamamsa/madraset-elshamamsa/pull/92) and [content PR #7](https://github.com/madraset-elshamamsa/madraset-elshamamsa-content/pull/7). [Production deployment 34629023032](https://github.com/madraset-elshamamsa/madraset-elshamamsa/actions/runs/34629023032) succeeded for website commit `0f7f0abda393f3da68fba33adcca37815d660d9a`. Both reader assets returned HTTP 200 before the lesson was replaced.

Wrangler uploaded exactly seven immutable MP3 objects and the canonical lesson HTML to `site-assets`, with no deletions or broad content sync. The content publisher now recognizes `audio/mpeg`. The lesson object is 29,658 bytes with ETag `5c1f97510087ebfdf18842d875159f88` and retains `text/html; charset=utf-8` and `public, max-age=300`. Live checks verified all seven audio hashes, both saint images, nine phrases, matching, countdown playback and mobile overflow. Desktop and mobile screenshots were inspected. No cache purge or database change was needed.

For future releases, deploy and verify website assets before replacing the canonical fragment. Pipeline-code changes trigger broad full-sync flags; use an isolated publish set. Rollback restores `.worktrees/conversation-release/original.html` with the original cache metadata, then removes the content override to restore MDX output durably. See [the pipeline guide](elearning-content-pipeline.md).
