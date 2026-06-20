#!/usr/bin/env node

import fs from "node:fs";
import path from "node:path";
import { fileURLToPath } from "node:url";

const __filename = fileURLToPath(import.meta.url);
const repoRoot = path.resolve(path.dirname(__filename), "..");

const ANNOTATION_FIELDS = [
  "entities",
  "events",
  "places",
  "aliases",
  "symbols",
  "themes",
  "enriched_terms",
];
const REPORT_ONLY_FIELDS = new Set(["evidence", "notes"]);
const FIELD_LIMITS = {
  entities: 24,
  events: 24,
  places: 16,
  aliases: 24,
  symbols: 8,
  themes: 8,
  enriched_terms: 40,
};
const DEFAULTS = {
  input: path.join(repoRoot, "analysis", "assistant-ingest", "chunk-lookup", "bible-summary.json"),
  annotationsDir: path.join(repoRoot, "scripts", "rag", "annotations", "bible-summary"),
  previewDir: path.join(repoRoot, "analysis", "assistant-ingest", "annotation-previews"),
  slug: "",
  slugs: "",
  model: process.env.OPENROUTER_ANNOTATION_MODEL || process.env.ASSISTANT_CHAT_MODEL || "google/gemini-2.5-flash-lite",
  baseUrl: process.env.OPENROUTER_BASE_URL || process.env.ASSISTANT_LLM_BASE_URL || "https://openrouter.ai/api/v1",
  apiKey: process.env.OPENROUTER_API_KEY || process.env.ASSISTANT_LLM_API_KEY || "",
  apply: false,
  force: false,
  skipReviewed: true,
  includeReviewed: false,
  maxRetries: 2,
  retryDelayMs: 1500,
};

function parseArgs(argv) {
  const args = { ...DEFAULTS };
  for (let index = 0; index < argv.length; index += 1) {
    const arg = argv[index];
    if (!arg.startsWith("--")) {
      throw new Error(`Unexpected argument: ${arg}`);
    }
    const key = arg.slice(2);
    if (key === "apply" || key === "force" || key === "includeReviewed") {
      args[key] = true;
      if (key === "includeReviewed") args.skipReviewed = false;
      continue;
    }
    const next = argv[index + 1];
    if (!next || next.startsWith("--")) {
      throw new Error(`Missing value for --${key}`);
    }
    if (!(key in args)) {
      throw new Error(`Unknown option: --${key}`);
    }
    args[key] = key === "maxRetries" || key === "retryDelayMs" ? Number(next) : next;
    index += 1;
  }
  if (!Number.isInteger(args.maxRetries) || args.maxRetries < 0 || args.maxRetries > 10) {
    throw new Error("--maxRetries must be an integer from 0 to 10");
  }
  if (!Number.isInteger(args.retryDelayMs) || args.retryDelayMs < 0 || args.retryDelayMs > 60000) {
    throw new Error("--retryDelayMs must be an integer from 0 to 60000");
  }
  return args;
}

function readJson(filePath) {
  return JSON.parse(fs.readFileSync(filePath, "utf8").replace(/^\uFEFF/, ""));
}

function writeJson(filePath, value) {
  fs.mkdirSync(path.dirname(filePath), { recursive: true });
  fs.writeFileSync(filePath, `${JSON.stringify(value, null, 2)}\n`, "utf8");
}

function writeText(filePath, value) {
  fs.mkdirSync(path.dirname(filePath), { recursive: true });
  fs.writeFileSync(filePath, value, "utf8");
}

function sleep(ms) {
  return new Promise((resolve) => setTimeout(resolve, ms));
}

function slugFromChunk(chunk) {
  const match = String(chunk.chunk_id || "").match(/^bible-summary:([^:]+):\d+$/);
  return match?.[1] || "";
}

function ordinalFromChunkId(chunkId) {
  const value = String(chunkId).split(":").at(-1);
  const ordinal = Number(value);
  if (!Number.isInteger(ordinal) || ordinal < 0) {
    throw new Error(`Invalid Bible Summary chunk_id ordinal: ${chunkId}`);
  }
  return String(ordinal);
}

