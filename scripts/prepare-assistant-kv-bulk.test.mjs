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

test("prepares Wrangler KV bulk JSON from chunk lookup", () => {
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
          title: "عنوان عربي",
          library: "وعظات",
          content_type: "article",
          section: "القسم الأول",
          language: "ar",
          source_ref: "TestArticle.md",
          text: "النص الأصلي محفوظ كما هو.",
          search_text: "النص الاصلي محفوظ كما هو",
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
      lexicalKey: "lexical:wa3zat",
    });

    const bulk = JSON.parse(fs.readFileSync(outPath, "utf8"));
    assert.equal(bulk.length, 2);
    assert.deepEqual(
      bulk.map((entry) => entry.key),
      ["wa3zat:TestArticle:0", "lexical:wa3zat"],
    );

    const chunk = JSON.parse(bulk[0].value);
    assert.equal(chunk.chunk_id, "wa3zat:TestArticle:0");
    assert.equal(chunk.text, "النص الأصلي محفوظ كما هو.");

    const lexical = JSON.parse(bulk[1].value);
    assert.equal(lexical.length, 1);
    assert.deepEqual(Object.keys(lexical[0]).sort(), [
      "chunk_id",
      "content_type",
      "doc_id",
      "language",
      "library",
      "search_text",
      "section",
      "source_ref",
      "text",
      "title",
      "url",
    ]);
    assert.equal(lexical[0].search_text, "النص الاصلي محفوظ كما هو");
  });
});
