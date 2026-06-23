#!/usr/bin/env node

import fs from "node:fs";
import path from "node:path";
import { fileURLToPath } from "node:url";

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const repoRoot = path.resolve(__dirname, "..");

const DEFAULTS = {
  metadata: path.join(repoRoot, "madraset-elshamamsa.com", "php", "algolia", "tari5_records.json"),
  sql: path.join(repoRoot, "2169291_shamamsa.sql"),
  contentDir: path.join(repoRoot, "cdn", "content", "articles", "Tari5Kenisa"),
  outDir: "C:/Users/Yoga/OneDrive/Desktop/madraset-elshamamsa-content/content/blog/tari5",
};

const ASSET_CONTENT_PREFIX = "/content/articles/Tari5Kenisa/";
const TABLE_CELL_BREAK = "%%TARI5_TABLE_BR%%";
const CP1252_REVERSE = new Map([
  [0x20ac, 0x80],
  [0x201a, 0x82],
  [0x0192, 0x83],
  [0x201e, 0x84],
  [0x2026, 0x85],
  [0x2020, 0x86],
  [0x2021, 0x87],
  [0x02c6, 0x88],
  [0x2030, 0x89],
  [0x0160, 0x8a],
  [0x2039, 0x8b],
  [0x0152, 0x8c],
  [0x017d, 0x8e],
  [0x2018, 0x91],
  [0x2019, 0x92],
  [0x201c, 0x93],
  [0x201d, 0x94],
  [0x2022, 0x95],
  [0x2013, 0x96],
  [0x2014, 0x97],
  [0x02dc, 0x98],
  [0x2122, 0x99],
  [0x0161, 0x9a],
  [0x203a, 0x9b],
  [0x0153, 0x9c],
  [0x017e, 0x9e],
  [0x0178, 0x9f],
]);


