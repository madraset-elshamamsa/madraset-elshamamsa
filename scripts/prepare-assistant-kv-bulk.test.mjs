#!/usr/bin/env node

import assert from "node:assert/strict";
import fs from "node:fs";
import os from "node:os";
import path from "node:path";
import test from "node:test";
import { fileURLToPath, pathToFileURL } from "node:url";

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const repoRoot = path.resolve(__dirname, "..");
const scriptPath = path.join(repoRoot, "scripts", "prepare-assistant-kv-bulk.mjs");

test("prepares full chunk records and searchable domain lexical shards without body text", () => {
  const fixtureRoot = fs.mkdtempSync(path.join(os.tmpdir(), "assistant-kv-bulk-"));
  const lookupPath = path.join(fixtureRoot, "wa3zat.json");
  const outPath = path.join(fixtureRoot, "wa3zat-kv-bulk.json");

  fs.writeFileSync(
    lookupPath,
    JSON.stringify(
      {
        "wa3zat:TestArticle:0": {
          doc_id: "wa3zat:TestArticle",
          chunk_id: "wa3zat:TestArticle:0",
          url: "https://madraset-elshamamsa.com/articles/wa3zat/TestArticle.php",
          title: "Test Article",
          library: "Wa3zat",
          source_library: "wa3zat",
          content_type: "article",
          section: "First Section",
          language: "ar",
          source_ref: "TestArticle.md",
          summary: "Nativity summary",
          categories: ["Bible Study"],
          authors: ["Test Author"],
          keywords: ["Incarnation"],
          semanticDomain: "bible",
          facets: ["bible", "sermon"],
          entities: ["إبراهيم"],
          events: ["ذبح إسحاق"],
          aliases: ["اسحق"],
          text: "Original readable text is preserved in the chunk record.",
          search_text: "normalized retrieval text",
        },
      },
      null,
      2,
    ),
    "utf8",
  );

  return import(pathToFileURL(scriptPath).href).then(({ prepareKvBulk }) => {
    prepareKvBulk({
      input: lookupPath,
      out: outPath,
      lexicalKey: "lexical:domain",
    });

    const bulk = JSON.parse(fs.readFileSync(outPath, "utf8"));
    assert.equal(bulk.length, 4);
    assert.deepEqual(
      bulk.map((entry) => entry.key),
      ["wa3zat:TestArticle:0", "lexical:domain:bible", "lexical:facet:sermon", "lexical:metadata"],
    );

    const chunk = JSON.parse(bulk[0].value);
    assert.equal(chunk.chunk_id, "wa3zat:TestArticle:0");
    assert.equal(chunk.text, "Original readable text is preserved in the chunk record.");

    const lexical = JSON.parse(bulk.find((entry) => entry.key === "lexical:domain:bible").value);
    assert.equal(lexical.length, 1);
    assert.deepEqual(Object.keys(lexical[0]).sort(), [
      "aliases",
      "authors",
      "categories",
      "chunk_id",
      "content_type",
      "doc_id",
      "entities",
      "events",
      "facets",
      "keywords",
      "language",
      "library",
      "search_text",
      "section",
      "semanticDomain",
      "source_library",
      "source_ref",
      "summary",
      "title",
      "url",
    ]);
    assert.equal(lexical[0].semanticDomain, "bible");
    assert.deepEqual(lexical[0].facets, ["bible", "sermon"]);
    assert.deepEqual(lexical[0].entities, ["إبراهيم"]);
    assert.deepEqual(lexical[0].events, ["ذبح إسحاق"]);
    assert.deepEqual(lexical[0].aliases, ["اسحق"]);
    assert.equal(lexical[0].search_text, "normalized retrieval text");
    assert.equal("text" in lexical[0], false);

    const sermonOverlay = JSON.parse(
      bulk.find((entry) => entry.key === "lexical:facet:sermon").value,
    );
    assert.deepEqual(sermonOverlay.map((entry) => entry.chunk_id), ["wa3zat:TestArticle:0"]);
    assert.equal("search_text" in sermonOverlay[0], false);
  });
});

