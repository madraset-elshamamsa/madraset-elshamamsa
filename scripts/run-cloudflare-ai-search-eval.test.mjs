#!/usr/bin/env node

import assert from "node:assert/strict";
import fs from "node:fs";
import path from "node:path";
import test from "node:test";
import { fileURLToPath } from "node:url";

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const scriptPath = path.join(__dirname, "run-cloudflare-ai-search-eval.mjs");

test("Cloudflare AI Search eval script does not hardcode a live public endpoint", () => {
  const source = fs.readFileSync(scriptPath, "utf8");

  assert.equal(
    /https:\/\/[0-9a-f-]{36}\.search\.ai\.cloudflare\.com\/search/i.test(source),
    false,
  );
  assert.equal(source.includes("CLOUDFLARE_AI_SEARCH_ENDPOINT"), true);
});

test("Cloudflare AI Search eval script exposes retrieval diagnostics flags", () => {
  const source = fs.readFileSync(scriptPath, "utf8");

  assert.equal(source.includes('retrievalType: "hybrid"'), true);
  assert.equal(source.includes("VALID_RETRIEVAL_TYPES"), true);
  assert.equal(source.includes('retrieval_type: args.retrievalType'), true);
  assert.equal(source.includes("rawOut"), true);
  assert.equal(source.includes("writeRawResponses"), true);
});
