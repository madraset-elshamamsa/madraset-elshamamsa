#!/usr/bin/env node

import assert from "node:assert/strict";
import { execFileSync } from "node:child_process";
import fs from "node:fs";
import os from "node:os";
import path from "node:path";
import test from "node:test";
import { fileURLToPath } from "node:url";

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const repoRoot = path.resolve(__dirname, "..");
const generatorPath = path.join(repoRoot, "scripts", "generate-rag-jsonl.mjs");

test("generator writes local corpus, AI Search docs, and chunk lookup outputs", () => {
  const fixtureRoot = fs.mkdtempSync(path.join(os.tmpdir(), "rag-json-export-"));
  const metadataPath = path.join(fixtureRoot, "metadata.json");
  const mdxDir = path.join(fixtureRoot, "mdx");
  const htmlDir = path.join(fixtureRoot, "html");
  const annotationsDir = path.join(fixtureRoot, "annotations");
  const outDir = path.join(fixtureRoot, "out");

  fs.mkdirSync(mdxDir, { recursive: true });
  fs.mkdirSync(htmlDir, { recursive: true });
  fs.mkdirSync(annotationsDir, { recursive: true });
  fs.mkdirSync(outDir, { recursive: true });

  fs.writeFileSync(
    metadataPath,
    JSON.stringify([
      {
        URL: "https://madraset-elshamamsa.com/articles/wa3zat/TestArticle.php",
        Title: "Test Article",
        Library: "Wa3zat",
        Category: "Test",
        Authors: "Test Author",
        Summary: "Test summary",
        Keywords: "faith, service",
      },
    ]),
    "utf8",
  );

  fs.writeFileSync(
    path.join(mdxDir, "TestArticle.md"),
    [
      "---",
      "title: Test Article",
      "---",
      "## Main Section",
      "",
      "This fixture article is long enough to become one generated assistant chunk for export validation.",
    ].join("\n"),
    "utf8",
  );

  fs.writeFileSync(
    path.join(annotationsDir, "Genesis.rag.json"),
    JSON.stringify({
      entities: ["إبراهيم", "إسحاق", "ملكي صادق"],
      events: ["اختبار إيمان إبراهيم", "ذبح إسحاق"],
      symbols: ["رمز الخلاص"],
      aliases: ["إسحق"],
      sections: {
        "العهد مع إبراهيم": {
          entities: ["إبراهيم", "إسحاق", "ملكي صادق"],
          events: ["اختبار إيمان إبراهيم", "ذبح إسحاق"],
          symbols: ["رمز الخلاص"],
          aliases: ["إسحق"],
        },
      },
    }),
    "utf8",
  );

  execFileSync(
    process.execPath,
    [
      generatorPath,
      "--library",
      "wa3zat",
      "--metadata",
      metadataPath,
      "--mdxDir",
      mdxDir,
      "--htmlDir",
      htmlDir,
      "--annotationsDir",
      annotationsDir,
      "--outDir",
      outDir,
    ],
    {
      cwd: repoRoot,
      stdio: "pipe",
    },
  );

  const jsonlPath = path.join(outDir, "wa3zat.jsonl");
  const jsonPath = path.join(outDir, "wa3zat.json");
  const chunkDir = path.join(outDir, "cloudflare-json", "wa3zat");
  const chunkPath = path.join(chunkDir, "wa3zat-TestArticle-0.json");
  const manifestPath = path.join(outDir, "cloudflare-json", "wa3zat-manifest.json");
  const searchDocDir = path.join(outDir, "cloudflare-search-docs", "wa3zat");
  const searchDocPath = path.join(searchDocDir, "wa3zat-TestArticle-0.md");
  const lookupPath = path.join(outDir, "chunk-lookup", "wa3zat.json");
  const jsonlRows = fs.readFileSync(jsonlPath, "utf8").trim().split("\n").map(JSON.parse);
  const jsonRows = JSON.parse(fs.readFileSync(jsonPath, "utf8"));
  const chunkRow = JSON.parse(fs.readFileSync(chunkPath, "utf8"));
  const manifest = JSON.parse(fs.readFileSync(manifestPath, "utf8"));
  const searchDoc = fs.readFileSync(searchDocPath, "utf8");
  const lookup = JSON.parse(fs.readFileSync(lookupPath, "utf8"));

  assert.equal(jsonlRows.length, 1);
  assert.deepEqual(jsonRows, jsonlRows);
  assert.deepEqual(chunkRow, jsonlRows[0]);
  assert.deepEqual(manifest.files, ["wa3zat-TestArticle-0.json"]);
  assert.equal(lookup["wa3zat:TestArticle:0"].text, jsonlRows[0].text);
  assert.equal(jsonRows[0].chunk_id, "wa3zat:TestArticle:0");
  assert.equal(jsonRows[0].text.includes("Main Section"), true);
  assert.equal(searchDoc.includes("chunk_id: wa3zat:TestArticle:0"), true);
  assert.equal(searchDoc.includes("search_text:"), true);
  assert.equal(searchDoc.includes("this fixture article"), true);
});