test("keeps optional metadata in the shared shard while isolating full lexical text", () => {
  const fixtureRoot = fs.mkdtempSync(path.join(os.tmpdir(), "assistant-kv-optional-"));
  const lookupPath = path.join(fixtureRoot, "aqwal.json");
  const outPath = path.join(fixtureRoot, "aqwal-kv-bulk.json");
  fs.writeFileSync(lookupPath, JSON.stringify({
    "aqwal:Antony-1:0": {
      doc_id: "aqwal:Antony-1",
      chunk_id: "aqwal:Antony-1:0",
      url: "https://example.test/AqwalAba2/Antony-1.php",
      title: "Saint Antony",
      library: "Fathers Quotes",
      source_library: "aqwal",
      content_type: "quote",
      section: "Quote",
      language: "ar",
      source_ref: "Antony-1.mdx",
      semanticDomain: "ta3lim",
      facets: ["fathers"],
      text: "A complete source-backed quote.",
      search_text: "quote saint antony",
    },
  }), "utf8");

  return import(pathToFileURL(scriptPath).href).then(({ prepareKvBulk }) => {
    prepareKvBulk({ input: lookupPath, out: outPath, lexicalKey: "lexical:domain" });
    const bulk = JSON.parse(fs.readFileSync(outPath, "utf8"));
    const keys = bulk.map((entry) => entry.key);
    assert.deepEqual(keys, [
      "aqwal:Antony-1:0",
      "lexical:facet:fathers",
      "lexical:metadata",
    ]);
    assert.equal(keys.includes("lexical:domain:ta3lim"), false);
    const lexical = JSON.parse(bulk.find((entry) => entry.key === "lexical:facet:fathers").value);
    assert.equal(lexical[0].search_text, "quote saint antony");
    assert.equal(lexical[0].source_library, "aqwal");
    const sharedMetadata = JSON.parse(
      bulk.find((entry) => entry.key === "lexical:metadata").value,
    );
    assert.equal(sharedMetadata[0].source_library, "aqwal");
    assert.equal("text" in sharedMetadata[0], false);
    assert.equal("search_text" in sharedMetadata[0], false);
  });
});
test("writes verse chunks to a dedicated verse lexical shard", () => {
  const fixtureRoot = fs.mkdtempSync(path.join(os.tmpdir(), "assistant-kv-verse-"));
  const lookupPath = path.join(fixtureRoot, "verse.json");
  const outPath = path.join(fixtureRoot, "combined-kv-bulk.json");

  fs.writeFileSync(
    lookupPath,
    JSON.stringify({
      "verse:verse-7:0": {
        doc_id: "verse:verse-7",
        chunk_id: "verse:verse-7:0",
        url: "https://madraset-elshamamsa.com/generateVerse.php?id=7",
        title: "John 3 : 16",
        library: "Verse Reflections",
        content_type: "verse",
        section: "John 3 : 16",
        language: "en",
        source_ref: "verse-7.mdx",
        summary: "For God so loved the world",
        categories: ["love"],
        authors: ["School servants"],
        keywords: ["love of God"],
        semanticDomain: "bible",
        facets: ["bible", "verse"],
        text: "Original verse reflection and prayer text.",
        search_text: "john 3 16 for god so loved the world love of god",
      },
    }),
    "utf8",
  );

  return import(pathToFileURL(scriptPath).href).then(({ prepareKvBulk }) => {
    prepareKvBulk({
      input: lookupPath,
      out: outPath,
      lexicalKey: "lexical:domain",
    });

    const bulk = JSON.parse(fs.readFileSync(outPath, "utf8"));
    const keys = bulk.map((entry) => entry.key);

    assert.deepEqual(keys, [
      "verse:verse-7:0",
      "lexical:facet:verse",
      "lexical:metadata",
    ]);
    assert.equal(keys.includes("lexical:domain:bible"), false);

    const verseShard = JSON.parse(
      bulk.find((entry) => entry.key === "lexical:facet:verse").value,
    );
    assert.deepEqual(verseShard.map((entry) => entry.chunk_id), ["verse:verse-7:0"]);
    assert.equal(verseShard[0].search_text, "john 3 16 for god so loved the world love of god");
    assert.equal("text" in verseShard[0], false);
  });
});