function selectedSlugs(args) {
  return [args.slug, ...String(args.slugs || "").split(",")]
    .map((slug) => slug.trim())
    .filter(Boolean);
}

function chunksBySlug(lookup, slugs) {
  const values = Object.values(lookup).filter((chunk) => chunk && typeof chunk === "object");
  const slugSet = new Set(slugs);
  const groups = new Map();
  for (const chunk of values) {
    const slug = slugFromChunk(chunk);
    if (!slug || (slugSet.size && !slugSet.has(slug))) continue;
    if (!groups.has(slug)) groups.set(slug, []);
    groups.get(slug).push(chunk);
  }
  for (const chunks of groups.values()) {
    chunks.sort((a, b) => Number(ordinalFromChunkId(a.chunk_id)) - Number(ordinalFromChunkId(b.chunk_id)));
  }
  return groups;
}

function requireString(value, label) {
  if (typeof value !== "string" || value.trim() === "") {
    throw new Error(`${label} must be a non-empty string`);
  }
  return value.trim();
}

function firstBalancedJsonObject(text) {
  const value = String(text || "").trim();
  if (!value.startsWith("{")) return value;
  let depth = 0;
  let inString = false;
  let escaped = false;
  for (let index = 0; index < value.length; index += 1) {
    const char = value[index];
    if (inString) {
      if (escaped) {
        escaped = false;
      } else if (char === "\\") {
        escaped = true;
      } else if (char === '"') {
        inString = false;
      }
      continue;
    }
    if (char === '"') {
      inString = true;
    } else if (char === "{") {
      depth += 1;
    } else if (char === "}") {
      depth -= 1;
      if (depth === 0) return value.slice(0, index + 1);
    }
  }
  return value;
}


function sanitizeArray(values, field, report, chunkId) {
  if (values === undefined) return [];
  if (!Array.isArray(values)) {
    throw new Error(`Field ${field} for ${chunkId} must be an array`);
  }
  const seen = new Set();
  const sanitized = [];
  for (const raw of values) {
    if (typeof raw !== "string") {
      report.rejected.push({ chunk_id: chunkId, field, value: raw, reason: "not a string" });
      continue;
    }
    const value = raw.trim();
    if (!value) continue;
    if (value.length > 80) {
      report.rejected.push({ chunk_id: chunkId, field, value, reason: "longer than 80 characters" });
      continue;
    }
    if (seen.has(value)) continue;
    seen.add(value);
    sanitized.push(value);
  }
  return sanitized;
}

export function parseModelAnnotationResponse(text, options = {}) {
  const trimmed = firstBalancedJsonObject(text);
  if (!trimmed.startsWith("{") || !trimmed.endsWith("}")) {
    throw new Error("LLM response must be a strict JSON object with no prose or Markdown fences");
  }

  let parsed;
  try {
    parsed = JSON.parse(trimmed);
  } catch (error) {
    throw new Error(`Invalid JSON from LLM: ${error instanceof Error ? error.message : String(error)}`);
  }

  if (!parsed || typeof parsed !== "object" || Array.isArray(parsed)) {
    throw new Error("LLM response must be a JSON object");
  }
  if (!Array.isArray(parsed.chunks)) {
    throw new Error("LLM response must include a chunks array");
  }

  const known = new Set(options.knownChunkIds || []);
  const chunks = {};
  const report = { rejected: [], evidence: {} };

  for (const item of parsed.chunks) {
    if (!item || typeof item !== "object" || Array.isArray(item)) {
      throw new Error("Each chunk annotation must be an object");
    }
    const chunkId = requireString(item.chunk_id, "chunk_id");
    if (known.size && !known.has(chunkId)) {
      throw new Error(`Unknown chunk_id from LLM: ${chunkId}`);
    }
    for (const key of Object.keys(item)) {
      if (key === "chunk_id" || ANNOTATION_FIELDS.includes(key) || REPORT_ONLY_FIELDS.has(key)) continue;
      throw new Error(`Unknown annotation field: ${key}`);
    }

    const compact = {};
    for (const field of ANNOTATION_FIELDS) {
      const values = sanitizeArray(item[field], field, report, chunkId);
      if (values.length) compact[field] = values;
    }
    if (Object.keys(compact).length) {
      chunks[ordinalFromChunkId(chunkId)] = compact;
    }
    if (item.evidence && typeof item.evidence === "object" && !Array.isArray(item.evidence)) {
      report.evidence[chunkId] = item.evidence;
    }
  }

  return { chunks, report };
}

