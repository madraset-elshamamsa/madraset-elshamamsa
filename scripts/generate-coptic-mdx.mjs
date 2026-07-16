#!/usr/bin/env node

import fs from "node:fs";
import path from "node:path";
import { fileURLToPath } from "node:url";
import { parseInsertStatements } from "./lib/sql-dump.mjs";

const repoRoot = path.resolve(path.dirname(fileURLToPath(import.meta.url)), "..");
const DEFAULTS = {
  metadata: path.join(repoRoot, "madraset-elshamamsa.com", "php", "algolia", "coptic_records.json"),
  sql: path.join(repoRoot, "2169291_shamamsa.sql"),
  contentDir: path.join(repoRoot, "cdn", "content", "articles", "Coptic"),
  outDir: "C:/Users/Yoga/OneDrive/Desktop/madraset-elshamamsa-content/content/blog/coptic",
  assetBaseUrl: "https://assets.madraset-elshamamsa.com/content/articles/Coptic",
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

function slugFromUrl(url) {
  return path.basename(new URL(url).pathname, ".php");
}

function arrayValue(value) {
  if (Array.isArray(value)) return value.flatMap(arrayValue).filter(Boolean);
  if (value == null || value === "") return [];
  return [String(value).trim()].filter(Boolean);
}

function decodeEntities(value) {
  const named = { amp: "&", apos: "'", gt: ">", lt: "<", nbsp: " ", quot: '"' };
  return value.replace(/&([A-Za-z]+|#[0-9]+|#x[0-9A-Fa-f]+);/g, (_, entity) => {
    if (entity.startsWith("#x")) return String.fromCodePoint(Number.parseInt(entity.slice(2), 16));
    if (entity.startsWith("#")) return String.fromCodePoint(Number.parseInt(entity.slice(1), 10));
    return named[entity] ?? `&${entity};`;
  });
}

function htmlToMarkdown(html) {
  let value = String(html ?? "")
    .replace(/<script[\s\S]*?<\/script>/gi, " ")
    .replace(/<style[\s\S]*?<\/style>/gi, " ");
  for (let level = 6; level >= 1; level -= 1) {
    value = value.replace(new RegExp(`<h${level}[^>]*>([\\s\\S]*?)<\\/h${level}>`, "gi"), (_, text) =>
      `\n${"#".repeat(level + 1)} ${text}\n`);
  }
  value = value
    .replace(/<li[^>]*>/gi, "\n- ")
    .replace(/<br\s*\/?>/gi, "\n")
    .replace(/<\/(p|div|li|ul|ol|section|table|tr)>/gi, "\n")
    .replace(/<[^>]+>/g, " ");
  return decodeEntities(value)
    .split(/\r?\n/)
    .map((line) => line.replace(/[ \t]+/g, " ").trim())
    .filter(Boolean)
    .join("\n\n");
}

async function readBody(row, args) {
  const reference = String(row.DarsBodyHTML ?? "").trim();
  if (!reference) throw new Error(`Coptic lesson ${row.URL} is missing DarsBodyHTML`);
  const localPath = path.join(args.contentDir, reference);
  if (fs.existsSync(localPath)) return fs.readFileSync(localPath, "utf8");
  const response = await args.fetchImpl(`${args.assetBaseUrl}/${encodeURI(reference)}`);
  if (!response.ok) throw new Error(`Could not fetch Coptic body ${reference}: HTTP ${response.status}`);
  const body = await response.text();
  fs.mkdirSync(path.dirname(localPath), { recursive: true });
  fs.writeFileSync(localPath, body, "utf8");
  return body;
}

export async function generateCopticMdx(options = {}) {
  const args = { ...DEFAULTS, fetchImpl: globalThis.fetch, ...options };
  const records = JSON.parse(fs.readFileSync(args.metadata, "utf8").replace(/^\uFEFF/, ""));
  const rows = parseInsertStatements(fs.readFileSync(args.sql, "utf8"), "CopticLessons")
    .filter((row) => Number(row.toPublish) === 1);
  const rowsBySlug = new Map(rows.map((row) => [slugFromUrl(row.URL), row]));
  fs.mkdirSync(args.outDir, { recursive: true });

  for (const record of records) {
    const slug = slugFromUrl(record.URL);
    const row = rowsBySlug.get(slug);
    if (!row) throw new Error(`No published CopticLessons row for ${slug}`);
    const markdown = htmlToMarkdown(await readBody(row, args));
    if (!markdown) throw new Error(`Coptic lesson ${slug} produced an empty body`);
    const title = String(record.Title ?? slug);
    const lines = [
      "---",
      `title: ${JSON.stringify(title)}`,
      `slug: ${JSON.stringify(slug)}`,
      `library: ${JSON.stringify(record.Library || "قبطي")}`,
      "source_library: coptic",
      "semanticDomain: coptic",
      "contentType: lesson",
      `sourceUrl: ${JSON.stringify(record.URL)}`,
      `category: ${JSON.stringify(arrayValue(record.Category))}`,
      `summary: ${JSON.stringify(record.Summary || "")}`,
      `keywords: ${JSON.stringify(arrayValue(record.Keywords))}`,
      `difficulty: ${JSON.stringify(row.DifficultyLevel || "")}`,
      "facets: [coptic]",
      "---",
      "",
      `# ${title}`,
      "",
      markdown,
      "",
    ];
    fs.writeFileSync(path.join(args.outDir, `${slug}.mdx`), lines.join("\n"), "utf8");
  }
  return { count: records.length, outDir: args.outDir };
}

async function main() {
  const result = await generateCopticMdx(parseArgs(process.argv.slice(2)));
  console.log(`Generated ${result.count} Coptic MDX files in ${result.outDir}`);
}

if (process.argv[1] && path.resolve(process.argv[1]) === fileURLToPath(import.meta.url)) {
  main().catch((error) => {
    console.error(error instanceof Error ? error.message : String(error));
    process.exitCode = 1;
  });
}