test("writes a compact metadata shard without body or full search text", () => {
  const fixtureRoot = fs.mkdtempSync(path.join(os.tmpdir(), "assistant-kv-metadata-"));
  const lookupPath = path.join(fixtureRoot, "ma3lomat.json");
  const outPath = path.join(fixtureRoot, "combined-kv-bulk.json");

  fs.writeFileSync(
    lookupPath,
    JSON.stringify({
      "ma3lomat:MothersInChristianity:0": {
        doc_id: "ma3lomat:MothersInChristianity",
        chunk_id: "ma3lomat:MothersInChristianity:0",
        url: "https://example.test/MothersInChristianity",
        title: "أمهات في تاريخ المسيحية",
        library: "معلومات عامة",
        content_type: "article",
        section: "أمهات في تاريخ المسيحية",
        language: "ar",
        source_ref: "MothersInChristianity.mdx",
        summary: "أمثلة من الكتاب المقدس وتاريخ الكنيسة",
        categories: ["معلومة كتابية"],
        authors: [],
        keywords: ["أمهات من الكتاب المقدس", "الأم في المسيحية"],
        semanticDomain: "bible",
        facets: ["bible", "ma3lomat"],
        text: "Full article body must not appear in the metadata shard.",
        search_text: "full normalized retrieval text must stay out",
      },
    }),
    "utf8",
  );

  return import(pathToFileURL(scriptPath).href).then(({ prepareKvBulk }) => {
    prepareKvBulk({
      input: lookupPath,
      out: outPath,
      lexicalKey: "lexical:domain",
    });

    const bulk = JSON.parse(fs.readFileSync(outPath, "utf8"));
    const metadata = JSON.parse(
      bulk.find((entry) => entry.key === "lexical:metadata").value,
    );

    assert.equal(metadata.length, 1);
    assert.deepEqual(Object.keys(metadata[0]).sort(), [
      "authors",
      "categories",
      "chunk_id",
      "content_type",
      "doc_id",
      "facets",
      "keywords",
      "language",
      "library",
      "section",
      "semanticDomain",
      "source_ref",
      "summary",
      "title",
      "url",
    ]);
    assert.equal(metadata[0].title, "أمهات في تاريخ المسيحية");
    assert.equal("text" in metadata[0], false);
    assert.equal("search_text" in metadata[0], false);
  });
});

test("writes Bible summary detail overlay with bounded detail search text", () => {
  const fixtureRoot = fs.mkdtempSync(path.join(os.tmpdir(), "assistant-kv-bible-detail-"));
  const lookupPath = path.join(fixtureRoot, "bible-summary.json");
  const outPath = path.join(fixtureRoot, "combined-kv-bulk.json");

  fs.writeFileSync(
    lookupPath,
    JSON.stringify({
      "bible-summary:Judges:1": {
        doc_id: "bible-summary:Judges",
        chunk_id: "bible-summary:Judges:1",
        url: "https://example.test/bible/Judges",
        title: "القضاة",
        text: "Original Judges text",
        search_text: "full normalized text should stay out of metadata shard only",
        detail_search_text: "دبورة يفتاح جدعون شمشون",
        semanticDomain: "bible",
        content_type: "bible_summary",
        facets: ["bible"],
        entities: ["دبورة", "يفتاح"],
        events: ["اختبار ايمان"],
      },
    }),
    "utf8",
  );

  return import(pathToFileURL(scriptPath).href).then(({ prepareKvBulk }) => {
    prepareKvBulk({
      input: lookupPath,
      out: outPath,
      lexicalKey: "lexical:domain",
    });

    const bulk = JSON.parse(fs.readFileSync(outPath, "utf8"));
    const storedChunk = JSON.parse(
      bulk.find((entry) => entry.key === "bible-summary:Judges:1").value,
    );
    const bibleDomain = JSON.parse(
      bulk.find((entry) => entry.key === "lexical:domain:bible").value,
    );
    const bibleDetail = JSON.parse(
      bulk.find((entry) => entry.key === "lexical:facet:bible-summary-detail").value,
    );

    assert.equal("detail_search_text" in storedChunk, false);
    assert.equal(
      bibleDomain[0].search_text,
      "full normalized text should stay out of metadata shard only",
    );
    assert.equal("text" in bibleDomain[0], false);
    assert.equal("detail_search_text" in bibleDomain[0], false);
    assert.equal(bibleDetail[0].detail_search_text, "دبورة يفتاح جدعون شمشون");
    assert.equal("search_text" in bibleDetail[0], false);
  });
});

