import assert from "node:assert/strict";
import fs from "node:fs";
import os from "node:os";
import path from "node:path";
import test from "node:test";
import { fileURLToPath, pathToFileURL } from "node:url";

const repoRoot = path.resolve(path.dirname(fileURLToPath(import.meta.url)), "..");
const scriptPath = path.join(repoRoot, "scripts", "upload-algolia-records.mjs");

test("uploads records as Algolia batch addObject actions only when execute is enabled", async () => {
  const root = fs.mkdtempSync(path.join(os.tmpdir(), "algolia-upload-"));
  const input = path.join(root, "records.json");
  fs.writeFileSync(input, JSON.stringify([{ objectID: "quote-1", Title: "Quote" }]), "utf8");
  const calls = [];
  const { uploadAlgoliaRecords } = await import(pathToFileURL(scriptPath).href);
  const result = await uploadAlgoliaRecords({
    input,
    appId: "APP",
    apiKey: "secret",
    indexName: "site",
    execute: true,
    fetchImpl: async (url, init) => {
      calls.push({ url, init });
      return new Response(JSON.stringify({ taskID: 42 }), { status: 200 });
    },
  });
  assert.equal(result.count, 1);
  assert.equal(calls[0].url, "https://APP.algolia.net/1/indexes/site/batch");
  assert.deepEqual(JSON.parse(calls[0].init.body), {
    requests: [{ action: "addObject", body: { objectID: "quote-1", Title: "Quote" } }],
  });
});