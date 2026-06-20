#!/usr/bin/env node

import fs from "node:fs";
import path from "node:path";
import { fileURLToPath } from "node:url";

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const repoRoot = path.resolve(__dirname, "..");

const DEFAULT_METADATA = path.join(
  repoRoot,
  "madraset-elshamamsa.com",
  "php",
  "algolia",
  "bible_records.json",
);
const DEFAULT_MDX_DIR =
  "C:/Users/Yoga/OneDrive/Desktop/madraset-elshamamsa-content/content/blog/bible-summary";
const DEFAULT_ANNOTATIONS_DIR = path.join(
  repoRoot,
  "scripts",
  "rag",
  "annotations",
  "bible-summary",
);
const DEFAULT_REPORT = path.join(
  repoRoot,
  "analysis",
  "assistant-ingest",
  "bible-annotation-candidates-report.md",
);

const ANNOTATION_FIELDS = ["entities", "events", "places", "aliases", "symbols", "themes"];
const ENTITY_HEADERS = new Set(
  [
    "الاسم",
    "القاضي",
    "النبي",
    "النبيه",
    "النبيّة",
    "الرسول",
    "الرسل",
    "التلميذ",
    "التلاميذ",
    "الملك",
    "الملكه",
    "الملكة",
    "الشخص",
    "الشخصيه",
    "الشخصية",
  ].map(normalizeArabicForSearch),
);
const PLACE_HEADERS = new Set(
  ["المكان", "مكان", "البلد", "بلد", "المدينة", "مدينه", "مدينة", "الأرض", "الارض"].map(
    normalizeArabicForSearch,
  ),
);
const EVENT_HEADING_HINTS = [
  "حادثة",
  "احداث",
  "أحداث",
  "حدث",
  "معجزة",
  "ظهور",
  "قيامة",
  "صلب",
  "ميلاد",
  "دعوة",
  "خلاص",
  "حرب",
  "سبي",
  "رجوع",
  "عبور",
  "ذبح",
  "تقديم",
].map(normalizeArabicForSearch);
const LOW_VALUE_TOKENS = new Set(
  [
    "هدف",
    "اهداف",
    "ظروف",
    "مفاتيح",
    "فهم",
    "السفر",
    "مقدمه",
    "مقدمة",
    "مدخل",
    "ملخص",
    "فكره",
    "فكرة",
    "اساسيه",
    "اساسية",
    "شعار",
    "ترتيب",
    "تقسيم",
    "اقسام",
    "موضوع",
    "محور",
    "اصحاح",
    "اصحاحات",
    "ايه",
    "اية",
    "ايات",
  ].map(normalizeArabicForSearch),
);
const STOPWORDS = new Set(
  ["من", "الى", "الي", "في", "عن", "على", "و", "او", "هو", "هي", "هذا", "هذه"].map(
    normalizeArabicForSearch,
  ),
);
const MAX_PER_FIELD = {
  entities: 24,
  events: 16,
  places: 12,
  aliases: 16,
  symbols: 8,
  themes: 8,
};

const args = parseArgs(process.argv.slice(2));
const records = JSON.parse(fs.readFileSync(args.metadata, "utf8"));
fs.mkdirSync(args.annotationsDir, { recursive: true });
fs.mkdirSync(path.dirname(args.report), { recursive: true });

const results = [];

