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
  // Increased from 3200 to 4000
  maxChars: 4000,
  // Decreased from 120 to 60
  minChars: 60,
};

const CONTENT_TYPE_BY_LIBRARY = {
  wa3zat: "article",
  taqs: "article",
  lessons: "lesson",
  al7an: "hymn",
};

// Extensions accepted when walking an HTML source directory.
const HTML_SOURCE_EXTENSIONS = new Set([".txt", ".html", ".htm", ".md"]);

// ─── CLI ──────────────────────────────────────────────────────────────────────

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
    if (key === "maxChars" || key === "minChars") {
      args[key] = Number(next);
      if (!Number.isFinite(args[key]) || args[key] <= 0) {
        throw new Error(`--${key} must be a positive number`);
      }
    } else {
      args[key] = next;
    }
    i += 1;
  }
  return args;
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
  text = text.replace(/<\/?FancyQuote[^>]*>/g, "\n");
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
  // Intentionally NOT stripping ### / #### / ##### markers here so that
  // splitLongText can use them as semantic split points when a section is
  // too long to fit in a single chunk.
  return normalizeWhitespace(text);
}

function htmlToPlainText(input) {
  return normalizeWhitespace(stripHtmlTags(input.replace(/\r\n/g, "\n")));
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

function loadSource(args, slug) {
  const mdxPath = findMdxSource(args.mdxDir, slug);
  if (mdxPath) {
    const { body } = parseFrontmatter(readText(mdxPath));
    return {
      sourceKind: "mdx",
      sourceRef: path.basename(mdxPath),
      sections: splitMdxSections(body),
    };
  }

  const htmlPath = findHtmlSource(args.htmlDir, slug);
  if (htmlPath) {
    return {
      sourceKind: "html",
      // Relative to htmlDir so the ref is machine-independent.
      sourceRef: path.relative(args.htmlDir, htmlPath),
      sections: splitHtmlSections(readText(htmlPath)),
    };
  }

  return null;
}

// ─── Section splitting ────────────────────────────────────────────────────────

/**
 * Splits on ## (h2) only. ### / #### / ##### sub-headings are kept inside
 * their parent section so the chunk carries full context. splitLongText will
 * use those sub-headings as the first split point if the section is too large.
 */
function splitMdxSections(body) {
  const lines = body.replace(/\r\n/g, "\n").split("\n");
  const sections = [];
  let current = { heading: "المحتوى", body: [] };

  for (const line of lines) {
    if (/^##\s+/.test(line.trim())) {
      pushSection(sections, current, "mdx");
      current = { heading: cleanHeading(line), body: [] };
    } else {
      current.body.push(line);
    }
  }
  pushSection(sections, current, "mdx");
  return sections;
}

/**
 * Splits on <h2> only (matching the MDX strategy).
 * <h3>–<h5> tags are left inside the body for context.
 */
function splitHtmlSections(html) {
  const parts = html
    .replace(/\r\n/g, "\n")
    .split(/(<h2[^>]*>[\s\S]*?<\/h2>)/gi);
  const sections = [];
  let current = { heading: "المحتوى", body: [] };

  for (const part of parts) {
    if (/^<h2/i.test(part.trim())) {
      pushSection(sections, current, "html");
      current = { heading: cleanHeading(part), body: [] };
    } else {
      current.body.push(part);
    }
  }
  pushSection(sections, current, "html");
  return sections;
}

function pushSection(sections, section, kind) {
  const body =
    kind === "html"
      ? htmlToPlainText(section.body.join("\n"))
      : mdxToPlainText(section.body.join("\n"));
  const heading = normalizeWhitespace(section.heading || "المحتوى");
  if (!body && heading === "المحتوى") return;
  const text =
    heading && heading !== "المحتوى" && body
      ? `${heading}\n\n${body}`
      : body || heading;
  if (text) {
    sections.push({ heading, text });
  }
}

// ─── Chunk splitting ──────────────────────────────────────────────────────────

/**
 * Splits a section text into sub-chunks using a three-stage cascade:
 *
 *  Stage 1 — Sub-headings (### / #### / #####)
 *    MDX plain text preserves these markers. Split on them first so that
 *    each named sub-topic stays coherent.
 *
 *  Stage 2 — Paragraphs (\n\n boundaries)
 *    Used when no sub-headings exist or when a sub-heading chunk is still
 *    over maxChars.
 *
 *  Stage 3 — Sentences (Arabic + Latin punctuation)
 *    Last resort for single dense paragraphs.
 */
function splitLongText(text, maxChars) {
  if (text.length <= maxChars) return [text];

  // Stage 1: sub-headings
  const bySubheading = splitOnSubheadings(text);
  if (bySubheading.length > 1) {
    return bySubheading.flatMap((chunk) =>
      chunk.length <= maxChars ? [chunk] : splitByParagraphs(chunk, maxChars),
    );
  }

  // Stage 2 + 3: paragraphs → sentences
  return splitByParagraphs(text, maxChars);
}

/**
 * Splits on ### / #### / ##### heading markers that mdxToPlainText preserves.
 * Returns the original single-element array when no sub-headings are found,
 * so callers can detect a no-op split.
 */
function splitOnSubheadings(text) {
  const lines = text.split("\n");
  const chunks = [];
  let current = [];

  for (const line of lines) {
    if (/^#{3,5}\s+/.test(line) && current.length > 0) {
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

/** Stage 2 + 3: paragraph then sentence splitting. */
function splitByParagraphs(text, maxChars) {
  const paragraphs = text.split(/\n{2,}/);
  const chunks = [];
  let current = "";

  for (const paragraph of paragraphs) {
    if (!paragraph.trim()) continue;
    const candidate = current
      ? `${current}\n\n${paragraph}`
      : paragraph;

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

function buildChunks(record, source, args) {
  const slug = slugFromUrl(record.URL);
  const chunks = [];
  let sectionIndex = 0;

  for (const section of source.sections) {
    const parts = splitLongText(section.text, args.maxChars);
    let partIndex = 0;
    for (const part of parts) {
      if (part.length < args.minChars) continue;
      const chunkId = `${args.library}:${slug}:${sectionIndex}:${partIndex}`;
      chunks.push({
        doc_id: `${args.library}:${slug}`,
        chunk_id: chunkId,
        url: record.URL,
        title: record.Title || slug,
        library: record.Library || "وعظات",
        content_type: CONTENT_TYPE_BY_LIBRARY[args.library] || "article",
        section: section.heading,
        language: "ar",
        source_kind: source.sourceKind,
        source_ref: source.sourceRef,
        categories: categoryToArray(record.Category),
        authors: categoryToArray(record.Authors),
        summary: record.Summary || "",
        keywords: categoryToArray(record.Keywords),
        // `text` is the original Arabic (with tashkeel, Coptic preserved).
        // It is never altered — this is what the LLM reads and citations show.
        text: part,
        // `search_text` is the normalized form used for embedding and lexical
        // search. Normalization operates on the chunk text only (not title or
        // summary) to stay faithful to the spec. Non-Arabic scripts become
        // whitespace; the raw `text` field preserves them intact.
        search_text: normalizeArabicForSearch(part),
      });
      partIndex += 1;
    }
    sectionIndex += 1;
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
  const reportPath = path.join(args.outDir, `${args.library}-report.md`);
  writeJsonl(jsonlPath, chunks);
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
  console.log(`Wrote report to ${reportPath}`);
  if (missing.length) {
    console.log(`Missing ${missing.length} source documents`);
  }
}

main();
