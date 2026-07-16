import assert from "node:assert/strict";
import { execFile } from "node:child_process";
import fs from "node:fs";
import os from "node:os";
import path from "node:path";
import { promisify } from "node:util";
import test from "node:test";

const execFileAsync = promisify(execFile);
const repoRoot = path.resolve(import.meta.dirname, "..");
const scriptPath = path.join(repoRoot, "scripts", "run-rag-retrieval-eval.mjs");

test("routeDomains filters local retrieval by semantic domain", async () => {
  const tmp = fs.mkdtempSync(path.join(os.tmpdir(), "rag-eval-"));
  const corpusPath = path.join(tmp, "combined.jsonl");
  const evalPath = path.join(tmp, "eval.jsonl");
  const outPath = path.join(tmp, "report.md");

  fs.writeFileSync(
    corpusPath,
    [
      JSON.stringify({
        chunk_id: "ta3lim:noisy:0",
        source_ref: "Noisy.md",
        title: "Noisy teaching",
        section: "Bible terms",
        semanticDomain: "ta3lim",
        search_text: "genesis genesis genesis covenant covenant creation fall",
      }),
      JSON.stringify({
        chunk_id: "bible:Genesis:0",
        source_ref: "Genesis.mdx",
        title: "Genesis",
        section: "Summary",
        semanticDomain: "bible",
        search_text: "genesis covenant creation",
      }),
    ].join("\n"),
    "utf8",
  );
  fs.writeFileSync(
    evalPath,
    `${JSON.stringify({
      id: "route-001",
      tier: "core",
      query: "genesis covenant",
      expected_title: "Genesis",
      expected_source_ref: "Genesis.mdx",
    })}\n`,
    "utf8",
  );

  const { stdout } = await execFileAsync("node", [
    scriptPath,
    "--corpus",
    corpusPath,
    "--eval",
    evalPath,
    "--out",
    outPath,
    "--tier",
    "core",
    "--top",
    "1",
    "--routeDomains",
    "true",
  ]);

  assert.match(stdout, /Status: PASS/);
  assert.match(fs.readFileSync(outPath, "utf8"), /Domain routing: enabled/);
});

test("routeDomains keeps Bible book titles in the Bible domain", async () => {
  const tmp = fs.mkdtempSync(path.join(os.tmpdir(), "rag-eval-"));
  const corpusPath = path.join(tmp, "combined.jsonl");
  const evalPath = path.join(tmp, "eval.jsonl");
  const outPath = path.join(tmp, "report.md");

  fs.writeFileSync(
    corpusPath,
    [
      JSON.stringify({
        chunk_id: "ta3lim:love:0",
        source_ref: "Love.md",
        title: "Love teaching",
        section: "Love",
        semanticDomain: "ta3lim",
        search_text: "\u0645\u062d\u0628\u0647 \u0645\u062d\u0628\u0647 \u0645\u062d\u0628\u0647 \u062a\u0639\u0644\u064a\u0645",
      }),
      JSON.stringify({
        chunk_id: "bible:SongOfSongs:0",
        source_ref: "SongOfSongs.mdx",
        title: "\u0646\u0634\u064a\u062f \u0627\u0644\u0623\u0646\u0634\u0627\u062f",
        section: "Summary",
        semanticDomain: "bible",
        search_text: "\u0646\u0634\u064a\u062f \u0627\u0644\u0627\u0646\u0634\u0627\u062f \u0645\u062d\u0628\u0647",
      }),
    ].join("\n"),
    "utf8",
  );
  fs.writeFileSync(
    evalPath,
    `${JSON.stringify({
      id: "route-book-001",
      tier: "core",
      query: "\u0645\u0627 \u0647\u0648 \u0645\u0644\u062e\u0635 \u0646\u0634\u064a\u062f \u0627\u0644\u0623\u0646\u0634\u0627\u062f \u0639\u0646 \u0627\u0644\u0645\u062d\u0628\u0629\u061f",
      expected_title: "\u0646\u0634\u064a\u062f \u0627\u0644\u0623\u0646\u0634\u0627\u062f",
      expected_source_ref: "SongOfSongs.mdx",
    })}\n`,
    "utf8",
  );

  const { stdout } = await execFileAsync("node", [
    scriptPath,
    "--corpus",
    corpusPath,
    "--eval",
    evalPath,
    "--out",
    outPath,
    "--tier",
    "core",
    "--top",
    "1",
    "--routeDomains",
    "true",
  ]);

  assert.match(stdout, /Status: PASS/);
});