test("generator emits bible-summary chunks with bible_summary content type", () => {
  const fixtureRoot = fs.mkdtempSync(path.join(os.tmpdir(), "rag-json-bible-"));
  const metadataPath = path.join(fixtureRoot, "metadata.json");
  const mdxDir = path.join(fixtureRoot, "mdx");
  const htmlDir = path.join(fixtureRoot, "html");
  const annotationsDir = path.join(fixtureRoot, "annotations");
  const outDir = path.join(fixtureRoot, "out");

  fs.mkdirSync(mdxDir, { recursive: true });
  fs.mkdirSync(htmlDir, { recursive: true });
  fs.mkdirSync(annotationsDir, { recursive: true });
  fs.mkdirSync(outDir, { recursive: true });

  fs.writeFileSync(
    metadataPath,
    JSON.stringify([
      {
        URL: "https://madraset-elshamamsa.com/articles/Ketab/Genesis.php",
        Title: "Genesis",
        Library: "Bible Summary",
        Category: ["Old Testament"],
        Authors: [],
        Summary: "Creation and covenant",
        Keywords: ["creation"],
      },
    ]),
    "utf8",
  );

  fs.writeFileSync(
    path.join(mdxDir, "Genesis.md"),
    [
      "---",
      "title: Genesis",
      "---",
      "## Creation",
      "",
      "Genesis summary text that is long enough to become a generated assistant chunk.",
    ].join("\n"),
    "utf8",
  );

  fs.writeFileSync(
    path.join(annotationsDir, "Genesis.rag.json"),
    JSON.stringify({
      entities: ["إبراهيم", "إسحاق", "ملكي صادق"],
      events: ["اختبار إيمان إبراهيم", "ذبح إسحاق"],
      symbols: ["رمز الخلاص"],
      aliases: ["إسحق"],
    }),
    "utf8",
  );

  execFileSync(
    process.execPath,
    [
      generatorPath,
      "--library",
      "bible-summary",
      "--metadata",
      metadataPath,
      "--mdxDir",
      mdxDir,
      "--htmlDir",
      htmlDir,
      "--annotationsDir",
      annotationsDir,
      "--outDir",
      outDir,
    ],
    {
      cwd: repoRoot,
      stdio: "pipe",
    },
  );

  const jsonRows = JSON.parse(
    fs.readFileSync(path.join(outDir, "bible-summary.json"), "utf8"),
  );
  const lookup = JSON.parse(
    fs.readFileSync(path.join(outDir, "chunk-lookup", "bible-summary.json"), "utf8"),
  );

  assert.equal(jsonRows.length, 1);
  assert.equal(jsonRows[0].chunk_id, "bible-summary:Genesis:0");
  assert.equal(jsonRows[0].content_type, "bible_summary");
  assert.equal(jsonRows[0].library, "Bible Summary");
  assert.equal(jsonRows[0].search_text.includes("old testament"), true);
  assert.equal(jsonRows[0].search_text.includes("creation"), true);
  assert.equal(lookup["bible-summary:Genesis:0"].content_type, "bible_summary");
});

test("generator emits verse chunks in the Bible semantic domain", () => {
  const fixtureRoot = fs.mkdtempSync(path.join(os.tmpdir(), "rag-json-verse-"));
  const metadataPath = path.join(fixtureRoot, "metadata.json");
  const mdxDir = path.join(fixtureRoot, "mdx");
  const htmlDir = path.join(fixtureRoot, "html");
  const outDir = path.join(fixtureRoot, "out");

  fs.mkdirSync(mdxDir, { recursive: true });
  fs.mkdirSync(htmlDir, { recursive: true });
  fs.mkdirSync(outDir, { recursive: true });

  fs.writeFileSync(
    metadataPath,
    JSON.stringify([
      {
        URL: "https://madraset-elshamamsa.com/generateVerse.php?id=7",
        Title: "John 3 : 16",
        Library: "Verse Reflections",
        Category: ["love"],
        Authors: [JSON.stringify({ author: ["School servants"] })],
        Summary: "For God so loved the world",
        Keywords: ["love of God"],
      },
    ]),
    "utf8",
  );

  fs.writeFileSync(
    path.join(mdxDir, "verse-7.mdx"),
    [
      "---",
      'title: "John 3 : 16"',
      'slug: "verse-7"',
      "---",
      "# John 3 : 16",
      "",
      "> For God so loved the world",
      "",
      "## Reflection",
      "",
      "God's love is clear in the verse.",
      "",
      "## Prayer",
      "",
      "Lord, teach me to love you.",
    ].join("\n"),
    "utf8",
  );

  execFileSync(
    process.execPath,
    [
      generatorPath,
      "--library",
      "verse",
      "--metadata",
      metadataPath,
      "--mdxDir",
      mdxDir,
      "--htmlDir",
      htmlDir,
      "--outDir",
      outDir,
    ],
    {
      cwd: repoRoot,
      stdio: "pipe",
    },
  );

  const jsonRows = JSON.parse(fs.readFileSync(path.join(outDir, "verse.json"), "utf8"));
  const lookup = JSON.parse(fs.readFileSync(path.join(outDir, "chunk-lookup", "verse.json"), "utf8"));

  assert.equal(jsonRows.length, 1);
  assert.equal(jsonRows[0].chunk_id, "verse:verse-7:0");
  assert.equal(jsonRows[0].doc_id, "verse:verse-7");
  assert.equal(jsonRows[0].content_type, "verse");
  assert.equal(jsonRows[0].semanticDomain, "bible");
  assert.deepEqual(jsonRows[0].facets, ["bible", "verse"]);
  assert.equal(jsonRows[0].library, "Verse Reflections");
  assert.deepEqual(jsonRows[0].authors, ["School servants"]);
  assert.equal(jsonRows[0].search_text.includes("school servants"), true);
  assert.equal(jsonRows[0].search_text.includes("love of god"), true);
  assert.equal(lookup["verse:verse-7:0"].content_type, "verse");
});

test("generator emits Taqs article chunks in the Taqs semantic domain", () => {
  const fixtureRoot = fs.mkdtempSync(path.join(os.tmpdir(), "rag-json-taqs-"));
  const metadataPath = path.join(fixtureRoot, "metadata.json");
  const mdxDir = path.join(fixtureRoot, "mdx");
  const htmlDir = path.join(fixtureRoot, "html");
  const outDir = path.join(fixtureRoot, "out");

  fs.mkdirSync(mdxDir, { recursive: true });
  fs.mkdirSync(htmlDir, { recursive: true });
  fs.mkdirSync(outDir, { recursive: true });

  fs.writeFileSync(
    metadataPath,
    JSON.stringify([
      {
        URL: "https://madraset-elshamamsa.com/articles/Taqs/Odas.php",
        Title: "طقس القداس",
        Library: "طقس",
        Category: ["مقال"],
        Authors: ["خدام المدرسة"],
        Summary: "رحلة القداس",
        Keywords: ["الأنافورا"],
      },
    ]),
    "utf8",
  );

  fs.writeFileSync(
    path.join(mdxDir, "Odas.mdx"),
    [
      "---",
      'title: "طقس القداس"',
      'semanticDomain: "taqs"',
      "---",
      "# طقس القداس",
      "",
      "## الأنافورا",
      "",
      "القداس يشرح رحلة الخلاص بنص كافي لإصدار جزء واحد في الكوربس.",
    ].join("\n"),
    "utf8",
  );

  execFileSync(
    process.execPath,
    [
      generatorPath,
      "--library",
      "taqs",
      "--metadata",
      metadataPath,
      "--mdxDir",
      mdxDir,
      "--htmlDir",
      htmlDir,
      "--outDir",
      outDir,
    ],
    { cwd: repoRoot, stdio: "pipe" },
  );

  const jsonRows = JSON.parse(fs.readFileSync(path.join(outDir, "taqs.json"), "utf8"));
  const lookup = JSON.parse(fs.readFileSync(path.join(outDir, "chunk-lookup", "taqs.json"), "utf8"));

  assert.equal(jsonRows.length, 1);
  assert.equal(jsonRows[0].chunk_id, "taqs:Odas:0");
  assert.equal(jsonRows[0].doc_id, "taqs:Odas");
  assert.equal(jsonRows[0].content_type, "article");
  assert.equal(jsonRows[0].semanticDomain, "taqs");
  assert.deepEqual(jsonRows[0].facets.sort(), ["ritual", "taqs"].sort());
  assert.equal(jsonRows[0].library, "طقس");
  assert.deepEqual(jsonRows[0].authors, ["خدام المدرسة"]);
  assert.equal(jsonRows[0].search_text.includes("الانافورا"), true);
  assert.equal(lookup["taqs:Odas:0"].semanticDomain, "taqs");
});

