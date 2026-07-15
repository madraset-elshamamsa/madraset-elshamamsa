#!/usr/bin/env node

import assert from "node:assert/strict";
import test from "node:test";
const scriptUrl = new URL("./run-assistant-worker-retrieval-eval.mjs", import.meta.url).href;

test("uses the evaluation role without public quota identities", async () => {
  const { callAssistantWorker } = await import(scriptUrl);
  let request;
  await callAssistantWorker({
    endpoint: "https://worker.example/api/assistant/message",
    token: "eval-token",
    item: { id: "eval-1", query: "test" },
    fetchImpl: async (_url, init) => {
      request = init;
      return new Response(JSON.stringify({ retrieved_chunks: [] }), { status: 200 });
    },
  });

  const payload = JSON.parse(request.body);
  assert.equal(request.headers["x-assistant-eval-token"], "eval-token");
  assert.equal(payload.retrieval_only, true);
  assert.equal("assistant_device_id" in payload, false);
  assert.equal("session_id" in payload, false);
  assert.equal("user_id" in payload, false);
});
test("matches expected source from returned chunks and checks response invariants", async () => {
  const { evaluateResponseForItem } = await import(scriptUrl);

  const item = {
    id: "wa3zat-core-001",
    query: "يعني إيه الطريق الداخلي؟",
    expected_title: "الطريق الداخلي",
    expected_source_ref: "ElTariqElDa5ely.md",
  };
  const response = {
    retrieved_chunks: [
      {
        doc_id: "wa3zat:Other",
        chunk_id: "wa3zat:Other:0",
        title: "مصدر آخر",
        url: "https://madraset-elshamamsa.com/articles/wa3zat/Other.php",
        text: "نص أصلي",
      },
      {
        doc_id: "wa3zat:ElTariqElDa5ely",
        chunk_id: "wa3zat:ElTariqElDa5ely:0",
        title: "الطريق الداخلي",
        url: "https://madraset-elshamamsa.com/articles/wa3zat/ElTariqElDa5ely.php",
        text: "حلّ مشاكل الحياة من الداخل.",
      },
    ],
  };

  const result = evaluateResponseForItem({ item, response, top: 5 });

  assert.equal(result.pass, true);
  assert.equal(result.rank, 2);
  assert.equal(result.invariant_failures.length, 0);
});

test("flags missing text and search_text leakage", async () => {
  const { evaluateResponseForItem } = await import(scriptUrl);

  const item = {
    id: "wa3zat-core-002",
    query: "ما معنى النفس؟",
    expected_title: "الطريق الداخلي",
    expected_source_ref: "ElTariqElDa5ely.md",
  };
  const response = {
    retrieved_chunks: [
      {
        doc_id: "wa3zat:ElTariqElDa5ely",
        chunk_id: "wa3zat:ElTariqElDa5ely:2",
        title: "الطريق الداخلي",
        url: "https://madraset-elshamamsa.com/articles/wa3zat/ElTariqElDa5ely.php",
        search_text: "normalized text must not leak",
      },
    ],
  };

  const result = evaluateResponseForItem({ item, response, top: 5 });

  assert.equal(result.pass, true);
  assert.deepEqual(result.invariant_failures, [
    "rank 1 missing original text",
    "rank 1 leaked search_text",
  ]);
});

test("accepts multiple expected sources for cross-book questions", async () => {
  const { evaluateResponseForItem } = await import(scriptUrl);

  const item = {
    id: "bible-deep-003",
    query: "مين هو ملشيصادق؟ و أين ذُكِر في الكتاب المقدس؟",
    expected_title: "تكوين أو العبرانيين",
    expected_source_refs: ["Genesis.mdx", "Hebrews.mdx"],
  };
  const response = {
    retrieved_chunks: [
      {
        doc_id: "bible-summary:Hebrews",
        chunk_id: "bible-summary:Hebrews:0",
        title: "العبرانيين",
        url: "https://madraset-elshamamsa.com/articles/Ketab/Hebrews.php",
        text: "نص أصلي",
      },
    ],
  };

  const result = evaluateResponseForItem({ item, response, top: 5 });

  assert.equal(result.pass, true);
  assert.equal(result.rank, 1);
});

test("renders a markdown report with pass rate and invariant failures", async () => {
  const { renderReport } = await import(scriptUrl);

  const report = renderReport({
    args: {
      endpoint: "http://localhost:8787/api/assistant/message",
      tier: "core",
      top: 5,
    },
    items: [{ id: "wa3zat-core-001" }, { id: "wa3zat-core-002" }],
    results: [
      {
        item: { id: "wa3zat-core-001", expected_title: "الطريق الداخلي" },
        pass: true,
        rank: 1,
        chunks: [
          {
            title: "الطريق الداخلي",
            section: "المحتوى",
            chunk_id: "wa3zat:ElTariqElDa5ely:0",
            url: "https://madraset-elshamamsa.com/articles/wa3zat/ElTariqElDa5ely.php",
          },
        ],
        invariant_failures: [],
      },
      {
        item: { id: "wa3zat-core-002", expected_title: "الطريق الداخلي" },
        pass: false,
        rank: null,
        chunks: [],
        invariant_failures: ["empty retrieval"],
      },
    ],
  });

  assert.equal(report.includes("# Wa3zat Assistant Worker Retrieval Eval Results"), true);
  assert.equal(report.includes("Expected source in top 5: 1/2 (50%)"), true);
  assert.equal(report.includes("Invariant failures: 1"), true);
  assert.equal(report.includes("wa3zat-core-002"), true);
});
