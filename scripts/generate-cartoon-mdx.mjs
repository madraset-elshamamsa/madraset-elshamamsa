#!/usr/bin/env node

import fs from "node:fs";
import path from "node:path";
import { fileURLToPath } from "node:url";
import { parseInsertStatements } from "./lib/sql-dump.mjs";

const repoRoot = path.resolve(path.dirname(fileURLToPath(import.meta.url)), "..");
const DEFAULTS = {
  metadata: path.join(repoRoot, "madraset-elshamamsa.com", "php", "algolia", "cartoon_records.json"),
  sql: path.join(repoRoot, "2169291_shamamsa.sql"),
  contentDir: path.join(repoRoot, "cdn", "content", "articles", "Cartoon"),
  outDir: "C:/Users/Yoga/OneDrive/Desktop/madraset-elshamamsa-content/content/blog/cartoon",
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

function safeJson(value, fallback = {}) {
  try {
    const parsed = value ? JSON.parse(String(value)) : fallback;
    return parsed && typeof parsed === "object" ? parsed : fallback;
  } catch {
    return fallback;
  }
}

function cleanHtml(html) {
  let value = String(html ?? "")
    .replace(/<script[\s\S]*?<\/script>/gi, " ")
    .replace(/<style[\s\S]*?<\/style>/gi, " ");
  for (let level = 6; level >= 1; level -= 1) {
    value = value.replace(new RegExp(`<h${level}[^>]*>([\\s\\S]*?)<\\/h${level}>`, "gi"), (_, text) =>
      `\n${"#".repeat(Math.min(level + 1, 6))} ${text}\n`);
  }
  return value
    .replace(/<li[^>]*>/gi, "\n- ")
    .replace(/<br\s*\/?>/gi, "\n")
    .replace(/<\/(p|div|li|ul|ol|section)>/gi, "\n")
    .replace(/<[^>]+>/g, " ")
    .replace(/&nbsp;/gi, " ")
    .replace(/&amp;/gi, "&")
    .split(/\r?\n/)
    .map((line) => line.replace(/[ \t]+/g, " ").trim())
    .filter(Boolean)
    .join("\n\n");
}

function labeledSection(title, values) {
  const items = arrayValue(values).filter(Boolean);
  return items.length ? [`## ${title}`, "", ...items.map((item) => String(item)), ""] : [];
}

export async function generateCartoonMdx(options = {}) {
  const args = { ...DEFAULTS, ...options };
  const records = JSON.parse(fs.readFileSync(args.metadata, "utf8").replace(/^\uFEFF/, ""));
  const rows = parseInsertStatements(fs.readFileSync(args.sql, "utf8"), "BibleCartoon")
    .filter((row) => Number(row.toPublish) === 1);
  const rowsBySlug = new Map(rows.map((row) => [slugFromUrl(row.URL), row]));
  fs.mkdirSync(args.outDir, { recursive: true });

  for (const record of records) {
    const slug = slugFromUrl(record.URL);
    const row = rowsBySlug.get(slug);
    if (!row) throw new Error(`No published BibleCartoon row for ${slug}`);
    const bodyPath = path.join(args.contentDir, String(row.bodyReference ?? ""));
    if (!row.bodyReference || !fs.existsSync(bodyPath)) {
      throw new Error(`Missing durable Cartoon body for ${slug}: ${row.bodyReference ?? ""}`);
    }
    const body = cleanHtml(fs.readFileSync(bodyPath, "utf8"));
    const bible = safeJson(row.BibleText);
    const lesson = safeJson(row.cartoonDars);
    const background = safeJson(row.cartoonBackground);
    const title = String(record.Title ?? slug);
    const lines = [
      "---",
      `title: ${JSON.stringify(title)}`,
      `slug: ${JSON.stringify(slug)}`,
      `library: ${JSON.stringify(record.Library || "كارتون الكتاب المقدس")}`,
      "source_library: cartoon",
      "semanticDomain: bible",
      "contentType: cartoon",
      `sourceUrl: ${JSON.stringify(record.URL)}`,
      `category: ${JSON.stringify(arrayValue(record.Category))}`,
      `summary: ${JSON.stringify(record.Summary || "")}`,
      `keywords: ${JSON.stringify(arrayValue(record.Keywords))}`,
      `imageUrl: ${JSON.stringify(record.ImageURL || "")}`,
      `videoUrl: ${JSON.stringify(row.VideoURL || "")}`,
      `bibleReference: ${JSON.stringify(row.Shahed || bible.Shahed || "")}`,
      "facets: [bible, cartoon]",
      "---",
      "",
      `# ${title}`,
      "",
      ...labeledSection("الملخص", [record.Summary, body]),
      ...labeledSection("من الكتاب المقدس", [bible.Shahed, ...(arrayValue(bible.Verses))]),
      ...labeledSection("الشخصيات", background.Sha5seyat),
      ...labeledSection("الزمان والمكان", [background.Zaman, background.Makan]),
      ...labeledSection("نتعلم ونصلي", [lesson.Aya, lesson.Dars, lesson.Sala]),
      ...labeledSection("الفيديو", row.VideoURL),
    ];
    fs.writeFileSync(path.join(args.outDir, `${slug}.mdx`), lines.join("\n"), "utf8");
  }
  return { count: records.length, outDir: args.outDir };
}

async function main() {
  const result = await generateCartoonMdx(parseArgs(process.argv.slice(2)));
  console.log(`Generated ${result.count} Cartoon MDX files in ${result.outDir}`);
}

if (process.argv[1] && path.resolve(process.argv[1]) === fileURLToPath(import.meta.url)) {
  main().catch((error) => {
    console.error(error instanceof Error ? error.message : String(error));
    process.exitCode = 1;
  });
}