test("generator adds compact source-backed Bible-domain concepts", () => {
  const fixtureRoot = fs.mkdtempSync(path.join(os.tmpdir(), "rag-json-bible-enrich-"));
  const metadataPath = path.join(fixtureRoot, "metadata.json");
  const mdxDir = path.join(fixtureRoot, "mdx");
  const htmlDir = path.join(fixtureRoot, "html");
  const annotationsDir = path.join(fixtureRoot, "annotations");
  const outDir = path.join(fixtureRoot, "out");

  fs.mkdirSync(mdxDir, { recursive: true });
  fs.mkdirSync(htmlDir, { recursive: true });
  fs.mkdirSync(annotationsDir, { recursive: true });
  fs.mkdirSync(outDir, { recursive: true });

  fs.writeFileSync(
    metadataPath,
    JSON.stringify([
      {
        URL: "https://madraset-elshamamsa.com/articles/Ketab/Genesis.php",
        Title: "تكوين",
        Library: "Bible Summary",
        Category: ["العهد القديم"],
        Summary: "بداية الخلاص",
        Keywords: [],
      },
    ]),
    "utf8",
  );

  fs.writeFileSync(
    path.join(mdxDir, "Genesis.mdx"),
    [
      "---",
      "title: تكوين",
      "---",
      "## العهد مع إبراهيم",
      "",
      "استقبله ملكي صادق بالخبز والخمر وباركه.",
      "إصحاح 22 فيه اختبار إيمان إبراهيم لما ربنا قال له يذبح إسحاق.",
      "أول وعد هو أن نسل المرأة يسحق رأس الحية، وده رمز للخلاص.",
    ].join("\n"),
    "utf8",
  );

  fs.writeFileSync(
    path.join(annotationsDir, "Genesis.rag.json"),
    JSON.stringify({
      entities: ["إبراهيم", "إسحاق", "ملكي صادق"],
      events: ["اختبار إيمان إبراهيم", "ذبح إسحاق"],
      symbols: ["رمز الخلاص"],
      aliases: ["إسحق"],
    }),
    "utf8",
  );

  execFileSync(
    process.execPath,
    [
      generatorPath,
      "--library",
      "bible-summary",
      "--metadata",
      metadataPath,
      "--mdxDir",
      mdxDir,
      "--htmlDir",
      htmlDir,
      "--annotationsDir",
      annotationsDir,
      "--outDir",
      outDir,
    ],
    {
      cwd: repoRoot,
      stdio: "pipe",
    },
  );

  const [chunk] = JSON.parse(fs.readFileSync(path.join(outDir, "bible-summary.json"), "utf8"));

  assert.ok(chunk.enriched_terms.length <= 40);
  assert.ok(chunk.entities.length <= 24);
  assert.ok(chunk.events.length <= 24);
  assert.ok(chunk.places.length <= 16);
  assert.ok(chunk.aliases.length <= 24);
  assert.ok(chunk.symbols.length <= 8);
  assert.ok(chunk.themes.length <= 8);
  assert.equal(chunk.aliases.includes("\u0645\u0644\u0634\u064a\u0635\u0627\u062f\u0642"), false);
  assert.equal(chunk.aliases.some((term) => normalizeForTest(term) === "\u0627\u0633\u062d\u0642"), true);
  assert.equal(chunk.enriched_terms.includes("\u062a\u0641\u0633\u064a\u0631 \u0648\u062a\u0627\u0645\u0644\u0627\u062a"), false);
  assert.equal(chunk.enriched_terms.includes("\u0646\u062a\u0639\u0644\u0645 \u0627\u064a\u0647"), false);
  assert.equal(
    chunk.events.some(
      (term) =>
        normalizeForTest(term).includes("\u0627\u062e\u062a\u0628\u0627\u0631") &&
        normalizeForTest(term).includes("\u0627\u064a\u0645\u0627\u0646"),
    ),
    true,
  );
  assert.equal(
    chunk.symbols.some((term) => term.includes("\u0631\u0645\u0632")),
    true,
  );
  const structuredTerms = new Set(
    [...chunk.entities, ...chunk.events, ...chunk.places, ...chunk.symbols, ...chunk.themes].map(
      normalizeForTest,
    ),
  );
  assert.equal(
    chunk.enriched_terms.some((term) => structuredTerms.has(normalizeForTest(term))),
    false,
  );
});