test("accepts multiple expected sources in local retrieval eval", async () => {
  const tmp = fs.mkdtempSync(path.join(os.tmpdir(), "rag-eval-"));
  const corpusPath = path.join(tmp, "combined.jsonl");
  const evalPath = path.join(tmp, "eval.jsonl");
  const outPath = path.join(tmp, "report.md");

  fs.writeFileSync(
    corpusPath,
    [
      JSON.stringify({
        chunk_id: "bible:Hebrews:0",
        source_ref: "Hebrews.mdx",
        title: "Hebrews",
        section: "Melchizedek",
        semanticDomain: "bible",
        search_text: "melchizedek priest king hebrews",
      }),
    ].join("\n"),
    "utf8",
  );
  fs.writeFileSync(
    evalPath,
    `${JSON.stringify({
      id: "multi-001",
      tier: "core",
      query: "melchizedek",
      expected_title: "Genesis or Hebrews",
      expected_source_refs: ["Genesis.mdx", "Hebrews.mdx"],
    })}\n`,
    "utf8",
  );

  const { stdout } = await execFileAsync("node", [
    scriptPath,
    "--corpus",
    corpusPath,
    "--eval",
    evalPath,
    "--out",
    outPath,
    "--tier",
    "core",
    "--top",
    "1",
  ]);

  assert.match(stdout, /Status: PASS/);
});


test("keeps ambiguous service chronology in Bible-domain local evaluation", async () => {
  const tmp = fs.mkdtempSync(path.join(os.tmpdir(), "rag-eval-"));
  const corpusPath = path.join(tmp, "combined.jsonl");
  const evalPath = path.join(tmp, "eval.jsonl");
  const outPath = path.join(tmp, "report.md");

  fs.writeFileSync(
    corpusPath,
    [
      JSON.stringify({
        chunk_id: "ma3lomat:JesusLifeTimeline:0",
        source_ref: "JesusLifeTimeline.mdx",
        title: "بانوراما حياة السيد المسيح من الناحية التاريخية",
        section: "السنة الأولى في الخدمة",
        semanticDomain: "bible",
        search_text: "السنة الأولى في الخدمة المعمودية اختيار التلاميذ عرس قانا الجليل",
      }),
      JSON.stringify({
        chunk_id: "wa3zat:Service:0",
        source_ref: "Service.mdx",
        title: "ثمار الخدمة",
        section: "الخدمة",
        semanticDomain: "ta3lim",
        search_text: "خدمة خدام تعليم خدمة خدام تعليم",
      }),
    ].join("\n"),
    "utf8",
  );
  fs.writeFileSync(
    evalPath,
    `${JSON.stringify({
      id: "ambiguous-service-001",
      tier: "core",
      query: "إيه اللي حصل في أول سنة من خدمة السيد المسيح على الأرض؟",
      expected_title: "بانوراما حياة السيد المسيح",
      expected_source_ref: "JesusLifeTimeline.mdx",
    })}\n`,
    "utf8",
  );

  const { stdout } = await execFileAsync("node", [
    scriptPath,
    "--corpus",
    corpusPath,
    "--eval",
    evalPath,
    "--out",
    outPath,
    "--tier",
    "core",
    "--top",
    "1",
    "--routeDomains",
    "true",
  ]);

  assert.match(stdout, /Status: PASS/);
});

test("uses Taqs routing and enrichment for offering-count evaluation", async () => {
  const tmp = fs.mkdtempSync(path.join(os.tmpdir(), "rag-eval-"));
  const corpusPath = path.join(tmp, "combined.jsonl");
  const evalPath = path.join(tmp, "eval.jsonl");
  const outPath = path.join(tmp, "report.md");

  fs.writeFileSync(
    corpusPath,
    [
      JSON.stringify({
        chunk_id: "taqs:Orbana:0",
        source_ref: "Orbana.mdx",
        title: "القربانة",
        section: "القربانة",
        semanticDomain: "taqs",
        search_text: "عدد القرابين المقدمة دائما فردي ثلاثة خمسة سبعة",
        aliases: ["عدد القرابين في الحمل", "رموز أعداد القرابين"],
        events: ["عدد القرابين المقدمة في كل قداس يكون دائما فرديا"],
      }),
      JSON.stringify({
        chunk_id: "taqs:Ta2dimEl7amal:0",
        source_ref: "Ta2dimEl7amal.mdx",
        title: "تقديم الحمل",
        section: "تقديم الحمل",
        semanticDomain: "taqs",
        search_text: "الحمل قربانة اختيار الحمل",
      }),
      JSON.stringify({
        chunk_id: "bible:Numbers:0",
        source_ref: "Numbers.mdx",
        title: "سفر العدد",
        section: "عدد",
        semanticDomain: "bible",
        search_text: "عدد الحمل يرمز",
      }),
    ].join("\n"),
    "utf8",
  );
  fs.writeFileSync(
    evalPath,
    `${JSON.stringify({
      id: "offering-count-001",
      tier: "core",
      query: "فيه كام قربانة في الحمل؟ و العدد ده بيرمز لإيه؟",
      expected_title: "القربانة",
      expected_source_ref: "Orbana.mdx",
    })}\n`,
    "utf8",
  );

  const { stdout } = await execFileAsync("node", [
    scriptPath,
    "--corpus",
    corpusPath,
    "--eval",
    evalPath,
    "--out",
    outPath,
    "--tier",
    "core",
    "--top",
    "1",
    "--routeDomains",
    "true",
  ]);

  assert.match(stdout, /Status: PASS/);
});