test("merges lexical domain shards across multiple input lookups", () => {
  const fixtureRoot = fs.mkdtempSync(path.join(os.tmpdir(), "assistant-kv-bulk-merge-"));
  const wa3zatPath = path.join(fixtureRoot, "wa3zat.json");
  const biblePath = path.join(fixtureRoot, "bible-summary.json");
  const outPath = path.join(fixtureRoot, "combined-kv-bulk.json");

  fs.writeFileSync(
    wa3zatPath,
    JSON.stringify({
      "wa3zat:BibleLesson:0": {
        doc_id: "wa3zat:BibleLesson",
        chunk_id: "wa3zat:BibleLesson:0",
        url: "https://example.test/wa3zat/BibleLesson",
        title: "Bible Lesson",
        text: "Full sermon text",
        search_text: "bible lesson",
        semanticDomain: "bible",
        facets: ["bible", "sermon"],
      },
    }),
    "utf8",
  );
  fs.writeFileSync(
    biblePath,
    JSON.stringify({
      "bible-summary:Genesis:0": {
        doc_id: "bible-summary:Genesis",
        chunk_id: "bible-summary:Genesis:0",
        url: "https://example.test/bible/Genesis",
        title: "Genesis",
        text: "Full Bible summary text",
        search_text: "genesis",
        semanticDomain: "bible",
      },
    }),
    "utf8",
  );

  return import(pathToFileURL(scriptPath).href).then(({ prepareKvBulk }) => {
    prepareKvBulk({
      input: `${wa3zatPath},${biblePath}`,
      out: outPath,
      lexicalKey: "lexical:domain",
    });

    const bulk = JSON.parse(fs.readFileSync(outPath, "utf8"));
    const lexical = bulk.find((entry) => entry.key === "lexical:domain:bible");
    assert.ok(lexical);
    assert.deepEqual(
      JSON.parse(lexical.value).map((entry) => entry.chunk_id).sort(),
      ["bible-summary:Genesis:0", "wa3zat:BibleLesson:0"],
    );
    const sermonOverlay = bulk.find((entry) => entry.key === "lexical:facet:sermon");
    assert.ok(sermonOverlay);
    assert.deepEqual(
      JSON.parse(sermonOverlay.value).map((entry) => entry.chunk_id),
      ["wa3zat:BibleLesson:0"],
    );
  });
});

