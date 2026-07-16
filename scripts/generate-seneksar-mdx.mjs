#!/usr/bin/env node

import fs from "node:fs";
import path from "node:path";
import { fileURLToPath } from "node:url";
import { parseInsertStatements } from "./lib/sql-dump.mjs";

const repoRoot = path.resolve(path.dirname(fileURLToPath(import.meta.url)), "..");
const DEFAULTS = {
  metadata: path.join(repoRoot, "madraset-elshamamsa.com", "php", "algolia", "seneksar_records.json"),
  sql: path.join(repoRoot, "2169291_shamamsa.sql"),
  outDir: "C:/Users/Yoga/OneDrive/Desktop/madraset-elshamamsa-content/content/blog/seneksar",
  metadataOut: path.join(repoRoot, "scripts", "rag", "seneksar-records.json"),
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

function recordId(url) {
  const id = Number(new URL(url).searchParams.get("q"));
  if (!Number.isInteger(id) || id < 1) throw new Error(`Invalid Seneksar URL: ${url}`);
  return id;
}

function safeSaints(value, id) {
  const parsed = JSON.parse(String(value || "{}"));
  if (!Array.isArray(parsed.Saints)) throw new Error(`Seneksar row ${id} has invalid Qedisin JSON`);
  return parsed.Saints;
}

export function generateSeneksarMdx(options = {}) {
  const args = { ...DEFAULTS, ...options };
  const records = JSON.parse(fs.readFileSync(args.metadata, "utf8").replace(/^\uFEFF/, ""));
  const rows = parseInsertStatements(fs.readFileSync(args.sql, "utf8"), "Seneksar");
  const rowsById = new Map(rows.map((row) => [Number(row.ID), row]));
  fs.mkdirSync(args.outDir, { recursive: true });
  fs.mkdirSync(path.dirname(args.metadataOut), { recursive: true });
  const enrichedRecords = [];

  for (const record of records) {
    const id = recordId(record.URL);
    const row = rowsById.get(id);
    if (!row) throw new Error(`Missing Seneksar row ${id}`);
    const saints = safeSaints(row.Qedisin, id);
    const dateKey = String(row.DateMilady).slice(5);
    const titles = saints.map((saint) => String(saint.Title || "").trim()).filter(Boolean);
    const lines = [
      "---",
      `title: ${JSON.stringify(row.DateEbty)}`,
      `slug: ${JSON.stringify(`day-${id}`)}`,
      `library: ${JSON.stringify(record.Library || "السنكسار")}`,
      "source_library: seneksar",
      "semanticDomain: saints",
      "contentType: seneksar",
      `sourceUrl: ${JSON.stringify(record.URL)}`,
      `copticDate: ${JSON.stringify(row.DateEbty)}`,
      `gregorianDateKey: ${JSON.stringify(dateKey)}`,
      `saints: ${JSON.stringify(titles)}`,
      `summary: ${JSON.stringify(titles.join(" - "))}`,
      `keywords: ${JSON.stringify([`seneksar-date:${dateKey}`, ...titles])}`,
      "facets: [saints]",
      "---",
      "",
      `# ${row.DateEbty}`,
      "",
      `التاريخ الميلادي الثابت: ${dateKey}`,
      "",
      "## تذكارات اليوم",
      "",
      ...titles.map((title) => `- ${title}`),
      "",
    ];
    for (const saint of saints) {
      const title = String(saint.Title || "").trim();
      if (!title) continue;
      lines.push(`## ${title}`, "");
      for (const paragraph of Array.isArray(saint.Text) ? saint.Text : []) {
        const text = String(paragraph || "").replace(/<[^>]+>/g, " ").replace(/\s+/g, " ").trim();
        if (text) lines.push(text, "");
      }
      if (saint.PictureURL) lines.push(`![${title}](${saint.PictureURL})`, "");
    }
    fs.writeFileSync(path.join(args.outDir, `day-${id}.mdx`), lines.join("\n"), "utf8");
    enrichedRecords.push({
      ...record,
      Title: row.DateEbty,
      Summary: titles.join(" - "),
      Keywords: [`seneksar-date:${dateKey}`, ...titles],
    });
  }
  fs.writeFileSync(args.metadataOut, JSON.stringify(enrichedRecords, null, 2) + "\n", "utf8");
  return { count: enrichedRecords.length, outDir: args.outDir, metadataOut: args.metadataOut };
}

function main() {
  const result = generateSeneksarMdx(parseArgs(process.argv.slice(2)));
  console.log(`Generated ${result.count} Seneksar MDX files in ${result.outDir}`);
}

if (process.argv[1] && path.resolve(process.argv[1]) === fileURLToPath(import.meta.url)) {
  try {
    main();
  } catch (error) {
    console.error(error instanceof Error ? error.message : String(error));
    process.exitCode = 1;
  }
}