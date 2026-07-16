#!/usr/bin/env node

import assert from "node:assert/strict";
import fs from "node:fs";
import os from "node:os";
import path from "node:path";
import test from "node:test";
import { fileURLToPath, pathToFileURL } from "node:url";

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const repoRoot = path.resolve(__dirname, "..");
const scriptPath = path.join(repoRoot, "scripts", "prepare-vectorize-embeddings.mjs");

test("writes Vectorize NDJSON with chunk_id ids and search_text embeddings", async () => {
  const fixtureRoot = fs.mkdtempSync(path.join(os.tmpdir(), "assistant-vectorize-"));
  const lookupPath = path.join(fixtureRoot, "wa3zat.json");
  const outPath = path.join(fixtureRoot, "wa3zat-embeddings.ndjson");
  const requests = [];

  fs.writeFileSync(
    lookupPath,
    JSON.stringify(
      {
        "wa3zat:Alpha:0": {
          doc_id: "wa3zat:Alpha",
          chunk_id: "wa3zat:Alpha:0",
          url: "https://madraset-elshamamsa.com/articles/wa3zat/Alpha.php",
          title: "الأول",
          library: "وعظات",
          content_type: "article",
          section: "مقدمة",
          language: "ar",
          source_ref: "Alpha.md",
          text: "هذا هو النص الأصلي ولا يجب إرساله للتضمين.",
          search_text: "النص normalized الاول",
        },
        "wa3zat:Beta:0": {
          doc_id: "wa3zat:Beta",
          chunk_id: "wa3zat:Beta:0",
          url: "https://madraset-elshamamsa.com/articles/wa3zat/Beta.php",
          title: "الثاني",
          library: "وعظات",
          content_type: "article",
          section: "المحتوى",
          language: "ar",
          source_ref: "Beta.md",
          text: "نص أصلي ثان.",
          search_text: "النص normalized الثاني",
        },
      },
      null,
      2,
    ),
    "utf8",
  );

  const { prepareVectorizeEmbeddings } = await import(pathToFileURL(scriptPath).href);
  const result = await prepareVectorizeEmbeddings({
    input: lookupPath,
    out: outPath,
    accountId: "account-id",
    apiToken: "token",
    model: "@cf/baai/bge-m3",
    batchSize: 2,
    fetchImpl: async (url, init) => {
      requests.push({
        url,
        body: JSON.parse(init.body),
      });
      return new Response(
        JSON.stringify({
          success: true,
          result: {
            data: [
              [0.1, 0.2, 0.3],
              [0.4, 0.5, 0.6],
            ],
          },
        }),
        { status: 200 },
      );
    },
  });

  assert.equal(result.chunks, 2);
  assert.equal(result.out, outPath);
  assert.equal(requests.length, 1);
  assert.deepEqual(requests[0].body, {
    text: ["النص normalized الاول", "النص normalized الثاني"],
  });

  const rows = fs.readFileSync(outPath, "utf8").trim().split("\n").map(JSON.parse);
  assert.equal(rows.length, 2);
  assert.equal(rows[0].id, "wa3zat:Alpha:0");
  assert.deepEqual(rows[0].values, [0.1, 0.2, 0.3]);
  assert.deepEqual(rows[0].metadata, {
    doc_id: "wa3zat:Alpha",
    content_type: "article",
    library: "وعظات",
    language: "ar",
    source_ref: "Alpha.md",
  });
  assert.equal(JSON.stringify(rows).includes("هذا هو النص الأصلي"), false);
});

test("retries transient Workers AI embedding timeouts", async () => {
  const fixtureRoot = fs.mkdtempSync(path.join(os.tmpdir(), "assistant-vectorize-retry-"));
  const lookupPath = path.join(fixtureRoot, "wa3zat.json");
  const outPath = path.join(fixtureRoot, "wa3zat-embeddings.ndjson");
  let attempts = 0;

  fs.writeFileSync(
    lookupPath,
    JSON.stringify(
      {
        "wa3zat:Retry:0": {
          doc_id: "wa3zat:Retry",
          chunk_id: "wa3zat:Retry:0",
          search_text: "كلام للبحث",
        },
      },
      null,
      2,
    ),
    "utf8",
  );

  const { prepareVectorizeEmbeddings } = await import(pathToFileURL(scriptPath).href);
  await prepareVectorizeEmbeddings({
    input: lookupPath,
    out: outPath,
    accountId: "account-id",
    apiToken: "token",
    model: "@cf/baai/bge-m3",
    batchSize: 1,
    maxRetries: 2,
    retryDelayMs: 1,
    fetchImpl: async () => {
      attempts += 1;
      if (attempts === 1) {
        return new Response(
          JSON.stringify({
            success: false,
            errors: [{ message: "Request timeout", code: 3046 }],
            result: {},
          }),
          { status: 408 },
        );
      }

      return new Response(
        JSON.stringify({
          success: true,
          result: {
            data: [[0.7, 0.8, 0.9]],
          },
        }),
        { status: 200 },
      );
    },
  });

  assert.equal(attempts, 2);
  const rows = fs.readFileSync(outPath, "utf8").trim().split("\n").map(JSON.parse);
  assert.deepEqual(rows[0].values, [0.7, 0.8, 0.9]);
});

test("writes semantic domain metadata for Vectorize filtering", async () => {
  const fixtureRoot = fs.mkdtempSync(path.join(os.tmpdir(), "assistant-vectorize-domain-"));
  const lookupPath = path.join(fixtureRoot, "domain.json");
  const outPath = path.join(fixtureRoot, "domain-embeddings.ndjson");

  fs.writeFileSync(
    lookupPath,
    JSON.stringify(
      {
        "bible:Genesis:0": {
          doc_id: "bible:Genesis",
          chunk_id: "bible:Genesis:0",
          search_text: "genesis creation covenant",
          content_type: "bible_summary",
          library: "Bible Summary",
          source_library: "bible-summary",
          language: "en",
          source_ref: "Genesis.md",
          semanticDomain: "bible",
          facets: ["bible", "book"],
        },
      },
      null,
      2,
    ),
    "utf8",
  );

  const { prepareVectorizeEmbeddings } = await import(pathToFileURL(scriptPath).href);
  await prepareVectorizeEmbeddings({
    input: lookupPath,
    out: outPath,
    accountId: "account-id",
    apiToken: "token",
    model: "@cf/baai/bge-m3",
    batchSize: 1,
    fetchImpl: async () =>
      new Response(
        JSON.stringify({
          success: true,
          result: {
            data: [[0.1, 0.2, 0.3]],
          },
        }),
        { status: 200 },
      ),
  });

  const [row] = fs.readFileSync(outPath, "utf8").trim().split("\n").map(JSON.parse);
  assert.equal(row.metadata.semanticDomain, "bible");
  assert.equal(row.metadata.source_library, "bible-summary");
  assert.equal(row.metadata.facets, "bible,book");
});
