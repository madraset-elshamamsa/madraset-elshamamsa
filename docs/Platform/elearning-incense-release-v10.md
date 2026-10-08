# Incense revision 10 — exact production sets

Date: 2026-10-08. Reviewed revision 10 accepted by user request to deploy. Exact migration approvals remain separate from content/media review. Bucket `site-assets`; endpoint `https://da5d6373d31abff796e002a39f75bf00.r2.cloudflarestorage.com`. Credentials: existing production GitHub R2 secrets for website CD; root website .env R2 keys for exact media/HTML copies, never printed. No uploader/workflow changes. Eight missing recordings excluded.

## Website set — 17 objects

| Key | Bytes | SHA-256 | MIME | Cache | Previous |
| --- | ---: | --- | --- | --- | --- |
| `static-js-css/chatbot/ai-beta.css` | 40083 | `d7bf3985b2f4aa17abdf6f24f878acf17121201de5c785fe3215c532d5e5812f` | text/css; charset=utf-8 | public, max-age=14400 | 40083 bytes, "023b81aeb54c83a3308e56c11c07d405" |
| `static-js-css/chatbot/ai-beta.js` | 68853 | `6c67bbca04e5ebbefc6fc2abc2ec25c47c92b8d08b5aa298b442fe8738655e27` | text/javascript; charset=utf-8 | public, max-age=14400 | 68853 bytes, "e5f0302a11908401a7c8c6c5624e24af" |
| `static-js-css/elearning/elearning-ready-for-liturgy.css` | 9986 | `b4be8f526f9aa28086b3bf4dc8dbee2800320b1f0056adacad568ea119f7361d` | text/css; charset=utf-8 | public, max-age=14400 | 9986 bytes, "74e77094c7350d1df861b4c93caf0ca0" |
| `static-js-css/elearning/elearning-ready-for-liturgy.js` | 8452 | `29e304309f93cdf10086a173668bc5cc92c8e2f47773b860fcd4d13bef6692cd` | text/javascript; charset=utf-8 | public, max-age=14400 | 8452 bytes, "ff5ed22209ccf79e16f3f6215c26f667" |
| `static-js-css/elearning/elearning-service-vestments.css` | 8991 | `8d94c20a7087fde6cc0d17fc4f0ecbd5901225b4adde8289a09ba98b3ddd71ad` | text/css; charset=utf-8 | public, max-age=14400 | 8991 bytes, "2a8a8f4908a64b459d625214dbc8819b" |
| `static-js-css/elearning/elearning-service-vestments.js` | 7510 | `4336e4d5f62a5fc4b3ee7999609b7ff833cfe5e57e9d5e906ebb5034076758be` | text/javascript; charset=utf-8 | public, max-age=14400 | 7510 bytes, "6ada589a9abc83d42ef1c17f433d407e" |
| `static-js-css/elearning/elearning-iconostasis.css` | 10853 | `ccc81070e7f4440a8a035770f7cb14890b7737e72e2eb2ccf92189e32b732569` | text/css; charset=utf-8 | public, max-age=14400 | 10853 bytes, "fbdf7b378968c50cd20d40f11f6aba63" |
| `static-js-css/elearning/elearning-iconostasis.js` | 17583 | `7dbe0a91c005e8a00a40924a1f6221c65c4ca2d4b84e1faaf9bc53202958e7f7` | text/javascript; charset=utf-8 | public, max-age=14400 | 17583 bytes, "d893e9534bea57b8a95860e0f1018684" |
| `static-js-css/elearning/elearning-incense.css` | 5766 | `0102376de567496def3379cbfc1cdf9613b616c8ef6992fb2bcb17cd6fdf87b4` | text/css; charset=utf-8 | public, max-age=14400 | 5248 bytes, "f2587f49d8e4b15eb85fbde033d7fd7d" |
| `static-js-css/elearning/elearning-incense.js` | 13671 | `494cdb85e77107c0956121333be3c86586377b8b4542d74bae7797b7a3b8374a` | text/javascript; charset=utf-8 | public, max-age=14400 | 12588 bytes, "9e7bc6e7a5147000745dda9fcb1d84cd" |
| `static-js-css/api-B7vkFB9T.js` | 8383 | `790b4f96f64b07713eadcab3bb44a4f702dd2f459d61ff6b332c79a3a27b3126` | text/javascript | public, max-age=31536000, immutable | 8383 bytes, "6bd1822431f02b53a46a37ee53d59f86" |
| `static-js-css/app-B6ID_j-T.js` | 109964 | `bff0488526854fbec1ce86502a856ec828c0669826c9dbf55ea9f38bcccfe0b0` | text/javascript | public, max-age=31536000, immutable | 109964 bytes, "f23d5a45deb2d53c052d233e60efa37c" |
| `static-js-css/app-BI2npBia.css` | 249131 | `6b47e05c0347f07ab80b7016ce4458411e4e38e13a120b996c6e8868fa952383` | text/css | public, max-age=31536000, immutable | 249131 bytes, "4e0370436af8c6902c00765b8e439c63" |
| `static-js-css/chatbot-elfIl1fi.js` | 2510 | `7c9adc746dbf3065d08ac19fffdd55563b81a02545aecd76c0ee8800fcd69e47` | text/javascript | public, max-age=31536000, immutable | 2510 bytes, "06c90dbf4d096d6828b84662672140a4" |
| `static-js-css/onesignal-BoaVxxuQ.js` | 631 | `9951c83a9fc64a4eb9bfdbc46b117f35a89f4664a2dee4a697b4679a5eac1185` | text/javascript | public, max-age=31536000, immutable | 631 bytes, "2b45147efaecd17acd1447c2053c68bb" |
| `static-js-css/rolldown-runtime-CbXtAM7H.js` | 589 | `bbf7c5086ae414dc3f33777e3eebf16ea8631325b8bb4690d25091c03567f31a` | text/javascript | public, max-age=31536000, immutable | 589 bytes, "2b78aebccd37b8227a6b0e6be422cdbb" |
| `static-js-css/toastify-js-s5u2TXLe.js` | 6405 | `73ebee7f4c213fe953fd99a9d1488e89c56db6a6c49427985d5f877763a8e616` | text/javascript | public, max-age=31536000, immutable | 6405 bytes, "4b0f86c171656c68f05b0e46d74bbfc2" |

