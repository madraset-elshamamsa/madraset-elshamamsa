#!/usr/bin/env node

import fs from "node:fs";
import path from "node:path";
import { fileURLToPath } from "node:url";

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const repoRoot = path.resolve(__dirname, "..");
const VALID_RETRIEVAL_TYPES = new Set(["hybrid", "keyword", "vector"]);

function parseArgs(argv) {
  const args = {
    endpoint: process.env.CLOUDFLARE_AI_SEARCH_ENDPOINT || "",
    eval: path.join(repoRoot, "scripts", "evals", "wa3zat-retrieval-eval.jsonl"),
    out: path.join(
      repoRoot,
      "analysis",
      "assistant-ingest",
      "wa3zat-cloudflare-ai-search-eval-results.md",
    ),
    tier: "core",
    top: 5,
    delayMs: 250,
    queryRewrite: false,
    retrievalType: "hybrid",
    rawOut: "",
  };

  for (let i = 0; i < argv.length; i += 1) {
    const arg = argv[i];
    if (!arg.startsWith("--")) {
      throw new Error(`Unexpected argument: ${arg}`);
    }
    const key = arg.slice(2);
    const next = argv[i + 1];

    if (key === "queryRewrite") {
      args.queryRewrite = true;
      continue;
    }

    if (!next || next.startsWith("--")) {
      throw new Error(`Missing value for --${key}`);
    }
    if (key === "top" || key === "delayMs") {
      args[key] = Number(next);
      if (!Number.isFinite(args[key]) || args[key] < 0) {
        throw new Error(`--${key} must be a non-negative number`);
      }
    } else if (key === "retrievalType") {
      if (!VALID_RETRIEVAL_TYPES.has(next)) {
        throw new Error(
          `--retrievalType must be one of: ${[...VALID_RETRIEVAL_TYPES].join(", ")}`,
        );
      }
      args.retrievalType = next;
    } else {
      args[key] = next;
    }
    i += 1;
  }

  if (!args.endpoint) {
    throw new Error(
      [
        "Missing Cloudflare AI Search endpoint.",
        "Pass --endpoint https://<INSTANCE_ID>.search.ai.cloudflare.com/search",
        "or set CLOUDFLARE_AI_SEARCH_ENDPOINT.",
      ].join(" "),
    );
  }

  return args;
}

function loadJsonl(filePath) {
  return fs
    .readFileSync(filePath, "utf8")
    .trim()
    .split(/\r?\n/)
    .filter(Boolean)
    .map((line) => JSON.parse(line));
}

function sourceSlug(sourceRef) {
  return sourceRef.replace(/\.mdx?$/i, "");
}

function normalizeId(input) {
  return String(input || "")
    .replace(/\\/g, "/")
    .replace(/\.(mdx?|php|json)$/i, "")
    .toLowerCase();
}

function chunkMatchesExpected(chunk, expectedSourceRef) {
  const expected = normalizeId(sourceSlug(expectedSourceRef));
  const fields = [
    chunk.id,
    chunk.text,
    chunk.item?.key,
    chunk.item?.metadata?.source_ref,
    chunk.item?.metadata?.url,
    chunk.item?.metadata?.doc_id,
    chunk.item?.metadata?.chunk_id,
  ].map(normalizeId);

  return fields.some((field) => field.includes(expected));
}

function isLikelyOriginalText(chunk) {
  const text = typeof chunk.text === "string" ? chunk.text : "";
  return /[إأآىةؤئًٌٍَُِّْ]/.test(text) || text.includes("##");
}

async function sleep(ms) {
  if (ms > 0) {
    await new Promise((resolve) => setTimeout(resolve, ms));
  }
}

async function searchEndpoint(args, query) {
  const response = await fetch(args.endpoint, {
    method: "POST",
    headers: {
      "content-type": "application/json",
    },
    body: JSON.stringify({
      messages: [{ role: "user", content: query }],
      ai_search_options: {
        retrieval: {
          retrieval_type: args.retrievalType,
          max_num_results: args.top,
          metadata_only: false,
          return_on_failure: true,
        },
        query_rewrite: {
          enabled: args.queryRewrite,
        },
      },
    }),
  });

  const bodyText = await response.text();
  let body;
  try {
    body = JSON.parse(bodyText);
  } catch {
    body = { raw: bodyText };
  }

  if (!response.ok) {
    throw new Error(`HTTP ${response.status}: ${bodyText.slice(0, 500)}`);
  }

  return body;
}

function extractChunks(body) {
  const result = body?.result ?? body;
  if (Array.isArray(result?.chunks)) return result.chunks;
  if (Array.isArray(result?.data)) return result.data;
  if (Array.isArray(result?.results)) return result.results;
  if (Array.isArray(body?.chunks)) return body.chunks;
  return [];
}

function writeRawResponses(filePath, results) {
  if (!filePath) return;

  const rawResults = results.map((result) => ({
    id: result.item.id,
    query: result.item.query,
    expected_source_ref: result.item.expected_source_ref,
    pass: result.pass,
    rank: result.rank,
    chunk_count: result.chunks.length,
    error: result.error || null,
    body: result.body || null,
  }));

  fs.mkdirSync(path.dirname(filePath), { recursive: true });
  fs.writeFileSync(filePath, `${JSON.stringify(rawResults, null, 2)}\n`, "utf8");
}

