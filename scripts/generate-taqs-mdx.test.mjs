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
const generatorPath = path.join(repoRoot, "scripts", "generate-taqs-mdx.mjs");

test("generates durable Taqs MDX from metadata details and body fragments", () => {
  const fixtureRoot = fs.mkdtempSync(path.join(os.tmpdir(), "taqs-mdx-"));
  const metadataPath = path.join(fixtureRoot, "taqs_records.json");
  const contentDir = path.join(fixtureRoot, "content", "Taqs");
  const outDir = path.join(fixtureRoot, "out");

  fs.mkdirSync(path.join(contentDir, "Odas"), { recursive: true });
  fs.writeFileSync(
    path.join(contentDir, "Odas", "intro.txt"),
    "<p>القداس رحلة للسماء.</p><ul><li>رفع بخور</li><li>تقديم الحمل</li></ul>",
    "utf8",
  );
  fs.writeFileSync(
    path.join(contentDir, "Odas", "liturgy.txt"),
    "<h3>الأنافورا</h3><p>كلمات القداس ممتلئة من الكتاب المقدس.</p>",
    "utf8",
  );

  fs.writeFileSync(
    metadataPath,
    JSON.stringify(
      [
        {
          URL: "https://madraset-elshamamsa.com/articles/Taqs/Odas.php",
          Title: "طقس القداس",
          Library: "طقس",
          Category: ["مقال"],
          ImageURL: "https://example.com/odas.jpg",
          Summary: "رحلة القداس ورموزها",
          Keywords: ["طقس القداس", "الأنافورا"],
          Authors: ["خدام المدرسة"],
          Details: [
            "مقدمة قصيرة عن القداس",
            JSON.stringify({
              Outline: [
                { Title: "الاستعداد", Description: "قبل البدء" },
                { Title: "القداس", Description: "" },
              ],
            }),
            JSON.stringify({
              PicturesData: [
                { Picture: "", Description: "Odas/intro.txt" },
                { Picture: "https://example.com/liturgy.png", Description: "Odas/liturgy.txt" },
              ],
            }),
          ],
        },
      ],
      null,
      2,
    ),
    "utf8",
  );

  execFileSync(
    process.execPath,
    [
      generatorPath,
      "--metadata",
      metadataPath,
      "--contentDir",
      contentDir,
      "--outDir",
      outDir,
    ],
    { cwd: repoRoot, stdio: "pipe" },
  );

  const generated = fs.readdirSync(outDir);
  assert.deepEqual(generated, ["Odas.mdx"]);

  const mdx = fs.readFileSync(path.join(outDir, "Odas.mdx"), "utf8");
  assert.equal(mdx.includes('title: "طقس القداس"'), true);
  assert.equal(mdx.includes('slug: "Odas"'), true);
  assert.equal(mdx.includes('library: "طقس"'), true);
  assert.equal(mdx.includes('semanticDomain: "taqs"'), true);
  assert.equal(mdx.includes('contentType: "article"'), true);
  assert.equal(mdx.includes('facets:\n  - "taqs"\n  - "ritual"'), true);
  assert.equal(mdx.includes('sourceUrl: "https://madraset-elshamamsa.com/articles/Taqs/Odas.php"'), true);
  assert.equal(mdx.includes('imageUrl: "https://example.com/odas.jpg"'), true);
  assert.equal(mdx.includes('# طقس القداس'), true);
  assert.equal(mdx.includes('مقدمة قصيرة عن القداس'), true);
  assert.equal(mdx.includes('## الاستعداد'), true);
  assert.equal(mdx.includes('قبل البدء'), true);
  assert.equal(mdx.includes('- رفع بخور'), true);
  assert.equal(mdx.includes('## الأنافورا'), true);
  assert.equal(mdx.includes('كلمات القداس ممتلئة من الكتاب المقدس'), true);
  assert.doesNotMatch(mdx, /<p>|<ul>|PicturesData|Outline/);
});
