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
    "taqs_records.json",
  ),
  contentDir: path.join(repoRoot, "cdn", "content", "articles", "Taqs"),
  outDir:
    "C:/Users/Yoga/OneDrive/Desktop/madraset-elshamamsa-content/content/blog/taqs",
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

function slugFromUrl(url) {
  return path.basename(new URL(url).pathname, ".php");
}

function repairMojibake(value) {
  if (typeof value !== "string") return value;
  let current = value;
  for (let i = 0; i < 3; i += 1) {
    const decoded = Buffer.from(current, "latin1").toString("utf8");
    if (/[\u0000-\u001F\u007F\uFFFD]/.test(decoded)) break;
    if (decoded === current || mojibakeScore(decoded) >= mojibakeScore(current)) break;
    current = decoded;
  }
  return current;
}

function mojibakeScore(value) {
  return (String(value).match(/[\u0000-\u001F\u007F\uFFFD\u00C2\u00C3\u00D8\u00D9]/g) ?? []).length;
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
  try {
    return deepRepair(JSON.parse(String(value)));
  } catch {
    try {
      return deepRepair(JSON.parse(repairMojibake(String(value))));
    } catch {
      return fallback;
    }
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
  html = html.replace(/<script[\s\S]*?<\/script>/gi, "\n");
  html = html.replace(/<style[\s\S]*?<\/style>/gi, "\n");
  html = html.replace(/<br\s*\/?>/gi, "\n");
  html = html.replace(/<\/p\s*>/gi, "\n\n");
  html = html.replace(/<p\b[^>]*>/gi, "");
  html = html.replace(/<h([1-6])\b[^>]*>([\s\S]*?)<\/h\1>/gi, (_, level, body) => {
    const text = cleanInlineText(body);
    return text ? `\n${"#".repeat(Math.min(Number(level), 6))} ${text}\n` : "";
  });
  html = html.replace(/<li\b[^>]*>([\s\S]*?)<\/li>/gi, (_, body) => {
    const text = cleanInlineText(body).replace(/\n+/g, " ").trim();
    return text ? `\n- ${text}` : "";
  });
  html = html.replace(/<\/?(ul|ol)\b[^>]*>/gi, "\n");
  html = html.replace(/<\/(div|section|article|blockquote)\s*>/gi, "\n\n");
  html = html.replace(/<(div|section|article|blockquote)\b[^>]*>/gi, "");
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

function categoryToArray(value) {
  if (Array.isArray(value)) return value.map((item) => cleanInlineText(item)).filter(Boolean);
  if (value == null || value === "") return [];
  return [cleanInlineText(value)].filter(Boolean);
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

function parseDetails(record) {
  const details = Array.isArray(record.Details) ? record.Details : [];
  let intro = "";
  let outline = [];
  let picturesData = [];

  for (const detail of details) {
    const parsed = safeJsonParse(detail, null);
    if (parsed?.Outline) {
      outline = Array.isArray(parsed.Outline) ? parsed.Outline : [];
      continue;
    }
    if (parsed?.PicturesData) {
      picturesData = Array.isArray(parsed.PicturesData) ? parsed.PicturesData : [];
      continue;
    }
    const text = cleanInlineText(detail);
    if (text) intro = intro ? `${intro}\n\n${text}` : text;
  }

  return { intro, outline, picturesData };
}

function fragmentMarkdown(contentDir, description) {
  const relativePath = String(description ?? "").replace(/^[\\/]+/, "");
  if (!relativePath) return "";
  const filePath = path.join(contentDir, relativePath);
  if (!fs.existsSync(filePath)) {
    return `> Missing source fragment: ${relativePath}`;
  }
  return htmlToMarkdown(readText(filePath));
}

function frontmatter(record, slug) {
  const lines = [
    "---",
    ...yamlScalar("title", cleanInlineText(record.Title)),
    ...yamlScalar("slug", slug),
    ...yamlScalar("library", cleanInlineText(record.Library ?? "Taqs")),
    ...yamlScalar("semanticDomain", "taqs"),
    ...yamlScalar("contentType", "article"),
    ...yamlArray("facets", ["taqs", "ritual"]),
    ...yamlScalar("sourceUrl", record.URL),
    ...yamlArray("category", categoryToArray(record.Category)),
    ...yamlArray("authors", categoryToArray(record.Authors)),
    ...yamlScalar("summary", cleanInlineText(record.Summary)),
    ...yamlArray("keywords", categoryToArray(record.Keywords)),
    ...yamlScalar("imageUrl", record.ImageURL),
    "---",
    "",
  ];
  return lines.join("\n");
}

function buildBody(record, slug, contentDir) {
  const { intro, outline, picturesData } = parseDetails(record);
  const title = cleanInlineText(record.Title) || slug;
  const parts = [`# ${title}`];

  if (intro) parts.push(intro);

  for (const item of outline) {
    const heading = cleanInlineText(item.Title);
    const description = cleanInlineText(item.Description);
    if (!heading && !description) continue;
    if (heading) parts.push(`## ${heading}`);
    if (description) parts.push(description);
  }

  for (const item of picturesData) {
    const markdown = fragmentMarkdown(contentDir, item.Description);
    if (!markdown) continue;
    parts.push(normalizeGeneratedHeadings(markdown));
  }

  return parts
    .map((part) => String(part).trim())
    .filter(Boolean)
    .join("\n\n")
    .replace(/\n{3,}/g, "\n\n")
    .trim();
}

function normalizeGeneratedHeadings(markdown) {
  return markdown.replace(/^#{1,6}\s+/gm, (hashes) => {
    const level = Math.min(hashes.trim().length + 1, 6);
    return `${"#".repeat(level)} `;
  });
}

function main() {
  const args = parseArgs(process.argv.slice(2));
  const records = JSON.parse(readText(args.metadata));
  ensureDir(args.outDir);

  for (const record of records) {
    const slug = slugFromUrl(record.URL);
    const mdx = `${frontmatter(record, slug)}${buildBody(record, slug, args.contentDir)}\n`;
    fs.writeFileSync(path.join(args.outDir, `${slug}.mdx`), mdx, "utf8");
  }
}

main();
