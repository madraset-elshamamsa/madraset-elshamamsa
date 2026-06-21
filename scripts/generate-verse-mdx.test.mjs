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
const generatorPath = path.join(repoRoot, "scripts", "generate-verse-mdx.mjs");

function mojibake(value) {
  return Buffer.from(value, "utf8").toString("latin1");
}

function sqlText(value) {
  return `'${String(value).replace(/\\/g, "\\\\").replace(/'/g, "\\'")}'`;
}

function verseInsert(rows) {
  const columns = [
    "ID",
    "Aya",
    "Shahed",
    "Ta2amol",
    "Sala",
    "Sora",
    "Category",
    "Author",
    "Social",
    "publishDate",
  ];
  return [
    "INSERT INTO `VerseWithExplanation` (`" + columns.join("`, `") + "`) VALUES",
    rows
      .map((row) => `(${columns.map((column) => row[column]).join(", ")})`)
      .join(",\n") + ";",
  ].join("\n");
}

test("generates durable verse MDX from public metadata and read-only SQL dump", () => {
  const fixtureRoot = fs.mkdtempSync(path.join(os.tmpdir(), "verse-mdx-"));
  const metadataPath = path.join(fixtureRoot, "verse_records.json");
  const sqlPath = path.join(fixtureRoot, "dump.sql");
  const outDir = path.join(fixtureRoot, "out");

  fs.writeFileSync(
    metadataPath,
    JSON.stringify([
      {
        objectID: "https://madraset-elshamamsa.com/generateVerse.php?id=7",
        Library: "تأملات على الآيات",
        Title: "يوحنا 3 : 16",
        Category: ["محبة"],
        URL: "https://madraset-elshamamsa.com/generateVerse.php?id=7",
        ImageURL: "John3-16.jpg",
        Summary: "لأنه هكذا أحب الله العالم",
        Keywords: [],
        Authors: ['{"author":["خدام المدرسة"]}'],
        Details: [],
      },
    ]),
    "utf8",
  );

  fs.writeFileSync(
    sqlPath,
    verseInsert([
      {
        ID: "7",
        Aya: sqlText("لأنه هكذا أحب الله العالم"),
        Shahed: sqlText("يوحنا 3 : 16"),
        Ta2amol: sqlText("<p>محبة ربنا واضحة في الآية.</p><ul><li>بذل ابنه الوحيد</li></ul>"),
        Sala: sqlText("<p>يا رب علمني أحبك.</p>"),
        Sora: sqlText("John3-16.jpg"),
        Category: sqlText("محبة"),
        Author: sqlText('{"author":["خدام المدرسة"]}'),
        Social: sqlText('{"nbLikes":5}'),
        publishDate: sqlText("2024-01-02"),
      },
    ]),
    "utf8",
  );

  execFileSync(
    process.execPath,
    [
      generatorPath,
      "--metadata",
      metadataPath,
      "--sql",
      sqlPath,
      "--outDir",
      outDir,
    ],
    {
      cwd: repoRoot,
      stdio: "pipe",
    },
  );

  const generated = fs.readdirSync(outDir);
  assert.deepEqual(generated, ["verse-7.mdx"]);

  const mdx = fs.readFileSync(path.join(outDir, "verse-7.mdx"), "utf8");
  assert.match(mdx, /title: "يوحنا 3 : 16"/);
  assert.match(mdx, /slug: "verse-7"/);
  assert.match(mdx, /library: "تأملات على الآيات"/);
  assert.match(mdx, /semanticDomain: "bible"/);
  assert.match(mdx, /contentType: "verse"/);
  assert.match(mdx, /facets:\n  - "bible"\n  - "verse"/);
  assert.match(mdx, /sourceUrl: "https:\/\/madraset-elshamamsa.com\/generateVerse.php\?id=7"/);
  assert.match(mdx, /verseReference: "يوحنا 3 : 16"/);
  assert.match(mdx, /verseText: "لأنه هكذا أحب الله العالم"/);
  assert.match(mdx, /imageUrl: "https:\/\/assets.madraset-elshamamsa.com\/images\/Verses\/John3-16.jpg"/);
  assert.match(mdx, /publishDate: "2024-01-02"/);
  assert.match(mdx, /# يوحنا 3 : 16/);
  assert.match(mdx, /> لأنه هكذا أحب الله العالم/);
  assert.match(mdx, /## التأمل/);
  assert.match(mdx, /محبة ربنا واضحة في الآية\./);
  assert.match(mdx, /- بذل ابنه الوحيد/);
  assert.match(mdx, /## الصلاة/);
  assert.match(mdx, /يا رب علمني أحبك\./);
  assert.doesNotMatch(mdx, /nbLikes|contact|Social/);
});
