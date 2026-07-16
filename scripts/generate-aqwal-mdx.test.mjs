#!/usr/bin/env node

import assert from "node:assert/strict";
import fs from "node:fs";
import os from "node:os";
import path from "node:path";
import test from "node:test";
import { fileURLToPath, pathToFileURL } from "node:url";

const repoRoot = path.resolve(path.dirname(fileURLToPath(import.meta.url)), "..");
const scriptPath = path.join(repoRoot, "scripts", "generate-aqwal-mdx.mjs");

test("generates one source-backed MDX document per published quote", async () => {
  const root = fs.mkdtempSync(path.join(os.tmpdir(), "aqwal-mdx-"));
  const metadata = path.join(root, "quotes.json");
  const outDir = path.join(root, "out");
  const sql = path.join(root, "dump.sql");
  fs.writeFileSync(metadata, JSON.stringify([
    {
      URL: "https://example.test/articles/AqwalAba2/Antony-1.php",
      Title: "Saint Antony",
      Library: "Fathers Quotes",
      Category: "Teaching",
      Summary: "Read the holy books because they purify the mind.",
      Keywords: ["Scripture", "purity"],
      Authors: []
    }
  ]), "utf8");

  fs.writeFileSync(sql, "INSERT INTO `AqwalAba2` (`URL`,`Monasba`,`Ta2amol`,`Sala`,`toPublish`) VALUES ('https://example.test/articles/AqwalAba2/Antony-1.php','Historical occasion','Spiritual reflection','Short prayer',1);", "utf8");
  const { generateAqwalMdx } = await import(pathToFileURL(scriptPath).href);
  const result = generateAqwalMdx({ metadata, sql, outDir });
  assert.equal(result.count, 1);

  const body = fs.readFileSync(path.join(outDir, "Antony-1.mdx"), "utf8");
  assert.match(body, /source_library: aqwal/);
  assert.match(body, /semanticDomain: ta3lim/);
  assert.match(body, /fathers/);
  assert.match(body, /Read the holy books/);
  assert.match(body, /## المناسبة[\s\S]*Historical occasion/);
  assert.match(body, /## التأمل[\s\S]*Spiritual reflection/);
  assert.match(body, /## الصلاة[\s\S]*Short prayer/);
});