for (const record of records) {
  const slug = slugFromRecord(record);
  if (!slug) continue;

  const annotationPath = path.join(args.annotationsDir, `${slug}.rag.json`);
  const mdxPath = path.join(args.mdxDir, `${slug}.mdx`);
  const existing = fs.existsSync(annotationPath)
    ? JSON.parse(fs.readFileSync(annotationPath, "utf8"))
    : annotationStub(record, slug);

  if (!args.force && hasCuratedAnnotations(existing)) {
    const reviewed = {
      ...withoutCandidateFields(existing),
      _schema: existing._schema || "rag-annotations-v1",
      _library: "bible-summary",
      _slug: slug,
      _title: existing._title || record.Title || slug,
      _reviewStatus: "reviewed",
    };
    fs.writeFileSync(annotationPath, `${JSON.stringify(reviewed, null, 2)}\n`, "utf8");
    results.push({ slug, status: "skipped", reason: "reviewed annotations present" });
    continue;
  }

  if (
    !args.force &&
    existing._reviewStatus &&
    !["needs_review", "candidate"].includes(existing._reviewStatus)
  ) {
    results.push({ slug, status: "skipped", reason: `reviewStatus=${existing._reviewStatus}` });
    continue;
  }
  if (!fs.existsSync(mdxPath)) {
    results.push({ slug, status: "missing_mdx" });
    continue;
  }

  const mdx = fs.readFileSync(mdxPath, "utf8");
  const candidates = buildCandidates(mdx);
  const candidateCount = countCandidates(candidates);
  const next = {
    ...existing,
    _schema: existing._schema || "rag-annotations-v1",
    _library: "bible-summary",
    _slug: slug,
    _title: existing._title || record.Title || slug,
    _reviewStatus: "candidate",
    _candidateGeneratedAt: new Date().toISOString(),
    _candidateNotes:
      "Review before trusting. Move useful values from _candidates into sections/top-level annotation fields, then set _reviewStatus to reviewed.",
    _candidates: candidates,
    sections: existing.sections && typeof existing.sections === "object" ? existing.sections : {},
  };

  fs.writeFileSync(annotationPath, `${JSON.stringify(next, null, 2)}\n`, "utf8");
  results.push({ slug, status: "candidate", count: candidateCount });
}

fs.writeFileSync(args.report, renderReport(results), "utf8");

const generated = results.filter((result) => result.status === "candidate").length;
const skipped = results.filter((result) => result.status === "skipped").length;
const empty = results.filter((result) => result.status === "candidate" && result.count === 0).length;
console.log(`Candidate annotation files updated: ${generated}`);
console.log(`Curated files skipped: ${skipped}`);
console.log(`Candidate files with zero suggestions: ${empty}`);
console.log(`Report: ${args.report}`);

function parseArgs(argv) {
  const parsed = {
    metadata: DEFAULT_METADATA,
    mdxDir: DEFAULT_MDX_DIR,
    annotationsDir: DEFAULT_ANNOTATIONS_DIR,
    report: DEFAULT_REPORT,
    force: false,
  };

  for (let i = 0; i < argv.length; i += 1) {
    const arg = argv[i];
    if (!arg.startsWith("--")) {
      throw new Error(`Unexpected argument: ${arg}`);
    }
    const key = arg.slice(2);
    if (key === "force") {
      parsed.force = true;
      continue;
    }
    const value = argv[i + 1];
    if (!value || value.startsWith("--")) {
      throw new Error(`Missing value for --${key}`);
    }
    if (key === "metadata" || key === "mdxDir" || key === "annotationsDir" || key === "report") {
      parsed[key] = path.resolve(value);
    } else {
      throw new Error(`Unknown argument: --${key}`);
    }
    i += 1;
  }

  return parsed;
}

function annotationStub(record, slug) {
  return {
    _schema: "rag-annotations-v1",
    _library: "bible-summary",
    _slug: slug,
    _title: record.Title || slug,
    _reviewStatus: "needs_review",
    sections: {},
  };
}

function buildCandidates(mdx) {
  const candidates = emptyCandidateFields();
  for (const section of splitSections(stripFrontmatter(mdx))) {
    const sectionCandidates = candidateFieldsForText(section.body);
    const headingEvent = eventFromHeading(section.heading);
    if (headingEvent) sectionCandidates.events.push(headingEvent);

    const compact = compactCandidateFields(sectionCandidates);
    if (countCandidates(compact) > 0) {
      candidates.sections[section.heading] = compact;
    }
  }
  return candidates;
}

function emptyCandidateFields() {
  return {
    sections: {},
  };
}

function candidateFieldsForText(text) {
  const fields = {
    entities: [],
    events: [],
    places: [],
    aliases: [],
    symbols: [],
    themes: [],
  };
  for (const table of extractMarkdownTables(text)) {
    addTableCandidates(fields, table);
  }
  for (const line of text.split(/\r?\n/)) {
    const colonCandidate = colonNameCandidate(line);
    if (colonCandidate) fields.entities.push(colonCandidate);
  }
  fields.aliases.push(...entityNameAliases(fields.entities));
  return fields;
}