function sectionsFromChunks(chunks) {
  return Object.fromEntries(
    Object.entries(chunks || {}).map(([ordinal, fields]) => [ordinal, fields]),
  );
}

export function annotationFromGeneratedChunks({ slug, title, parsed, existing = null }) {
  const now = new Date().toISOString();
  return {
    ...(existing && typeof existing === "object" ? existing : {}),
    _schema: "rag-annotations-v1",
    _library: "bible-summary",
    _slug: slug,
    _title: title || existing?._title || slug,
    _reviewStatus: existing?._reviewStatus === "reviewed" ? "reviewed" : "candidate",
    _notes:
      existing?._notes ||
      "LLM-prefilled retrieval annotations. Review manually before marking reviewed; keep only source-backed entities, events, places, aliases, symbols, themes, or enriched_terms.",
    sections: sectionsFromChunks(parsed.chunks),
    _llmPrefilledAt: now,
    _llmPrefillNotes: "Generated from chunk text for manual review. The script does not validate annotation quality.",
  };
}

function hasReviewedAnnotations(annotation) {
  return annotation && typeof annotation === "object" && annotation._reviewStatus === "reviewed";
}

export function mergeGeneratedAnnotation(existing, generated, options = {}) {
  if (hasReviewedAnnotations(existing) && (options.skipReviewed ?? true) && !options.force) {
    return {
      applied: false,
      reason: "existing annotation is reviewed; pass --includeReviewed --force to overwrite",
      annotation: existing,
    };
  }
  return { applied: true, annotation: generated };
}

function promptForSlug(slug, chunks) {
  const payload = {
    slug,
    title: chunks[0]?.title || slug,
    annotation_fields: ANNOTATION_FIELDS,
    chunks: chunks.map((chunk) => ({
      chunk_id: chunk.chunk_id,
      title: chunk.title,
      section: chunk.section,
      text: chunk.text,
    })),
  };
  return [
    "You extract retrieval annotations for an Arabic Bible Summary RAG corpus.",
    "Return ONLY one strict JSON object. Do not wrap it in markdown. Do not add prose.",
    "Schema: {\"chunks\":[{\"chunk_id\":string,\"entities\":string[],\"events\":string[],\"places\":string[],\"aliases\":string[],\"symbols\":string[],\"themes\":string[],\"enriched_terms\":string[]}]}",
    "Use only terms explicitly supported by the provided chunk text/title/section.",
    "Pilot scope: prioritize names and exact lookup handles only. Fill entities, places, and aliases first.",
    "Leave events, symbols, themes, and enriched_terms empty unless the chunk contains an unusually important exact named phrase that users are likely to search for. Do not list broad lessons, generic topics, or many story actions.",
    "entities: named people or groups. events: named incidents/actions. places: meaningful locations. aliases: short or alternate lookup forms only. symbols: explicit biblical symbols. themes: explicit theological or lesson themes. enriched_terms: compact residual retrieval terms that do not fit other fields.",
    "Avoid generic headings such as summary, lessons, prayer, verses, and reflections. Avoid duplicates across fields. Keep terms compact.",
    "Prefer compact output: up to 12 entities, 8 places, 8 aliases, and at most 4 values in any optional non-name field.",
    "Hard limits per chunk: entities 24, events 24, places 16, aliases 24, symbols 8, themes 8, enriched_terms 40.",
    "Do not include evidence, notes, explanations, markdown, or extra keys. Return compact arrays only.",
    "Input:",
    JSON.stringify(payload),
  ].join("\n");
}

export function buildOpenRouterChatBody({ model, slug, chunks }) {
  return {
    model,
    temperature: 0,
    response_format: { type: "json_object" },
    messages: [
      {
        role: "system",
        content:
          "You are a precise Arabic Bible retrieval metadata extractor. You output strict JSON only.",
      },
      { role: "user", content: promptForSlug(slug, chunks) },
    ],
  };
}

