import assert from "node:assert/strict";
import { execFileSync } from "node:child_process";
import fs from "node:fs";
import os from "node:os";
import path from "node:path";
import test from "node:test";
import { fileURLToPath } from "node:url";

const repoRoot = path.resolve(path.dirname(fileURLToPath(import.meta.url)), "..");

test("uses the Seneksar q parameter for stable document and chunk IDs", () => {
  const root = fs.mkdtempSync(path.join(os.tmpdir(), "rag-seneksar-"));
  const mdxDir = path.join(root, "mdx");
  const outDir = path.join(root, "out");
  const metadata = path.join(root, "metadata.json");
  fs.mkdirSync(mdxDir);
  fs.writeFileSync(metadata, JSON.stringify([{
    URL: "https://example.test/Seneksar.php?q=17",
    Title: "Coptic day",
    Library: "Seneksar",
    Summary: "Saint title",
    Keywords: ["seneksar-date:01-17"]
  }]), "utf8");
  fs.writeFileSync(path.join(mdxDir, "day-17.mdx"), "# Coptic day\n\n## Saint title\n\nA sufficiently long source-backed biography paragraph for chunking.", "utf8");

  execFileSync(process.execPath, [
    path.join(repoRoot, "scripts", "generate-rag-jsonl.mjs"),
    "--library", "seneksar",
    "--metadata", metadata,
    "--mdxDir", mdxDir,    "--outDir", outDir,
    "--minChars", "10"
  ], { cwd: repoRoot, stdio: "pipe" });

  const rows = JSON.parse(fs.readFileSync(path.join(outDir, "seneksar.json"), "utf8"));
  assert.equal(rows[0].chunk_id, "seneksar:day-17:0");
});