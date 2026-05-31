# Agentic Chatbot Wa3zat Retrieval Eval

> Last updated: 2026-05-31 | Status: Draft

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
| 1 | يعني إيه الطريق الداخلي وليه حل مشاكل الإنسان يبدأ من القلب؟ | الطريق الداخلي | `ElTariqElDa5ely.md` | Broad sermon-series retrieval | Draft |
| 2 | ما معنى النفس في الطريق الداخلي وعلاقتها بالشبع والسلام؟ | الطريق الداخلي | `ElTariqElDa5ely.md` | Section retrieval: النفس | Draft |
| 3 | إيه المقصود بالنوس وتجديد الذهن في الحياة الروحية؟ | الطريق الداخلي | `ElTariqElDa5ely.md` | Patristic/spiritual term retrieval | Draft |
| 4 | كيف نتعامل مع الأفكار والخيال الرديء؟ | الطريق الداخلي | `ElTariqElDa5ely.md` | Section retrieval: الفكر والخيال | Draft |
| 5 | ما هي الأهواء ولماذا يجب محاربة الجذر وليس السلوك فقط؟ | الطريق الداخلي | `ElTariqElDa5ely.md` | Section retrieval: الأهواء | Draft |
| 6 | ما معنى التمييز الروحي ولماذا نحتاج مرشد روحي؟ | الطريق الداخلي | `ElTariqElDa5ely.md` | Section retrieval: التمييز الروحي | Draft |
| 7 | إزاي مريم أخت موسى كان ليها دور في خلاص بني إسرائيل؟ | مريم أخت موسى | `MariamO5tMosa.md` | Bible character retrieval | Draft |
| 8 | ما عمق صلاة أبانا الذي في السموات؟ | أبانا الذي في السموات | `AbanaAllazyWa3za.md` | Well-known prayer query | Draft |
| 9 | ما مراحل المحبة في حياة بطرس الرسول؟ | المحبة في حياة بطرس الرسول | `PetersLove.md` | Apostle-based sermon retrieval | Draft |
| 10 | ما خطورة الرياء وضياع الهدف عند الكتبة والفريسيين؟ | الرياء و ضياع الهدف | `elHadaf.md` | Theme retrieval: hypocrisy | Draft |
| 11 | ماذا نتعلم عن الخدمة من حياة أمنا العدرا؟ | الخدمة في حياة أمنا العدرا | `5edmetEl3adra.md` | Service theme retrieval | Draft |
| 12 | ما ملامح الصليب من كلمات السيد المسيح على الصليب؟ | ملامح الصليب | `Malame7ElSalib.md` | Cross/Pascha retrieval | Draft |
| 13 | مين برزلاي الجلعادي وإيه معنى الإخلاص في حياته؟ | المُخلِص (برزلاي الجلعادي) | `ElMo5les.md` | Character-name retrieval | Draft |
| 14 | إزاي أعرف نفسي بين صورتي قدام الناس وحقيقتي قدام ربنا؟ | اعرف نفسك: أنا مين؟ | `E3rafNafsak.md` | Self-knowledge theme retrieval | Draft |
| 15 | ماذا نتعلم من برنابا الرسول كصانع للنجوم؟ | صانع النجوم (برنابا الرسول) | `Bernaba.md` | Character + metaphor retrieval | Draft |
| 16 | لماذا أصيب إيليا بالإحباط بعد الانتصار على أنبياء البعل؟ | الإحباط وقت الانتصار | `E7batElijah.md` | Similar-source distinction: Elijah | Draft |
| 17 | كيف تعامل الله مع إحباط إيليا؟ | الإحباط وقت الانتصار | `E7batElijah.md` | Same source, different phrasing | Draft |
| 18 | لماذا يسمح الله بالألم وما الذي نتعلمه من أيوب؟ | ثبات أيوب البار | `Job.md` | Suffering/theme retrieval | Draft |
| 19 | كيف أعد الله إيليا للمواجهة مع أنبياء البعل؟ | إيليا رجل المواجهة | `RagolElMwagha.md` | Similar-source distinction: Elijah | Draft |
| 20 | ما معنى مثل الزارع ولماذا تختلف الأرض؟ | مثل الزارع | `Zare3.md` | Gospel parable retrieval | Draft |
| 21 | ماذا فعل داود لما كانت الدنيا متقفلة من كل ناحية؟ | الحقهم فإنك تدرك وتنقذ | `El7a2hom.md` | Story/theme retrieval | Draft |
| 22 | ما ترتيب آحاد الصوم الكبير ومعنى كل أحد؟ | آحاد الصوم الكبير | `A7adElSomElKebir.md` | Seasonal church topic | Draft |
| 23 | ما تعليم مثل الغني ولعازر عن الغنى والفقر والكفاف؟ | مَثَل الغني و لعازر | `AlGhanyWLe3azar.md` | Parable retrieval | Draft |
| 24 | ما بركات التجسد الإلهي في عيد الميلاد؟ | نور تجسده الطاهر | `NoorTagassodoh.md` | Incarnation/feast retrieval | Draft |
| 25 | ما خطورة سؤال من هو الأعظم في الخدمة؟ | من هو الأعظم؟ | `ManHowaElA3zam.md` | Service-pride theme retrieval | Draft |
| 26 | ما هي الثعالب الصغيرة التي تفسد الكروم في الحياة الروحية؟ | الثعالب الصغيرة | `ElTha3alebElSaghira.md` | Metaphor/theme retrieval | Draft |
| 27 | كيف نستعد للقاء المسيح من مثل العذارى؟ | مثل العذارى | `MathalEl3azara.md` | Parable retrieval | Draft |
| 28 | ما ثمار الخدمة ومقياس نجاح الخادم؟ | ثمر الخدمة | `ThamarEl5edma.md` | Service outcome retrieval | Draft |
| 29 | ماذا نتعلم من المرأة الشونمية في سفر الملوك الثاني؟ | المرأة الشونمية | `Mar2aShonameya.md` | Bible character retrieval | Draft |
| 30 | ما الثلاثة أحداث عند الصليب ومعناها؟ | 3 أحداث عند الصليب | `3A7dath3andElSalib.md` | Cross/Pascha retrieval | Draft |
| 31 | ما معنى صراخ ودموع المسيح في بستان جثسيماني؟ | قدّم بصراخ و دموع .. طلبات و تضرّعات | `Gasthimany-Sora5wDomo3.md` | Gethsemane retrieval | Draft |
| 32 | ما معنى الإفخارستيا في مزمور 111 والذكرى في القداس؟ | الإفخارستيا في مزمور 111 | `Ef5arestia.md` | Sacramental/citation retrieval | Draft |
| 33 | ما الفرق بين ساكبة الطيب والتلميذ الخائن؟ | بين ساكبة الطيب و التلميذ الخائن | `SakebatElTeeb.md` | Holy Week contrast retrieval | Draft |
| 34 | كيف يجتمع عدل الله ورحمته في نعمة التبرير؟ | نعمة التبرير .. عدل و رحمة الله | `ElTabrir.md` | Doctrine/theme retrieval | Draft |
| 35 | ما الفرق بين الرياء والثمر الحقيقي في شجرة التين؟ | الرياء .vs  الثمر | `ElReya2WelThamar.md` | Similar-theme distinction: الرياء | Draft |
| 36 | كيف نستعد للدينونة ونعيش إخلاء الذات؟ | الاستعداد و إخلاء الذات | `ElEste3dadWE5la2ElZat.md` | Eschatology/self-emptying retrieval | Draft |
| 37 | ما الفرق بين أوصنا أوصنا واصلبه اصلبه؟ | أوصنا أوصنا ... اصلبه اصلبه | `OsanaOsloboh.md` | Palm Sunday/Holy Week retrieval | Draft |
| 38 | ما معنى الخروج خارج المحلة؟ | خارج المحلة | `5aregElMa7allah.md` | Phrase-based retrieval | Draft |
| 39 | كيف فرط شمشون في سر قوته وماذا حدث بين الأعمدة؟ | بين الأعمدة | `BenElA3meda.md` | Long Bible character retrieval | Draft |
| 40 | ماذا تعني رؤيا الملاية من السماء لبطرس الرسول؟ | ملاية من السماء | `MelayaMenElSama.md` | Acts 10 retrieval | Draft |

