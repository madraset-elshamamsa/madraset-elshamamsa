#!/usr/bin/env node

import assert from "node:assert/strict";
import fs from "node:fs";
import os from "node:os";
import path from "node:path";
import test from "node:test";

const scriptUrl = new URL("./run-assistant-worker-answer-eval.mjs", import.meta.url).href;

test("parseArgs supports defaults, env token, and answer eval output paths", async () => {
  const { parseArgs } = await import(scriptUrl);

  const args = parseArgs(["--limit", "2"], {
    ASSISTANT_BETA_TOKEN: "env-token",
  });

  assert.equal(args.endpoint, "http://localhost:8787/api/assistant/message");
  assert.equal(args.token, "env-token");
  assert.equal(args.tier, "core");
  assert.equal(args.limit, 2);
  assert.equal(
    args.out.endsWith(
      path.join("analysis", "assistant-ingest", "wa3zat-assistant-worker-answer-eval-results.md"),
    ),
    true,
  );
  assert.equal(
    args.rawOut.endsWith(
      path.join(
        "analysis",
        "assistant-ingest",
        "wa3zat-assistant-worker-answer-eval-responses.json",
      ),
    ),
    true,
  );
});

test("evaluateAnswerResponse captures answer fields and retrieval/citation flags", async () => {
  const { evaluateAnswerResponse } = await import(scriptUrl);

  const item = {
    id: "wa3zat-core-001",
    tier: "core",
    query: "What is the internal path?",
    expected_title: "Internal Path",
    expected_source_ref: "ElTariqElDa5ely.md",
  };
  const response = {
    answer: "The internal path starts from the heart.",
    confidence: "high",
    citations: [
      {
        title: "Internal Path",
        url: "https://madraset-elshamamsa.com/articles/wa3zat/ElTariqElDa5ely.php",
        snippet: "The internal path starts from the heart.",
      },
    ],
    suggested_actions: [
      {
        type: "navigate_to_url",
        label: "Internal Path",
        url: "https://madraset-elshamamsa.com/articles/wa3zat/ElTariqElDa5ely.php",
      },
    ],
    retrieved_chunks: [
      {
        doc_id: "wa3zat:ElTariqElDa5ely",
        chunk_id: "wa3zat:ElTariqElDa5ely:0",
        title: "Internal Path",
        url: "https://madraset-elshamamsa.com/articles/wa3zat/ElTariqElDa5ely.php",
        text: "The internal path starts from the heart.",
      },
    ],
    debug: {
      retrieval_mode: "controlled_hybrid",
      answer: { mode: "grounded" },
    },
  };

  const result = evaluateAnswerResponse({ item, response, top: 5 });

  assert.equal(result.has_answer, true);
  assert.equal(result.is_handoff, false);
  assert.equal(result.has_citations, true);
  assert.equal(result.expected_source_in_retrieved_top_k, true);
  assert.deepEqual(result.cited_urls, [
    "https://madraset-elshamamsa.com/articles/wa3zat/ElTariqElDa5ely.php",
  ]);
  assert.deepEqual(result.answer_debug, { mode: "grounded" });
  assert.equal(result.response.answer, "The internal path starts from the heart.");
});

test("evaluateAnswerResponse captures compact context metrics", async () => {
  const { evaluateAnswerResponse } = await import(scriptUrl);

  const result = evaluateAnswerResponse({
    item: {
      id: "compact",
      tier: "core",
      query: "Question?",
      expected_title: "Internal Path",
      expected_source_ref: "ElTariqElDa5ely.md",
    },
    response: {
      answer: "Answer.",
      confidence: "high",
      citations: [],
      suggested_actions: [],
      retrieved_chunks: [],
      debug: {
        answer: {
          mode: "grounded",
          compact_context: true,
          context_chunks: 3,
          context_excerpt_chars: 1200,
          input_chunk_chars: 18000,
          model_context_chars: 3200,
        },
      },
    },
    top: 5,
  });

  assert.equal(result.compact_context, true);
  assert.equal(result.context_chunks, 3);
  assert.equal(result.input_chunk_chars, 18000);
  assert.equal(result.model_context_chars, 3200);
  assert.equal(result.context_reduction_percent, 82);
});

test("writeRawResponses stores full assistant responses for manual inspection", async () => {
  const { writeRawResponses } = await import(scriptUrl);
  const tmpDir = fs.mkdtempSync(path.join(os.tmpdir(), "assistant-answer-eval-"));
  const rawOut = path.join(tmpDir, "responses.json");

  writeRawResponses(rawOut, [
    {
      item: { id: "wa3zat-core-001", query: "Question?" },
      response: {
        answer: "Answer.",
        citations: [],
        retrieved_chunks: [{ chunk_id: "chunk-1", text: "Full chunk text" }],
      },
      has_answer: true,
      error: null,
    },
  ]);

  const written = JSON.parse(fs.readFileSync(rawOut, "utf8"));
  assert.equal(written[0].id, "wa3zat-core-001");
  assert.equal(written[0].response.answer, "Answer.");
  assert.equal(written[0].response.retrieved_chunks[0].text, "Full chunk text");
});

test("runEval records request failures without aborting the full dataset", async () => {
  const { runEval } = await import(scriptUrl);
  const tmpDir = fs.mkdtempSync(path.join(os.tmpdir(), "assistant-answer-eval-"));
  const evalPath = path.join(tmpDir, "eval.jsonl");
  const out = path.join(tmpDir, "report.md");
  const rawOut = path.join(tmpDir, "responses.json");

  fs.writeFileSync(
    evalPath,
    [
      JSON.stringify({
        id: "ok",
        tier: "core",
        query: "OK?",
        expected_title: "OK",
        expected_source_ref: "ok.md",
      }),
      JSON.stringify({
        id: "fail",
        tier: "core",
        query: "Fail?",
        expected_title: "Fail",
        expected_source_ref: "fail.md",
      }),
    ].join("\n"),
    "utf8",
  );

  const args = {
    endpoint: "https://worker.example.test/api/assistant/message",
    token: "token",
    eval: evalPath,
    out,
    rawOut,
    tier: "core",
    top: 5,
    delayMs: 0,
    limit: 0,
  };
  let calls = 0;
  const fetchImpl = async () => {
    calls += 1;
    if (calls === 2) {
      return new Response("bad gateway", { status: 502 });
    }

    return new Response(
      JSON.stringify({
        answer: "OK answer.",
        confidence: "high",
        citations: [],
        suggested_actions: [],
        retrieved_chunks: [],
      }),
      { status: 200 },
    );
  };

  const { results } = await runEval(args, { fetchImpl });

  assert.equal(results.length, 2);
  assert.equal(results[0].error, null);
  assert.equal(results[1].error, "HTTP 502: bad gateway");
  assert.equal(fs.existsSync(out), true);
  assert.equal(fs.existsSync(rawOut), true);
});
