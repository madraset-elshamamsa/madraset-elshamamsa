import assert from "node:assert/strict";
import { execFileSync } from "node:child_process";
import fs from "node:fs";
import os from "node:os";
import path from "node:path";
import test from "node:test";
import { fileURLToPath } from "node:url";

const repoRoot = path.resolve(path.dirname(fileURLToPath(import.meta.url)), "..");
const generatorPath = path.join(repoRoot, "scripts", "generate-al7an-mdx.mjs");

function writeJson(filePath, value) {
  fs.writeFileSync(filePath, JSON.stringify(value), "utf8");
}

function runGenerator(args) {
  return execFileSync(process.execPath, [generatorPath, ...args], {
    cwd: repoRoot,
    encoding: "utf8",
    stdio: "pipe",
  });
}

test("generates stable hymn MDX by joining published records to card and reflection fields", () => {
  const root = fs.mkdtempSync(path.join(os.tmpdir(), "al7an-mdx-"));
  const records = path.join(root, "al7an_records.json");
  const database = path.join(root, "database.json");
  const outDir = path.join(root, "out");
  writeJson(records, [{
    Title: "لحن البركة",
    Library: "مكتبة الألحان",
    URL: "https://example.test/al7an/TenO2osht.php",
    ImageURL: "https://example.test/images/thaloth.jpg",
    Category: ["القداس"],
    Keywords: ["لحن البركة، تين أوؤشت"],
    Authors: ["المعلم عماد"],
    Summary: "ملخص اللحن",
    Details: [["نسجد للآب النور"], [], ["تين أوؤشت ام افيوت"]],
  }]);
  writeJson(database, [{
    type: "table",
    name: "Al7an",
    data: [{
      La7nTitle: "لحن البركة",
      toPublish: "1",
      DifficultyLevel: "2",
      Monasba: "القداس",
      SubCategory: "قبل الإنجيل",
      la7nCard: JSON.stringify({
        Byet2alEmta: ["في نهاية رفع بخور باكر"],
        LoghetElLa7n: "اللحن بيتقال بالقبطي",
        MeenBey2olElLa7n: "الشمامسة والشعب",
        MostawaSo3obetElLa7n: "2",
        CommentOnMostawaSo3obetElLa7n: "سهل الحفظ",
      }),
      la7nTa2amol: "<h5>تأمل على اللحن</h5><ul><li>السجود خضوع وإيمان</li></ul>",
    }],
  }]);

  runGenerator(["--metadata", records, "--database", database, "--outDir", outDir]);
  const generated = fs.readdirSync(outDir).sort();
  assert.deepEqual(generated, ["TenO2osht.mdx"]);
  const mdx = fs.readFileSync(path.join(outDir, generated[0]), "utf8");
  assert.match(mdx, /semanticDomain: "al7an"/);
  assert.match(mdx, /contentType: "hymn"/);
  assert.match(mdx, /facets:\n  - "al7an"\n  - "hymn"/);
  assert.match(mdx, /نسجد للآب النور/);
  assert.match(mdx, /تين أوؤشت ام افيوت/);
  assert.match(mdx, /## معلومات اللحن/);
  assert.match(mdx, /اللغة: اللحن بيتقال بالقبطي/);
  assert.match(mdx, /متى يقال: في نهاية رفع بخور باكر/);
  assert.match(mdx, /من يرتله: الشمامسة والشعب/);
  assert.match(mdx, /المستوى: 2/);
  assert.match(mdx, /تعليق الصعوبة: سهل الحفظ/);
  assert.match(mdx, /السجود خضوع وإيمان/);
  const initial = mdx;
  runGenerator(["--metadata", records, "--database", database, "--outDir", outDir]);
  assert.equal(fs.readFileSync(path.join(outDir, generated[0]), "utf8"), initial);
});

test("rejects malformed source, duplicate joins, unmatched published records, and mojibake", () => {
  const root = fs.mkdtempSync(path.join(os.tmpdir(), "al7an-mdx-invalid-"));
  const records = path.join(root, "al7an_records.json");
  const database = path.join(root, "database.json");
  const outDir = path.join(root, "out");
  writeJson(records, [{ Title: "عنوان سليم", URL: "https://example.test/a.php", Details: [["نص"], [], []] }]);
  writeJson(database, [{ type: "table", name: "Al7an", data: [{
    La7nTitle: "عنوان سليم", toPublish: "1", la7nCard: "{broken", la7nTa2amol: "",
  }] }]);
  assert.throws(() => runGenerator(["--metadata", records, "--database", database, "--outDir", outDir]), /invalid JSON.*la7nCard/i);

  writeJson(database, [{ type: "table", name: "Al7an", data: [
    { La7nTitle: "عنوان سليم", toPublish: "1", la7nCard: "{}", la7nTa2amol: "" },
    { La7nTitle: "عنوان سليم", toPublish: "1", la7nCard: "{}", la7nTa2amol: "" },
  ] }]);
  assert.throws(() => runGenerator(["--metadata", records, "--database", database, "--outDir", outDir]), /duplicate/i);

  writeJson(database, [{ type: "table", name: "Al7an", data: [{
    La7nTitle: "عنوان آخر", toPublish: "1", la7nCard: "{}", la7nTa2amol: "",
  }] }]);
  assert.throws(() => runGenerator(["--metadata", records, "--database", database, "--outDir", outDir]), /unmatched/i);

  writeJson(records, [{ Title: "Ù„Ø­Ù†", URL: "https://example.test/a.php", Details: [["نص"], [], []] }]);
  assert.throws(() => runGenerator(["--metadata", records, "--database", database, "--outDir", outDir]), /mojibake/i);
});
