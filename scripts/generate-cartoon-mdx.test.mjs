import assert from "node:assert/strict";
import fs from "node:fs";
import os from "node:os";
import path from "node:path";
import test from "node:test";
import { fileURLToPath, pathToFileURL } from "node:url";

const repoRoot = path.resolve(path.dirname(fileURLToPath(import.meta.url)), "..");
const scriptPath = path.join(repoRoot, "scripts", "generate-cartoon-mdx.mjs");

test("generates source-backed cartoon summaries without inventing a transcript", async () => {
  const root = fs.mkdtempSync(path.join(os.tmpdir(), "cartoon-mdx-"));
  const metadata = path.join(root, "records.json");
  const sql = path.join(root, "dump.sql");
  const contentDir = path.join(root, "content");
  const outDir = path.join(root, "out");
  fs.mkdirSync(contentDir);
  fs.writeFileSync(metadata, JSON.stringify([{
    URL: "https://example.test/articles/Cartoon/Samaritan.php",
    Title: "Good Samaritan",
    Library: "Bible Cartoon",
    Category: "Luke 10",
    Summary: "A cartoon summary of the parable",
    Keywords: ["mercy"]
  }]), "utf8");
  fs.writeFileSync(sql, "INSERT INTO `BibleCartoon` (`URL`,`bodyReference`,`BibleText`,`cartoonDars`,`cartoonBackground`,`VideoURL`,`toPublish`) VALUES ('https://example.test/articles/Cartoon/Samaritan.php','samaritan.html','null','{\"Aya\":\"\",\"Sala\":\"Help me love\",\"Dars\":\"Show mercy\"}','{\"Zaman\":\"\",\"Makan\":\"road\",\"Sha5seyat\":[\"Samaritan\"]}','video-url',1);", "utf8");
  fs.writeFileSync(path.join(contentDir, "samaritan.html"), "<h2>Summary</h2><p>A man helped the wounded traveler.</p>", "utf8");

  const { generateCartoonMdx } = await import(pathToFileURL(scriptPath).href);
  const result = await generateCartoonMdx({ metadata, sql, contentDir, outDir });
  assert.equal(result.count, 1);
  const body = fs.readFileSync(path.join(outDir, "Samaritan.mdx"), "utf8");
  assert.match(body, /source_library: cartoon/);
  assert.match(body, /A man helped/);
  assert.match(body, /Show mercy/);
  assert.match(body, /video-url/);
  assert.doesNotMatch(body, /transcript/i);
});