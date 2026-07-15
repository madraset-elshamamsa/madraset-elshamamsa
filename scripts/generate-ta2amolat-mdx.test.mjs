import assert from "node:assert/strict";
import { execFileSync } from "node:child_process";
import fs from "node:fs";
import os from "node:os";
import path from "node:path";
import test from "node:test";
import { fileURLToPath } from "node:url";

const repoRoot = path.resolve(path.dirname(fileURLToPath(import.meta.url)), "..");
const generatorPath = path.join(repoRoot, "scripts", "generate-ta2amolat-mdx.mjs");

function writeJson(filePath, value) { fs.writeFileSync(filePath, JSON.stringify(value), "utf8"); }
function runGenerator(args) { return execFileSync(process.execPath, [generatorPath, ...args], { cwd: repoRoot, encoding: "utf8", stdio: "pipe" }); }

test("generates durable Ta2amolat MDX while retaining the source-order hymn quotation and reflection", () => {
  const root = fs.mkdtempSync(path.join(os.tmpdir(), "ta2amolat-mdx-"));
  const records = path.join(root, "ta2amolat_records.json");
  const database = path.join(root, "database.json");
  const outDir = path.join(root, "out");
  writeJson(records, [{
    Title: "شاري إفنوتي", Library: "تأملات في الألحان", URL: "https://example.test/articles/SharyEfnoty.php",
    ImageURL: "https://example.test/image.png", Category: ["الصوم الكبير"], Keywords: ["شاري إفنوتي"],
    Authors: [], Summary: "تأمل في الصليب", Details: [],
  }]);
  writeJson(database, [{ type: "table", name: "Ta2amolatAl7an", data: [{
    Ta2amolTitle: "شاري إفنوتي", toPublish: "1",
    ArticleBody: JSON.stringify({
      Intro: { IntroText: "مقدمة عن لحن الصوم الكبير" },
      Arba3: [{ Title: "كلام اللحن", Text: "يرفع الله هناك خطايا الشعب", Ta2amol: ["هناك فوق الصليب قدّم الابن نفسه ذبيحة"] }],
      Outro: "خاتمة التأمل",
    }),
  }] }]);
  runGenerator(["--metadata", records, "--database", database, "--outDir", outDir]);
  const mdx = fs.readFileSync(path.join(outDir, "SharyEfnoty.mdx"), "utf8");
  assert.match(mdx, /semanticDomain: "al7an"/);
  assert.match(mdx, /contentType: "article"/);
  assert.match(mdx, /مقدمة عن لحن الصوم الكبير/);
  assert.match(mdx, /## كلام اللحن/);
  assert.match(mdx, /> يرفع الله هناك خطايا الشعب/);
  assert.match(mdx, /هناك فوق الصليب قدّم الابن نفسه ذبيحة/);
  assert.match(mdx, /خاتمة التأمل/);
  assert.ok(mdx.indexOf("يرفع الله هناك") < mdx.indexOf("هناك فوق الصليب"));
});

test("rejects invalid ArticleBody JSON, missing table, and mojibake", () => {
  const root = fs.mkdtempSync(path.join(os.tmpdir(), "ta2amolat-mdx-invalid-"));
  const records = path.join(root, "records.json"); const database = path.join(root, "database.json"); const outDir = path.join(root, "out");
  writeJson(records, [{ Title: "عنوان", URL: "https://example.test/a.php" }]);
  writeJson(database, [{ type: "table", name: "Ta2amolatAl7an", data: [{ Ta2amolTitle: "عنوان", toPublish: "1", ArticleBody: "{" }] }]);
  assert.throws(() => runGenerator(["--metadata", records, "--database", database, "--outDir", outDir]), /invalid JSON.*ArticleBody/i);
  writeJson(database, []);
  assert.throws(() => runGenerator(["--metadata", records, "--database", database, "--outDir", outDir]), /Ta2amolatAl7an/i);
  writeJson(records, [{ Title: "ØªØ£Ù…Ù„", URL: "https://example.test/a.php" }]);
  assert.throws(() => runGenerator(["--metadata", records, "--database", database, "--outDir", outDir]), /mojibake/i);
});
