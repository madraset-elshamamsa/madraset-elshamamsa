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
    "ma3lomat_records.json",
  ),
  sql: path.join(repoRoot, "2169291_shamamsa.sql"),
  contentDir: path.join(repoRoot, "cdn", "content", "articles", "Ma3lomat"),
  outDir:
    "C:/Users/Yoga/OneDrive/Desktop/madraset-elshamamsa-content/content/blog/ma3lomat",
};

const AR = {
  bibleInfo: "\u0645\u0639\u0644\u0648\u0645\u0629 \u0643\u062a\u0627\u0628\u064a\u0629",
  historyInfo: "\u0645\u0639\u0644\u0648\u0645\u0629 \u062a\u0627\u0631\u064a\u062e\u064a\u0629",
  churchInfo: "\u0645\u0639\u0644\u0648\u0645\u0629 \u0643\u0646\u0633\u064a\u0629",
};

const TABLE_CELL_BREAK = "%%MA3LOMAT_TABLE_BR%%";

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

function categoryToArray(category) {
  if (Array.isArray(category)) return category;
  if (category == null || category === "") return [];
  return [category];
}

function normalizeValue(value) {
  return String(value ?? "").trim().toLowerCase();
}

function hasCategory(record, expected) {
  return categoryToArray(record.Category).some(
    (category) => normalizeValue(category) === normalizeValue(expected),
  );
}

function semanticDomainForRecord(record) {
  if (hasCategory(record, AR.bibleInfo)) return "bible";
  if (hasCategory(record, AR.historyInfo)) return "tari5";
  return "ta3lim";
}

function facetsForRecord(record) {
  if (hasCategory(record, AR.bibleInfo)) return ["ma3lomat", "bible"];
  if (hasCategory(record, AR.historyInfo)) return ["ma3lomat", "history"];
  return ["ma3lomat", "church"];
}

function repairMojibake(value) {
  if (typeof value !== "string" || !/[ÃÂØÙ]/.test(value)) return value;
  return Buffer.from(value, "latin1").toString("utf8");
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

function cleanInlineText(input) {
  return decodeHtmlEntities(
    repairMojibake(input ?? "")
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
  text = text.replace(
    /<a\s+[^>]*href=["']([^"']+)["'][^>]*>([\s\S]*?)<\/a>/gi,
    (_, href, label) => {
      const cleanLabel = cleanInlineText(label).replace(/\n+/g, " ").trim();
      return cleanLabel ? `[${cleanLabel}](${href})` : href;
    },
  );
  text = text.replace(/<br\s*\/?>/gi, "\n");
  text = text.replace(/<\/(p|div|span|li|td|th|h[1-6])>/gi, "\n");
  text = text.replace(/<[^>]+>/g, " ");
  text = decodeHtmlEntities(text);
  return text
    .split(/\n+/)
    .map((line) => line.replace(/\s+/g, " ").trim())
    .filter(Boolean)
    .join(TABLE_CELL_BREAK);
}

function escapeMarkdownTableCell(value) {
  return String(value ?? "")
    .replace(/\|/g, "\\|")
    .replace(/\r?\n/g, TABLE_CELL_BREAK)
    .trim();
}

function htmlAttributes(raw) {
  const attrs = {};
  for (const match of raw.matchAll(/([A-Za-z_:][-A-Za-z0-9_:.]*)\s*=\s*["']([^"']*)["']/g)) {
    attrs[match[1].toLowerCase()] = match[2];
  }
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
        if (rowspan > 1) {
          rowspans[col + offset] = { text, remaining: rowspan - 1 };
        }
      }
      col += colspan;
    }
    if (row.some((cell) => String(cell ?? "").trim())) rows.push(row);
  }

  if (rows.length === 0) return "";
  const width = Math.max(...rows.map((row) => row.length));
  const normalizedRows = rows.map((row) =>
    Array.from({ length: width }, (_, index) => escapeMarkdownTableCell(row[index] ?? "")),
  );
  const [header, ...body] = normalizedRows;
  return [
    `| ${header.join(" | ")} |`,
    `| ${Array.from({ length: width }, () => "---").join(" | ")} |`,
    ...body.map((row) => `| ${row.join(" | ")} |`),
  ].join("\n");
}