test("generator merges numeric Bible annotation sections before chunk annotations", () => {
  const fixtureRoot = fs.mkdtempSync(path.join(os.tmpdir(), "rag-json-bible-numeric-"));
  const metadataPath = path.join(fixtureRoot, "metadata.json");
  const mdxDir = path.join(fixtureRoot, "mdx");
  const htmlDir = path.join(fixtureRoot, "html");
  const annotationsDir = path.join(fixtureRoot, "annotations");
  const outDir = path.join(fixtureRoot, "out");

  fs.mkdirSync(mdxDir, { recursive: true });
  fs.mkdirSync(htmlDir, { recursive: true });
  fs.mkdirSync(annotationsDir, { recursive: true });
  fs.mkdirSync(outDir, { recursive: true });

  fs.writeFileSync(
    metadataPath,
    JSON.stringify([
      {
        URL: "https://madraset-elshamamsa.com/articles/Ketab/Acts.php",
        Title: "Acts",
        Library: "Bible Summary",
        Category: ["New Testament"],
        Summary: "The Holy Spirit works in the early church",
        Keywords: [],
      },
    ]),
    "utf8",
  );

  fs.writeFileSync(
    path.join(mdxDir, "Acts.mdx"),
    [
      "---",
      "title: Acts",
      "---",
      "## Acts",
      "",
      "Peter, Matthias, Stephen, and Barnabas appear in this summary of the early church.",
    ].join("\n"),
    "utf8",
  );

  fs.writeFileSync(
    path.join(annotationsDir, "Acts.rag.json"),
    JSON.stringify({
      entities: ["Luke"],
      sections: {
        Acts: {
          entities: ["Peter"],
        },
        "0": {
          entities: ["Matthias"],
        },
      },
      chunks: {
        "0": {
          entities: ["Stephen"],
        },
      },
    }),
    "utf8",
  );

  execFileSync(
    process.execPath,
    [
      generatorPath,
      "--library",
      "bible-summary",
      "--metadata",
      metadataPath,
      "--mdxDir",
      mdxDir,
      "--htmlDir",
      htmlDir,
      "--annotationsDir",
      annotationsDir,
      "--outDir",
      outDir,
    ],
    {
      cwd: repoRoot,
      stdio: "pipe",
    },
  );

  const [chunk] = JSON.parse(fs.readFileSync(path.join(outDir, "bible-summary.json"), "utf8"));
  const entityIndexes = ["Luke", "Peter", "Matthias", "Stephen"].map((term) =>
    chunk.entities.indexOf(term),
  );

  assert.deepEqual(
    entityIndexes.map((index) => index >= 0),
    [true, true, true, true],
  );
  assert.deepEqual(entityIndexes, [...entityIndexes].sort((a, b) => a - b));
});

test("generator preserves Bible table names and body event phrases as retrieval concepts", () => {
  const fixtureRoot = fs.mkdtempSync(path.join(os.tmpdir(), "rag-json-bible-names-"));
  const metadataPath = path.join(fixtureRoot, "metadata.json");
  const mdxDir = path.join(fixtureRoot, "mdx");
  const htmlDir = path.join(fixtureRoot, "html");
  const annotationsDir = path.join(fixtureRoot, "annotations");
  const outDir = path.join(fixtureRoot, "out");
  fs.mkdirSync(mdxDir, { recursive: true });
  fs.mkdirSync(htmlDir, { recursive: true });
  fs.mkdirSync(annotationsDir, { recursive: true });

  fs.writeFileSync(
    metadataPath,
    JSON.stringify([
      {
        URL: "https://madraset-elshamamsa.com/articles/Ketab/Judges.php",
        Title: "القضاة",
        Library: "Bible Summary",
        Category: ["الأسفار التاريخية"],
        Summary: "دبورة و يفتاح و قضاة إسرائيل",
        Keywords: [],
      },
    ]),
    "utf8",
  );

  fs.writeFileSync(
    path.join(mdxDir, "Judges.mdx"),
    [
      "---",
      "title: القضاة",
      "---",
      "## ملخص السفر التفصيلي",
      "",
      "| الشاهد | القاضي | العدو |",
      "| --- | --- | --- |",
      "| قضاة 4 و 5 | دبورة و قائد الجيش باراق بن أبينوعم | يابين ملك كنعان و سيسرا |",
      "| قضاة 10 ل 12 | يفتاح الجلعادي | الفلسطينيين و العمونيين |",
      "| تكوين 5 | آدم | نوح |",
      "",
      "دبورة : أول قائدة بروح النبوة دعت باراق للحرب و سبّحت ربنا على الانتصار.",
      "يفتاح الجلعادي : خلّص الشعب بعد ضيق شديد و رجعهم لربنا.",
      "الشعب دخل أرض كنعان لكن لم يطرد كل الشعوب.",
      "",
      "إصحاح 22 فيه اختبار إيمان إبراهيم لمّا ربنا قال له يروح يذبح إسحاق.",
    ].join("\n"),
    "utf8",
  );

  fs.writeFileSync(
    path.join(annotationsDir, "Judges.rag.json"),
    JSON.stringify({
      entities: ["دبورة", "يفتاح الجلعادي"],
      events: ["ذبح إسحاق"],
      places: ["أرض كنعان"],
      aliases: ["يفتاح"],
      sections: {
        "ملخص السفر التفصيلي": {
          entities: ["دبورة", "يفتاح الجلعادي"],
          events: ["ذبح إسحاق"],
          places: ["أرض كنعان"],
          aliases: ["يفتاح"],
        },
      },
    }),
    "utf8",
  );

  execFileSync(
    process.execPath,
    [
      generatorPath,
      "--library",
      "bible-summary",
      "--metadata",
      metadataPath,
      "--mdxDir",
      mdxDir,
      "--htmlDir",
      htmlDir,
      "--annotationsDir",
      annotationsDir,
      "--outDir",
      outDir,
      "--minChars",
      "20",
      "--maxChars",
      "7000",
    ],
    { stdio: "pipe" },
  );

  const [chunk] = JSON.parse(fs.readFileSync(path.join(outDir, "bible-summary.json"), "utf8"));

  assert.equal(chunk.entities.some((term) => term.includes("دبورة")), true);
  assert.equal(chunk.entities.some((term) => term.includes("يفتاح")), true);
  assert.equal(chunk.entities.some((term) => term.includes("باراق")), true);
  assert.equal(chunk.entities.some((term) => term.includes("آدم")), true);
  assert.equal(chunk.events.some((term) => term.includes("ذبح") && term.includes("إسحاق")), true);
  assert.equal(chunk.places.some((term) => term.includes("أرض كنعان")), true);
  assert.equal(chunk.aliases.some((term) => term.includes("يفتاح")), true);
  assert.equal(chunk.detail_search_text.includes(normalizeForTest("دبورة")), true);
  assert.equal(chunk.detail_search_text.includes(normalizeForTest("يفتاح")), true);
});

