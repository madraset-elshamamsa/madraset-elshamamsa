# Incense revision 8 production upload review

Date: 2026-10-06. Production bucket: `site-assets`. Endpoint: `https://da5d6373d31abff796e002a39f75bf00.r2.cloudflarestorage.com`. Credential source: root website `.env` R2 keys for scoped copies, production environment secrets for existing website CD. No credential values are recorded. Each set needs its own fresh MIGRATION_APPROVED. Uploaded 0; deleted 0.

Current lesson backup SHA-256: `ed642dce9c56c092a0e9d3b84c2b784de7fe49b28a8d20d0ce77e0f676c52d60`, 6145 bytes. Local backup retained outside release inputs. Restore these bytes with original metadata before rolling back website code; no object deletion.

Website Vite inventory comes from the successful retained Linux run 37341988993 at `ca753206aec0d2071b07c0d813b603c11a0d4b5f`. Vite inputs/package lock/config are unchanged by this lesson. Final newly built Linux artifact must match this reviewed inventory before deployment; any mismatch requires a refreshed inventory/approval. All ten mutable manifest assets are included, not only the two Incense additions.

## Media set — 9 objects

| Key | Bytes | SHA-256 | Type | Cache | Previous |
| --- | ---: | --- | --- | --- | --- |
| `images/elearning/incense/presence-v4.webp` | 1840734 | `c2074cd58a0e42906f3e0823d9d426108c4ac3d79797b8c3dc8b87c14a19d65c` | image/webp | public, max-age=31536000, immutable | absent |
| `images/elearning/incense/warmth-v4.webp` | 1199106 | `d8d1ab5c329cb612171d838170fd01514d97d2ce52fa8b1b48631641e2c9a6ea` | image/webp | public, max-age=31536000, immutable | absent |
| `images/elearning/incense/fragrance-v8.webp` | 1699212 | `05d441b87a6b1302c39c534b5724103dfdec9fe808f11213d7d76a0f00f9bd3f` | image/webp | public, max-age=31536000, immutable | absent |
| `images/elearning/incense/prayers-v5.webp` | 1434876 | `a1d9dca0417595fb56ef90b8dca46bb4d06ef54e58707d5c0c7720f24e7d74d4` | image/webp | public, max-age=31536000, immutable | absent |
| `images/elearning/incense/aaron-v5.webp` | 2056954 | `818c2e892af1d4b2fb03f520bc57660db6d13db8c2bf863b7a615a14dd231fe9` | image/webp | public, max-age=31536000, immutable | absent |
| `images/elearning/incense/magi-v3.webp` | 1916624 | `04024828ca77db1f943f4c59b2f73c5bcc0b58249ce4792154e1ab77edb0b2b9` | image/webp | public, max-age=31536000, immutable | absent |
| `images/elearning/incense/rounds-v5.webp` | 1651016 | `750f7c88e3f957f54f739f44173296c158d36cf181b8962aaa10f28cb84d04f0` | image/webp | public, max-age=31536000, immutable | absent |
| `images/elearning/incense/liturgy-v8.webp` | 1488570 | `59cadf86826d14ed954cde7b71d8751a09673c0a82ac215955927ddb945c7224` | image/webp | public, max-age=31536000, immutable | absent |
| `images/elearning/incense/source-bishop-v1.jpeg` | 53994 | `6ec6be63fbd9ab546709268618c49f7dd245fbe47fd2d1ad4255377136daec23` | image/jpeg | public, max-age=31536000, immutable | absent |

## Website set — 17 objects