function convertTablesToMarkdown(input) {
  return repairMojibake(input ?? "").replace(/<table\b[\s\S]*?<\/table>/gi, (tableHtml) => {
    const markdown = convertTableHtmlToMarkdown(tableHtml);
    return markdown ? `\n\n${markdown}\n\n` : "\n\n";
  });
}

function htmlToMarkdown(input) {
  let text = repairMojibake(input ?? "");
  text = text.replace(/\r\n/g, "\n");
  text = text.replace(/<script[\s\S]*?<\/script>/gi, "\n");
  text = text.replace(/<style[\s\S]*?<\/style>/gi, "\n");
  text = text.replace(/<br\s*\/?>/gi, "\n");
  text = convertTablesToMarkdown(text);
  text = text.replace(
    /<h([1-6])[^>]*>([\s\S]*?)<\/h\1>/gi,
    (_, level, body) => `\n${"#".repeat(Math.min(Number(level) + 1, 6))} ${htmlToMarkdown(body)}\n`,
  );
  text = text.replace(/<li[^>]*>/gi, "\n- ");
  text = text.replace(/<\/li>/gi, "\n");
  text = text.replace(/<\/(p|div|section|article|tr|table|ul|ol)>/gi, "\n\n");
  text = text.replace(/<(p|div|section|article|tr|table|ul|ol)[^>]*>/gi, "\n");
  text = text.replace(
    /<a\s+[^>]*href=["']([^"']+)["'][^>]*>([\s\S]*?)<\/a>/gi,
    (_, href, label) => {
      const cleanLabel = htmlToMarkdown(label).replace(/\n+/g, " ").trim();
      return cleanLabel ? `[${cleanLabel}](${href})` : href;
    },
  );
  text = text.replace(/<[^>]+>/g, "");
  text = decodeHtmlEntities(text);
  text = text.replace(/[ \t]+\n/g, "\n");
  text = text.replace(/\n{3,}/g, "\n\n");
  return text.trim().replaceAll(TABLE_CELL_BREAK, "<br>");
}

function findBalancedExpression(source, start) {
  const opener = source[start];
  const closer = opener === "[" ? "]" : "}";
  let depth = 0;
  let quote = "";
  let escaped = false;
  for (let i = start; i < source.length; i += 1) {
    const ch = source[i];
    if (quote) {
      if (escaped) {
        escaped = false;
      } else if (ch === "\\") {
        escaped = true;
      } else if (ch === quote) {
        quote = "";
      }
      continue;
    }
    if (ch === "'" || ch === '"' || ch === "`") {
      quote = ch;
      continue;
    }
    if (ch === opener) depth += 1;
    else if (ch === closer) {
      depth -= 1;
      if (depth === 0) return source.slice(start, i + 1);
    }
  }
  return "";
}

