#!/usr/bin/env node

import fs from "node:fs";
import path from "node:path";
import { fileURLToPath } from "node:url";

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const repoRoot = path.resolve(__dirname, "..");

const DEFAULT_METADATA = path.join(
  repoRoot,
  "madraset-elshamamsa.com",
  "php",
  "algolia",
  "bible_records.json",
);
const DEFAULT_OUT_DIR = path.join(
  repoRoot,
  "scripts",
  "rag",
  "annotations",
  "bible-summary",
);

const args = parseArgs(process.argv.slice(2));
const records = JSON.parse(fs.readFileSync(args.metadata, "utf8"));
fs.mkdirSync(args.outDir, { recursive: true });

let created = 0;
let skipped = 0;

for (const record of records) {
  const slug = slugFromRecord(record);
  if (!slug) continue;

  const filePath = path.join(args.outDir, `${slug}.rag.json`);
  if (fs.existsSync(filePath)) {
    skipped += 1;
    continue;
  }

  const stub = {
    _schema: "rag-annotations-v1",
    _library: "bible-summary",
    _slug: slug,
    _title: record.Title || slug,
    _reviewStatus: "needs_review",
    _notes:
      "Human-editable retrieval annotations. Add only source-backed entities, events, places, aliases, symbols, themes, or enriched_terms.",
    sections: {},
  };
  fs.writeFileSync(filePath, `${JSON.stringify(stub, null, 2)}\n`, "utf8");
  created += 1;
}

console.log(`Annotation stubs created: ${created}`);
console.log(`Existing annotation files skipped: ${skipped}`);

function parseArgs(argv) {
  const parsed = {
    metadata: DEFAULT_METADATA,
    outDir: DEFAULT_OUT_DIR,
  };

  for (let i = 0; i < argv.length; i += 1) {
    const arg = argv[i];
    if (!arg.startsWith("--")) {
      throw new Error(`Unexpected argument: ${arg}`);
    }
    const key = arg.slice(2);
    const value = argv[i + 1];
    if (!value || value.startsWith("--")) {
      throw new Error(`Missing value for --${key}`);
    }
    if (key === "metadata" || key === "outDir") {
      parsed[key] = path.resolve(value);
    } else {
      throw new Error(`Unknown argument: --${key}`);
    }
    i += 1;
  }

  return parsed;
}

function slugFromRecord(record) {
  const url = typeof record.URL === "string" ? record.URL : "";
  const match = url.match(/\/([^/?#]+)\.php(?:[?#].*)?$/);
  return match?.[1] ?? "";
}
