#!/usr/bin/env node

import fs from "node:fs";
import path from "node:path";
import { fileURLToPath } from "node:url";

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const repoRoot = path.resolve(__dirname, "..");

const DEFAULTS = {
  library: "wa3zat",
  metadata: path.join(
    repoRoot,
    "madraset-elshamamsa.com",
    "php",
    "algolia",
    "wa3zat_records.json",
  ),
  // This should be a required CLI arg with no default, or read from an environment variable, so the script is portable across machines.
  mdxDir:
    "C:/Users/Yoga/OneDrive/Desktop/madraset-elshamamsa-content/content/blog/wa3zat",
  htmlDir: path.join(repoRoot, "cdn", "content", "articles", "wa3zat"),
  outDir: path.join(repoRoot, "analysis", "assistant-ingest"),
  // Increased from 3200 to 4000 then 7000
  maxChars: 7000,
  // Decreased from 120 to 60
  minChars: 60,
};

const LIBRARY_DEFAULTS = {
  "bible-summary": {
    metadata: path.join(
      repoRoot,
      "madraset-elshamamsa.com",
      "php",
      "algolia",
      "bible_records.json",
    ),
    mdxDir:
      "C:/Users/Yoga/OneDrive/Desktop/madraset-elshamamsa-content/content/blog/bible-summary",
    htmlDir: path.join(repoRoot, "cdn", "content", "articles", "bible-summary"),
  },
};

const CONTENT_TYPE_BY_LIBRARY = {
  wa3zat: "article",
  taqs: "article",
  lessons: "lesson",
  al7an: "hymn",
  "bible-summary": "bible_summary",
};

const AR = {
  bibleLesson: "\u062f\u0631\u0633 \u0643\u062a\u0627\u0628",
  church: "\u0643\u0646\u0633\u064a\u0627\u062a",
  doctrine: "\u0639\u0642\u064a\u062f\u0629",
  historyInfo: "\u0645\u0639\u0644\u0648\u0645\u0629 \u062a\u0627\u0631\u064a\u062e\u064a\u0629",
  churchInfo: "\u0645\u0639\u0644\u0648\u0645\u0629 \u0643\u0646\u0633\u064a\u0629",
  bibleInfo: "\u0645\u0639\u0644\u0648\u0645\u0629 \u0643\u062a\u0627\u0628\u064a\u0629",
  saints: "\u0642\u062f\u064a\u0633\u064a\u0646",
};

function normalizeMetadataValue(value) {
  return String(value ?? "").trim().toLowerCase();
}

function hasCategory(record, expected) {
  return categoryToArray(record.Category).some(
    (category) => normalizeMetadataValue(category) === normalizeMetadataValue(expected),
  );
}

function semanticDomainForRecord(record, sourceLibrary) {
  if (sourceLibrary === "bible-summary" || sourceLibrary === "verse" || sourceLibrary === "cartoon") {
    return "bible";
  }
  if (sourceLibrary === "al7an" || sourceLibrary === "ta2amolat") {
    return "al7an";
  }
  if (sourceLibrary === "taqs") {
    return "taqs";
  }
  if (sourceLibrary === "coptic") {
    return "coptic";
  }
  if (sourceLibrary === "seneksar") {
    return "saints";
  }
  if (sourceLibrary === "tari5") {
    return hasCategory(record, AR.saints) ? "saints" : "tari5";
  }
  if (sourceLibrary === "ma3lomat") {
    if (hasCategory(record, AR.bibleInfo)) return "bible";
    if (hasCategory(record, AR.historyInfo)) return "tari5";
    return "ta3lim";
  }
  if (sourceLibrary === "kotob" || sourceLibrary === "quotes") {
    return "ta3lim";
  }
  if (sourceLibrary === "wa3zat") {
    if (hasCategory(record, AR.bibleLesson)) return "bible";
    if (hasCategory(record, AR.church)) return "taqs";
    if (hasCategory(record, AR.doctrine)) return "tari5";
    return "ta3lim";
  }
  if (sourceLibrary === "school") {
    return "school";
  }
  return "ta3lim";
}