test("generator treats Bible table role headers as entity columns", () => {
  const fixtureRoot = fs.mkdtempSync(path.join(os.tmpdir(), "rag-json-bible-role-headers-"));
  const metadataPath = path.join(fixtureRoot, "metadata.json");
  const mdxDir = path.join(fixtureRoot, "mdx");
  const htmlDir = path.join(fixtureRoot, "html");
  const outDir = path.join(fixtureRoot, "out");
  fs.mkdirSync(mdxDir, { recursive: true });
  fs.mkdirSync(htmlDir, { recursive: true });

  fs.writeFileSync(
    metadataPath,
    JSON.stringify([
      {
        URL: "https://madraset-elshamamsa.com/articles/Ketab/RoleHeaders.php",
        Title: "Role Headers",
        Library: "Bible Summary",
      },
    ]),
    "utf8",
  );

  fs.writeFileSync(
    path.join(mdxDir, "RoleHeaders.mdx"),
    [
      "---",
      "title: Role Headers",
      "---",
      "## Main",
      "",
      "| \u0627\u0644\u0634\u0627\u0647\u062f | \u0627\u0644\u0646\u0628\u064a | \u0627\u0644\u062a\u0644\u0645\u064a\u0630 | \u0627\u0644\u0631\u0633\u0648\u0644 | \u0627\u0644\u0645\u0644\u0643 |",
      "| --- | --- | --- | --- | --- |",
      "| \u0645\u062a\u0649 17 | \u0645\u0648\u0633\u0649 | \u062a\u0648\u0645\u0627 | \u0628\u0648\u0644\u0633 | \u062f\u0627\u0648\u062f |",
      "",
      "\u0647\u0630\u0627 \u0646\u0635 \u0637\u0648\u064a\u0644 \u0643\u0641\u0627\u064a\u0629 \u0644\u0625\u0635\u062f\u0627\u0631 \u062c\u0632\u0621 \u0648\u0627\u062d\u062f \u0644\u0644\u0627\u062e\u062a\u0628\u0627\u0631.",
    ].join("\n"),
    "utf8",
  );

  execFileSync(
    process.execPath,
    [
      generatorPath,
      "--library",
      "bible-summary",
      "--metadata",
      metadataPath,
      "--mdxDir",
      mdxDir,
      "--htmlDir",
      htmlDir,
      "--outDir",
      outDir,
      "--minChars",
      "20",
    ],
    { stdio: "pipe" },
  );

  const [chunk] = JSON.parse(fs.readFileSync(path.join(outDir, "bible-summary.json"), "utf8"));
  assert.equal(chunk.entities.includes("موسى"), true);
  assert.equal(chunk.entities.includes("توما"), true);
  assert.equal(chunk.entities.includes("بولس"), true);
  assert.equal(chunk.entities.includes("داود"), true);
});

test("generator ignores Bible colon heading labels as automatic entities", () => {
  const fixtureRoot = fs.mkdtempSync(path.join(os.tmpdir(), "rag-json-bible-colon-headings-"));
  const metadataPath = path.join(fixtureRoot, "metadata.json");
  const mdxDir = path.join(fixtureRoot, "mdx");
  const htmlDir = path.join(fixtureRoot, "html");
  const outDir = path.join(fixtureRoot, "out");
  fs.mkdirSync(mdxDir, { recursive: true });
  fs.mkdirSync(htmlDir, { recursive: true });

  fs.writeFileSync(
    metadataPath,
    JSON.stringify([
      {
        URL: "https://madraset-elshamamsa.com/articles/Ketab/John.php",
        Title: "John",
        Library: "Bible Summary",
      },
    ]),
    "utf8",
  );

  fs.writeFileSync(
    path.join(mdxDir, "John.mdx"),
    [
      "---",
      "title: John",
      "---",
      "## Main",
      "",
      "\u0638\u0631\u0648\u0641 \u0627\u0644\u0643\u062a\u0627\u0628\u0629: \u0643\u062a\u0628 \u0627\u0644\u0633\u0641\u0631 \u0644\u0644\u0643\u0646\u064a\u0633\u0629.",
      "\u0647\u062f\u0641 \u0627\u0644\u0633\u0641\u0631: \u0625\u0638\u0647\u0627\u0631 \u0644\u0627\u0647\u0648\u062a \u0627\u0644\u0645\u0633\u064a\u062d.",
      "\u0645\u0641\u0627\u062a\u064a\u062d \u0641\u0647\u0645 \u0627\u0644\u0633\u0641\u0631: \u0627\u0644\u0625\u064a\u0645\u0627\u0646 \u0628\u0627\u0644\u0645\u0633\u064a\u062d.",
      "\u0631\u062d\u0645\u0629 \u0627\u0644\u0644\u0647: \u0647\u0630\u0627 \u0645\u0639\u0646\u0649 \u0631\u0648\u062d\u064a \u0648\u0644\u064a\u0633 \u0627\u0633\u0645 \u0634\u062e\u0635.",
      "\u062a\u0648\u0645\u0627: \u0627\u0644\u062a\u0644\u0645\u064a\u0630 \u0627\u0644\u0630\u064a \u0634\u0643 \u0641\u064a \u062e\u0628\u0631 \u0627\u0644\u0642\u064a\u0627\u0645\u0629.",
    ].join("\n"),
    "utf8",
  );

  execFileSync(
    process.execPath,
    [
      generatorPath,
      "--library",
      "bible-summary",
      "--metadata",
      metadataPath,
      "--mdxDir",
      mdxDir,
      "--htmlDir",
      htmlDir,
      "--outDir",
      outDir,
      "--minChars",
      "20",
    ],
    { stdio: "pipe" },
  );

  const [chunk] = JSON.parse(fs.readFileSync(path.join(outDir, "bible-summary.json"), "utf8"));
  assert.equal(chunk.entities.includes("توما"), true);
  assert.equal(chunk.entities.includes("ظروف الكتابة"), false);
  assert.equal(chunk.entities.includes("هدف السفر"), false);
  assert.equal(chunk.entities.includes("مفاتيح فهم السفر"), false);
  assert.equal(chunk.entities.includes("رحمة الله"), false);
});

