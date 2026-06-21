#!/usr/bin/env node

import fs from "node:fs";
import path from "node:path";
import { fileURLToPath } from "node:url";

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const repoRoot = path.resolve(__dirname, "..");

const DEFAULTS = {
  metadata: path.join(
    repoRoot,
    "madraset-elshamamsa.com",
    "php",
    "algolia",
    "verse_records.json",
  ),
  sql: path.join(repoRoot, "2169291_shamamsa.sql"),
  outDir:
    "C:/Users/Yoga/OneDrive/Desktop/madraset-elshamamsa-content/content/blog/verse",
};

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

function readText(filePath) {
  return fs.readFileSync(filePath, "utf8").replace(/^\uFEFF/, "");
}

function ensureDir(dir) {
  fs.mkdirSync(dir, { recursive: true });
}

function repairMojibake(value) {
  if (typeof value !== "string") return value;
  let current = value;
  for (let i = 0; i < 3; i += 1) {
    const decoded = Buffer.from(current, "latin1").toString("utf8");
    if (decoded === current || mojibakeScore(decoded) >= mojibakeScore(current)) break;
    current = decoded;
  }
  return current;
}

function mojibakeScore(value) {
  return (String(value).match(/[\u00C2\u00C3\u00D8\u00D9]/g) ?? []).length;
}

function deepRepair(value) {
  if (Array.isArray(value)) return value.map((item) => deepRepair(item));
  if (value && typeof value === "object") {
    return Object.fromEntries(
      Object.entries(value).map(([key, entry]) => [key, deepRepair(entry)]),
    );
  }
  return repairMojibake(value);
}

function decodeEntity(entity) {
  if (entity.startsWith("#x") || entity.startsWith("#X")) {
    return String.fromCodePoint(Number.parseInt(entity.slice(2), 16));
  }
  if (entity.startsWith("#")) {
    return String.fromCodePoint(Number.parseInt(entity.slice(1), 10));
  }
  const named = {
    amp: "&",
    apos: "'",
    gt: ">",
    lt: "<",
    nbsp: " ",
    quot: '"',
  };
  return named[entity] ?? `&${entity};`;
}