async function requestOpenRouterAnnotation(args, slug, chunks) {
  if (!args.apiKey) {
    throw new Error("Missing OpenRouter API key. Set OPENROUTER_API_KEY or ASSISTANT_LLM_API_KEY.");
  }
  const endpoint = `${String(args.baseUrl).replace(/\/$/, "")}/chat/completions`;
  const body = buildOpenRouterChatBody({ model: args.model, slug, chunks });
  const fetchImpl = args.fetchImpl || globalThis.fetch;
  if (typeof fetchImpl !== "function") {
    throw new Error("No fetch implementation available for OpenRouter request");
  }

  let attempt = 0;
  while (true) {
    const response = await fetchImpl(endpoint, {
      method: "POST",
      headers: {
        authorization: `Bearer ${args.apiKey}`,
        "content-type": "application/json",
      },
      body: JSON.stringify(body),
    });
    const responseText = await response.text();
    let parsed;
    try {
      parsed = JSON.parse(responseText);
    } catch {
      parsed = { raw: responseText };
    }
    if (response.ok) {
      const content = parsed?.choices?.[0]?.message?.content;
      if (typeof content !== "string" || !content.trim()) {
        throw new Error(`OpenRouter response did not include message content: ${responseText.slice(0, 500)}`);
      }
      return content;
    }
    if (![408, 429, 500, 502, 503, 504].includes(response.status) || attempt >= args.maxRetries) {
      throw new Error(`OpenRouter annotation request failed: HTTP ${response.status} ${responseText.slice(0, 500)}`);
    }
    attempt += 1;
    await sleep(args.retryDelayMs * attempt);
  }
}

function renderReviewReport({ slug, title, annotation, parsed, rawResponse, appliedResult }) {
  const lines = [
    `# LLM Annotation Preview: ${slug}`,
    "",
    `Title: ${title || slug}`,
    `Generated: ${new Date().toISOString()}`,
    `Apply status: ${appliedResult?.applied ? "applied" : appliedResult ? `not applied (${appliedResult.reason})` : "preview only"}`,
    "",
    "## Candidate Chunks",
    "",
  ];
  for (const [ordinal, fields] of Object.entries(annotation.sections || {})) {
    lines.push(`### Chunk ${ordinal}`, "");
    for (const field of ANNOTATION_FIELDS) {
      if (!fields[field]?.length) continue;
      lines.push(`- ${field}: ${fields[field].join(", ")}`);
    }
    lines.push("");
  }
  if (parsed.report.rejected.length) {
    lines.push("## Rejected Values", "");
    for (const item of parsed.report.rejected) {
      lines.push(`- ${item.chunk_id} / ${item.field}: ${JSON.stringify(item.value)} (${item.reason})`);
    }
    lines.push("");
  }
  if (Object.keys(parsed.report.evidence).length) {
    lines.push("## Evidence", "");
    for (const [chunkId, evidence] of Object.entries(parsed.report.evidence)) {
      lines.push(`### ${chunkId}`, "");
      for (const [term, snippet] of Object.entries(evidence)) {
        lines.push(`- ${term}: ${snippet}`);
      }
      lines.push("");
    }
  }
  lines.push("## Raw Response", "", "```json", rawResponse.trim(), "```", "");
  return lines.join("\n");
}

