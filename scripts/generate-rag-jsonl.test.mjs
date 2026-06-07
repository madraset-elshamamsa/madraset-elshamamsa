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
  const outDir = path.join(fixtureRoot, "out");

  fs.mkdirSync(mdxDir, { recursive: true });
  fs.mkdirSync(htmlDir, { recursive: true });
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