| Key | Bytes | SHA-256 | Type | Cache | Previous |
| --- | ---: | --- | --- | --- | --- |
| `static-js-css/chatbot/ai-beta.css` | 40083 | `d7bf3985b2f4aa17abdf6f24f878acf17121201de5c785fe3215c532d5e5812f` | text/css; charset=utf-8 | public, max-age=14400 | 40083 bytes, "023b81aeb54c83a3308e56c11c07d405" |
| `static-js-css/chatbot/ai-beta.js` | 68853 | `6c67bbca04e5ebbefc6fc2abc2ec25c47c92b8d08b5aa298b442fe8738655e27` | text/javascript; charset=utf-8 | public, max-age=14400 | 68853 bytes, "e5f0302a11908401a7c8c6c5624e24af" |
| `static-js-css/elearning/elearning-ready-for-liturgy.css` | 9986 | `b4be8f526f9aa28086b3bf4dc8dbee2800320b1f0056adacad568ea119f7361d` | text/css; charset=utf-8 | public, max-age=14400 | 9986 bytes, "74e77094c7350d1df861b4c93caf0ca0" |
| `static-js-css/elearning/elearning-ready-for-liturgy.js` | 8452 | `29e304309f93cdf10086a173668bc5cc92c8e2f47773b860fcd4d13bef6692cd` | text/javascript; charset=utf-8 | public, max-age=14400 | 8452 bytes, "ff5ed22209ccf79e16f3f6215c26f667" |
| `static-js-css/elearning/elearning-service-vestments.css` | 8991 | `8d94c20a7087fde6cc0d17fc4f0ecbd5901225b4adde8289a09ba98b3ddd71ad` | text/css; charset=utf-8 | public, max-age=14400 | 8991 bytes, "2a8a8f4908a64b459d625214dbc8819b" |
| `static-js-css/elearning/elearning-service-vestments.js` | 7510 | `4336e4d5f62a5fc4b3ee7999609b7ff833cfe5e57e9d5e906ebb5034076758be` | text/javascript; charset=utf-8 | public, max-age=14400 | 7510 bytes, "6ada589a9abc83d42ef1c17f433d407e" |
| `static-js-css/elearning/elearning-iconostasis.css` | 10853 | `ccc81070e7f4440a8a035770f7cb14890b7737e72e2eb2ccf92189e32b732569` | text/css; charset=utf-8 | public, max-age=14400 | 10853 bytes, "fbdf7b378968c50cd20d40f11f6aba63" |
| `static-js-css/elearning/elearning-iconostasis.js` | 17583 | `7dbe0a91c005e8a00a40924a1f6221c65c4ca2d4b84e1faaf9bc53202958e7f7` | text/javascript; charset=utf-8 | public, max-age=14400 | 17583 bytes, "d893e9534bea57b8a95860e0f1018684" |
| `static-js-css/elearning/elearning-incense.css` | 5323 | `30893aa5d921493eed727d09d3c57738ba85d9d4d3cb9ceef74dd04725ed9649` | text/css; charset=utf-8 | public, max-age=14400 | absent |
| `static-js-css/elearning/elearning-incense.js` | 12764 | `7f44294c4fd1d63bda2e4458edc583a90a852556b9ae98d14faa031d0ef37db7` | text/javascript; charset=utf-8 | public, max-age=14400 | absent |
| `static-js-css/api-B7vkFB9T.js` | 8383 | `790b4f96f64b07713eadcab3bb44a4f702dd2f459d61ff6b332c79a3a27b3126` | text/javascript | public, max-age=31536000, immutable | 8383 bytes, "6bd1822431f02b53a46a37ee53d59f86" |
| `static-js-css/app-B6ID_j-T.js` | 109964 | `bff0488526854fbec1ce86502a856ec828c0669826c9dbf55ea9f38bcccfe0b0` | text/javascript | public, max-age=31536000, immutable | 109964 bytes, "f23d5a45deb2d53c052d233e60efa37c" |
| `static-js-css/app-BI2npBia.css` | 249131 | `6b47e05c0347f07ab80b7016ce4458411e4e38e13a120b996c6e8868fa952383` | text/css | public, max-age=31536000, immutable | 249131 bytes, "4e0370436af8c6902c00765b8e439c63" |
| `static-js-css/chatbot-elfIl1fi.js` | 2510 | `7c9adc746dbf3065d08ac19fffdd55563b81a02545aecd76c0ee8800fcd69e47` | text/javascript | public, max-age=31536000, immutable | 2510 bytes, "06c90dbf4d096d6828b84662672140a4" |
| `static-js-css/onesignal-BoaVxxuQ.js` | 631 | `9951c83a9fc64a4eb9bfdbc46b117f35a89f4664a2dee4a697b4679a5eac1185` | text/javascript | public, max-age=31536000, immutable | 631 bytes, "2b45147efaecd17acd1447c2053c68bb" |
| `static-js-css/rolldown-runtime-CbXtAM7H.js` | 589 | `bbf7c5086ae414dc3f33777e3eebf16ea8631325b8bb4690d25091c03567f31a` | text/javascript | public, max-age=31536000, immutable | 589 bytes, "2b78aebccd37b8227a6b0e6be422cdbb" |
| `static-js-css/toastify-js-s5u2TXLe.js` | 6405 | `73ebee7f4c213fe953fd99a9d1488e89c56db6a6c49427985d5f877763a8e616` | text/javascript | public, max-age=31536000, immutable | 6405 bytes, "4b0f86c171656c68f05b0e46d74bbfc2" |

