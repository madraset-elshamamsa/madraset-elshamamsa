import assert from "node:assert/strict";
import fs from "node:fs";
import os from "node:os";
import path from "node:path";
import test from "node:test";
import { fileURLToPath, pathToFileURL } from "node:url";

const repoRoot = path.resolve(path.dirname(fileURLToPath(import.meta.url)), "..");
const scriptPath = path.join(repoRoot, "scripts", "generate-seneksar-mdx.mjs");

test("generates a dated Seneksar document with source-backed saint sections", async () => {
  const root = fs.mkdtempSync(path.join(os.tmpdir(), "seneksar-mdx-"));
  const metadata = path.join(root, "records.json");
  const sql = path.join(root, "dump.sql");
  const outDir = path.join(root, "out");
  const metadataOut = path.join(root, "seneksar-records.json");
  fs.writeFileSync(metadata, JSON.stringify([{
    URL: "https://example.test/Seneksar.php?q=1",
    Title: "23 Kiahk",
    Library: "Seneksar",
    Summary: "Saint David"
  }]), "utf8");
  const saints = JSON.stringify({ Saints: [{ Title: "Saint David", PictureURL: "", Text: ["Biography paragraph", "Amen"] }] }).replaceAll("'", "\\'");
  fs.writeFileSync(sql, `INSERT INTO \`Seneksar\` (\`ID\`,\`DateMilady\`,\`DateEbty\`,\`Qedisin\`) VALUES (1,'2019-01-01','23 Kiahk','${saints}');`, "utf8");

  const { generateSeneksarMdx } = await import(pathToFileURL(scriptPath).href);
  const result = generateSeneksarMdx({ metadata, sql, outDir, metadataOut });
  assert.equal(result.count, 1);
  const body = fs.readFileSync(path.join(outDir, "day-1.mdx"), "utf8");
  assert.match(body, /source_library: seneksar/);
  assert.match(body, /## Saint David/);
  assert.match(body, /Biography paragraph/);
  const [record] = JSON.parse(fs.readFileSync(metadataOut, "utf8"));
  assert.ok(record.Keywords.includes("seneksar-date:01-01"));
});