function splitSections(text) {
  const sections = [];
  let current = { heading: "Document", body: "" };
  for (const line of text.split(/\r?\n/)) {
    const heading = line.match(/^#{1,4}\s+(.+)$/)?.[1]?.trim();
    if (heading) {
      if (current.body.trim()) sections.push(current);
      current = { heading: cleanInlineMarkdown(heading), body: "" };
      continue;
    }
    current.body += `${line}\n`;
  }
  if (current.body.trim()) sections.push(current);
  return sections;
}

function stripFrontmatter(text) {
  return text.replace(/^---\r?\n[\s\S]*?\r?\n---\r?\n?/, "");
}

function extractMarkdownTables(text) {
  const tables = [];
  let rows = [];
  for (const line of text.split(/\r?\n/)) {
    if (isMarkdownTableRow(line)) {
      rows.push(tableCells(line));
      continue;
    }
    if (rows.length) {
      tables.push(rows);
      rows = [];
    }
  }
  if (rows.length) tables.push(rows);
  return tables;
}

function addTableCandidates(fields, rows) {
  const header = rows.find((row) => row.length && !row.every(isSeparatorCell));
  if (!header) return;
  const entityIndexes = matchingHeaderIndexes(header, ENTITY_HEADERS);
  const placeIndexes = matchingHeaderIndexes(header, PLACE_HEADERS);
  if (!entityIndexes.length && !placeIndexes.length) return;

  for (const row of rows.slice(1)) {
    if (row.every(isSeparatorCell)) continue;
    for (const index of entityIndexes) {
      fields.entities.push(...phrasesFromCell(row[index] || ""));
    }
    for (const index of placeIndexes) {
      fields.places.push(...phrasesFromCell(row[index] || ""));
    }
  }
}

function matchingHeaderIndexes(header, accepted) {
  return header
    .map((cell, index) => ({ cell: normalizeArabicForSearch(cell), index }))
    .filter(({ cell }) => accepted.has(cell))
    .map(({ index }) => index);
}

function colonNameCandidate(line) {
  const trimmed = line.trim();
  if (/^[-*+]\s+/.test(trimmed)) return "";
  const colonIndex = Math.max(trimmed.indexOf(":"), trimmed.indexOf("："));
  if (colonIndex <= 0 || colonIndex > 80) return "";
  const candidate = cleanInlineMarkdown(trimmed.slice(0, colonIndex).trim());
  if (!isEntityLike(candidate)) return "";
  return candidate;
}

function eventFromHeading(heading) {
  const normalized = normalizeArabicForSearch(heading);
  const tokens = normalized.split(/\s+/).filter(Boolean);
  if (tokens.length < 2 || tokens.length > 8) return "";
  if (EVENT_HEADING_HINTS.some((hint) => normalized.includes(hint))) {
    return heading;
  }
  return "";
}

function phrasesFromCell(cell) {
  return cleanInlineMarkdown(cell)
    .split(/\s+\u0648\s+|\s*،\s*/u)
    .map((part) =>
      part
        .replace(/^(?:قائد|قايد)\s+(?:الجيش|جيش)\s+/u, "")
        .replace(/^(?:الملك|ملك)\s+/u, "")
        .trim(),
    )
    .filter(isEntityLike);
}

function isEntityLike(value) {
  const normalized = normalizeArabicForSearch(value);
  const tokens = normalized.split(/\s+/).filter(Boolean);
  if (!tokens.length || tokens.length > 5) return false;
  if (!/[\u0621-\u064A]/.test(normalized)) return false;
  if (/\d/.test(normalized)) return false;
  if (/^[-*+]/.test(normalized)) return false;
  if (tokens.some((token) => LOW_VALUE_TOKENS.has(token))) return false;
  if (tokens.length > 2 && !looksLikeNamedPhrase(tokens)) return false;
  return tokens.some((token) => token.length >= 3 && !STOPWORDS.has(token));
}

function looksLikeNamedPhrase(tokens) {
  return tokens.some((token) =>
    ["بن", "ابن", "بنت", "الرسول", "النبي", "الملك", "الكاهن"].includes(token),
  );
}

function entityNameAliases(entities) {
  const aliases = [];
  for (const entity of entities) {
    const normalized = normalizeArabicForSearch(entity);
    const tokens = normalized.split(/\s+/).filter(Boolean);
    if (tokens.length < 2 || tokens.length > 5) continue;
    const firstToken = tokens[0];
    if (
      firstToken.length >= 3 &&
      !["ابن", "بن", "بنت", "من", "الى", "الي", "ال", "ملكي"].includes(firstToken) &&
      !STOPWORDS.has(firstToken)
    ) {
      aliases.push(firstToken);
    }
    aliases.push(tokens.join(""));
  }
  return aliases;
}

function compactCandidateFields(fields) {
  return Object.fromEntries(
    ANNOTATION_FIELDS.map((field) => [
      field,
      unique(fields[field] || []).slice(0, MAX_PER_FIELD[field]),
    ]).filter(([, values]) => values.length > 0),
  );
}

function countCandidates(candidates) {
  if (!candidates || typeof candidates !== "object") return 0;
  let count = 0;
  for (const values of Object.values(candidates)) {
    if (Array.isArray(values)) count += values.length;
    else if (values && typeof values === "object") count += countCandidates(values);
  }
  return count;
}

function renderReport(results) {
  const generated = results.filter((result) => result.status === "candidate");
  const skipped = results.filter((result) => result.status === "skipped");
  const missing = results.filter((result) => result.status === "missing_mdx");
  const empty = generated.filter((result) => result.count === 0);
  const lines = [
    "# Bible Annotation Candidate Report",
    "",
    `Generated: ${new Date().toISOString()}`,
    "",
    "## Summary",
    "",
    `- Candidate files updated: ${generated.length}`,
    `- Curated/reviewed files skipped: ${skipped.length}`,
    `- Missing MDX files: ${missing.length}`,
    `- Candidate files with zero suggestions: ${empty.length}`,
    "",
    "## Updated",
    "",
  ];
  for (const result of generated) {
    lines.push(`- ${result.slug}: ${result.count} suggestions`);
  }
  lines.push("", "## Skipped", "");
  for (const result of skipped) {
    lines.push(`- ${result.slug}: ${result.reason}`);
  }
  if (missing.length) {
    lines.push("", "## Missing MDX", "");
    for (const result of missing) lines.push(`- ${result.slug}`);
  }
  if (empty.length) {
    lines.push("", "## Zero Suggestions", "");
    for (const result of empty) lines.push(`- ${result.slug}`);
  }
  return `${lines.join("\n")}\n`;
}

function hasCuratedAnnotations(annotation) {
  if (!annotation || typeof annotation !== "object") return false;
  if (annotation._reviewStatus === "reviewed") return true;
  if (ANNOTATION_FIELDS.some((field) => Array.isArray(annotation[field]) && annotation[field].length)) {
    return true;
  }
  return Object.values(annotation.sections || {}).some((section) =>
    ANNOTATION_FIELDS.some((field) => Array.isArray(section?.[field]) && section[field].length),
  );
}

function withoutCandidateFields(annotation) {
  const {
    _candidateGeneratedAt: _candidateGeneratedAt,
    _candidateNotes: _candidateNotes,
    _candidates: _candidates,
    ...rest
  } = annotation;
  return rest;
}

function isMarkdownTableRow(line) {
  const trimmed = line.trim();
  return trimmed.startsWith("|") && trimmed.endsWith("|") && trimmed.includes("|");
}

function tableCells(line) {
  return line
    .split("|")
    .map((cell) => cleanInlineMarkdown(cell.trim()))
    .filter(Boolean);
}

function isSeparatorCell(cell) {
  return /^:?-{3,}:?$/.test(cell.replace(/\s+/g, ""));
}

function cleanInlineMarkdown(value) {
  return String(value)
    .replace(/`([^`]+)`/g, "$1")
    .replace(/\*\*([^*]+)\*\*/g, "$1")
    .replace(/\*([^*]+)\*/g, "$1")
    .replace(/\[([^\]]+)\]\([^)]+\)/g, "$1")
    .trim();
}

function normalizeArabicForSearch(value) {
  return String(value)
    .normalize("NFKC")
    .replace(/[\u064B-\u065F\u0670\u06D6-\u06ED]/g, "")
    .replace(/[أإآٱ]/g, "ا")
    .replace(/ى/g, "ي")
    .replace(/ؤ/g, "و")
    .replace(/ئ/g, "ي")
    .replace(/ة/g, "ه")
    .toLowerCase()
    .trim();
}

function slugFromRecord(record) {
  const url = typeof record.URL === "string" ? record.URL : "";
  const match = url.match(/\/([^/?#]+)\.php(?:[?#].*)?$/);
  return match?.[1] ?? "";
}

function unique(values) {
  return [...new Set(values.filter(Boolean))];
}
