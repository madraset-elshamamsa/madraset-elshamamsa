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

test("generator emits bible-summary chunks with bible_summary content type", () => {
  const fixtureRoot = fs.mkdtempSync(path.join(os.tmpdir(), "rag-json-bible-"));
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
