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

test("prepares full chunk records and lean domain lexical shards", () => {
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
    assert.equal(bulk.length, 2);
    assert.deepEqual(
      bulk.map((entry) => entry.key),
      ["wa3zat:TestArticle:0", "lexical:domain:bible"],
    );

    const chunk = JSON.parse(bulk[0].value);
    assert.equal(chunk.chunk_id, "wa3zat:TestArticle:0");
    assert.equal(chunk.text, "Original readable text is preserved in the chunk record.");

    const lexical = JSON.parse(bulk[1].value);
    assert.equal(lexical.length, 1);
    assert.deepEqual(Object.keys(lexical[0]).sort(), [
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
    assert.equal(lexical[0].semanticDomain, "bible");
    assert.deepEqual(lexical[0].facets, ["bible", "sermon"]);
    assert.equal("text" in lexical[0], false);
    assert.equal("search_text" in lexical[0], false);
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
  });
});
