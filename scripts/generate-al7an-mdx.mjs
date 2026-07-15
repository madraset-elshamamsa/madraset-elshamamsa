#!/usr/bin/env node

import fs from "node:fs";
import path from "node:path";
import { fileURLToPath } from "node:url";

const repoRoot = path.resolve(path.dirname(fileURLToPath(import.meta.url)), "..");
const DEFAULTS = {
  metadata: path.join(repoRoot, "madraset-elshamamsa.com", "php", "algolia", "al7an_records.json"),
  database: path.join(repoRoot, "pdb1024_awardspace_net.json"),
  outDir: "C:/Users/Yoga/OneDrive/Desktop/madraset-elshamamsa-content/content/blog/al7an",
};

function argsFrom(argv) {
  const args = { ...DEFAULTS };
  for (let index = 0; index < argv.length; index += 2) {
    const key = argv[index]?.slice(2);
    if (!argv[index]?.startsWith("--") || !args[key] || !argv[index + 1]) throw new Error(`Invalid option: ${argv[index] ?? ""}`);
    args[key] = argv[index + 1];
  }
  return args;
}
function readJson(filePath) { return JSON.parse(fs.readFileSync(filePath, "utf8").replace(/^\uFEFF/, "")); }
function assertNoMojibake(value, context = "source") {
  if (typeof value === "string" && (/(?:Ø.|Ù.|Ã.)|�/.test(value))) throw new Error(`Mojibake in ${context}`);
  if (Array.isArray(value)) value.forEach((item, index) => assertNoMojibake(item, `${context}[${index}]`));
  else if (value && typeof value === "object") Object.entries(value).forEach(([key, item]) => assertNoMojibake(item, `${context}.${key}`));
}
function tableRows(database, name) {
  const table = Array.isArray(database) && database.find((entry) => entry?.type === "table" && entry.name === name);
  if (!table || !Array.isArray(table.data)) throw new Error(`Database export is missing ${name}`);
  return table.data;
}
function requiredJson(value, field, title) {
  if (typeof value !== "string") throw new Error(`Invalid JSON ${field} for ${title}`);
  try { return JSON.parse(value); } catch { throw new Error(`Invalid JSON ${field} for ${title}`); }
}
function slug(url) { return path.basename(new URL(url).pathname, ".php"); }
function clean(value) { return String(value ?? "").replace(/<br\s*\/?>/gi, "\n").replace(/<\/p\s*>/gi, "\n\n").replace(/<li\b[^>]*>/gi, "- ").replace(/<\/(?:li|ul|ol|h[1-6]|div|section|blockquote)\s*>/gi, "\n").replace(/<h[1-6]\b[^>]*>/gi, "\n").replace(/<[^>]+>/g, "").replace(/&nbsp;/gi, " ").replace(/&(?:amp|#38);/gi, "&").replace(/[ \t]+\n/g, "\n").replace(/\n{3,}/g, "\n\n").trim(); }
function values(value) { return (Array.isArray(value) ? value : [value]).map(clean).filter(Boolean); }
function yaml(key, value) { return value ? [`${key}: ${JSON.stringify(value)}`] : []; }
function yamlList(key, value) { const list = [...new Set(values(value))]; return list.length ? [`${key}:`, ...list.map((item) => `  - ${JSON.stringify(item)}`)] : []; }
function cardValue(card, key) { return card?.[key] == null ? "" : Array.isArray(card[key]) ? values(card[key]).join("؛ ") : clean(card[key]); }

function render(record, source) {
  const title = clean(record.Title);
  const recordSlug = slug(record.URL);
  const details = record.Details;
  if (!Array.isArray(details) || details.length !== 3 || !details.every(Array.isArray)) throw new Error(`Invalid Details for ${title}`);
  const card = requiredJson(source.la7nCard, "la7nCard", title);
  const frontmatter = [
    "---", ...yaml("title", title), ...yaml("slug", recordSlug), ...yaml("library", clean(record.Library || "مكتبة الألحان")),
    ...yaml("semanticDomain", "al7an"), ...yaml("contentType", "hymn"), ...yamlList("facets", ["al7an", "hymn"]), ...yaml("sourceUrl", record.URL),
    ...yamlList("category", record.Category), ...yamlList("authors", record.Authors), ...yaml("summary", clean(record.Summary)), ...yamlList("keywords", record.Keywords), ...yaml("imageUrl", record.ImageURL), "---",
  ];
  const body = [`# ${title}`];
  const arabic = values(details[0]); const transliteration = values(details[2]);
  if (arabic.length) body.push("## كلمات اللحن\n\n" + arabic.join("\n\n"));
  if (transliteration.length) body.push("## النطق العربي\n\n" + transliteration.join("\n\n"));
  const info = [
    ["اللغة", cardValue(card, "LoghetElLa7n")], ["متى يقال", cardValue(card, "Byet2alEmta")], ["من يرتله", cardValue(card, "MeenBey2olElLa7n")],
    ["المستوى", cardValue(card, "MostawaSo3obetElLa7n") || clean(source.DifficultyLevel)], ["تعليق الصعوبة", cardValue(card, "CommentOnMostawaSo3obetElLa7n")],
  ].filter(([, value]) => value);
  if (info.length) body.push("## معلومات اللحن\n\n" + info.map(([label, value]) => `- ${label}: ${value}`).join("\n"));
  const reflection = clean(source.la7nTa2amol);
  if (reflection) body.push("## تأمل\n\n" + reflection);
  return `${frontmatter.join("\n")}\n\n${body.join("\n\n")}\n`;
}

function main() {
  const args = argsFrom(process.argv.slice(2)); const records = readJson(args.metadata); const database = readJson(args.database);
  assertNoMojibake(records, "metadata"); assertNoMojibake(database, "database");
  if (!Array.isArray(records)) throw new Error("Metadata must be an array");
  const sources = tableRows(database, "Al7an").filter((row) => String(row.toPublish) === "1");
  const byTitle = new Map();
  for (const row of sources) { if (byTitle.has(row.La7nTitle)) throw new Error(`Duplicate Al7an title: ${row.La7nTitle}`); byTitle.set(row.La7nTitle, row); }
  const seen = new Set(); fs.mkdirSync(args.outDir, { recursive: true });
  for (const record of records) {
    if (!record?.Title || !record?.URL) throw new Error("Invalid metadata record");
    if (seen.has(record.Title)) throw new Error(`Duplicate metadata title: ${record.Title}`); seen.add(record.Title);
    const source = byTitle.get(record.Title); if (!source) throw new Error(`Unmatched published Al7an record: ${record.Title}`);
    fs.writeFileSync(path.join(args.outDir, `${slug(record.URL)}.mdx`), render(record, source), "utf8");
  }
  if (seen.size !== byTitle.size) throw new Error(`Count mismatch: ${seen.size} metadata records and ${byTitle.size} published Al7an rows`);
}
main();