function normalizeForTest(value) {
  return String(value)
    .normalize("NFKC")
    .replace(/[\u064B-\u065F\u0670\u06D6-\u06ED]/g, "")
    .replace(/[أإآٱ]/g, "ا")
    .replace(/ى/g, "ي")
    .replace(/ؤ/g, "و")
    .replace(/ئ/g, "ي")
    .replace(/ة/g, "ه")
    .toLowerCase()
    .trim();
}

test("generator labels semantic domains and facets from source metadata", () => {
  const fixtureRoot = fs.mkdtempSync(path.join(os.tmpdir(), "rag-json-domains-"));
  const metadataPath = path.join(fixtureRoot, "metadata.json");
  const mdxDir = path.join(fixtureRoot, "mdx");
  const htmlDir = path.join(fixtureRoot, "html");
  const outDir = path.join(fixtureRoot, "out");

  fs.mkdirSync(mdxDir, { recursive: true });
  fs.mkdirSync(htmlDir, { recursive: true });
  fs.mkdirSync(outDir, { recursive: true });

  fs.writeFileSync(
    metadataPath,
    JSON.stringify([
      {
        URL: "https://madraset-elshamamsa.com/articles/wa3zat/BibleLesson.php",
        Title: "Bible Lesson",
        Library: "Wa3zat",
        Category: "درس كتاب",
        Authors: "Test Author",
        Summary: "Bible study summary",
        Keywords: "Genesis",
      },
    ]),
    "utf8",
  );

  fs.writeFileSync(
    path.join(mdxDir, "BibleLesson.md"),
    [
      "---",
      "title: Bible Lesson",
      "---",
      "## Main",
      "",
      "This Bible lesson is long enough to emit a generated assistant chunk.",
    ].join("\n"),
    "utf8",
  );

  execFileSync(
    process.execPath,
    [
      generatorPath,
      "--library",
      "wa3zat",
      "--metadata",
      metadataPath,
      "--mdxDir",
      mdxDir,
      "--htmlDir",
      htmlDir,
      "--outDir",
      outDir,
    ],
    {
      cwd: repoRoot,
      stdio: "pipe",
    },
  );

  const [chunk] = JSON.parse(fs.readFileSync(path.join(outDir, "wa3zat.json"), "utf8"));

  assert.equal(chunk.semanticDomain, "bible");
  assert.deepEqual(chunk.facets.sort(), ["bible", "sermon"].sort());
});

test("generator ingests Ma3lomat with category-driven semantic domains and facets", () => {
  const fixtureRoot = fs.mkdtempSync(path.join(os.tmpdir(), "rag-json-ma3lomat-"));
  const metadataPath = path.join(fixtureRoot, "metadata.json");
  const mdxDir = path.join(fixtureRoot, "mdx");
  const htmlDir = path.join(fixtureRoot, "html");
  const outDir = path.join(fixtureRoot, "out");
  const bibleInfo = "\u0645\u0639\u0644\u0648\u0645\u0629 \u0643\u062a\u0627\u0628\u064a\u0629";
  const historyInfo = "\u0645\u0639\u0644\u0648\u0645\u0629 \u062a\u0627\u0631\u064a\u062e\u064a\u0629";
  const churchInfo = "\u0645\u0639\u0644\u0648\u0645\u0629 \u0643\u0646\u0633\u064a\u0629";

  fs.mkdirSync(mdxDir, { recursive: true });
  fs.mkdirSync(htmlDir, { recursive: true });
  fs.mkdirSync(outDir, { recursive: true });

  fs.writeFileSync(
    metadataPath,
    JSON.stringify([
      {
        URL: "https://madraset-elshamamsa.com/articles/Ma3lomat/BibleThing.php",
        Title: "Bible Thing",
        Library: "Ma3lomat",
        Category: [bibleInfo],
        Summary: "Bible Ma3lomat summary",
        Keywords: ["Bible"],
      },
      {
        URL: "https://madraset-elshamamsa.com/articles/Ma3lomat/HistoryThing.php",
        Title: "History Thing",
        Library: "Ma3lomat",
        Category: [historyInfo],
        Summary: "History Ma3lomat summary",
        Keywords: ["History"],
      },
      {
        URL: "https://madraset-elshamamsa.com/articles/Ma3lomat/ChurchThing.php",
        Title: "Church Thing",
        Library: "Ma3lomat",
        Category: [churchInfo],
        Summary: "Church Ma3lomat summary",
        Keywords: ["Church"],
      },
    ]),
    "utf8",
  );

  for (const slug of ["BibleThing", "HistoryThing", "ChurchThing"]) {
    fs.writeFileSync(
      path.join(mdxDir, `${slug}.mdx`),
      [
        "---",
        `title: ${slug}`,
        "---",
        "## Main",
        "",
        `${slug} has enough durable Ma3lomat article text to emit one assistant corpus chunk.`,
      ].join("\n"),
      "utf8",
    );
  }

  execFileSync(
    process.execPath,
    [
      generatorPath,
      "--library",
      "ma3lomat",
      "--metadata",
      metadataPath,
      "--mdxDir",
      mdxDir,
      "--htmlDir",
      htmlDir,
      "--outDir",
      outDir,
    ],
    {
      cwd: repoRoot,
      stdio: "pipe",
    },
  );

  const rows = JSON.parse(fs.readFileSync(path.join(outDir, "ma3lomat.json"), "utf8"));
  const byDoc = Object.fromEntries(rows.map((row) => [row.doc_id, row]));

  assert.equal(rows.length, 3);
  assert.equal(byDoc["ma3lomat:BibleThing"].chunk_id, "ma3lomat:BibleThing:0");
  assert.equal(byDoc["ma3lomat:BibleThing"].content_type, "article");
  assert.equal(byDoc["ma3lomat:BibleThing"].semanticDomain, "bible");
  assert.deepEqual(byDoc["ma3lomat:BibleThing"].facets.sort(), ["bible", "ma3lomat"].sort());

  assert.equal(byDoc["ma3lomat:HistoryThing"].semanticDomain, "tari5");
  assert.deepEqual(
    byDoc["ma3lomat:HistoryThing"].facets.sort(),
    ["history", "ma3lomat", "tari5"].sort(),
  );

  assert.equal(byDoc["ma3lomat:ChurchThing"].semanticDomain, "ta3lim");
  assert.deepEqual(
    byDoc["ma3lomat:ChurchThing"].facets.sort(),
    ["church", "ma3lomat", "ta3lim"].sort(),
  );
});



