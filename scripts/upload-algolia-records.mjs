#!/usr/bin/env node

import fs from "node:fs";
import path from "node:path";
import { fileURLToPath } from "node:url";

const repoRoot = path.resolve(path.dirname(fileURLToPath(import.meta.url)), "..");
const DEFAULTS = {
  input: path.join(repoRoot, "madraset-elshamamsa.com", "php", "algolia", "quotes_records.json"),
  appId: process.env.ALGOLIA_APP_ID || "",
  apiKey: process.env.ALGOLIA_ADMIN_API_KEY || "",
  indexName: process.env.ALGOLIA_INDEX_NAME || "shamamsaMEF",
  execute: false,
};

function parseArgs(argv) {
  const args = { ...DEFAULTS };
  for (let index = 0; index < argv.length; index += 1) {
    const key = argv[index].replace(/^--/, "");
    const value = argv[index + 1];
    if (!(key in args) || !value) throw new Error(`Invalid option: ${argv[index]}`);
    args[key] = key === "execute" ? value === "true" : value;
    index += 1;
  }
  return args;
}

export async function uploadAlgoliaRecords(options = {}) {
  const args = { ...DEFAULTS, fetchImpl: globalThis.fetch, ...options };
  const records = JSON.parse(fs.readFileSync(args.input, "utf8").replace(/^\uFEFF/, ""));
  if (!Array.isArray(records) || records.some((record) => !record?.objectID)) {
    throw new Error("Algolia input must be an array of records with objectID");
  }
  if (!args.execute) return { count: records.length, executed: false };
  if (!args.appId || !args.apiKey || !args.indexName) {
    throw new Error("ALGOLIA_APP_ID, ALGOLIA_ADMIN_API_KEY, and ALGOLIA_INDEX_NAME are required");
  }
  const response = await args.fetchImpl(
    `https://${args.appId}.algolia.net/1/indexes/${encodeURIComponent(args.indexName)}/batch`,
    {
      method: "POST",
      headers: {
        "content-type": "application/json",
        "x-algolia-application-id": args.appId,
        "x-algolia-api-key": args.apiKey,
      },
      body: JSON.stringify({
        requests: records.map((record) => ({ action: "addObject", body: record })),
      }),
    },
  );
  if (!response.ok) throw new Error(`Algolia upload failed: HTTP ${response.status} ${await response.text()}`);
  return { count: records.length, executed: true, response: await response.json() };
}

async function main() {
  const result = await uploadAlgoliaRecords(parseArgs(process.argv.slice(2)));
  console.log(result.executed
    ? `Uploaded ${result.count} records to Algolia`
    : `Dry run: validated ${result.count} Algolia records`);
}

if (process.argv[1] && path.resolve(process.argv[1]) === fileURLToPath(import.meta.url)) {
  main().catch((error) => {
    console.error(error instanceof Error ? error.message : String(error));
    process.exitCode = 1;
  });
}