function parseArgs(argv) {
  const args = { ...DEFAULTS };
  for (let i = 0; i < argv.length; i += 1) {
    const arg = argv[i];
    if (!arg.startsWith("--")) throw new Error(`Unexpected argument: ${arg}`);
    const key = arg.slice(2);
    const next = argv[i + 1];
    if (!next || next.startsWith("--")) throw new Error(`Missing value for --${key}`);
    if (!(key in args)) throw new Error(`Unknown option: --${key}`);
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

function slugFromUrl(url) {
  return path.basename(new URL(url).pathname, ".php");
}

function repairMojibake(value) {
  if (typeof value !== "string" || !/[\u00c3\u00c2\u00d8\u00d9]/u.test(value)) return value;
  let current = value;
  for (let i = 0; i < 3; i += 1) {
    const bytes = encodeCp1252(current);
    if (!bytes) break;
    const decoded = bytes.toString("utf8");
    if (/\uFFFD/.test(decoded)) break;
    if (decoded === current || mojibakeScore(decoded) >= mojibakeScore(current)) break;
    current = decoded;
  }
  return current;
}

function encodeCp1252(value) {
  const bytes = [];
  for (const char of value) {
    const codePoint = char.codePointAt(0);
    if (codePoint <= 0xff) {
      bytes.push(codePoint);
    } else if (CP1252_REVERSE.has(codePoint)) {
      bytes.push(CP1252_REVERSE.get(codePoint));
    } else {
      return null;
    }
  }
  return Buffer.from(bytes);
}
function mojibakeScore(value) {
  return (String(value).match(/[ÃÂØÙ]/g) ?? []).length;
}

function deepRepair(value) {
  if (Array.isArray(value)) return value.map((item) => deepRepair(item));
  if (value && typeof value === "object") {
    return Object.fromEntries(Object.entries(value).map(([key, entry]) => [key, deepRepair(entry)]));
  }
  return repairMojibake(value);
}

function safeJsonParse(value, fallback) {
  if (value == null || value === "") return fallback;
  const repaired = repairMojibake(String(value));
  try {
    return deepRepair(JSON.parse(repaired));
  } catch {
    return fallback;
  }
}

function decodeEntity(entity) {
  if (entity.startsWith("#x") || entity.startsWith("#X")) return String.fromCodePoint(Number.parseInt(entity.slice(2), 16));
  if (entity.startsWith("#")) return String.fromCodePoint(Number.parseInt(entity.slice(1), 10));
  const named = { amp: "&", apos: "'", gt: ">", lt: "<", nbsp: " ", quot: '"' };
  return named[entity] ?? `&${entity};`;
}

function decodeHtmlEntities(input) {
  return String(input ?? "").replace(/&([A-Za-z]+|#[0-9]+|#x[0-9A-Fa-f]+);/g, (_, entity) => decodeEntity(entity));
}

function textInput(value) {
  if (Array.isArray(value)) return value.map((item) => textInput(item)).filter(Boolean).join(" ");
  if (value && typeof value === "object") return Object.values(value).map((item) => textInput(item)).filter(Boolean).join(" ");
  return String(value ?? "");
}

function cleanInlineText(input) {
  return decodeHtmlEntities(
    repairMojibake(textInput(input))
      .replace(/<script[\s\S]*?<\/script>/gi, " ")
      .replace(/<style[\s\S]*?<\/style>/gi, " ")
      .replace(/<i\b[^>]*><\/i>/gi, "")
      .replace(/<br\s*\/?>/gi, "\n")
      .replace(/<\/(p|div|span|li|td|th|h[1-6])>/gi, "\n")
      .replace(/<[^>]+>/g, " ")
      .replace(/[ \t]+\n/g, "\n")
      .replace(/\n[ \t]+/g, "\n")
      .replace(/[ \t]{2,}/g, " ")
      .replace(/\n{2,}/g, "\n"),
  ).trim();
}

function inlineHtmlToMarkdown(input) {
  let text = repairMojibake(input ?? "");
  text = text.replace(/<script[\s\S]*?<\/script>/gi, " ");
  text = text.replace(/<style[\s\S]*?<\/style>/gi, " ");
  text = text.replace(/<i\b[^>]*><\/i>/gi, "");
  text = text.replace(/<a\s+[^>]*href=["']([^"']+)["'][^>]*>([\s\S]*?)<\/a>/gi, (_, href, label) => {
    const cleanLabel = cleanInlineText(label).replace(/\n+/g, " ").trim();
    return cleanLabel ? `[${cleanLabel}](${href})` : href;
  });
  text = text.replace(/<br\s*\/?>/gi, "\n");
  text = text.replace(/<\/(p|div|span|li|td|th|h[1-6])>/gi, "\n");
  text = text.replace(/<[^>]+>/g, " ");
  text = decodeHtmlEntities(text);
  return text.split(/\n+/).map((line) => line.replace(/\s+/g, " ").trim()).filter(Boolean).join(TABLE_CELL_BREAK);
}

function escapeMarkdownTableCell(value) {
  return String(value ?? "").replace(/\|/g, "\\|").replace(/\r?\n/g, TABLE_CELL_BREAK).trim();
}

function htmlAttributes(raw) {
  const attrs = {};
  for (const match of raw.matchAll(/([A-Za-z_:][-A-Za-z0-9_:.]*)\s*=\s*["']([^"']*)["']/g)) attrs[match[1].toLowerCase()] = match[2];
  return attrs;
}

function convertTableHtmlToMarkdown(tableHtml) {
  const rows = [];
  const rowspans = [];
  const rowMatches = [...tableHtml.matchAll(/<tr\b[^>]*>([\s\S]*?)<\/tr>/gi)];
  for (const rowMatch of rowMatches) {
    const row = [];
    let col = 0;
    while (rowspans[col]) {
      row[col] = rowspans[col].text;
      rowspans[col].remaining -= 1;
      if (rowspans[col].remaining <= 0) delete rowspans[col];
      col += 1;
    }
    for (const cellMatch of rowMatch[1].matchAll(/<(t[hd])\b([^>]*)>([\s\S]*?)<\/t[hd]>/gi)) {
      while (rowspans[col]) {
        row[col] = rowspans[col].text;
        rowspans[col].remaining -= 1;
        if (rowspans[col].remaining <= 0) delete rowspans[col];
        col += 1;
      }
      const attrs = htmlAttributes(cellMatch[2]);
      const text = inlineHtmlToMarkdown(cellMatch[3]);
      const colspan = Math.max(1, Number(attrs.colspan) || 1);
      const rowspan = Math.max(1, Number(attrs.rowspan) || 1);
      for (let offset = 0; offset < colspan; offset += 1) {
        row[col + offset] = text;
        if (rowspan > 1) rowspans[col + offset] = { text, remaining: rowspan - 1 };
      }
      col += colspan;
    }
    if (row.some((cell) => String(cell ?? "").trim())) rows.push(row);
  }
  if (!rows.length) return "";
  const width = Math.max(...rows.map((row) => row.length));
  const normalizedRows = rows.map((row) => Array.from({ length: width }, (_, index) => escapeMarkdownTableCell(row[index] ?? "")));
  const [header, ...body] = normalizedRows;
  return [`| ${header.join(" | ")} |`, `| ${Array.from({ length: width }, () => "---").join(" | ")} |`, ...body.map((row) => `| ${row.join(" | ")} |`)].join("\n");
}

function convertTablesToMarkdown(input) {
  return repairMojibake(input ?? "").replace(/<table\b[\s\S]*?<\/table>/gi, (tableHtml) => {
    const markdown = convertTableHtmlToMarkdown(tableHtml);
    return markdown ? `\n\n${markdown}\n\n` : "\n\n";
  });
}

function htmlToMarkdown(input) {
  let text = repairMojibake(input ?? "").replace(/\r\n/g, "\n");
  text = text.replace(/<script[\s\S]*?<\/script>/gi, "\n");
  text = text.replace(/<style[\s\S]*?<\/style>/gi, "\n");
  text = text.replace(/<br\s*\/?>/gi, "\n");
  text = convertTablesToMarkdown(text);
  text = text.replace(/<h([1-6])[^>]*>([\s\S]*?)<\/h\1>/gi, (_, level, body) => `\n${"#".repeat(Math.min(Number(level) + 1, 6))} ${htmlToMarkdown(body)}\n`);
  text = text.replace(/<li[^>]*>/gi, "\n- ");
  text = text.replace(/<\/li>/gi, "\n");
  text = text.replace(/<\/(p|div|section|article|tr|table|ul|ol|blockquote)>/gi, "\n\n");
  text = text.replace(/<(p|div|section|article|tr|table|ul|ol|blockquote)[^>]*>/gi, "\n");
  text = text.replace(/<a\s+[^>]*href=["']([^"']+)["'][^>]*>([\s\S]*?)<\/a>/gi, (_, href, label) => {
    const cleanLabel = htmlToMarkdown(label).replace(/\n+/g, " ").trim();
    return cleanLabel ? `[${cleanLabel}](${href})` : href;
  });
  text = text.replace(/<[^>]+>/g, "");
  text = decodeHtmlEntities(text);
  return text.replace(/[ \t]+\n/g, "\n").replace(/\n{3,}/g, "\n\n").trim().replaceAll(TABLE_CELL_BREAK, "<br>");
}

function yamlString(value) {
  return JSON.stringify(String(value ?? ""));
}

function yamlScalar(key, value) {
  if (value == null || value === "") return [];
  if (typeof value === "number") return [`${key}: ${value}`];
  if (typeof value === "boolean") return [`${key}: ${value ? "true" : "false"}`];
  return [`${key}: ${yamlString(value)}`];
}

function yamlList(key, values) {
  const clean = [...new Set((values ?? []).map((value) => String(value ?? "").trim()).filter(Boolean))];
  if (!clean.length) return [];
  return [`${key}:`, ...clean.map((value) => `  - ${yamlString(value)}`)];
}

function categoryToArray(category) {
  if (Array.isArray(category)) return category.map((item) => cleanInlineText(item)).filter(Boolean);
  if (category == null || category === "") return [];
  return [cleanInlineText(category)].filter(Boolean);
}

function splitKeywords(value) {
  return String(repairMojibake(value ?? "") || "").split(/[,،]/).map((keyword) => keyword.trim()).filter(Boolean);
}

function cardTagKeywords(sqlRow) {
  const card = safeJsonParse(sqlRow?.magma3Card, null);
  if (!card || typeof card !== "object" || Array.isArray(card)) return [];
  const tags = card.Tags;
  if (Array.isArray(tags)) {
    return tags.flatMap((tag) => splitKeywords(tag));
  }
  return splitKeywords(tags);
}

function semanticDomainForCategory(category) {
  return categoryToArray(category).some((item) => item.trim() === "قديسين") ? "saints" : "tari5";
}

function facetsForCategory(category) {
  return semanticDomainForCategory(category) === "saints" ? ["saints", "history"] : ["history"];
}

function frontmatter(record, sqlRow, sourceRefs) {
  const category = categoryToArray(record.Category?.length ? record.Category : sqlRow?.Category);
  const keywords = [
    ...categoryToArray(record.Keywords),
    ...splitKeywords(sqlRow?.Tags),
    ...cardTagKeywords(sqlRow),
  ];
  const lines = [
    "---",
    ...yamlScalar("title", record.Title ?? sqlRow?.Title),
    ...yamlScalar("slug", slugFromUrl(record.URL ?? sqlRow.URL)),
    ...yamlScalar("library", "tari5"),
    ...yamlScalar("contentType", "article"),
    ...yamlScalar("semanticDomain", semanticDomainForCategory(category)),
    ...yamlList("facets", facetsForCategory(category)),
    ...yamlScalar("category", category[0] ?? sqlRow?.Category),
    ...yamlScalar("sourceUrl", record.URL ?? sqlRow?.URL),
    ...yamlScalar("summary", record.Summary ?? sqlRow?.Summary),
    ...yamlList("keywords", keywords),
    ...yamlScalar("imageUrl", record.ImageURL ?? sqlRow?.ImageURL),
    ...yamlScalar("publishDate", sqlRow?.PublishDate),
    ...yamlScalar("pdfPath", sqlRow?.PdfPath),
    ...yamlScalar("categoryOrder", Number(sqlRow?.categoryOrder) || undefined),
    ...yamlScalar("isRecommended", Number(sqlRow?.isRecommended) === 1),
    ...yamlList("sourceRefs", sourceRefs),
    "---",
  ];
  return `${lines.join("\n")}\n\n`;
}

function parseInsertStatements(sql, tableName) {
  const rows = [];
  const marker = `INSERT INTO \`${tableName}\``;
  let searchIndex = 0;
  while (true) {
    const start = sql.indexOf(marker, searchIndex);
    if (start === -1) break;
    rows.push(...parseInsertAt(sql, tableName, start));
    searchIndex = start + marker.length;
  }
  if (!rows.length) throw new Error(`Could not find INSERT for ${tableName}`);
  return rows;
}

function parseInsertAt(sql, tableName, start) {
  const marker = `INSERT INTO \`${tableName}\``;
  let i = start + marker.length;
  while (sql[i] && /\s/.test(sql[i])) i += 1;
  if (sql[i] !== "(") throw new Error(`Could not find column list for ${tableName}`);
  const columnsEnd = findMatchingParen(sql, i);
  const columns = sql.slice(i + 1, columnsEnd).split(",").map((column) => column.trim().replace(/^`|`$/g, ""));
  const valuesIndex = sql.indexOf("VALUES", columnsEnd);
  if (valuesIndex === -1) throw new Error(`Could not find VALUES for ${tableName}`);
  const valuesStart = valuesIndex + "VALUES".length;
  const valuesEnd = findStatementEnd(sql, valuesStart);
  const tuples = parseSqlTuples(sql.slice(valuesStart, valuesEnd));
  return tuples.map((values) => Object.fromEntries(columns.map((column, index) => [column, values[index] ?? null])));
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
      if (input[i] === "'") {
        const parsed = parseSqlString(input, i);
        values.push(parsed.value);
        i = parsed.next;
      } else {
        const parsed = parseSqlBareValue(input, i);
        values.push(parsed.value);
        i = parsed.next;
      }
      i = skipWhitespace(input, i);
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

function rowsByUrl(sqlPath) {
  const rows = parseInsertStatements(readText(sqlPath), "Tari5Kenisa");
  return new Map(rows.map((row) => [row.URL, Object.fromEntries(Object.entries(row).map(([key, value]) => [key, repairMojibake(value)]))]));
}

function normalizeBodyRef(description) {
  const raw = repairMojibake(description ?? "").trim();
  if (!raw) return "";
  let relativePath = raw;
  if (/^https?:\/\//i.test(raw)) {
    const parsed = new URL(raw);
    const decodedPath = decodeURIComponent(parsed.pathname);
    const index = decodedPath.indexOf(ASSET_CONTENT_PREFIX);
    if (index === -1) return "";
    relativePath = decodedPath.slice(index + ASSET_CONTENT_PREFIX.length);
  }
  return relativePath.replace(/^[\\/]+/, "");
}

function normalizeFragmentRef(description) {
  const relativePath = normalizeBodyRef(description);
  if (!relativePath) return "";
  if (/^articles[\\/]/i.test(relativePath) || /\.php(?:$|[?#])/i.test(relativePath)) return "";
  if (!/\.(?:txt|html)$/i.test(relativePath)) return "";
  return relativePath;
}

function legacyMola5asRef(description) {
  const relativePath = normalizeBodyRef(description).replace(/\\/g, "/");
  return relativePath === "articles/Mola5asElMagame3/ملخص.php" ? relativePath : "";
}

function readFragment(contentDir, description) {
  const relativePath = normalizeFragmentRef(description);
  if (!relativePath) return { relativePath: "", text: "" };
  const fragmentPath = path.join(contentDir, relativePath);
  if (!fs.existsSync(fragmentPath)) throw new Error(`Missing Tari5 fragment: ${fragmentPath}`);
  return { relativePath, text: htmlToMarkdown(readText(fragmentPath)) };
}

function magma3CardObject(sqlRow) {
  const card = safeJsonParse(sqlRow?.magma3Card, null);
  return card && typeof card === "object" && !Array.isArray(card) ? card : null;
}

function magma3CardMarkdown(sqlRow) {
  const card = magma3CardObject(sqlRow);
  if (!card) return "";
  const lines = [];
  for (const [key, value] of Object.entries(card)) {
    if (Array.isArray(value)) {
      const cleanValues = value.map((item) => cleanInlineText(item)).filter(Boolean);
      if (cleanValues.length) lines.push(`- ${key}: ${cleanValues.join("، ")}`);
    } else {
      const clean = cleanInlineText(value);
      if (clean) lines.push(`- ${key}: ${clean}`);
    }
  }
  return lines.length ? `## بيانات تاريخية\n\n${lines.join("\n")}` : "";
}

function listValueMarkdown(label, value) {
  const clean = cleanInlineText(value);
  return clean ? `- ${label}: ${clean}` : "";
}

function legacyMola5asMarkdown(sqlRow) {
  const characters = magma3CardObject(sqlRow)?.Characters;
  if (!Array.isArray(characters) || !characters.length) return "";
  const sections = ["## ملخص الشخصيات"];
  for (const character of characters) {
    if (!character || typeof character !== "object") continue;
    const name = cleanInlineText(character.Name);
    if (!name) continue;
    const lines = [`### ${name}`];
    for (const line of [
      listValueMarkdown("التصنيف", character.Category),
      listValueMarkdown("الزمن", character.Time),
      listValueMarkdown("المكان", character.Place),
      listValueMarkdown("اللقب", character.Title),
    ]) {
      if (line) lines.push(line);
    }
    const descriptions = Array.isArray(character.Description) ? character.Description : [];
    for (const description of descriptions) {
      const clean = cleanInlineText(description);
      if (clean) lines.push(`- ${clean}`);
    }
    const details = Array.isArray(character.Details) ? character.Details : [];
    for (const detail of details) {
      const label = cleanInlineText(detail?.Text ?? detail?.Title ?? detail?.Link);
      const link = String(detail?.Link ?? detail?.URL ?? "").trim();
      if (label && link) lines.push(`- [${label}](${link})`);
      else if (label) lines.push(`- ${label}`);
    }
    sections.push(lines.join("\n"));
  }
  return sections.length > 1 ? sections.join("\n\n") : "";
}
function referencesMarkdown(sqlRow) {
  const parsed = safeJsonParse(sqlRow?.ArticleReferences, null);
  const references = parsed?.References ?? [];
  if (!Array.isArray(references) || !references.length) return "";
  const lines = references.map((reference) => {
    const title = cleanInlineText(reference.Title ?? reference.title ?? reference.URL ?? "");
    const url = String(reference.URL ?? reference.url ?? "").trim();
    if (!title && !url) return "";
    return url ? `- [${title || url}](${url})` : `- ${title}`;
  }).filter(Boolean);
  return lines.length ? `## مراجع\n\n${lines.join("\n")}` : "";
}

function buildBody(record, sqlRow, contentDir) {
  const outline = safeJsonParse(sqlRow?.ArticleOutline, {}) ?? {};
  const body = safeJsonParse(sqlRow?.ArticleBody, {}) ?? {};
  const outlineItems = Array.isArray(outline.Outline) ? outline.Outline : [];
  const pictureData = Array.isArray(body.PicturesData) ? body.PicturesData : [];
  const sourceRefs = [];
  const title = cleanInlineText(record.Title ?? sqlRow?.Title) || slugFromUrl(record.URL ?? sqlRow.URL);
  const parts = [`# ${title}`];
  const summary = htmlToMarkdown(record.Summary ?? sqlRow?.Summary ?? "");
  const intro = htmlToMarkdown(outline.Intro ?? "");
  const card = magma3CardMarkdown(sqlRow);
  if (summary) parts.push(summary);
  if (card) parts.push(card);
  if (intro) parts.push(`## مقدمة\n\n${intro}`);
  for (const [index, item] of pictureData.entries()) {
    const outlineItem = outlineItems[index] ?? {};
    const heading = htmlToMarkdown(outlineItem.Title ?? item.Title ?? "").replace(/\n+/g, " ").trim();
    const description = htmlToMarkdown(outlineItem.Description ?? "");
    const { relativePath, text } = readFragment(contentDir, item.Description);
    const legacyRef = legacyMola5asRef(item.Description);
    const legacyText = legacyRef ? legacyMola5asMarkdown(sqlRow) : "";
    if (relativePath) sourceRefs.push(relativePath);
    if (legacyRef) sourceRefs.push(legacyRef);
    if (!text && !legacyText && !description) continue;
    const sectionParts = [];
    if (heading) sectionParts.push(`## ${heading}`);
    if (description) sectionParts.push(description);
    if (item.Picture) sectionParts.push(`![${heading || title}](${item.Picture})`);
    if (text) sectionParts.push(text);
    if (legacyText) sectionParts.push(legacyText);
    parts.push(sectionParts.join("\n\n"));
  }
  if (!pictureData.length) {
    const fallback = htmlToMarkdown(sqlRow?.TextPage ?? "");
    if (fallback) parts.push(`## النص\n\n${fallback}`);
  }
  const references = referencesMarkdown(sqlRow);
  if (references) parts.push(references);
  return { sourceRefs, mdxBody: `${parts.map((part) => part.trim()).filter(Boolean).join("\n\n")}\n` };
}

function generate(args) {
  const metadata = JSON.parse(readText(args.metadata)).map(deepRepair);
  const sqlRows = rowsByUrl(args.sql);
  ensureDir(args.outDir);
  const outputs = [];
  for (const record of metadata) {
    const slug = slugFromUrl(record.URL);
    const sqlRow = sqlRows.get(record.URL);
    if (!sqlRow) throw new Error(`Missing SQL row for Tari5 record: ${record.URL}`);
    if (Number(sqlRow.ToPublish) !== 1) continue;
    const { mdxBody, sourceRefs } = buildBody(record, sqlRow, args.contentDir);
    const mdx = `${frontmatter(record, sqlRow, sourceRefs)}${mdxBody}`;
    const outPath = path.join(args.outDir, `${slug}.mdx`);
    fs.writeFileSync(outPath, mdx, "utf8");
    outputs.push(outPath);
  }
  return outputs;
}

const args = parseArgs(process.argv.slice(2));
const outputs = generate(args);
console.log(`Generated ${outputs.length} Tari5 MDX files in ${args.outDir}`);