test("generator enriches the Old Testament panorama with its pre-exile prophets", () => {
  const fixtureRoot = fs.mkdtempSync(path.join(os.tmpdir(), "rag-json-ma3lomat-panorama-"));
  const outDir = path.join(fixtureRoot, "out");
  const annotationPath = path.join(
    repoRoot,
    "scripts",
    "rag",
    "annotations",
    "ma3lomat",
    "OldTestamentPanorama.rag.json",
  );

  execFileSync(
    process.execPath,
    [generatorPath, "--library", "ma3lomat", "--outDir", outDir],
    { cwd: repoRoot, stdio: "pipe" },
  );

  const rows = JSON.parse(fs.readFileSync(path.join(outDir, "ma3lomat.json"), "utf8"));
  const chunk = rows.find((row) => row.chunk_id === "ma3lomat:OldTestamentPanorama:0");
  const annotations = JSON.parse(fs.readFileSync(annotationPath, "utf8"));

  assert.ok(chunk);
  assert.equal(chunk.semanticDomain, "bible");
  assert.ok(chunk.text.length > 0);
  assert.equal(chunk.events.length, 1);
  assert.equal(chunk.enriched_terms.length, 2);
  assert.ok(chunk.entities.length >= 12);
  assert.equal(annotations.chunks["0"].entities.length, 12);
});

test("generator ingests Tari5 articles with history and saints semantic domains", () => {
  const fixtureRoot = fs.mkdtempSync(path.join(os.tmpdir(), "rag-json-tari5-"));
  const metadataPath = path.join(fixtureRoot, "metadata.json");
  const mdxDir = path.join(fixtureRoot, "mdx");
  const htmlDir = path.join(fixtureRoot, "html");
  const outDir = path.join(fixtureRoot, "out");

  fs.mkdirSync(mdxDir, { recursive: true });
  fs.mkdirSync(htmlDir, { recursive: true });
  fs.mkdirSync(outDir, { recursive: true });

  fs.writeFileSync(
    metadataPath,
    JSON.stringify([
      {
        URL: "https://madraset-elshamamsa.com/articles/Tari5Kenisa/Magma3Niqia.php",
        Title: "مجمع نيقية",
        Library: "تاريخ كنيسة",
        Category: ["المجامع"],
        Summary: "ملخص المجمع",
        Keywords: ["القانون"],
      },
      {
        URL: "https://madraset-elshamamsa.com/articles/Tari5Kenisa/SaintJoseph.php",
        Title: "القديس يوسف النجار",
        Library: "تاريخ كنيسة",
        Category: ["قديسين"],
        Summary: "خدمة صامتة",
        Keywords: ["خادم سر التجسد"],
      },
    ]),
    "utf8",
  );

  fs.writeFileSync(
    path.join(mdxDir, "Magma3Niqia.mdx"),
    [
      "---",
      'title: "مجمع نيقية"',
      'semanticDomain: "tari5"',
      "---",
      "# مجمع نيقية",
      "",
      "## المجمع",
      "",
      "مجمع نيقية واجه الأريوسية وثبت الإيمان المستقيم بنص كافي للاختبار.",
    ].join("\n"),
    "utf8",
  );
  fs.writeFileSync(
    path.join(mdxDir, "SaintJoseph.mdx"),
    [
      "---",
      'title: "القديس يوسف النجار"',
      'semanticDomain: "saints"',
      "keywords:",
      '  - "مصباح الأرثوذكسية"',
      "---",
      "# القديس يوسف النجار",
      "",
      "## عن القديس",
      "",
      "القديس يوسف رعى العذراء والطفل يسوع بأمانة وصمت بنص كافي للاختبار.",
    ].join("\n"),
    "utf8",
  );

  execFileSync(
    process.execPath,
    [
      generatorPath,
      "--library",
      "tari5",
      "--metadata",
      metadataPath,
      "--mdxDir",
      mdxDir,
      "--htmlDir",
      htmlDir,
      "--outDir",
      outDir,
    ],
    { cwd: repoRoot, stdio: "pipe" },
  );

  const rows = JSON.parse(fs.readFileSync(path.join(outDir, "tari5.json"), "utf8"));
  const byDoc = Object.fromEntries(rows.map((row) => [row.doc_id, row]));

  assert.equal(rows.length, 2);
  assert.equal(byDoc["tari5:Magma3Niqia"].chunk_id, "tari5:Magma3Niqia:0");
  assert.equal(byDoc["tari5:Magma3Niqia"].content_type, "article");
  assert.equal(byDoc["tari5:Magma3Niqia"].semanticDomain, "tari5");
  assert.deepEqual(byDoc["tari5:Magma3Niqia"].facets.sort(), ["history", "tari5"].sort());
  assert.equal(byDoc["tari5:Magma3Niqia"].source_ref, "Magma3Niqia.mdx");
  assert.equal(byDoc["tari5:Magma3Niqia"].keywords.length, 1);

  assert.equal(byDoc["tari5:SaintJoseph"].semanticDomain, "saints");
  assert.deepEqual(byDoc["tari5:SaintJoseph"].facets.sort(), ["history", "saints"].sort());
  assert.equal(byDoc["tari5:SaintJoseph"].source_ref, "SaintJoseph.mdx");
  assert.equal(byDoc["tari5:SaintJoseph"].keywords.includes("مصباح الأرثوذكسية"), true);
  assert.equal(byDoc["tari5:SaintJoseph"].search_text.includes("مصباح الارثوذكسيه"), true);
});