## Media set — 1 objects

| Key | Bytes | SHA-256 | MIME | Cache | Previous |
| --- | ---: | --- | --- | --- | --- |
| `images/elearning/incense/fragrance-v10.webp` | 1651104 | `50f3a2b6d89e11ff6584c263ff1f819d59cec5440f0576b86101444e0b3a8e6e` | image/webp | public, max-age=31536000, immutable | absent |

## Content set — 1 objects

| Key | Bytes | SHA-256 | MIME | Cache | Previous |
| --- | ---: | --- | --- | --- | --- |
| `content/elearning/taqs-primary-1-2/taqs-primary-1-2-incense.html` | 29197 | `4ace1773baf4d031651c29d8e1f69b51ab8b90fe44dcc819950adcdcb2ba48ff` | text/html; charset=utf-8 | public, max-age=300 | 28579 bytes, "e0ed710ce52a9d9f732dd7c5b16bf1ed" |

Website: reviewed PR and existing CD re-copy all ten mutable manifest objects plus seven unchanged Vite objects. Only Incense CSS/JS bytes change; reader queries CSS v2/JS v3. LF hashes recorded. Media: exactly one fragrance-v10.webp individual aws s3 cp; keep all older images. Content: separate reviewed PR; isolate one canonical HTML, use existing no-delete publisher, never dispatch broad content workflow. Execute in website/media/content order, stop on first failure and review remaining plan before retry. Each set requires its own explicit MIGRATION_APPROVED; all three may be explicitly named in one approval response. No deletes, recordings, other lessons or shared content assets.

Rollback: backed-up revision 9 HTML, 28579 bytes, SHA-256 `070b88425137d3df6fb7a21669dff29775cf6d75d0392660801d87da25a67bfb`, retained locally outside release inputs with original MIME/cache metadata. Restore through separately approved upload before any code rollback; no object deletion. Shared player/default/progress behavior unchanged; eight scenes/five questions/source reference remain. Curriculum MDX untouched. Actual media approval follows user Deploy request; eight absent recordings have no listening approval.


## Published revision 10 — 2026-10-08

User explicitly approved MIGRATION_APPROVED for website17, media1, content1. Website PR #125 and content PR #25 merged. Existing website CD run 37774886938 succeeded at 5faf28056741642fb261aa32270d345bad203d46. Seventeen exact CDN hashes and seven deployed Linux Vite hashes verified; reader uses CSS v2/JS v3. Individual media copy uploaded one fragrance-v10.webp, 1651104 bytes, SHA-256 `50f3a2b6d89e11ff6584c263ff1f819d59cec5440f0576b86101444e0b3a8e6e`; exact CDN hash, image/webp and immutable one-year cache verified. Existing no-delete publisher uploaded one Incense HTML, 29197 bytes, SHA-256 `4ace1773baf4d031651c29d8e1f69b51ab8b90fe44dcc819950adcdcb2ba48ff`; exact CDN hash, text/html; charset=utf-8 and public, max-age=300 verified. Uploaded media 1/HTML 1; deleted 0. No broad content workflow, other lesson, shared content asset, SQL, uploader change or recording was published.

Live reader 1021 at mobile/light 360 and tablet/dark 768 verifies corrected image and right-hand censer/left-hand box wording, matching practice image, speaker/muted states, Arabic accessible controls, Space/Enter and 44px targets, one lazy shared player/mute interruption, reduced motion, no errors/overflow and unchanged reference CTA. Official progress writes blocked during verification. Prior local cached-control compatibility and finite-motion checks remain valid. The displayed original-source disclosure stays removed per explicit revision 9 request; approved MDX/curriculum remains untouched.

The prior image remains locally and in R2. Rollback revision 9 HTML is retained in ignored incense-review/production-incense-before-v10.html, 28579 bytes, SHA-256 070b88425137d3df6fb7a21669dff29775cf6d75d0392660801d87da25a67bfb, with original MIME/cache metadata. Restore by separately approved upload before code rollback; no deletion-based rollback. Eight narration recordings are absent and not listening-approved; readable retry fallback remains. Earlier unrelated full-content article-build timeout/L5 count failure remains disclosed; scoped validation passes. Agent verification helpers/screenshots/credentials remain outside release inputs; both main worktrees preserved.
