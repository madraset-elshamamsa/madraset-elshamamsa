#!/usr/bin/env node

import fs from "node:fs";
import path from "node:path";
import { fileURLToPath } from "node:url";
import { parseInsertStatements } from "./lib/sql-dump.mjs";

const repoRoot = path.resolve(path.dirname(fileURLToPath(import.meta.url)), "..");
const DEFAULTS = {
  metadata: path.join(repoRoot, "madraset-elshamamsa.com", "php", "algolia", "quotes_records.json"),
  sql: path.join(repoRoot, "2169291_shamamsa.sql"),
  outDir: "C:/Users/Yoga/OneDrive/Desktop/madraset-elshamamsa-content/content/blog/aqwal",
};

function parseArgs(argv) {
  const args = { ...DEFAULTS };
  for (let index = 0; index < argv.length; index += 1) {
    const key = argv[index].replace(/^--/, "");
    const value = argv[index + 1];
    if (!(key in args) || !value) throw new Error(`Invalid option: ${argv[index]}`);
    args[key] = value;
    index += 1;
  }
  return args;
}

function arrayValue(value) {
  if (Array.isArray(value)) return value.flatMap(arrayValue).filter(Boolean);
  if (value == null || value === "") return [];
  return [String(value).trim()].filter(Boolean);
}

function slugFromUrl(url) {
  return path.basename(new URL(url).pathname, ".php");
}

function frontmatterValue(value) {
  return JSON.stringify(value);
}

function cleanText(value) {
  return String(value ?? "")
    .replace(/<br\s*\/?>/gi, "\n")
    .replace(/<[^>]+>/g, " ")
    .replace(/[ \t]+/g, " ")
    .replace(/\n{3,}/g, "\n\n")
    .trim();
}
export function generateAqwalMdx(options = {}) {
  const args = { ...DEFAULTS, ...options };
  const records = JSON.parse(fs.readFileSync(args.metadata, "utf8").replace(/^\uFEFF/, ""));
  if (!Array.isArray(records)) throw new Error("Aqwal metadata must be an array");
  const rows = parseInsertStatements(fs.readFileSync(args.sql, "utf8"), "AqwalAba2")
    .filter((row) => Number(row.toPublish) === 1);
  const rowsByUrl = new Map(rows.map((row) => [row.URL, row]));
  fs.mkdirSync(args.outDir, { recursive: true });

  for (const record of records) {
    const slug = slugFromUrl(record.URL);
    const author = String(record.Title ?? "").trim();
    const quote = String(record.Summary ?? "").trim();
    if (!author || !quote) throw new Error(`Aqwal record ${slug} is missing author or quote text`);
    const row = rowsByUrl.get(record.URL);
    if (!row) throw new Error("No published AqwalAba2 row for " + slug);
    const occasion = cleanText(row.Monasba);
    const reflection = cleanText(row.Ta2amol);
    const prayer = cleanText(row.Sala);
    const categories = arrayValue(record.Category);
    const keywords = arrayValue(record.Keywords);
    const lines = [
      "---",
      `title: ${frontmatterValue(author)}`,
      `slug: ${frontmatterValue(slug)}`,
      `library: ${frontmatterValue(record.Library || "أقوال آباء")}`,
      "source_library: aqwal",
      "semanticDomain: ta3lim",
      "contentType: quote",
      `sourceUrl: ${frontmatterValue(record.URL)}`,
      `category: ${frontmatterValue(categories)}`,
      `authors: ${frontmatterValue([author])}`,
      `summary: ${frontmatterValue(quote)}`,
      `keywords: ${frontmatterValue(keywords)}`,
      `occasion: ${frontmatterValue(occasion)}`,
      "facets: [fathers]",
      "---",
      "",
      `# ${author}`,
      "",
      "## القول",
      "",
      `> ${quote}`,
      "",
      ...(occasion ? ["## المناسبة", "", occasion, ""] : []),
      ...(reflection ? ["## التأمل", "", reflection, ""] : []),
      ...(prayer ? ["## الصلاة", "", prayer, ""] : []),
    ];
    fs.writeFileSync(path.join(args.outDir, `${slug}.mdx`), lines.join("\n"), "utf8");
  }
  return { count: records.length, outDir: args.outDir };
}

async function main() {
  const result = generateAqwalMdx(parseArgs(process.argv.slice(2)));
  console.log(`Generated ${result.count} Aqwal MDX files in ${result.outDir}`);
}

if (process.argv[1] && path.resolve(process.argv[1]) === fileURLToPath(import.meta.url)) {
  main().catch((error) => {
    console.error(error instanceof Error ? error.message : String(error));
    process.exitCode = 1;
  });
}