test("generator adds metadata to search text without changing citation text", () => {
  const fixtureRoot = fs.mkdtempSync(path.join(os.tmpdir(), "rag-json-metadata-"));
  const metadataPath = path.join(fixtureRoot, "metadata.json");
  const mdxDir = path.join(fixtureRoot, "mdx");
  const htmlDir = path.join(fixtureRoot, "html");
  const outDir = path.join(fixtureRoot, "out");

  fs.mkdirSync(mdxDir, { recursive: true });
  fs.mkdirSync(htmlDir, { recursive: true });
  fs.mkdirSync(outDir, { recursive: true });

  fs.writeFileSync(
    metadataPath,
    JSON.stringify([
      {
        URL: "https://madraset-elshamamsa.com/articles/wa3zat/NativityLight.php",
        Title: "نور تجسده الطاهر",
        Library: "Wa3zat",
        Category: "الميلاد",
        Authors: "أبونا اختبار",
        Summary: "وعظة عن سر التجسد",
        Keywords: "عيد الميلاد",
      },
    ]),
    "utf8",
  );

  fs.writeFileSync(
    path.join(mdxDir, "NativityLight.md"),
    [
      "---",
      "title: نور تجسده الطاهر",
      "---",
      "## Main Section",
      "",
      "This body deliberately avoids the category words but is long enough to emit one chunk.",
    ].join("\n"),
    "utf8",
  );

  execFileSync(
    process.execPath,
    [
      generatorPath,
      "--library",
      "wa3zat",
      "--metadata",
      metadataPath,
      "--mdxDir",
      mdxDir,
      "--htmlDir",
      htmlDir,
      "--outDir",
      outDir,
    ],
    {
      cwd: repoRoot,
      stdio: "pipe",
    },
  );

  const [chunk] = JSON.parse(fs.readFileSync(path.join(outDir, "wa3zat.json"), "utf8"));

  assert.equal(chunk.text.includes("الميلاد"), false);
  assert.equal(chunk.search_text.includes("الميلاد"), true);
  assert.equal(chunk.search_text.includes("ابونا اختبار"), true);
});

test("generator keeps h1 semantic sections intact when splitting long documents", () => {
  const fixtureRoot = fs.mkdtempSync(path.join(os.tmpdir(), "rag-json-h1-pack-"));
  const metadataPath = path.join(fixtureRoot, "metadata.json");
  const mdxDir = path.join(fixtureRoot, "mdx");
  const htmlDir = path.join(fixtureRoot, "html");
  const outDir = path.join(fixtureRoot, "out");

  fs.mkdirSync(mdxDir, { recursive: true });
  fs.mkdirSync(htmlDir, { recursive: true });
  fs.mkdirSync(outDir, { recursive: true });

  fs.writeFileSync(
    metadataPath,
    JSON.stringify([
      {
        URL: "https://madraset-elshamamsa.com/articles/Ketab/SemanticBook.php",
        Title: "Semantic Book",
        Library: "Bible Summary",
      },
    ]),
    "utf8",
  );

  const paragraph = (label) => `${label} ${"meaningful section text ".repeat(18)}`;
  fs.writeFileSync(
    path.join(mdxDir, "SemanticBook.md"),
    [
      "# First Part",
      "",
      paragraph("first"),
      "",
      "## First Child",
      "",
      paragraph("first child"),
      "",
      "# Second Part",
      "",
      paragraph("second"),
      "",
      "## Second Child",
      "",
      paragraph("second child"),
    ].join("\n"),
    "utf8",
  );

  execFileSync(
    process.execPath,
    [
      generatorPath,
      "--library",
      "bible-summary",
      "--metadata",
      metadataPath,
      "--mdxDir",
      mdxDir,
      "--htmlDir",
      htmlDir,
      "--outDir",
      outDir,
      "--maxChars",
      "1200",
    ],
    {
      cwd: repoRoot,
      stdio: "pipe",
    },
  );

  const rows = JSON.parse(fs.readFileSync(path.join(outDir, "bible-summary.json"), "utf8"));

  assert.equal(rows.length, 2);
  assert.equal(rows[0].text.includes("# First Part"), true);
  assert.equal(rows[0].text.includes("## First Child"), true);
  assert.equal(rows[0].text.includes("# Second Part"), false);
  assert.equal(rows[1].text.includes("# Second Part"), true);
  assert.equal(rows[1].text.includes("## Second Child"), true);
});

test("generator packs adjacent heading blocks up to maxChars before emitting chunks", () => {
  const fixtureRoot = fs.mkdtempSync(path.join(os.tmpdir(), "rag-json-heading-pack-"));
  const metadataPath = path.join(fixtureRoot, "metadata.json");
  const mdxDir = path.join(fixtureRoot, "mdx");
  const htmlDir = path.join(fixtureRoot, "html");
  const outDir = path.join(fixtureRoot, "out");

  fs.mkdirSync(mdxDir, { recursive: true });
  fs.mkdirSync(htmlDir, { recursive: true });
  fs.mkdirSync(outDir, { recursive: true });

  fs.writeFileSync(
    metadataPath,
    JSON.stringify([
      {
        URL: "https://madraset-elshamamsa.com/articles/Ketab/PackedBook.php",
        Title: "Packed Book",
        Library: "Bible Summary",
      },
    ]),
    "utf8",
  );

  const block = (label) => [`## ${label}`, "", `${label} ${"standalone text ".repeat(10)}`].join("\n");
  fs.writeFileSync(
    path.join(mdxDir, "PackedBook.md"),
    [block("One"), block("Two"), block("Three"), block("Four")].join("\n\n"),
    "utf8",
  );

  execFileSync(
    process.execPath,
    [
      generatorPath,
      "--library",
      "bible-summary",
      "--metadata",
      metadataPath,
      "--mdxDir",
      mdxDir,
      "--htmlDir",
      htmlDir,
      "--outDir",
      outDir,
      "--maxChars",
      "420",
    ],
    {
      cwd: repoRoot,
      stdio: "pipe",
    },
  );

  const rows = JSON.parse(fs.readFileSync(path.join(outDir, "bible-summary.json"), "utf8"));

  assert.equal(rows.length, 2);
  assert.equal(rows[0].text.includes("## One"), true);
  assert.equal(rows[0].text.includes("## Two"), true);
  assert.equal(rows[0].text.includes("## Three"), false);
  assert.equal(rows[1].text.includes("## Three"), true);
  assert.equal(rows[1].text.includes("## Four"), true);
});
