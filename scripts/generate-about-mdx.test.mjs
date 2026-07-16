import assert from "node:assert/strict";
import fs from "node:fs";
import os from "node:os";
import path from "node:path";
import test from "node:test";
import { fileURLToPath, pathToFileURL } from "node:url";

const repoRoot = path.resolve(path.dirname(fileURLToPath(import.meta.url)), "..");
const scriptPath = path.join(repoRoot, "scripts", "generate-about-mdx.mjs");

test("extracts allowlisted public page content without scripts, styles, or PHP chrome", async () => {
  const root = fs.mkdtempSync(path.join(os.tmpdir(), "about-mdx-"));
  const source = path.join(root, "Books.php");
  const outDir = path.join(root, "out");
  const metadataOut = path.join(root, "about-records.json");
  fs.writeFileSync(source, `<?php $pageDescription = "School books"; ?><style>.x{}</style><section><h2>Books</h2><a href="book.pdf">Level one</a></section><script>alert(1)</script>`, "utf8");

  const { generateAboutMdx } = await import(pathToFileURL(scriptPath).href);
  const result = generateAboutMdx({
    pages: [{ slug: "books", title: "Books and curricula", source, sourceUrl: "https://example.test/manhag/Books.php" }],
    outDir,
    metadataOut,
  });
  assert.equal(result.count, 1);
  const body = fs.readFileSync(path.join(outDir, "books.mdx"), "utf8");
  assert.match(body, /source_library: about/);
  assert.match(body, /School books/);
  assert.match(body, /## Books/);
  assert.doesNotMatch(body, /alert|\.x/);
  assert.equal(JSON.parse(fs.readFileSync(metadataOut, "utf8")).length, 1);
});