#!/usr/bin/env node

import fs from "node:fs";
import path from "node:path";
import { fileURLToPath } from "node:url";

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const repoRoot = path.resolve(__dirname, "..");

function parseArgs(argv) {
  const args = {
    corpus: path.join(repoRoot, "analysis", "assistant-ingest", "wa3zat.jsonl"),
    eval: path.join(repoRoot, "scripts", "evals", "wa3zat-retrieval-eval.jsonl"),
    out: path.join(
      repoRoot,
      "analysis",
      "assistant-ingest",
      "wa3zat-retrieval-eval-results.md",
    ),
    tier: "core",
    top: 5,
  };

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
    if (key === "top") {
      args.top = Number(next);
      if (!Number.isFinite(args.top) || args.top <= 0) {
        throw new Error("--top must be a positive number");
      }
    } else {
      args[key] = next;
    }
    i += 1;
  }

  return args;
}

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

function loadJsonl(filePath) {
  return fs
    .readFileSync(filePath, "utf8")
    .trim()
    .split(/\n/)
    .filter(Boolean)
    .map((line) => JSON.parse(line));
}

function tokenize(input) {
  return normalizeArabicForSearch(input)
    .split(/\s+/)
    .filter((token) => token.length > 1);
}

function countOccurrences(haystack, needle) {
  let count = 0;
  let index = haystack.indexOf(needle);
  while (index !== -1) {
    count += 1;
    index = haystack.indexOf(needle, index + needle.length);
  }
  return count;
}

function scoreChunk(chunk, queryTokens, normalizedQuery) {
  let score = 0;
  const title = normalizeArabicForSearch(chunk.title || "");
  const section = normalizeArabicForSearch(chunk.section || "");
  const summary = normalizeArabicForSearch(chunk.summary || "");
  const text = chunk.search_text || "";

  if (text.includes(normalizedQuery)) score += 12;
  if (title.includes(normalizedQuery)) score += 20;
  if (section.includes(normalizedQuery)) score += 10;

  for (const token of queryTokens) {
    if (title.includes(token)) score += 8;
    if (section.includes(token)) score += 4;
    if (summary.includes(token)) score += 3;
    score += Math.min(countOccurrences(text, token), 8);
  }

  return score;
}

function search(rows, query, top) {
  const normalizedQuery = normalizeArabicForSearch(query);
  const queryTokens = tokenize(query);
  return rows
    .map((chunk) => ({
      chunk,
      score: scoreChunk(chunk, queryTokens, normalizedQuery),
    }))
    .filter((hit) => hit.score > 0)
    .sort((a, b) => b.score - a.score)
    .slice(0, top);
}

function sourceSlug(sourceRef) {
  return sourceRef.replace(/\.mdx?$/i, "");
}

function renderReport({ args, items, results }) {
  const passed = results.filter((result) => result.pass).length;
  const top1 = results.filter((result) => result.rank === 1).length;
  const thresholdPass = passed / items.length >= 0.8;
  const lines = [
    "# Wa3zat Retrieval Eval Results",
    "",
    `> Generated: ${new Date().toISOString()} | Corpus: wa3zat | Retriever: local lexical sanity check`,
    "",
    "## Summary",
    "",
    `- Tier: ${args.tier}`,
    `- Questions: ${items.length}`,
    `- Expected source in top ${args.top}: ${passed}/${items.length} (${Math.round(
      (passed / items.length) * 100,
    )}%)`,
    `- Expected source at rank 1: ${top1}/${items.length} (${Math.round(
      (top1 / items.length) * 100,
    )}%)`,
    "- P0.2 threshold: 80% top-5",
    `- Status: ${thresholdPass ? "PASS" : "FAIL"}`,
    "",
    "## Results",
    "",
    "| ID | Expected | Rank | Top Results | Notes |",
    "|---|---|---:|---|---|",
  ];

  for (const result of results) {
    const topResults = result.hits
      .map(
        (hit, index) =>
          `${index + 1}. ${hit.chunk.title} / ${hit.chunk.section} (${hit.score})`,
      )
      .join("<br>")
      .replace(/\|/g, "\\|");
    lines.push(
      `| ${result.item.id} | ${result.item.expected_title} | ${
        result.rank ?? "MISS"
      } | ${topResults} | ${
        result.pass ? "pass" : "expected source not in top results"
      } |`,
    );
  }

  const misses = results.filter((result) => !result.pass);
  lines.push("", "## Misses", "");
  if (!misses.length) {
    lines.push("None.");
  } else {
    for (const result of misses) {
      lines.push(
        `- ${result.item.id}: ${result.item.query} -> expected ${result.item.expected_title} (${result.item.expected_source_ref})`,
      );
    }
  }

  return `${lines.join("\n")}\n`;
}

function main() {
  const args = parseArgs(process.argv.slice(2));
  const rows = loadJsonl(args.corpus);
  const items = loadJsonl(args.eval).filter((item) => item.tier === args.tier);
  if (!items.length) {
    throw new Error(`No eval items found for tier: ${args.tier}`);
  }

  const results = items.map((item) => {
    const hits = search(rows, item.query, args.top);
    const expected = sourceSlug(item.expected_source_ref);
    const rankIndex = hits.findIndex(
      (hit) => sourceSlug(hit.chunk.source_ref || "") === expected,
    );
    return {
      item,
      hits,
      pass: rankIndex !== -1,
      rank: rankIndex === -1 ? null : rankIndex + 1,
    };
  });

  const report = renderReport({ args, items, results });
  fs.mkdirSync(path.dirname(args.out), { recursive: true });
  fs.writeFileSync(args.out, report, "utf8");

  const passed = results.filter((result) => result.pass).length;
  const top1 = results.filter((result) => result.rank === 1).length;
  console.log(`Tier: ${args.tier}`);
  console.log(`Questions: ${items.length}`);
  console.log(`Top-${args.top}: ${passed}/${items.length}`);
  console.log(`Rank-1: ${top1}/${items.length}`);
  console.log(`Status: ${passed / items.length >= 0.8 ? "PASS" : "FAIL"}`);
  console.log(`Report: ${args.out}`);
}

main();