function formatTopResults(chunks) {
  if (!chunks.length) return "None";
  return chunks
    .map((chunk, index) => {
      const key = chunk.item?.key || chunk.item?.metadata?.url || chunk.id || "unknown";
      const score = typeof chunk.score === "number" ? chunk.score.toFixed(3) : "n/a";
      const preview = String(chunk.text || "").replace(/\s+/g, " ").slice(0, 90);
      return `${index + 1}. ${key} (${score}) ${preview}`;
    })
    .join("<br>")
    .replace(/\|/g, "\\|");
}

function renderReport({ args, items, results }) {
  const passed = results.filter((result) => result.pass).length;
  const top1 = results.filter((result) => result.rank === 1).length;
  const empty = results.filter((result) => result.chunks.length === 0).length;
  const originalText = results.filter((result) =>
    result.chunks.some(isLikelyOriginalText),
  ).length;
  const thresholdPass = passed / items.length >= 0.8;
  const lines = [
    "# Wa3zat Cloudflare AI Search Eval Results",
    "",
    `> Generated: ${new Date().toISOString()} | Retriever: Cloudflare AI Search public endpoint`,
    "",
    "## Summary",
    "",
    `- Endpoint: ${args.endpoint}`,
    `- Retrieval type: ${args.retrievalType}`,
    `- Tier: ${args.tier}`,
    `- Questions: ${items.length}`,
    `- Expected source in top ${args.top}: ${passed}/${items.length} (${Math.round(
      (passed / items.length) * 100,
    )}%)`,
    `- Expected source at rank 1: ${top1}/${items.length} (${Math.round(
      (top1 / items.length) * 100,
    )}%)`,
    `- Empty responses: ${empty}/${items.length}`,
    `- Responses with likely original text: ${originalText}/${items.length}`,
    `- Query rewrite: ${args.queryRewrite ? "enabled" : "disabled"}`,
    "- P0 retrieval threshold: 80% top-5",
    `- Status: ${thresholdPass ? "PASS" : "FAIL"}`,
    "",
    "## Results",
    "",
    "| ID | Expected | Rank | Chunks | Top Results | Notes |",
    "|---|---|---:|---:|---|---|",
  ];

  for (const result of results) {
    const notes = result.error
      ? `error: ${result.error}`
      : result.pass
        ? "pass"
        : result.chunks.length
          ? "expected source not in top results"
          : "no chunks returned";
    lines.push(
      `| ${result.item.id} | ${result.item.expected_title} | ${result.rank ?? "MISS"
      } | ${result.chunks.length} | ${formatTopResults(result.chunks)} | ${notes.replace(
        /\|/g,
        "\\|",
      )} |`,
    );
  }

  const misses = results.filter((result) => !result.pass);
  lines.push("", "## Misses", "");
  if (!misses.length) {
    lines.push("None.");
  } else {
    for (const result of misses) {
      lines.push(
        `- ${result.item.id}: ${result.item.query} -> expected ${result.item.expected_title} (${result.item.expected_source_ref}); chunks=${result.chunks.length}`,
      );
    }
  }

  return `${lines.join("\n")}\n`;
}

async function main() {
  const args = parseArgs(process.argv.slice(2));
  const items = loadJsonl(args.eval).filter((item) => item.tier === args.tier);
  if (!items.length) {
    throw new Error(`No eval items found for tier: ${args.tier}`);
  }

  const results = [];
  for (const item of items) {
    try {
      const body = await searchEndpoint(args, item.query);
      const chunks = extractChunks(body).slice(0, args.top);
      const rankIndex = chunks.findIndex((chunk) =>
        chunkMatchesExpected(chunk, item.expected_source_ref),
      );
      results.push({
        item,
        chunks,
        pass: rankIndex !== -1,
        rank: rankIndex === -1 ? null : rankIndex + 1,
        body,
      });
    } catch (error) {
      results.push({
        item,
        chunks: [],
        pass: false,
        rank: null,
        error: error instanceof Error ? error.message : String(error),
      });
    }
    await sleep(args.delayMs);
  }

  const report = renderReport({ args, items, results });
  fs.mkdirSync(path.dirname(args.out), { recursive: true });
  fs.writeFileSync(args.out, report, "utf8");
  writeRawResponses(args.rawOut, results);

  const passed = results.filter((result) => result.pass).length;
  const top1 = results.filter((result) => result.rank === 1).length;
  const empty = results.filter((result) => result.chunks.length === 0).length;
  console.log(`Tier: ${args.tier}`);
  console.log(`Retrieval type: ${args.retrievalType}`);
  console.log(`Questions: ${items.length}`);
  console.log(`Top-${args.top}: ${passed}/${items.length}`);
  console.log(`Rank-1: ${top1}/${items.length}`);
  console.log(`Empty responses: ${empty}/${items.length}`);
  console.log(`Status: ${passed / items.length >= 0.8 ? "PASS" : "FAIL"}`);
  console.log(`Report: ${args.out}`);
  if (args.rawOut) {
    console.log(`Raw responses: ${args.rawOut}`);
  }
}

main().catch((error) => {
  console.error(error);
  process.exit(1);
});
