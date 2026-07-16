import assert from "node:assert/strict";
import fs from "node:fs";
import os from "node:os";
import path from "node:path";
import test from "node:test";
import { fileURLToPath, pathToFileURL } from "node:url";

const repoRoot = path.resolve(path.dirname(fileURLToPath(import.meta.url)), "..");
const scriptPath = path.join(repoRoot, "scripts", "generate-coptic-mdx.mjs");

test("joins Coptic metadata, SQL fields, and the durable lesson body", async () => {
  const root = fs.mkdtempSync(path.join(os.tmpdir(), "coptic-mdx-"));
  const metadata = path.join(root, "records.json");
  const sql = path.join(root, "dump.sql");
  const contentDir = path.join(root, "content");
  const outDir = path.join(root, "out");
  fs.mkdirSync(contentDir);
  fs.writeFileSync(metadata, JSON.stringify([{
    URL: "https://example.test/articles/Coptic/Alphabet.php",
    Title: "Coptic alphabet",
    Library: "Coptic",
    Category: ["Beginner"],
    Summary: "Learn the letters",
    Keywords: ["letters"]
  }]), "utf8");
  fs.writeFileSync(sql, "INSERT INTO `CopticLessons` (`URL`,`DarsHeadline`,`DarsBodyHTML`,`DifficultyLevel`,`toPublish`) VALUES ('https://example.test/articles/Coptic/Alphabet.php','Lesson headline','alphabet.html','Beginner',1);", "utf8");
  fs.writeFileSync(path.join(contentDir, "alphabet.html"), "<h2>Letters</h2><p>Alpha and beta.</p>", "utf8");

  const { generateCopticMdx } = await import(pathToFileURL(scriptPath).href);
  const result = await generateCopticMdx({ metadata, sql, contentDir, outDir });
  assert.equal(result.count, 1);
  const body = fs.readFileSync(path.join(outDir, "Alphabet.mdx"), "utf8");
  assert.match(body, /source_library: coptic/);
  assert.match(body, /semanticDomain: coptic/);
  assert.match(body, /## Letters/);
  assert.match(body, /Alpha and beta/);
});