function facetsForRecord(record, sourceLibrary, semanticDomain) {
  const facets = new Set([semanticDomain]);
  if (sourceLibrary === "wa3zat") facets.add("sermon");
  if (sourceLibrary === "al7an") facets.add("hymn");
  if (sourceLibrary === "ta2amolat") facets.add("hymn");
  if (sourceLibrary === "taqs") facets.add("ritual");
  if (sourceLibrary === "tari5") facets.add("history");
  if (sourceLibrary === "seneksar" || semanticDomain === "saints") facets.add("saints");
  if (sourceLibrary === "coptic") facets.add("coptic");
  if (sourceLibrary === "verse") facets.add("verse");
  if (sourceLibrary === "cartoon") facets.add("cartoon");
  if (sourceLibrary === "kotob") facets.add("book");
  if (sourceLibrary === "quotes") facets.add("fathers");
  if (hasCategory(record, AR.doctrine)) facets.add("doctrine");
  if (hasCategory(record, AR.church)) facets.add("ritual");
  if (hasCategory(record, AR.churchInfo)) facets.add("church");
  if (hasCategory(record, AR.bibleLesson) || hasCategory(record, AR.bibleInfo)) {
    facets.add("bible");
  }
  return [...facets].sort();
}

// Extensions accepted when walking an HTML source directory.
const HTML_SOURCE_EXTENSIONS = new Set([".txt", ".html", ".htm", ".md"]);

// ─── CLI ──────────────────────────────────────────────────────────────────────

function parseArgs(argv) {
  const args = { ...DEFAULTS };
  const provided = new Set();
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
    if (key === "maxChars" || key === "minChars") {
      args[key] = Number(next);
      if (!Number.isFinite(args[key]) || args[key] <= 0) {
        throw new Error(`--${key} must be a positive number`);
      }
    } else {
      args[key] = next;
    }
    provided.add(key);
    i += 1;
  }
  applyLibraryDefaults(args, provided);
  return args;
}

function applyLibraryDefaults(args, provided) {
  const defaults = LIBRARY_DEFAULTS[args.library];
  if (!defaults) return;

  for (const [key, value] of Object.entries(defaults)) {
    if (!provided.has(key)) {
      args[key] = value;
    }
  }
}

// ─── File helpers ─────────────────────────────────────────────────────────────

function ensureDir(dir) {
  fs.mkdirSync(dir, { recursive: true });
}

function readText(filePath) {
  return fs.readFileSync(filePath, "utf8").replace(/^\uFEFF/, "");
}

function slugFromUrl(url) {
  return path.basename(new URL(url).pathname, ".php");
}

// ─── MDX parsing ─────────────────────────────────────────────────────────────