test("writes a delta payload for changed chunks plus affected lexical shards", async () => {
  const fixtureRoot = fs.mkdtempSync(path.join(os.tmpdir(), "assistant-kv-bulk-delta-"));
  const lookupPath = path.join(fixtureRoot, "lookup.json");
  const firstOutPath = path.join(fixtureRoot, "first-kv-bulk.json");
  const firstManifestPath = path.join(fixtureRoot, "first-manifest.json");
  const secondOutPath = path.join(fixtureRoot, "second-kv-bulk.json");
  const secondManifestPath = path.join(fixtureRoot, "second-manifest.json");
  const deltaPath = path.join(fixtureRoot, "delta-kv-bulk.json");

  const writeLookup = (firstText) =>
    fs.writeFileSync(
      lookupPath,
      JSON.stringify({
        "wa3zat:BibleLesson:0": {
          doc_id: "wa3zat:BibleLesson",
          chunk_id: "wa3zat:BibleLesson:0",
          url: "https://example.test/wa3zat/BibleLesson",
          title: "Bible Lesson",
          text: firstText,
          search_text: "bible lesson",
          semanticDomain: "bible",
          facets: ["bible", "sermon"],
        },
        "bible-summary:Genesis:0": {
          doc_id: "bible-summary:Genesis",
          chunk_id: "bible-summary:Genesis:0",
          url: "https://example.test/bible/Genesis",
          title: "Genesis",
          text: "Full Bible summary text",
          search_text: "genesis",
          semanticDomain: "bible",
        },
      }),
      "utf8",
    );

  const { prepareKvBulk } = await import(pathToFileURL(scriptPath).href);
  writeLookup("Full sermon text");
  prepareKvBulk({
    input: lookupPath,
    out: firstOutPath,
    lexicalKey: "lexical:domain",
    manifestOut: firstManifestPath,
  });

  writeLookup("Full sermon text changed");
  prepareKvBulk({
    input: lookupPath,
    out: secondOutPath,
    lexicalKey: "lexical:domain",
    previousManifest: firstManifestPath,
    manifestOut: secondManifestPath,
    deltaOut: deltaPath,
  });

  const delta = JSON.parse(fs.readFileSync(deltaPath, "utf8"));
  assert.deepEqual(
    delta.map((entry) => entry.key).sort(),
    ["lexical:domain:bible", "lexical:facet:sermon", "lexical:metadata", "wa3zat:BibleLesson:0"],
  );
});

test("reports removed KV keys without adding them to the delta upload", async () => {
  const fixtureRoot = fs.mkdtempSync(path.join(os.tmpdir(), "assistant-kv-bulk-delete-"));
  const lookupPath = path.join(fixtureRoot, "lookup.json");
  const outPath = path.join(fixtureRoot, "kv-bulk.json");
  const manifestPath = path.join(fixtureRoot, "manifest.json");
  const nextManifestPath = path.join(fixtureRoot, "next-manifest.json");
  const deltaPath = path.join(fixtureRoot, "delta-kv-bulk.json");
  const deletedPath = path.join(fixtureRoot, "deleted-keys.json");

  fs.writeFileSync(
    lookupPath,
    JSON.stringify({
      "wa3zat:Keep:0": {
        doc_id: "wa3zat:Keep",
        chunk_id: "wa3zat:Keep:0",
        url: "https://example.test/keep",
        title: "Keep",
        text: "Keep text",
        search_text: "keep",
        semanticDomain: "ta3lim",
      },
      "wa3zat:Remove:0": {
        doc_id: "wa3zat:Remove",
        chunk_id: "wa3zat:Remove:0",
        url: "https://example.test/remove",
        title: "Remove",
        text: "Remove text",
        search_text: "remove",
        semanticDomain: "ta3lim",
      },
    }),
    "utf8",
  );

  const { prepareKvBulk } = await import(pathToFileURL(scriptPath).href);
  prepareKvBulk({
    input: lookupPath,
    out: outPath,
    lexicalKey: "lexical:domain",
    manifestOut: manifestPath,
  });

  fs.writeFileSync(
    lookupPath,
    JSON.stringify({
      "wa3zat:Keep:0": {
        doc_id: "wa3zat:Keep",
        chunk_id: "wa3zat:Keep:0",
        url: "https://example.test/keep",
        title: "Keep",
        text: "Keep text",
        search_text: "keep",
        semanticDomain: "ta3lim",
      },
    }),
    "utf8",
  );

  prepareKvBulk({
    input: lookupPath,
    out: outPath,
    lexicalKey: "lexical:domain",
    previousManifest: manifestPath,
    manifestOut: nextManifestPath,
    deltaOut: deltaPath,
    deletedOut: deletedPath,
  });

  const delta = JSON.parse(fs.readFileSync(deltaPath, "utf8"));
  const deleted = JSON.parse(fs.readFileSync(deletedPath, "utf8"));

  assert.deepEqual(delta.map((entry) => entry.key), ["lexical:domain:ta3lim", "lexical:metadata"]);
  assert.deepEqual(deleted, ["wa3zat:Remove:0"]);
});

