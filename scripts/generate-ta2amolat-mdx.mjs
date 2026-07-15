#!/usr/bin/env node

import fs from "node:fs";
import path from "node:path";
import { fileURLToPath } from "node:url";

const repoRoot = path.resolve(path.dirname(fileURLToPath(import.meta.url)), "..");
const DEFAULTS = { metadata: path.join(repoRoot, "madraset-elshamamsa.com", "php", "algolia", "ta2amolat_records.json"), database: path.join(repoRoot, "pdb1024_awardspace_net.json"), outDir: "C:/Users/Yoga/OneDrive/Desktop/madraset-elshamamsa-content/content/blog/ta2amolat" };
function argsFrom(argv) { const args = { ...DEFAULTS }; for (let index = 0; index < argv.length; index += 2) { const key = argv[index]?.slice(2); if (!argv[index]?.startsWith("--") || !args[key] || !argv[index + 1]) throw new Error(`Invalid option: ${argv[index] ?? ""}`); args[key] = argv[index + 1]; } return args; }
function readJson(filePath) { return JSON.parse(fs.readFileSync(filePath, "utf8").replace(/^\uFEFF/, "")); }
function assertNoMojibake(value, context = "source") { if (typeof value === "string" && /(?:Ø.|Ù.|Ã.)|�/.test(value)) throw new Error(`Mojibake in ${context}`); if (Array.isArray(value)) value.forEach((item, index) => assertNoMojibake(item, `${context}[${index}]`)); else if (value && typeof value === "object") Object.entries(value).forEach(([key, item]) => assertNoMojibake(item, `${context}.${key}`)); }
function tableRows(database, name) { const table = Array.isArray(database) && database.find((entry) => entry?.type === "table" && entry.name === name); if (!table || !Array.isArray(table.data)) throw new Error(`Database export is missing ${name}`); return table.data; }
function requiredJson(value, field, title) { if (typeof value !== "string") throw new Error(`Invalid JSON ${field} for ${title}`); try { return JSON.parse(value); } catch { throw new Error(`Invalid JSON ${field} for ${title}`); } }
function clean(value) { return String(value ?? "").replace(/<br\s*\/?>/gi, "\n").replace(/<\/p\s*>/gi, "\n\n").replace(/<li\b[^>]*>/gi, "- ").replace(/<\/(?:li|ul|ol|h[1-6]|div|section|blockquote)\s*>/gi, "\n").replace(/<h[1-6]\b[^>]*>/gi, "\n").replace(/<[^>]+>/g, "").replace(/&nbsp;/gi, " ").replace(/&(?:amp|#38);/gi, "&").replace(/[ \t]+\n/g, "\n").replace(/\n{3,}/g, "\n\n").trim(); }
function values(value) { return (Array.isArray(value) ? value : [value]).map(clean).filter(Boolean); }
function slug(url) { return path.basename(new URL(url).pathname, ".php"); }
function yaml(key, value) { return value ? [`${key}: ${JSON.stringify(value)}`] : []; }
function yamlList(key, value) { const list = [...new Set(values(value))]; return list.length ? [`${key}:`, ...list.map((item) => `  - ${JSON.stringify(item)}`)] : []; }
function bodyMarkdown(body) {
  const parts = []; const intro = clean(body?.Intro?.IntroText); if (intro) parts.push(intro);
  for (const section of Object.values(body ?? {}).flatMap((value) => Array.isArray(value) ? value : [])) {
    const title = clean(section?.Title); const quote = clean(section?.Text); const reflection = values(section?.Ta2amol);
    if (!title && !quote && !reflection.length) continue; if (title) parts.push(`## ${title}`); if (quote) parts.push(`> ${quote}`); if (reflection.length) parts.push(reflection.join("\n\n"));
  }
  const outro = clean(body?.Outro); if (outro) parts.push(outro); return parts.join("\n\n");
}
function render(record, source) {
  const title = clean(record.Title); const articleBody = requiredJson(source.ArticleBody, "ArticleBody", title); const recordSlug = slug(record.URL);
  const frontmatter = ["---", ...yaml("title", title), ...yaml("slug", recordSlug), ...yaml("library", clean(record.Library || "تأملات في الألحان")), ...yaml("semanticDomain", "al7an"), ...yaml("contentType", "article"), ...yamlList("facets", ["al7an", "hymn"]), ...yaml("sourceUrl", record.URL), ...yamlList("category", record.Category), ...yamlList("authors", record.Authors), ...yaml("summary", clean(record.Summary)), ...yamlList("keywords", record.Keywords), ...yaml("imageUrl", record.ImageURL), "---"];
  return `${frontmatter.join("\n")}\n\n# ${title}\n\n${bodyMarkdown(articleBody)}\n`;
}
function main() {
  const args = argsFrom(process.argv.slice(2)); const records = readJson(args.metadata); const database = readJson(args.database); assertNoMojibake(records, "metadata"); assertNoMojibake(database, "database"); if (!Array.isArray(records)) throw new Error("Metadata must be an array");
  const rows = tableRows(database, "Ta2amolatAl7an").filter((row) => String(row.toPublish) === "1"); const byTitle = new Map();
  for (const row of rows) { if (byTitle.has(row.Ta2amolTitle)) throw new Error(`Duplicate Ta2amolat title: ${row.Ta2amolTitle}`); byTitle.set(row.Ta2amolTitle, row); }
  const seen = new Set(); fs.mkdirSync(args.outDir, { recursive: true }); for (const record of records) { if (!record?.Title || !record?.URL) throw new Error("Invalid metadata record"); if (seen.has(record.Title)) throw new Error(`Duplicate metadata title: ${record.Title}`); seen.add(record.Title); const source = byTitle.get(record.Title); if (!source) throw new Error(`Unmatched published Ta2amolat record: ${record.Title}`); fs.writeFileSync(path.join(args.outDir, `${slug(record.URL)}.mdx`), render(record, source), "utf8"); }
  if (seen.size !== byTitle.size) throw new Error(`Count mismatch: ${seen.size} metadata records and ${byTitle.size} published Ta2amolat rows`);
}
main();
