#!/usr/bin/env node

import fs from "node:fs";
import path from "node:path";
import { fileURLToPath } from "node:url";

const __filename = fileURLToPath(import.meta.url);

const DEFAULTS = {
  input: path.join(
    path.dirname(__filename),
    "..",
    "analysis",
    "assistant-ingest",
    "chunk-lookup",
    "wa3zat.json",
  ),
  out: path.join(
    path.dirname(__filename),
    "..",
    "analysis",
    "assistant-ingest",
    "kv",
    "wa3zat-kv-bulk.json",
  ),
  lexicalKey: "lexical:domain",
};

const LEXICAL_FIELDS = [
  "doc_id",
  "chunk_id",
  "url",
  "title",
  "library",
  "content_type",
  "section",
  "language",
  "source_ref",
  "summary",
  "categories",
  "authors",
  "keywords",
  "semanticDomain",
  "facets",
];

function parseArgs(argv) {
  const args = { ...DEFAULTS };

  for (let i = 0; i < argv.length; i += 1) {
    const arg = argv[i];
    if (!arg.startsWith("--")) {
      throw new Error(`Unexpected argument: ${arg}`);
    }

    const key = arg.slice(2);
    const next = argv[i + 1];
    if (!next || next.startsWith("--")) {
      throw new Error(`Missing value for --${key}`);
    }

    if (!(key in args)) {
      throw new Error(`Unknown option: --${key}`);
    }

    args[key] = next;
    i += 1;
  }

  return args;
}

function readJson(filePath) {
  return JSON.parse(fs.readFileSync(filePath, "utf8").replace(/^\uFEFF/, ""));
}

function inputPaths(input) {
  return String(input)
    .split(",")
    .map((item) => item.trim())
    .filter(Boolean);
}

function ensureDir(dir) {
  fs.mkdirSync(dir, { recursive: true });
}

function requiredString(chunk, field, key) {
  const value = chunk[field];
  if (typeof value !== "string" || value.trim() === "") {
    throw new Error(`Chunk ${key} is missing required string field: ${field}`);
  }
  return value;
}

function validateChunk(key, chunk) {
  if (!chunk || typeof chunk !== "object" || Array.isArray(chunk)) {
    throw new Error(`Chunk ${key} must be an object`);
  }

  const chunkId = requiredString(chunk, "chunk_id", key);
  requiredString(chunk, "doc_id", key);
  requiredString(chunk, "url", key);
  requiredString(chunk, "title", key);
  requiredString(chunk, "text", key);
  requiredString(chunk, "search_text", key);

  if (chunkId !== key) {
    throw new Error(`Chunk key ${key} does not match chunk_id ${chunkId}`);
  }
}

function compactLexicalChunk(chunk) {
  const compact = {};
  for (const field of LEXICAL_FIELDS) {
    if (typeof chunk[field] === "string") {
      compact[field] = chunk[field];
    } else if (
      Array.isArray(chunk[field]) &&
      chunk[field].every((item) => typeof item === "string")
    ) {
      compact[field] = chunk[field];
    }
  }
  return compact;
}

function lexicalKeyForChunk(baseKey, chunk) {
  if (baseKey === "lexical:domain") {
    const domain = typeof chunk.semanticDomain === "string" ? chunk.semanticDomain : "ta3lim";
    return `${baseKey}:${domain}`;
  }
  return baseKey;
}

export function prepareKvBulk(options = {}) {
  const args = { ...DEFAULTS, ...options };
  const lookups = inputPaths(args.input).map((input) => {
    const lookup = readJson(input);
    if (!lookup || typeof lookup !== "object" || Array.isArray(lookup)) {
      throw new Error(`Expected lookup JSON object at ${input}`);
    }
    return lookup;
  });

  const entries = [];
  const lexicalByKey = new Map();
  const mergedLookup = Object.assign({}, ...lookups);
  const keys = Object.keys(mergedLookup).sort();

  for (const key of keys) {
    const chunk = mergedLookup[key];
    validateChunk(key, chunk);

    entries.push({
      key,
      value: JSON.stringify(chunk),
    });
    const lexicalKey = lexicalKeyForChunk(args.lexicalKey, chunk);
    const lexicalChunks = lexicalByKey.get(lexicalKey) ?? [];
    lexicalChunks.push(compactLexicalChunk(chunk));
    lexicalByKey.set(lexicalKey, lexicalChunks);
  }

  for (const [key, lexicalChunks] of [...lexicalByKey.entries()].sort(([a], [b]) => a.localeCompare(b))) {
    entries.push({
      key,
      value: JSON.stringify(lexicalChunks),
    });
  }

  ensureDir(path.dirname(args.out));
  fs.writeFileSync(args.out, `${JSON.stringify(entries, null, 2)}\n`, "utf8");

  return {
    chunks: keys.length,
    entries: entries.length,
    out: args.out,
    lexicalKey: args.lexicalKey,
  };
}

function main() {
  const result = prepareKvBulk(parseArgs(process.argv.slice(2)));
  console.log(`Prepared ${result.entries} KV entries for ${result.chunks} chunks`);
  console.log(`Lexical fallback key: ${result.lexicalKey}`);
  console.log(`Wrote ${result.out}`);
}

if (process.argv[1] && path.resolve(process.argv[1]) === __filename) {
  main();
}