function parseFrontmatter(source) {
  if (!source.startsWith("---")) {
    return { data: {}, body: source };
  }
  const end = source.indexOf("\n---", 3);
  if (end === -1) {
    return { data: {}, body: source };
  }
  const raw = source.slice(3, end).trim();
  const body = source.slice(end + 4);
  const data = {};
  for (const line of raw.split(/\r?\n/)) {
    const match = line.match(/^([A-Za-z0-9_-]+):\s*(.*)$/);
    if (!match) continue;
    const [, key, value] = match;
    data[key] = value.replace(/^["']|["']$/g, "");
  }
  return { data, body };
}

// ─── Text cleaning ────────────────────────────────────────────────────────────

function stripHtmlTags(input) {
  return input
    .replace(/<br\s*\/?>/gi, "\n")
    .replace(/<\/(p|div|li|h[1-6]|blockquote|tr|section|article)>/gi, "\n")
    .replace(/<[^>]+>/g, "")
    .replace(/&nbsp;/g, " ")
    .replace(/&amp;/g, "&")
    .replace(/&quot;/g, '"')
    .replace(/&#39;/g, "'")
    .replace(/&lt;/g, "<")
    .replace(/&gt;/g, ">");
}

function cleanHeading(raw) {
  return normalizeWhitespace(
    stripHtmlTags(
      raw
        .replace(/^#{1,6}\s*/, "")
        .replace(/\*\*/g, "")
        .replace(/`/g, ""),
    ),
  );
}

function mdxToPlainText(input) {
  let text = input;
  text = text.replace(/\r\n/g, "\n");
  text = text.replace(/^import\s+.*$/gm, "");
  text = text.replace(/^export\s+.*$/gm, "");
  text = text.replace(
    /<FancyQuote[^>]*\bfooter=["']([^"']*)["'][^>]*>/gi,
    (_, footer) => `\n${footer}\n`,
  );
  text = text.replace(/<\/?FancyQuote[^>]*>/gi, "\n");
  text = text.replace(/<\/?[A-Z][A-Za-z0-9_.:-]*(?:\s[^>]*)?>/g, "\n");
  text = text.replace(/<br\s*\/?>/gi, "\n");
  text = stripHtmlTags(text);
  text = text.replace(/!\[[^\]]*]\([^)]*\)/g, "");
  text = text.replace(/\[([^\]]+)]\([^)]*\)/g, "$1");
  text = text.replace(/^\s{0,4}[-*+]\s+/gm, "");
  text = text.replace(/^\s{0,4}\d+[.)]\s+/gm, "");
  text = text.replace(/[*_]{1,3}/g, "");
  text = text.replace(/`([^`]+)`/g, "$1");
  text = text.replace(/^---+\s*$/gm, "\n");
  // Heading markers (# through #####) are intentionally preserved so that
  // splitLongText can use them as semantic split points at every heading level.
  return normalizeWhitespace(text);
}

/**
 * Converts HTML to plain text while replacing <h1>–<h5> tags with their
 * markdown equivalents (#–#####). This lets the unified heading-level cascade
 * in splitLongText work identically for both MDX and HTML sources.
 */
function htmlToPlainText(input) {
  let html = input.replace(/\r\n/g, "\n");
  // Convert heading tags to markdown markers before stripping remaining tags.
  for (let level = 1; level <= 5; level++) {
    const hashes = "#".repeat(level);
    html = html.replace(
      new RegExp(`<h${level}[^>]*>([\\s\\S]*?)<\\/h${level}>`, "gi"),
      (_, inner) => `\n${hashes} ${stripHtmlTags(inner).trim()}\n`,
    );
  }
  return normalizeWhitespace(stripHtmlTags(html));
}

function normalizeWhitespace(input) {
  return input
    .replace(/[ \t]+\n/g, "\n")
    .replace(/\n[ \t]+/g, "\n")
    .replace(/[ \t]{2,}/g, " ")
    .replace(/\n{3,}/g, "\n\n")
    .trim();
}

// Normalizes Arabic text for search/embedding only.
// Non-Arabic scripts (Coptic) are intentionally
// stripped by the \p{L}\p{N}\s guard — the Arabic portions are normalized
// and the non-Arabic portions become whitespace. This is acceptable for
// search_text; the original Arabic and Coptic are preserved in `text`.
function normalizeArabicForSearch(input) {
  return input
    .normalize("NFKC")
    .replace(/[\u064B-\u065F\u0670\u06D6-\u06ED]/g, "")
    .replace(/[أإآٱ]/g, "ا")
    .replace(/ى/g, "ي")
    .replace(/ؤ/g, "و")
    .replace(/ئ/g, "ي")
    .replace(/ة/g, "ه")
    .replace(/[ـ]/g, "")
    .replace(/[^\p{L}\p{N}\s]/gu, " ")
    .replace(/\s+/g, " ")
    .trim()
    .toLowerCase();
}

// ─── Source discovery ─────────────────────────────────────────────────────────

function findMdxSource(mdxDir, slug) {
  const candidates = [
    `${slug}.mdx`,
    `${slug}.md`,
    `${slug[0]?.toLowerCase()}${slug.slice(1)}.mdx`,
    `${slug[0]?.toLowerCase()}${slug.slice(1)}.md`,
  ].filter(Boolean);
  for (const candidate of candidates) {
    const filePath = path.join(mdxDir, candidate);
    if (fs.existsSync(filePath)) {
      return filePath;
    }
  }
  return null;
}

/**
 * Walk the slug directory under htmlDir and return the first file whose
 * extension is in HTML_SOURCE_EXTENSIONS, trying both the original slug
 * casing and a lowercase-first variant.
 */
function findHtmlSource(htmlDir, slug) {
  const slugVariants = [
    slug,
    `${slug[0]?.toLowerCase()}${slug.slice(1)}`,
  ].filter(Boolean);

  for (const variant of slugVariants) {
    const dir = path.join(htmlDir, variant);
    let entries;
    try {
      entries = fs.readdirSync(dir, { withFileTypes: true });
    } catch {
      continue;
    }
    for (const entry of entries) {
      if (
        entry.isFile() &&
        HTML_SOURCE_EXTENSIONS.has(path.extname(entry.name).toLowerCase())
      ) {
        return path.join(dir, entry.name);
      }
    }
  }
  return null;
}

/**
 * Load the full article text as a single unit. Splitting into chunks happens
 * later in splitLongText, driven by actual length rather than by structure.
 */
function loadSource(args, slug) {
  const mdxPath = findMdxSource(args.mdxDir, slug);
  if (mdxPath) {
    const { body } = parseFrontmatter(readText(mdxPath));
    return {
      sourceKind: "mdx",
      sourceRef: path.basename(mdxPath),
      fullText: mdxToPlainText(body),
    };
  }

  const htmlPath = findHtmlSource(args.htmlDir, slug);
  if (htmlPath) {
    return {
      sourceKind: "html",
      sourceRef: path.relative(args.htmlDir, htmlPath),
      fullText: htmlToPlainText(readText(htmlPath)),
    };
  }

  return null;
}

// ─── Chunk splitting ──────────────────────────────────────────────────────────

/**
 * Splits `text` on lines that begin with exactly `level` hash signs followed
 * by a space (e.g. level=2 matches "## Heading" but not "### Sub").
 *
 * Returns the original single-element array when no headings at this level
 * are found, so the caller can detect a no-op and try the next level.
 */
function splitOnHeadingLevel(text, level) {
  const hashes = "#".repeat(level);
  // Anchor to start-of-line; the negative lookahead (?!#) ensures we match
  // exactly `level` hashes and not a deeper heading.
  const pattern = new RegExp(`^${hashes}(?!#)\\s+`, "m");
  if (!pattern.test(text)) return [text]; // no headings at this level

  const linePattern = new RegExp(`^${hashes}(?!#)\\s+`);
  const lines = text.split("\n");
  const chunks = [];
  let current = [];

  for (const line of lines) {
    if (linePattern.test(line) && current.length > 0) {
      const chunk = current.join("\n").trim();
      if (chunk) chunks.push(chunk);
      current = [line];
    } else {
      current.push(line);
    }
  }
  if (current.length) {
    const chunk = current.join("\n").trim();
    if (chunk) chunks.push(chunk);
  }

  return chunks.length > 1 ? chunks : [text];
}

/**
 * Main public entry point. Tries to keep the article whole; splits only when
 * necessary, cascading from coarsest to finest boundary:
 *
 *   Whole article → h1 → h2 → h3 → h4 → h5 → paragraphs → sentences
 *
 * Each level is tried only on chunks that still exceed maxChars, so the
 * splitting is as coarse as the content allows.
 */
function splitLongText(text, maxChars) {
  return splitFromLevel(text, maxChars, 1);
}

/**
 * Recursive helper. Attempts splitting at `level` first; if the text has no
 * headings at that level, advances to the next level without producing any
 * sub-chunks. Falls through to paragraph/sentence splitting after h5.
 */
function splitFromLevel(text, maxChars, level) {
  if (text.length <= maxChars) return [text];

  if (level <= 5) {
    const blocks = splitOnHeadingLevel(text, level);
    if (blocks.length > 1) {
      return packSemanticBlocks(blocks, maxChars, level);
    }
    // No headings at this level — try the next one.
    return splitFromLevel(text, maxChars, level + 1);
  }

  // All heading levels exhausted — fall back to paragraphs then sentences.
  return splitByParagraphs(text, maxChars);
}

function packSemanticBlocks(blocks, maxChars, level) {
  const chunks = [];
  let current = "";

  for (const block of blocks) {
    const parts =
      block.length <= maxChars ? [block] : splitFromLevel(block, maxChars, level + 1);

    for (const part of parts) {
      const candidate = current ? `${current}\n\n${part}` : part;
      if (candidate.length <= maxChars) {
        current = candidate;
        continue;
      }

      if (current) chunks.push(current);
      current = part;
    }
  }

  if (current) chunks.push(current);
  return chunks.length ? chunks : blocks;
}

/** Stage 2 + 3: paragraph then sentence splitting. */
function splitByParagraphs(text, maxChars) {
  const paragraphs = text.split(/\n{2,}/);
  const chunks = [];
  let current = "";

  for (const paragraph of paragraphs) {
    if (!paragraph.trim()) continue;
    const candidate = current ? `${current}\n\n${paragraph}` : paragraph;

    if (candidate.trim().length <= maxChars) {
      current = candidate.trim();
      continue;
    }

    if (current) chunks.push(current);

    if (paragraph.length <= maxChars) {
      current = paragraph;
    } else {
      // Stage 3: sentence splitting
      const sentences = paragraph.split(/(?<=[.!؟])\s+/u);
      current = "";
      for (const sentence of sentences) {
        const sc = current ? `${current} ${sentence}` : sentence;
        if (sc.trim().length <= maxChars) {
          current = sc.trim();
        } else {
          if (current) chunks.push(current);
          current = sentence;
        }
      }
    }
  }
  if (current) chunks.push(current);
  return chunks.length ? chunks : [text];
}

// ─── Chunk assembly ───────────────────────────────────────────────────────────

function categoryToArray(value) {
  if (Array.isArray(value)) return value.filter(Boolean);
  if (!value) return [];
  return [String(value)];
}

function metadataSummaryText(record) {
  const value = record.Summary;
  if (!value) return "";
  if (typeof value !== "string") return String(value);
  try {
    const parsed = JSON.parse(value);
    if (parsed && typeof parsed === "object" && !Array.isArray(parsed)) {
      return [parsed.She3ar, parsed.Mola5as].filter(Boolean).join("\n");
    }
  } catch {
    // Plain-text summaries are the normal Wa3zat shape.
  }
  return value;
}

function metadataSearchText(record, slug) {
  return [
    record.Title || slug,
    record.Library,
    ...categoryToArray(record.Category),
    ...categoryToArray(record.Authors),
    metadataSummaryText(record),
    ...categoryToArray(record.Keywords),
  ]
    .filter(Boolean)
    .join("\n");
}

/**
 * Returns the cleaned text of the first heading marker found in the chunk,
 * or the fallback label when the chunk starts with body text.
 */
function extractChunkHeading(text) {
  const firstLine = text.split("\n")[0].trim();
  if (/^#{1,5}\s+/.test(firstLine)) {
    return cleanHeading(firstLine);
  }
  return "المحتوى";
}

function buildChunks(record, source, args) {
  const slug = slugFromUrl(record.URL);
  const chunks = [];
  const metadataText = metadataSearchText(record, slug);
  const semanticDomain = semanticDomainForRecord(record, args.library);
  const facets = facetsForRecord(record, args.library, semanticDomain);

  const parts = splitLongText(source.fullText, args.maxChars);
  let chunkIndex = 0;

  for (const part of parts) {
    if (part.length < args.minChars) continue;
    const chunkId = `${args.library}:${slug}:${chunkIndex}`;
    chunks.push({
      doc_id: `${args.library}:${slug}`,
      chunk_id: chunkId,
      url: record.URL,
      title: record.Title || slug,
      library: record.Library || "وعظات",
      content_type: CONTENT_TYPE_BY_LIBRARY[args.library] || "article",
      section: extractChunkHeading(part),
      language: "ar",
      source_kind: source.sourceKind,
      source_ref: source.sourceRef,
      categories: categoryToArray(record.Category),
      authors: categoryToArray(record.Authors),
      summary: record.Summary || "",
      keywords: categoryToArray(record.Keywords),
      semanticDomain,
      facets,
      // `text` is the original Arabic (with tashkeel, Coptic preserved).
      // It is never altered — this is what the LLM reads and citations show.
      text: part,
      // `search_text` is the normalized form used for embedding and lexical
      // search. It includes metadata so users can ask by author, occasion,
      // category, and tags without polluting the text shown to the LLM.
      search_text: normalizeArabicForSearch(`${metadataText}\n${part}`),
    });
    chunkIndex += 1;
  }
  return chunks;
}

// ─── Output ───────────────────────────────────────────────────────────────────

function writeJsonl(filePath, rows) {
  fs.writeFileSync(
    filePath,
    rows.map((row) => JSON.stringify(row)).join("\n") + "\n",
    "utf8",
  );
}

function writeJson(filePath, rows) {
  fs.writeFileSync(filePath, JSON.stringify(rows, null, 2) + "\n", "utf8");
}

function safeFileName(input) {
  return input.replace(/[^A-Za-z0-9._-]+/g, "-").replace(/^-+|-+$/g, "");
}

function ensureGeneratedChildDir(parentDir, childDir) {
  const parent = path.resolve(parentDir);
  const child = path.resolve(childDir);
  if (child !== parent && !child.startsWith(`${parent}${path.sep}`)) {
    throw new Error(`Refusing to write outside output directory: ${child}`);
  }
  fs.rmSync(child, { recursive: true, force: true });
  ensureDir(child);
}

function writeChunkJsonDirectory(dirPath, chunks) {
  const cloudflareJsonRoot = path.dirname(dirPath);
  ensureGeneratedChildDir(path.dirname(cloudflareJsonRoot), dirPath);

  const files = [];
  for (const chunk of chunks) {
    const fileName = `${safeFileName(chunk.chunk_id.replace(/:/g, "-"))}.json`;
    const filePath = path.join(dirPath, fileName);
    fs.writeFileSync(filePath, JSON.stringify(chunk, null, 2) + "\n", "utf8");
    files.push(fileName);
  }

  fs.writeFileSync(
    path.join(cloudflareJsonRoot, `${path.basename(dirPath)}-manifest.json`),
    JSON.stringify(
      {
        generated_at: new Date().toISOString(),
        chunk_count: chunks.length,
        files,
      },
      null,
      2,
    ) + "\n",
    "utf8",
  );
}

function writeCloudflareSearchDocs(dirPath, chunks) {
  const cloudflareDocsRoot = path.dirname(dirPath);
  ensureGeneratedChildDir(path.dirname(cloudflareDocsRoot), dirPath);

  const files = [];
  for (const chunk of chunks) {
    const fileName = `${safeFileName(chunk.chunk_id.replace(/:/g, "-"))}.md`;
    const filePath = path.join(dirPath, fileName);
    const body = [
      `chunk_id: ${chunk.chunk_id}`,
      `doc_id: ${chunk.doc_id}`,
      `title: ${chunk.title}`,
      `url: ${chunk.url}`,
      `content_type: ${chunk.content_type}`,
      `library: ${chunk.library}`,
      `section: ${chunk.section}`,
      `source_ref: ${chunk.source_ref}`,
      "",
      "search_text:",
      chunk.search_text,
      "",
    ].join("\n");
    fs.writeFileSync(filePath, body, "utf8");
    files.push(fileName);
  }

  fs.writeFileSync(
    path.join(cloudflareDocsRoot, `${path.basename(dirPath)}-manifest.json`),
    JSON.stringify(
      {
        generated_at: new Date().toISOString(),
        chunk_count: chunks.length,
        files,
      },
      null,
      2,
    ) + "\n",
    "utf8",
  );
}

function writeChunkLookup(filePath, chunks) {
  ensureDir(path.dirname(filePath));
  const lookup = {};
  for (const chunk of chunks) {
    lookup[chunk.chunk_id] = chunk;
  }
  fs.writeFileSync(filePath, JSON.stringify(lookup, null, 2) + "\n", "utf8");
}

function writeReport(filePath, report) {
  const lines = [];
  lines.push(`# Assistant Ingestion Report: ${report.library}`);
  lines.push("");
  lines.push(`Generated: ${new Date().toISOString()}`);
  lines.push("");
  lines.push(`- Metadata records: ${report.records}`);
  lines.push(`- Matched documents: ${report.matched}`);
  lines.push(`- Missing source documents: ${report.missing.length}`);
  lines.push(`- Chunks emitted: ${report.chunks}`);
  lines.push(
    `- Source kinds: ${Object.entries(report.sourceKinds)
      .map(([k, v]) => `${k}=${v}`)
      .join(", ")}`,
  );
  lines.push("");
  if (report.missing.length) {
    lines.push("## Missing Sources");
    lines.push("");
    for (const item of report.missing) {
      lines.push(`- ${item.slug}: ${item.url}`);
    }
    lines.push("");
  }
  lines.push("## Sample Chunks");
  lines.push("");
  for (const chunk of report.samples) {
    lines.push(`### ${chunk.title} / ${chunk.section}`);
    lines.push("");
    lines.push(`- URL: ${chunk.url}`);
    lines.push(`- Chunk: ${chunk.chunk_id}`);
    lines.push(`- Source: ${chunk.source_kind}`);
    lines.push("");
    lines.push("```text");
    lines.push(chunk.text.slice(0, 700));
    lines.push("```");
    lines.push("");
    lines.push("```search_text");
    lines.push(chunk.search_text.slice(0, 350));
    lines.push("```");
    lines.push("");
  }
  fs.writeFileSync(filePath, lines.join("\n"), "utf8");
}

// ─── Entry point ──────────────────────────────────────────────────────────────

function main() {
  const args = parseArgs(process.argv.slice(2));
  ensureDir(args.outDir);

  const metadata = JSON.parse(readText(args.metadata));
  const chunks = [];
  const missing = [];
  const sourceKinds = {};

  // The start is always the JSON export for Algolia
  for (const record of metadata) {
    const slug = slugFromUrl(record.URL);
    const source = loadSource(args, slug);
    if (!source) {
      missing.push({ slug, url: record.URL });
      continue;
    }
    sourceKinds[source.sourceKind] = (sourceKinds[source.sourceKind] || 0) + 1;
    chunks.push(...buildChunks(record, source, args));
  }

  const jsonlPath = path.join(args.outDir, `${args.library}.jsonl`);
  const jsonPath = path.join(args.outDir, `${args.library}.json`);
  const chunkJsonDir = path.join(args.outDir, "cloudflare-json", args.library);
  const searchDocsDir = path.join(
    args.outDir,
    "cloudflare-search-docs",
    args.library,
  );
  const chunkLookupPath = path.join(args.outDir, "chunk-lookup", `${args.library}.json`);
  const reportPath = path.join(args.outDir, `${args.library}-report.md`);
  writeJsonl(jsonlPath, chunks);
  writeJson(jsonPath, chunks);
  writeChunkJsonDirectory(chunkJsonDir, chunks);
  writeCloudflareSearchDocs(searchDocsDir, chunks);
  writeChunkLookup(chunkLookupPath, chunks);
  writeReport(reportPath, {
    library: args.library,
    records: metadata.length,
    matched: metadata.length - missing.length,
    missing,
    chunks: chunks.length,
    sourceKinds,
    samples: chunks.slice(0, 8),
  });

  console.log(`Wrote ${chunks.length} chunks to ${jsonlPath}`);
  console.log(`Wrote ${chunks.length} chunks to ${jsonPath}`);
  console.log(`Wrote ${chunks.length} chunk JSON files to ${chunkJsonDir}`);
  console.log(`Wrote ${chunks.length} AI Search markdown files to ${searchDocsDir}`);
  console.log(`Wrote chunk lookup to ${chunkLookupPath}`);
  console.log(`Wrote report to ${reportPath}`);
  if (missing.length) {
    console.log(`Missing ${missing.length} source documents`);
  }
}

main();