function localEvidenceForChunk(chunk, fields) {
  const evidence = {};
  const text = String(chunk.text || "");
  for (const field of ANNOTATION_FIELDS) {
    for (const term of fields[field] || []) {
      const index = text.indexOf(term);
      if (index === -1) continue;
      const start = Math.max(0, index - 60);
      const end = Math.min(text.length, index + term.length + 80);
      evidence[term] = text.slice(start, end).replace(/\s+/g, " ").trim();
    }
  }
  return evidence;
}
export async function generateLlmAnnotations(options = {}) {
  const args = { ...DEFAULTS, fetchImpl: globalThis.fetch, ...options };
  const lookup = readJson(args.input);
  const slugs = selectedSlugs(args);
  if (!slugs.length) {
    throw new Error("Pass --slug <BookSlug> for the pilot or --slugs <comma,separated,slugs> for batching");
  }
  const groups = chunksBySlug(lookup, slugs);
  const missing = slugs.filter((slug) => !groups.has(slug));
  if (missing.length) {
    throw new Error(`No chunks found for slug(s): ${missing.join(", ")}`);
  }

  const results = [];
  for (const [slug, chunks] of groups.entries()) {
    const title = chunks[0]?.title || slug;
    const targetPath = path.join(args.annotationsDir, `${slug}.rag.json`);
    const existing = fs.existsSync(targetPath) ? readJson(targetPath) : null;
    if (existing && hasReviewedAnnotations(existing) && args.skipReviewed && !args.force) {
      const previewJsonPath = path.join(args.previewDir, `${slug}.rag.preview.json`);
      const reportPath = path.join(args.previewDir, `${slug}.rag.preview.md`);
      results.push({ slug, chunks: chunks.length, previewJsonPath, reportPath, applied: false, skipped: true, reason: "reviewed annotation exists" });
      continue;
    }
    const combinedParsed = { chunks: {}, report: { rejected: [], evidence: {} } };
    const rawResponses = [];

    for (const chunk of chunks) {
      let rawResponse = "";
      let parsed = null;
      let parseError = null;
      for (let attempt = 0; attempt <= args.maxRetries; attempt += 1) {
        rawResponse = await requestOpenRouterAnnotation(args, slug, [chunk]);
        try {
          parsed = parseModelAnnotationResponse(rawResponse, {
            knownChunkIds: [chunk.chunk_id],
          });
          parseError = null;
          break;
        } catch (error) {
          parseError = error;
          if (attempt >= args.maxRetries) break;
          await sleep(args.retryDelayMs * (attempt + 1));
        }
      }
      rawResponses.push(`// ${chunk.chunk_id}\n${rawResponse.trim()}`);
      if (!parsed) {
        throw parseError || new Error(`Unable to parse LLM response for ${chunk.chunk_id}`);
      }
      Object.assign(combinedParsed.chunks, parsed.chunks);
      combinedParsed.report.rejected.push(...parsed.report.rejected);
      for (const [ordinal, fields] of Object.entries(parsed.chunks)) {
        combinedParsed.report.evidence[chunk.chunk_id] = {
          ...(combinedParsed.report.evidence[chunk.chunk_id] || {}),
          ...localEvidenceForChunk(chunk, fields),
        };
      }
    }

    const annotation = annotationFromGeneratedChunks({ slug, title, parsed: combinedParsed, existing });
    const previewJsonPath = path.join(args.previewDir, `${slug}.rag.preview.json`);
    const reportPath = path.join(args.previewDir, `${slug}.rag.preview.md`);
    writeJson(previewJsonPath, annotation);

    let appliedResult = null;
    if (args.apply) {
      appliedResult = mergeGeneratedAnnotation(existing, annotation, { force: args.force, skipReviewed: args.skipReviewed });
      if (appliedResult.applied) {
        writeJson(targetPath, appliedResult.annotation);
      }
    }

    writeText(reportPath, renderReviewReport({ slug, title, annotation, parsed: combinedParsed, rawResponse: rawResponses.join("\n\n"), appliedResult }));
    results.push({ slug, chunks: chunks.length, previewJsonPath, reportPath, applied: appliedResult?.applied ?? false, skipped: false });
  }
  return results;
}

async function main() {
  const results = await generateLlmAnnotations(parseArgs(process.argv.slice(2)));
  for (const result of results) {
    console.log(`${result.slug}: ${result.chunks} chunks annotated`);
    console.log(`Preview: ${result.previewJsonPath}`);
    console.log(`Report: ${result.reportPath}`);
    if (result.skipped) console.log(`Skipped: ${result.reason}`);
    console.log(`Applied: ${result.applied ? "yes" : "no"}`);
  }
}

if (process.argv[1] && path.resolve(process.argv[1]) === __filename) {
  main().catch((error) => {
    console.error(error instanceof Error ? error.message : error);
    process.exitCode = 1;
  });
}