## Optional Coverage Questions

These extra questions cover the remaining Wa3zat documents. Keep the core set
around 40 questions for the P0 gate, and use these if broader coverage is useful.

| # | Question | Expected source | Expected source ref | What this tests | Notes |
|---|---|---|---|---|---|
| 41 | كيف عاش دانيال والثلاثة فتية تحدي الغربة؟ | تحدي في الغربة | `Ta7adyFelGhorba.md` | Youth/exile retrieval | Draft |
| 42 | كيف استخدم إهود بن جيرا إمكانياته القليلة للانتصار؟ | إهود بن جيرا البنياميني | `AhodEnbGira.md` | Judges character retrieval | Draft |
| 43 | كيف نثبت في المسيح ككرمة حقيقية ونثمر؟ | أنا هو الكرمة الحقيقية | `nahda2018-AbonaDawod.md` | John 15 retrieval | Draft |
| 44 | ماذا يعني أن المسيح هو الراعي الصالح؟ | أنا هو الراعي الصالح | `nahda2018-FayezSedrak.md` | I Am saying retrieval | Draft |
| 45 | كيف نتغير عن شكلنا حسب رومية 12؟ | رومية 12 - تغيّروا عن شكلكم | `Taghayaro3anShaklokom.md` | Epistle passage retrieval | Draft |
| 46 | ما الثلاثة مسارات التي تساعدنا نعيش الصليب؟ | 3 مسارات لنعيش الصليب | `ElGom3aEl3azima-2018.md` | Good Friday retrieval | Draft |
| 47 | ماذا نتعلم من خميس العهد وليلة الجمعة العظيمة؟ | ماذا نتعلم من خميس العهد؟ | `LeletElGom3a-2018.md` | Holy Week retrieval | Draft |
| 48 | ما معنى الخمس عليات في خميس العهد؟ | 5 عليات | `5amisEl3ahd-2018.md` | Phrase/title retrieval | Draft |
| 49 | ما معنى شريعة البقرة الحمراء وعلاقتها بالصليب؟ | عدد 19 - شريعة البقرة الحمراء | `Arba3ElBas5a-2018.md` | Old Testament symbol retrieval | Draft |
| 50 | ما هي بهجة الخلاص وكيف نستعيدها؟ | بهجة الخلاص | `TalatElBas5a-2018.md` | Salvation theme retrieval | Draft |
| 51 | ما معنى المحبة الباذلة والأغابي؟ | المحبة الباذلة | `EtnenElBas5a-2018.md` | Love/agape retrieval | Draft |
| 52 | ما الفرق بين الخلاص في مفهوم الله ومفهوم الناس؟ | الخلاص في مفهوم الله و الناس | `7adElSa3af-2018.md` | Salvation theme retrieval | Draft |
| 53 | ما أنواع التسبحة في الكنيسة وترتيب تسبحة نصف الليل؟ | التسبحة | `Tasbe7a-Maximos.md` | Church praise retrieval | Draft |

## Validation Instructions

For each row:

1. Run the query against the local JSONL corpus.
2. Record whether the expected source appears in the top 5 results.
3. If it fails, mark whether the issue is query wording, chunking, metadata,
   or source cleanup.

Example command:

```powershell
node scripts\search-rag-jsonl.mjs --query "ما معنى الخروج خارج المحلة؟" --top 5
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