## Content set — 1 objects

| Key | Bytes | SHA-256 | Type | Cache | Previous |
| --- | ---: | --- | --- | --- | --- |
| `content/elearning/taqs-primary-1-2/taqs-primary-1-2-incense.html` | 35984 | `a090c184be02f9177cf1f7c8242ca348c3205fb1d062ebdde630c0de437bb0c3` | text/html; charset=utf-8 | public, max-age=300 | 6145 bytes, "1a135a21bfedd6583de6655e4729ef79" |

Website: reviewed PR and existing CD only; do not merge before approved CDN set. Media: nine active images from website cdn/; individual aws s3 cp operations with exact MIME/cache, stop at first failure, no sync/prune/delete. Content: separate reviewed PR; existing publisher from isolated one-file stage, no general content workflow dispatch. Source directories and full metadata are retained in ignored release-inventory-v8.json. Eight absent recordings excluded. Earlier full-content article build timeout/L5 count failure remain known; scoped lesson build/guards and existing publication tests are the relevant validation.


## Published reference-link simplification — revision 9, 2026-10-07

User explicitly requested removal of نص الدرس الأصلي and replacement with لو عايز تعرف تفاصيل أكتر، من هنا, linking هنا to https://madraset-elshamamsa.com/articles/Taqs/Bo5or.php. Direct implementation approved without planning/TDD; website MIGRATION_APPROVED and final MIGRATION_APPROVED to everything covered the reviewed remaining release sets. Website PR #124 and content PR #24 merged. Existing website CD run 37656003587 succeeded at 15cfd03754548b3414861eb385c2ae9ceeadce0d; seventeen exact CDN hashes and seven Linux artifact hashes verified, reader JS v2 deployed. Existing no-delete publisher uploaded precisely one 28579-byte HTML object, SHA-256 `070b88425137d3df6fb7a21669dff29775cf6d75d0392660801d87da25a67bfb`, text/html; charset=utf-8, public, max-age=300; uploaded 1, deleted 0. No additional media uploads, deletions, broad content workflow, shared assets, SQL or curriculum changes.

The displayed source block, four headings and source photograph are removed as explicitly requested; the approved 22-unit curriculum MDX remains intact. Objectives, eight scenes and five visual questions remain. Cached older fragments remain compatible with optional-source-book JS handling. Postprocessor requires the new reference CTA and rejects accidental source-block restoration. Live reader 1021 at 360/768 verified exact sentence/link, absent source disclosure, review navigation and no runtime errors/horizontal overflow; official progress writes blocked during verification. Existing build, content validation, seven canonical guards and two existing publisher/postprocess tests pass; no new TDD/verification cases committed.

Rollback revision 8 HTML remains in ignored incense-review/production-incense-before-reference-v9.html, 35962 bytes, SHA-256 2e8a931a4e3b8ff11ae33aa96d0e23884f57bdff596bd47ac305d754105540a9. Restore through separately approved no-delete upload with original MIME/cache metadata if needed. Original source photograph remains at its existing R2 key. Eight narration recordings are still absent and excluded. Earlier unrelated full-content article-build timeout/L5 count failure remain disclosed. Main worktrees preserved.