function extractJsAssignment(source, variableName) {
  const pattern = new RegExp(`\\b(?:let|const|var)\\s+${variableName}\\s*=\\s*`, "m");
  const match = pattern.exec(source);
  if (!match) return null;
  const start = match.index + match[0].length;
  const expressionStart = source.slice(start).search(/[\[{]/);
  if (expressionStart === -1) return null;
  const expression = findBalancedExpression(source, start + expressionStart);
  if (!expression) return null;
  try {
    return deepRepair(Function(`"use strict"; return (${expression});`)());
  } catch {
    return null;
  }
}

function markdownLink(label, url) {
  const cleanLabel = cleanInlineText(label).replace(/\n+/g, " ").trim();
  const cleanUrl = String(url ?? "").trim();
  if (!cleanLabel) return cleanUrl;
  return cleanUrl ? `[${cleanLabel}](${cleanUrl})` : cleanLabel;
}

function extractAdraInBibleMarkdown(source) {
  const categories = extractJsAssignment(source, "categories");
  const summary = extractJsAssignment(source, "summary");
  if (!Array.isArray(categories) || !Array.isArray(summary)) return "";

  const lines = [];
  for (const group of summary) {
    const category = categories[group.categoryIndex] ?? group.category ?? "";
    if (category) lines.push(`### ${category}`);
    for (const entry of group.entries ?? []) {
      if (entry.adraTitle) lines.push(`#### ${entry.adraTitle}`);
      if (entry.imagePath) lines.push(`![${entry.adraTitle ?? "صورة"}](${entry.imagePath})`);
      if (Array.isArray(entry.biblePassages) && entry.biblePassages.length) {
        lines.push("شواهد كتابية:");
        for (const passage of entry.biblePassages) {
          const text = cleanInlineText(passage.Text ?? "");
          const shahed = cleanInlineText(passage.Shahed ?? "");
          lines.push(`- ${[text, shahed].filter(Boolean).join(" — ")}`);
        }
      }
      for (const explanation of entry.adraExplanation ?? []) {
        lines.push(`- ${cleanInlineText(explanation)}`);
      }
      if (Array.isArray(entry.al7an) && entry.al7an.length) {
        lines.push("ألحان وطقوس:");
        for (const hymn of entry.al7an) {
          lines.push(`- ${markdownLink(hymn.title, hymn.url)}`);
        }
      }
      lines.push("");
    }
  }
  return lines.join("\n").replace(/\n{3,}/g, "\n\n").trim();
}

function extractApostlesPreachMarkdown(source) {
  const keraza = extractJsAssignment(source, "keraza");
  if (!Array.isArray(keraza)) return "";
  const intro = htmlToMarkdown(source.slice(0, source.search(/<script\b/i)))
    .split(/\n+/)
    .filter((line) => line.trim() && line.trim() !== "-")
    .join("\n");
  const rows = keraza.map((country) => {
    const apostles = (country.apostles ?? [])
      .map((apostle) => {
        const name = markdownLink(apostle.name, apostle.link);
        const reference = cleanInlineText(apostle.reference ?? "");
        const comment = cleanInlineText(apostle.comment ?? "");
        return `${name}${reference ? ` (${reference})` : ""}${comment ? `: ${comment}` : ""}`;
      })
      .join("<br>");
    return `| ${escapeMarkdownTableCell(country.countryName)} | ${escapeMarkdownTableCell(apostles)} |`;
  });
  const table = ["| البلد | الرسل |", "| --- | --- |", ...rows].join("\n");
  return [intro, table].filter(Boolean).join("\n\n");
}

function extractElsomTimelineMarkdown(source) {
  const timelineStart = source.indexOf('<div class="elsm-timeline"');
  if (timelineStart === -1) return "";
  const timelineEnd = source.indexOf("<!-- /.elsm-timeline -->", timelineStart);
  const timeline = source.slice(timelineStart, timelineEnd === -1 ? undefined : timelineEnd);
  const lines = [];
  const eraPattern =
    /<div class="elsm-era-header">([\s\S]*?)<\/div>([\s\S]*?)(?=<div class="elsm-era\b|$)/gi;
  for (const eraMatch of timeline.matchAll(eraPattern)) {
    const eraTitle = cleanInlineText(eraMatch[1]);
    if (eraTitle) lines.push(`### ${eraTitle}`);
    const eraBody = eraMatch[2];
    const entryPattern =
      /<div class="elsm-entry\b[^>]*>([\s\S]*?)<div class="elsm-entry-body">([\s\S]*?)<\/div>\s*<\/div>\s*<\/div>/gi;
    for (const entryMatch of eraBody.matchAll(entryPattern)) {
      const header = entryMatch[1];
      const body = entryMatch[2];
      const name = cleanInlineText(header.match(/<span class="elsm-name">([\s\S]*?)<\/span/i)?.[1] ?? "")
        .replace(/\s+/g, " ");
      const ref = cleanInlineText(header.match(/<span class="elsm-ref">([\s\S]*?)<\/span/i)?.[1] ?? "")
        .replace(/\s+/g, " ");
      const content = cleanInlineText(
        body.match(/<div class="elsm-entry-content">([\s\S]*?)<\/div>/i)?.[1] ?? body,
      ).replace(/\s+/g, " ");
      if (name || ref || content) {
        lines.push(`- ${[name, ref].filter(Boolean).join(" — ")}${content ? `: ${content}` : ""}`);
      }
    }
  }
  if (lines.length) return lines.join("\n").replace(/\n{3,}/g, "\n\n").trim();

  const cards = extractJsAssignment(source, "CARDS");
  if (!Array.isArray(cards)) return "";
  return [
    "| الاسم | الشاهد | القصة |",
    "| --- | --- | --- |",
    ...cards.map((card) =>
      `| ${escapeMarkdownTableCell(card.name)} | ${escapeMarkdownTableCell(card.ref)} | ${escapeMarkdownTableCell(card.story)} |`,
    ),
  ].join("\n");
}

function markdownFromFragment(relativePath, source) {
  const normalizedPath = relativePath.replace(/\\/g, "/");
  if (normalizedPath === "AdraInBible/All.html") {
    return extractAdraInBibleMarkdown(source) || htmlToMarkdown(source);
  }
  if (normalizedPath === "ApostlesPreach/All.html") {
    return extractApostlesPreachMarkdown(source) || htmlToMarkdown(source);
  }
  if (normalizedPath === "ElSomFelKetab/All.html") {
    return extractElsomTimelineMarkdown(source) || htmlToMarkdown(source);
  }
  return htmlToMarkdown(source);
}

function yamlString(value) {
  return JSON.stringify(String(value ?? ""));
}

function yamlScalar(key, value) {
  if (value == null || value === "") return [];
  if (typeof value === "number") return [`${key}: ${value}`];
  return [`${key}: ${yamlString(value)}`];
}

function yamlList(key, values) {
  const clean = [...new Set((values ?? []).map((value) => String(value ?? "").trim()).filter(Boolean))];
  if (clean.length === 0) return [];
  return [`${key}:`, ...clean.map((value) => `  - ${yamlString(value)}`)];
}

function frontmatter(record, sqlRow, sourceRefs) {
  const category = categoryToArray(record.Category);
  const authors = [
    ...categoryToArray(record.Authors),
    ...categoryToArray(safeJsonParse(sqlRow?.Ma3lomaAuthor, {})?.author),
  ];
  const keywords = [
    ...categoryToArray(record.Keywords),
    ...String(repairMojibake(sqlRow?.Tags ?? "") || "")
      .split(/[,،]/)
      .map((keyword) => keyword.trim()),
  ];
  const lines = [
    "---",
    ...yamlScalar("title", record.Title ?? sqlRow?.Ma3lomaTitle),
    ...yamlScalar("slug", slugFromUrl(record.URL)),
    ...yamlScalar("library", "ma3lomat"),
    ...yamlScalar("contentType", "article"),
    ...yamlScalar("semanticDomain", semanticDomainForRecord(record)),
    ...yamlList("facets", facetsForRecord(record)),
    ...yamlScalar("category", category[0] ?? sqlRow?.Category),
    ...yamlList("authors", authors),
    ...yamlScalar("sourceUrl", record.URL),
    ...yamlScalar("summary", record.Summary ?? sqlRow?.Summary),
    ...yamlList("keywords", keywords),
    ...yamlScalar("imageUrl", record.ImageURL ?? sqlRow?.imageURL),
    ...yamlScalar("publishDate", sqlRow?.publishDate),
    ...yamlScalar("pdfPath", sqlRow?.pdfPath),
    ...yamlScalar("readingTime", Number(sqlRow?.readingTime) || undefined),
    ...yamlList("sourceRefs", sourceRefs),
    "---",
  ];
  return `${lines.join("\n")}\n\n`;
}

function parseInsertStatement(sql, tableName) {
  const marker = `INSERT INTO \`${tableName}\``;
  const start = sql.indexOf(marker);
  if (start === -1) throw new Error(`Could not find INSERT for ${tableName}`);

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
  const tuples = parseSqlTuples(sql.slice(valuesStart, valuesEnd));

  return tuples.map((values) =>
    Object.fromEntries(columns.map((column, index) => [column, values[index] ?? null])),
  );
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
  while (index < input.length && (/[\s,]/.test(input[index]))) index += 1;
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

function readFragment(contentDir, description) {
  const relativePath = repairMojibake(description ?? "");
  if (!relativePath) return { relativePath: "", text: "" };
  const fragmentPath = path.join(contentDir, relativePath);
  if (!fs.existsSync(fragmentPath)) {
    throw new Error(`Missing Ma3lomat fragment: ${fragmentPath}`);
  }
  return { relativePath, text: markdownFromFragment(relativePath, readText(fragmentPath)) };
}

function referencesMarkdown(sqlRow) {
  const references = safeJsonParse(sqlRow?.ArticleReferences, {})?.References ?? [];
  if (!Array.isArray(references) || references.length === 0) return "";
  const lines = references
    .map((reference) => {
      const title = htmlToMarkdown(reference.Title ?? reference.title ?? reference.URL ?? "");
      const url = reference.URL ?? reference.url ?? "";
      if (!title && !url) return "";
      return url ? `- [${title || url}](${url})` : `- ${title}`;
    })
    .filter(Boolean);
  return lines.length ? `\n\n## مراجع\n\n${lines.join("\n")}` : "";
}

function buildBody(record, sqlRow, contentDir) {
  const outline = safeJsonParse(sqlRow?.ArticleOutline, {});
  const body = safeJsonParse(sqlRow?.ArticleBody, {});
  const pictureData = Array.isArray(body?.PicturesData) ? body.PicturesData : [];
  const outlineItems = Array.isArray(outline?.Outline) ? outline.Outline : [];
  const sourceRefs = [];
  const sections = [];
  const intro = htmlToMarkdown(outline?.Intro ?? "");

  if (intro) {
    sections.push(`## مقدمة\n\n${intro}`);
  }

  for (const [index, item] of pictureData.entries()) {
    const heading = htmlToMarkdown(outlineItems[index]?.Title ?? item.Title ?? record.Title);
    const { relativePath, text } = readFragment(contentDir, item.Description);
    if (relativePath) sourceRefs.push(relativePath);
    if (!text) continue;
    const image = item.Picture ? `\n\n![${heading}](${item.Picture})` : "";
    sections.push(`## ${heading}${image}\n\n${text}`);
  }

  const fallbackText = pictureData.length === 0 ? htmlToMarkdown(sqlRow?.text ?? "") : "";
  if (fallbackText) {
    sections.push(`## النص\n\n${fallbackText}`);
  }

  const title = record.Title ?? sqlRow?.Ma3lomaTitle;
  const summary = htmlToMarkdown(record.Summary ?? sqlRow?.Summary ?? "");
  const parts = [`# ${title}`];
  if (summary) parts.push(summary);
  parts.push(...sections);

  return {
    mdxBody: `${parts.filter(Boolean).join("\n\n")}${referencesMarkdown(sqlRow)}\n`,
    sourceRefs,
  };
}

function rowsByUrl(sqlPath) {
  const rows = parseInsertStatement(readText(sqlPath), "Ma3lomat3amma");
  return new Map(
    rows.map((row) => [
      row.URL,
      Object.fromEntries(Object.entries(row).map(([key, value]) => [key, repairMojibake(value)])),
    ]),
  );
}

function generate(args) {
  const metadata = JSON.parse(readText(args.metadata));
  const sqlRows = rowsByUrl(args.sql);
  ensureDir(args.outDir);

  const outputs = [];
  for (const record of metadata) {
    const slug = slugFromUrl(record.URL);
    const sqlRow = sqlRows.get(record.URL);
    if (!sqlRow) throw new Error(`Missing SQL row for Ma3lomat record: ${record.URL}`);
    if (Number(sqlRow.toPublish) !== 1) continue;

    const repairedRecord = deepRepair(record);
    const { mdxBody, sourceRefs } = buildBody(repairedRecord, sqlRow, args.contentDir);
    const mdx = `${frontmatter(repairedRecord, sqlRow, sourceRefs)}${mdxBody}`;
    const outPath = path.join(args.outDir, `${slug}.mdx`);
    fs.writeFileSync(outPath, mdx, "utf8");
    outputs.push(outPath);
  }

  return outputs;
}

const args = parseArgs(process.argv.slice(2));
const outputs = generate(args);
console.log(`Generated ${outputs.length} Ma3lomat MDX files in ${args.outDir}`);