function decodeHtmlEntities(input) {
  return input.replace(/&([A-Za-z]+|#[0-9]+|#x[0-9A-Fa-f]+);/g, (_, entity) =>
    decodeEntity(entity),
  );
}

function stripTags(input) {
  return decodeHtmlEntities(String(input ?? "").replace(/<[^>]+>/g, ""));
}

function cleanInlineText(input) {
  return stripTags(repairMojibake(input ?? ""))
    .replace(/\r\n/g, "\n")
    .replace(/[ \t]+\n/g, "\n")
    .replace(/\n[ \t]+/g, "\n")
    .replace(/[ \t]{2,}/g, " ")
    .replace(/\n{3,}/g, "\n\n")
    .trim();
}

function htmlToMarkdown(input) {
  let html = repairMojibake(input ?? "").replace(/\r\n/g, "\n");
  html = html.replace(/<br\s*\/?>/gi, "\n");
  html = html.replace(/<\/p\s*>/gi, "\n\n");
  html = html.replace(/<p\b[^>]*>/gi, "");
  html = html.replace(/<\/(div|section|article|blockquote)\s*>/gi, "\n\n");
  html = html.replace(/<(div|section|article|blockquote)\b[^>]*>/gi, "");
  html = html.replace(/<li\b[^>]*>([\s\S]*?)<\/li>/gi, (_, body) => {
    const text = cleanInlineText(body).replace(/\n+/g, " ").trim();
    return text ? `\n- ${text}` : "";
  });
  html = html.replace(/<\/?(ul|ol)\b[^>]*>/gi, "\n");
  html = html.replace(/<h([1-6])\b[^>]*>([\s\S]*?)<\/h\1>/gi, (_, level, body) => {
    const text = cleanInlineText(body);
    return text ? `\n${"#".repeat(Math.min(Number(level) + 1, 6))} ${text}\n` : "";
  });
  html = html.replace(/<(strong|b)\b[^>]*>([\s\S]*?)<\/\1>/gi, "**$2**");
  html = html.replace(/<(em|i)\b[^>]*>([\s\S]*?)<\/\1>/gi, "_$2_");
  html = stripTags(html);
  return html
    .replace(/[ \t]+\n/g, "\n")
    .replace(/\n[ \t]+/g, "\n")
    .replace(/[ \t]{2,}/g, " ")
    .replace(/\n{3,}/g, "\n\n")
    .trim();
}

function safeJsonParse(value, fallback) {
  if (value == null || value === "") return fallback;
  try {
    return deepRepair(JSON.parse(repairMojibake(String(value))));
  } catch {
    return fallback;
  }
}

function categoryToArray(value) {
  if (Array.isArray(value)) return value.map((item) => cleanInlineText(item)).filter(Boolean);
  if (value == null || value === "") return [];
  return [cleanInlineText(value)].filter(Boolean);
}

function authorsFor(record, sqlRow) {
  const authorJson = safeJsonParse(sqlRow?.Author, null);
  if (Array.isArray(authorJson?.author)) {
    return authorJson.author.map((author) => cleanInlineText(author)).filter(Boolean);
  }
  const metadataAuthors = categoryToArray(record.Authors);
  return metadataAuthors.flatMap((author) => {
    const parsed = safeJsonParse(author, null);
    return Array.isArray(parsed?.author)
      ? parsed.author.map((item) => cleanInlineText(item)).filter(Boolean)
      : [cleanInlineText(author)].filter(Boolean);
  });
}

function verseIdFromUrl(url) {
  const parsed = new URL(url);
  const id = parsed.searchParams.get("id");
  if (!id || !/^\d+$/.test(id)) {
    throw new Error(`Verse URL is missing numeric id: ${url}`);
  }
  return id;
}

function yamlScalar(key, value) {
  if (value == null || value === "") return [];
  return [`${key}: ${JSON.stringify(value)}`];
}

function yamlArray(key, values) {
  const clean = [...new Set(values.map((value) => String(value).trim()).filter(Boolean))];
  if (!clean.length) return [];
  return [`${key}:`, ...clean.map((value) => `  - ${JSON.stringify(value)}`)];
}

function frontmatter(record, sqlRow, slug, authors) {
  const imageName = cleanInlineText(sqlRow.Sora ?? record.ImageURL ?? "").replace(/\s+/g, "");
  const imageUrl = imageName
    ? `https://assets.madraset-elshamamsa.com/images/Verses/${imageName}`
    : "";
  const category = categoryToArray(sqlRow.Category ?? record.Category?.[0] ?? record.Category);
  const lines = [
    "---",
    ...yamlScalar("title", cleanInlineText(sqlRow.Shahed ?? record.Title)),
    ...yamlScalar("slug", slug),
    ...yamlScalar("library", cleanInlineText(record.Library ?? "تأملات على الآيات")),
    ...yamlScalar("semanticDomain", "bible"),
    ...yamlScalar("contentType", "verse"),
    ...yamlArray("facets", ["bible", "verse"]),
    ...yamlScalar("sourceUrl", record.URL),
    ...yamlScalar("verseReference", cleanInlineText(sqlRow.Shahed ?? record.Title)),
    ...yamlScalar("verseText", cleanInlineText(sqlRow.Aya ?? record.Summary)),
    ...yamlArray("category", category),
    ...yamlArray("authors", authors),
    ...yamlScalar("imageUrl", imageUrl),
    ...yamlScalar("publishDate", sqlRow.publishDate),
    "---",
    "",
  ];
  return lines.join("\n");
}

function buildBody(sqlRow) {
  const title = cleanInlineText(sqlRow.Shahed);
  const verse = cleanInlineText(sqlRow.Aya);
  const reflection = htmlToMarkdown(sqlRow.Ta2amol);
  const prayer = htmlToMarkdown(sqlRow.Sala);
  const parts = [`# ${title}`, `> ${verse}`];
  if (reflection) parts.push(`## التأمل\n\n${reflection}`);
  if (prayer) parts.push(`## الصلاة\n\n${prayer}`);
  return `${parts.join("\n\n")}\n`;
}

function findMatchingParen(input, start) {
  let depth = 0;
  for (let i = start; i < input.length; i += 1) {
    if (input[i] === "(") depth += 1;
    if (input[i] === ")") {
      depth -= 1;
      if (depth === 0) return i;
    }
  }
  throw new Error("Unclosed parenthesis");
}

function findStatementEnd(input, start) {
  let quote = false;
  for (let i = start; i < input.length; i += 1) {
    const ch = input[i];
    if (quote) {
      if (ch === "\\") i += 1;
      else if (ch === "'") quote = false;
      continue;
    }
    if (ch === "'") quote = true;
    else if (ch === ";") return i;
  }
  throw new Error("Unterminated SQL statement");
}

function skipWhitespace(input, index) {
  while (index < input.length && /\s/.test(input[index])) index += 1;
  return index;
}

function skipSpaceAndCommas(input, index) {
  while (index < input.length && /[\s,]/.test(input[index])) index += 1;
  return index;
}

function parseSqlString(input, start) {
  let value = "";
  let i = start + 1;
  while (i < input.length) {
    const ch = input[i];
    if (ch === "\\") {
      const next = input[i + 1];
      const escapes = { "0": "\0", b: "\b", n: "\n", r: "\r", t: "\t", Z: "\u001A" };
      value += escapes[next] ?? next ?? "";
      i += 2;
      continue;
    }
    if (ch === "'") {
      if (input[i + 1] === "'") {
        value += "'";
        i += 2;
        continue;
      }
      return { value, next: i + 1 };
    }
    value += ch;
    i += 1;
  }
  throw new Error("Unterminated SQL string");
}

function parseSqlBareValue(input, start) {
  let i = start;
  while (i < input.length && input[i] !== "," && input[i] !== ")") i += 1;
  const raw = input.slice(start, i).trim();
  if (/^null$/i.test(raw)) return { value: null, next: i };
  if (/^-?\d+(?:\.\d+)?$/.test(raw)) return { value: Number(raw), next: i };
  return { value: raw, next: i };
}

function parseSqlTuples(input) {
  const tuples = [];
  let i = 0;
  while (i < input.length) {
    i = skipSpaceAndCommas(input, i);
    if (i >= input.length) break;
    if (input[i] !== "(") throw new Error(`Expected tuple at offset ${i}`);
    i += 1;
    const values = [];
    while (i < input.length) {
      i = skipWhitespace(input, i);
      const parsed = input[i] === "'" ? parseSqlString(input, i) : parseSqlBareValue(input, i);
      values.push(parsed.value);
      i = skipWhitespace(input, parsed.next);
      if (input[i] === ",") {
        i += 1;
        continue;
      }
      if (input[i] === ")") {
        i += 1;
        break;
      }
      throw new Error(`Expected comma or tuple end at offset ${i}`);
    }
    tuples.push(values);
  }
  return tuples;
}

function parseInsertStatements(sql, tableName) {
  const marker = `INSERT INTO \`${tableName}\``;
  const rows = [];
  let searchFrom = 0;
  while (true) {
    const start = sql.indexOf(marker, searchFrom);
    if (start === -1) break;
    let i = start + marker.length;
    while (sql[i] && /\s/.test(sql[i])) i += 1;
    if (sql[i] !== "(") throw new Error(`Could not find column list for ${tableName}`);
    const columnsEnd = findMatchingParen(sql, i);
    const columns = sql
      .slice(i + 1, columnsEnd)
      .split(",")
      .map((column) => column.trim().replace(/^`|`$/g, ""));
    const valuesIndex = sql.indexOf("VALUES", columnsEnd);
    if (valuesIndex === -1) throw new Error(`Could not find VALUES for ${tableName}`);
    const valuesStart = valuesIndex + "VALUES".length;
    const valuesEnd = findStatementEnd(sql, valuesStart);
    rows.push(
      ...parseSqlTuples(sql.slice(valuesStart, valuesEnd)).map((values) =>
        Object.fromEntries(columns.map((column, index) => [column, values[index] ?? null])),
      ),
    );
    searchFrom = valuesEnd + 1;
  }
  if (!rows.length) throw new Error(`Could not find INSERT for ${tableName}`);
  return rows;
}

function rowsById(sqlPath) {
  const rows = parseInsertStatements(readText(sqlPath), "VerseWithExplanation");
  return new Map(
    rows.map((row) => [
      String(row.ID),
      Object.fromEntries(Object.entries(row).map(([key, value]) => [key, repairMojibake(value)])),
    ]),
  );
}

export function generateVerseMdx(options = {}) {
  const args = { ...DEFAULTS, ...options };
  const metadata = JSON.parse(readText(args.metadata)).map(deepRepair);
  const sqlRows = rowsById(args.sql);
  ensureDir(args.outDir);
  const outputs = [];
  for (const record of metadata) {
    const id = verseIdFromUrl(record.URL);
    const sqlRow = sqlRows.get(id);
    if (!sqlRow) throw new Error(`Missing SQL row for verse record: ${record.URL}`);
    const slug = `verse-${id}`;
    const authors = authorsFor(record, sqlRow);
    const mdx = `${frontmatter(record, sqlRow, slug, authors)}${buildBody(sqlRow)}`;
    const outPath = path.join(args.outDir, `${slug}.mdx`);
    fs.writeFileSync(outPath, mdx, "utf8");
    outputs.push(outPath);
  }
  return outputs;
}

if (process.argv[1] && path.resolve(process.argv[1]) === fileURLToPath(import.meta.url)) {
  const outputs = generateVerseMdx(parseArgs(process.argv.slice(2)));
  console.log(`Generated ${outputs.length} Verse MDX files`);
}
